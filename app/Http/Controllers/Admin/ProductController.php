<?php

namespace App\Http\Controllers\Admin;

use App\Models\Childcategory;
use App\Models\Subcategory;
use Datatables;
use Carbon\Carbon;
use App\Models\Product;
use App\Models\Category;
use App\Models\Currency;
use App\Models\Gallery;
use App\Models\Attribute;
use App\Models\AttributeOption;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
// use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use App\Imports\ProductsImport;
use App\OptionDelevery;
use App\Sale;
use App\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request as FacadesRequest;
// use Validator;
use Image;
// use DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Excel as ExcelExcel;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Pagesetting;
use App\Models\DeviceToken;
use App\Models\Notification;
use Google_Client;
use App\Services\FirebaseNotificationService;



class ProductController extends Controller
{
    public function __construct(FirebaseNotificationService $firebaseNotificationService)
    {
        $this->middleware('auth:admin');
        $this->firebaseNotificationService = $firebaseNotificationService;
    }

public function addWatermarkToImage(Request $request, $productId)
{
    // Path to the watermark
    $watermarkPath = '/home/mm8market/htdocs/www.mm8market.com/public/assets/images/products/watermark1.png';
    
    // Retrieve the product by ID
    $product = Product::find($productId);

    if (!$product || !$product->photo) {
        return response()->json(['error' => 'Product not found or no image associated.'], 404);
    }

    // Get the original image path
    $originalImagePath = '/home/mm8market/htdocs/www.mm8market.com/public/assets/images/products/' . $product->photo;

    // Check if the original image exists
    if (!file_exists($originalImagePath)) {
        return response()->json(['error' => 'Original image does not exist.'], 404);
    }

    // Create an image instance from the original image
    $image = Image::make($originalImagePath);
    
    // Create an instance of the watermark image
    $watermark = Image::make($watermarkPath);
    
    // Resize the watermark to fit the original image
    $watermark->resize($image->width(), $image->height(), function ($constraint) {
        $constraint->aspectRatio(); // Maintain aspect ratio
        $constraint->upsize(); // Prevent upsizing
    });

    $image->insert($watermark, 'center'); 
  //dd($image);
     try {
        // Save the watermarked image ensuring transparency is preserved
        if ($image->save($originalImagePath, 20, 'png')) {
            return response()->json(['success' => 'Watermark added to product ID: ' . $productId]);
        } else {
            throw new \Exception('Image saving failed.');
        }
    } catch (\Exception $e) {
        return response()->json(['error' => 'Failed to save the watermarked image: ' . $e->getMessage()], 500);
    }
 

}

public function addWatermarkToImageGallery(Request $request, $galleryId)
{
   $gallery = Gallery::find($galleryId);

    if (!$gallery || !$gallery->photo) {
        return response()->json(['error' => 'Gallery image not found or no photo associated.'], 404);
    }

    // Get the original image path
    $originalImagePath = '/home/mm8market/htdocs/www.mm8market.com/public/assets/images/galleries/' . $gallery->photo;

    // Check if the original image exists
    if (!file_exists($originalImagePath)) {
        return response()->json(['error' => 'Original image does not exist.'], 404);
    }

    // Create an image instance from the original image
    $image = Image::make($originalImagePath);

  try {
        // Save the image with compression, keeping its original format
        $image->encode($image->mime(), 50); // Compress image without changing the format
        //dd($image);
        $image->save($originalImagePath);   // Save the compressed image

        return response()->json(['success' => 'Image compressed for gallery image ID: ' . $galleryId]);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Failed to save the compressed image: ' . $e->getMessage()], 500);
    }
}




  
public function datatables()
{
  //$this->addWatermarkToImageGallery(request(), 785);
  
//$products = Product::where('category_id', 77)->get();

//foreach ($products as $product) {
  //dd($product->id);
  //$this->addWatermarkToImage(request(), 785);
 // try {
        // Call the addWatermarkToImage method for each product
     // $this->addWatermarkToImage(request(), $product->id);
  // } catch (\Exception $e) {
        // Log the error and continue with the next product
      //  \Log::error('Failed to add watermark to product ID ' . $product->id . ': ' . $e->getMessage());
  // }
//}
  
 //$this->addWatermarkToImageGallery(request(), 989);
  
//$galleries = Gallery::where('id', 3568)->get();
 // dd($galleries);
 // dd($galleries);
//foreach ($galleries as $gallery) {
//    $this->addWatermarkToImageGallery(request(), $gallery->id);
//}





    // Define the base query
   $query = Product::where('product_type', 'normal')
    ->where(function($q) {
        $q->whereNull('status_deposite')
          ->orWhere('status_deposite', 0);
    })
    ->orderBy('id', 'desc');


    // Get search term from the request
    $search = request()->input('search.value', '');

    // If there's a search term, add it to the query
    if ($search) {
        $query->where('name', 'like', "%$search%");
    }

    // Get parameters for pagination
    $perPage = (int) request()->input('length', 50);
    $start = (int) request()->input('start', 0);

    // Total records without filtering
    $totalItems = $query->count();

    // Fetch paginated results
    $products = $query->skip($start)->take($perPage)->get();

    // Check if products are retrieved correctly
    if ($products->isEmpty()) {
        return response()->json([
            'draw' => (int) request()->input('draw', 1),
            'recordsTotal' => $totalItems,
            'recordsFiltered' => $totalItems,
            'data' => [],
            'debug' => [
                'pagination' => [
                    'perPage' => $perPage,
                    'start' => $start,
                    'currentPage' => ($start / $perPage) + 1,
                ],
                'totalItems' => $totalItems,
                'filteredItems' => $totalItems,
                'products' => $products // Debugging
            ]
        ]);
    }

    // Prepare DataTables response
    $data = $products->map(function ($product) {
        // Get sales data
        $sales = Sale::where('product_id', $product->id)->first();
        $salesQuantity = $sales ? $sales->quantity : 'No Sales Yet !';

        // Get views data
        $views = View::where('product_id', $product->id)->first();
        $viewsCount = $views ? $views->count : 'No Views Yet !';

        // Prepare status dropdown
        $class = $product->status == 1 ? 'drop-success' : 'drop-danger';
        $s = $product->status == 1 ? 'selected' : '';
        $ns = $product->status == 0 ? 'selected' : '';
        $statusDropdown = '<div class="action-list"><select class="process select droplinks ' . $class . '">
            <option data-val="1" value="' . route('admin-prod-status', ['id1' => $product->id, 'id2' => 1]) . '" ' . $s . '>Activated</option>
            <option data-val="0" value="' . route('admin-prod-status', ['id1' => $product->id, 'id2' => 0]) . '" ' . $ns . '>Deactivated</option>
        </select></div>';

        return [
            'name' => mb_strlen($product->name, 'UTF-8') > 50 ? mb_substr($product->name, 0, 50, 'UTF-8') . '...' : $product->name,
            'price' => Currency::where('is_default', 1)->first()->sign . round($product->price * Currency::where('is_default', 1)->first()->value, 2),
            'stock' => $product->stock == 0 ? 'Out Of Stock' : ($product->stock === null ? 'Unlimited' : $product->stock),
            'sales' => $salesQuantity . ' Items',
            'views' => $viewsCount . ' Views',
            'status' => $statusDropdown, // Include the status dropdown here
            'action' => '<div class="godropdown"><button class="go-dropdown-toggle"> Actions<i class="fas fa-chevron-down"></i></button><div class="action-list"><a href="' . route('admin-prod-edit', $product->id) . '"> <i class="fas fa-edit"></i> Edit</a><a href="javascript:;" class="set-gallery" data-toggle="modal" data-target="#setgallery"><input type="hidden" value="' . $product->id . '"><i class="fas fa-eye"></i> View Gallery</a>' . ($product->type == 'Physical' ? ($product->is_catalog == 1 ? '<a href="javascript:;" data-href="' . route('admin-prod-catalog', ['id1' => $product->id, 'id2' => 0]) . '" data-toggle="modal" data-target="#catalog-modal" class="delete"><i class="fas fa-trash-alt"></i> Remove Catalog</a>' : '<a href="javascript:;" data-href="' . route('admin-prod-catalog', ['id1' => $product->id, 'id2' => 1]) . '" data-toggle="modal" data-target="#catalog-modal"> <i class="fas fa-plus"></i> Add To Catalog</a>') : '') . '<a data-href="' . route('admin-prod-feature', $product->id) . '" class="feature" data-toggle="modal" data-target="#modal2"> <i class="fas fa-star"></i> Highlight</a><a href="javascript:;" data-href="' . route('admin-prod-delete', $product->id) . '" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i> Delete</a></div></div>',
        ];
    });

    // Prepare debug info
    $debugInfo = [
        'pagination' => [
            'perPage' => $perPage,
            'start' => $start,
            'currentPage' => ($start / $perPage) + 1,
        ],
        'totalItems' => $totalItems,
        'filteredItems' => $totalItems,
        'products' => $products, // For debugging
    ];

    // Return the JSON response for DataTables
    return response()->json([
        'draw' => (int) request()->input('draw', 1),
        'recordsTotal' => $totalItems,
        'recordsFiltered' => $totalItems,
        'data' => $data, // Ensure 'data' key contains the mapped data
        'debug' => $debugInfo
    ]);
}




public function saveDatetimes(Request $request){
    
    // // dd($request);
    //   $validatedData = $request->validate([
    //     'product_id' => 'required|exists:products,id', // Ensure product_id is provided and exists in the products table
    //     'time_arrive' => 'required', // Validate that time_arrive is a valid datetime format
    // ]);

    // Retrieve the validated data
    $productId = $request->product_id;
    $timeArrive = $request->time_arrive;

    // Update the product record in the database
    $product = Product::find($productId);
    if ($product) {
        $product->time_arrived = $timeArrive;
        $product->save();
        
        // Return a success response
        return response()->json([
            'success' => true,
            'message' => 'Datetime saved successfully.',
        ]);
    } else {
        // Return an error response if the product is not found
        return response()->json([
            'success' => false,
            'message' => 'Product not found.',
        ], 404);
    }
}












