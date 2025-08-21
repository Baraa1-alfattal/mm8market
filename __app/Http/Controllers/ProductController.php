<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductDetailsResource;
use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\Wishlist;
use App\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {


        $wishes = "";
        if(Auth::guard('web')->check()){
            $wishes = Wishlist::where('user_id','=',Auth::guard('web')->user()->id)->pluck('product_id');
        }

        if(Auth::guard('web')->user()){

            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id','=', $userId)->first();
            // dd($cart);
            // $cartItems = CartItem::
            $cartItems = $this->CartItems();
        }else{
            $cartItems = [];
            $cart = [];
        }

        $data = Product::with('galleries')->where('status', '=', 1)->where('name', '=', $id)->get();
        $product = ProductDetailsResource::collection($data);
        $productDetails = (object) $data[0];


        if($data){
            $views = View::where('product_id',$data[0]->id)->first();




            if(isset($views)){
                $views->update([
                    'count' => $views->count + 1 ,
                ]);
            }else{
                $dataView['visitor'] = 'null';
                $dataView['product_id'] = $data[0]->id ;
                $dataView['count'] = 1;
                $views = View::create($dataView);
            }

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
            if(isset($temp)){

                foreach ($temp as $key1 => $value) {
                    $attribute_option = AttributeOption::where("id", $value->id)->first();
                    if(isset($attribute_option)){

                        $attribute_name = Attribute::where("id", $attribute_option->attribute_id)->first();
                        // dd($attribute_option->attribute_id);
                        if(isset($attribute_name)){

                            if (!isset($attr[$attribute_name->name])) {
                                $attr[$attribute_name->name] = array();
                            }
                            if ($keyOption == 0) {
                                array_push($attr[$attribute_name->name], $value);
                                $keyOption = +1;
                            } else {
                                foreach ($attr[$attribute_name->name] as $key2 => $option) {
                                    if($value->id == $option->id){
                                        $check = true;
                                    }
                                }
                                    if($value->is_default == 1){
                                        foreach($attr[$attribute_name->name] as $key3 => $replace){
                                            // dd($replace);
                                            if($value->id == $replace->id){
                                                $attr[$attribute_name->name] = collect($attr[$attribute_name->name])->unique("id")->values()->all();

                                                // $replace->is_default == 1;
                                                $attr[$attribute_name->name][$key3]->is_default = 1;
                                                // dd($key3,$replace,$value,$attr[$attribute_name->name]);
                                                // array_shift($attr[$attribute_name->name]);
                                                // array_push($attr[$attribute_name->name], $value);
                                                $attr[$attribute_name->name] = collect($attr[$attribute_name->name])->unique("id")->values()->all();
                                                // dd($attr[$attribute_name->name]);
                                                // dd($attr,$value);
                                            }else{
                                                $attr[$attribute_name->name] = collect($attr[$attribute_name->name])->unique("id")->values()->all();

                                                 array_push($attr[$attribute_name->name], $value);
                                            }
                                        }
                                    }else{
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

        $relatedProduct = Product::where('category_id', $category->id)->get();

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

        return view('front.product',
        [
            'productDetails' => $productDetails,
            'relatedProduct' => $relatedProduct,
            'wishes' => $wishes,
            'cart' => $cart,
            'cartItems' => $cartItems,
            'categoryAttr' => $categoryAttr,
            'subCategoryAttr' => $subCategoryAttr,
            'childCategoryAttr' => $childCategoryAttr,
            'default_attributes' => $default_attributes,
            'attr' => $attr

        ]);
    }
    public function CartItems()
    {

        $userId = Auth::guard('web')->user()->id;
        $cart = Cart::where('user_id','=', $userId)->first();

        $cartItems = DB::table('cart_items')->where('cart_id', '=', $cart->id)->get();
        // dd($data);
        // return CartItemResource::collection($data);
        if(count($cartItems) != 0){

            foreach($cartItems as $key => $item){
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
        }else{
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
        $product = Product::find($request->product_id);

        if (isset($product))
        {
            $total_price = $product->price;
            $stock = $product->stock ;
            $product_attributes = DB::table('products_options_attributes')
                                            ->where('product_id', $request->product_id)
                                            ->where('price', '!=', 0.00)
                                            ->get();

            $product_attributes_default = DB::table('products_options_attributes')
            ->where('product_id', $request->product_id)
            ->where('price', '==', 0.00)
            ->first();
            // dd($product_attributes_default);
            if(isset($product_attributes_default)){

                $stock = $product_attributes_default->qty;
            }

            foreach ($product_attributes as $key => $product_attribute)
            {
                $is_exsist = true;
                $attribute = json_decode($product_attribute->attribute);
                // dd($product_attribute->qty);

                foreach ($attribute as $key => $attribut)
                {
                    if(!in_array($attribut->name, $request['attributes'])){
                        // dd($attribute);

                        $is_exsist = false;
                        // $stock = $product_attribute->qty;
                        // dd($stock);
                        // $stock = $product_attribute->qty;
                    }
                }

                if($is_exsist){
                    // dd('asd');
                    $total_price = $total_price + $product_attribute->price;
                    // $stock = $product_attribute->qty;
                    $stock = $product_attribute->qty;
                }
                // $stock = $stock - $product_attribute->qty;
            }
            return [
                'total_price' => $total_price,
                'stock' => $stock];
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
