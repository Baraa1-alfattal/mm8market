<?php

namespace App\Http\Controllers\API\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;

class CountryController extends Controller
{
    public function allCountries()
    {
        $countries = Country::all();
        return response()->json(array('success' => true, 'countries' => $countries));
    }
}
