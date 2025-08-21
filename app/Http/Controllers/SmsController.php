<?php

namespace App\Http\Controllers;

class SmsController extends Controller
{
    public static $template_id = "6666a421d6fc05632720aab2";
    public static $auth_key = "422936AKMx5Q0DTjD6666a6acP1";

    public  static function doRequest($url = "", $method = "", $data = [], $token = "", $Authorization = "", $is_die = false)
    {
        // $settings = App\Models\PortalSettings::where('meta_key', 'api_key')->get()->first();
        // $api_key = $settings->meta_value;
        $api_key = "kzVAvNWTjIrqNAZM6minoXwyV7xnryuCeL8io3tQDY2Yo8wFkDwGjhIOMcA";
        //send request
        $curl = curl_init();
        $headers = array(
            'x-api-key: ' . $api_key,
            'token: ' . $token,
            'Authorization: ' . $Authorization
        );
        if (isset($data['is_file'])) {
            //array_push($headers,'Content-Type:multipart/form-data');
        } else {
            array_push($headers, 'Content-Type: application/json');
        }

        $params = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_HTTPHEADER => $headers,
        );
        if (strtolower($method) == "post" || strtolower($method) == "put" || strtolower($method) == "delete") {
            if (isset($data['is_file'])) {
                $data['file'] = new CURLFile(realpath("storage/" . $data['file_path']));
                $params[CURLOPT_POSTFIELDS] = $data;
            } else {
                $params[CURLOPT_POSTFIELDS] = json_encode($data);
            }
        }
        curl_setopt_array($curl, $params);
        $response = curl_exec($curl);
        curl_close($curl);
        if ($is_die) {
            print_r($response);
            die;
        }
        return json_decode($response, true);
    }

    public static function send_otp($mobile)
    {
        $params = "?template_id=" . self::$template_id . '&authkey=' . self::$auth_key . '&mobile=' . $mobile;
        $info = static::doRequest("https://api.msg91.com/api/v5/otp" . $params, 'get'); // Call doRequest using AppHelper::
    }

    public static function verify_otp($mobile, $otp)
    {
        $params = "?authkey=" . self::$auth_key . '&mobile=' . $mobile . '&otp=' . $otp;
        $info = static::doRequest("https://api.msg91.com/api/v5/otp/verify" . $params, 'get'); // Call doRequest using AppHelper::
        return $info;
    }
}
