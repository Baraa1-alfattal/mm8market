<?php

namespace App\Http\Controllers\Admin;

use Datatables;
use App\Models\Slider;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Childcategory;
use App\Models\Subcategory;

use Validator;

class SliderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    //*** JSON Request
    public function datatables()
    {
         $datas = Slider::orderBy('id','desc')->get();
         //--- Integrating This Collection Into Datatables
         return Datatables::of($datas)
                            ->editColumn('photo', function(Slider $data) {
                                $photo = $data->photo ? url('assets/images/sliders/'.$data->photo):url('assets/images/noimage.png');
                                return '<img src="' . $photo . '" alt="Image">';
                            })
                            ->editColumn('title', function(Slider $data) {
                                $title = mb_strlen(strip_tags($data->title),'utf-8') > 250 ? mb_substr(strip_tags($data->title),0,250,'utf-8').'...' : strip_tags($data->title);
                                return  $title;
                            })
                            ->addColumn('action', function(Slider $data) {
                                return '<div class="action-list"><a href="' . route('admin-sl-edit',$data->id) . '"> <i class="fas fa-edit"></i>Edit</a><a href="javascript:;" data-href="' . route('admin-sl-delete',$data->id) . '" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i></a></div>';
                            }) 
                            ->rawColumns(['photo', 'action'])
                            ->toJson(); //--- Returning Json Data To Client Side
    }

    //*** GET Request
    public function index()
    {
        return view('admin.slider.index');
    }

    //*** GET Request
    public function create()
    {   
        $products = Product::where('status',1)->get();
        $cats = Category::all();
        return view('admin.slider.create',compact( 'products','cats'));
    }

    //*** POST Request
public function store(Request $request)
{
    // dd($request); 

    //--- Validation Section
    $rules = [
        'photo' => 'required|mimes:jpeg,jpg,png,svg',
    ];

   $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->getMessageBag()->toArray()]);
    }
    //--- Validation Section Ends

    //--- Logic Section
    $data = new Slider();
    $input = $request->all();

    // Handle file upload for photo
    if ($file = $request->file('photo')) {
        $name = time() . str_replace(' ', '', $file->getClientOriginalName());
        $file->move('assets/images/sliders', $name);
        $input['photo'] = $name;
    }

    // Handle link type logic
    if ($input['link_type'] == 'product') {
        $input['type'] = 2; // Assuming 2 corresponds to 'product'
        $input['option'] = $input['text_link_dropdown'];
        $input['link'] = $input['image_link_dropdown'];
    } elseif ($input['link_type'] == 'category') {
        $input['type'] = 3; // Assuming 3 corresponds to 'category'
        $input['option'] = $input['text_link_dropdown'];
        $input['link'] = $input['image_link_dropdown'];
    } else {
        $input['type'] = 1; // Assuming 1 corresponds to 'option'
        $input['option'] = $input['text_link_dropdown'];
        $input['link'] = null;
    }

    // Assign category_id, subcategory_id, and childcategory_id
    $input['category_id'] = $request->category_id;
    $input['subcategory_id'] = $request->subcategory_id;
    $input['childcategory_id'] = $request->childcategory_id;
    $input['product_id'] = $request->image_link_dropdown;

    // Save the data
    $data->fill($input)->save();
    //--- Logic Section Ends

    //--- Redirect Section
    $msg = 'New Data Added Successfully.';
    return response()->json($msg);
    //--- Redirect Section Ends
}
    //*** GET Request
// public function edit($id)
// {
//     $data = Slider::findOrFail($id);
  
//     // Use parentheses to call the get() method
//     $cats = Category::where('id', $data->category_id)->get();
//     $subcategories = Subcategory::where('id', $data->subcategory)->get(); 
//     $childcategories = Childcategory::where('id', $data->childcategory)->get(); 
//     $products = Product::where('status', 1)->get();
//     // dd($subcategories );
//     return view('admin.slider.edit', compact('data', 'cats', 'subcategories', 'childcategories', 'products'));
// }

