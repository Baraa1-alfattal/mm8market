<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use DateTimeInterface;

class UserAddresses extends Model
{
    protected $casts = [
        'created_at'  => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s'
    ];
    
    // public $timestamps = false;
    // protected $hidden = ['timestamp', 'timestamp_update'];
    // public $timezone ='Asia/Dubai';
    protected $fillable = ['kind', 'name', 'phone', 'postal_code', 'country', 'city', 'street', 'note', 'user_id', 'created_at', 'updated_at', 'isValidAddress', 'latitude', 'longitude'];
    
    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function order()
    {
        return $this->belongsTo('App\Models\Order', 'address_id')->withDefault(function ($data) {
            foreach ($data->getFillable() as $dt) {
                $data[$dt] = __('Deleted');
            }
        });
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country', 'id');
    }
}
