<?php

namespace App\Http\Controllers\Admin;

use Datatables;
use App\Models\Slider;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SiteFeature;

use Validator;

class SiteFeatureController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    //*** JSON Request
    public function datatables()
    {
         $datas = SiteFeature::orderBy('id','desc')->get();
         //--- Integrating This Collection Into Datatables
         return Datatables::of($datas)
                            ->editColumn('photo', function(SiteFeature $data) {
                                $photo = $data->photo ? url('assets/images/site_feature/'.$data->photo):url('assets/images/noimage.png');
                                return '<img src="' . $photo . '" alt="Image">';
                            })
                            ->editColumn('title', function(SiteFeature $data) {
                                $title = mb_strlen(strip_tags($data->name),'utf-8') > 250 ? mb_substr(strip_tags($data->name),0,250,'utf-8').'...' : strip_tags($data->name);
                                return  $title;
                            })

                            ->addColumn('action', function(SiteFeature $data) {
                                return '<div class="action-list"><a href="' . route('admin-fe-edit',$data->id) . '"> <i class="fas fa-edit"></i>Edit</a><a href="javascript:;" data-href="' . route('admin-fe-delete',$data->id) . '" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i></a></div>';
                            }) 
                            ->rawColumns(['photo', 'action'])
                            ->toJson(); //--- Returning Json Data To Client Side
    }

    //*** GET Request
    public function index()
    {
        return view('admin.site_feature.index');
    }

    //*** GET Request
    public function create()
    {
        return view('admin.site_feature.create');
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
        $data = new SiteFeature();
        $input = $request->all();
    
        if ($file = $request->file('photo')) {      
            $name = time().str_replace(' ', '', $file->getClientOriginalName());
            $file->move('assets/images/site_feature', $name);           
            $input['photo'] = $name;
        } 
    
    
        $data->fill($input);
        $data->status = $input['status'];
        $data->save();
        // $data->fill($input)->save();
    
        // Update status after saving the record
        
        //--- Logic Section Ends
    
        //--- Redirect Section        
        $msg = 'New Data Added Successfully.';
        return response()->json($msg);      
        //--- Redirect Section Ends    
    }


    //*** GET Request
    public function edit($id)
    {
        $data = SiteFeature::findOrFail($id);
        $products = Product::where('status',1)->get();
        return view('admin.site_feature.edit',compact('data' , 'products'));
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
        $data = SiteFeature::findOrFail($id);
        $input = $request->all();
    
        if ($file = $request->file('photo')) {              
            $name = time().str_replace(' ', '', $file->getClientOriginalName());
            $file->move('assets/images/site_feature', $name);
    
            if ($data->photo != null) {
                if (file_exists(public_path().'/assets/images/site_feature/'.$data->photo)) {
                    unlink(public_path().'/assets/images/site_feature/'.$data->photo);
                }
            }            
    
            $input['photo'] = $name;
        }
    
        // Set status before updating the record
        $data->status = $input['status'];
    
        // Update status after saving the record
          
    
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
        $data = SiteFeature::findOrFail($id);
        //If Photo Doesn't Exist
        if($data->photo == null){
            $data->delete();
            //--- Redirect Section     
            $msg = 'Data Deleted Successfully.';
            return response()->json($msg);      
            //--- Redirect Section Ends     
        }
        //If Photo Exist
        if (file_exists(public_path().'/assets/images/site_feature/'.$data->photo)) {
            unlink(public_path().'/assets/images/site_feature/'.$data->photo);
        }
        $data->delete();
        //--- Redirect Section     
        $msg = 'Data Deleted Successfully.';
        return response()->json($msg);      
        //--- Redirect Section Ends     
    }
}
