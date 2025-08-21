<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Childcategory;
use App\Models\Comment;
use App\Models\Currency;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductClick;
use App\Models\Rating;
use App\Models\Reply;
use App\Models\Report;
use App\Models\Subcategory;
use App\Models\UserProduct;
use App\Models\VendorOffer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class CatalogController extends Controller
{

    // CATEGORIES SECTOPN

    public function categories()
    {
        return view('front.categories');
    }

    // -------------------------------- CATEGORY SECTION ----------------------------------------

    public function category(Request $request, $slug = null, $slug1 = null, $slug2 = null)
    {
        if (Session::has('currency')) {
            $curr = Currency::find(Session::get('currency'));
        } else {
            $curr = Currency::where('is_default', '=', 1)->first();
        }
        $cat = null;
        $subcat = null;
        $childcat = null;
        $minprice = $request->min;
        $maxprice = $request->max;
        $sort = $request->sort;
        $search = $request->search;
        $minprice = round(($minprice / $curr->value), 2);
        $maxprice = round(($maxprice / $curr->value), 2);

        if (!empty($slug)) {
            $cat = Category::where('slug', $slug)->firstOrFail();
            $data['cat'] = $cat;
        }
        if (!empty($slug1)) {
            $subcat = Subcategory::where('slug', $slug1)->firstOrFail();
            $data['subcat'] = $subcat;
        }
        if (!empty($slug2)) {
            $childcat = Childcategory::where('slug', $slug2)->firstOrFail();
            $data['childcat'] = $childcat;
        }

        $prods = Product::when($cat, function ($query, $cat) {
            return $query->where('category_id', $cat->id);
        })
            ->when($subcat, function ($query, $subcat) {
                return $query->where('subcategory_id', $subcat->id);
            })
            ->when($childcat, function ($query, $childcat) {
                return $query->where('childcategory_id', $childcat->id);
            })
            ->when($search, function ($query, $search) {
                if (!empty($search)) {
                    return $query->whereRaw('MATCH (name) AGAINST (? IN BOOLEAN MODE)', array($search));
                }
            })
            ->when($minprice, function ($query, $minprice) {
                return $query->where('price', '>=', $minprice);
            })
            ->when($maxprice, function ($query, $maxprice) {
                return $query->where('price', '<=', $maxprice);
            })
            ->when($sort, function ($query, $sort) {
                if ($sort == 'date_desc') {
                    return $query->orderBy('id', 'DESC');
                } elseif ($sort == 'date_asc') {
                    return $query->orderBy('id', 'ASC');
                } elseif ($sort == 'price_desc') {
                    return $query->orderBy('price', 'DESC');
                } elseif ($sort == 'price_asc') {
                    return $query->orderBy('price', 'ASC');
                }
            })
            ->when(empty($sort), function ($query, $sort) {
                return $query->orderBy('id', 'DESC');
            });

        $prods = $prods->where(function ($query) use ($cat, $subcat, $childcat, $request) {
            $flag = 0;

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
        });


        $prods = $prods->where('status', 1)->get();
        $prods = (new Collection(Product::filterProducts($prods)))->paginate(12);

        $data['prods'] = $prods;
        if ($request->ajax()) {

            $data['ajax_check'] = 1;
            return view('includes.product.filtered-products', $data);
        }
        return view('front.category', $data);
    }


    public function getsubs(Request $request)
    {
        $category = Category::where('slug', $request->category)->firstOrFail();
        $subcategories = Subcategory::where('category_id', $category->id)->get();
        return $subcategories;
    }


    // -------------------------------- PRODUCT DETAILS SECTION ----------------------------------------

    public function report(Request $request)
    {

        //--- Validation Section
        $rules = [
            'note' => 'max:400',
        ];
        $customs = [
            'note.max' => 'Note Must Be Less Than 400 Characters.',
        ];
        $validator = Validator::make($request->all(), $rules, $customs);
        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        //--- Logic Section
        $data = new Report;
        $input = $request->all();
        $data->fill($input)->save();
        //--- Logic Section Ends

        //--- Redirect Section
        $msg = 'New Data Added Successfully.';
        return response()->json($msg);
        //--- Redirect Section Ends

    }

    public function product($slug)
    {
        $this->code_image();
        $productt = Product::where('slug', '=', $slug)->firstOrFail();
        if ($productt->status == 0) {
            return response()->view('errors.404')->setStatusCode(404);
        }
        //---- User Products
        $user_products = [];
        if (auth()->user()) {
            if ($productt->subcategory_id) {
                $userProduct = UserProduct::firstOrNew([
                    "user_id" => auth()->user()->id,
                    "product_id" => $productt->id,
                    "category_id" => $productt->category_id,
                    "subcategory_id" => $productt->subcategory_id,
                ]);
            } else {
                $userProduct = UserProduct::firstOrNew([
                    "user_id" => auth()->user()->id,
                    "product_id" => $productt->id,
                    "category_id" => $productt->category_id,
                ]);
            }
            $count = $userProduct->count ?: 0;
            $userProduct->count = $count + 1;
            $userProduct->save();

            $user_categoryIds = UserProduct::where("user_id", auth()->user()->id)->get()->pluck("category_id")->toArray();
            $subcategoryIds = UserProduct::where("user_id", auth()->user()->id)->get()->pluck("subcategoryIds")->toArray();
            $data = Product::whereIn('category_id', $user_categoryIds);
            if (count($subcategoryIds)) {
                $data = Product::where(function ($query) use ($user_categoryIds, $subcategoryIds) {
                    return $query->whereIn('category_id', $user_categoryIds)
                        ->orWhereIn('subcategory_id', $subcategoryIds);
                });
            } else {
                $data = Product::whereIn("category_id", $user_categoryIds);
            }
            $data->orWhere("subcategory_id", $subcategoryIds);
            $user_products = $data->inRandomOrder()->limit(5)->get();
        }
        //--------------------------------------//
        $main_attributes  = $this->getMainAttributes($productt->id);
        //solve main attribute
        if (!empty($main_attributes)) {
            $mm = [];
            foreach ($main_attributes as $attribute) {
                $max = 0;
                if (!empty($attribute['options'])) {
                    foreach ($attribute['options'] as $option) {
                        if ($option['id'] > $max) {
                            $max = $option['id'];
                        }
                    }
                    $mm[$attribute['id']] = $max;
                }
            }
            if (!empty($mm)) {
                asort($mm);
                $last = [];
                foreach ($mm as $index => $item) {
                    foreach ($main_attributes as $attribute) {
                        if ($index == $attribute['id']) {
                            $last[] = $attribute;
                        }
                    }
                }
                $main_attributes = $last;
            }
        }
        $options_ids  = $this->get_main_ids($productt->id);
        $attributes  = $this->fetchAttr($productt->id);

        $productt->views += 1;
        $productt->update();
        if (Session::has('currency')) {
            $curr = Currency::find(Session::get('currency'));
        } else {
            $curr = Currency::where('is_default', '=', 1)->first();
        }
        $product_click = new ProductClick;
        $product_click->product_id = $productt->id;
        $product_click->date = Carbon::now()->format('Y-m-d');
        $product_click->save();

        if ($productt->user_id != 0) {
            $vendors = Product::where('status', '=', 1)->where('user_id', '=', $productt->user_id)->take(8)->get();
        } else {
            $vendors = Product::where('status', '=', 1)->where('user_id', '=', 0)->take(8)->get();
        }
        $vendor_offers = VendorOffer::where('product_id', $productt->id)->first();
        //return view('front.product', compact('productt', 'curr', 'vendors', 'vendor_offers','main_attributes','options_ids','attributes'));
        $feature_products = [];
        return view('new.product.index', compact('productt', 'curr', 'vendors', 'vendor_offers', 'main_attributes', 'options_ids', 'attributes', 'user_products', 'feature_products'));
    }


    // Capcha Code Image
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
        for ($i = 0; $i < $cap_length; $i++) {
            $letter = $allowed_letters[rand(0, $length - 1)];
            imagettftext($image, 25, 1, 35 + ($i * 25), 35, $text_color, $font, $letter);
            $word .= $letter;
        }
        $pixels = imagecolorallocate($image, 8, 186, 239);
        for ($i = 0; $i < 500; $i++) {
            imagesetpixel($image, rand() % 200, rand() % 50, $pixels);
        }
        session(['captcha_string' => $word]);
        imagepng($image, $actual_path . "assets/images/capcha_code.png");
    }

    public function quick($id)
    {
        $product = Product::findOrFail($id);
        if (Session::has('currency')) {
            $curr = Currency::find(Session::get('currency'));
        } else {
            $curr = Currency::where('is_default', '=', 1)->first();
        }
        return view('load.quick', compact('product', 'curr'));
    }

    public function affProductRedirect($slug)
    {
        $product = Product::where('slug', '=', $slug)->first();
        //        $product->views+=1;
        //        $product->update();


        return redirect($product->affiliate_link);
    }
    // -------------------------------- PRODUCT DETAILS SECTION ENDS----------------------------------------


    // -------------------------------- PRODUCT COMMENT SECTION ----------------------------------------

    public function comment(Request $request)
    {
        $comment = new Comment;
        $input = $request->all();
        $comment->fill($input)->save();
        $comments = Comment::where('product_id', '=', $request->product_id)->get()->count();
        $data[0] = $comment->user->photo ? url('assets/images/users/' . $comment->user->photo) : url('assets/images/noimage.png');
        $data[1] = $comment->user->name;
        $data[2] = $comment->created_at->diffForHumans();
        $data[3] = $comment->text;
        $data[4] = $comments;
        $data[5] = route('product.comment.delete', $comment->id);
        $data[6] = route('product.comment.edit', $comment->id);
        $data[7] = route('product.reply', $comment->id);
        $data[8] = $comment->user->id;
        return response()->json($data);
    }

    public function commentedit(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);
        $comment->text = $request->text;
        $comment->update();
        return response()->json($comment->text);
    }

    public function commentdelete($id)
    {
        $comment = Comment::findOrFail($id);
        if ($comment->replies->count() > 0) {
            foreach ($comment->replies as $reply) {
                $reply->delete();
            }
        }
        $comment->delete();
    }

    // -------------------------------- PRODUCT COMMENT SECTION ENDS ----------------------------------------

    // -------------------------------- PRODUCT REPLY SECTION ----------------------------------------

    public function reply(Request $request, $id)
    {
        $reply = new Reply;
        $input = $request->all();
        $input['comment_id'] = $id;
        $reply->fill($input)->save();
        $data[0] = $reply->user->photo ? url('assets/images/users/' . $reply->user->photo) : url('assets/images/noimage.png');
        $data[1] = $reply->user->name;
        $data[2] = $reply->created_at->diffForHumans();
        $data[3] = $reply->text;
        $data[4] = route('product.reply.delete', $reply->id);
        $data[5] = route('product.reply.edit', $reply->id);
        return response()->json($data);
    }

    public function replyedit(Request $request, $id)
    {
        $reply = Reply::findOrFail($id);
        $reply->text = $request->text;
        $reply->update();
        return response()->json($reply->text);
    }

    public function replydelete($id)
    {
        $reply = Reply::findOrFail($id);
        $reply->delete();
    }

    // -------------------------------- PRODUCT REPLY SECTION ENDS----------------------------------------


    // ------------------ Rating SECTION --------------------

    public function reviewsubmit(Request $request)
    {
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
            $user = Auth::guard('web')->user();
            $prev = Rating::where('product_id', '=', $request->product_id)->where('user_id', '=', $user->id)->get();
            if (count($prev) > 0) {
                return response()->json(array('errors' => [0 => 'You Have Reviewed Already.']));
            }
            $Rating = new Rating;
            $Rating->fill($request->all());
            $Rating['review_date'] = date('Y-m-d H:i:s');
            $Rating->save();
            $data[0] = 'Your Rating Submitted Successfully.';
            $data[1] = Rating::rating($request->product_id);
            return response()->json($data);
        } else {
            return response()->json(array('errors' => [0 => 'Buy This Product First']));
        }
    }


    public function reviews($id)
    {
        $productt = Product::find($id);
        return view('load.reviews', compact('productt', 'id'));
    }

    // ------------------ Rating SECTION ENDS --------------------

    public static function get_main_info($main_id, $attributes)
    {
        $price = 0;
        $qty = 0;
        if (!empty($attributes)) {
            foreach ($attributes as $attribute) {
                if ($main_id == $attribute['main_id']) {
                    $price = $attribute['price'];
                    $qty = $attribute['qty'];
                    break;
                }
            }
        }
        return [
            'price' => $price,
            'qty' => $qty
        ];
    }
    public static function get_is_default($option_id, $attributes)
    {
        $is_default = false;

        if (!empty($attributes)) {
            foreach ($attributes as $attribute) {
                if (!empty($attribute['options'])) {
                    foreach ($attribute['options'] as $option) {
                        if ($option->id == $option_id && $option->is_default == 1) {
                            $is_default = true;
                        }
                    }
                }
            }
        }

        return $is_default;
    }

    public function getMainAttributes($product_id)
    {
        $product = Product::findOrFail($product_id);
        $mainAttributes = $product->mainAttributes;
        $attributes_list = [];
        if (!empty($mainAttributes)) {
            foreach ($mainAttributes as $mainAttribute) {
                if (isset($mainAttribute->attribute) && !empty($mainAttribute->attribute)) {
                    $attributes_list[$mainAttribute->attribute_id] = [
                        'id' => $mainAttribute->attribute->id,
                        'name' => $mainAttribute->attribute->name,
                        'input_name' => $mainAttribute->attribute->input_name,
                        'options' => $mainAttribute->attribute->attribute_options
                    ];
                }
            }
        }
        return $attributes_list;
    }

    function get_main_ids($product_id)
    {
        $product = Product::findOrFail($product_id);
        $attributes = $product->productAttributes;
        $main_ids = [];
        if (!empty($attributes)) {
            foreach ($attributes as $attribute) {
                if (!empty($attribute->attribute)) {
                    $attribute->options = json_decode($attribute->attribute);
                    if (!empty($attribute->options)) {
                        foreach ($attribute->options as $option) {
                            if (!in_array($option->id, $main_ids)) {
                                array_push($main_ids, $option->id);
                            }
                        }
                    }
                }
            }
        }
        return $main_ids;
    }

    function fetchAttr($product_id)
    {

        $product = Product::findOrFail($product_id);
        $attributes = $product->productAttributes;
        if (!empty($attributes)) {
            foreach ($attributes as $attribute) {
                if (!empty($attribute->attribute)) {
                    $attribute->options = json_decode($attribute->attribute);
                    //add main id
                    $main_id = "";
                    if (!empty($attribute->options)) {
                        foreach ($attribute->options as $option) {
                            $main_id .= $option->id . "_";
                        }
                        $main_id = rtrim($main_id, '_');
                        $attribute->main_id = $main_id;
                    } else {
                        $attribute->main_id = $main_id;
                    }
                    unset($attribute->attribute);
                }
            }
        }
        return $attributes;
    }
}
