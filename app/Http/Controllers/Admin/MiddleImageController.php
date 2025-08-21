<?php

namespace App\Http\Controllers\Admin;

use Datatables;
use App\Models\Slider;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\MiddleImage;

use Validator;

class MiddleImageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    //*** JSON Request
    public function datatables()
    {
         $datas = MiddleImage::orderBy('id','desc')->get();
         //--- Integrating This Collection Into Datatables
         return Datatables::of($datas)
                            ->editColumn('photo', function(MiddleImage $data) {
                                $photo = $data->photo ? url('assets/images/middle_image/'.$data->photo):url('assets/images/noimage.png');
                                return '<img src="' . $photo . '" alt="Image">';
                            })
                            ->editColumn('title', function(MiddleImage $data) {
                                $title = mb_strlen(strip_tags($data->name),'utf-8') > 250 ? mb_substr(strip_tags($data->name),0,250,'utf-8').'...' : strip_tags($data->name);
                                return  $title;
                            })

                            ->addColumn('action', function(MiddleImage $data) {
                                return '<div class="action-list"><a href="' . route('admin-im-edit',$data->id) . '"> <i class="fas fa-edit"></i>Edit</a><a href="javascript:;" data-href="' . route('admin-im-delete',$data->id) . '" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i></a></div>';
                            }) 
                            ->rawColumns(['photo', 'action'])
                            ->toJson(); //--- Returning Json Data To Client Side
    }

    //*** GET Request
    public function index()
    {
        return view('admin.middle_image.index');
    }

    //*** GET Request
    public function create()
    {
        return view('admin.middle_image.create');
    }

    public function store(Request $request)
    {
        //--- Validation Section
        $rules = [
            'photo'  => 'required|mimes:jpeg,jpg,png,svg',
        ];
    
        $validator = Validator::make($request->all(), $rules);
    
        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends
    
        //--- Logic Section
        $data = new MiddleImage();
        $input = $request->all();
    
        if ($file = $request->file('photo')) {      
            $name = time().str_replace(' ', '', $file->getClientOriginalName());
            $file->move('assets/images/middle_image', $name);           
            $input['photo'] = $name;
        } 
    
    
        $data->fill($input);
        $data->status = $input['status'];
        $data->save();
        // $data->fill($input)->save();
    
        // Update status after saving the record
        if ($input['status'] == 1) {
            MiddleImage::where('id', '!=', $data->id)->update(['status' => 0]);
        }
        //--- Logic Section Ends
    
        //--- Redirect Section        
        $msg = 'New Data Added Successfully.';
        return response()->json($msg);      
        //--- Redirect Section Ends    
    }


    //*** GET Request
    public function edit($id)
    {
        $data = MiddleImage::findOrFail($id);
        $products = Product::where('status',1)->get();
        return view('admin.middle_image.edit',compact('data' , 'products'));
    }

    //*** POST Request
    public function update(Request $request, $id)
    { 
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
        $data = MiddleImage::findOrFail($id);
        $input = $request->all();
    
        if ($file = $request->file('photo')) {              
            $name = time().str_replace(' ', '', $file->getClientOriginalName());
            $file->move('assets/images/middle_image', $name);
    
            if ($data->photo != null) {
                if (file_exists(public_path().'/assets/images/middle_image/'.$data->photo)) {
                    unlink(public_path().'/assets/images/middle_image/'.$data->photo);
                }
            }            
    
            $input['photo'] = $name;
        }
    
        // Set status before updating the record
        $data->status = $input['status'];
    
        // Update status after saving the record
        if ($input['status'] == 1) {
            MiddleImage::where('id', '!=', $data->id)->update(['status' => 0]);
        }    
    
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
        $data = MiddleImage::findOrFail($id);
        //If Photo Doesn't Exist
        if($data->photo == null){
            $data->delete();
            //--- Redirect Section     
            $msg = 'Data Deleted Successfully.';
            return response()->json($msg);      
            //--- Redirect Section Ends     
        }
        //If Photo Exist
        if (file_exists(public_path().'/assets/images/middle_image/'.$data->photo)) {
            unlink(public_path().'/assets/images/middle_image/'.$data->photo);
        }
        $data->delete();
        //--- Redirect Section     
        $msg = 'Data Deleted Successfully.';
        return response()->json($msg);      
        //--- Redirect Section Ends     
    }
}
