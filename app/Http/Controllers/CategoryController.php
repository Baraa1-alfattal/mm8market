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
use App\AppNotifications;
use App\CartQust;
use App\Http\Resources\ChildCategoryResource;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cartItems = collect();
        $cart = [];
        $data = [];
        $notifications = [];

        if (Auth::guard('web')->user()) {
            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id', '=', $userId)->first();
            if ($cart) {
                $cartItems = CartItem::with(['product'])->where('cart_id', $cart->id)->get();
            }
            $notifications = $this->notification();
        }

        $wishes = "";
        if (Auth::guard('web')->check()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
        }
        
        $categories = Category::all();
        foreach ($categories as $key => $category) {
            $products = Product::where('category_id', $category->id)->where('status', 1)->where('status', 1)->get();
            $subs = Subcategory::where('category_id', $category->id)->with('childs')->where('status', 1)->get();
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

        $wishes = null;
        $notifications =  [];;
        $wishes = "";
        if (Auth::guard('web')->check()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
        }

        $cartItems = collect();
        $cart = [];
        $notifications = [];

        if (Auth::guard('web')->user()) {
            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id', $userId)->first();
            if ($cart) {
                $cartItems = CartItem::with(['product'])->where('cart_id', $cart->id)->get();
            }
            $notifications = $this->notification();
        } else {
            if (Session::get('user_number_id')) {
                $cart = CartQust::where('user_number_id', '=', Session::get('user_number_id'))->get();
            }
        }

        $productsQuery = Product::query();

        if ($categoryId) {
            $productsQuery->where('category_id', $categoryId);
        }

        $products = $productsQuery->where('status', 1)->get();

        return view('front.categoryShow', [
            'products' => $products,
            'wishes' => $wishes,
            'cartItems' => $cartItems ?? [],
            'cart' => $cart ?? null,
            'notifications' => $notifications,
        ]);
    }

    public function showSubcategories($id, $screenWidth)
    {
        // Initialize subcategories array
        $subcategories = [];

        // Fetch the subcategories with the necessary relationships
        if ($screenWidth > 520) {
            $data = Subcategory::with('childs', 'products')->where('category_id', $id)->where('status', 1)->paginate(6);
        } else {
            $data = Subcategory::with('childs', 'products')->where('category_id', $id)->where('status', 1)->paginate(6);
        }

        if ($data->isEmpty()) {
            // Find the category to get the slug
            $category = Category::find($id);
            if ($category) {
                $slug1 = $category->slug; // Get the slug for the category
                // Redirect to the route with both slugs
                return redirect()->route('front.subcat', ['slug1' => $slug1]);
            }
        }

        // Wrap data with a resource collection
        $subcategories = SubCategoryResource::collection($data);

        $wishes = "";
        $cart = [];
        $cartItems = collect();
        $notifications = [];

        if (Auth::guard('web')->user()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');

            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id', $userId)->first();
            if ($cart) {
                $cartItems = CartItem::with(['product'])->where('cart_id', $cart->id)->get();
            }
            $notifications = $this->notification();
        } else {
            if (Session::get('user_number_id')) {
                $cart = CartQust::where('user_number_id', '=', Session::get('user_number_id'))->get();
            }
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

    public function showchildcategories($id, $category_id, $screenWidth)
    {
        $childcategories = [];
        if ($screenWidth > 520)
            $data = Childcategory::with('products')->where('subcategory_id', $id)->get()->paginate(6);
        else
            $data = Childcategory::with('products')->where('subcategory_id', $id)->get()->paginate(6);
        $childcategories = ChildCategoryResource::collection($data);

        $wishes = "";
        $cart = [];
        $cartItems = collect();
        $notifications = [];

        if (Auth::guard('web')->user()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');

            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id', $userId)->first();
            if ($cart) {
                $cartItems = CartItem::with(['product'])->where('cart_id', $cart->id)->get();
            }
            $notifications = $this->notification();
        } else {
            if (Session::get('user_number_id')) {
                $cart = CartQust::where('user_number_id', '=', Session::get('user_number_id'))->get();
            }
        }

        return view('front.childcategories_partial', [
            'childcategories' => $childcategories,
            'categoryID' => $category_id,
            'subcategory_id' => $id,
            'wishes' => $wishes,
            'cartItems' => $cartItems ?? [],
            'cart' => $cart ?? null,
            'notifications' => $notifications,
        ]);
    }

    public function show2(Request $request)
    {
        $categoryId = $request->input('category_id');
        $subcategoryId = $request->input('subcategory_id');
        $childCategoryId = $request->input('child_category_id');

        $wishes = "";
        $cart = [];
        $cartItems = collect();
        $notifications = [];

        if (Auth::guard('web')->user()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');

            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id', $userId)->first();
            if ($cart) {
                $cartItems = CartItem::with(['product'])->where('cart_id', $cart->id)->get();
            }
            $notifications = $this->notification();
        } else {
            if (Session::get('user_number_id')) {
                $cart = CartQust::where('user_number_id', '=', Session::get('user_number_id'))->get();
            }
        }

        $productsQuery = Product::query();

        if ($childCategoryId) {
            $productsQuery->where('childcategory_id', $childCategoryId);
        } elseif ($subcategoryId) {
            $productsQuery->where('subcategory_id', $subcategoryId);
        } elseif ($categoryId) {
            $productsQuery->where('category_id', $categoryId);
        }

        $products = $productsQuery->where('status', 1)->get();

        return view('front.categoryShow', [
            'products' => $products,
            'wishes' => $wishes,
            'cartItems' => $cartItems ?? [],
            'cart' => $cart ?? null,
            'notifications' => $notifications,
        ]);
    }

    public function show($id)
    {
        $wishes = "";
        $cart = [];
        $cartItems = collect();
        $notifications = [];

        if (Auth::guard('web')->user()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');

            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id', '=', $userId)->first();
            if ($cart) {
                $cartItems = CartItem::with(['product'])->where('cart_id', $cart->id)->get();
            }
            $notifications = $this->notification();
        } else {
            if (Session::get('user_number_id')) {
                $cart = CartQust::where('user_number_id', '=', Session::get('user_number_id'))->get();
            }
        }

        $category = Category::where('name', $id)->first();
        if ($category) {
            $products = Product::where('category_id', $category->id)->where('status', 1)->get();
        }
        if (!isset($category)) {
            $category = Subcategory::where('name', $id)->first();
            if ($category) {
                $products = Product::where('subcategory_id', $category->id)->where('status', 1)->get();
            }
            if (!isset($category)) {
                $category = Childcategory::where('name', $id)->first();
                if ($category) {
                    $products = Product::where('childcategory_id', $category->id)->where('status', 1)->get();
                }
            }
        }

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
}
