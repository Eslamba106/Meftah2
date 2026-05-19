<?php

namespace App\Services\OTP;

use App\Contracts\SendSms;
use Twilio\Rest\Client;

class Twillo implements SendSms
{

    public function send($to, $from, $text, $template_id)
    {
        // $sid = env("TWILIO_SID"); // Your Account SID from www.twilio.com/console
        // $token = env("TWILIO_AUTH_TOKEN"); // Your Auth Token from www.twilio.com/console
        // $type = env("TWILLO_TYPE"); // sms type

        // $client = new Client($sid, $token);
        // try {
        //     $client->messages->create(
        //         ($type == 1) ? $to : "whatsapp:" . $to, // Text this number
        //         array(
        //             'from' =>  ($type == 1) ? env('VALID_TWILLO_NUMBER') : "whatsapp:" . env('VALID_TWILLO_NUMBER'), // From a valid Twilio number
        //             'body' => $text
        //         )
        //     );
        // } catch (\Exception $e) {
        // }

        $curl = curl_init();

            $from = "Meftah Co";
            $message = $text;

            curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.releans.com/v2/message",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => "sender=$from&mobile=$to&content=$message",
            CURLOPT_HTTPHEADER => array(
                "Authorization: Bearer eyJhbGciOiJIUzI1NiJ9.eyJpZCI6IjY5YmYwZjhjLWJhYTYtNGM0OS05YmE2LTExMzZkMmIxZjY0NiIsImlhdCI6MTcxNjY0Nzg1OSwiaXNzIjoxOTAwOX0.ha0teIpSrYvq7RpL9RU5D0mxz9sSm3dSgsrNRgEVQb0"
            ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);
            echo '<pre>ac:';
            print_r($response);
            exit();
            //echo $response;
    }
}
