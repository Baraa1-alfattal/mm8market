<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title','title_ar','title_tr','title_fr','title_ch',
        'slug', 'details','details_ar','details_tr','details_fr','details_ch',
        'meta_tag', 'meta_description'
    ];
    public $timestamps = false;
}