 public function Depositedatatables()
{
    $datas = Product::where('product_type', '=', 'normal')
        ->whereIn('status_deposite', [1, 2])
        ->orderBy('id', 'desc')->get();

    //--- Integrating This Collection Into Datatables
    return Datatables::of($datas)
->editColumn('name', function (Product $data) {
    // Shorten the name if it's longer than 50 characters
    $name = mb_strlen($data->name, 'UTF-8') > 50 ? mb_substr($data->name, 0, 50, 'UTF-8') . '...' : $data->name;

    // Display the product ID
    $id = '<small>' . __("ID") . ': ' . sprintf("%'.08d", $data->id) . '</small>';

    // If the product type is 'Physical', display the SKU
    $id3 = $data->type == 'Physical' ? '<small class="ml-2"> ' . __("SKU") . ': ' . $data->sku . '</small>' : '';

    // Return the name, ID, and SKU (if applicable)
    return $name . '<br>' . $id . $id3 . $data->checkVendor();
})

        ->editColumn('price', function (Product $data) {
            $sign = Currency::where('is_default', '=', 1)->first();
            $price = round($data->price * $sign->value, 2);
            $price = $sign->sign . $price;
            return $price;
        })
        ->editColumn('stock', function (Product $data) {
            $stck = (string)$data->stock;
            if ($stck == "0") {
                return "Out Of Stock";
            } elseif ($stck == null) {
                return "Unlimited";
            } else {
                return $data->stock;
            }
        })
        ->addColumn('sales', function (Product $data) {
            $sales = Sale::where('product_id', '=', $data->id)->first();

            if (!isset($sales)) {
                return "No Sales Yet !";
            } else {
                return $sales->quantity . " Items";
            }
        })
        ->addColumn('views', function (Product $data) {
            $views = View::where('product_id', '=', $data->id)->first();

            if (!isset($views)) {
                return "No Views Yet !";
            } else {
                return $views->count . " Views";
            }
        })
        ->addColumn('status', function (Product $data) {
            $class = $data->status == 1 ? 'drop-success' : 'drop-danger';
            $s = $data->status == 1 ? 'selected' : '';
            $ns = $data->status == 0 ? 'selected' : '';
            return '<div class="action-list"><select class="process select droplinks ' . $class . '"><option data-val="1" value="' . route('admin-prod-status', ['id1' => $data->id, 'id2' => 1]) . '" ' . $s . '>Activated</option><option data-val="0" value="' . route('admin-prod-status', ['id1' => $data->id, 'id2' => 0]) . '" ' . $ns . '>Deactivated</option></select></div>';
        })
->addColumn('status_deposite', function (Product $data) {
    $class = $data->status_deposite == 2 ? 'drop-success' : 'drop-danger';
   $s = $data->status_deposite == 1 ? 'selected style="background-color: red; color: white;"' : '';
    $ns = $data->status_deposite == 2 ? 'selected style="background-color: green; color: white;"' : '';

    return '<div class="action-list">
        <select class="process select droplinks ' . $class . ' status-deposite-dropdown" data-id="' . $data->id . '">
                <option data-val="1" value="' . route('admin-prod-deposite-status', ['id1' => $data->id, 'id2' => 1]) . '" ' . $s . '>Not Arrived</option>
            <option data-val="2" value="' . route('admin-prod-deposite-status', ['id1' => $data->id, 'id2' => 2]) . '" ' . $ns . '>Arrived</option>
        </select>
    </div>';
})
        ->addColumn('action', function (Product $data) {
            $catalog = $data->type == 'Physical' ? ($data->is_catalog == 1 ? '<a href="javascript:;" data-href="' . route('admin-prod-catalog', ['id1' => $data->id, 'id2' => 0]) . '" data-toggle="modal" data-target="#catalog-modal" class="delete"><i class="fas fa-trash-alt"></i> Remove Catalog</a>' : '<a href="javascript:;" data-href="' . route('admin-prod-catalog', ['id1' => $data->id, 'id2' => 1]) . '" data-toggle="modal" data-target="#catalog-modal"> <i class="fas fa-plus"></i> Add To Catalog</a>') : '';
            return '<div class="godropdown"><button class="go-dropdown-toggle"> Actions<i class="fas fa-chevron-down"></i></button><div class="action-list"><a href="' . route('admin-prod-edit', $data->id) . '"> <i class="fas fa-edit"></i> Edit</a><a href="javascript" class="set-gallery" data-toggle="modal" data-target="#setgallery"><input type="hidden" value="' . $data->id . '"><i class="fas fa-eye"></i> View Gallery</a>' . $catalog . '<a data-href="' . route('admin-prod-feature', $data->id) . '" class="feature" data-toggle="modal" data-target="#modal2"> <i class="fas fa-star"></i> Highlight</a><a href="javascript:;" data-href="' . route('admin-prod-delete', $data->id) . '" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i> Delete</a></div></div>';
        })
        ->rawColumns(['name', 'status', 'status_deposite', 'action']) // Add 'status_deposite' here
        ->toJson(); //--- Returning Json Data To Client Side
}


