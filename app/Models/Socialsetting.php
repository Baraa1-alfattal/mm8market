<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Socialsetting extends Model
{
    protected $fillable = ['facebook', 'twitter', 'gplus', 'linkedin', 'dribble', 'f_status', 't_status', 'g_status', 'l_status', 'd_status','f_check','g_check','fclient_id','fclient_secret','fredirect','gclient_id','gclient_secret','gredirect','snapchat','instagram','instagram_status','snapchat_status', 'facebook_icon', 'instagram_icon','snapchat_icon'];
    public $timestamps = false;
    
     public function upload($name, $file, $oldname)
    {
        $file->move('assets/images', $name);
        if ($oldname != null) {
            if (file_exists(public_path() . '/assets/images/' . $oldname)) {
                unlink(public_path() . '/assets/images/' . $oldname);
            }
        }
    }
}
