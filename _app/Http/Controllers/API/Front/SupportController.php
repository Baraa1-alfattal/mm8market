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
use Illuminate\Support\Facades\Auth; 
use App\Models\DeviceToken;
use App\Models\Notification;
use App\Models\Cart;
use App\Models\OrderItem;
 use Google_Client;
use App\Services\FirebaseNotificationService;

// use Illuminate\Support\Facades\Validator;

class SupportController extends Controller
{

  
  
  
  public function __construct(FirebaseNotificationService $firebaseNotificationService)
    {
       
        $this->firebaseNotificationService = $firebaseNotificationService;
    }


public function add(Request $request)
{
    // Validate the request
    $request->validate([
        'description' => 'required',
        //'image1' => 'array|max:6', 
        // 'image1.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
      
    ]);

    // Retrieve user_id from token
    $userId = Auth::id();

    // Insert a new support record using Query Builder
     $supportId = DB::table('supports')->insertGetId([
        'user_id' => $userId,
        'description' => $request->input('description'),
        'product_id' => $request->input('product_id'),
        'order_code' => $request->input('order_code'),
        'order_number' => $request->input('order_number'),
        'product_name_new' => $request->input('product_name'),
        // 'name' => $request->input('name'),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $uploadedImages = []; // Initialize an array to store image paths

    // Define image fields that need to be processed
    $imageFields = ['image1']; // Update this array with your actual image fields

    foreach ($imageFields as $fieldName) {
       if ($request->hasFile($fieldName)) {
    $imageFiles = $request->file($fieldName);
    
     if (is_array($imageFiles) && count($imageFiles) > 6) {
                return response()->json([
                    'status' => false,
                    'message' => 'You can only upload a maximum of 6 images.',
                ], 200);
            }



    // Define the local directory path for storing images
    $localDirectoryPath = 'assets/images/products/';
    
    if (!file_exists($localDirectoryPath)) {
        // Create the directory if it doesn't exist
        mkdir($localDirectoryPath, 0755, true);
    }

    if (is_array($imageFiles)) {
        // Handle multiple file uploads
        foreach ($imageFiles as $imageFile) {
            $imageName = time() . '_' . uniqid('', true) . '.' . $imageFile->getClientOriginalExtension();
            $imagePath = 'assets/images/products/' . $imageName; // Store relative path

            // Move uploaded file to local directory
            $imageFile->move($localDirectoryPath, $imageName);

            // Store the path of the uploaded image
            $uploadedImages[] = $imagePath;

            // Insert image record into support_images table
            DB::table('support_images')->insert([
                'support_id' => $supportId,
                'image_path' => $imagePath,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    } else {
        // Handle single file upload
        $imageName = time() . '_' . uniqid('', true) . '.' . $imageFiles->getClientOriginalExtension();
        $imagePath = 'assets/images/products/' . $imageName; // Store relative path

        // Move uploaded file to local directory
        $imageFiles->move($localDirectoryPath, $imageName);

        // Store the path of the uploaded image
        $uploadedImages[] = $imagePath;

        // Insert image record into support_images table
        DB::table('support_images')->insert([
            'support_id' => $supportId,
            'image_path' => $imagePath,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

    }
    
     $lang = DB::table('lang_app')->first();
    $title = 'Return Request';
    $message = 'Your return request was created';

    if (!empty($title) && !empty($message)) {
        $notificationData = [
            'title' => $title,
            'body' => $message,
        ];
        $dataForNotification = [
            'support_id' => $supportId,
            'is_support' => '1'
        ];
        $this->sendNotifications($userId, $notificationData, $dataForNotification);
    }

    return response()->json([
        'message' => 'Support request added successfully',
        'status' => true,
        'data' => [
            'user_id' => $userId,
            'description' => $request->input('description'),
            'images' => $uploadedImages, // Include image paths in response
        ],
    ], 200);
}


public function getSupport(Request $request, $id = null)
{
    $baseUrl = 'https://it-emarket.com/assets/images/products/'; // Define your base URL here

    if ($id) {
    // Retrieve the specific support record by ID
    $support = DB::table('supports')
        ->leftJoin('products', 'supports.product_id', '=', 'products.id') // Join with products to get the product name
        ->where('supports.id', $id)
        ->select(
            'supports.id',
            'supports.user_id',
            'supports.photo',
            'supports.description',
            'supports.status',
            'supports.reason',
            'supports.order_code',
            'supports.order_number',
            'supports.created_at',
            'supports.updated_at',
            'supports.product_name_new',
            'supports.product_id',
            'supports.extra_price',
            'supports.status_pay',
            'products.name as product_name',
            'products.photo as product_image'
        )
        ->first();

    // Check if the support record exists
    if (!$support) {
        return response()->json([
            'status' => false,
            'message' => 'Support record not found.',
        ], 404);
    }

    // Retrieve associated images for the specific support record
    $images = DB::table('support_images')
        ->where('support_id', $support->id)
        ->pluck('image_path')
        ->toArray();

    // Return the specific support record along with its associated images in an array
    return response()->json([
        'status' => true,
        'message' => 'Support record retrieved successfully.',
        'data' => [
            [
                'id' => $support->id,
                'user_id' => $support->user_id,
                'photo' => $support->photo ? $baseUrl . $support->photo : null,
                'description' => $support->description,
                'status' => $support->status,
                'reason' => $support->reason,
                'order_number' => $support->order_number,
                'order_code' => $support->order_code,
                'created_at' => $support->created_at,
                'updated_at' => $support->updated_at,
                'name' => $support->product_name_new,
                'status_pay' => $support->status_pay,
                'product_id' => $support->product_id,
                'product_name' => $support->product_name,
                'product_image' => $support->product_image ? $baseUrl . $support->product_image : null,
                'images' => $images,
                'extra_price' => $support->extra_price,
            ]
        ],
    ], 200);
}
 else {
     
         $userId = Auth::id();
        //  return  $userId;
        // Retrieve all support records and join with products to get the product name
        $supports = DB::table('supports')
        ->where('supports.user_id','=',$userId)
            ->leftJoin('products', 'supports.product_id', '=', 'products.id') // Join with products to get the product name
            ->select(
                'supports.id',
                'supports.user_id',
                'supports.photo',
                'supports.description',
                'supports.status',
                'supports.status_pay',
                'supports.reason',
                'supports.order_code',
                'supports.order_number',
                'supports.created_at',
                'supports.updated_at',
                'supports.product_name_new',
                'supports.name',
                'supports.product_id',
                'supports.extra_price',
                'products.name as product_name',
                'products.photo as product_image'
            )
            ->orderBy('supports.id','DESC')
            ->get();

        // Collect all support records with their associated images
        $supportData = [];
        foreach ($supports as $support) {
            $images = DB::table('support_images')
                ->where('support_id', $support->id)
                ->pluck('image_path')
             
                ->toArray();

            $supportData[] = [
                'id' => $support->id,
                'user_id' => $support->user_id,
                'photo' => $support->photo ? $baseUrl . $support->photo : null,
                'description' => $support->description,
                'status' => $support->status,
                'status_pay' => $support->status_pay,
                'reason' => $support->reason,
                'order_number' => $support->order_number,
                'order_code' => $support->order_code,
                'created_at' => $support->created_at,
                'updated_at' => $support->updated_at,
                'name' => $support->product_name_new,
            
                'product_id' => $support->product_id,
                'product_name' => $support->product_name,
                'product_image' => $support->product_image ? $baseUrl . $support->product_image : null,
                'images' => $images,
                'extra_price' => $support->extra_price,
            ];
        }

        // Return all support records along with their associated images
        return response()->json([
            'status' => true,
            'message' => 'All support records retrieved successfully.',
            'data' => $supportData,
        ], 200);
    }
}

  public function sendNotifications($userId, $notificationData, $dataForNotification)
{
    // Retrieve device tokens
    $androidTokens = Devicetoken::where('user_id', $userId)->pluck('android_token')->toArray();
    $iosTokens = Devicetoken::where('user_id', $userId)->pluck('ios_token')->toArray();

    // Combine tokens and remove NULL values
    $tokens = array_merge($androidTokens, $iosTokens);
    $tokens = array_filter($tokens, function($token) {
        return !is_null($token) && $token !== '';
    });


    $notificationRecord = [
        'user_id' => $userId,
        'support_id' => $dataForNotification['support_id'],
        'title' => $notificationData['title'],
        'body' => $notificationData['body'],
        'created_at' => now(),
        'updated_at' => now()
    ];

    // Save the notification record
    $notification = new Notification($notificationRecord);
    $notification->type_notification = 'support';
    $notification->save();

    // Prepare the FCM headers
    $accessToken = $this->firebaseNotificationService->getGoogleAccessToken();
    $headers = [
        'Authorization: Bearer ' . $accessToken,
        'Content-Type: application/json',
    ];

    // Prepare the payload data for FCM
    $payloadData = [
        //'product_id' => (string) $productId,
      'support_id' => (string) $dataForNotification['support_id'],
    ];

    foreach ($tokens as $token) {
        // Prepare the message payload for each token
        $data = [
            'message' => [
                'notification' => $notificationData,
                'token' => $token,
                'data' => $payloadData
            ],
        ];

        // Debugging - check the data payload
        // dd($data);

        $dataString = json_encode($data);

        // Initialize cURL session
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/mm8market-36810/messages:send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // Execute cURL session
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
         
      return $response;
        // Check for cURL errors
        if (curl_errno($ch)) {
            $errorMessage = curl_error($ch);
            Log::error('cURL Error: ' . $errorMessage);
            curl_close($ch);
            return response()->json(['error' => 'Failed to send notification', 'message' => $errorMessage], $httpCode);
        }

        curl_close($ch);

        // Check HTTP response code
        if ($httpCode != 200) {
            return response()->json(['error' => 'Failed to send notification', 'response' => $response], $httpCode);
        }
    }

    return response()->json(['message' => 'Notification sent successfully']);
}

public function getProduct(Request $request)
{
    $user = auth('user_api')->user();
    
    // Check if user is authenticated
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not authenticated'
        ], 401);
    }

    // Retrieve all products with pagination, selecting only name and name_ar
    $products = Product::select('name', 'name_ar')->paginate(10); // Adjust the number as needed for items per page

    return response()->json([
        'success' => true,
        'message' => 'Products retrieved successfully',
        'products' => $products
    ], 200);
}



// public function getProduct()
// {
//     $user = auth('user_api')->user();
//     if ($user) {
//         // Retrieve orders with a non-null product_id
//         $orders = Order::where('user_id', $user->id)
//             ->whereNotNull('product_id')
//             ->get();

//         // Retrieve orders with a null product_id (cart items)
//         $ordersCart = Order::where('user_id', $user->id)
//             ->whereNull('product_id')
//             ->get();

//         // Get the product IDs from the orders
//         $productIds = $orders->pluck('product_id')->toArray();
//         $cartIds = $ordersCart->pluck('id')->toArray();

//         // Fetch the products from the products table
//         $products = Product::whereIn('id', $productIds)->get();

//         // Fetch the order items associated with the cart orders
//         $orderItems = OrderItem::whereIn('order_id', $cartIds)->get();

//         // Get the product IDs from the order items
//         $orderItemProductIds = $orderItems->pluck('product_id')->toArray();

//         // Fetch the products based on the order items' product IDs
//         $productsFromOrderItems = Product::whereIn('id', $orderItemProductIds)->get();
         
//         //  return 
//         // Merge the two product collections
//         $allProducts = $products->merge($productsFromOrderItems)->unique('id');

//         return response()->json([
//             'success' => true,
//             'message' => 'Products retrieved successfully',
//             'products' => $allProducts
//         ], 200);
//     }

//     return response()->json([
//         'success' => false,
//         'message' => 'User not authenticated'
//     ], 401);
// }


 public function paySupport(Request $request)
{
    
    $supportId = $request->input('support_id');
    $paymentMethod = $request->input('payment_method');
    $amount = $request->input('amount');
    $status = $request->input('status');
    $productId = $request->input('product_id');

   
    $userId = Auth::id();
    if (!$userId) {
        return response()->json([
            'status' => false,
            'message' => 'User not authenticated.',
        ], 401);
    }

   
    if (!$supportId || !$paymentMethod || !$amount || !$status || !$productId) {
        return response()->json([
            'status' => false,
            'message' => 'Required fields are missing.',
        ], 400);
    }

    if (!in_array($status, ['pending', 'completed', 'failed'])) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid status provided.',
        ], 400);
    }

    $support = DB::table('supports')
        ->where('id', $supportId)
        ->where('user_id', $userId)
        ->first();

    if (!$support) {
        return response()->json([
            'status' => false,
            'message' => 'Support record not found or does not belong to the user.',
        ], 404);
    }

    if ($support->extra_price != $amount) {
        return response()->json([
            'status' => false,
            'message' => 'The payment amount does not match the extra price.',
        ], 400);
    }

  
    $paymentSuccess = true;

    if ($paymentSuccess) {
      
        DB::table('support_payments')->insert([
            'support_id' => $supportId,
            'user_id' => $userId, 
            'product_id' => $productId,
            'amount' => $amount,
            'payment_method' => $paymentMethod,
            'status' => $status, 
            'created_at' => now(),
           // 'updated_at' => now(),
        ]);

    
        DB::table('supports')->where('id', $support->id)->update([
            'status_pay' => 'paid', 
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Payment completed successfully.',
        ], 200);
    } else {
        return response()->json([
            'status' => false,
            'message' => 'Payment failed. Please try again.',
        ], 500);
    }
}

  
public function replySupport(Request $request)
{
    $user = auth('user_api')->user();

    // Check if user is authenticated
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not authenticated'
        ], 401);
    }

    // Validate the request data
    $request->validate([
        'support_id' => 'required|exists:supports,id',
        'reply_user' => 'required|string' 
    ]);

    // Update the support record using the query builder
    $updated = DB::table('supports')
        ->where('id', $request->support_id)
        ->update([
            'reply_user' => $request->reply_user,
            'updated_at' => now() 
        ]);

    if ($updated) {
        return response()->json([
            'success' => true,
            'message' => 'Reply saved successfully',
        ], 200);
    } else {
        return response()->json([
            'success' => false,
            'message' => 'Failed to save reply'
        ], 500);
    }
}

