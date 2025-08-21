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
  

}