    //*** JSON Request
    public function deactivedatatables()
    {
        $datas = Product::where('status', '=', 0)->orderBy('id', 'desc')->get();

        //--- Integrating This Collection Into Datatables
        return Datatables::of($datas)
            ->editColumn('name', function (Product $data) {
                $name =  mb_strlen($data->name, 'UTF-8') > 50 ? mb_substr($data->name, 0, 50, 'UTF-8') . '...' : $data->name;

                $id = '<small>' . __("ID") . ': <a href="' . route('front.product', $data->slug) . '" target="_blank">' . sprintf("%'.08d", $data->id) . '</a></small>';

                $id3 = $data->type == 'Physical' ? '<small class="ml-2"> ' . __("SKU") . ': <a href="' . route('front.product', $data->slug) . '" target="_blank">' . $data->sku . '</a>' : '';

                return  $name . '<br>' . $id . $id3 . $data->checkVendor();
            })
            ->editColumn('price', function (Product $data) {
                $sign = Currency::where('is_default', '=', 1)->first();
                $price = round($data->price * $sign->value, 2);
                $price = $sign->sign . $price;
                return  $price;
            })
            ->editColumn('stock', function (Product $data) {
                $stck = (string)$data->stock;
                if ($stck == "0")
                    return "Out Of Stock";
                elseif ($stck == null)
                    return "Unlimited";
                else
                    return $data->stock;
            })
            ->addColumn('status', function (Product $data) {
                $class = $data->status == 1 ? 'drop-success' : 'drop-danger';
                $s = $data->status == 1 ? 'selected' : '';
                $ns = $data->status == 0 ? 'selected' : '';
                return '<div class="action-list"><select class="process select droplinks ' . $class . '"><option data-val="1" value="' . route('admin-prod-status', ['id1' => $data->id, 'id2' => 1]) . '" ' . $s . '>Activated</option><<option data-val="0" value="' . route('admin-prod-status', ['id1' => $data->id, 'id2' => 0]) . '" ' . $ns . '>Deactivated</option>/select></div>';
            })
            ->addColumn('action', function (Product $data) {
                $catalog = $data->type == 'Physical' ? ($data->is_catalog == 1 ? '<a href="javascript:;" data-href="' . route('admin-prod-catalog', ['id1' => $data->id, 'id2' => 0]) . '" data-toggle="modal" data-target="#catalog-modal" class="delete"><i class="fas fa-trash-alt"></i> Remove Catalog</a>' : '<a href="javascript:;" data-href="' . route('admin-prod-catalog', ['id1' => $data->id, 'id2' => 1]) . '" data-toggle="modal" data-target="#catalog-modal"> <i class="fas fa-plus"></i> Add To Catalog</a>') : '';
                return '<div class="godropdown"><button class="go-dropdown-toggle"> Actions<i class="fas fa-chevron-down"></i></button><div class="action-list"><a href="' . route('admin-prod-edit', $data->id) . '"> <i class="fas fa-edit"></i> Edit</a><a href="javascript" class="set-gallery" data-toggle="modal" data-target="#setgallery"><input type="hidden" value="' . $data->id . '"><i class="fas fa-eye"></i> View Gallery</a>' . $catalog . '<a data-href="' . route('admin-prod-feature', $data->id) . '" class="feature" data-toggle="modal" data-target="#modal2"> <i class="fas fa-star"></i> Highlight</a><a href="javascript:;" data-href="' . route('admin-prod-delete', $data->id) . '" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i> Delete</a></div></div>';
            })
            ->rawColumns(['name', 'status', 'action'])
            ->toJson(); //--- Returning Json Data To Client Side
    }


    //*** JSON Request
    public function catalogdatatables()
    {
        $datas = Product::where('is_catalog', '=', 1)->orderBy('id', 'desc')->get();

        //--- Integrating This Collection Into Datatables
        return Datatables::of($datas)
            ->editColumn('name', function (Product $data) {
                $name = mb_strlen(strip_tags($data->name), 'utf-8') > 50 ? mb_substr(strip_tags($data->name), 0, 50, 'utf-8') . '...' : strip_tags($data->name);
                $id = '<small>ID: <a href="' . route('front.product', $data->slug) . '" target="_blank">' . sprintf("%'.08d", $data->id) . '</a></small>';

                $id3 = $data->type == 'Physical' ? '<small class="ml-2"> SKU: <a href="' . route('front.product', $data->slug) . '" target="_blank">' . $data->sku . '</a>' : '';

                return  $name . '<br>' . $id . $id3;
            })
            ->editColumn('price', function (Product $data) {
                $sign = Currency::where('is_default', '=', 1)->first();
                $price = round($data->price * $sign->value, 2);
                $price = $sign->sign . $price;
                return  $price;
            })
            ->editColumn('stock', function (Product $data) {
                $stck = (string)$data->stock;
                if ($stck == "0")
                    return "Out Of Stock";
                elseif ($stck == null)
                    return "Unlimited";
                else
                    return $data->stock;
            })
            ->addColumn('status', function (Product $data) {
                $class = $data->status == 1 ? 'drop-success' : 'drop-danger';
                $s = $data->status == 1 ? 'selected' : '';
                $ns = $data->status == 0 ? 'selected' : '';
                return '<div class="action-list"><select class="process select droplinks ' . $class . '"><option data-val="1" value="' . route('admin-prod-status', ['id1' => $data->id, 'id2' => 1]) . '" ' . $s . '>Activated</option><<option data-val="0" value="' . route('admin-prod-status', ['id1' => $data->id, 'id2' => 0]) . '" ' . $ns . '>Deactivated</option>/select></div>';
            })
            ->addColumn('action', function (Product $data) {
                return '<div class="godropdown"><button class="go-dropdown-toggle"> Actions<i class="fas fa-chevron-down"></i></button><div class="action-list"><a href="' . route('admin-prod-edit', $data->id) . '"> <i class="fas fa-edit"></i> Edit</a><a href="javascript" class="set-gallery" data-toggle="modal" data-target="#setgallery"><input type="hidden" value="' . $data->id . '"><i class="fas fa-eye"></i> View Gallery</a><a data-href="' . route('admin-prod-feature', $data->id) . '" class="feature" data-toggle="modal" data-target="#modal2"> <i class="fas fa-star"></i> Highlight</a><a href="javascript:;" data-href="' . route('admin-prod-catalog', ['id1' => $data->id, 'id2' => 0]) . '" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i> Remove Catalog</a></div></div>';
            })
            ->rawColumns(['name', 'status', 'action'])
            ->toJson(); //--- Returning Json Data To Client Side
    }

    //*** GET Request
    public function index()
    {
    //         $perPage = (int) request()->input('length', 50); // Number of items per page, default to 50
    //         dd($perPage);
    // $start = (int) request()->input('start', 0); // Start index, default to 0


    // // Define the query
    // $query = Product::where('product_type', 'normal')
    //     ->whereNull('status_deposite')
    //     ->orderBy('id', 'desc');

    
    // // Get total items (for pagination)
    // $totalItems = $query->count();

    // // Apply pagination
    // $products = $query->skip($start)->take($perPage)->get();
    // dd( $products);
        return view('admin.product.index');
    }
    
    public function index_deposite()
    {
        return view('admin.product.deposite');
    }

    //*** GET Request
    public function deactive()
    {
        return view('admin.product.deactive');
    }

    //*** GET Request
    public function catalogs()
    {
        return view('admin.product.catalog');
    }

    //*** GET Request
    public function types()
    {
        return view('admin.product.types');
    }

    //*** GET Request
    public function createPhysical()
    {
        $cats = Category::all();
        $sign = Currency::where('is_default', '=', 1)->first();
        $products = \DB::table('products')->pluck('name', 'id');
        return view('admin.product.create.physical', compact('cats', 'sign', 'products'));
    }

    //*** GET Request
    public function createDigital()
    {
        $cats = Category::all();
        $sign = Currency::where('is_default', '=', 1)->first();
        return view('admin.product.create.digital', compact('cats', 'sign'));
    }

    //*** GET Request
    public function createLicense()
    {
        $cats = Category::all();
        $sign = Currency::where('is_default', '=', 1)->first();
        return view('admin.product.create.license', compact('cats', 'sign'));
    }

