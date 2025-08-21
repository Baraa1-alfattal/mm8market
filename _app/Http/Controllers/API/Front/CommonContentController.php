<?php

namespace App\Http\Controllers\API\Front;

use App\Helpers\AppHelper as Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\BannerResource;
use App\Http\Resources\BlogCategoryResource;
use App\Http\Resources\BlogResource;
use App\Http\Resources\BrandResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ChildCategoryResource;
use App\Http\Resources\HomeCategoryResource;
use App\Http\Resources\HomeChildCategoryResource;
use App\Http\Resources\HomeSubCategoryResource;
use App\Http\Resources\MainCategoryResource;
use App\Http\Resources\OfferResource;
use App\Http\Resources\ProductLatestResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ServiceResource;
use App\Http\Resources\SliderResource;
use App\Http\Resources\VendorCollection;
use App\Http\Resources\VendorResource;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Category;
use App\Models\Childcategory;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\User;
use App\Models\UserProduct;
use App\Models\VendorOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class CommonContentController extends Controller
{


    function index(Request $request)
    {
        //--- Validation Section
        $rules = [
            'lang_id' => 'required|integer',
            'currency_id' => 'required|integer'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        $curr = Helper::get_currency($request->currency_id);
        $request->request->add(['curr' => $curr]);
        $response = [
            'commonContent' => [
                'brands' => $this->brands(),
                'services' => $this->services(),
                'blog_categories' => $this->blogcategory(),
                'blogs' => $this->blogs(),
                'slides' => $this->sliders(),
                'banners' => $this->banners(),
                'countries' => $this->countries(),
            ],
            // 'categories' => $this->categories($request),
            'featured_products' => app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('featured'),
            'discount_products' => app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('is_discount'),
            'best_products' => app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('best'),
            'top_products' => app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('top'),
            'big_products' => app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('big'),
            'hot_products' => app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('hot'),
            'latest_products' => app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('latest'),
            'trending_products' => app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('trending'),
            'sale_products' => app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('sale'),
        ];
        return response()->json($response);
    }

    public function brands()
    {
        $data = DB::table('partners')->get();
        return BrandResource::collection($data);
    }

    public function services()
    {
        $data = DB::table('services')->where('user_id', '=', 0)->get();
        return ServiceResource::collection($data);
    }

    public function blogcategory()
    {
        $data = BlogCategory::get();
        return BlogCategoryResource::collection($data);
    }

    public function blogs()
    {
        $blogs = Blog::with('category')->where('status', '=', 1)->orderBy('created_at', 'desc')->get();
        if ($blogs->isEmpty()) {
            return response()->json(array('success' => false, 'blogs_data' => $blogs, 'message' => 'Empty record.', 'total_record' => $blogs->count()), 422);
        } else {
            $blogs = BlogResource::collection($blogs);
            return response()->json(array('success' => true, 'blogs_data' => $blogs, 'message' => 'Returned all data.', 'total_record' => $blogs->count()));
        }
    }

public function sliders()
{
    $data = DB::table('sliders')
        ->leftJoin('categories', 'sliders.category_id', '=', 'categories.id')
        ->leftJoin('subcategories as subcats', 'sliders.subcategory', '=', 'subcats.id')
        ->leftJoin('childcategories as childcats', 'sliders.childcategory', '=', 'childcats.id')
        ->select(
            'sliders.*', 
            'categories.name as category_name',
            'subcats.name as subcategory_name',
            'childcats.name as childcategory_name'
        ) 
        ->get();
      

    return SliderResource::collection($data);
}


    public function banners()
    {
        $data = DB::table('banners')->get();
        return BannerResource::collection($data);
    }

    public function countries()
    {
        return DB::table('countries')->get();
    }

    public function categories(Request $request)
    {

        $categories = Category::withCount('products')->where('status',1)->withCount('subs')->where('status',1)->get();
        
       
   

        return $categories = MainCategoryResource::collection($categories);

    }
    
    public function CategoriesWithSubwithProduct(Request $request)
    {
        $data = Category::with('subs')->where('status', '=', 1)->get();
        return CategoryResource::collection($data);
    }
    public function subcategories(Request $request, $category_id)
    {
        $data = Subcategory::with('childs')->with('products')->where('category_id', $category_id)->get();
        return HomeSubCategoryResource::collection($data);
    }
    public function childcategories(Request $request, $subcategory_id)
    {

        $data = Childcategory::with('products')->where('subcategory_id', $subcategory_id)->get();
        return ChildCategoryResource::collection($data);
    }
    public function category_details(Request $request)
    {
        //--- Validation Section
        $rules = [
            // 'lang_id' => 'required|integer',
            // 'currency_id' => 'required|integer',
            'cat_id' => 'required|integer'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        $curr = Helper::get_currency($request->currency_id);
        $request->request->add(['curr' => $curr]);
        // $data = Category::with('products')->with('subs')->with('attributes')->where('status', '=', 1)->where('id', '=', $request->cat_id)->paginate(2);
        
        $data = Category::with(['products', 'subs.childs' => function ($query) {
        $query->where('status', 1);
            }])
            ->with('attributes')
            // ->where('status', '=', 1)
            ->where('id', '=', $request->cat_id)
            ->get();
           
        //   return $data;
    
        $dataCategory =  CategoryResource::collection($data);
        
        
        // return $dataCategory ;
        
        if(count($dataCategory) == 0){
            $subs = [];
            $data = [];

            $data['subs'] = [];
            
         } else{
            $data =  (object) $dataCategory[0];
         }

         $response = [
            'success' => true,
            'message' => count($dataCategory) > 0 ?  'Returned all data.' : 'data empty',
             'data' => $data,
           
        ];
        return response()->json($response);

    }
    
     public function product_by_categories(Request $request)
{
    //--- Validation Section
    $rules = [
        'sub_id' => 'required|integer',
        'cat_id' => 'integer'
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
    }
    //--- Validation Section Ends

    $productQuery = Product::where('subcategory_id', $request->sub_id)->where('status',1);

    if ($request->has('cat_id')) {
        $productQuery->where('category_id', $request->cat_id);
    }

    if ($request->filled('child_id')) { // Check if 'child_id' is provided
        $productQuery->where('childcategory_id', $request->child_id);
    }

    $product = $productQuery->paginate(6);
    
    $lang = $request->lang ? $request->lang : 'en';

    $response = [
        'success' => true,
        'message' => count($product) > 0 ? 'Returned all top products.' : 'Empty record.',
        'data' => ProductResource::collection($product)->additional(['lang' => $lang]),
        'total_record' => $product->total(),
        'current_page' => $product->currentPage(),
        'last_page' => $product->lastPage(),
        'per_page' => $product->perPage(),
        'prev_page_url' => $product->previousPageUrl(),
        'next_page_url' => $product->nextPageUrl(),
    ];

    return response()->json($response);
}

public function vendors(Request $request)
{
    //--- Validation Section
    $rules = [
        'lang_id' => 'required|integer',
        'currency_id' => 'required|integer',
        // 'per_page' => 'required|integer'
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return response()->json(['success' => false, 'msg' => $validator->getMessageBag()->toArray()], 422);
    }
    //--- Validation Section Ends

    $curr = Helper::get_currency($request->currency_id);
    $request->request->add(['curr' => $curr]);

    // Fetch all vendors without pagination
    // $data = User::where('is_vendor', 2)
    //     ->orderBy('id', 'desc')
    //     ->get();


  $data = User::where('is_vendor', 2)
        ->join('verifications', 'users.id', '=', 'verifications.user_id')
        ->select('users.*', 'verifications.shop_name')
        ->where('verifications.status','Verified')
        ->orderBy('users.id', 'desc')
        ->get();
        
    if ($data->isEmpty()) {
        return response()->json(['success' => false, 'data' => (object) [], 'message' => 'Empty record.']);
    } else {
        $vendors = new VendorCollection($data);
        return response()->json(['success' => true, 'data' => $vendors, 'message' => 'Returned all data.']);
    }
}



public function vendor_details(Request $request)
{
    //--- Validation Section
    $rules = [
        'lang_id' => 'required|integer',
        'currency_id' => 'required|integer',
        'vendor_id' => 'required|integer'
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return response()->json(['success' => false, 'msg' => $validator->getMessageBag()->toArray()], 422);
    }
    //--- Validation Section Ends

    $curr = Helper::get_currency($request->currency_id);
    $request->request->add(['curr' => $curr]);
    // $data = User::with('products')->where('id', $request->vendor_id)->where('is_vendor', 2)->get();
    $data = User::where('is_vendor', 2)
        ->join('verifications', 'users.id', '=', 'verifications.user_id')
        ->select('users.*', 'verifications.shop_name')
        ->where('verifications.status','Verified')
        ->where('users.id', $request->vendor_id)
        ->orderBy('users.id', 'desc')
        ->get();
//     $data = User::where('id', $request->vendor_id)->get();
//   return  $data;

    if ($data->isEmpty()) {
        return response()->json(['success' => false, 'data' => $data, 'message' => 'Empty record.', 'total_record' => $data->count()], 422);
    } else {
        $vendor = VendorResource::collection($data);
        return response()->json(['success' => true, 'data' => $vendor, 'message' => 'Returned all data.', 'total_record' => $vendor->count()]);
    }
}

    
 public function searchVendors(Request $request)
{
    //--- Validation Section
    $rules = [
        'lang_id' => 'required|integer',
        'currency_id' => 'required|integer',
        'value' => 'nullable|string', // Define validation rule for the search term
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return response()->json(['success' => false, 'msg' => $validator->getMessageBag()->toArray()], 422);
    }
    //--- Validation Section Ends

    $curr = Helper::get_currency($request->currency_id);
    $request->request->add(['curr' => $curr]);

    // Extract search term from request
    $code = $request->input('value');

    // Query vendors based on search term
    // $query = User::where('is_vendor', 2);
    
   $query = User::where('is_vendor', 2)
        ->join('verifications', 'users.id', '=', 'verifications.user_id')
        ->select('users.*', 'verifications.shop_name')
        ->where('verifications.status','Verified');
       

    if ($code !== null) {
        // Add the 'like' search condition only if the search term is provided
        $query->where('verifications.shop_name', 'like', '%' . $code . '%');
    }

    // Fetch vendors data
    $data = $query->get();

    if ($data->isEmpty()) {
        return response()->json(['success' => false, 'data' => (object)[], 'message' => 'No matching vendors found.']);
    } else {
        $vendors = new VendorCollection($data);
        return response()->json(['success' => true, 'data' => $vendors, 'message' => 'Matching vendors found.']);
    }
}


// public function search_coupon(Request $request)
// {


  
//     $request->validate([
//         'code' => 'nullable|string', 
//     ]);

   
//     // return  $userId;

//     $user = DB::table('users')->where('users.id','=',$userId)->first();
//     $code = $request->input('code');
    
//     if ($code === '') {
//         return response()->json(['status' => true, 'message' => 'Empty code provided', 'coupons' => null], 200);
//     }
//     $userId = auth()->guard('api')->id();
//     // return  $userId;

//     $user = DB::table('users')->where('users.id','=',$userId)->first();

  
    
//     if($user->account_type == 'company'){

// $coupons = DB::table('coupons')
//     ->leftJoin('ads', 'coupons.ads_id', '=', 'ads.id')
//     ->leftJoin('banners', 'banners.ad_id', '=', 'ads.id')
//     ->leftJoin('users', 'users.id', '=', 'ads.user_id')
//     ->select(
//         'coupons.code', 
//         'coupons.start_date', 
//         'coupons.user_id',
//         'ads.id as ad_id',
//         'ads.coupon_percent',
//         'ads.ads_name',
//         'banners.name',
//         'users.user_name'
//     )
//     ->where('coupons.company_id', $userId)
//      ->orderBy('coupons.start_date','DESC')
//      ->where('coupons.code', 'like', '%' . $code . '%')
//     ->get();

// foreach ($coupons as $coupon) {
//     $user = DB::table('users')
//         ->where('id', $coupon->user_id)
        
//         ->select('user_name', 'mobile')
//         ->first();
    
//     // Add user information to the coupon object
//     $coupon->user_name = $user->user_name;
//     $coupon->mobile = $user->mobile;
// }

    public function currencies()
    {
        $currencies = DB::table('currencies')->get();
        return response()->json($currencies);
    }
    
  public function lang(Request $request)
{
    // Validate the request input
    $request->validate([
        'code' => 'required|in:en,ar',
    ]);

    // Get the language code from the request
    $langCode = $request->input('code');

    // Update the first row in the lang_app table
    DB::table('lang_app')
        ->where('id', 1) // Assuming you want to update the row with id = 1
        ->update([
            'code' => $langCode,
            'updated_at' => now(),
        ]);

    // Return a success response
    return response()->json(['success' => true, 'message' => 'Language code updated successfully.']);
}



public function addWatermarkToAllImagesInFolder()
{
    // Path to the gallery folder
    $galleryPath = '/home/mm8market/htdocs/www.mm8market.com/public/assets/images/galleries/';
    // Path to the watermark image
    $watermarkPath = '/home/mm8market/htdocs/www.mm8market.com/public/assets/images/products/watermark1.png';

    // Get all files in the gallery directory
    $files = File::files($galleryPath);

    foreach ($files as $file) {
        // Get the file extension
        $extension = strtolower($file->getExtension());

        // Only process image files (you can extend this list if you have other formats)
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
            $originalImagePath = $file->getRealPath();

            // Create an image instance from the original image
            $image = Image::make($originalImagePath);

            // Create an instance of the watermark image
            $watermark = Image::make($watermarkPath);

            // Resize the watermark to fit the original image
            $watermark->resize($image->width(), $image->height(), function ($constraint) {
                $constraint->aspectRatio(); // Maintain aspect ratio
                $constraint->upsize(); // Prevent upsizing
            });

            // Insert the watermark into the original image
            $image->insert($watermark, 'center');

            try {
                // Save the final image with the watermark, ensuring transparency is preserved
                if (!$image->save($originalImagePath, 20, 'png')) {
                    throw new \Exception('Image saving failed for ' . $file->getFilename());
                }
            } catch (\Exception $e) {
                return response()->json(['error' => 'Failed to save the watermarked image: ' . $e->getMessage()], 500);
            }
        }
    }

    return response()->json(['success' => 'Watermark added to all images in the folder']);
}

  
}
