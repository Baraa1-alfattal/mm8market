<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'user_id', 'title', 'title_ar', 'title_tr', 'title_fr', 'title_ch',
        'details', 'details_ar', 'details_tr', 'details_fr', 'details_ch', 'photo'
    ];
    public $timestamps = false;
}
