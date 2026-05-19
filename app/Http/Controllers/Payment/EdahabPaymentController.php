<?php

namespace App\Http\Controllers\Payment;

use App\Models\PaymentRequest;
use App\Models\User;
use App\Traits\Processor;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\CombinedOrder;
use App\Http\Controllers\CheckoutController;
use Session;
use App\Models\Cart;
use Auth;

class EdahabPaymentController extends Controller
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
       
      
   
     
            $this->edahab_key = env('EDAHAD_API_KEY');       // edahab API APP KEY
            $this->edahab_number =   env('EDAHAD_PHONE'); // edahab Number
            $this->agent_code = env('EDAHAD_AGENT_CODE');       // edahab Agent Code
            
            $this->base_url = 'https://edahab.net/api/api';
           //$this->base_url = 'https://edahab.net/sandbox/api';
            // }
            // else
            // {
            //     $this->base_url = 'https://edahab.net/sandbox/api';
            // }
            // echo $this->config_values->mode;die;
            
       

        // $this->payment = $payment;
        // $this->user = $user;
    }

    // public function make_tokenize_payment(Request $request)
    // {
        
    //     $payment_phone=Str::replace('+252', '', Session::get('payment_data')['payment_phone']);
        
        
    //     $callbackURL = route('edahab.callback', ['payment_id' => Session::get('combined_order_id')]);

    //     $combined_order = CombinedOrder::findOrFail(Session::get('combined_order_id'));
    //     $amount = round($combined_order->grand_total);

    //     $requestbody = array(
    //         "apiKey" => $this->edahab_key,
    //         'amount' => round($amount, 2),
            
    //          'edahabNumber' => $payment_phone,
    //         //'edahabNumber' => "628601212"??"252618601212"??"621152973",
    //         'agentCode' => $this->agent_code,
    //         'returnUrl' => $callbackURL
    //     );
        
    //     // dd($requestbody);
        
    //     /* Encode it into a JSON string. */
    //     $json = json_encode($requestbody, JSON_UNESCAPED_SLASHES);

    //     $hashed = hash('SHA256', $json."ViBuuqeNYtVJWxc9SV1jlNipvfGV4Z8LeAPJPE");

    //     // dd($hashed);
    //     $url = $this->base_url . '/IssueInvoice?hash=' . $hashed;
      
    //   	$curl = curl_init($url);
    //     // Tell cURL to send a POST request.
    //     curl_setopt($curl, CURLOPT_POST, TRUE);
        
    //     // Set the JSON object as the POST content.
    //     curl_setopt($curl, CURLOPT_POSTFIELDS, $json);
        
    //     // Set the JSON content-type: application/json.
    //     curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    //     // Send the request.
    //     $result = curl_exec($curl);
    //     curl_close($curl);

    //     //  dd($result);
          
    //     //return $result;
      
    //     // Get the InvoiceId from the API response and store it in your database.
    //   	//"InvoiceId":1562639,"StatusCode":0,"RequestId":5919956,"StatusDescription":"Success","ValidationErrors":null
    //     //   {"InvoiceId":"6f60c507c7214e66a10c07d9f68ffa1a","StatusCode":0,"RequestId":6957982,"StatusDescription":"Success","ValidationErrors":null}
    //   	$obj = json_decode($result,true);
        
        
    //     $invoiceId = (string)$obj['InvoiceId'];
    //     // dd($invoiceId);
    //     if(empty($invoiceId))
    //     {
    //       flash(translate('Wrong phone number'))->error();
    //         return redirect()->route('checkout.shipping_info');
    //     }
    //   	session()->put('edahab_invoiceId', $invoiceId);
    //   	$url = 'https://edahab.net/api/payment?invoiceId='.$invoiceId;
      
    //     return redirect($url);
    public function make_tokenize_payment(Request $request)
    {
        // dd(Session::get('payment_data')['payment_phone']);
        // Clean up the phone number
        // $payment_phone = Str::replace('+252', '', Session::get('payment_data')['payment_phone']);
        $phone = Session::get('phone');
        if (str_starts_with($phone, '+252')) {
            $payment_phone = Str::replace('+252', '', $phone);
        } elseif (str_starts_with($phone, '252')) {
            $payment_phone = Str::replace('252', '', $phone);
        } else {
            $payment_phone = $phone;
        }

        // dd($phone);
        dd($payment_phone);
        // Generate the callback URL
        $callbackURL = route('edahab.callback', ['payment_id' => Session::get('combined_order_id')]);
    
        // Get the combined order and calculate the amount
        $combined_order = CombinedOrder::findOrFail(Session::get('combined_order_id'));
        $amount = round($combined_order->grand_total);
    
        // Prepare the request body for the API
        $requestbody = array(
            "apiKey" => $this->edahab_key,
            'amount' => round($amount, 2),
            'edahabNumber' => $payment_phone,
            'agentCode' => $this->agent_code,
            'returnUrl' => $callbackURL
        );
        
        // Convert the request body to JSON
        $json = json_encode($requestbody, JSON_UNESCAPED_SLASHES);
    
        // Generate the hash for security
        $hashed = hash('SHA256', $json . "ViBuuqeNYtVJWxc9SV1jlNipvfGV4Z8LeAPJPE");
    
        // Build the URL with the hash
        $url = $this->base_url . '/IssueInvoice?hash=' . $hashed;
    
        // Initialize cURL
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_POST, TRUE);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $json);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    
        // Execute the cURL request and close the connection
        $result = curl_exec($curl);
        curl_close($curl);
    
        // Decode the API response
        $obj = json_decode($result, true);
        // dd($obj);
        // Check if the API returned an error
        if (isset($obj['StatusCode']) && $obj['StatusCode'] != 0) {
            // Log the error or handle it as needed
            flash(translate('API Error: ' . $obj['StatusDescription']))->error();
            return redirect()->route('checkout.shipping_info');
        }
    
        // Get the InvoiceId from the API response
        if (isset($obj['InvoiceId'])) {
            $invoiceId = (string)$obj['InvoiceId'];
            session()->put('edahab_invoiceId', $invoiceId);
            $url = 'https://edahab.net/api/payment?invoiceId=' . $invoiceId;
            return redirect($url);
        } else {
            flash(translate('There was an error processing your request. Please try again later.'))->error();
            return redirect()->route('checkout.shipping_info');
        }
    }
    
    // // }
    // public function make_tokenize_payment(Request $request)
    // {
    //     // Clean up the phone number
    //     // $payment_phone = '+252618601212';
    //     $payment_phone = Str::replace('+252', '', Session::get('payment_data')['payment_phone']);
        
    //     // Generate the callback URL
    //     $callbackURL = route('edahab.callback', ['payment_id' => Session::get('combined_order_id')]);
    
    //     // Get the combined order and calculate the amount
    //     $combined_order = CombinedOrder::findOrFail(Session::get('combined_order_id'));
    //     $amount = round($combined_order->grand_total);
    
    //     // Prepare the request body for the API
    //     $requestbody = array(
    //         "apiKey" => $this->edahab_key,
    //         'amount' => round($amount, 2),
    //         'edahabNumber' => $payment_phone,
    //         'agentCode' => $this->agent_code,
    //         'returnUrl' => $callbackURL
    //     );
        
    //     // Convert the request body to JSON
    //     $json = json_encode($requestbody, JSON_UNESCAPED_SLASHES);
    
    //     // Generate the hash for security
    //     $hashed = hash('SHA256', $json . "ViBuuqeNYtVJWxc9SV1jlNipvfGV4Z8LeAPJPE");
    
    //     // Build the URL with the hash
    //     $url = $this->base_url . '/IssueInvoice?hash=' . $hashed;
    
    //     // Initialize cURL
    //     $curl = curl_init($url);
    //     curl_setopt($curl, CURLOPT_POST, TRUE);
    //     curl_setopt($curl, CURLOPT_POSTFIELDS, $json);
    //     curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    
    //     // Execute the cURL request and close the connection
    //     $result = curl_exec($curl);
    //     curl_close($curl);
    
    //     // Decode the API response
    //     $obj = json_decode($result, true);
    //     dd($obj);
    //     // Check if the 'InvoiceId' exists in the response
    //     if (isset($obj['InvoiceId'])) {
    //         $invoiceId = (string)$obj['InvoiceId'];
    //         session()->put('edahab_invoiceId', $invoiceId);
    //         $url = 'https://edahab.net/api/payment?invoiceId=' . $invoiceId;
    //         return redirect($url);
    //     } else {
    //         // Handle the case where 'InvoiceId' is not set
    //         flash(translate('There was an error processing your request. Please try again later.'))->error();
    //         return redirect()->route('checkout.shipping_info');
    //     }
    // }
    
    public function callback(Request $request){
      
        $paymentID = $_GET['payment_id'];
        
        $invoiceId = session()->get('edahab_invoiceId');

        $request_param = array(
          "apiKey" => $this->edahab_key,
          "invoiceId" => $invoiceId
        );
      
      	/* Encode it into a JSON string. */
      	$json = json_encode($request_param);
      	$hash = hash('SHA256', $json."5EKe0VjnOYl9GXn1iQjP4ytTwm929Lc2q1OWIM");
        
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

            $carts = Cart::where('user_id', Auth::user()->id)->get();
            if (count($carts) > 0) {
                Cart::where('user_id', Auth::user()->id)->delete();
            }
            
          	return (new CheckoutController)->checkout_done($paymentID, json_encode($obj));
        } else {
            flash(translate('Payment failed'))->error();
            return redirect()->route('cart');
        }
    }
}