 public function searchProduct(Request $request)
    {
      
          $rules = [
        'lang_id' => 'integer',
        'currency_id' => 'integer',
        //'slug' => 'string' // Ensure slug is a string
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
    }
    //--- Validation Section Ends

    if (!$request->currency_id) {
        $request->currency_id = 1;
    }

    $curr = Helper::get_currency($request->currency_id);
    $request->request->add(['curr' => $curr]);
    $slug = trim($request->slug); 

   
    if (empty($slug)) {
      
            if ($request->lang != 'en') {
            $prods = Product::where('status', '=', 1)
            ->select('name','name_ar','id') 
            ->paginate(10);
            }else{
             $prods = Product::where('status', '=', 1)
            ->select('name','name_ar','id') 
            ->paginate(10);
            }
      
      return response()->json(array('success' => true, 'product_data' => $prods, 'message' => 'Returned all products.'));
    }


            $search = ' ' . $slug;

         
            if ($request->lang != 'en') {
           $slug = $request->input('slug'); // Assume slug is passed from request
$search = '%' . $slug . '%'; // Wrap slug with wildcards

$prods = Product::where('status', '=', 1)
    ->where(function ($query) use ($search) {
        $query->where('name_ar', 'like', $search)
              ->orWhere('name', 'like', $search)
              ->orWhere('sku', 'like', $search)
              ->orWhere('slug', 'like', $search);
    })
     ->select('name','name_ar','id') 
    ->paginate(10);

            } else {
             $slug = $request->input('slug'); // Assume slug is passed from request
$search = '%' . $slug . '%'; // Wrap slug with wildcards
                  $prods = Product::where('status', '=', 1)
    ->where(function ($query) use ($search) {
        $query->where('name', 'like', $search)
         
              ->orWhere('sku', 'like', $search)
              ->orWhere('slug', 'like', $search);
    })
     ->select('name','name_ar','id') 
    ->paginate(10);
                  
         
              
             
            }
   
   
           return response()->json(array('success' => true, 'product_data' => $prods, 'message' => 'Returned all products.'));
     
    }
    

}
