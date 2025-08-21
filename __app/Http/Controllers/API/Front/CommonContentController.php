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
        $data = DB::table('sliders')->get();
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
        if ($request->show_all_top) {
            $top_product_all =  Product::where('top', '=', 1)->get();
        } else {
            $top_product_all =  Product::where('top', '=', 1)->take(20)->get();
        }
        $qyt = 0;

        foreach ($top_product_all as $key => $top) {
            if ($top->previous_price > $top->price) {
                $discount = true;
                $top_product_all[$key]['discount'] = $discount;
            } else {
                $discount = false;
                $top_product_all[$key]['discount'] = $discount;
            }
            //$top_product_all[$key]['photo'] = asset('/assets/images/products/' . $top->photo);
            $top_product_all[$key]['photo'] = $top->photo;
        }

        $top_product = $top_product_all;
        $top_product =  ProductResource::collection($top_product);

        $vendor_offers = VendorOffer::get();

        $vendor_offers = OfferResource::collection($vendor_offers);
        $qyt = 0;
        $product_qty = UserProduct::get();
        foreach ($vendor_offers as $key => $p) {
            foreach ($product_qty as  $q) {
                if ($q->product_id == $p->id) {
                    $qyt++;
                    $vendor_offers[$key]['qty_in_cart'] = $qyt;
                } else {
                    $vendor_offers[$key]['qty_in_cart'] = 0;
                }
            }
        }
        if ($request->show_all_latest) {

            $latest_product = Product::where('latest', '=', 1)->get();
        } else {
            $latest_product = Product::where('latest', '=', 1)->take(20)->get();
        }
        $qyt = 0;

        foreach ($latest_product as $key => $lat) {


            if ($lat->previous_price > $lat->price) {
                $discount = true;
                $latest_product[$key]['discount'] = $discount;
            } else {
                $discount = false;
                $latest_product[$key]['discount'] = $discount;
            }
            //$latest_product[$key]['photo'] = asset('/assets/images/products/' . $lat->photo);
            $latest_product[$key]['photo'] = $lat->photo;
        }
        $product_qty = UserProduct::get();
        foreach ($latest_product as $key => $p) {
            foreach ($product_qty as  $q) {
                if ($q->product_id == $p->id) {
                    $qyt++;
                    $latest_product[$key]['qty_in_cart'] = $qyt;
                } else {
                    $latest_product[$key]['qty_in_cart'] = 0;
                }
            }
        }
        $latest_product = $latest_product;

        $latest_product =  ProductLatestResource::collection($latest_product);
        if ($request->show_all_cat) {

            $categories = Category::withCount('products')->withCount('subs')->where('status', '=', 1)->get();
            $categories =  MainCategoryResource::collection($categories);
        } else {

            $categories = Category::withCount('products')->withCount('subs')->where('status', '=', 1)->take(20)->get();
            $categories =  MainCategoryResource::collection($categories);
        }
        return response()->json(array(
            'success' => true,
            'categories' => $categories,
            'top_product' => $top_product,
            'latest_product' => $latest_product,
            // 'offers' => $vendor_offers,
            'categories_count' => $categories->count(),
            'top_product_count' => $top_product->count(),
            'latest_product_count' => $latest_product->count()
        ));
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
            'lang_id' => 'required|integer',
            'currency_id' => 'required|integer',
            'cat_id' => 'required|integer'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        $curr = Helper::get_currency($request->currency_id);
        $request->request->add(['curr' => $curr]);
        $data = Category::with('products')->with('subs')->with('attributes')->where('status', '=', 1)->where('id', '=', $request->cat_id)->get();
        if ($data->isEmpty()) {
            return response()->json(array('success' => false, 'data' => $data, 'message' => 'Empty record.', 'total_record' => $data->count()), 422);
        } else {
            $category = CategoryResource::collection($data);
            return response()->json(array('success' => true, 'data' => $category, 'message' => 'Returned all data.', 'total_record' => $category->count()));
        }
    }

    public function vendors(Request $request)
    {
        //--- Validation Section
        $rules = [
            'lang_id' => 'required|integer',
            'currency_id' => 'required|integer',
            'per_page' => 'required|integer'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        $curr = Helper::get_currency($request->currency_id);
        $request->request->add(['curr' => $curr]);
        $per_page = $request->per_page;
        $data = User::where('status', '=', 1)->whereIn('is_vendor', [1, 2])->orderBy('id', 'desc')->get();
        if ($data->isEmpty()) {
            return response()->json(array('success' => false, 'data' => $data, 'message' => 'Empty record.', 'total_record' => $data->count()), 422);
        } else {
            $vendors = new VendorCollection($data->paginate($per_page));
            return response()->json(array('success' => true, 'data' => $vendors, 'message' => 'Returned all data.', 'total_record' => $vendors->count()));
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
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        $curr = Helper::get_currency($request->currency_id);
        $request->request->add(['curr' => $curr]);
        $data = User::with('products')->where('id', $request->vendor_id)->where('status', '=', 1)->get();
        if ($data->isEmpty()) {
            return response()->json(array('success' => false, 'data' => $data, 'message' => 'Empty record.', 'total_record' => $data->count()), 422);
        } else {
            $vendor = VendorResource::collection($data);
            return response()->json(array('success' => true, 'data' => $vendor, 'message' => 'Returned all data.', 'total_record' => $vendor->count()));
        }
    }

    public function currencies()
    {
        $currencies = DB::table('currencies')->get();
        return response()->json($currencies);
    }
}
