<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Currency;
use App\Models\Generalsetting;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\VendorOffer;
use App\Models\VendorOrder;
use App\Models\Verification;
use App\Models\Subscription;
use App\Models\UserProduct;
use Auth;
use Datatables;
use DB;
use Illuminate\Http\Request;
use Session;
use Validator;


class VendorController extends Controller
{

    public $lang;

    public function __construct()
    {

        $this->middleware('auth');

        if (Session::has('language')) {
            $data = DB::table('languages')->find(Session::get('language'));
            $data_results = file_get_contents(public_path() . '/assets/languages/' . $data->file);
            $this->lang = json_decode($data_results);
        } else {
            $data = DB::table('languages')->where('is_default', '=', 1)->first();
            $data_results = file_get_contents(public_path() . '/assets/languages/' . $data->file);
            $this->lang = json_decode($data_results);
        }
    }
    
      public function signin(Request $request)
    {
        return view('vendor.auth.login.index');
    }

    //*** GET Request
    public function index(Request $request)
    {
       
    //   dd('12');
        // $user = Auth::user();
        $userId = $request->query('user_id');
        $user = \App\Models\User::find($userId);

    if (!$user) {
        // Handle the case where the user is not found
        abort(404);
    }

    // Authenticate the user
    Auth::login($user);
   
        $pending = VendorOrder::where('user_id', '=', $user->id)->where('status', '=', 'pending')->get();
        $processing = VendorOrder::where('user_id', '=', $user->id)->where('status', '=', 'processing')->get();
        $completed = VendorOrder::where('user_id', '=', $user->id)->where('status', '=', 'completed')->get();
        return view('vendor.index', compact('user', 'pending', 'processing', 'completed'));
    }
    public function indexById($id)
    {
        
        
        
         $user = \DB::table('users')->find($id);
        //   dd($user);
    // Check if user exists
    if (!$user) {
        // Handle case when user with the given ID doesn't exist
        // For example, you can return an error response or redirect to an error page
    }

     session(['user_id' => $id]);
    // Query vendor orders for the retrieved user
    $pending = VendorOrder::where('user_id', '=', $user->id)->where('status', '=', 'pending')->get();
    $processing = VendorOrder::where('user_id', '=', $user->id)->where('status', '=', 'processing')->get();
    $completed = VendorOrder::where('user_id', '=', $user->id)->where('status', '=', 'completed')->get();
    $products = UserProduct::where('user_id', '=', $user->id)->get();

    // Pass data to the view
    return view('vendor.indexById', compact('user', 'pending', 'processing', 'completed', 'products'));
    }
      public function indexRegister()
    {
        // $user = Auth::user();
        // $pending = VendorOrder::where('user_id', '=', $user->id)->where('status', '=', 'pending')->get();
        // $processing = VendorOrder::where('user_id', '=', $user->id)->where('status', '=', 'processing')->get();
        // $completed = VendorOrder::where('user_id', '=', $user->id)->where('status', '=', 'completed')->get();
        // return view('vendor.index', compact('user', 'pending', 'processing', 'completed'));
        return view('vendor.register');
    }


