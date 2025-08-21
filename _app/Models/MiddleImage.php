<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MiddleImage extends Model
{    protected $table = 'middle_images';
    protected $fillable = ['name','photo'];
    public $timestamps = false;
}
