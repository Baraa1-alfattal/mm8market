<?php

namespace App\Http\Controllers\Admin;

use App\Models\Socialsetting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Validator;

class SocialSettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }
    
     protected $rules =
    [
        'facebook_icon' => 'mimes:jpeg,jpg,png,svg',
        'instagram_icon' => 'mimes:jpeg,jpg,png,svg',
        'snapchat_icon' => 'mimes:jpeg,jpg,png,svg',

    ];
    

    // Spcial Settings All post requests will be done in this method
    public function socialupdate(Request $request)
    {
        //--- Validation Section

        //--- Validation Section Ends

        //--- Logic Section
        $input = $request->all(); 
        $data = Socialsetting::findOrFail(1);   
        $data->update($input);
        //--- Logic Section Ends
        cache()->forget('socialsettings');
        //--- Redirect Section        
        $msg = 'Data Updated Successfully.';
        return response()->json($msg);      
        //--- Redirect Section Ends               

    }


    // Spcial Settings All post requests will be done in this method
    public function socialupdateall(Request $request)
    {
        //--- Validation Section
        $validator = Validator::make($request->all(), $this->rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        //--- Logic Section
        else {
            $input = $request->all(); 
            $data = Socialsetting::findOrFail(1);   
            if ($request->f_status == ""){
                $input['f_status'] = 0;
            }
            if ($request->t_status == ""){
                $input['t_status'] = 0;
            }
            if ($request->g_status == ""){
                $input['g_status'] = 0;
            }
            if ($request->l_status == ""){
                $input['l_status'] = 0;
            }
            if ($request->d_status == ""){
                $input['d_status'] = 0;
            }
            if ($request->snapchat_status == ""){
                $input['snapchat_status'] = 0;
            }
            if ($request->instagram_status == ""){
                $input['instagram_status'] = 0;
            }
            
            if ($file = $request->file('facebook_icon')) {
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $data->upload($name, $file, $data->facebook_icon);
                $input['facebook_icon'] = $name;
            }
            
            if ($file = $request->file('instagram_icon')) {
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $data->upload($name, $file, $data->instagram_icon);
                $input['instagram_icon'] = $name;
            }
            
             if ($file = $request->file('snapchat_icon')) {
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $data->upload($name, $file, $data->snapchat_icon);
                $input['snapchat_icon'] = $name;
            }
            
            $data->update($input);
            //--- Logic Section Ends
            cache()->forget('socialsettings');
            //--- Redirect Section        
            $msg = 'Data Updated Successfully.';
            return response()->json($msg);      
            //--- Redirect Section Ends   
            
        }

    }


    public function index()
    {
    	$data = Socialsetting::findOrFail(1);
        return view('admin.socialsetting.index',compact('data'));
    }

    public function facebook()
    {
    	$data = Socialsetting::findOrFail(1);
        return view('admin.socialsetting.facebook',compact('data'));
    }

    public function google()
    {
    	$data = Socialsetting::findOrFail(1);
        return view('admin.socialsetting.google',compact('data'));
    }


    public function facebookup($status)
    {
        $data = Socialsetting::findOrFail(1);
        $data->f_check = $status;
        $data->update();
        cache()->forget('socialsettings');
    }

    public function googleup($status)
    {
        
        $data = Socialsetting::findOrFail(1);
        $data->g_check = $status;
        $data->update();
        cache()->forget('socialsettings');
    }

}
