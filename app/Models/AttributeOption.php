<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttributeOption extends Model
{
    protected $fillable = ['attribute_id', 'name', 'name_ar', 'name_tr', 'name_fr', 'name_ch'];

    public function attribute()
    {
        return $this->belongsTo(Attribute::class)->withDefault(function ($data) {
            foreach ($data->getFillable() as $dt) {
                $data[$dt] = __('Deleted');
            }
        });
    }
}
