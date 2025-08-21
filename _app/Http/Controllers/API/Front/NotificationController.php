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
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; 
 

// use Illuminate\Support\Facades\Validator;

class NotificationController extends Controller
{

   public function index()
{
    // Define the number of items per page
    $perPage = 6; // Adjust this number based on your requirements

    // Fetch paginated notifications
    // $lang=DB::table('lang_app')->first();
    // if($lang->code == 'ar'){
       $notifications = Notification::where('user_id', auth()->guard('api')->id())
        ->orderBy('created_at', 'DESC')
        ->paginate($perPage);  
    // }
    return response()->json([
        'success' => true,
        'message' => __("نم جلب البيانات بنجاح"),
        'data' => $notifications,
    ], 200);
}

    
public function Unread()
{
    // Define the number of items per page
    $perPage = 6; // Adjust this number based on your requirements

    // Fetch paginated unread notifications
    //  $lang=DB::table('lang_app')->first();
    //  if($lang->code == 'ar'){
    $notifications = Notification::where('user_id', auth()->guard('api')->id())
     
        ->where('read', 0)
        ->orderBy('created_at', 'DESC')
        ->paginate($perPage);
    //  }
    return response()->json([
        'success' => true,
        'message' => __("نم جلب البيانات بنجاح"),
        'data' => $notifications,
    ], 200);
}

    
      public function read($notification_id)
    {
        $notification = Notification::findOrfail($notification_id);

        if ($notification->user_id != auth()->guard('api')->id()) return $this->errorResponse(200, __("Not User Notification"));
        
        $notification->read = 1;
        $notification->save();

        
        return response()->json([
            'success' => true,
            'message' => __("تم التعديل بنجاح"),
            // 'data' => $notifications,
        ], 200);
    }
    
     public function read_all()
    {
        Notification::where('user_id', auth()->guard('api')->id())->update(['read' => 1]);

         return response()->json([
            'success' => true,
            'message' => __("تم التعديل بنجاح"),
            // 'data' => $notifications,
        ], 200);
    }


    public function remove_all()
    {
        Notification::where('user_id', auth()->guard('api')->id())->delete();

       
        
         return response()->json([
            'success' => true,
            'message' => __("تم الحذف بنجاح"),
            // 'data' => $notifications,
        ], 200);
    }

    public function remove($notification_id)
    {
        $notification = Notification::findOrfail($notification_id);
        
        if ($notification->user_id != auth()->guard('api')->id()) return $this->errorResponse(200, __("Not User Notification"));

        $notification->delete();

        return response()->json([
            'success' => true,
            'message' => __("تم الحذف بنجاح"),
            // 'data' => $notifications,
        ], 200);
    }

}
