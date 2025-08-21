<?php

namespace App\Http\Controllers\Admin;

use App\Classes\BuildEmail;
use Datatables;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\OfferNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\Mail\OfferNotificationMail;
use App\Models\EmailTemplate;
use App\Models\Generalsetting;
use App\Classes\MailView;
use Illuminate\Support\Facades\Mail;




class OfferNotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    //*** JSON Request
    public function datatables()
    {
        $datas = OfferNotification::orderBy('id', 'desc')->get();
        //--- Integrating This Collection Into Datatables
        return Datatables::of($datas)
            ->editColumn('img', function (OfferNotification $data) {
                $photo = $data->img ? url('assets/images/offer/' . $data->img) : url('assets/images/noimage.png');
                return '<img src="' . $photo . '" alt="Image">';
            })
            ->addColumn('action', function (OfferNotification $data) {
                return
                    '<div class="action-list">
                    <a href="' . route('admin-offer-edit', $data->id) . '"> <i class="fas fa-edit"></i>Edit</a>
                    <a href="javascript:;" data-href="' . route('admin-offer-send', $data->id) . '" data-toggle="modal" data-target="#confirm-delete" class="delete">Send</a>
                 </div>';
            })
            ->rawColumns(['photo', 'action'])
            ->toJson(); //--- Returning Json Data To Client Side
    }

    //*** GET Request
    public function index()
    {
        return view('admin.offer.index');
    }

    //*** GET Request
    public function create()
    {
        $products = Product::all();
        return view('admin.offer.create', compact('products'));
    }

    //*** POST Request
    public function store(Request $request)
    {


        //--- Validation Section
        // $rules = [
        //     'title'      => 'require',
        //     'title_ar'   => 'require',
        //     'product_id' => 'require',
        //     'percent'    => 'require',
        //     'start_date' => 'required|date',
        //     'end_date' => 'required|date',
        // ];

        // $validator = Validator::make($request->all(), $rules);
        // if ($validator->fails()) {
        //     return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        // }
        // $validator = Validator::make($request->all(), [
        //     // 'start_date' => 'required|date|after_or_equal:today',
        //     // 'end_date' => 'required|date|after_or_equal:start_date',
        //     // Add other validation rules for your fields

        //     'start_date' => 'required|date',
        //     'end_date' => 'required|date',
        // ]);

        // if ($validator->fails()) {
        //     return redirect()->back()
        //         ->withErrors($validator)
        //         ->withInput();
        // }
        //--- Validation Section Ends

        //--- Logic Section
        if ($file = $request->file('photo')) {
            $name = time() . str_replace(' ', '', $file->getClientOriginalName());
            $file->move('assets/images/offer', $name);
            $input['photo'] = $name;
        }
        $data = new OfferNotification();

        // dd($data);
        $input = [
            'title' => $request->title,
            'title_ar' => $request->title_ar,
            'description' => $request->details,
            'description_ar' => $request->details_ar,
            'product_id' => $request->product_id,
            'percent' => $request->percent,
            'end_at' => $request->end_at,
            'start_at' => $request->start_at,
            'new_price' => $request->new_price,
            'img' =>  $name,

        ];

        $data->fill($input)->save();
        //--- Logic Section Ends

        //--- Redirect Section
        $msg = 'New Data Added Successfully.' . '<a href="' . route("admin-offer-index") . '">View Offer Lists</a>';
        return response()->json($msg);
        // return redirect()->route('admin-offer-index')->with('success', 'Offer created successfully.');
        //--- Redirect Section Ends
    }

    //*** GET Request
    public function edit($id)
    {
        $products = Product::all();
        $data = OfferNotification::findOrFail($id);
        return view('admin.offer.edit', compact('data', 'products'));
    }

    //*** POST Request
    public function update(Request $request, $id)
    {
        //--- Validation Section
        // $rules = [
        //     'photo'      => 'mimes:jpeg,jpg,png,svg',
        // ];

        // $validator = Validator::make($request->all(), $rules);

        // if ($validator->fails()) {
        //     return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        // }
        //--- Validation Section Ends

        //--- Logic Section
        $data = OfferNotification::findOrFail($id);

        $input = $request->all();
        if ($file = $request->file('photo')) {
            $name = time() . str_replace(' ', '', $file->getClientOriginalName());
            $file->move('assets/images/offer', $name);
            if ($data->img != null) {
                if (file_exists(public_path() . '/assets/images/offer/' . $data->img)) {
                    unlink(public_path() . '/assets/images/offer/' . $data->img);
                }
            }
            $input['img'] = $name;
        }
        $input = [
            'title' => $request->title,
            'title_ar' => $request->title_ar,
            'description' => $request->details,
            'description_ar' => $request->details_ar,
            'product_id' => $request->product_id,
            'percent' => $request->percent,
            'end_at' => $request->end_at,
            'start_at' => $request->start_at,
            'new_price' => $request->new_price,
            'img' =>  $name ?? $data->img,

        ];
        $data->update($input);
        //--- Logic Section Ends

        //--- Redirect Section
        $msg = 'Data Updated Successfully.' . '<a href="' . route("admin-offer-index") . '">View Offers Lists</a>';
        return response()->json($msg);
        //--- Redirect Section Ends
    }

    //*** GET Request Delete
    public function destroy($id)
    {
        $data = OfferNotification::findOrFail($id);
        //If Photo Doesn't Exist
        if ($data->img == null) {
            $data->delete();
            //--- Redirect Section
            $msg = 'Data Deleted Successfully.';
            return response()->json($msg);
            //--- Redirect Section Ends
        }
        //If Photo Exist
        if (file_exists(public_path() . '/assets/images/offer/' . $data->img)) {
            unlink(public_path() . '/assets/images/offer/' . $data->img);
        }
        $data->delete();
        //--- Redirect Section
        $msg = 'Data Deleted Successfully.';
        return response()->json($msg);
        //--- Redirect Section Ends
    }

    public function send($id)
    {
        $offer = OfferNotification::findOrFail($id);
        $mailView = new MailView($offer);
        $body = $mailView->view();
        $gs = Generalsetting::findOrFail(1);

        $email = EmailTemplate::where('id', 1)->first();

        // $headers = "From: " . $gs->from_name . "<" . $gs->from_email . ">";
        $headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-type: text/html; charset=iso-8859-1';
        $user = "essamdalal7@gmail.com";
        $email_subject = "New Offer Notification";

        try {
            mail($user, $email_subject, $body, implode("\r\n", $headers));
        } catch (\Throwable $th) {
            throw $th;
        }
        $msg =  "Offer notification sent successfully.";
        return response()->json($msg);
    }
}
