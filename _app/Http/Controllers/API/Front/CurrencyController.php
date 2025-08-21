<?php

namespace App\Http\Controllers\API\Front;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function allCurrencies(Request $request)
    {
        $currencies = Currency::all();
        foreach ($currencies as $value) {
            if($request->lang && $request->lang != "en")
                $value->name = $value["name_$request->lang"];
            $num = round((float)$value->value);
            unset($value->name_ar);
            unset($value->name_fr);
            unset($value->name_ch);
            unset($value->name_tr);
        }
        return $currencies;
    }
}
