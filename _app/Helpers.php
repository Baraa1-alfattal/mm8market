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
  
  
  public static function doRequest ($url = "", $method = "", $data = [],$token = "",$Authorization = "",$is_die = false)
{
    //get api key
    /*$settings = App\Models\PortalSettings::where('meta_key', 'api_key')->get()->first();
    $api_key = $settings->meta_value;*/
    $api_key = "kzVAvNWTjIrqNAZM6minoXwyV7xnryuCeL8io3tQDY2Yo8wFkDwGjhIOMcA";
    //send request
    $curl = curl_init();
    $headers = array(
        'x-api-key: ' . $api_key,
        'token: '.$token,
        'Authorization: '.$Authorization
    );
    if(isset($data['is_file'])){
        //array_push($headers,'Content-Type:multipart/form-data');
    }else{
        array_push($headers,'Content-Type: application/json');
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
    if (strtolower($method) == "post" || strtolower($method)=="put" || strtolower($method)=="delete") {
        if(isset($data['is_file'])){
            $data['file'] = new CURLFile(realpath("storage/".$data['file_path']));
            $params[CURLOPT_POSTFIELDS] = $data;
        }else {
            $params[CURLOPT_POSTFIELDS] = json_encode($data);
        }
    }
    curl_setopt_array($curl, $params);
    $response = curl_exec($curl);
    curl_close($curl);
    if($is_die) {
        print_r($response);
        die;
    }
    return json_decode($response, true);


}

}
