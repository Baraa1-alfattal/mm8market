<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\PortalSettings;
use App\Models\User;
use App\Models\VendorOrder;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Validator;
use App\Models\Order;
use App\Models\Blog;
use App\Models\Product;
use App\Models\Counter;
use Illuminate\Support\Carbon;
use DB;


class PortalController extends Controller
{
    /**
     * PortalController constructor.
     */
    public function __construct()
    {

    }
    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        //variable
        $success = false;
        $message = "User is not exist";
        $is_vendor = 0;
        $token = "";
        //parameters
        $main_id = $request->get('main_id');
        if(empty($main_id)){
            return response()->json(
                [
                    'success'=>false,
                    'message'=>'Invalid id'
                ]
            );
        }
        //check for admin
        $admin_details = $this->get_admin_details($main_id);
        if ($admin_details) {
            //set success
            $success = true;
            //set access token
            $get_access_token = $this->generate_access_token();
            if(empty($admin_details->login_token)) {
                $admin_details->login_token = $get_access_token;
                $admin_details->save();
                $token = $get_access_token;
            }else{
                $token = $admin_details->login_token;
            }
        }
        //check for vendor
        if (!$success) {
            $is_vendor = 1;
            $vendor_details = $this->get_vendor_details($main_id);
            if($vendor_details){
                $success = true;
                //check for email verified
                if($vendor_details->email_verified=='No'){
                //if(1!=1){
                    $success = false;
                    $message = "Your Email is not Verified!";
                }
                //check for ban
                elseif($vendor_details->ban==1){
                //elseif(1!=1){
                    $success = false;
                    $message = "Your Account Has Been Banned.";
                }
                //check if is active
                /*elseif($vendor_details->is_vendor!=2){
                //elseif(1!=1){
                    $success = false;
                    $message = "Your Account is not active.";
                }*/else{
                    $get_access_token = $this->generate_access_token();
                    if(empty($vendor_details->login_token)) {
                        //set access token
                        $vendor_details->login_token = $get_access_token;
                        $vendor_details->save();
                        $token = $get_access_token;
                    }else {
                        $token = $vendor_details->login_token;
                    }
                }
                //remove token
                if(!$success){
                    $vendor_details->login_token = "";
                    $vendor_details->save();
                }
            }
        }
        //response
        if ($success) {
            return response()->json([
                'message' => 'User was logged successfully.',
                'success' => $success,
                'is_vendor' => $is_vendor,
                'token'=>$token
            ]);
        }
        return response()->json([
            'message' => $message,
            'success' => $success,
            'is_vendor' => $is_vendor,
            'token'=>''
        ]);
    }

    /**
     * @param $main_id
     * @return bool
     */
    function get_admin_details($main_id)
    {
        $success = false;
        $get_email = Admin::where('main_id', $main_id)
            ->first();
        if ($get_email) {
            $success = $get_email;
        }
        return $success;

    }

    /**
     * @param $main_id
     * @return bool
     */
    function get_vendor_details($main_id)
    {
        $success = false;
        $get_email = User::where('main_id', $main_id)
            ->first();
        if ($get_email) {
            $success = $get_email;
        }
        return $success;

    }
    /**
     * @return string
     */
    function generate_access_token(){
        $token = openssl_random_pseudo_bytes(32) . time();
        $token = bin2hex($token);
        return $token;
    }
    function set_login(Request $request){
        $has_account = false;
        $token = $request->get('token');
        if(empty($token)){
            return response()->json(['success'=>false,'message'=>'unauthorized'],401);
        }
        //logout
        Auth::guard('web')->logout();
        Auth::guard('admin')->logout();
        //check is admin
        $admin_details = Admin::where('login_token',$token)->first();
        if(!empty($admin_details)){
            $has_account = true;
            Auth::guard('admin')->loginUsingId($admin_details->id,true);
            $request->session()->regenerate();
            return redirect(route('admin.dashboard'));
        }
        //check is vendor
        $vendor_details = User::where('login_token',$token)->where('is_vendor',2)->first();
        if(!empty($vendor_details)){
            $has_account = true;
            Auth::guard('web')->loginUsingId($vendor_details->id,true);
            $request->session()->regenerate();
            return redirect(route('vendor-dashboard'));
        }
        //if token is not valid
        if(!$has_account){
            return response()->json(['success'=>false,'message'=>'unauthorized'],401);
        }

    }
    function logout(Request $request){
        $token = $request->get('token');
        if(empty($token)){
            return response()->json(['success'=>false,'message'=>'unauthorized'],401);
        }
        //get main id
        $theOtherKey    = PortalSettings::where('meta_key','cipher_key')->first();
        if(empty($theOtherKey)){
            $theOtherKey = "";
        }else{
            $theOtherKey = $theOtherKey->meta_value;
        }
        $newEncrypter   = new \Illuminate\Encryption\Encrypter ($theOtherKey,'AES-256-CBC');
        $main_id      = $newEncrypter->decrypt($token);

        //unset token
        //check is admin
        $admin_details = Admin::where('main_id',$main_id)->first();
        if(!empty($admin_details)) {
            $admin_details->login_token = NULL;
            $admin_details->save();
        }
        //check is vendor
        $vendor_details = User::where('main_id',$main_id)->first();
        if(!empty($vendor_details)){
            $vendor_details->login_token = NULL;
            $vendor_details->save();
        }
        //logout
        Auth::guard('web')->logout();
        Auth::guard('admin')->logout();
        //return redirect()->away("https://classification.allin1uae.com/en/p-logout?token=$token");
        header("Location: https://classification.allin1uae.com/en/p-logout?token=$token");
    }
    public function change_password(Request $request){
        $message_result = [];
        //check validation
        $validator = Validator::make($request->all(), [
            'password' => 'required',
            'main_id' => 'required|integer'
        ]);
        if ($validator->fails()) {
            $messages = $validator->messages();
            foreach ($messages->all('<p>:message</p>') as $index => $message) {
                array_push($message_result, $message);
            }
            return response()->json(['success' => false, 'message' => $message_result],409);
        }
        $user = User::where('main_id',$request->get('main_id'))->first();
        $admin = Admin::where('main_id',$request->get('main_id'))->first();
        if(empty($user) && empty($admin)){
            return response()->json(['success'=>false,'message'=>['<p>User is not exist</p>']],409);
        }
        if(!empty($user)) {
            $user->password = Hash::make($request->get('password'));
            $user->save();
        }
        if(!empty($admin)) {
            $admin->password = Hash::make($request->get('password'));
            $admin->save();
        }
        return response()->json(['success' => true, 'message' =>['<p>Password was changed successfully.</p>'] ]);
    }
    //for mobile
    function get_vendor(Request $request){
        $user = User::limit(10)
            ->whereHas('verifies', function ($query) {
                return $query->where('status', '=', 'Verified');
            })
            /*->where('status',1)*/
            ->whereIn('is_vendor', [2])
            ->withCount('products')
            ->orderBy('products_count','desc')
            ->get();
        return response()->json($user);
    }
    function update_user_info(Request $request){
        $main_id = $request->get('main_id');
        $columns = $request->get('columns');
        User::where('main_id','=',$main_id)->update($columns);
        return response()->json(['success' => true, 'message' =>['<p>Update was changed successfully.</p>'] ]);
    }
    //do request
    public static function doRequest($url = "", $method = "", $data = [],$token = "",$Authorization = "",$is_die = false)
    {
        //get api key
        $settings = PortalSettings::where('meta_key', 'api_key')->get()->first();
        $api_key = $settings->meta_value;
        //send request
        $curl = curl_init();
        $params = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_HTTPHEADER => array(
                'x-api-key: ' . $api_key,
                'Content-Type: application/json',
                'token: '.$token,
                'Authorization: '.$Authorization
            ),
        );
        if (strtolower($method) == "post" || strtolower($method)=="put" || strtolower($method)=="delete") {
            $params[CURLOPT_POSTFIELDS] = json_encode($data);
        }
        curl_setopt_array($curl, $params);
        $response = curl_exec($curl);
        curl_close($curl);
        if($is_die) {
            print_r($response);
            die;
        }
        return json_decode($response, true);
    }
    public static function get_main_url(){
        return "https://main.allin1uae.com/api/";
    }
    //dashboard
    public function dashboard(){
        $pending = Order::where('status','=','pending')->get();
        $processing = Order::where('status','=','processing')->get();
        $completed = Order::where('status','=','completed')->get();
        $days = "";
        $sales = "";
        for($i = 0; $i < 30; $i++) {
            $days .= "'".date("d M", strtotime('-'. $i .' days'))."',";

            $sales .=  "'".Order::where('status','=','completed')->whereDate('created_at', '=', date("Y-m-d", strtotime('-'. $i .' days')))->count()."',";
        }
        $users = User::all();
        $products = Product::where('product_type','=','normal')->orderBy('id','desc')->get();
        $blogs = Blog::all();
        $pproducts = Product::orderBy('id','desc')->take(5)->get();
        $rorders = Order::orderBy('id','desc')->take(5)->get();
        $poproducts = Product::orderBy('views','desc')->take(5)->get();
        $rusers = User::orderBy('id','desc')->take(5)->get();
        $referrals = Counter::where('type','referral')->orderBy('total_count','desc')->take(5)->get();
        $browsers = Counter::where('type','browser')->orderBy('total_count','desc')->take(5)->get();

        return response()->json([
            'pending'=>$pending,
            'processing'=>$processing,
            'completed'=>$completed,
            'users'=>$users,
            'products'=>$products,
            'blogs'=>$blogs,
            'pproducts'=>$pproducts,
            'rorders'=>$rorders,
            'poproducts'=>$poproducts,
            'rusers'=>$rusers,
            'referrals'=>$referrals,
            'browsers'=>$browsers,
            'new_customers_30'=>User::where( 'created_at', '>', Carbon::now()->subDays(30))->get()->count(),
            'total_customers'=>User::count(),
            'total_sales_30'=>Order::where('status','=','completed')->where( 'created_at', '>', Carbon::now()->subDays(30))->get()->count(),
            'total_sales'=>Order::where('status','=','completed')->get()->count()
        ]);
    }
    public function vendorDashboard(Request $request){
        $main_id = $request->get('main_id');
        $user = User::where('main_id','=',$main_id)->first();
        if(!empty($user)){
            $pending = VendorOrder::where('user_id','=',$user->id)->where('status','=','pending')->get();
            $processing = VendorOrder::where('user_id','=',$user->id)->where('status','=','processing')->get();
            $completed = VendorOrder::where('user_id','=',$user->id)->where('status','=','completed')->get();
            $total_products = 0;
            if(!empty($user)){
                $total_products = count($user->products);
            }
            $total_sold = VendorOrder::where('user_id','=',$user->id)->where('status','=','completed')->sum('qty');
            $total_ex =  Product::vendorConvertPrice( VendorOrder::where('user_id','=',$user->id)->where('status','=','completed')->sum('price') );

            return response()->json([
                'pending'=>count($pending),
                'processing'=>count($processing),
                'completed'=>count($completed),
                'total_products'=>$total_products,
                'total_sold'=>$total_sold,
                'total_ex'=>$total_ex
            ]);
        }else{
            return response()->json([
                'pending'=>0,
                'processing'=>0,
                'completed'=>0,
                'total_products'=>0,
                'total_sold'=>0,
                'total_ex'=>0
            ]);
        }


    }
    //marketing
    function getVendorsByMarketing(Request $request){
        $id = $request->get('id');
        $q = DB::table('users')
            ->select(DB::raw('users.*'))
            ->join('verifications','verifications.user_id','=','users.id')
            ->where('verifications.marketing_company_id','=',$id)
            ->where('verifications.status','=','Verified')
            ->get();

        if(!empty($q) && count($q) > 0){
            $data = [];
            foreach ($q as $item){
                $temp = [];
                $temp['id'] = $item->id;
                $temp['name'] = $item->shop_name;
                array_push($data,$temp);
            }
            return response()->json(['success'=>true,'data'=>$data]);
        }
        else{
            return response()->json(['success'=>true,'data'=>[]]);
        }
    }

    public static function working_key(){
        return "B0450031A6C19BC1F1D5BB997D33468F";
    }

}