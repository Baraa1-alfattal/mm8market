<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeviceToken extends Model

{

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'device_tokens';

    protected $fillable = ['id', 'user_id', 'android_token', 'ios_token', 'created_at', 'updated_at','web_token'];

    /** BelongsTo */
    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public static function StoreDeviceToken($device_token, $device_type, $user_id)
    {
        $device_array = ['user_id' => $user_id];
        $old_token = Devicetoken::where('user_id', $user_id);

        if ($device_type == 'android') {
            $device_array['android_token'] = $device_token;
            $old_token = $old_token->where('android_token', $device_token);
        } else {
            $device_array['ios_token'] = $device_token;
            $old_token = $old_token->where('ios_token', $device_token);
        }

        if (empty($old_token->first())) Devicetoken::create($device_array);
    }
}
