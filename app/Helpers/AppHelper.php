<?php

namespace App\Helpers;

use App\Models\Currency;

class AppHelper
{

    static function get_currency($currency_id)
    {
        if ($currency_id != '') {
            $curr = Currency::find($currency_id)->value;
            if (!$curr) {
                $curr = Currency::where('is_default', '=', 1)->first()->value;
            }
        } else {
            $curr = Currency::where('is_default', '=', 1)->first()->value;
        }
        return $curr;
    }

    static function get_currency_sign($currency_id)
    {
        if ($currency_id != '') {
            $curr = Currency::find($currency_id)->sign;
            if (!$curr) {
                $curr = Currency::where('is_default', '=', 1)->first()->sign;
            }
        } else {
            $curr = Currency::where('is_default', '=', 1)->first()->sign;
        }
        return $curr;
    }

    public static function SendSMS($mobile, $otp)
    {




        try {
            $authkey = "384251AoQRtcy3Y6700f763P1";
            $templateId = "63638a84d6fc050d8514e5f7";
            //$authkey = "428293AccdhijqU66bdf65cP1";
            //$templateId = "66bdf611d6fc053f656b32f2";
            $params = "?template_id=" . $templateId . '&authkey=' . $authkey . '&mobile=' . $mobile;

            // Construct the URL with the authkey and template_id values
            $url = "https://api.msg91.com/api/v5/otp" . $params;

            // Initialize cURL
            $curl = curl_init();

            // Set up cURL options
            curl_setopt_array($curl, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
                CURLOPT_POSTFIELDS => json_encode(["OTP" => $otp]),
                CURLOPT_HTTPHEADER => [
                    "Content-Type: application/JSON"
                ],
            ]);

            // return '12';




            $response = json_decode(curl_exec($curl), true);

            return $response['type'] == 'success' ? true : false;
        } catch (\Throwable $th) {
            // ErrorLogs::addToLog('send Verification Code', json_encode($th), ['mobile' => $mobile, 'token' => $otp]);
            return false;
        }
    }
}
