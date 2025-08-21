<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Generalsetting;
use App\Models\Pagesetting;
use Artisan;
use Exception;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Validator;

class GeneralSettingController extends Controller
{

    protected $rules =
    [
        'logo' => 'mimes:jpeg,jpg,png,svg',
        'favicon' => 'mimes:jpeg,jpg,png,svg',
        'loader' => 'mimes:gif',
        'admin_loader' => 'mimes:gif',
        'affilate_banner' => 'mimes:jpeg,jpg,png,svg',
        'error_banner' => 'mimes:jpeg,jpg,png,svg',
        'popup_background' => 'mimes:jpeg,jpg,png,svg',
        'invoice_logo' => 'mimes:jpeg,jpg,png,svg',
        'user_image' => 'mimes:jpeg,jpg,png,svg',
        'footer_logo' => 'mimes:jpeg,jpg,png,svg',
        // 'header_phone' => 'string|numeric',
    ];

    public function __construct()
    {
        $this->middleware('auth:admin');
    }


    private function setEnv($key, $value, $prev)
    {
        file_put_contents(app()->environmentFilePath(), str_replace(
            $key . '=' . $prev,
            $key . '=' . $value,
            file_get_contents(app()->environmentFilePath())
        ));
    }

    // Genereal Settings All post requests will be done in this method
    public function generalupdate(Request $request)
    {
        //--- Validation Section
        $validator = Validator::make($request->all(), $this->rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        //--- Logic Section
        else {
            // dd($request);
            $input = $request->all();
            $data = Generalsetting::findOrFail(1);
            if ($file = $request->file('logo')) {
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $data->upload($name, $file, $data->logo);
                $input['logo'] = $name;
            }
            if ($file = $request->file('favicon')) {
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $data->upload($name, $file, $data->favicon);
                $input['favicon'] = $name;
            }
            if ($file = $request->file('loader')) {
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $data->upload($name, $file, $data->loader);
                $input['loader'] = $name;
            }
            if ($file = $request->file('admin_loader')) {
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $data->upload($name, $file, $data->admin_loader);
                $input['admin_loader'] = $name;
            }
            if ($file = $request->file('affilate_banner')) {
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $data->upload($name, $file, $data->affilate_banner);
                $input['affilate_banner'] = $name;
            }
            if ($file = $request->file('error_banner')) {
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $data->upload($name, $file, $data->error_banner);
                $input['error_banner'] = $name;
            }
            if ($file = $request->file('popup_background')) {
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $data->upload($name, $file, $data->popup_background);
                $input['popup_background'] = $name;
            }
            if ($file = $request->file('invoice_logo')) {
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $data->upload($name, $file, $data->invoice_logo);
                $input['invoice_logo'] = $name;
            }
            if ($file = $request->file('user_image')) {
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $data->upload($name, $file, $data->user_image);
                $input['user_image'] = $name;
            }

            if ($file = $request->file('footer_logo')) {
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $data->upload($name, $file, $data->footer_logo);
                $input['footer_logo'] = $name;
            }
            
            if ($request->input('header_phone')) {
                $input['header_phone'] = $request->input('header_phone');
            }
            
            $data->update($input);
            //--- Logic Section Ends
            cache()->forget('generalsettings');

            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');

            //--- Redirect Section
            $msg = 'Data Updated Successfully.';
            return response()->json($msg);
            //--- Redirect Section Ends
        }
    }
public function updateshipping(Request $request)
{
    // Validation rules
    $rules = [
        'tax' => 'required|string|max:255',
        'tax_ar' => 'required|string|max:255',
        'earn' => 'required|string|max:255',
        'earn_ar' => 'required|string|max:255',
    ];

    //--- Validation Section
    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
    }
    //--- Validation Section Ends

    //--- Logic Section
    else {
        // Insert or update the data in the taxs table
        DB::table('taxs')->updateOrInsert(
            ['id' => 1], // Assuming you're updating the first row or you can modify based on your requirement
            [
                'taxs' => $request->input('tax'),
                'taxs_ar' => $request->input('tax_ar'),
                'earn' => $request->input('earn'),
                'earn_ar' => $request->input('earn_ar'),
                // 'updated_at' => now(),
            ]
        );

       return response()->json(['success' => true, 'message' => 'Shipping details updated successfully.']);
    }
}
    public function generalupdatepayment(Request $request)
    {
        //--- Validation Section
        $validator = Validator::make($request->all(), $this->rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        //--- Logic Section
        else {
            $input = $request->all();
            $curr = Currency::where('is_default', '=', 1)->first();
            $data = Generalsetting::findOrFail(1);
            $prev = $data->molly_key;

            if ($request->vendor_ship_info == "") {
                $input['vendor_ship_info'] = 0;
            }

            if ($request->instamojo_sandbox == "") {
                $input['instamojo_sandbox'] = 0;
            }

            if ($request->paypal_mode == "") {
                $input['paypal_mode'] = 'live';
            } else {
                $input['paypal_mode'] = 'sandbox';
            }

            if ($request->paytm_mode == "") {
                $input['paytm_mode'] = 'live';
            } else {
                $input['paytm_mode'] = 'sandbox';
            }
            $input['fixed_commission'] = $input['fixed_commission'] / $curr->value;
            $data->update($input);
            cache()->forget('generalsettings');

            $this->setEnv('MOLLIE_KEY', $data->molly_key, $prev);
            // Set Molly ENV
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
            //--- Logic Section Ends

            //--- Redirect Section
            $msg = 'Data Updated Successfully.';
            return response()->json($msg);
            //--- Redirect Section Ends
        }
    }

    public function logo()
    {
        return view('admin.generalsetting.logo');
    }

    public function userimage()
    {
        return view('admin.generalsetting.user_image');
    }

    public function fav()
    {
        return view('admin.generalsetting.favicon');
    }

    public function load()
    {
        return view('admin.generalsetting.loader');
    }

    public function contents()
    {
        return view('admin.generalsetting.websitecontent');
    }

    public function header()
    {
        return view('admin.generalsetting.header');
    }

    public function shipping()
    {
        
        $taxs = DB::table('taxs')->first();
        // dd( $taxs);
        return view('admin.generalsetting.shipping', compact('taxs'));
    }
    public function footer()
    {
        return view('admin.generalsetting.footer');
    }

    public function paymentsinfo()
    {
        $curr = Currency::where('is_default', '=', 1)->first();
        return view('admin.generalsetting.paymentsinfo', compact('curr'));
    }

    public function affilate()
    {
        return view('admin.generalsetting.affilate');
    }

    public function errorbanner()
    {
        return view('admin.generalsetting.error_banner');
    }

    public function popup()
    {
        return view('admin.generalsetting.popup');
    }

    public function maintain()
    {
        return view('admin.generalsetting.maintain');
    }

    public function ispopup($status)
    {

        $data = Generalsetting::findOrFail(1);
        $data->is_popup = $status;
        $data->update();
        cache()->forget('generalsettings');
    }


    public function mship($status)
    {

        $data = Generalsetting::findOrFail(1);
        $data->multiple_shipping = $status;
        $data->update();
        cache()->forget('generalsettings');
    }


    public function mpackage($status)
    {

        $data = Generalsetting::findOrFail(1);
        $data->multiple_packaging = $status;
        $data->update();
        cache()->forget('generalsettings');
    }


    public function paypal($status)
    {

        $data = Generalsetting::findOrFail(1);
        $data->paypal_check = $status;
        $data->update();
        cache()->forget('generalsettings');
    }


    public function instamojo($status)
    {

        $data = Generalsetting::findOrFail(1);
        $data->is_instamojo = $status;
        $data->update();
        cache()->forget('generalsettings');
    }


    public function paystack($status)
    {

        $data = Generalsetting::findOrFail(1);
        $data->is_paystack = $status;
        $data->update();
        cache()->forget('generalsettings');
    }


    public function paytm($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_paytm = $status;
        $data->update();
        cache()->forget('generalsettings');
    }


    public function molly($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_molly = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function razor($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_razorpay = $status;
        $data->update();
        cache()->forget('generalsettings');
    }


    public function stripe($status)
    {

        $data = Generalsetting::findOrFail(1);
        $data->stripe_check = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function guest($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->guest_checkout = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function isemailverify($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_verification_email = $status;
        $data->update();
        cache()->forget('generalsettings');
    }


    public function cod($status)
    {

        $data = Generalsetting::findOrFail(1);
        $data->cod_check = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function comment($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_comment = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function isaffilate($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_affilate = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function issmtp($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_smtp = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function talkto($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_talkto = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function issubscribe($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_subscribe = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function isloader($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_loader = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function stock($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->show_stock = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function ishome($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_home = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function isadminloader($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_admin_loader = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function isdisqus($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_disqus = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function iscontact($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_contact = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function isfaq($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_faq = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function language($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_language = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function currency($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_currency = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function regvendor($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->reg_vendor = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function iscapcha($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_capcha = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function isreport($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_report = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function issecure($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_secure = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function pnrts($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->not_ready_to_ship = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function ismaintain($status)
    {
        $data = Generalsetting::findOrFail(1);
        $data->is_maintain = $status;
        $data->update();
        cache()->forget('generalsettings');
    }

    public function shippingCountries(Request $request)
    {
        if (request()->isMethod('post')) {

            //--- Validation Section
            $validator = Validator::make($request->all(), ['shipping_countries' => 'required']);

            if ($validator->fails()) {
                return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
            }
            //--- Validation Section Ends

            $data = $request->shipping_countries;
            $json_data = json_encode($data);
            Generalsetting::where('id', 1)->update([
                'shipping_countries' => $json_data
            ]);

            //--- Redirect Section
            $msg = 'Data Updated Successfully.';
            return response()->json($msg);
            //--- Redirect Section Ends
        }
        return view('admin.generalsetting.shipping-countries');
    }

    public function videoLink(Request $request)
    {

        if (request()->isMethod('post')) {

            $validator = Validator::make($request->all(), ['video_link' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!preg_match('/(youtube.com|youtu.be)\/(watch)?(\?v=)?(\S+)?/', $value)) {
                        $fail(trans("auth.video_link"));
                    }
                },
            ],]);

            if ($validator->fails()) {
                return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
            }
            //--- Validation Section Ends

            preg_match("/^(?:http(?:s)?:\/\/)?(?:www\.)?(?:m\.)?(?:youtu\.be\/|youtube\.com\/(?:(?:watch)?\?(?:.*&)?v(?:i)?=|(?:embed|v|vi|user|shorts)\/))([^\?&\"'>]+)/", $request->video_link, $matches);
            $youtubeLink = 'https://www.youtube.com/embed/' . $matches[1];
            Generalsetting::where('id', 1)->update([
                'video_link' => $youtubeLink
            ]);
            //--- Redirect Section
            $msg = 'Data Updated Successfully.';
            return response()->json($msg);
            //--- Redirect Section Ends
        }
        return view('admin.generalsetting.video-link');
    }

    public function SupportDetails(Request $request)
    {

        $data = Pagesetting::query()->select('support_phone', 'support_email')->first();

        if (request()->isMethod('post')) {

            $validator = Validator::make($request->all(), ['support_email' => ['required', 'email'], 'support_phone' => ['required', 'regex:/[0-9]{9}/']]);

            if ($validator->fails()) {
                return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
            }
            //--- Validation Section Ends

            Pagesetting::where('id', 1)->update([
                'support_phone' => $validator->validated()['support_phone'],
                'support_email' => $validator->validated()['support_email'],
            ]);

            //--- Redirect Section
            $msg = 'Data Updated Successfully.';
            return response()->json($msg);
            //--- Redirect Section Ends
        }
        return view('admin.generalsetting.support-detilas', compact('data'));
    }

    public function translateText(Request $request)
    {
        $client = new Client();
        $key = config("app.google_api_key");
        $languages = ["ar", "en", "fr", "tr", "zh"];
        $languages = array_diff($languages, [$request->from]);
        $languages = array_values($languages);
        $url = "https://translation.googleapis.com/language/translate/v2?key=$key&alt=json&source=" . $request->from;
        $header = [
            "Accept" => "Bearer $key",
            "Content-type" => "application/json",
            "Accept" => "application/json"
        ];
        try {
            $translatedText = [];
            foreach ($languages as $lang) {
                $result = $client->post($url, [
                    "headers" => $header,
                    "body" => json_encode([
                        "q" => $request->text,
                        "target" => $lang
                    ])
                ]);
                $data = json_decode($result->getBody()->getContents());
                array_push($translatedText, [
                    "lang" => $lang == "zh" ? "ch" : $lang,
                    "data" => $data->data->translations[0]->translatedText
                ]);
            }

            return response()->json(["data" => $translatedText], 200);
        } catch (Exception $e) {
            return response()->json(["error" => $e->getMessage()], 500);
        }
    }
}
