<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = ['title','title_ar','title_tr','title_fr','title_ch', 'details','details_ar','details_tr','details_fr','details_ch'];
    public $timestamps = false;
}