    //*** GET Request
    public function status($id1, $id2)
    {
        $data = Product::findOrFail($id1);
        $data->status = $id2;
        $data->update();
    }
    
    
public function deposite_status($id1, $id2)
{
    $data = Product::findOrFail($id1);
    $data->status_deposite = $id2;
    // dd($id2);
    $data->deposit_date_active = now();

    $orders = DB::table('orders')->where('orders.product_id', $data->id)->get();
    $lang = DB::table('lang_app')->first();
if($id2 == 2){
    $title = 'Your Product';
    $message = 'Your product has arrived';

    // Collect tokens
    $userTokens = [];

    foreach ($orders as $order) {
        $userId = $order->user_id;

        if (!isset($userTokens[$userId])) {
            $userTokens[$userId] = [
                'notificationData' => [
                    'title' => $title,
                    'body' => $message,
                ],
                'dataForNotification' => [
                    'product_id' => $order->product_id,
                    'is_product' => '1'
                ]
            ];
        }
    }

    foreach ($userTokens as $userId => $notificationDetails) {
        $this->sendNotifications($userId, $notificationDetails['notificationData'], $notificationDetails['dataForNotification']);
    }
}
    $data->update();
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

    // Prepare notification record
    $productId = $dataForNotification['product_id'];
    $notificationRecord = [
        'user_id' => $userId,
        'product_id' => $productId,
        'title' => $notificationData['title'],
        'body' => $notificationData['body'],
        'created_at' => now(),
        'updated_at' => now()
    ];

    // Save the notification record
    $notification = new Notification($notificationRecord);
    $notification->type_notification = 'product';
    $notification->save();

    // Prepare the FCM headers
    $accessToken = $this->firebaseNotificationService->getGoogleAccessToken();
    $headers = [
        'Authorization: Bearer ' . $accessToken,
        'Content-Type: application/json',
    ];

    // Prepare the payload data for FCM
    $payloadData = [
        'product_id' => (string) $productId,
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



    //*** GET Request
    public function catalog($id1, $id2)
    {
        $data = Product::findOrFail($id1);
        $data->is_catalog = $id2;
        $data->update();
        if ($id2 == 1) {
            $msg = "Product added to catalog successfully.";
        } else {
            $msg = "Product removed from catalog successfully.";
        }

        return response()->json($msg);
    }

    //*** POST Request
    public function uploadUpdate(Request $request, $id)
    {
      
     
        //--- Validation Section
        $rules = [
            'image' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }

        $data = Product::findOrFail($id);

        //--- Validation Section Ends
        $image = $request->image;

        $imageName = Str::random(10) . '.webp';
        //$imagePath = public_path('assets/images/products/') . $imageName;
      $imagePath = '/home/mm8market/htdocs/www.mm8market.com/public/assets/images/products/' . $imageName;
      //dd(public_path());
        $image = Image::make($image);
        $image->encode('webp', 75);
      
      
      
$watermarkPath = '/home/mm8market/htdocs/www.mm8market.com/public/assets/images/products/Watermark.png';

 $watermark = Image::make($watermarkPath);
      $watermark->resize($image->width(), $image->height(), function ($constraint) {
            $constraint->aspectRatio(); // Maintain aspect ratio
        });

        // Insert the watermark in the center
        $image->insert($watermark, 'center');

      
      
        $image->save($imagePath);

        if ($data->photo != null) {
            //if (file_exists(public_path() . '/assets/images/products/' . $data->photo)) {
                if (file_exists(public_path() . '/home/mm8market/htdocs/www.mm8market.com/public/assets/images/products/' . $data->photo)) {
              
                //unlink(public_path() . '/assets/images/products/' . $data->photo);
                  unlink('/home/mm8market/htdocs/www.mm8market.com/public/assets/images/products/' . $data->photo);
            }
        }
        $input['photo'] = $imageName;
        $data->update($input);
        if ($data->thumbnail != null) {
            if (file_exists(public_path() . '/assets/images/thumbnails/' . $data->thumbnail)) {
                unlink(public_path() . '/assets/images/thumbnails/' . $data->thumbnail);
            }
        }

        //$img = Image::make(public_path() . '/assets/images/products/' . $data->photo)->resize(285, 285);
       $img = Image::make('/home/mm8market/htdocs/www.mm8market.com/public/assets/images/products/' . $data->photo)->resize(285, 285);
        $thumbnail = Str::random(10) . '.webp';
       // $img->save(public_path() . '/assets/images/thumbnails/' . $thumbnail);
      $img->save('/home/mm8market/htdocs/www.mm8market.com/public/assets/images/products/'. $thumbnail);
        $data->thumbnail  = $thumbnail;
        $data->update();
        return response()->json(['status' => true, 'file_name' => $imageName]);
    }

     //*** POST Request
    public function store(Request $request)
    {
        
       
        //--- Validation Section
        $rules = [
            'photo'      => 'required',
            'name'      => 'required',
            'name_ar'      => 'required',
            // 'name_tr'      => 'required',
            // 'name_fr'      => 'required',
            // 'name_ch'      => 'required',
            'file'       => 'mimes:zip'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        //--- Logic Section
        $data = new Product;
        $sign = Currency::where('is_default', '=', 1)->first();
        $input = $request->all();

        // Check File
        if ($file = $request->file('file')) {
            $name = time() . str_replace(' ', '', $file->getClientOriginalName());
            $file->move('assets/files', $name);
            $input['file'] = $name;
        }

              $image = $request->photo;

if ($image) {
    // Split the base64 string to get the actual image data
    list($type, $image) = explode(';', $image);
    list(, $image) = explode(',', $image); // Remove the metadata part
    $image = base64_decode($image); // Decode the base64 string

    // Check if the decoding was successful
    if ($image === false) {
        return response()->json(['success' => false, 'msg' => 'Image decoding failed.'], 400);
    }

    // Create an image instance from the decoded image
    $img = Image::make($image);

    // Path to the watermark file
    $watermarkPath = '/home/mm8market/htdocs/www.mm8market.com/public/assets/images/products/Watermark.png';

    // Check if the watermark file exists
    if (file_exists($watermarkPath)) {
        // Create an image instance from the watermark
        $watermark = Image::make($watermarkPath);

        // Resize watermark to fit the original image
        $watermark->resize($img->width(), $img->height(), function ($constraint) {
            $constraint->aspectRatio(); // Maintain aspect ratio
        });

        // Insert the watermark in the center
        $img->insert($watermark, 'center'); // Change 'top-left' to 'center'
    }

    // Create a unique filename for the image
    $image_name = Str::random(10) . '.jpg'; // Save as JPEG
    $path = 'assets/images/products/' . $image_name;

    // Save the final image with the watermark and compress it to reduce file size
    $img->save($path, 70, 'jpg'); // 70 is the quality level for JPEG, you can adjust it

    // Store the filename in the input array
    $input['photo'] = $image_name;
} else {
    return response()->json(['success' => false, 'msg' => 'No image provided.'], 400);
}




        // Check Physical
        if ($request->type == "Physical") {
            //--- Validation Section
            $rules = ['sku'      => 'min:8|unique:products'];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
            }
            //--- Validation Section Ends

            // Check Condition
            if ($request->product_condition_check == "") {
                $input['product_condition'] = 0;
            }
            
            if ($request->product_with_check == "") {
                $input['deposit_price'] = null;
                $input['deposit_message'] = null;
                $input['status_deposite'] = 0;
            }else{
               
                $input['deposit_price'] = $request->deposit_price;
                $input['deposit_message'] = $request->deposit_message;
                $input['deposit_date'] = $request->deposit_date;
                $input['product_with_check'] = 1;
                $input['status_deposite'] = 1;
            }
             
             
            //  dd($input);
            // Check Shipping Time
            if ($request->shipping_time_check == "") {
                $input['ship'] = null;
            }

            // Check Size
            if (empty($request->size_check)) {
                $input['size'] = null;
                $input['size_qty'] = null;
                $input['size_price'] = null;
            } else {
                if (in_array(null, $request->size) || in_array(null, $request->size_qty)) {
                    $input['size'] = null;
                    $input['size_qty'] = null;
                    $input['size_price'] = null;
                } else {
                    if (in_array(0, $input['size_qty'])) {
                        return response()->json(array('errors' => [0 => 'Size Qty can not be 0.']));
                    }

                    $input['size'] = implode(',', $request->size);
                    $input['size_qty'] = implode(',', $request->size_qty);
                    $size_prices = $request->size_price;
                    $s_price = array();
                    foreach ($size_prices as $key => $sPrice) {
                        $s_price[$key] = $sPrice / $sign->value;
                    }

                    $input['size_price'] = implode(',', $s_price);
                }
            }


            // Check Whole Sale
            if (empty($request->whole_check)) {
                $input['whole_sell_qty'] = null;
                $input['whole_sell_discount'] = null;
            } else {
                if (in_array(null, $request->whole_sell_qty) || in_array(null, $request->whole_sell_discount)) {
                    $input['whole_sell_qty'] = null;
                    $input['whole_sell_discount'] = null;
                } else {
                    $input['whole_sell_qty'] = implode(',', $request->whole_sell_qty);
                    $input['whole_sell_discount'] = implode(',', $request->whole_sell_discount);
                }
            }

            // Check Color
            if (empty($request->color_check)) {
                $input['color'] = null;
            } else {
                $input['color'] = implode(',', $request->color);
            }

            // Check Measurement
            if ($request->mesasure_check == "") {
                $input['measure'] = null;
            }
        }

        // Check Seo
        if (empty($request->seo_check)) {
            $input['meta_tag'] = null;
            $input['meta_description'] = null;
        } else {
            if (!empty($request->meta_tag)) {
                $input['meta_tag'] = implode(',', $request->meta_tag);
            }
            

    
    
        }

        // Check License

        if ($request->type == "License") {

            if (in_array(null, $request->license) || in_array(null, $request->license_qty)) {
                $input['license'] = null;
                $input['license_qty'] = null;
            } else {
                $input['license'] = implode(',,', $request->license);
                $input['license_qty'] = implode(',', $request->license_qty);
            }
        }

        // Check Features
        if (in_array(null, $request->features) || in_array(null, $request->colors)) {
            $input['features'] = null;
            $input['colors'] = null;
        } else {
            $input['features'] = implode(',', str_replace(',', ' ', $request->features));
            $input['colors'] = implode(',', str_replace(',', ' ', $request->colors));
        }

        //tags
        if (!empty($request->tags)) {
            $input['tags'] = implode(',', $request->tags);
        }



        // Conert Price According to Currency
        if ($sign->value) {
            $input['price'] = ($input['price'] / $sign->value);
            $input['previous_price'] = ($input['previous_price'] / $sign->value);
        }




        // store filtering attributes for physical product
        $attrArr = [];
        if (!empty($request->category_id)) {
            $catAttrs = Attribute::where('attributable_id', $request->category_id)->where('attributable_type', 'App\Models\Category')->get();
            if (!empty($catAttrs)) {
                foreach ($catAttrs as $key => $catAttr) {
                    $in_name = $catAttr->input_name;
                  
                    if ($request->has("$in_name")) {
                        $attrArr["$in_name"]["values"] = $request["$in_name"];
                        $attrArr["$in_name"]["prices"] = $request["$in_name" . "_price"];
                        if ($catAttr->details_status) {
                            $attrArr["$in_name"]["details_status"] = 1;
                        } else {
                            $attrArr["$in_name"]["details_status"] = 0;
                        }
                    }
                }
            }
        }

        if (!empty($request->subcategory_id)) {
            $subAttrs = Attribute::where('attributable_id', $request->subcategory_id)->where('attributable_type', 'App\Models\Subcategory')->get();
            if (!empty($subAttrs)) {
                foreach ($subAttrs as $key => $subAttr) {
                    $in_name = $subAttr->input_name;
              
                    if ($request->has("$in_name")) {
                        $attrArr["$in_name"]["values"] = $request["$in_name"];
                        $attrArr["$in_name"]["prices"] = $request["$in_name" . "_price"];
                        if ($subAttr->details_status) {
                            $attrArr["$in_name"]["details_status"] = 1;
                        } else {
                            $attrArr["$in_name"]["details_status"] = 0;
                        }
                    }
                }
            }
        }
        if (!empty($request->childcategory_id)) {
            $childAttrs = Attribute::where('attributable_id', $request->childcategory_id)->where('attributable_type', 'App\Models\Childcategory')->get();
            if (!empty($childAttrs)) {
                foreach ($childAttrs as $key => $childAttr) {
                    $in_name = $childAttr->input_name;
                    if ($request->has("$in_name")) {
                        $attrArr["$in_name"]["values"] = $request["$in_name"];
                        $attrArr["$in_name"]["prices"] = $request["$in_name" . "_price"];
                        if ($childAttr->details_status) {
                            $attrArr["$in_name"]["details_status"] = 1;
                        } else {
                            $attrArr["$in_name"]["details_status"] = 0;
                        }
                    }
                }
            }
        }

        if (empty($attrArr)) {
            $input['attributes'] = NULL;
        } else {
            $jsonAttr = json_encode($attrArr);
            $input['attributes'] = $jsonAttr;
        }
        if ($input['previous_price'])
            $input['percent_discount'] = (($input['previous_price'] - $input['price']) * 100) / $input['previous_price'];
            
          
        // Save Data
        $input['sort_order'] = $request->sort_order;
        
        $data->fill($input)->save();

        // Set SLug
        $prod = Product::find($data->id);
        // dd($prod);
        if ($prod->type != 'Physical') {
            $prod->slug = Str::slug($data->name, '-') . '-' . strtolower(Str::random(3) . $data->id . Str::random(3));
        } else {
            $prod->slug = Str::slug($data->name, '-') . '-' . strtolower($data->sku);
        }
        
        // Set Delevery Option
        if ($prod->is_delivery_option == 1) {
            $delivery_option = OptionDelevery::create([
                'product_id' => $prod->id,
                'delivery_option' => $request->delivery_option,
            ]);
        }
        

        // Set Thumbnail
       // $img = Image::make(public_path() . '/assets/images/products/' . $prod->photo)->resize(285, 285);
        //$thumbnail = Str::random(10) . '.jpg';
        //$img->save(public_path() . '/assets/images/thumbnails/' . $thumbnail);
        //$prod->thumbnail  = $thumbnail;
        //$prod->update();
        
                 
            if ($request->has('related_products')) {
        $relatedProductsString = $request->input('related_products');
        $relatedProductIds = array_map('trim', explode(',', $relatedProductsString));
        foreach ($relatedProductIds as $relatedProductId) {
            if (!empty($relatedProductId) && is_numeric($relatedProductId)) {
                try {
                    DB::table('related_products')->updateOrInsert(
                        ['product_id' => $data->id, 'related_product_id' => (int)$relatedProductId],
                        ['product_id' => $data->id, 'related_product_id' => (int)$relatedProductId]
                    );
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Failed to add related products: ' . $e->getMessage()]);
                }
            }
        }
    }

        // Add To Gallery If any
        $lastid = $data->id;


if ($files = $request->file('gallery')) {
    foreach ($files as $key => $file) {
        if (in_array($key, $request->galval)) {
            $gallery = new Gallery;

            // Create a unique filename
            $name = time() . str_replace(' ', '', $file->getClientOriginalName());
            $destinationPath = 'assets/images/galleries/' . $name;

            // Create an image instance from the uploaded file
            $img = Image::make($file);

            // Path to the watermark file
            $watermarkPath = '/home/mm8market/htdocs/www.mm8market.com/public/assets/images/products/Watermark.png';

            // Check if the watermark file exists
            if (file_exists($watermarkPath)) {
                // Create an image instance from the watermark
                $watermark = Image::make($watermarkPath);

                // Resize watermark to fit the original image dimensions
                 $watermark->resize($img->width(), $img->height(), function ($constraint) {
                  $constraint->aspectRatio(); 
                 });

                // Insert the watermark in the top-left corner (or any other position you prefer)
                $img->insert($watermark, 'center'); 
            }

            // Change file extension to .jpg for JPEG format
            $name = time() . str_replace(' ', '', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.jpg';
            $destinationPath = 'assets/images/galleries/' . $name;

            // Save the final image with the watermark and compress it to reduce file size
            $img->save($destinationPath, 70, 'jpg'); // 70 is the quality level for JPEG, you can adjust it

            // Save the gallery entry
            $gallery['photo'] = $name;
            $gallery['product_id'] = $lastid;
            $gallery->save();
        }
    }
}



        //logic Section Ends

        //--- Redirect Section
        $msg = 'New Product Added Successfully.<a href="' . route('admin-prod-index') . '">View Product Lists.</a>';
        return response()->json([
            'msg' => $msg,
            'product_id' => $data->id
        ]);
        //--- Redirect Section Ends
    }

    
    //*** GET Request
public function edit($id)
{
    if (!Product::where('id', $id)->exists()) {
        return redirect()->route('admin.dashboard')->with('unsuccess', __('Sorry the page does not exist.'));
    }
    
    $cats = Category::all();
    $data = Product::with('galleries')->findOrFail($id); // Load images using the 'images' relationship

    $sign = Currency::where('is_default', '=', 1)->first();
    
    // Get all products
    $products = \DB::table('products')->pluck('name', 'id');
    
    // Get related product IDs for the given product
    $relatedProductIds = \DB::table('related_products')
        ->where('product_id', $id)
        ->pluck('related_product_id')
        ->toArray();
    
    // Filter the products list to include only related products
    $relatedProducts = \DB::table('products')
        ->whereIn('id', $relatedProductIds)
        ->pluck('name', 'id')
        ->toArray();
        
        
        // dd($relatedProducts);

    if ($data->is_delivery_option == 1) {
        $delivery_option = OptionDelevery::where('product_id', $data->id)->first();
    } else {
        $delivery_option = [];
    }
    
    if ($data->type == 'Digital') {
        return view('admin.product.edit.digital', compact('cats', 'data', 'sign', 'delivery_option', 'products', 'relatedProducts'));
    } elseif ($data->type == 'License') {
        return view('admin.product.edit.license', compact('cats', 'data', 'sign', 'delivery_option', 'products', 'relatedProducts'));
    } else {
        return view('admin.product.edit.physical', compact('cats', 'data', 'sign', 'delivery_option', 'products', 'relatedProducts'));
    }
}


public function getImageNamesByProductId($productId)
    {
        // Retrieve all images for a specific product ID
        $images = Gallery::where('product_id', $productId)->get();

        // Extract image names from the collection
        $imageNames = $images->pluck('photo')->toArray();

        return $imageNames;
    }
    //*** POST Request
public function update(Request $request, $id)
{
    // dd($request); // For debugging purposes

    //--- Validation Section
    $rules = [
        'file' => 'mimes:zip',
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->getMessageBag()->toArray()]);
    }

    //--- Validation Section Ends

    //-- Logic Section
    $data = Product::findOrFail($id);
    $sign = Currency::where('is_default', '=', 1)->first();
    $input = $request->all();

    // Handle file and type_check
    if ($request->type_check == 1) {
        $input['link'] = null;
    } else {
   
        if ($data->file != null && file_exists(public_path() . '/assets/files/' . $data->file)) {
            unlink('/home/mm8market/htdocs/www.mm8market.com/public/assets/files/' . $data->file);
        }
        $input['file'] = null;
    }

    // Validation for physical products
    if ($data->type == "Physical") {
        $rules = ['sku' => 'min:8|unique:products,sku,' . $id];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()]);
        }

