<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;


class Admin extends Authenticatable implements JWTSubject
{
    protected $guard = 'admin';

    protected $fillable = [
        'name', 'email', 'phone', 'password', 'role_id', 'photo', 'created_at', 'updated_at', 'remember_token','shop_name'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function role()
    {
    	return $this->belongsTo('App\Models\Role')->withDefault(function ($data) {
            foreach($data->getFillable() as $dt){
                $data[$dt] = __('Deleted');
            }
        });
    }

    public function IsSuper(){
        if ($this->id == 1 || $this->id == 2) {
           return true;
        }
        return false;
    }

    // public function sectionCheck($value){
    //     $sections = explode(" , ", $this->role->section);
    //     if (in_array($value, $sections)){
    //         return true;
    //     }else{
    //         return false;
    //     }
    // }

    public function sectionCheck($value)
{
    // Split the sections string into an array
    $sections = array_map('trim', explode(',', $this->role->section));

    // Check if the $value is 'manage_staffs' or exists in the $sections array
    if ( $value === 'roles') {
        // You can either explicitly allow or deny access to 'manage_staffs'
        return true; // or false depending on the condition you want
    }

    // Check if the value exists in the array of sections
    return in_array($value, $sections);
}

public function getJWTIdentifier()
{
    return $this->getKey();
}

public function getJWTCustomClaims()
{
    return [];
}

}
