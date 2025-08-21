<?php

namespace App\Http\Controllers\Admin;
use App\Models\User;

use Datatables;
use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Order;
use App\Models\Admin;
use Illuminate\Http\Request;


class ReportController extends Controller
{
	public function __construct()
	    {
	        $this->middleware('auth:admin');
	    }

	    //*** JSON Request
	    public function datatables()
	    {
	         $datas = Report::orderBy('id')->get();
	         //--- Integrating This Collection Into Datatables
	         return Datatables::of($datas)
	                            ->addColumn('product', function(Report $data) {
	                                $name = mb_strlen(strip_tags($data->product->name),'utf-8') > 50 ? mb_substr(strip_tags($data->product->name),0,50,'utf-8').'...' : strip_tags($data->product->name);
	                                $product = '<a href="'.route('front.product', $data->product->slug).'" target="_blank">'.$name.'</a>';
	                                return $product;
	                            })
	                            ->addColumn('reporter', function(Report $data) {
	                                $name = $data->user->name;
	                                return $name;
	                            })
	                            ->addColumn('title', function(Report $data) {
	                                $text = mb_strlen(strip_tags($data->title),'utf-8') > 250 ? mb_substr(strip_tags($data->title),0,250,'utf-8').'...' : strip_tags($data->title);
	                                return $text;
	                            })
	                            ->addColumn('action', function(Report $data) {
	                                return '<div class="action-list"><a data-href="' . route('admin-report-show',$data->id) . '" class="view details-width" data-toggle="modal" data-target="#modal1"> <i class="fas fa-eye"></i>Details</a><a href="javascript:;" data-href="' . route('admin-report-delete',$data->id) . '" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i></a></div>';
	                            }) 
	                            ->rawColumns(['product','action'])
	                            ->toJson(); //--- Returning Json Data To Client Side
	    }
	    //*** GET Request
	    public function index()
	    {
	        return view('admin.report.index');
	    }
	    
	    public function indexOrder()
	    
	    
	    {
	         $users = User::select('id', 'name', 'phone', 'email')->get();
	        return view('admin.report.indexOrder', compact('users'));
	    }
	    
	    public function indexWorkerOrder()
	    
	    
	    {
	         $users = Admin::select('id', 'name', 'phone', 'email')->get();
	        return view('admin.report.indexWorkerOrder', compact('users'));
	    }

	    //*** GET Request
	    public function show($id)
	    {
	        $data = Report::findOrFail($id);
	        return view('admin.report.show',compact('data'));
	    }


	    //*** GET Request Delete
		public function destroy($id)
		{
		    $data = Report::findOrFail($id);
		    $data->delete();
		    //--- Redirect Section     
		    $msg = 'Data Deleted Successfully.';
		    return response()->json($msg);      
		    //--- Redirect Section Ends    
		}
		
public function getOrderReportData(Request $request)
{
    $query = Order::query();
   //dd($query);
    $query->whereNotNull('created_by');
    // Check if filters are applied
    // $hasFilters = false;

    if ($request->fromDate) {
        $query->whereDate('created_at', '>=', $request->fromDate);
        $hasFilters = true;
    }

    if ($request->toDate) {
        $query->whereDate('created_at', '<=', $request->toDate);
        $hasFilters = true;
    }

    if ($request->user) {
        $query->where('created_by', $request->user);
        $hasFilters = true;
    }

    // If no filters are applied, return an empty dataset
    // if (!$hasFilters) {
    //     return datatables()->of($query->whereRaw('1 = 0'))->make(true);
    // }

    return datatables($query)
        ->addColumn('id', function($order) {
            return $order->id;
        })
        ->addColumn('method', function($order) {
            return $order->method;
        })
        ->addColumn('totalQty', function($order) {
            return $order->totalQty;
        })
        ->addColumn('pay_amount', function($order) {
            return $order->pay_amount;
        })
        ->addColumn('payment_status', function($order) {
            $status = $order->payment_status;
            if ($status == 'unpaid') {
                return '<span style="background-color: red; color: white; padding: 3px 5px; border-radius: 4px;">Unpaid</span>';
            } else {
                return '<span style="background-color: green; color: white; padding: 3px 5px; border-radius: 4px;">Paid</span>';
            }
        })
        ->addColumn('created_at', function($order) {
            return $order->created_at;
        })
        ->rawColumns(['payment_status']) // Ensure HTML in payment_status is rendered correctly
        ->make(true);
}
public function getOrderReportCustomerData(Request $request)
{
  

    $query = Order::query();
   // dd($query);
    // Check if filters are applied
    // $hasFilters = false;

    if ($request->fromDate) {
        $query->whereDate('created_at', '>=', $request->fromDate);
        $hasFilters = true;
    }

    if ($request->toDate) {
        $query->whereDate('created_at', '<=', $request->toDate);
        $hasFilters = true;
    }

    if ($request->user) {
        $query->where('user_id', $request->user);
        $hasFilters = true;
    }

    // If no filters are applied, return an empty dataset
    // if (!$hasFilters) {
    //     return datatables()->of($query->whereRaw('1 = 0'))->make(true);
    // }

    return datatables($query)
        ->addColumn('id', function($order) {
            return $order->id;
        })
        ->addColumn('method', function($order) {
            return $order->method;
        })
        ->addColumn('totalQty', function($order) {
            return $order->totalQty;
        })
        ->addColumn('pay_amount', function($order) {
            return $order->pay_amount;
        })
        ->addColumn('payment_status', function($order) {
            $status = $order->payment_status;
            if ($status == 'unpaid') {
                return '<span style="background-color: red; color: white; padding: 3px 5px; border-radius: 4px;">Unpaid</span>';
            } else {
                return '<span style="background-color: green; color: white; padding: 3px 5px; border-radius: 4px;">Paid</span>';
            }
        })
        ->addColumn('created_at', function($order) {
            return $order->created_at;
        })
        ->rawColumns(['payment_status']) // Ensure HTML in payment_status is rendered correctly
        ->make(true);
}


}
