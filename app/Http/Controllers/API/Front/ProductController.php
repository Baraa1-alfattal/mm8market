<?php

namespace App\Http\Controllers\API\Front;

use App\Helpers\AppHelper as Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductCollection;
use App\Http\Resources\ProductDetailsResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductsFilterResource;
use App\Http\Resources\ProductLatestResource;
use App\Http\Resources\ReviewsResource;
use App\Models\Category;
use App\Models\Childcategory;
use App\Models\Favourites;
use App\Models\MyCart;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\Rating;
use App\Models\Subcategory;
use App\Models\User;
use App\Models\UserProduct;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

// use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{

    public function getProducts(Request $request)
    {
        
       

        $products =  Product::when($request->is_latest, function ($query) {
            $query->where('latest', 1);
        })->when($request->is_top, function ($query) {
            $query->where('top', 1);
        })->when($request->is_featured, function ($query) {
            $query->where('featured', 1);
        })->when($request->is_Fav, function ($query) {
            // $query->where('featured', 1);
            if(auth('user_api')->user()){
                $favIds = Favourites::where("user_id",auth('user_api')->user()->id)->select("product_id")->pluck("product_id")->toArray();
                $query->whereIn('id', $favIds);
            }
        })->paginate($request->limit);

        $qyt = 0;

        foreach ($products as $key => $lat) {

            if ($lat->previous_price > $lat->price) {
                $discount = true;
                $products[$key]['discount'] = $discount;
            } else {
                $discount = false;
                $products[$key]['discount'] = $discount;
            }
            $products[$key]['photo'] = asset('/assets/images/products/' . $lat->photo);
        }
        $product_qty = UserProduct::get();
        foreach ($products as $key => $p) {
            foreach ($product_qty as  $q) {
                if ($q->product_id == $p->id) {
                    $qyt++;
                    $products[$key]['qty_in_cart'] = $qyt;
                } else {
                    $products[$key]['qty_in_cart'] = 0;
                }
            }
        }
        $products = $products;
        $products_count = $products->count();
        //$products =  ProductsFilterResource::collection($products)->response()->getData(true);
         $products =  ProductsFilterResource::collection($products);
        return response()->json(array('success' => true, 'products' => $products, 'products_count' => $products_count));
    }

    // public function latest_product()
    // {
    //     $product = Product::where('latest', '=', 1)->paginate(6);
    //     if ($product->isEmpty()) {
    //         return response()->json(array('success' => false, 'product_data' => $product, 'message' => 'Empty record.', 'product' => $product->count()), 422);
    //     } else {
    //          return $product = ProductResource::collection($product);
    //         return response()->json(array('success' => true, 'product' => $product, 'message' => 'Returned all top products.', 'total_record' => $product->count()));
    //     }
    // }
    
    public function latest_product(Request $request)
    {
        $product = Product::where('latest', '=', 1)->where('status',1)->paginate(6);
        // if ($product->isPaginated()) {
            
        $lang = $request->lang ? $request->lang : 'en';
                
        if ($product instanceof \Illuminate\Pagination\LengthAwarePaginator) {
        

        $response = [
                'success' => true,
                'message' =>  count($product) > 0 ? 'Returned all top products.' : 'Empty record.',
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
    }
    
    // public function trending()
    // {
    //     $product = Product::where('trending', '=', 1)->paginate(6);
    //       $response = [
    //             'success' => true,
    //             'message' =>  count($product) > 0 ? 'Returned all top products.' : 'Empty record.',
    //             'data' => ProductResource::collection($product),
    //             'total_record' => $product->total(),
    //             'current_page' => $product->currentPage(),
    //             'last_page' => $product->lastPage(),
    //             'per_page' => $product->perPage(),
    //             'prev_page_url' => $product->previousPageUrl(),
    //             'next_page_url' => $product->nextPageUrl(),
    //         ];

    //         return response()->json($response);
        
    // }
    
        public function trending(Request $request)
    {
        $product = Product::where('trending', '=', 1)->where('status',1)->paginate(6);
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
    public function Best_seller(Request $request)
    {
        $product = Product::where('best', '=', 1)->where('status',1)->paginate(6);
         $lang = $request->lang ? $request->lang : 'en';
           $response = [
                'success' => true,
                'message' =>  count($product) > 0 ? 'Returned all top products.' : 'Empty record.',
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
    
     public function top_product(Request $request)
    {
        $product = Product::where('top', '=', 1)->where('status',1)->paginate(6);
        $lang = $request->lang ? $request->lang : 'en';
           $response = [
                'success' => true,
                'message' =>  count($product) > 0 ? 'Returned all top products.' : 'Empty record.',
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
     public function deposit_product(Request $request)
    {
        $product = Product::where('deposit_price', '!=', null)->where('status',1)->paginate(6);
        $lang = $request->lang ? $request->lang : 'en';
        $product_label_arabic = DB::table('product_labels')->select('arabic_label')->first();
         $arabicLabel = $product_label_arabic ? $product_label_arabic->arabic_label : null;
        $product_label_english = DB::table('product_labels')->select('english_label')->first();
         $englishLabel = $product_label_english ? $product_label_english->english_label : null;
      $label = ($lang === 'ar') ? $arabicLabel : $englishLabel;
           $response = [
                'success' => true,
                'message' =>  count($product) > 0 ? 'Returned all top products.' : 'Empty record.',
             'product_label' => $label,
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
    
public function getCategoriesWithProducts(Request $request)
{
    $lang = $request->lang ? $request->lang : 'en';

    // Retrieve all home categories
    $categories = DB::table('home_categories')->get();

    // Map through categories to get product details
    $categoriesWithProducts = $categories->map(function ($category) use ($lang) {
        return [
            'category_name' => $lang == 'en' ? $category->category_en : $category->category_ar,
            'category_id' => $category->category_id ,
            'products' => [
                $this->getProductDetails($category->prod1, $lang),
                $this->getProductDetails($category->prod2, $lang),
                $this->getProductDetails($category->prod3, $lang),
                $this->getProductDetails($category->prod4, $lang),
                $this->getProductDetails($category->prod5, $lang),
                $this->getProductDetails($category->prod6, $lang),
            ]
        ];
    });

    return response()->json([
        'success' => true,
        'message' => count($categoriesWithProducts) > 0 ? 'Categories with products retrieved successfully.' : 'No categories found.',
        'data' => $categoriesWithProducts
    ]);
}

public function getRelatedProducts(Request $request)
{
    // Validate the incoming request to ensure 'product_id' is present
    $request->validate([
        'product_id' => 'required|integer',
    ]);

    $lang = $request->lang ? $request->lang : 'en';
    $productId = $request->product_id;

    // Retrieve related products for the given product_id
    $relatedProducts = DB::table('related_products')
        ->where('product_id', $productId)
        ->get();

    // Check if any related products exist
    if ($relatedProducts->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'No related products found for the given product ID.',
        ]);
    }

    // Map through related products to get their details
    $relatedProductDetails = $relatedProducts->map(function ($rel) use ($lang) {
        return $this->getProductDetails($rel->related_product_id, $lang);
    });

    return response()->json([
        'success' => true,
        'message' => 'Related products retrieved successfully.',
       
            'data' => $relatedProductDetails,
      
    ]);
}




private function getProductDetails($productId, $lang)
{
    // Fetch product details from the products table
    $product = Product::find($productId);

    if ($product) {
        // Create a new instance of ProductResource and pass additional data
        return new ProductResource($product, ['lang' => $lang]);
    }

    return null;
}





    public function products($currency_id)
    {
        $max_price = Product::max('price');
        $min_price = Product::min('price');
        $curr = Helper::get_currency($currency_id);
        $min_price = round(($min_price / $curr), 2);
        $max_price = round(($max_price / $curr), 2);

        $data = Product::with('galleries')->where('product_type', '=', 'normal')->where('status', '=', 1)->orderBy('id', 'desc')->get();
        if ($data->isEmpty()) {
            return response()->json(array('success' => false, 'product_data' => $data, 'message' => 'Empty record.', 'total_record' => $data->count()), 422);
        } else {
            $data = ProductResource::collection($data);
            return response()->json(array('success' => true, 'product_data' => $data, 'max_price' => $max_price, 'min_price' => $min_price, 'message' => 'Returned all products.', 'total_record' => $data->count()));
        }
    }

    public function productsViaStat($stat)
    {
        $data = Product::with('galleries')->where($stat, '=', 1)->where('status', '=', 1)->orderBy('id', 'desc')->take(8)->get();
        // dd($data);
        if ($data->isEmpty()) {
            return response()->json(array('success' => false, 'product_data' => $data, 'message' => 'Empty record.', 'total_record' => $data->count()), 422);
        } else {
            $data = ProductResource::collection($data);
            return response()->json(array('success' => true, 'product_data' => $data, 'message' => 'Returned all products.', 'total_record' => $data->count()));
        }
    }

    public function search_product(Request $request)
    {
      
      //return '12';
        //--- Validation Section
        $rules = [
            'lang_id' => 'integer',
            'currency_id' => 'integer',
            'slug' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends
        
        if(!$request->currency_id)
         $request->currency_id = 1 ;

        $curr = Helper::get_currency($request->currency_id);
        $request->request->add(['curr' => $curr]);
        $prods = array();
        $slug = $request->slug;
        // if (mb_strlen($slug, 'utf-8') > 1) {
            $search = ' ' . $slug;
            // $prods = Product::where('status', '=', 1)
            //     ->where('name', 'like', '%' . $search . '%')
            //     ->orWhere('name', 'like',  '%' .$slug . '%')
            //     ->orWhere('name_' . $request->lang, 'like', '%' . $slug . '%')

            //     ->orWhere('sku', 'like',  '%' .$slug . '%')
            //     ->orWhere('slug', 'like',  '%' .$slug . '%')
            //     ->get()->reject(function ($item) {
            //         if ($item->user_id != 0) {
            //             if ($item->user->is_vendor != 2) {
            //                 return true;
            //             }
            //         }
            //         return false;
            //     });
            
            if ($request->lang != 'en') {
                $prods = Product::where('status', '=', 1)
                    ->where('name', 'like', '%' . $search . '%')
                    ->orWhere('name', 'like',  '%' .$slug . '%')
                    ->orWhere('name_' . $request->lang, 'like', '%' . $slug . '%')
                    ->orWhere('sku', 'like',  '%' .$slug . '%')
                    ->orWhere('slug', 'like',  '%' .$slug . '%')
                    ->get()->reject(function ($item) {
                        if ($item->user_id != 0) {
                            if ($item->user->is_vendor != 2) {
                                return true;
                            }
                        }
                        return false;
                    });
            } else {
                $prods = Product::where('status', '=', 1)
                    ->where('name', 'like', '%' . $search . '%')
                    ->orWhere('name', 'like',  '%' .$slug . '%')
                    ->orWhere('sku', 'like',  '%' .$slug . '%')
                    ->orWhere('slug', 'like',  '%' .$slug . '%')
                    ->get()->reject(function ($item) {
                        if ($item->user_id != 0) {
                            if ($item->user->is_vendor != 2) {
                                return true;
                            }
                        }
                        return false;
                    });
            }
            $data = ProductLatestResource::collection($prods);
            return response()->json(array('success' => true, 'product_data' => $data, 'message' => 'Returned all products.', 'total_record' => $data->count()));
        // }
        // return response()->json(array('success' => false, 'data' => $prods, 'message' => 'Empty record.', 'total_record' => 0), 422);
    }
    
public function search_all_product(Request $request)
{
    // Validation Section
    $rules = [
        'lang_id' => 'integer',
        'currency_id' => 'integer',
        'slug' => 'nullable',
        'category_id' => 'integer|nullable', 
    ];

    $validator = Validator::make($request->all(), $rules);
     
    if ($validator->fails()) {
        return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
    }
    
    // Set default currency if not provided
    if (!$request->currency_id) {
        $request->currency_id = 1;
    }

    if (empty($request->slug)) {
        return response()->json(['success' => true, 'product_data' => [], 'message' => 'No slug provided.', 'total_record' => 0]);
    }
 //return '12';
    $curr = Helper::get_currency($request->currency_id);
    $request->request->add(['curr' => $curr]);
    $prods = array();
    $slug = $request->slug;
    $category_id = $request->category_id;
  //return $category_id ;

    // Prepare search string
    $search = ' ' . $slug;

    // Base query for products
    $query = Product::where('status', '=', 1);

    // Add search conditions
    $query->where(function($q) use ($slug, $search, $request) {
        $q->where('name', 'like', '%' . $search . '%')
          ->orWhere('name', 'like', '%' . $slug . '%')
          ->orWhere('sku', 'like', '%' . $slug . '%')
          ->orWhere('slug', 'like', '%' . $slug . '%');

        if ($request->lang != 'en') {
            $q->orWhere('name_' . $request->lang, 'like', '%' . $slug . '%');
        }
    });

    // Add category search logic with status check
    if ($category_id) {
        $query->where(function($q) use ($category_id) {
            $q->where(function($subQuery) use ($category_id) {
                $subQuery->where('category_id', $category_id)
                         ->whereHas('category', function($catQuery) {
                             $catQuery->where('status', 1);
                         });
            })->orWhere(function($subQuery) use ($category_id) {
                $subQuery->where('subcategory_id', $category_id)
                         ->whereHas('subcategory', function($subCatQuery) {
                             $subCatQuery->where('status', 1);
                         });
            })->orWhere(function($subQuery) use ($category_id) {
                $subQuery->where('childcategory_id', $category_id)
                         ->whereHas('childcategory', function($childCatQuery) {
                             $childCatQuery->where('status', 1);
                         });
            });
        });
    }

    // Execute the query and filter out unwanted products
    $prods = $query->get()->reject(function ($item) {
        if ($item->user_id != 0) {
            if ($item->user->is_vendor != 2) {
                return true;
            }
        }
        return false;
    });

    $data = ProductLatestResource::collection($prods);
    return response()->json(array('success' => true, 'product_data' => $data, 'message' => 'Returned all products.', 'total_record' => $data->count()));
}


public function search_product_by_name(Request $request){
    $rules = [
        'lang_id' => 'integer',
        'currency_id' => 'integer',
        'slug' => 'nullable',
        'category_id' => 'integer|nullable', 
    ];

    $validator = Validator::make($request->all(), $rules);
     
    if ($validator->fails()) {
        return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
    }
    
    // Set default currency if not provided
    if (!$request->currency_id) {
        $request->currency_id = 1;
    }

    if (empty($request->slug)) {
        return response()->json(['success' => true, 'product_name_data' => [], 'message' => 'No slug provided.', 'total_record' => 0]);
    }

    $curr = Helper::get_currency($request->currency_id);
    $request->request->add(['curr' => $curr]);
    $slug = $request->slug;
    $category_id = $request->category_id;

    // Prepare search string
    $search = ' ' . $slug;

    // Base query for products
    $query = Product::where('status', '=', 1);

    // Add search conditions
    $query->where(function($q) use ($slug, $search, $request) {
        $q->where('name', 'like', '%' . $search . '%')
          ->orWhere('name', 'like', '%' . $slug . '%');
      

        if ($request->lang != 'en') {
            $q->orWhere('name_' . $request->lang, 'like', '%' . $slug . '%');
        }
    });

    // Add category search logic with status check
    if ($category_id) {
        $query->where(function($q) use ($category_id) {
            $q->where(function($subQuery) use ($category_id) {
                $subQuery->where('category_id', $category_id)
                         ->whereHas('category', function($catQuery) {
                             $catQuery->where('status', 1);
                         });
            })->orWhere(function($subQuery) use ($category_id) {
                $subQuery->where('subcategory_id', $category_id)
                         ->whereHas('subcategory', function($subCatQuery) {
                             $subCatQuery->where('status', 1);
                         });
            })->orWhere(function($subQuery) use ($category_id) {
                $subQuery->where('childcategory_id', $category_id)
                         ->whereHas('childcategory', function($childCatQuery) {
                             $childCatQuery->where('status', 1);
                         });
            });
        });
    }

    // Limit to the first 6 products and execute the query
    $prods = $query->take(10)->get()->reject(function ($item) {
        if ($item->user_id != 0) {
            if ($item->user->is_vendor != 2) {
                return true;
            }
        }
        return false;
    });

    // Extract only the product names
    $productNames = $prods->pluck('name');

    return response()->json(array(
        'success' => true, 
        'product_name_data' => $productNames, 
        'message' => 'Returned first six product names.', 
        'total_record' => $productNames->count()
    ));

}
    public function productWithFilter(Request $request)
    {
        //--- Validation Section
        $rules = [
            'cat' => 'required|integer',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        $cat = null;
        $subcat = null;
        $childcat = null;
        $curr = Helper::get_currency($request->currency_id);

        $per_page = $request->per_page;
        $id = $request->cat;
        $id1 = $request->subcat;
        $id2 = $request->childcat;
        $minprice = $request->min;
        $maxprice = $request->max;
        $minprice = round(($minprice / $curr), 2);
        $maxprice = round(($maxprice / $curr), 2);

        if (!empty($id)) {
            $cat = Category::where('id', $id)->first();
            if (!empty($cat))
                $data['cat'] = $cat;
            else
                return response()->json(array('success' => false, 'msg' => 'Category not found!'), 422);
        }
        if (!empty($id1)) {
            $subcat = Subcategory::where('id', $id1)->first();
            if (!empty($subcat))
                $data['subcat'] = $subcat;
            else
                return response()->json(array('success' => false, 'msg' => 'Category not found!'), 422);
        }
        if (!empty($id2)) {
            $childcat = Childcategory::where('id', $id2)->first();
            if (!empty($childcat))
                $data['childcat'] = $childcat;
            else
                return response()->json(array('success' => false, 'msg' => 'Category not found!'), 422);
        }

        if ($id != 0) {
            $query = Product::where('category_id', $id);
        }

        if ($id1 != 0) {
            $query->where('subcategory_id', $id1);
        }

        if ($id2 != 0) {
            $query->where('childcategory_id', $id2);
        }

        if ($minprice != 0) {
            $query->where('price', '>=', $minprice);
        }

        if ($maxprice != 0) {
            $query->where('price', '<=', $maxprice);
        }

        if (!empty($cat)) {
            foreach ($cat->attributes as $key => $attribute) {
                $inname = $attribute->input_name;
                $chFilters = $request["$inname"];
                if (!empty($chFilters)) {
                    $flag = 1;
                    foreach ($chFilters as $key => $chFilter) {
                        if ($key == 0) {
                            $query->where('attributes', 'like', '%' . '"' . $chFilter . '"' . '%');
                        } else {
                            $query->orWhere('attributes', 'like', '%' . '"' . $chFilter . '"' . '%');
                        }
                    }
                }
            }
        }

        if (!empty($subcat)) {
            foreach ($subcat->attributes as $attribute) {
                $inname = $attribute->input_name;
                $chFilters = $request["$inname"];
                if (!empty($chFilters)) {
                    $flag = 1;
                    foreach ($chFilters as $key => $chFilter) {
                        if ($key == 0 && $flag == 0) {
                            $query->where('attributes', 'like', '%' . '"' . $chFilter . '"' . '%');
                        } else {
                            $query->orWhere('attributes', 'like', '%' . '"' . $chFilter . '"' . '%');
                        }
                    }
                }
            }
        }

        if (!empty($childcat)) {
            foreach ($childcat->attributes as $attribute) {
                $inname = $attribute->input_name;
                $chFilters = $request["$inname"];
                if (!empty($chFilters)) {
                    $flag = 1;
                    foreach ($chFilters as $key => $chFilter) {
                        if ($key == 0 && $flag == 0) {
                            $query->where('attributes', 'like', '%' . '"' . $chFilter . '"' . '%');
                        } else {
                            $query->orWhere('attributes', 'like', '%' . '"' . $chFilter . '"' . '%');
                        }
                    }
                }
            }
        }

        $product = $query->where('status', 1)->paginate(6);
        
            $response = [
                'success' => true,
                'message' =>  count($product) > 0 ? 'Returned all top products.' : 'Empty record.',
                'data' => ProductResource::collection($product),
                'total_record' => $product->total(),
                'current_page' => $product->currentPage(),
                'last_page' => $product->lastPage(),
                'per_page' => $product->perPage(),
            ];

            return response()->json($response);
        
    }
        
    public function related_product($slug)
    {
        //--- Validation Section
        if (!isset($slug) || $slug == '') {
            return response()->json(array('success' => false, 'msg' => 'The slug field is required.'), 422);
        }
        //--- Validation Section Ends
        $product = Product::where('slug', '=', $slug)->firstOrFail();
        $related_product = $product->category->products()->where('status', '=', 1)->where('id', '!=', $product->id)->get();
        if ($related_product->isEmpty()) {
            return response()->json(array('success' => false, 'product_data' => $related_product, 'message' => 'Empty record.', 'total_record' => $related_product->count()), 422);
        } else {
            $related_product = ProductResource::collection($related_product);
            return response()->json(array('success' => true, 'product_data' => $related_product, 'message' => 'Returned all products.', 'total_record' => $related_product->count()));
        }
    }

    public function product_details(Request $request)
    {
        
        
        //--- Validation Section
        $rules = [
            // 'lang' => 'required|integer',
            // 'currency_id' => 'required|integer',
            'id' => 'required|integer'
        ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends
        $data = Product::with(['galleries', 'user'])->where('status', '=', 1)->where('id', '=', $request->id)->get();
        // return $data;
        if ($data->isEmpty()) {
            return response()->json(array('success' => false, 'product_data' => $data, 'message' => 'Empty record.', 'total_record' => $data->count()), 422);
        } else {
            
            $data = ProductDetailsResource::collection($data);
            $data = (object) $data[0];
            
       
         
         
          $user = DB::table('users')->where('users.id','=',$data->user_id)->get();
          $shopImage = $user->isEmpty() ? null : $user[0]->shop_image;
          $shopId = $user->isEmpty() ? null : $user[0]->id;
          $data->shop_image = $shopImage;
          $data->shopId = $shopId;

           
        
           
            return response()->json(array('success' => true,
            'product_data' => $data,
            'message' => 'Returned all products.', 'total_record' => $data->count()));
        }
    }

    public function product_reviews($id)
    {
        $reviews = Product::with('ratings')->where('id', $id)->first();
        if (empty($reviews)) {
            return response()->json(array('success' => false, 'data' => array(), 'message' => 'Empty record.', 'total_record' => 0), 422);
        } else {
            $reviews = ReviewsResource::collection($reviews->ratings);
            return response()->json(array('success' => true, 'data' => $reviews, 'message' => 'Returned all data.', 'total_record' => $reviews->count()));
        }
    }

    public function products_by_vendor_id(Request $request)
    {
        //--- Validation Section
        $rules = [
            'lang_id' => 'required|integer',
            'currency_id' => 'required|integer',
            'vendor_id' => 'required|integer',
            'per_page' => 'required|integer'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        $curr = Helper::get_currency($request->currency_id);
        $request->request->add(['curr' => $curr]);
        $per_page = $request->per_page;

        $data = Product::with('galleries')->where('status', '=', 1)->where('user_id', '=', $request->vendor_id)->get();
        $collection = new ProductCollection($data->paginate($per_page));
        if ($data->isEmpty()) {
            return response()->json(array('success' => false, 'product_data' => $collection, 'message' => 'Empty record.', 'total_record' => $collection->count()), 422);
        } else {
            return response()->json(array('success' => true, 'data' => $collection, 'message' => 'Returned all products.', 'total_record' => $collection->count()));
        }
    }

    public function get_flash_deals(Request $request)
    {
        $product = Product::where('is_discount', '=', 1)->paginate(3);
        $response = [
                'success' => true,
                'message' =>  count($product) > 0 ? 'Returned all top products.' : 'Empty record.',
                'data' => ProductResource::collection($product),
                'total_record' => $product->total(),
                'current_page' => $product->currentPage(),
                'last_page' => $product->lastPage(),
                'per_page' => $product->perPage(),
                'prev_page_url' => $product->previousPageUrl(),
                'next_page_url' => $product->nextPageUrl(),
            ];

        return response()->json($response);
        
    }

    public function getWishlist(Request $request)
    {
        //--- Validation Section
        $rules = [
            'lang_id' => 'required|integer',
            'currency_id' => 'required|integer',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        $curr = Helper::get_currency($request->currency_id);
        $request->request->add(['curr' => $curr]);

        if (User::where('verification_link', '=', $request->bearerToken())->count() > 0) {
            $user_id = User::where('verification_link', '=', $request->bearerToken())->first()->id;
            $wishes = Wishlist::where('user_id', '=', $user_id)->pluck('product_id');
            $wishlist = Product::with('galleries')->where('status', '=', 1)->whereIn('id', $wishes)->get();
            if ($wishlist->isEmpty()) {
                return response()->json(array('success' => false, 'data' => $wishlist, 'message' => 'Empty record.', 'total_record' => $wishlist->count()), 422);
            } else {
                $data = ProductResource::collection($wishlist);
                return response()->json(array('success' => true, 'data' => $data, 'message' => 'Returned all data.', 'total_record' => $data->count()));
            }
        } else {
            // user not found
            return response()->json(array('success' => false, 'msg' => 'No Account Found With This Token.'), 422);
        }
    }

    public function addWishlist(Request $request)
    {
        //--- Validation Section
        $rules = [
            'product_id' => 'required|integer',
            'user_id' => 'required|integer'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        if (User::where('verification_link', '=', $request->bearerToken())->count() > 0) {
            $ck_user = User::where('id', '=', $request->user_id)->count();
            if ($ck_user > 0) {
                $ck = Wishlist::where('user_id', '=', $request->user_id)->where('product_id', '=', $request->product_id)->get()->count();
                if ($ck > 0) {
                    return response()->json(array('success' => false, 'msg' => 'This product already added to your wishlist!'), 422);
                }
                $wish = new Wishlist();
                $wish->user_id = $request->user_id;
                $wish->product_id = $request->product_id;
                $wish->save();
                return response()->json(array('success' => true, 'msg' => 'This product has been added to your wishlist successfully!'));
            } else {
                return response()->json(array('success' => false, 'msg' => 'User not found!'), 422);
            }
        } else {
            // user not found
            return response()->json(array('success' => false, 'msg' => 'No Account Found With This Token.'), 422);
        }
    }

    public function removeWishlist(Request $request)
    {
        //--- Validation Section
        $rules = [
            'product_id' => 'required|integer',
            'user_id' => 'required|integer'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        if (User::where('verification_link', '=', $request->bearerToken())->count() > 0) {
            $ck_user = User::where('id', '=', $request->user_id)->count();
            if ($ck_user > 0) {
                $ck = Wishlist::where('user_id', '=', $request->user_id)->where('product_id', '=', $request->product_id)->get()->count();
                if ($ck > 0) {
                    $wish = Wishlist::where('user_id', '=', $request->user_id)->where('product_id', '=', $request->product_id)->first();
                    $wish->delete();
                    return response()->json(array('success' => true, 'msg' => 'This product has been deleted from your wishlist successfully!'));
                } else {
                    return response()->json(array('success' => false, 'msg' => 'This product not found on your wishlist!'), 422);
                }
            } else {
                return response()->json(array('success' => false, 'msg' => 'User not found!'), 422);
            }
        } else {
            // user not found
            return response()->json(array('success' => false, 'msg' => 'No Account Found With This Token.'), 422);
        }
    }

    public function getReviewProductByUser(Request $request)
    {
        if (User::where('verification_link', '=', $request->bearerToken())->count() > 0) {
            $user_id = User::where('verification_link', '=', $request->bearerToken())->first()->id;
            $reviews = Rating::where('user_id', '=', $user_id)->get();
            if ($reviews->isEmpty()) {
                return response()->json(array('success' => false, 'data' => $reviews, 'message' => 'Empty record.', 'total_record' => $reviews->count()), 422);
            } else {
                return response()->json(array('success' => true, 'data' => $reviews, 'message' => 'Returned all data.', 'total_record' => $reviews->count()), 422);
            }
        } else {
            // user not found
            return response()->json(array('success' => false, 'msg' => 'No Account Found With This Token.'), 422);
        }
    }

    public function addReviewProduct(Request $request)
    {
        //--- Validation Section
        $rules = [
            'rating' => 'required|integer|min:1|max:5',
            'user_id' => 'required|integer',
            'product_id' => 'required|integer',
            'review' => 'required|min:5',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        if (User::where('verification_link', '=', $request->bearerToken())->where('id', '=', $request->user_id)->count() > 0) {

            $ck = 0;
            $orders = Order::where('user_id', '=', $request->user_id)->where('status', '=', 'completed')->get();
            foreach ($orders as $order) {
                $cart = unserialize(bzdecompress(utf8_decode($order->cart)));
                foreach ($cart->items as $product) {
                    if ($request->product_id == $product['item']['id']) {
                        $ck = 1;
                        break;
                    }
                }
            }
            if ($ck == 1) {
                $user = User::where('verification_link', '=', $request->bearerToken())->where('id', '=', $request->user_id)->first();
                $prev = Rating::where('product_id', '=', $request->product_id)->where('user_id', '=', $user->id)->get();
                if (count($prev) > 0) {
                    return response()->json(array('success' => false, 'msg' => 'You have reviewed it already!'), 422);
                }
                $Rating = new Rating;
                $Rating->fill($request->all());
                $Rating['review_date'] = date('Y-m-d H:i:s');
                $Rating->save();
                return response()->json(array('success' => true, 'msg' => 'Your Rating Submitted Successfully.'));
            } else {
                return response()->json(array('success' => false, 'msg' => 'You must buy this product first!'), 422);
            }
        } else {
            // user not found
            return response()->json(array('success' => false, 'msg' => 'No Account Found With This Token.'), 422);
        }
    }

    public function editReviewProduct(Request $request)
    {
        //--- Validation Section
        $rules = [
            'review_id' => 'required|integer',
            'new_review' => 'required|min:5'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        if (User::where('verification_link', '=', $request->bearerToken())->count() > 0) {
            $user_id = User::where('verification_link', '=', $request->bearerToken())->first()->id;
            $has_rating = Rating::where('id', '=', $request->review_id)->where('user_id', '=', $user_id)->get();
            if (count($has_rating) > 0) {
                $review = Rating::findOrFail($request->review_id);
                $review->review = $request->new_review;
                $review->update();
                return response()->json(array('success' => true, 'msg' => 'Your Rating Update Successfully.'));
            } else {
                return response()->json(array('success' => false, 'msg' => "This review doesn't belong to the current user!"), 422);
            }
        } else {
            // user not found
            return response()->json(array('success' => false, 'msg' => 'No Account Found With This Token.'), 422);
        }
    }

    public function removeReviewProduct(Request $request)
    {
        //--- Validation Section
        $rules = [
            'review_id' => 'required|integer',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        if (User::where('verification_link', '=', $request->bearerToken())->count() > 0) {
            $user_id = User::where('verification_link', '=', $request->bearerToken())->first()->id;
            $has_rating = Rating::where('id', '=', $request->review_id)->where('user_id', '=', $user_id)->get();
            if (count($has_rating) > 0) {
                $review = Rating::where('id', '=', $request->review_id)->where('user_id', '=', $user_id)->first();
                $review->delete();
                return response()->json(array('success' => true, 'msg' => 'Your rating has been deleted Successfully!'));
            } else {
                return response()->json(array('success' => false, 'msg' => "This review doesn't belong to the current user!"), 422);
            }
        } else {
            // user not found
            return response()->json(array('success' => false, 'msg' => 'No Account Found With This Token.'), 422);
        }
    }

    public function checkAttribute(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $attributes = $request->input("attributes");
        $productAttributes = ProductAttribute::where("product_id", $request->product_id)->get();
        $selected = null;
        foreach ($productAttributes as $item) {
            $temp = json_decode($item->attribute);
            $optionsIds = [];
            foreach ($temp as $item1) {
                $optionsIds[] = $item1->id;
            }
            $item->optionsIds = $optionsIds;
            $selected = $item;
            foreach ($attributes as $attribute) {
                if (!in_array($attribute, $optionsIds)) {
                    $selected = null;
                    break;
                }
            }
            if ($selected)
                break;
        }
        return response()->json([
            "success" => true,
            "data" => [
                "id" => $selected->id,
                "price" => $selected->price,
                "qty" => $selected->qty,
            ]
        ]);
    }
    
    public function evaluate(Request $request)
    {
        //--- Validation Section
        $rules = [
            'rating' => 'required|integer|min:1|max:5',
            'user_id' => 'required|integer',
            'product_id' => 'required|integer|exists:products,id',
            'review' => 'required|min:5',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        $prev = Rating::where('product_id', '=', $request->product_id)->where('user_id', '=', $request->user_id)->get();
        if (count($prev) > 0) {
            return response()->json(array('success' => false, 'msg' => 'You have reviewed it already!'), 422);
        }
        $Rating = new Rating;
        $Rating->fill($request->all());
        $Rating['review_date'] = date('Y-m-d H:i:s');
        $Rating->save();

        $data = Product::with('galleries')->where('status', '=', 1)->where('id', '=', $request->product_id)->get();
        $data = ProductDetailsResource::collection($data);
        $data = (object) $data[0];
        return response()->json(array('success' => true, 'product_data' => $data, 'message' => 'Your Rating Submitted Successfully.', 'total_record' => $data->count()));
    }

    public function update_evaluate(Request $request)
    {
        //--- Validation Section
        $rules = [
            'review_id' => 'required|integer|exists:ratings,id',
            'rating' => 'required|integer|min:1|max:5',
            'user_id' => 'required|integer',
            'new_review' => 'required|min:5'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        $has_rating = Rating::where('id', '=', $request->review_id)->where('user_id', '=', $request->user_id)->get();

        if (count($has_rating) > 0) {
            $review = Rating::findOrFail($request->review_id);
            $review->review = $request->new_review;
            $review->update();

            // dd($review);

            $data = Product::with('galleries')->where('status', '=', 1)->where('id', '=', $review->product_id)->get();

            $data = ProductDetailsResource::collection($data);
            $data = (object) $data[0];
            return response()->json(array('success' => true, 'product_data' => $data, 'message' => 'Your Rating Update Successfully.', 'total_record' => $data->count()));
        } else {
            return response()->json(array('success' => false, 'msg' => "This review doesn't belong to the current user!"), 422);
        }
    }
    public function delete_evaluate(Request $request)
    {
        //--- Validation Section
        $rules = [
            'review_id' => 'required|integer',
            'user_id' => 'required|integer|exists:users,id',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        $has_rating = Rating::where('id', '=', $request->review_id)->where('user_id', '=', $request->user_id)->get();
        if (count($has_rating) > 0) {
            $review = Rating::where('id', '=', $request->review_id)->where('user_id', '=', $request->user_id)->first();
            $review->delete();
            $data = Product::with('galleries')->where('status', '=', 1)->where('id', '=', $review->product_id)->get();
            $data = ProductDetailsResource::collection($data);
            $data = (object) $data[0];
            return response()->json(array('success' => true, 'product_data' => $data, 'message' => 'Your rating has been deleted Successfully!', 'total_record' => $data->count()));
        } else {
            return response()->json(array('success' => false, 'msg' => "This review doesn't belong to the current user!"), 422);
        }
    }

}
