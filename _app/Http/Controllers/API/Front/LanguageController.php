<?php

namespace App\Http\Controllers\API\Front;

use App\Http\Controllers\Controller;
use App\Models\Language;

class LanguageController extends Controller
{

    public function get_languages()
    {
        $languages = Language::select('id', 'is_default', 'language')->orderBy('id')->get();
        if ($languages->isEmpty()) {
            return response()->json(array('success' => false, 'data' => $languages, 'message' => 'Empty record.', 'total_record' => $languages->count()),422);
        } else {
            return response()->json(array('success' => true, 'data' => $languages, 'message' => 'Returned all data.', 'total_record' => $languages->count()));
        }
    }
}