    public function profileupdate(Request $request)
    {
        //--- Validation Section
        $rules = [
            'shop_image' => 'mimes:jpeg,jpg,png,svg',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        $input = $request->all();
        $data = Auth::user();

        if ($file = $request->file('shop_image')) {
            $name = time() . str_replace(' ', '', $file->getClientOriginalName());
            $file->move('assets/images/vendorbanner', $name);
            $input['shop_image'] = $name;
        }

        $data->update($input);
        $msg = 'Successfully updated your profile';
        return response()->json($msg);
    }

    // Spcial Settings All post requests will be done in this method
    public function socialupdate(Request $request)
    {
        //--- Logic Section
        $input = $request->all();
        $data = Auth::user();
        if ($request->f_check == "") {
            $input['f_check'] = 0;
        }
        if ($request->t_check == "") {
            $input['t_check'] = 0;
        }

        if ($request->g_check == "") {
            $input['g_check'] = 0;
        }

        if ($request->l_check == "") {
            $input['l_check'] = 0;
        }
        $data->update($input);
        //--- Logic Section Ends
        //--- Redirect Section
        $msg = 'Data Updated Successfully.';
        return response()->json($msg);
        //--- Redirect Section Ends

    }

    //*** GET Request
    public function profile(Request $request)
    {
        $data = Auth::user();
    $userId = $data->id;
      $verification = Verification::where('user_id', $userId)->first();
  
        return view('vendor.profile', compact('data', 'verification'));
    }
    public function profile_wizard(Request $request)
    {
        $data = Auth::user();
    $userId = $data->id;
      $verification = Verification::where('user_id', $userId)->first();
  
        return view('vendor.profile1', compact('data', 'verification'));
    }

    //*** GET Request
    public function ship()
    {
        $gs = Generalsetting::find(1);
        if ($gs->vendor_ship_info == 0) {
            return redirect()->back();
        }
        $data = Auth::user();
        return view('vendor.ship', compact('data'));
    }

    //*** GET Request
    public function banner()
    {
        $data = Auth::user();
        return view('vendor.banner', compact('data'));
    }

    //*** GET Request
    public function social()
    {
        $data = Auth::user();
        return view('vendor.social', compact('data'));
    }

    //*** GET Request
    public function subcatload($id)
    {
        $cat = Category::findOrFail($id);
        return view('load.subcategory', compact('cat'));
    }

    //*** GET Request
    public function childcatload($id)
    {
        $subcat = Subcategory::findOrFail($id);
        return view('load.childcategory', compact('subcat'));
    }

    //*** GET Request
public function verify(Request $request)
{
    // Get user_id from local storage
    // $userId = $request->session()->get('user_id');
    $data = Auth::user();

    // if ($data) {
    //       $data = Auth::user();
    //       $verification = Verification::where('user_id', $data->id)->first();
    //     if ($data->checkStatus()) {
    //     return redirect()->back();
    // }
        
    // }

    //   $data = \DB::table('users')->find($userId);
      $verification = Verification::where('user_id', $data->id)->first();
    


    

    $packages = Subscription::all(); 

    return view('vendor.verify', compact('data', 'packages'));
}

    //*** GET Request
    public function warningVerify($id)
    {
        $verify = Verification::findOrFail($id);
        $data = Auth::user();
        return view('vendor.verify', compact('data', 'verify'));
    }

    //*** POST Request
    public function verifysubmit(Request $request)
    {
        
       
        //--- Validation Section
        $rules = [
            'attachments.*' => 'mimes:jpeg,jpg,png,svg|max:10000'
        ];
        $customs = [
            'attachments.*.mimes' => 'Only jpeg, jpg, png and svg images are allowed',
            'attachments.*.max' => 'Sorry! Maximum allowed size for an image is 10MB',
        ];

        $validator = Validator::make($request->all(), $rules, $customs);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        $data = new Verification();
        $input = $request->all();

        $input['attachments'] = '';
        $i = 0;
        if ($files = $request->file('attachments')) {
            foreach ($files as $key => $file) {
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                if ($i == count($files) - 1) {
                    $input['attachments'] .= $name;
                } else {
                    $input['attachments'] .= $name . ',';
                }
                $file->move('assets/images/attachments', $name);

                $i++;
            }
        }
         $input['commercial_license'] = '';
        if(!empty($request->file('commercial_license'))){
            $name = time().str_replace(' ', '', $request->file('commercial_license')->getClientOriginalName());
            $input['commercial_license'] = $name;
            $request->file('commercial_license')->move('assets/images/commercial_license',$name);
        }
        $input['status'] = 'Pending';
        // dd($request->all());
        $input['package_id'] = $request->package_id;
         $input['user_id'] = Auth::user()->id;
        // $input['user_id'] = $request->session()->get('user_id');
        // dd($request);
        if ($request->verify_id != '0') {
            $verify = Verification::findOrFail($request->verify_id);
            $input['admin_warning'] = 0;
            $verify->update($input);
        } else {
            // dd($input);
            $data->fill($input)->save();
        }

        //--- Redirect Section
        $msg = '<div class="text-center"><i class="fas fa-check-circle fa-4x"></i><br><h3>' . $this->lang->lang804 . '</h3></div>';
        return response()->json($msg);
        //--- Redirect Section Ends
    }

    //*** JSON Request
    public function datatablesvendoroffers()
    {
        $user = Auth::user();
        $datas = VendorOffer::where('user_id', $user->id)->orderBy('id', 'desc')->get();
        //--- Integrating This Collection Into Datatables
        return Datatables::of($datas)
            ->editColumn('name', function (VendorOffer $data) {
                $product_name = Product::findOrFail($data->product_id)->name;
                return $product_name;
            })
            ->addColumn('action', function (VendorOffer $data) {
                return '<div class="action-list"><a href="' . route('vendor-offers-edit', $data->id) . '"> <i class="fas fa-edit"></i>' . $this->lang->lang715 . '</a><a href="javascript:;" data-href="' . route('vendor-offers-delete', $data->id) . '" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i></a></div>';
            })
            ->toJson(); //--- Returning Json Data To Client Side
    }

    //*** GET Request
    public function indexvendoroffers()
    {
        return view('vendor.vendoroffers.index');
    }

    public function createvendoroffers()
    {
        $cats = Category::all();
        $sign = Currency::where('is_default', '=', 1)->first();
        return view('vendor.vendoroffers.create', compact('cats', 'sign'));
    }

    public function editvendoroffers($id)
    {
        $cats = Category::all();
        $prods = Product::all();
        $data = VendorOffer::findOrFail($id);
        $sign = Currency::where('is_default', '=', 1)->first();
        return view('vendor.vendoroffers.edit', compact('cats', 'prods', 'data', 'sign'));
    }

    public function get_products(Request $request)
    {
        $user = Auth::user();
        return Product::where('user_id', $user->id)->where('category_id', $request->cat)->where('subcategory_id', $request->subcat)->where('childcategory_id', $request->childcat)->get();
    }

    //*** POST Request
    public function storevendoroffers(Request $request)
    {
        //--- Validation Section
        $rules = [
            'photo' => 'mimes:jpeg,jpg,png,svg',
            'title' => 'required',
            'title_ar' => 'required',
            'category_id' => 'required|integer',
            'subcategory_id' => 'required|integer',
            'childcategory_id' => 'required|integer',
            'product_id' => 'required|integer',
            'stock' => 'required|integer',
            'price' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        //--- Logic Section
        $data = new VendorOffer;
        $sign = Currency::where('is_default', '=', 1)->first();
        $input = $request->all();

        $file = $request->file('photo');
        if ($file) {
            $name = time() . str_replace(' ', '', $file->getClientOriginalName());
            $file->move('assets/images/vendoroffers', $name);
            $input['photo'] = $name;
        }

        // Conert Price According to Currency
        $input['price'] = ($input['price'] / $sign->value);
        $input['user_id'] = Auth::user()->id;
        // Save Data
        $data->fill($input)->save();

        //--- Redirect Section
        $msg = 'New Vendor Offer Added Successfully.<a href="' . route('vendor-offers-index') . '">View Offer Lists.</a>';
        return response()->json($msg);
        //--- Redirect Section Ends
    }

    //*** POST Request
    public function updatevendoroffers(Request $request, $id)
    {
        //--- Validation Section
        $rules = [
            'photo' => 'mimes:jpeg,jpg,png,svg',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends


        //-- Logic Section
        $data = VendorOffer::findOrFail($id);
        $sign = Currency::where('is_default', '=', 1)->first();
        $input = $request->all();


        $file = $request->file('photo');
        if ($file) {
            $name = time() . str_replace(' ', '', $file->getClientOriginalName());
            $file->move('assets/images/vendoroffers', $name);
            $input['photo'] = $name;
        }

        $input['price'] = $input['price'] / $sign->value;
        $data->update($input);

        //--- Redirect Section
        $msg = 'Vendor Offer Updated Successfully.<a href="' . route('vendor-offers-index') . '">View Vendor Offer Lists.</a>';
        return response()->json($msg);
        //--- Redirect Section Ends
    }

    //*** GET Request
    public function destroyvendoroffers($id)
    {
        $data = VendorOffer::findOrFail($id);
        if (!filter_var($data->photo, FILTER_VALIDATE_URL)) {
            if (file_exists(public_path() . '/assets/images/vendoroffers/' . $data->photo)) {
                unlink(public_path() . '/assets/images/vendoroffers/' . $data->photo);
            }
        }
        $data->delete();
        //--- Redirect Section
        $msg = 'Vendor Offer Deleted Successfully.';
        return response()->json($msg);
        //--- Redirect Section Ends
    }
}
