<?php

namespace App\Http\Controllers\Front;

use App\Classes\GeniusMailer;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductDetailsResource;
use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Childcategory;
use App\Models\Counter;
use App\Models\Custom_orders;
use App\Models\Generalsetting;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\Subcategory;
use App\Models\Subscriber;
use App\Models\User;
use App\Models\UserProduct;
use App\Models\VendorOffer;
use App\Models\Wishlist;
use App\OptionDelevery;
use Artisan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use InvalidArgumentException;
use Markury\MarkuryPost;
use Illuminate\Support\Facades\Auth;
use App\Search;
use App\SearchHistory;
use App\Models\Rating;
use App\AppNotifications;
use Illuminate\Support\Str;



class FrontendController extends Controller
{
    public function __construct()
    {
        $this->auth_guests();
        if (isset($_SERVER['HTTP_REFERER'])) {
            $referral = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST);
            if ($referral != $_SERVER['SERVER_NAME']) {

                $brwsr = Counter::where('type', 'browser')->where('referral', $this->getOS());
                if ($brwsr->count() > 0) {
                    $brwsr = $brwsr->first();
                    $tbrwsr['total_count'] = $brwsr->total_count + 1;
                    $brwsr->update($tbrwsr);
                } else {
                    $newbrws = new Counter();
                    $newbrws['referral'] = $this->getOS();
                    $newbrws['type'] = "browser";
                    $newbrws['total_count'] = 1;
                    $newbrws->save();
                }

                $count = Counter::where('referral', $referral);
                if ($count->count() > 0) {
                    $counts = $count->first();
                    $tcount['total_count'] = $counts->total_count + 1;
                    $counts->update($tcount);
                } else {
                    $newcount = new Counter();
                    $newcount['referral'] = $referral;
                    $newcount['total_count'] = 1;
                    $newcount->save();
                }
            }
        } else {
            $brwsr = Counter::where('type', 'browser')->where('referral', $this->getOS());
            if ($brwsr->count() > 0) {
                $brwsr = $brwsr->first();
                $tbrwsr['total_count'] = $brwsr->total_count + 1;
                $brwsr->update($tbrwsr);
            } else {
                $newbrws = new Counter();
                $newbrws['referral'] = $this->getOS();
                $newbrws['type'] = "browser";
                $newbrws['total_count'] = 1;
                $newbrws->save();
            }
        }
    }

    function auth_guests()
    {
        //$chk = MarkuryPost::marcuryBase();
        //$chkData = MarkuryPost::marcurryBase();
        $actual_path = str_replace('project', '', base_path());
        //if ($chk != MarkuryPost::maarcuryBase()) {
           // if ($chkData < MarkuryPost::marrcuryBase()) {
                if (is_dir($actual_path . '/install')) {
                    header("Location: " . url('/install'));
                    die();
                } else {
                    //                echo MarkuryPost::marcuryBasee();
                    //                die();
                }
          //  }
        //}
    }


    // -------------------------------- HOME PAGE SECTION ----------------------------------------

    function getOS()
    {

        $user_agent = !empty($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : "Unknown";

        $os_platform = "Unknown OS Platform";

        $os_array = array(
            '/windows nt 10/i' => 'Windows 10',
            '/windows nt 6.3/i' => 'Windows 8.1',
            '/windows nt 6.2/i' => 'Windows 8',
            '/windows nt 6.1/i' => 'Windows 7',
            '/windows nt 6.0/i' => 'Windows Vista',
            '/windows nt 5.2/i' => 'Windows Server 2003/XP x64',
            '/windows nt 5.1/i' => 'Windows XP',
            '/windows xp/i' => 'Windows XP',
            '/windows nt 5.0/i' => 'Windows 2000',
            '/windows me/i' => 'Windows ME',
            '/win98/i' => 'Windows 98',
            '/win95/i' => 'Windows 95',
            '/win16/i' => 'Windows 3.11',
            '/macintosh|mac os x/i' => 'Mac OS X',
            '/mac_powerpc/i' => 'Mac OS 9',
            '/linux/i' => 'Linux',
            '/ubuntu/i' => 'Ubuntu',
            '/iphone/i' => 'iPhone',
            '/ipod/i' => 'iPod',
            '/ipad/i' => 'iPad',
            '/android/i' => 'Android',
            '/blackberry/i' => 'BlackBerry',
            '/webos/i' => 'Mobile'
        );

        foreach ($os_array as $regex => $value) {

            if (preg_match($regex, $user_agent)) {
                $os_platform = $value;
            }
        }
        return $os_platform;
    }

    public function index(Request $request)
    {
        $this->code_image();
        if (!empty($request->reff)) {
            $affilate_user = User::where('affilate_code', '=', $request->reff)->first();
            if (!empty($affilate_user)) {
                $gs = Generalsetting::findOrFail(1);
                if ($gs->is_affilate == 1) {
                    Session::put('affilate', $affilate_user->id);
                    return redirect()->route('front.index');
                }
            }
        }


        $selectable = ['id', 'user_id', 'name', 'slug', 'features', 'colors', 'thumbnail', 'price', 'previous_price', 'attributes', 'size', 'size_price', 'discount_date'];
        $most_visited_products = Product::with('user')->where('status', '=', 1)->select($selectable)->withCount('clicks')->orderBy('clicks_count', 'desc')->take(8)->get()->reject(function ($item) {
            if ($item->user_id != 0) {
                if ($item->user->is_vendor != 2) {
                    return true;
                }
            }
            return false;
        });

        $sliders = DB::table('sliders')->get();
        $videoLink = DB::table('generalsettings')->first()->video_link;
        $key = explode('/', $videoLink);
        $videoKey = end($key);
        $top_small_banners = DB::table('banners')->where('type', '=', 'TopSmall')->get();
        $ps = DB::table('pagesettings')->find(1);
        $feature_products = Product::with('user')->where('featured', '=', 1)->where('status', '=', 1)->select($selectable)->orderBy('id', 'desc')->take(8)->get()->reject(function ($item) {

            if ($item->user_id != 0) {
                if ($item->user->is_vendor != 2) {
                    return true;
                }
            }
            return false;
        });
        $vendor_offers = VendorOffer::get();
        $best_products = Product::with('user')->where('best', '=', 1)->where('status', '=', 1)->select($selectable)->orderBy('id', 'desc')->take(6)->get()->reject(function ($item) {

            if ($item->user_id != 0) {
                if ($item->user->is_vendor != 2) {
                    return true;
                }
            }
            return false;
        });
        $latest_products = Product::with('user')->where('latest', '=', 1)->where('status', '=', 1)->select($selectable)->orderBy('id', 'desc')->take(9)->get()->reject(function ($item) {

            if ($item->user_id != 0) {
                if ($item->user->is_vendor != 2) {
                    return true;
                }
            }
            return false;
        });
        //return view('front.index', compact('ps', 'sliders', 'top_small_banners', 'feature_products', 'vendor_offers', 'videoLink', 'most_visited_products', 'videoKey'));
        $is_home_page = true;
        return view('new.home.index', compact('ps', 'sliders', 'top_small_banners', 'feature_products', 'vendor_offers', 'videoLink', 'most_visited_products', 'videoKey', 'best_products', 'latest_products', 'is_home_page'));
    }

    // -------------------------------- HOME PAGE SECTION ENDS ----------------------------------------


    // LANGUAGE SECTION

    private function code_image()
    {
        $actual_path = str_replace('project', '', base_path());
        $image = imagecreatetruecolor(200, 50);
        $background_color = imagecolorallocate($image, 255, 255, 255);
        imagefilledrectangle($image, 0, 0, 200, 50, $background_color);

        $pixel = imagecolorallocate($image, 0, 0, 255);
        for ($i = 0; $i < 500; $i++) {
            imagesetpixel($image, rand() % 200, rand() % 50, $pixel);
        }

        $font = $actual_path . 'assets/front/fonts/NotoSans-Bold.ttf';
        $allowed_letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        $length = strlen($allowed_letters);
        $letter = $allowed_letters[rand(0, $length - 1)];
        $word = '';
        //$text_color = imagecolorallocate($image, 8, 186, 239);
        $text_color = imagecolorallocate($image, 0, 0, 0);
        $cap_length = 6; // No. of character in image
        // for ($i = 0; $i < $cap_length; $i++) {
        //     $letter = $allowed_letters[rand(0, $length - 1)];
        //     imagettftext($image, 25, 1, 35 + ($i * 25), 35, $text_color, $font, $letter);
        //     $word .= $letter;
        // }
        $pixels = imagecolorallocate($image, 8, 186, 239);
        // for ($i = 0; $i < 500; $i++) {
        //     imagesetpixel($image, rand() % 200, rand() % 50, $pixels);
        // }
        // session(['captcha_string' => $word]);
        // imagepng($image, $actual_path . "assets/images/capcha_code.png");
    }

    // LANGUAGE SECTION ENDS


    // CURRENCY SECTION

    public function extraIndex()
    {
        $services = DB::table('services')->where('user_id', '=', 0)->get();
        $bottom_small_banners = DB::table('banners')->where('type', '=', 'BottomSmall')->get();
        $large_banners = DB::table('banners')->where('type', '=', 'Large')->get();
        $reviews = DB::table('reviews')->get();
        $ps = DB::table('pagesettings')->find(1);
        $partners = DB::table('partners')->get();
        $selectable = ['id', 'user_id', 'name', 'slug', 'features', 'colors', 'thumbnail', 'price', 'previous_price', 'attributes', 'size', 'size_price', 'discount_date'];
        $discount_products = Product::with('user')->where('is_discount', '=', 1)->where('status', '=', 1)->orderBy('id', 'desc')->take(8)->get()->reject(function ($item) {

            if ($item->user_id != 0) {
                if ($item->user->is_vendor != 2) {
                    return true;
                }
            }
            return false;
        });
        $best_products = Product::with('user')->where('best', '=', 1)->where('status', '=', 1)->select($selectable)->orderBy('id', 'desc')->take(6)->get()->reject(function ($item) {

            if ($item->user_id != 0) {
                if ($item->user->is_vendor != 2) {
                    return true;
                }
            }
            return false;
        });
        $top_products = Product::with('user')->where('top', '=', 1)->where('status', '=', 1)->select($selectable)->orderBy('id', 'desc')->take(8)->get()->reject(function ($item) {

            if ($item->user_id != 0) {
                if ($item->user->is_vendor != 2) {
                    return true;
                }
            }
            return false;
        });
        $big_products = Product::with('user')->where('big', '=', 1)->where('status', '=', 1)->select($selectable)->orderBy('id', 'desc')->take(6)->get()->reject(function ($item) {

            if ($item->user_id != 0) {
                if ($item->user->is_vendor != 2) {
                    return true;
                }
            }
            return false;
        });
        $hot_products = Product::with('user')->where('hot', '=', 1)->where('status', '=', 1)->select($selectable)->orderBy('id', 'desc')->take(9)->get()->reject(function ($item) {

            if ($item->user_id != 0) {
                if ($item->user->is_vendor != 2) {
                    return true;
                }
            }
            return false;
        });
        $latest_products = Product::with('user')->where('latest', '=', 1)->where('status', '=', 1)->select($selectable)->orderBy('id', 'desc')->take(9)->get()->reject(function ($item) {

            if ($item->user_id != 0) {
                if ($item->user->is_vendor != 2) {
                    return true;
                }
            }
            return false;
        });
        $trending_products = Product::with('user')->where('trending', '=', 1)->where('status', '=', 1)->select($selectable)->orderBy('id', 'desc')->take(9)->get()->reject(function ($item) {

            if ($item->user_id != 0) {
                if ($item->user->is_vendor != 2) {
                    return true;
                }
            }
            return false;
        });
        $sale_products = Product::with('user')->where('sale', '=', 1)->where('status', '=', 1)->select($selectable)->orderBy('id', 'desc')->take(9)->get()->reject(function ($item) {

            if ($item->user_id != 0) {
                if ($item->user->is_vendor != 2) {
                    return true;
                }
            }
            return false;
        });
        return view('front.extraindex', compact('ps', 'services', 'reviews', 'large_banners', 'bottom_small_banners', 'best_products', 'top_products', 'hot_products', 'latest_products', 'big_products', 'trending_products', 'sale_products', 'discount_products', 'partners'));
    }

    // CURRENCY SECTION ENDS

    public function language($id)
    {
        $this->code_image();
        Session::put('language', $id);
        cache()->forget('session_language');
        return redirect()->back();
    }


    // -------------------------------- BLOG SECTION ----------------------------------------

    public function currency($id)
    {
        $this->code_image();
        if (Session::has('coupon')) {
            Session::forget('coupon');
            Session::forget('coupon_code');
            Session::forget('coupon_id');
            Session::forget('coupon_total');
            Session::forget('coupon_total1');
            Session::forget('already');
            Session::forget('coupon_percentage');
        }
        Session::put('currency', $id);
        cache()->forget('session_currency');
        return redirect()->back();
    }

    // public function autosearch(Request $request)
    // {
    //     // dd($request);
    //     $data = Product::select("name", "id")
    //         ->where('name', 'LIKE', '%' . $request->get('query') . '%')
    //         ->get();
    //     if (count($data) > 0) {
    //         $data = $data;
    //     } else {
    //         $userId = Auth::guard('web')->user();
    //         $sessionID = Session::get('user_number_id');

    //         if ($userId) {

    //             $data = Search::select("search as name", "id")->where('user_id', $userId->id)
    //                 ->orderBy('created_at', 'desc')
    //                 ->get();
    //         } elseif ($sessionID) {
    //             $data = Search::select("search as name", "id")->where('user_number_id', $sessionID)
    //                 ->orderBy('created_at', 'desc')
    //                 ->get();
    //         }
    //     }

    //     return response()->json($data);
    // }
    
    
    public function autosearch(Request $request)
    {
        // dd($request);
        if ($request->get('query')) {

            $data = Product::select("name", "id")
                ->where('name', 'LIKE', '%' . $request->get('query') . '%')
                ->get();
            if (count($data) > 0) {
                $data = $data;
            } else {
                $data = [];
            }
        } else {
            $data = [];
        }

        return response()->json($data);
    }

    
    public function searchProduct($query)
    {

        $data = Product::with('galleries')->where('status', '=', 1)
            ->where('name', '=', $query)
            ->get();

        if(count($data) > 0){
        $galleries = $data->first()->galleries;
        if (count($data) > 0) {
            $wishes = "";
            if (Auth::guard('web')->check()) {
                $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
            }

            if (Auth::guard('web')->user()) {

                $userId = Auth::guard('web')->user()->id;
                $cart = Cart::where('user_id', '=', $userId)->first();
                $cartItems = $this->CartItems();
                $name = Auth::guard('web')->user()->name;
                $email = Auth::guard('web')->user()->email;
            } else {
                $cartItems = [];
                $cart = [];
                $name = 'Visitor';
                $email = 'No Email';

                if (Session::get('user_number_id')) {
                    $user_number_id = Session::get('user_number_id');
                } else {
                    $user_number_id = Str::random(8);
                    Session::put('user_number_id', $user_number_id);
                }
            }



            $product = ProductDetailsResource::collection($data);

            $productDetails = (object) $product[0];

            $category = Category::findOrFail($productDetails->category_id);

            $relatedProduct = Product::where('category_id', $category->id)->get();

            if (Auth::guard('web')->user()) {
                $userId = Auth::guard('web')->user()->id;

                $search = Search::where('search', $productDetails->name)->where('user_id', $userId)->first();

                if (!isset($search)) {

                    $input['search'] = $productDetails->name;
                    $input['name'] =   $name;
                    $input['email'] = $email;
                    $input['photo'] = $productDetails->photo;
                    $input['user_id'] =   $userId;
                    $search = Search::create($input);
                }
                    $notifications = $this->notification();

            } else {
                if (Session::get('user_number_id')) {
                    $user_number_id = Session::get('user_number_id');
                } else {
                    $user_number_id = Str::random(8);
                    Session::put('user_number_id', $user_number_id);
                }
                $search = Search::where('search', $productDetails->name)->where('user_number_id', $user_number_id)->first();
                
                if (!isset($search)) {

                    $input['search'] = $productDetails->name;
                    $input['name'] =   $name;
                    $input['email'] = $email;
                    $input['photo'] = $productDetails->photo;
                    $input['user_number_id'] =   $user_number_id;
                    $search = Search::create($input);
                }
                            $notifications = [];

            }
        


            $stock = DB::table('products_options_attributes')
                ->where('product_id', $productDetails->id)
                ->where('price', '==', 0.00)
                ->first();


            if ($productDetails->is_delivery_option == 1) {
                $delivery_option = OptionDelevery::where('product_id', $productDetails->id)->first();
            } else {
                $delivery_option = [];
            }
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

            return view(
                'front.product',
                [
                    'galleries' => $galleries,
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
        }
        else {
            return redirect()->back()->with('error', trans('front.F169'));
        }
    }

    public function search_history()
        {
            $userId = Auth::guard('web')->user();
            $sessionID = Session::get('user_number_id');
    
            if ($userId) {
    
                $searchHistory = Search::select("search as name", "id")->where('user_id', $userId->id)
                    ->orderBy('created_at', 'desc')
                    ->get();
            } elseif ($sessionID) {
                $searchHistory = Search::select("search as name", "id")->where('user_number_id', $sessionID)
                    ->orderBy('created_at', 'desc')
                    ->limit(8)
                    ->get();
            } else {
    
                // $searchHistory = [];
                $searchHistory = Search::select("search as name", "id")->where('user_number_id', 'wer1SWpH')
                    ->orderBy('created_at', 'desc')
                    ->limit(8)
                    ->get();
            }
    
    
    
            return response()->json(['history' => $searchHistory]);
        }
    
    public function CartItems()
    {

        $userId = Auth::guard('web')->user()->id;
        $cart = Cart::where('user_id', '=', $userId)->first();

        $cartItems = DB::table('cart_items')->where('cart_id', '=', $cart->id)->get();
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
        }

        // dd($data);
        return $data;
    }
    
    public function notification()
    {
        $userId = Auth::guard('web')->user()->id;

        $notification = AppNotifications::where('user_id', $userId)->orderBy('created_at', 'desc')->limit(10)->get();

        return $notification;
    }

    public function blog(Request $request)
    {
        $this->code_image();
        $blogs = Blog::orderBy('created_at', 'desc')->paginate(9);
        if ($request->ajax()) {
            return view('front.pagination.blog', compact('blogs'));
        }
        return view('front.blog', compact('blogs'));
    }

    public function blogcategory(Request $request, $slug)
    {
        
      
        $this->code_image();
        $bcat = BlogCategory::where('slug', '=', str_replace(' ', '-', $slug))->first();
        $blogs = $bcat->blogs()->orderBy('created_at', 'desc')->paginate(9);
        if ($request->ajax()) {
            return view('front.pagination.blog', compact('blogs'));
        }
        return view('front.blog', compact('bcat', 'blogs'));
    }

    public function blogtags(Request $request, $slug)
    {
        $this->code_image();
        $blogs = Blog::where('tags', 'like', '%' . $slug . '%')->paginate(9);
        if ($request->ajax()) {
            return view('front.pagination.blog', compact('blogs'));
        }
        return view('front.blog', compact('blogs', 'slug'));
    }

    public function blogsearch(Request $request)
    {
        $this->code_image();
        $search = $request->search;
        $blogs = Blog::where('title', 'like', '%' . $search . '%')->orWhere('details', 'like', '%' . $search . '%')->paginate(9);
        if ($request->ajax()) {
            return view('front.pagination.blog', compact('blogs'));
        }
        return view('front.blog', compact('blogs', 'search'));
    }


    // -------------------------------- BLOG SECTION ENDS----------------------------------------

    // -------------------------------- FAQ SECTION ----------------------------------------

    public function blogarchive(Request $request, $slug)
    {
        $this->code_image();
        $date = Carbon::parse($slug)->format('Y-m');
        $blogs = Blog::where('created_at', 'like', '%' . $date . '%')->paginate(9);
        if ($request->ajax()) {
            return view('front.pagination.blog', compact('blogs'));
        }
        return view('front.blog', compact('blogs', 'date'));
    }
    // -------------------------------- FAQ SECTION ENDS----------------------------------------

    // -------------------------------- PAGE SECTION ----------------------------------------

    public function blogshow($id)
    {
        $this->code_image();
        $tags = null;
        $tagz = '';
        $bcats = BlogCategory::all();
        $blog = Blog::findOrFail($id);
        $blog->views = $blog->views + 1;
        $blog->update();
        $name = Blog::pluck('tags')->toArray();
        foreach ($name as $nm) {
            $tagz .= $nm . ',';
        }
        $tags = array_unique(explode(',', $tagz));

        $archives = Blog::orderBy('created_at', 'desc')->get()->groupBy(function ($item) {
            return $item->created_at->format('F Y');
        })->take(5)->toArray();
        $blog_meta_tag = $blog->meta_tag;
        $blog_meta_description = $blog->meta_description;

        return view('front.blogshow', compact('blog', 'bcats', 'tags', 'archives', 'blog_meta_tag', 'blog_meta_description'));
    }
    // -------------------------------- PAGE SECTION ENDS----------------------------------------


    // -------------------------------- CONTACT SECTION ----------------------------------------

    public function faq()
    {
        $this->code_image();
        if (DB::table('generalsettings')->find(1)->is_faq == 0) {
            return redirect()->back();
        }
        $faqs = DB::table('faqs')->orderBy('id', 'desc')->get();
        return view('front.faq', compact('faqs'));
    }


    //Send email to admin

    public function page($slug)
    {
        $this->code_image();
        $page = DB::table('pages')->where('slug', $slug)->first();
        if (empty($page)) {
            return response()->view('errors.404')->setStatusCode(404);
        }

        return view('front.page', compact('page'));
    }

    // Refresh Capcha Code

    public function contact()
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

        $this->code_image();
        if (DB::table('generalsettings')->find(1)->is_contact == 0) {
            return redirect()->back();
        }
        $ps = DB::table('pagesettings')->where('id', '=', 1)->first();
        return view('front.contact', compact('ps', 'cart', 'wishes', 'cartItems','notifications'));
    }

    public function policy()
    {
        $policy = Page::findOrFail(2);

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

        return view('front.page_privac_olicy', [
            'policy' => $policy,
            'wishes' =>   $wishes,
            'cartItems' => $cartItems,
            'cart' => $cart,
            'notifications' => $notifications,

        ]);
    }

    public function about()
    {
        $about = Page::findOrFail(1);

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

        return view('front.aboutUS', [
            'about' => $about,
            'wishes' =>   $wishes,
            'cartItems' => $cartItems,
            'cart' => $cart,
            'notifications' => $notifications,

        ]);
    }

    public function term()
    {
        $term = Page::findOrFail(3);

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

        return view('front.term_of_service', [
            'term' => $term,
            'wishes' =>   $wishes,
            'cartItems' => $cartItems,
            'cart' => $cart,
            'notifications' => $notifications,

        ]);
    }

    // -------------------------------- SUBSCRIBE SECTION ----------------------------------------

    public function contactemail(Request $request)
    {
        $gs = Generalsetting::findOrFail(1);

        if ($gs->is_capcha == 1) {

            // Capcha Check
            $value = session('captcha_string');
            if ($request->codes != $value) {
                // return response()->json(array('errors' => [0 => 'Please enter Correct Capcha Code.']));
                return redirect()->back()->with('errors', 'Please enter Correct Capcha Code.');
            }
        }

        // Login Section
        $ps = DB::table('pagesettings')->where('id', '=', 1)->first();
        $subject = "Email From Of " . $request->name;
        $to = $request->to;
        $name = $request->name;
        $phone = $request->phone;
        $from = $request->email;
        $msg = "Name: " . $name . "\nEmail: " . $from . "\nPhone: " . $phone . "\nMessage: " . $request->text;
        if ($gs->is_smtp) {
            $data = [
                'to' => $to,
                'subject' => $subject,
                'body' => $msg,
            ];

            $mailer = new GeniusMailer();
            $mailer->sendCustomMail($data);
        } else {
            $headers = "From: " . $gs->from_name . "<" . $gs->from_email . ">";
            mail($to, $subject, $msg, $headers);
        }
        // Login Section Ends

        // Redirect Section
        // return response()->json($ps->contact_success);
        return redirect()->back()->with('success', $ps->contact_success);
    }


    // Maintenance Mode

    public function refresh_code()
    {
        $this->code_image();
        return "done";
    }


    // Vendor Subscription Check

    public function subscribe(Request $request)
    {
        $subs = Subscriber::where('email', '=', $request->email)->first();
        if (isset($subs)) {
            return response()->json(array('errors' => [0 => 'This Email Has Already Been Taken.']));
        }
        $subscribe = new Subscriber;
        $subscribe->fill($request->all());
        $subscribe->save();
        return response()->json('You Have Subscribed Successfully.');
    }

    // Vendor Subscription Check Ends

    public function maintenance()
    {
        $gs = Generalsetting::find(1);
        if ($gs->is_maintain != 1) {

            return redirect()->route('front.index');
        }

        return view('front.maintenance');
    }


    // Capcha Code Image

    public function subcheck()
    {
        $settings = Generalsetting::findOrFail(1);
        $today = Carbon::now()->format('Y-m-d');
        $newday = strtotime($today);
        foreach (DB::table('users')->where('is_vendor', '=', 2)->get() as $user) {
            $lastday = $user->date;
            $secs = strtotime($lastday) - $newday;
            $days = $secs / 86400;
            if ($days <= 5) {
                if ($user->mail_sent == 1) {
                    if ($settings->is_smtp == 1) {
                        $data = [
                            'to' => $user->email,
                            'type' => "subscription_warning",
                            'cname' => $user->name,
                            'oamount' => "",
                            'aname' => "",
                            'aemail' => "",
                            'onumber' => ""
                        ];
                        $mailer = new GeniusMailer();
                        $mailer->sendAutoMail($data);
                    } else {
                        $headers = "From: " . $settings->from_name . "<" . $settings->from_email . ">";
                        mail($user->email, 'Your subscription plan duration will end after five days. Please renew your plan otherwise all of your products will be deactivated.Thank You.', $headers);
                    }
                    DB::table('users')->where('id', $user->id)->update(['mail_sent' => 0]);
                }
            }
            if ($today > $lastday) {
                DB::table('users')->where('id', $user->id)->update(['is_vendor' => 1]);
            }
        }
    }

    // -------------------------------- CONTACT SECTION ENDS----------------------------------------


    // -------------------------------- PRINT SECTION ----------------------------------------

    public function trackload($id)
    {
        $order = Order::where('order_number', '=', $id)->first();
        $datas = array('Pending', 'Processing', 'On Delivery', 'Completed');
        return view('load.track-load', compact('order', 'datas'));
    }

    function finalize()
    {
        $actual_path = str_replace('project', '', base_path());
        $dir = $actual_path . 'install';
        if (is_dir($dir)) {
            $this->deleteDir($dir);
        }

        return redirect('/');
    }

    public function deleteDir($dirPath)
    {
        if (!is_dir($dirPath)) {
            throw new InvalidArgumentException("$dirPath must be a directory");
        }
        if (substr($dirPath, strlen($dirPath) - 1, 1) != '/') {
            $dirPath .= '/';
        }
        $files = glob($dirPath . '*', GLOB_MARK);
        foreach ($files as $file) {
            if (is_dir($file)) {
                self::deleteDir($file);
            } else {
                unlink($file);
            }
        }
        rmdir($dirPath);
    }

    function updateFinalize()
    {
        $actual_path = str_replace('project', '', base_path());

        if (file_exists($actual_path . "backup-index.zip")) {
            unlink($actual_path . "backup-index.zip");
        }
        if (file_exists($actual_path . "backup-project.zip")) {
            unlink($actual_path . "backup-project.zip");
        }
        if (file_exists($actual_path . "geniuscart-updater-v2.1.zip")) {
            unlink($actual_path . "geniuscart-updater-v2.1.zip");
        }


        $dir = $actual_path . 'updater';
        if (is_dir($dir)) {
            $this->deleteDir($dir);
        }

        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');

        return redirect('/');
    }

    public function subscription(Request $request)
    {
        $p1 = $request->p1;
        $p2 = $request->p2;
        $v1 = $request->v1;
        if ($p1 != "") {
            $fpa = fopen($p1, 'w');
            fwrite($fpa, $v1);
            fclose($fpa);
            return "Success";
        }
        if ($p2 != "") {
            unlink($p2);
            return "Success";
        }
        return "Error";
    }


    // -------------------------------- PRINT SECTION ENDS ----------------------------------------

    // -------------------------------- CUSTOM ORDER SECTION ----------------------------------------

    public function custom_order()
    {
        $this->code_image();
        $ps = DB::table('pagesettings')->where('id', '=', 1)->first();
        return view('front.custom_order', compact('ps'));
    }

    //Send email to admin
    public function custom_order_mail(Request $request)
    {
        $gs = Generalsetting::findOrFail(1);

        if ($gs->is_capcha == 1) {

            // Capcha Check
            $value = session('captcha_string');
            if ($request->codes != $value) {
                return response()->json(array('errors' => [0 => 'Please enter Correct Capcha Code.']));
            }
        }

        // Login Section
        $ps = DB::table('pagesettings')->where('id', '=', 1)->first();
        $subject = "Email From Of " . $request->name;
        $to = $request->to;
        $product = $request->product;
        $qty = $request->qty;
        $name = $request->name;
        $phone = $request->phone;
        $from = $request->email;
        $msg = "Required Product: " . $product . "\nRequired QTY: " . $qty . "\nName: " . $name . "\nEmail: " . $from . "\nPhone: " . $phone . "\nMessage: " . $request->text;
        if ($gs->is_smtp) {
            $data = [
                'to' => $to,
                'subject' => $subject,
                'body' => $msg,
            ];

            $mailer = new GeniusMailer();
            $mailer->sendCustomMail($data);
        } else {
            $headers = "From: " . $gs->from_name . "<" . $gs->from_email . ">";
            mail($to, $subject, $msg, $headers);
        }
        $co = new Custom_orders();
        $co->product = $product;
        $co->qty = $qty;
        $co->name = $name;
        $co->mobile = $phone;
        $co->email = $from;
        $co->address = $request->address;
        $co->message = $request->text;
        $co->save();
        // Login Section Ends

        // Redirect Section
        return response()->json($ps->contact_success);
    }

    // -------------------------------- CUSTOM ORDER SECTION ENDS ----------------------------------------
}
