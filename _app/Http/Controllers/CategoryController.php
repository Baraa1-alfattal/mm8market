<?php

namespace App\Http\Controllers;

use App\Http\Resources\SubCategoryResource;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Childcategory;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\DB;
use App\AppNotifications;
use Session;
use App\CartQust;
use App\Http\Resources\HomeSubCategoryResource;
use App\Http\Resources\ChildCategoryResource;
// use App\Http\Resources\SubCategoryResource;



class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // dd('test');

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
        $wishes = "";
        if (Auth::guard('web')->check()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
        }
        $categories = Category::all();
        $data = [];
        foreach ($categories as $key => $category) {
            $products = Product::where('category_id', $category->id)->where('status',1)->where('status',1)->get();
            $subs = Subcategory::where('category_id', $category->id)->with('childs')->where('status',1)->get();
            $subCatWithoutChilds  = [];
            $subCatWithChilds  = [];
            foreach ($products as $key => $sub) {
                if (isset($sub) && !empty($sub)) {
                    array_push($subCatWithChilds, $sub);
                } else {
                    array_push($subCatWithoutChilds, $sub);
                }
            }

            $data1 = [
                'category' => $category,
                'subs' => $subs,
                'subCatWithoutChilds' => $subCatWithoutChilds,
                'subCatWithChilds' => $subCatWithChilds,
            ];
            array_push($data, $data1);
        }
        // dd($data);
        $subsCategory = [];
        foreach ($categories as $category) {
            $subs = Subcategory::where('category_id', $category->id)->with('childs')->get();

            if ($subs) {
                array_push($subsCategory, $subs);
            }
        }
        return view('front.categories', [
            'wishes' =>   $wishes,
            'cartItems' => $cartItems,
            'cart' => $cart,
            'categories' => $categories,
            'subsCategory' => $subsCategory,
            'data' => $data,
            'notifications' => $notifications,

        ]);
    }
    
 
    public function subcategories(Request $request, $category_id)
    {
        $data = Subcategory::with('childs')->with('products')->where('category_id', $category_id)->get();
        return SubCategoryResource::collection($data);
    }

   public function childcategories(Request $request, $subcategory_id)
    {

        $data = Childcategory::with('products')->where('subcategory_id', $subcategory_id)->get();
        return ChildCategoryResource::collection($data);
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
     * 
     * 
     */
     
public function show_subs(Request $request)
{
     $categoryId = $request->input('category_id');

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

    if ($categoryId) {
        $productsQuery->where('category_id', $categoryId);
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

  public function showSubcategories($id, $screenWidth)
{
    // Initialize subcategories array
    $subcategories = [];

    // Fetch the subcategories with the necessary relationships
    if ($screenWidth > 520) {
        $data = Subcategory::with('childs', 'products')->where('category_id', $id)->where('status',1)->paginate(6);
    } else {
        $data = Subcategory::with('childs', 'products')->where('category_id', $id)->where('status',1)->paginate(6);
    }

        if ($data->isEmpty()) {
        // Find the category to get the slug
        $category = Category::find($id);
        if ($category) {
            $slug1 = $category->slug; // Get the slug for the category

         

            // Debugging: Print the route URL
            $routeUrl = route('front.subcat', ['slug1' => $slug1]);
           // dd($routeUrl); // Use this to ensure the URL is correctly generated

            // Redirect to the route with both slugs
            return redirect()->route('front.subcat', ['slug1' => $slug1]);
        }
    }



    // Wrap data with a resource collection
    $subcategories = SubCategoryResource::collection($data);

    // Other code for wishes, cart, and notifications
    $wishes = null;
    $notifications = [];
    $wishes = "";
    if (Auth::guard('web')->check()) {
        $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
    }

    if (Auth::guard('web')->user()) {
        $userId = Auth::guard('web')->user()->id;
        $cart = Cart::where('user_id', '=', $userId)->first();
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

    // Return the view with data
    return view('front.subcategories_partial', [
        'subcategories' => $subcategories,
        'categoryID' => $id,
        'wishes' => $wishes,
        'cartItems' => $cartItems ?? [],
        'cart' => $cart ?? null,
        'notifications' => $notifications,
    ]);
}


public function showchildcategories($id,$category_id ,$screenWidth)
{  
    // dd($screenWidth);
    
    $childcategories =[];
    if($screenWidth > 520 )
    $data = Childcategory::with('products')->where('subcategory_id', $id)->get()->paginate(6);
    else 
    $data = Childcategory::with('products')->where('subcategory_id', $id)->get()->paginate(6);
    $childcategories = ChildCategoryResource::collection($data);
    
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
    
    
     return view('front.childcategories_partial', [
        'childcategories' => $childcategories,
        'categoryID' => $category_id ,
        'subcategory_id' => $id ,
        'wishes' => $wishes,
        'cartItems' => $cartItems ?? [],
        'cart' => $cart ?? null,
        'notifications' => $notifications ,
    ]);
    

    // return view('front.subcategories_partial', compact('subcategories'));
}

    public function show2(Request $request)
{
    $categoryId = $request->input('category_id');
    $subcategoryId = $request->input('subcategory_id');
    $childCategoryId = $request->input('child_category_id');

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

    if ($childCategoryId) {
        $productsQuery->where('childcategory_id', $childCategoryId);
    } elseif ($subcategoryId) {
        $productsQuery->where('subcategory_id', $subcategoryId);
    } elseif ($categoryId) {
        $productsQuery->where('category_id', $categoryId);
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
 
     
     public function show($id)
    {
        // dd($id);
        // $category = Category::findOrFail($id);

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
        $category = Category::where('name', $id)->first();
        
        if($category){
            $products = Product::where('category_id', $category->id)->where('status',1)->get();
        }
        if (!isset($category)) {
            $category = Subcategory::where('name', $id)->first();
            if($category){
                $products = Product::where('subcategory_id', $category->id)->where('status',1)->get();
            }
            if (!isset($category)) {
                $category = Childcategory::where('name', $id)->first();
                if($category){
                    $products = Product::where('childcategory_id', $category->id)->where('status',1)->get();
                }
            }
        }
        
        // dd($products);

        // dd($category);
        return view('front.categoryShow', [
            'products' => $products ?? [],
            'wishes' =>   $wishes,
            'cartItems' => $cartItems,
            'cart' => $cart,
            'notifications' => $notifications,

        ]);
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
        // dd($cart);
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
        }
            else {
            $data = [];
        }
        } else {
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
    public function edit($id)
    {
        //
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
