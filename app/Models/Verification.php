<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Verification extends Model
{
     protected $fillable = [
        'activity_id',
        'user_id', 'attachments','text','admin_warning',
        'warning_reason','status',
        'shop_name',
        'commercial_license',
        'owner_name',
        'owner_mobile',
        'owner_email',
        'manager_name',
        'manager_mobile',
        'manager_email',
        'land_phone',
        'shop_email',
        'seal',
        'id_nationality',
        'address',
        'latitude',
        'longitude',
        'category_id',
        'other',
        'iban',
        'branch_name',
        'package_id',
        'payment_method'
    ];

    public function user()
    {
    	return $this->belongsTo('App\Models\User')->withDefault(function ($data) {
			foreach($data->getFillable() as $dt){
				$data[$dt] = __('Deleted');
			}
		});
    }

}
