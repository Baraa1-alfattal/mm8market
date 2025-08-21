<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
    protected $fillable = ['name', 'name_ar', 'name_fr', 'name_tr', 'name_ch', 'slug'];
    public $timestamps = false;

    public function blogs()
    {
        return $this->hasMany('App\Models\Blog', 'category_id');
    }

    public function setSlugAttribute($value)
    {
        $this->attributes['slug'] = str_replace(' ', '-', $value);
    }
}