public function edit($id)
{
    $data = Slider::findOrFail($id);
    $cats = Category::all(); // Get all categories

    // Get all subcategories for the selected category
    $subcategories = Subcategory::where('category_id', $data->category_id)->get(); 
    
    // Initialize variables with default values
    $selectedSubcategory = null;
    $childcategories = [];
    $selectedChlidcategory = null;
    $selectedproducts = null;
    
    // Get a specific subcategory if it exists
    if ($data->subcategory) {
        $selectedSubcategory = Subcategory::find($data->subcategory);
        if ($selectedSubcategory) {
            $childcategories = Childcategory::where('subcategory_id', $data->subcategory)->get(); // Get child categories for selected subcategory
            if ($childcategories) {
                $selectedChlidcategory = Childcategory::find($data->childcategory);
            }
        }
    }
    
    // Get all products with status 1
    $products = Product::where('status', 1)->get();
    $selectedproducts = Product::find($data->product_id);
    
    // Return view with compacted variables
    return view('admin.slider.edit', compact('data', 'cats', 'subcategories', 'selectedSubcategory', 'selectedChlidcategory', 'childcategories', 'selectedproducts', 'products'));
}




    //*** POST Request
   public function update(Request $request, $id)
{ 
    // Debugging request data
    // dd($request->all());

    //--- Validation Section
    $rules = [
        'photo' => 'mimes:jpeg,jpg,png,svg',
    ];

    $validator = Validator::make($request->all(), $rules);
    
    if ($validator->fails()) {
        return response()->json(['errors' => $validator->getMessageBag()->toArray()]);
    }
    //--- Validation Section Ends

    //--- Logic Section
    $data = Slider::findOrFail($id);
    $input = $request->except('_token', '_method'); // Exclude CSRF and method fields from input

    // Handle photo upload
    if ($file = $request->file('photo')) {              
        $name = time() . str_replace(' ', '', $file->getClientOriginalName());
        //$file->move(public_path('assets/images/sliders'), $name);
       $file->move('/home/mm8market/htdocs/www.mm8market.com/public/assets/images/sliders/', $name);

        // Delete old photo if it exists
        //if ($data->photo && file_exists(public_path('assets/images/sliders/' . $data->photo))) {
            //unlink(public_path('assets/images/sliders/' . $data->photo));
         // unlink('/home/mm8market/htdocs/www.mm8market.com/public/assets/images/sliders/' . $data->photo);
       // }

        $input['photo'] = $name;
    } else {
        // If no new photo is uploaded, keep the old one
        unset($input['photo']);
    }
    // dd($input['link_type'] );    
        
if ($input['link_type'] === 'product') {
    $input['type'] = 2; // Assuming 2 corresponds to 'product'
    $input['option'] = $input['text_link_dropdown']; // Assuming 'text_link_dropdown' contains the option value
    $input['link'] = $input['image_link_dropdown'];  
    $input['product_id'] = $input['image_link_dropdown'];  
    $input['category_id'] = null;  
    $input['subcategory'] = null;  
    $input['childcategory'] = null;  
} elseif ($input['link_type'] === 'category') {
    $input['type'] = 1; // Assuming 1 corresponds to 'option'
    $input['option'] = $input['text_link_dropdown']; // Assuming 'text_link_dropdown' contains the option value
    $input['link'] = $input['image_link_dropdown']; 
    $input['product_id'] = null;
    $input['category_id'] = $request->input('category_id');
    $input['subcategory'] = $request->input('subcategory_id');
    $input['childcategory'] = $request->input('childcategory_id');
} elseif ($input['link_type'] === 'option') {
    $input['type'] = 3; // Assuming 3 corresponds to 'option'
    $input['option'] = $input['text_link_dropdown'];
    $input['link'] = $input['image_link_dropdown'];
    $input['product_id'] = null;
    $input['category_id'] = null;
    $input['subcategory'] = null;
    $input['childcategory'] = null;
}

// Debugging output
// dd($input);

// Save the data
// Your save logic here

    // Handle specific logic for `image_link_dropdown`
    if ($input['image_link_dropdown'] === asset('/')) {
        $input['type'] = 3; // Assuming 3 corresponds to a specific type
    }

    // Debugging input before update
    // dd($input);

    $data->update($input);
    //--- Logic Section Ends

    //--- Redirect Section     
    $msg = 'Data Updated Successfully.';
    return response()->json($msg);      
    //--- Redirect Section Ends            
}


    //*** GET Request Delete
    public function destroy($id)
    {
        $data = Slider::findOrFail($id);
        //If Photo Doesn't Exist
        if($data->photo == null){
            $data->delete();
            //--- Redirect Section     
            $msg = 'Data Deleted Successfully.';
            return response()->json($msg);      
            //--- Redirect Section Ends     
        }
        //If Photo Exist
        if (file_exists(public_path().'/assets/images/sliders/'.$data->photo)) {
            unlink(public_path().'/assets/images/sliders/'.$data->photo);
        }
        $data->delete();
        //--- Redirect Section     
        $msg = 'Data Deleted Successfully.';
        return response()->json($msg);      
        //--- Redirect Section Ends     
    }
}
