<?php

namespace App\Http\Controllers\Payment;

use App\Models\PaymentRequest;
use App\Models\User;
use App\Traits\Processor;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;

class WaafiPayPaymentController extends Controller
{
    use Processor;

    private $config_values;
    private $base_url;
    private $edahab_key;
    private $edahab_number;
    private $agent_code;
    private PaymentRequest $payment;
    private $user;

    public function __construct()
    {
        // $config = $this->payment_config('waafipay', 'payment_config');
        // if (!is_null($config) && $config->mode == 'live') {
        //     $this->config_values = json_decode($config->live_values);
        // } elseif (!is_null($config) && $config->mode == 'test') {
        //     $this->config_values = json_decode($config->test_values);
        // }

        if (true) {
            $this->api_key = 'API-2146621952AHX';       // edahab API APP KEY
            $this->user_id = '1007171'; // edahab Number
            $this->merchant_id = 'M0913531';       // edahab Agent Code
            $this->base_url =  'https://api.waafipay.net/asm';
        }

      
      
        // dd($user);
    }

    public function make_tokenize_payment(Request $request)
    {
      	

        $payment_phone=Str::replace('+', '', Session::get('payment_data')['payment_phone']);
        
        $combined_order = CombinedOrder::findOrFail(Session::get('combined_order_id'));
        $amount = round($combined_order->grand_total);

        $requestbody = array(
            'schemaVersion' => '1.0',
            'requestId' => '2',
            'timestamp' => carbon::now(),
            'channelName' => 'WEB',
            'serviceName' => 'API_PURCHASE',
            'serviceParams' => array(
            'merchantUid' => $this->merchant_id,
            'apiUserId' => $this->user_id,
            'apiKey' => $this->api_key,
            'paymentMethod' => 'MWALLET_ACCOUNT',
            'payerInfo' => array(
                //   'accountNo' => $payer->phone
                  'accountNo' => $payment_phone
                  
                
                ),
            'transactionInfo' => array(
                  'referenceId' => 'REF'. Str::random('5'),
                  'invoiceId' => 'INV' . Str::random('5'),
                  'amount' => round($amount, 2),
                  //'amount' => 0.5,
                  'currency' => 'USD',
                  'description' => 'direct purchase'
                )
            )
        );
        // dd($requestbody);
        // $payload = json_encode($data);
        $payload = json_encode($requestbody);
        $ch = curl_init($this->base_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));

        $result = curl_exec($ch);

        curl_close($ch);

        # PARSE THE JSON RESPONSE
        $waafipay = json_decode($result, true);
         
      	//return $waafipay;

        if ($waafipay['responseCode'] == "2001") {
            
          	$tran_id = $waafipay['params']['transactionId'];

              return (new CheckoutController)->checkout_done(Session::get('combined_order_id'), json_encode($waafipay));
        } else {
            flash(translate('Payment failed'))->error();
            return redirect()->route('cart');
        }
      	
      	

    }

    public function callback(Request $request){
      
        $paymentID = $_GET['paymentID'];
        
        $invoiceId = session()->get('edahab_invoiceId');

        $request_param = array(
          "apiKey" => $this->edahab_key,
          "invoiceId" => $invoiceId
        );
      
      	/* Encode it into a JSON string. */
      	$json = json_encode($request_param);
      	$hash = hash('SHA256', $json."QMcJbSAij5fvOx9Qlh3E7lAwKkekVl7LME0WhJ");
        
        $url = $this->base_url . '/CheckInvoiceStatus?hash='.$hash;
      
      	/* Encode it into a JSON string. */
      	$json = json_encode($request_param);
      
      	$curl = curl_init($url);
        // Tell cURL to send a POST request.
        curl_setopt($curl, CURLOPT_POST, TRUE);

        // Set the JSON object as the POST content.
        curl_setopt($curl, CURLOPT_POSTFIELDS, $json);

        // Set the JSON content-type: application/json.
        curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        // Send the request.
        $result = curl_exec($curl);
      
        $obj = json_decode($result);
      	$paymentStatus = $obj->InvoiceStatus;
      
      	//return $obj;

        if ($paymentStatus == 'Paid') {

            $this->payment::where(['id' => $request['payment_id']])->update([
                'payment_method' => 'edahab',
                'is_paid' => 1,
                'transaction_id' => $invoiceId ?? null,
            ]);

            $data = $this->payment::where(['id' => $request['payment_id']])->first();
            
            if (isset($data) && function_exists($data->success_hook)) {
                call_user_func($data->success_hook, $data);
            }

            return $this->payment_response($data,'success');
        } else {
            $payment_data = $this->payment::where(['id' => $request['payment_id']])->first();
            if (isset($payment_data) && function_exists($payment_data->failure_hook)) {
                call_user_func($payment_data->failure_hook, $payment_data);
            }
            return $this->payment_response($payment_data,'fail');
        }
    }
}