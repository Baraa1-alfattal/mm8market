<?php

namespace App\Http\Controllers\Admin;


use App\Models\Seotool;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Controller;
use App\Models\ProductClick;
use App\Search;
use Illuminate\Support\Facades\DB;
use Datatables;

class SeoToolController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function analytics()
    {
        $tool = Seotool::find(1);
        return view('admin.seotool.googleanalytics',compact('tool'));
    }

    public function analyticsupdate(Request $request)
    {
        $tool = Seotool::findOrFail(1);
        $tool->update($request->all());
        cache()->forget('seotools');
        $msg = 'Data Updated Successfully.';
        return response()->json($msg);  
    }  

    public function keywords()
    {
        $tool = Seotool::find(1);
        return view('admin.seotool.meta-keywords',compact('tool'));
    }

    public function keywordsupdate(Request $request)
    {
        $tool = Seotool::findOrFail(1);
        $tool->update($request->all());
        cache()->forget('seotools');
        $msg = 'Data Updated Successfully.';
        return response()->json($msg);  
    }
     
    public function popular($id)
    {
        $expDate = Carbon::now()->subDays($id);
        $productss = ProductClick::whereDate('date', '>',$expDate)->get()->groupBy('product_id');
        $val = $id;
        return view('admin.seotool.popular',compact('val','productss'));
    }  
    
     public function search()
    {
        // $search = Search::all();
        $search = Search::orderBy('name', 'DESC')->get();

        $Most_searched_products = DB::table('searches')
            // ->select('photo')
            ->select(
                'photo',
                'search',
                 DB::raw("count(search) as total")
            )
            ->groupBy('search','photo')
            ->orderBy('total', 'DESC')
            ->take(3)
            ->get();

        // dd($Most_searched_products);

        return view('admin.seotool.search', compact('search', 'Most_searched_products'));
    }

    public function datatablesearch()
    {
        $search = Search::orderBy('name', 'DESC')->get();
        return Datatables::of($search)
            ->editColumn('photo', function (Search $search) {
                $photo = $search->photo ? url('assets/images/products/' . $search->photo) : url('assets/images/noimage.png');
                return '<img src="' . $photo . '" alt="Image">';
            })
            ->editColumn('created_at' ,  function (Search $search){
                $created_at = \Carbon\Carbon::parse($search->created_at)->isoFormat('DD MMM YYYY');
                return $created_at;
            })
            ->rawColumns(['photo','created_at'])
            ->toJson();
    }

}
