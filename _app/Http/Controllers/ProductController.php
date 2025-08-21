<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductDetailsResource;
use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\Rating;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\Socialsetting;
use App\Models\Wishlist;
use App\OptionDelevery;
use App\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Session;
use App\Models\Childcategory;
use App\Models\Subcategory;
use App\AppNotifications;



class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }
    
    
    public function show2(Request $request)
    {
        
        // $categoryId = $request->input('category_id');
        // $subcategoryId = $request->input('subcategory_id');
        // $childCategoryId = $request->input('child_category_id');
    
        // dd($childCategoryId);
        $wishes = null ;
        $notifications =  []; ;
            $wishes = "";
            if (Auth::guard('web')->check()) {
                $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
            }
    
    
            if (Auth::guard('web')->user()) {
    
                $userId = Auth::guard('web')->user()->id;
                $cart = Cart::where('user_id', '=', $userId)->first();
                // dd($cart);
                // $cartItems = CartItem::
                $cartItems = $this->CartItems();
                $notifications = $this->notification();
    
            } else {
              if (Session::get('user_number_id')) {
    
                    $cart = CartQust::where('user_number_id', '=', Session::get('user_number_id'))->get();
                } else {
                    $cart = [];
                }
                $cartItems = [];
                $notifications = [];
    
            }
    
    
        
        $productsQuery = Product::query();
    
        if ($request->id = 'latest') {
            $productsQuery->where('latest', 1);
        } elseif ($request->id = 'populer') {
            $productsQuery->where('trending', 1);
        } elseif ($request->id = 'discount') {
            $productsQuery->where('is_discount', 1);
        }elseif($request->id = 'special')
        {
           $productsQuery->where('featured', 1);
        }
    
        $products = $productsQuery->where('status',1)->get();
        
        
        
    
        return view('front.categoryShow', [
            'products' => $products,
            'wishes' => $wishes,
            'cartItems' => $cartItems ?? [],
            'cart' => $cart ?? null,
            'notifications' => $notifications ,
        ]);
    }
    
    

    public function getGalleryByColor(Request $request)
    {
        $galleries = Gallery::where('product_id', $request->product_id)
            ->where('color_attribute_id', $request->color_id)
            ->get();
    
        return response()->json(['galleries' => $galleries]);
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        

        $wishes = "";
        if (Auth::guard('web')->check()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
        }

        if (Auth::guard('web')->user()) {

            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id', '=', $userId)->first();
            // dd($cart);
            // $cartItems = CartItem::
            $cartItems = $this->CartItems();
            $notifications = $this->notification();

        } else {
            $cartItems = [];
            $cart = [];
            $notifications = [];

        }

        $data = Product::with('galleries')->where('status', '=', 1)->where('name', '=', $id)->get();
        // var_dump($data->first()->galleries);
        if (isset ($data->first()->galleries))
            $galleries = $data->first()->galleries;
        
        if (count($data) > 0) {
        $product = ProductDetailsResource::collection($data);
        $productDetails = (object) $data[0];
            $views = View::where('product_id', $data[0]->id)->first();
            if (isset($views)) {
                $views->update([
                    'count' => $views->count + 1,
                ]);
            } else {
                $dataView['visitor'] = 'null';
                $dataView['product_id'] = $data[0]->id;
                $dataView['count'] = 1;
                $views = View::create($dataView);
            }

            if ($productDetails->is_delivery_option == 1) {
                $delivery_option = OptionDelevery::where('product_id', $productDetails->id)->first();
            } else {
                $delivery_option = [];
            }
       

        $stock = DB::table('products_options_attributes')
            ->where('product_id', $productDetails->id)
            ->where('price', '==', 0.00)
            ->first();


        $attr = array();
        $test = ProductAttribute::where("product_id", $productDetails->id)->get();
        $keyOption = 0;
        $check = false;
        foreach ($test as $key => $item) {
            $temp = json_decode($item->attribute);
            if (isset($temp)) {

                foreach ($temp as $key1 => $value) {
                    $attribute_option = AttributeOption::where("id", $value->id)->first();
                    if (isset($attribute_option)) {

                        $attribute_name = Attribute::where("id", $attribute_option->attribute_id)->first();
                        // dd($attribute_option->attribute_id);
                        if (isset($attribute_name)) {

                            if (!isset($attr[$attribute_name->name])) {
                                $attr[$attribute_name->name] = array();
                            }
                            if ($keyOption == 0) {
                                array_push($attr[$attribute_name->name], $value);
                                $keyOption = +1;
                            } else {
                                foreach ($attr[$attribute_name->name] as $key2 => $option) {
                                    if ($value->id == $option->id) {
                                        $check = true;
                                    }
                                }
                                if ($value->is_default == 1) {
                                    foreach ($attr[$attribute_name->name] as $key3 => $replace) {
                                        // dd($replace);
                                        if ($value->id == $replace->id) {
                                            $attr[$attribute_name->name] = collect($attr[$attribute_name->name])->unique("id")->values()->all();

                                            // $replace->is_default == 1;
                                            $attr[$attribute_name->name][$key3]->is_default = 1;
                                            // dd($key3,$replace,$value,$attr[$attribute_name->name]);
                                            // array_shift($attr[$attribute_name->name]);
                                            // array_push($attr[$attribute_name->name], $value);
                                            $attr[$attribute_name->name] = collect($attr[$attribute_name->name])->unique("id")->values()->all();
                                            // dd($attr[$attribute_name->name]);
                                            // dd($attr,$value);
                                        } else {
                                            $attr[$attribute_name->name] = collect($attr[$attribute_name->name])->unique("id")->values()->all();

                                            array_push($attr[$attribute_name->name], $value);
                                        }
                                    }
                                } else {
                                    $attr[$attribute_name->name] = collect($attr[$attribute_name->name])->unique("id")->values()->all();

                                    array_push($attr[$attribute_name->name], $value);
                                }
                            }

                            $attr[$attribute_name->name] = collect($attr[$attribute_name->name])->unique('id')->values()->all();

                            // $attr[$attribute_name->name] = array_filter($attr[$attribute_name->name], function($item) {
                            //     return $item->is_default == 1;
                            // });

                        }
                    }
                }
            }
        }

        $category = Category::findOrFail($productDetails->category_id);

        $relatedProduct = Product::where('category_id', $category->id)->where('status',1)->get();

        //get category
        $categoryAttr = Attribute::where('attributable_id', '=', $productDetails->category_id)
            ->where('attributable_type', '=', 'App\Models\Category')
            ->get();

        //get sub category
        $subCategoryAttr = Attribute::where('attributable_id', '=', $productDetails->sub_category_id)
            ->where('attributable_type', '=', 'App\Models\Subc ategory')
            ->get();

        //get child category
        $childCategoryAttr = Attribute::where('attributable_id', '=', $productDetails->child_category_id)
            ->where('attributable_type', '=', 'App\Models\Childcategory')
            ->get();

        $default_attributes = DB::table('products_options_attributes')
            ->where('product_id', $productDetails->id)
            ->where('is_default', 1)
            ->get();
        
         if ($productDetails->childcategory_id) {

            $childCategory = Childcategory::where('id', $productDetails->childcategory_id)->first();
            if ($childCategory->is_commission = true) {
                $commission_value = $childCategory->commission_value;
            }
        } elseif ($productDetails->subcategory_id) {
            $subCategory = Subcategory::where('id', $productDetails->subcategory_id)->first();
            if ($subCategory->is_commission = true) {
                $commission_value = $subCategory->commission_value;
            }
        } else {
            if ($category->is_commission = true) {
                $commission_value = $category->commission_value;
            } else {
                $commission_value = 0;
            }
        }
        
        $ratings = Rating::where('product_id', $productDetails->id)->get();
        $averageRating = Rating::where('product_id', $productDetails->id)->avg('rating');
        $averageRating = intval($averageRating);
        
        // dd($data[0]->photo);
        if (empty($galleries))
        $galleries [] = $data[0]->photo ; 
        
        
        
     
        //   dd($galleries);
        return view(
            'front.product',
            [
                'galleries' => $galleries ?? [],
                'productDetails' => $productDetails,
                'relatedProduct' => $relatedProduct,
                'wishes' => $wishes,
                'cart' => $cart,
                'cartItems' => $cartItems,
                'categoryAttr' => $categoryAttr,
                'subCategoryAttr' => $subCategoryAttr,
                'childCategoryAttr' => $childCategoryAttr,
                'default_attributes' => $default_attributes,
                'attr' => $attr,
                'delivery_option' => $delivery_option,
                'commission_value' =>  $commission_value,
                'ratings' => $ratings,
                'averageRating' => $averageRating,
                'notifications' => $notifications,
            ]
        );
        }
        else{
             return redirect()->back()->with('error', trans('front.F169'));
        }
    }
    
    public function notification()
    {
        $userId = Auth::guard('web')->user()->id;

        $notification = AppNotifications::where('user_id', $userId)->orderBy('created_at', 'desc')->limit(10)->get();

        return $notification;
    }
    public function CartItems()
    {

        $userId = Auth::guard('web')->user()->id;
        $cart = Cart::where('user_id', '=', $userId)->first();
        if($cart)
        {$cartItems = DB::table('cart_items')->where('cart_id', '=', $cart->id)->get();
        // dd($data);
        // return CartItemResource::collection($data);
        if (count($cartItems) != 0) {

            foreach ($cartItems as $key => $item) {
                // dd($item);
                $product = Product::where('id', $item->product_id)->first();
                // dd($product);

                $data[$key]['name'] = $product->name;
                $data[$key]['name_ar'] = $product->name_ar;
                $data[$key]['productId'] = $product->id;
                $data[$key]['cartItemId'] = $item->id;
                $data[$key]['details'] = $product->details;
                $data[$key]['price'] = $product->price;
                $data[$key]['photo'] = $product->photo;
                $data[$key]['quantity'] = $item->quantity;
                $data[$key]['totalPrice'] = $item->price;
            }
        } else {
            $data = [];
        }}
         else {
            $data = [];
        }

        // dd($data);
        return $data;
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    
    public function getprice(Request $request)
{  
    // dd($request['attribute_id']);
    $product = Product::find($request->product_id);

    $baseImageUrl = url('/assets/images/galleries/');

    if (isset($product)) {
        $total_price = $product->price;
        $stock = $product->stock;
        $product_attributes = DB::table('products_options_attributes')
            ->where('product_id', $request->product_id)
            // ->where('price', '!=', 0.00)
            ->get();

        $product_attributes_default = DB::table('products_options_attributes')
            ->where('product_id', $request->product_id)
            // ->where('price', '==', 0.00)
            ->first();

        if (isset($product_attributes_default)) {
            $stock = $product_attributes_default->qty;
        }

        

        foreach ($product_attributes as $product_attribute) {
            $is_exist = true;
            $attribute = json_decode($product_attribute->attribute);

            foreach ($attribute as $attribut) {
                if (!in_array($attribut->name, $request['attributes'])) {
                    $is_exist = false;
                }
            }

            if ($is_exist) {
                $total_price += $product_attribute->price;
                $stock = $product_attribute->qty;
            }
        }
        
        $attribute_ids = $request['attribute_id'];
        $attribute_photos = [];

        foreach ($attribute_ids as $requested_attribute_id) {
            $attribute_photo = DB::table('galleries')
                ->where('product_id', $request->product_id)
                ->where('color_atterbute_id', $requested_attribute_id)
                ->value('photo');

            // $attribute_photos[] = $attribute_photo;
             if ($attribute_photo) {
            $fullImagePath = $baseImageUrl . '/' . $attribute_photo;
            $attribute_photos[] = $fullImagePath;
        }
        }

        return [
            'total_price' => $total_price,
            'stock' => $stock,
            'attribute_photos' => $attribute_photos,
        ];
    }

    return false;
}


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
