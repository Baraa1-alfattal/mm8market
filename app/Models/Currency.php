<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $fillable = ['name', 'sign', 'value'];
    public $timestamps = false;

    protected $casts = [
        'value' => 'decimal:2',
    ];
    static function get_currency_sign_name()
    {

        $curr = ['name' => Currency::where('is_default', '=', 1)->first()->name, 'sign' => Currency::where('is_default', '=', 1)->first()->sign];

        return $curr;
    }

    static function get_currency($currency_id)
    {
        if ($currency_id != '') {
            $curr = ['name' =>  Currency::find($currency_id)->name, 'sign' =>  Currency::find($currency_id)->sign];
            if (!$curr) {
                $curr = ['name' => Currency::where('is_default', '=', 1)->first()->name, 'sign' => Currency::where('is_default', '=', 1)->first()->sign];
            }
        } else {
            $curr = ['name' => Currency::where('is_default', '=', 1)->first()->name, 'sign' => Currency::where('is_default', '=', 1)->first()->sign];
        }
        return $curr;
    }
    static function get_currency_name($currency_id)
    {
        if ($currency_id != '') {
            $curr = Currency::find($currency_id)->name;
            if (!$curr) {
                $curr = Currency::where('is_default', '=', 1)->first()->name;
            }
        } else {
            $curr = Currency::where('is_default', '=', 1)->first()->name;
        }
        return $curr;
    }

    static function get_currency_for_checkout($currency_id)
    {
        if ($currency_id != '') {
            $curr = Currency::find($currency_id);
            if (!$curr) {
                $curr = Currency::where('is_default', '=', 1)->first()->value;
            }
        } else {
            $curr = Currency::where('is_default', '=', 1)->first()->value;
        }
        return $curr;
    }
    static function get_currency_sign_for_checkout($currency_id)
    {
        if ($currency_id != '') {
            $curr = Currency::find($currency_id);
            if (!$curr) {
                $curr = Currency::where('is_default', '=', 1)->first()->sign;
            }
        } else {
            $curr = Currency::where('is_default', '=', 1)->first()->sign;
        }
        return $curr;
    }
    
        static function get_currency_for_checkout2($currency_id)
    {
        $currency = Currency::find($currency_id);
    
        if (!$currency) {
            $currency = Currency::where('is_default', '=', 1)->first();
        }
    
        return $currency->value ?? 0; // Return the value or a default value if not found
    }
    
    static function get_currency_sign_for_checkout2($currency_id)
    {
        $currency = Currency::find($currency_id);
    
        if (!$currency) {
            $currency = Currency::where('is_default', '=', 1)->first();
        }
    
        return $currency->sign ?? ''; // Return the sign or an empty string if not found
    }
}