        // Handle product conditions, shipping, etc.
        $input['product_condition'] = $request->product_condition_check ?: 0;
        $input['ship'] = $request->shipping_time_check ? $input['ship'] : null;
        
        // Handle deposit details
        if ($request->product_with_check == 1) {
            $input['deposit_price'] = $request->deposit_price;
            $input['deposit_message'] = $request->deposit_message;
            $input['deposit_date'] = $request->deposit_date;
            $input['product_with_check'] = 1;
            $input['status_deposite'] = 1;
        } else {
            $input['deposit_price'] = null;
            $input['deposit_message'] = null;
            $input['status_deposite'] = null;
        }

        // Handle size, wholesale, color, etc.
        // ... (similar handling as before)
    }

    // Handle SEO
    $input['meta_tag'] = $request->seo_check ? implode(',', (array) $request->meta_tag) : null;

    // Handle license for "License" type products
    if ($data->type == "License") {
        if (!in_array(null, (array) $request->license) && !in_array(null, (array) $request->license_qty)) {
            $input['license'] = implode(',,', (array) $request->license);
            $input['license_qty'] = implode(',', (array) $request->license_qty);
        } else {
            $input['license'] = null;
            $input['license_qty'] = null;
        }
    }
     
    // Handle features
    $input['features'] = $request->features && !in_array(null, (array) $request->features) ? implode(',', (array) str_replace(',', ' ', $request->features)) : null;
    $input['colors'] = $request->colors && !in_array(null, (array) $request->colors) ? implode(',', (array) str_replace(',', ' ', $request->colors)) : null;
 
    // Handle tags
    $input['tags'] = !empty($request->tags) ? implode(',', (array) $request->tags) : null;

    // Handle price
    if ($sign->value) {
        $input['price'] = $input['price'] / $sign->value;
        $input['previous_price'] = $input['previous_price'] / $sign->value;
    }

    // Handle attributes for physical product
    $attrArr = [];
    foreach (['category_id', 'subcategory_id', 'childcategory_id'] as $attrType) {
        if ($request->has($attrType)) {
            $attributes = Attribute::where('attributable_id', $request->$attrType)
                ->where('attributable_type', 'App\Models\\' . ucfirst(str_replace('_id', '', $attrType)))
                ->get();

            foreach ($attributes as $attribute) {
                $in_name = $attribute->input_name;
                if ($request->has($in_name)) {
                    $attrArr[$in_name] = [
                        'values' => $request->input($in_name),
                        'prices' => $request->input($in_name . '_price'),
                        'details_status' => $attribute->details_status ? 1 : 0,
                    ];
                }
            }
        }
    }
    $input['attributes'] = empty($attrArr) ? null : json_encode($attrArr);

    // Calculate percent discount
    if ($input['previous_price']) {
        $input['percent_discount'] = (($input['previous_price'] - $input['price']) * 100) / $input['previous_price'];
    }

    $input['sort_order'] = $request->sort_order;

    // Update product data
    $data->update($input);
 DB::table('related_products')->where('product_id', $id)->delete();

    // Insert new related products
    $relatedProductIds = json_decode($request->input('related_products'), true);

    if (is_array($relatedProductIds) && !empty($relatedProductIds)) {
        $insertData = [];
        foreach ($relatedProductIds as $relatedProductId) {
            $insertData[] = [
                'product_id' => $id,
                'related_product_id' => $relatedProductId
            ];
        }

        DB::table('related_products')->insert($insertData);
    }

    // Handle Delivery Option
    if ($data->is_delivery_option == 1) {
        $delivery_option = OptionDelevery::updateOrCreate(
            ['product_id' => $data->id],
            ['delivery_option' => $request->delivery_option]
        );
    } else {
        OptionDelevery::where('product_id', $data->id)->delete();
    }

    // Set Slug
    $data->slug = Str::slug($data->name, '-') . '-' . strtolower($data->sku);
    $data->save();

    //--- Redirect Section
    $msg = 'Product Updated Successfully.<a href="' . route('admin-prod-index') . '">View Product Lists.</a>';
    return response()->json($msg);
    //--- Redirect Section Ends
}





    //*** GET Request
    public function feature($id)
    {   
        $pagesetting = Pagesetting::findOrFail(1);
        $data = Product::findOrFail($id);
        return view('admin.product.highlight', compact('data' , 'pagesetting' ));
    }

    //*** POST Request
    public function featuresubmit(Request $request, $id)
    {
        //-- Logic Section
        $data = Product::findOrFail($id);
        $input = $request->all();
        if ($request->featured == "") {
            $input['featured'] = 0;
        }
        if ($request->hot == "") {
            $input['hot'] = 0;
        }
        if ($request->best == "") {
            $input['best'] = 0;
        }
        if ($request->top == "") {
            $input['top'] = 0;
        }
        if ($request->latest == "") {
            $input['latest'] = 0;
        }
        if ($request->big == "") {
            $input['big'] = 0;
        }
        if ($request->trending == "") {
            $input['trending'] = 0;
        }
        if ($request->sale == "") {
            $input['sale'] = 0;
        }
        if ($request->is_discount == "") {
            $input['is_discount'] = 0;
            $input['discount_date'] = null;
        }

        $data->update($input);
        //-- Logic Section Ends

        //--- Redirect Section
        $msg = 'Highlight Updated Successfully.';
        return response()->json($msg);
        //--- Redirect Section Ends

    }

    //*** GET Request
    public function destroy($id)
    {

        $data = Product::findOrFail($id);
        if ($data->galleries->count() > 0) {
            foreach ($data->galleries as $gal) {
                if (file_exists(public_path() . '/assets/images/galleries/' . $gal->photo)) {
                    unlink(public_path() . '/assets/images/galleries/' . $gal->photo);
                }
                $gal->delete();
            }
        }

        if ($data->reports->count() > 0) {
            foreach ($data->reports as $gal) {
                $gal->delete();
            }
        }

        if ($data->ratings->count() > 0) {
            foreach ($data->ratings  as $gal) {
                $gal->delete();
            }
        }
        if ($data->wishlists->count() > 0) {
            foreach ($data->wishlists as $gal) {
                $gal->delete();
            }
        }
        if ($data->clicks->count() > 0) {
            foreach ($data->clicks as $gal) {
                $gal->delete();
            }
        }
        if ($data->comments->count() > 0) {
            foreach ($data->comments as $gal) {
                if ($gal->replies->count() > 0) {
                    foreach ($gal->replies as $key) {
                        $key->delete();
                    }
                }
                $gal->delete();
            }
        }


        if (!filter_var($data->photo, FILTER_VALIDATE_URL)) {
            if (file_exists(public_path() . '/assets/images/products/' . $data->photo)) {
                unlink(public_path() . '/assets/images/products/' . $data->photo);
            }
        }

        if (file_exists(public_path() . '/assets/images/thumbnails/' . $data->thumbnail) && $data->thumbnail != "") {
            unlink(public_path() . '/assets/images/thumbnails/' . $data->thumbnail);
        }

        if ($data->file != null) {
            if (file_exists(public_path() . '/assets/files/' . $data->file)) {
                unlink(public_path() . '/assets/files/' . $data->file);
            }
        }
        $data->delete();
        //--- Redirect Section
        $msg = 'Product Deleted Successfully.';
        return response()->json($msg);
        //--- Redirect Section Ends

        // PRODUCT DELETE ENDS
    }

    public function getAttributes(Request $request)
    {
        $model = '';
        if ($request->type == 'category') {
            $model = 'App\Models\Category';
        } elseif ($request->type == 'subcategory') {
            $model = 'App\Models\Subcategory';
        } elseif ($request->type == 'childcategory') {
            $model = 'App\Models\Childcategory';
        }

        $attributes = Attribute::where('attributable_id', $request->id)->where('attributable_type', $model)->get();
        $attrOptions = [];
        foreach ($attributes as $key => $attribute) {
            $options = AttributeOption::where('attribute_id', $attribute->id)->get();
            $attrOptions[] = ['attribute' => $attribute, 'options' => $options];
        }
        return response()->json($attrOptions);
    }

    public function import()
    {
        $cats = Category::all();
        $sign = Currency::where('is_default', '=', 1)->first();
        return view('admin.product.productcsv', compact('cats', 'sign'));
    }

       public function importSubmit(Request $request)
    {
        $log = "";
        //--- Validation Section
        $rules = [
            'csvfile' => 'required|mimes:xlsx',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        $data = Excel::toArray(new ProductsImport, $request->file('csvfile'));

        //Load file from request
        $excel = IOFactory::load($request->file('csvfile'));
        //Get active sheet
        $work_sheet = $excel->getActiveSheet();
        $i = 1;
        foreach ($data[0] as $line) {
            if ($i != 1) {
                if (!Product::where('sku', $line[0])->exists()) {
                    //--- Validation Section Ends
                    //--- Logic Section
                    $product = new Product;
                    $sign = Currency::where('is_default', '=', 1)->first();

                    $input['type'] = 'Physical';
                    $input['sku'] = $line[0];

                    $input['category_id'] = null;
                    $input['subcategory_id'] = null;
                    $input['childcategory_id'] = null;

                    $mcat = Category::where(DB::raw('lower(name)'), strtolower($line[1]));
                    if ($mcat->exists()) {
                        $input['category_id'] = $mcat->first()->id;

                        if ($line[2] != "") {
                            $scat = Subcategory::where(DB::raw('lower(name)'), strtolower($line[2]));

                            if ($scat->exists()) {
                                $input['subcategory_id'] = $scat->first()->id;
                            }
                        }
                        if ($line[3] != "") {
                            $chcat = Childcategory::where(DB::raw('lower(name)'), strtolower($line[3]));

                            if ($chcat->exists()) {
                                $input['childcategory_id'] = $chcat->first()->id;
                            }
                        }

                        $input['name'] = $line[4];
                        $input['details'] = $line[6];
                        $input['color'] = $line[13];
                        $input['price'] = $line[7];
                        $input['previous_price'] = $line[8] != "" ? $line[8] : null;
                        $input['stock'] = $line[9];
                        $input['size'] = $line[10];
                        $input['size_qty'] = $line[11];
                        $input['size_price'] = $line[12];
                        $input['youtube'] = $line[15];
                        $input['policy'] = $line[16];
                        $input['meta_tag'] = $line[17];
                        $input['meta_description'] = $line[18];
                        $input['tags'] = $line[14];
                        $input['product_type'] = $line[19];
                        $input['affiliate_link'] = $line[20];

                        $input['slug'] = Str::slug($input['name'], '-') . '-' . strtolower($input['sku']);

                        $imagesCount = count($work_sheet->getDrawingCollection());
                        if ($imagesCount > ($i - 2)) {
                            $drawing = $work_sheet->getDrawingCollection()[$i - 2];
                        }
                        if (isset($drawing) && $drawing instanceof Drawing) {
                            $fimg = Image::make(file_get_contents($drawing->getPath()))->resize(800, 800);
                            $timg = Image::make(file_get_contents($drawing->getPath()))->resize(285, 285);
                            //                                $fimg = Image::make($line[5])->resize(800, 800);
                            //                                $fphoto = Str::random(12) . '.jpg';
                            $fphoto = Str::random(12) . '.' . $drawing->getExtension();
                            $thumbnail = Str::random(12) . '.' . $drawing->getExtension();
                            $fimg->save(public_path() . '/assets/images/products/' . $fphoto);
                            $timg->save(public_path() . '/assets/images/thumbnails/' . $thumbnail);
                            $input['photo'] = $fphoto;
                            $input['thumbnail'] = $thumbnail;
                        } else {
                            $fimg = Image::make(public_path() . '/assets/images/noimage.png')->resize(800, 800);
                            $timg = Image::make(public_path() . '/assets/images/noimage.png')->resize(800, 800);
                            $fphoto = Str::random(12) . '.jpg';
                            $thumbnail = Str::random(12) . '.jpg';
                            $fimg->save(public_path() . '/assets/images/products/' . $fphoto);
                            $timg->save(public_path() . '/assets/images/thumbnails/' . $thumbnail);
                            $input['photo'] = $fphoto;
                            $input['thumbnail'] = $thumbnail;
                        }

                        // Conert Price According to Currency
                        if ($sign->value) {
                            $input['price'] = ($input['price'] / $sign->value);
                            $input['previous_price'] = ($input['previous_price'] / $sign->value);
                        }

                        // Save Data
                        $product->fill($input)->save();
                    } else {
                        $log .= "<br>Row No: " . $i . " - No Category Found!<br>";
                    }
                } else {
                    $log .= "<br>Row No: " . $i . " - Duplicate Product Code!<br>";
                }
            }
            $i++;
        }

        //--- Redirect Section
        $msg = 'Bulk Product File Imported Successfully.<a href="' . route('admin-prod-index') . '">View Product Lists.</a>' . $log;
        return response()->json($msg);
    }

    public function postDoUploadImportData(Request $request)
    {
        if ($request->has('userfile')) {
            $file = $request->file('userfile');
            $ext = $file->getClientOriginalExtension();

            $validator = Validator::make([
                'extension' => $ext,
            ], [
                'extension' => 'in:xls,xlsx,csv',
            ]);

            if ($validator->fails()) {
                $message = $validator->errors()->all();
                return redirect()->back()->with(['message' => implode('<br/>', $message), 'message_type' => 'warning']);
            }

            //Create Directory Monthly
            $filePath = 'uploads/' . date('Y-m');
            Storage::makeDirectory($filePath);
            //Move file to storage
            $filename = md5(Str::random(5)) . '.' . $ext;
            $url_filename = '';
            if (Storage::putFileAs($filePath, $file, $filename)) {
                $url_filename = $filePath . '/' . $filename;
            }
            $url = url('admin/products/import-v2') . '?file=' . base64_encode($url_filename);

            return redirect($url);
        } else {
            return redirect()->back();
        }
    }

    public function postDoneImport(Request $request)
    {
        Session::put('select_column', request('select_column'));
        Session::put('category_id', request('category_id'));
        Session::put('subcategory_id', request('subcategory_id'));
        Session::put('childcategory_id', request('childcategory_id'));
        Session::put('product_type', request('product_type'));
        return view('admin.product.productcsv-v2');
    }

    public function postDoImportChunk(Request $request)
    {
        $file_md5 = md5(request('file'));

        if (request('file') && request('resume') == 1) {
            $total = Session::get('total_data_import');
            $prog = intval(Cache::get('success_' . $file_md5)) / $total * 100;
            $prog = round($prog, 2);
            if ($prog >= 100) {
                Cache::forget('success_' . $file_md5);
            }

            return response()->json(['progress' => $prog, 'last_error' => Cache::get('error_' . $file_md5)]);
        }
        $select_column = Session::get('select_column');
        $category_id = Session::get('category_id');
        $product_type = Session::get('product_type');
        $subcategory_id = Session::get('subcategory_id');
        $childcategory_id = Session::get('childcategory_id');
        $select_column = array_filter($select_column);
        $table_columns = DB::getSchemaBuilder()->getColumnListing("products");
        $file = base64_decode(request('file'));
        $file = storage_path('app/' . $file);

        $rows = Excel::toArray(new ProductsImport, $file)[0];


        //Load file from request
        $excel = IOFactory::load($file);
        //Get active sheet
        $work_sheet = $excel->getActiveSheet();

        foreach ($rows as $key => $value) {
            if ($key == 0)
                continue;
            $a = [];
            $a["category_id"] = $category_id;
            $a["subcategory_id"] = $subcategory_id;
            $a["childcategory_id"] = $childcategory_id;
            $a["product_type"] = "normal";
            $a["type"] = $product_type;
            foreach ($select_column as $sk => $s) {
                $colname = $table_columns[$sk];
                $a[$colname] = $value[$s];
                if ($colname == "photo") {
                    $imagesCount = count($work_sheet->getDrawingCollection());
                    $drawing = $work_sheet->getDrawingCollection()[0];
                    if (isset($drawing) && $drawing instanceof Drawing) {
                        $fimg = Image::make(file_get_contents($drawing->getPath()))->resize(800, 800);
                        $timg = Image::make(file_get_contents($drawing->getPath()))->resize(285, 285);
                        $fphoto = Str::random(12) . '.' . $drawing->getExtension();
                        $thumbnail = Str::random(12) . '.' . $drawing->getExtension();
                        $fimg->save(public_path() . '/assets/images/products/' . $fphoto);
                        $timg->save(public_path() . '/assets/images/thumbnails/' . $thumbnail);
                        $a['photo'] = $fphoto;
                        $a['thumbnail'] = $thumbnail;
                    } else {
                        $fimg = Image::make(public_path() . '/assets/images/noimage.png')->resize(800, 800);
                        $timg = Image::make(public_path() . '/assets/images/noimage.png')->resize(800, 800);
                        $fphoto = Str::random(12) . '.jpg';
                        $thumbnail = Str::random(12) . '.jpg';
                        $fimg->save(public_path() . '/assets/images/products/' . $fphoto);
                        $timg->save(public_path() . '/assets/images/thumbnails/' . $thumbnail);
                        $a['photo'] = $fphoto;
                        $a['thumbnail'] = $thumbnail;
                    }
                }
            }
            $a['slug'] = Str::slug(optional($a)['name'], '-') . '-' . strtolower(optional($a)['sku']);

            try {
                if ($a['name'] && !Product::where('sku', $a['sku'])->exists())
                    continue;
                DB::table('products')->insert($a);
                Cache::increment('success_' . $file_md5);
            } catch (\Exception $e) {
                $e = (string) $e;
                Log::log("error", "$e");
                Cache::put('error_' . $file_md5, $e, 500);
            }
        }

        return response()->json(['status' => true]);
    }

    //*** POST Request
    public function importV2()
    {
        $data = [];
        $table_columns = [];
        $data_import_column = [];
        if (request('file') && !request('import')) {
            $file = base64_decode(request('file'));
            $file = storage_path('app/' . $file);

            $rows = Excel::toArray(new ProductsImport, $file)[0];
            $countRows = ($rows) ? count($rows) : 0;

            Session::put('total_data_import', $countRows);

            $data_import_column = [];
            foreach ($rows as $value) {
                $a = [];
                foreach ($value as $k => $v) {
                    $a[] = $v;
                }
                if ($a && count($a)) {
                    $data_import_column = $a;
                }
                break;
            }

            $table_columns = DB::getSchemaBuilder()->getColumnListing("products");
            $data['table_columns'] = $table_columns;
            $data['data_import_column'] = $data_import_column;
        }
        $data["product_types"] = ["physical", "license", "digital"];
        $data["categories"] = Category::all();
        $data["sub_categories"] = Subcategory::all();
        $data["child_categories"] = Childcategory::all();
        return view('admin.product.productcsv-v2', compact('data', 'table_columns', 'data_import_column'));
    }
    
    
public function getProductLabels()
{
    // Fetch labels from the product_labels table
    $labels = DB::table('product_labels')->first(); // Assuming you want the first record; adjust as needed

    return response()->json(['data' => $labels]);
}




public function updateLabels(Request $request)
{
    // Validate incoming request data
    $validatedData = $request->validate([
        'english_label' => 'required|string',
        'arabic_label' => 'required|string',
    ]);

    // Use the query builder to check if a record exists
    $exists = DB::table('product_labels')->exists();

    if ($exists) {
        // Update the existing record
        DB::table('product_labels')->update([
            'english_label' => $validatedData['english_label'],
            'arabic_label' => $validatedData['arabic_label']
        ]);
    } else {
        // Insert a new record if no record exists
        DB::table('product_labels')->insert([
            'english_label' => $validatedData['english_label'],
            'arabic_label' => $validatedData['arabic_label']
        ]);
    }

    // Return a success response
    return response()->json(['success' => true]);
}
public function index_home()
{
    $categories = DB::table('home_categories')
        ->leftJoin('products as prod1', 'home_categories.prod1', '=', 'prod1.id')
        ->leftJoin('products as prod2', 'home_categories.prod2', '=', 'prod2.id')
        ->leftJoin('products as prod3', 'home_categories.prod3', '=', 'prod3.id')
        ->leftJoin('products as prod4', 'home_categories.prod4', '=', 'prod4.id')
        ->leftJoin('products as prod5', 'home_categories.prod5', '=', 'prod5.id')
        ->leftJoin('products as prod6', 'home_categories.prod6', '=', 'prod6.id')
        ->leftJoin('categories', 'home_categories.category_id', '=', 'categories.id') 
        ->select(
            'home_categories.category_id as category_id',
            'home_categories.id as id',
            'home_categories.category_en',
            'home_categories.category_ar',
            'categories.name as cat_name', // Select category name
            'prod1.name as prod1_name',
            'prod1.id as prod1',
            'prod2.name as prod2_name',
            'prod2.id as prod2',
            'prod3.name as prod3_name',
            'prod3.id as prod3',
            'prod4.name as prod4_name',
            'prod4.id as prod4',
            'prod5.name as prod5_name',
            'prod5.id as prod5',
            'prod6.name as prod6_name',
            'prod6.id as prod6'
        )
        ->get();
    //   dd($categories);
    return response()->json($categories);
}



public function loadProductsByCategory($id)
{
    $products = DB::table('products')
        ->select('id', 'name')
        ->where('category_id', $id)
        ->where('status',1)
        ->get();

    return response()->json([
        'products' => $products
    ]);
}

public function store_home(Request $request)
{
  
    // dd($request);
    // Clear all existing rows from the table
    DB::table('home_categories')->delete();

    // Prepare data for insertion
    $rows = [];
    $rowIds = $request->input('row_id');
    $names = $request->input('name');
    $nameArs = $request->input('name_ar');
    $categoryIds = $request->input('category_id');
    $prod1s = $request->input('prod1');
    $prod2s = $request->input('prod2');
    $prod3s = $request->input('prod3');
    $prod4s = $request->input('prod4');
    $prod5s = $request->input('prod5');
    $prod6s = $request->input('prod6');

    foreach ($names as $index => $name) {
        $rows[] = [
            'category_en' => $name,
            'category_ar' => $nameArs[$index],
            'category_id' => $categoryIds[$index],
            'prod1' => $prod1s[$index],
            'prod2' => $prod2s[$index],
            'prod3' => $prod3s[$index],
            'prod4' => $prod4s[$index],
            'prod5' => $prod5s[$index],
            'prod6' => $prod6s[$index],
        ];
    }

    // Insert new rows
    DB::table('home_categories')->insert($rows);

    return response()->json(['message' => 'Home categories updated successfully']);
}


}