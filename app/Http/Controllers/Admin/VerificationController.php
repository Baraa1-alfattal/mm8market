<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Datatables;
use App\Models\Verification;
use App\Models\Subscription;
use App\Models\UserSubscription;
use App\Models\Package;

class VerificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    //*** JSON Request
    public function datatables($status)
    {
        if($status == 'Pending'){
            $datas = Verification::where('status','=','Pending')->get();
        }
        else{
           $datas = Verification::where('status','!=','Pending')->get();
        }
         
         return Datatables::of($datas)
                            ->addColumn('name', function(Verification $data) {
                                $name = isset($data->user->owner_name) ? '<a href="'. route('admin-vendor-show',$data->user->id) .'" target="_blank">'.$data->user->owner_name.'</a>' : 'Removed';
                                return  $name;
                            })
                            ->addColumn('email', function(Verification $data) {
                                $name = isset($data->user->email) ? $data->user->email : 'Removed';
                                return  $name;
                            })
                            ->editColumn('text', function(Verification $data) {
                                $details = mb_strlen($data->text,'utf-8') > 250 ? mb_substr($data->text,0,250,'utf-8').'...' : $data->text;
                                return  $details;
                            })
                            ->addColumn('status', function(Verification $data) {
                                $class = $data->status == 'Pending' ? '' : ($data->status == 'Verified' ? 'drop-success' : 'drop-danger');
                                $s = $data->status == 'Verified' ? 'selected' : '';
                                $ns = $data->status == 'Declined' ? 'selected' : '';
                                return '<div class="action-list"><select class="process select vendor-droplinks '.$class.'">'.
                                 '<option value="'. route('admin-vr-st',['id1' => $data->id, 'id2' => 'Pending']).'" '.$s.'>Pending</option>'.
                                '<option value="'. route('admin-vr-st',['id1' => $data->id, 'id2' => 'Verified']).'" '.$s.'>Verified</option>'.
                                '<option value="'. route('admin-vr-st',['id1' => $data->id, 'id2' => 'Declined']).'" '.$ns.'>Declined</option></select></div>';
                            }) 
                            ->addColumn('action', function(Verification $data) {
                                return '<div class="action-list"><a href="javascript:;" class="set-gallery" data-toggle="modal" data-target="#setgallery"><input type="hidden" value="'.$data->id.'"><i class="fas fa-paperclip"></i> View Attachments</a><a href="javascript:;" data-href="' . route('admin-vr-delete',$data->id) . '" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i></a></div>';
                            }) 
                            ->rawColumns(['name','status','action'])
                            ->toJson(); //--- Returning Json Data To Client Side
    }

    public function index()
    {
        return view('admin.verify.index');
    }

    public function pending()
    {
        return view('admin.verify.pending');
    }

    // public function show()
    // {
    //     $data[0] = 0;
    //     $id = $_GET['id'];
    //     $prod1 = Verification::findOrFail($id);
    //     $prod = explode(',', $prod1->attachments);
    //     if(count($prod))
    //     {
    //         $data[0] = 1;
    //         $data[1] = $prod;
    //         $data[2] = $prod1->text;
    //         $data[3] = ''.route('admin-vr-st',['id1' => $prod1->id, 'id2' => 'Verified']).'';
    //         $data[4] = ''.route('admin-vr-st',['id1' => $prod1->id, 'id2' => 'Declined']).'';
    //     }
    //     return response()->json($data);              
    // }  

 public function show()
    {
        
        
        $data[0] = 0;
        $id = $_GET['id'];
        $prod1 = Verification::findOrFail($id);
        $prod = explode(',', $prod1->attachments);
        if(count($prod))
        {
            $data[0] = 1;
            $data[1] = $prod;
            $data[2] = $prod1->text;
            $data[3] = ''.route('admin-vr-st',['id1' => $prod1->id, 'id2' => 'Verified']).'';
            $data[4] = ''.route('admin-vr-st',['id1' => $prod1->id, 'id2' => 'Declined']).'';
            if(empty($prod1->other)){
                $data['activity'] = (!empty($prod1->category)) ? $prod1->category->name:'';
            }else {
                $data['activity'] = $prod1->other;
            }
            
            $data['shop_name'] = $prod1->shop_name;
            $data['commercial_license'] = $prod1->commercial_license;
            $data['owner_name'] = $prod1->owner_name;
            
            $data['owner_mobile'] = $prod1->owner_mobile;
            $data['owner_email'] = $prod1->owner_email;
            $data['manager_name'] = $prod1->manager_name;
            $data['manager_mobile'] = $prod1->branch_name;
            $data['manager_email'] = $prod1->manager_email;
            $data['land_phone'] = $prod1->land_phone;
            $data['shop_email'] = $prod1->shop_email;
            $data['seal'] = $prod1->seal;
            $data['id_nationality'] = $prod1->id_nationality;
            $data['address'] = $prod1->address;
            $data['latitude'] = $prod1->latitude;
            $data['longitude'] = $prod1->longitude;
            $data['iban'] = $prod1->iban;
            $package = Subscription::findOrFail($prod1->package_id);
        $data['package_id'] = $prod1->package_id;
        $data['package_title'] = $package->title;
        }
        return response()->json($data);              
    }  


    public function edit($id)
    {
        $data = Order::find($id);
        return view('admin.order.delivery',compact('data'));
    }


    //*** POST Request
    public function update(Request $request, $id)
    {
        
       
        //--- Logic Section
        $data = Order::findOrFail($id);

        $input = $request->all();


        // Then Save Without Changing it.
            $input['status'] = "completed";
            $data->update($input);
            //--- Logic Section Ends
    

        //--- Redirect Section          
        $msg = 'Status Updated Successfully.';
        return response()->json($msg);    
        //--- Redirect Section Ends     

    }


    //*** GET Request
public function status($id1, $id2)
{
    $verification = Verification::findOrFail($id1);

    // Retrieve the UserSubscription record
    // $userSubscription = UserSubscription::where('package_id', $verification->package_id)->first();

    // if (!$userSubscription) {
    //     // Create a new UserSubscription record if it doesn't exist
      
    // }

   

    // Update the status in Verification
    $verification->status = $id2;
    $verification->save();
    
    
    if($verification->status=='Verified'){
     $userSubscription = new UserSubscription();
    $userSubscription->subscription_id = $verification->package_id;
    $package = Subscription::where('id','=',$verification->package_id)->first();
    $userSubscription->user_id = $verification->user_id;
    $userSubscription->subscription_id = $verification->package_id;
    $userSubscription->title =  $package->title;
    $userSubscription->currency =  $package->currency;
    $userSubscription->currency_code =  $package->currency_code;
    $userSubscription->price =  $package->price;
    $userSubscription->days =  $package->days;
    $userSubscription->allowed_products =  $package->allowed_products;
    $userSubscription->method =  'Free';
    $userSubscription->details =  $package->details;
    $userSubscription->status =  1;

    // Save the changes to UserSubscription
    $userSubscription->save();
}
    // Return success response
    $msg[0] = 'Status Updated Successfully.';
    return response()->json($msg);
}



    //*** GET Request
    public function destroy($id)
    {
        $data = Verification::findOrFail($id);
        $photos =  explode(',',$data->attachments);
        foreach($photos as $photo){
            unlink(public_path().'/assets/images/attachments/'.$photo);
        }
        $data->delete();
        //--- Redirect Section     
        $msg = 'Data Deleted Successfully.';
        return response()->json($msg);      
        //--- Redirect Section Ends    

    }






}
