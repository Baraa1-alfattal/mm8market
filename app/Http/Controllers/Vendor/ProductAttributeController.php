<?php

namespace App\Http\Controllers\Vendor;

use App\Models\Attribute;
use App\Models\Product;
use App\Models\Currency;
use App\Models\ProductAttribute;
use App\Models\ProductMainAttribute;
use App\Models\ProductOption;
use App\Models\Gallery;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Validator;
use Image;

class ProductAttributeController extends Controller
{
    
  
    public $currentIndex = 0;
    public $currentIndex2 = 0;
    public $new_array = [];
    public $sort_array = [];
    public $max_sort_count = 0;
    public function __construct()
    {
        $this->middleware('auth:web');
    }

    public function view(Request $request)
    {
        
        $category_id = $request->get('category_id');
        $sub_category_id = $request->get('sub_category_id');
        $child_category_id = $request->get('child_category_id');
        $product_id = $request->get('product_id');
        //get category
        $categoryAttr = Attribute::where('attributable_id', '=', $category_id)
            ->where('attributable_type', '=', 'App\Models\Category')
            ->get();

        //get sub category
        $subCategoryAttr = Attribute::where('attributable_id', '=', $sub_category_id)
            ->where('attributable_type', '=', 'App\Models\Subcategory')
            ->get();

        //get child category
        $childCategoryAttr = Attribute::where('attributable_id', '=', $child_category_id)
            ->where('attributable_type', '=', 'App\Models\Childcategory')
            ->get();
        //product
        $product = Product::find($product_id);
        
        $template = (string)view('vendor.product.edit.attribute_content', compact('categoryAttr', 'subCategoryAttr', 'childCategoryAttr', 'product'));
        return response()->json([
            'template' => $template
        ]);
    }
    public function generateArray($arr)
    {
        $result = [];
        $cnt = 0;
        if (is_array($arr)) {
            foreach ($arr as $key => $value) {
                if (!is_array($value) && $key != 'id') {
                    $cnt++;
                    $this->currentIndex2++;
                    $this->flag = false;
                    $result[$key][] = $value;
                    if (array_key_exists($this->currentIndex - 1, $this->new_array) && $this->currentIndex - 1 != 0)
                        $this->currentIndex--;
                    $this->new_array[$this->currentIndex][$this->currentIndex2] = $value;
                }
                $this->generateArray($value);
            }
        } else {
            return $arr;
        }
        $this->currentIndex++;
        return $result;
    }
    /*public function getProductAttribute(){
        $this->max_sort_count = 2;
        $this->genrate([1,2,3],0);
        dd($this->sort_array);

    }
    public function genrate($array,$first_index){
        $temp = "";
        for($i = 0;$i<count($array);$i++){
            if($i==$first_index){
                $temp.=$array[$first_index]."-";
            }else{
                $temp.=$array[$i]."-";
            }
        }
        if(isset($array[$first_index])) {
            $this->sort_array[$array[$first_index]][] = $temp;
            if(count($this->sort_array[$array[$first_index]])!=$this->max_sort_count){
                $this->genrate($array,$first_index );
            }else{
                $this->genrate($array,$first_index+1);
            }
        }
        if(count($this->sort_array) == count($array)){
            return $this->sort_array;
        }
    }*/
    public function getProductAttribute(Request $request)
    {
        $data = $request->get('data');
        $result = [];
        array_multisort(array_map('count', $data), SORT_DESC, $data);
        if (count($data) == 1) {
            $result = $this->one($data);
        }
        if (count($data) == 2) {
            $result = $this->two($data);
        }
        if (count($data) == 3) {
            $result = $this->three($data);
        }
        if (count($data) == 4) {
            $result = $this->four($data);
        }
        if (count($data) == 5) {
            $result = $this->five($data);
        }
        if (count($data) == 6) {
            $result = $this->six($data);
        }
        if (count($data) == 7) {
            $result = $this->seven($data);
        }
        if (count($data) == 8) {
            $result = $this->eight($data);
        }
        // $result = $this->dynamic($data);
        
        // Update Gallery based on conditions
    foreach ($data as $nestedArray) {
        foreach ($nestedArray as $datum) {
            if ($datum['image_id'] !== null) {
                Gallery::where('id', $datum['image_id'])
                    ->update(['color_atterbute_id' => $datum['id']]);
            }
        }
    }
        return response()->json([
            'result' => $this->process_result($result)
        ]);
    }
    function process_result($result)
    {
        $product_id = $_POST['product_id'];
        $product = Product::find($product_id);
        $final = [];
        foreach ($result as $item) {
            $push_array = [];
            //push id
            foreach ($item['data'] as $index => $datum) {
                array_push($push_array, $datum['id']);
            }
            //sort array
            sort($push_array);
            if (!empty($push_array)) {
                $temp = "";
                $temp_name = "";
                $temp_data = [];
                foreach ($push_array as $push) {
                    foreach ($item['data'] as $index => $datum) {
                        if ($push == $datum['id']) {
                            $temp .= $push . "-";
                            $temp_name .= $datum['name'] . "-";
                            array_push($temp_data, $datum);
                            break;
                        }
                    }
                }
                if (!empty($temp)) {
                    $temp = rtrim($temp, '-');
                    $temp_name = rtrim($temp_name, '-');
                    //push to final
                    $price = 0;
                    $qty = 0;
                    $is_default = 0;
                    $id = 0;
                    if (!empty($product->productAttributes)) {
                        foreach ($product->productAttributes as $attribute) {
                            if (!empty($attribute->attribute)) {
                                $json = json_decode($attribute->attribute);
                                if (!empty($json)) {
                                    $temp_id = "";
                                    foreach ($json as $json_item) {
                                        $temp_id .= $json_item->id . "-";
                                    }
                                    $temp_id = rtrim($temp_id, '-');
                                    if ($temp_id == $temp) {
                                        $price = $attribute->price;
                                        $qty = $attribute->qty;
                                        $is_default = $attribute->is_default;
                                        $id = $attribute->id;
                                        break;
                                    }
                                }
                            }
                        }
                    }
                    $final[] = [
                        'combine_id' => $temp,
                        'name' => $temp_name,
                        'data' => $temp_data,
                        'price' => $price,
                        'qty' => $qty,
                        'id' => $id,
                        'is_default' => $is_default
                    ];
                }
            }
        }
        return $final;
    }
    function one($data)
    {
        $product_id = $_POST['product_id'];
        $product = Product::find($product_id);
        $price = 0;
        $qty = 0;
        $is_default = 0;
        $id = 0;
        $combine_id = "";

        $result = [];
        $first = $data[0];
        foreach ($first as $one_index => $one_value) {
            $name = $one_value['name'];
            $combine_id = $one_value['id'];
            //check id
            $all_id = $one_value['id'];
            if (!empty($product->productAttributes)) {
                foreach ($product->productAttributes as $attribute) {
                    if (!empty($attribute->attribute)) {
                        $json = json_decode($attribute->attribute);
                        if (!empty($json)) {
                            $temp_id = "";
                            foreach ($json as $json_item) {
                                $temp_id .= $json_item->id . "-";
                            }
                            $temp_id = rtrim($temp_id, '-');
                            /*if($temp_id==$all_id){
                                $price = $attribute->price;
                                $qty = $attribute->qty;
                                $is_default = $attribute->is_default;
                                $id = $attribute->id;
                                break;
                            }*/
                        }
                    }
                }
            }

            $temp = [];
            $temp[] = [
                'id' => $one_value['id'],
                'name' => $name,
                'color' => $one_value['color']
            ];
            $push = [
                'combine_id' => $combine_id,
                'name' => $name,
                'data' => $temp,
                'price' => $price,
                'qty' => $qty,
                'id' => $id,
                'is_default' => $is_default
            ];
            //reset values
            $price = 0;
            $qty = 0;
            $is_default = 0;
            $id = 0;
            array_push($result, $push);
        }
        return $result;
    }
    function two($data)
    {
        //dd($data);
        $product_id = $_POST['product_id'];
        $product = Product::find($product_id);
        $price = 0;
        $qty = 0;
        $is_default = 0;
        $id = 0;
        $combine_id = "";

        $result = [];
        $first = $data[0];
        $second = $data[1];
        foreach ($first as $one_index => $one_value) {
            foreach ($second as $second_index => $second_value) {
                $name = $one_value['name'] . "-" . $second_value['name'];
                $combine_id = $one_value['id'] . "-" . $second_value['id'];
                //check id
                /*$all_id = $one_value['id']."-".$second_value['id'];
                $all_id_two = $second_value['id']."-".$one_value['id'];;*/
                if (!empty($product->productAttributes)) {
                    foreach ($product->productAttributes as $attribute) {
                        if (!empty($attribute->attribute)) {
                            $json = json_decode($attribute->attribute);
                            if (!empty($json)) {
                                $temp_id = "";
                                foreach ($json as $json_item) {
                                    $temp_id .= $json_item->id . "-";
                                }
                                $temp_id = rtrim($temp_id, '-');
                                /*if($temp_id==$all_id || $temp_id==$all_id_two){
                                    $price = $attribute->price;
                                    $qty = $attribute->qty;
                                    $is_default = $attribute->is_default;
                                    $id = $attribute->id;
                                    break;
                                }*/
                            }
                        }
                    }
                }

                $temp = [];
                $temp[] = [
                    'id' => $one_value['id'],
                    'name' => $one_value['name'],
                    'color' => $one_value['color']
                ];
                $temp[] = [
                    'id' => $second_value['id'],
                    'name' => $second_value['name'],
                    'color' => $second_value['color']
                ];
                $push = [
                    'combine_id' => $combine_id,
                    'name' => $name,
                    'data' => $temp,
                    'price' => $price,
                    'qty' => $qty,
                    'id' => $id,
                    'is_default' => $is_default
                ];
                //reset values
                $price = 0;
                $qty = 0;
                $is_default = 0;
                $id = 0;
                array_push($result, $push);
            }
        }
        return $result;
    }
    function three($data)
    {

        $product_id = $_POST['product_id'];
        $product = Product::find($product_id);
        $price = 0;
        $qty = 0;
        $is_default = 0;
        $id = 0;
        $combine_id = "";

        $result = [];
        $first = $data[0];
        $second = $data[1];
        $third = $data[2];

        foreach ($first as $one_index => $one_value) {
            foreach ($second as $second_index => $second_value) {
                foreach ($third as $third_index => $third_value) {
                    $name = $one_value['name'] . "-" . $second_value['name'] . "-" . $third_value['name'];
                    $combine_id = $one_value['id'] . "-" . $second_value['id'] . "-" . $third_value['id'];
                    //check id
                    $all_id_1 = $one_value['id'] . "-" . $second_value['id'] . "-" . $third_value['id'];
                    $all_id_2 = $one_value['id'] . "-" . $third_value['id'] . "-" . $second_value['id'];
                    $all_id_3 = $second_value['id'] . "-" . $one_value['id'] . "-" . $third_value['id'];
                    $all_id_4 = $second_value['id'] . "-" . $third_value['id'] . "-" . $one_value['id'];
                    $all_id_5 = $third_value['id'] . "-" . $one_value['id'] . "-" . $second_value['id'];
                    $all_id_6 = $third_value['id'] . "-" . $second_value['id'] . "-" . $one_value['id'];


                    if (!empty($product->productAttributes)) {
                        foreach ($product->productAttributes as $attribute) {
                            if (!empty($attribute->attribute)) {
                                $json = json_decode($attribute->attribute);
                                if (!empty($json)) {
                                    $temp_id = "";
                                    foreach ($json as $json_item) {
                                        $temp_id .= $json_item->id . "-";
                                    }
                                    $temp_id = rtrim($temp_id, '-');
                                    /*if(
                                        $temp_id==$all_id_1 ||
                                        $temp_id==$all_id_2 ||
                                        $temp_id==$all_id_3 ||
                                        $temp_id==$all_id_4 ||
                                        $temp_id==$all_id_5 ||
                                        $temp_id==$all_id_6
                                    ){
                                        $price = $attribute->price;
                                        $qty = $attribute->qty;
                                        $is_default = $attribute->is_default;
                                        $id = $attribute->id;
                                        break;
                                    }*/
                                }
                            }
                        }
                    }

                    $temp = [];
                    $temp[] = [
                        'id' => $one_value['id'],
                        'name' => $one_value['name'],
                        'color' => $one_value['color']
                    ];
                    $temp[] = [
                        'id' => $second_value['id'],
                        'name' => $second_value['name'],
                        'color' => $second_value['color']
                    ];
                    $temp[] = [
                        'id' => $third_value['id'],
                        'name' => $third_value['name'],
                        'color' => $third_value['color']
                    ];
                    $push = [
                        'combine_id' => $combine_id,
                        'name' => $name,
                        'data' => $temp,
                        'price' => $price,
                        'qty' => $qty,
                        'id' => $id,
                        'is_default' => $is_default
                    ];
                    //reset values
                    $price = 0;
                    $qty = 0;
                    $is_default = 0;
                    $id = 0;
                    array_push($result, $push);
                }
            }
        }
        return $result;
    }
    function four($data)
    {
        $product_id = $_POST['product_id'];
        $product = Product::find($product_id);
        $price = 0;
        $qty = 0;
        $is_default = 0;
        $id = 0;
        $combine_id = "";

        $result = [];
        $first = $data[0];
        $second = $data[1];
        $third = $data[2];
        $fourth = $data[3];
        foreach ($first as $one_index => $one_value) {
            foreach ($second as $second_index => $second_value) {
                foreach ($third as $third_index => $third_value) {
                    foreach ($fourth as $fourth_index => $fourth_value) {
                        $name = $one_value['name'] . "-" . $second_value['name'] . "-" . $third_value['name'] . "-" . $fourth_value['name'];
                        $combine_id = $one_value['id'] . "-" . $second_value['id'] . "-" . $third_value['id'] . "-" . $fourth_value['id'];
                        //check id
                        /*$all_id_1 = $one_value['id']."-".$second_value['id']."-".$third_value['id']."-".$fourth_value['name'];
                        $all_id_2 = $one_value['id']."-".$second_value['id']."-".$fourth_value['id']."-".$third_value['name'];
                        $all_id_3 = $one_value['id']."-".$third_value['id']."-".$second_value['id']."-".$fourth_value['name'];
                        $all_id_3 = $one_value['id']."-".$third_value['id']."-".$fourth_value['id']."-".$second_value['name'];*/
                        if (!empty($product->productAttributes)) {
                            foreach ($product->productAttributes as $attribute) {
                                if (!empty($attribute->attribute)) {
                                    $json = json_decode($attribute->attribute);
                                    if (!empty($json)) {
                                        $temp_id = "";
                                        foreach ($json as $json_item) {
                                            $temp_id .= $json_item->id . "-";
                                        }
                                        $temp_id = rtrim($temp_id, '-');
                                        /*if($temp_id==$all_id){
                                            $price = $attribute->price;
                                            $qty = $attribute->qty;
                                            $is_default = $attribute->is_default;
                                            $id = $attribute->id;
                                            break;
                                        }*/
                                    }
                                }
                            }
                        }

                        $temp = [];
                        $temp[] = [
                            'id' => $one_value['id'],
                            'name' => $one_value['name'],
                            'color' => $one_value['color']
                        ];
                        $temp[] = [
                            'id' => $second_value['id'],
                            'name' => $second_value['name'],
                            'color' => $second_value['color']
                        ];
                        $temp[] = [
                            'id' => $third_value['id'],
                            'name' => $third_value['name'],
                            'color' => $third_value['color']
                        ];
                        $temp[] = [
                            'id' => $fourth_value['id'],
                            'name' => $fourth_value['name'],
                            'color' => $fourth_value['color']
                        ];
                        $push = [
                            'combine_id' => $combine_id,
                            'name' => $name,
                            'data' => $temp,
                            'price' => $price,
                            'qty' => $qty,
                            'id' => $id,
                            'is_default' => $is_default
                        ];
                        //reset values
                        $price = 0;
                        $qty = 0;
                        $is_default = 0;
                        $id = 0;
                        array_push($result, $push);
                    }
                }
            }
        }
        return $result;
    }
    function five($data)
    {
        $product_id = $_POST['product_id'];
        $product = Product::find($product_id);
        $price = 0;
        $qty = 0;
        $is_default = 0;
        $id = 0;
        $combine_id = "";


        $result = [];
        $first = $data[0];
        $second = $data[1];
        $third = $data[2];
        $fourth = $data[3];
        $five = $data[4];
        foreach ($first as $one_index => $one_value) {
            foreach ($second as $second_index => $second_value) {
                foreach ($third as $third_index => $third_value) {
                    foreach ($fourth as $fourth_index => $fourth_value) {
                        foreach ($five as $five_index => $five_value) {
                            $name = $one_value['name'] . "-" . $second_value['name'] . "-" . $third_value['name'] . "-" . $fourth_value['name'] . "-" . $five_value['name'];
                            $combine_id = $one_value['id'] . "-" . $second_value['id'] . "-" . $third_value['id'] . "-" . $fourth_value['id'] . "-" . $five_value['id'];

                            //check id
                            $all_id = $one_value['id'] . "-" . $second_value['id'] . "-" . $third_value['id'] . "-" . $fourth_value['name'] . "-" . $five_value['name'];
                            if (!empty($product->productAttributes)) {
                                foreach ($product->productAttributes as $attribute) {
                                    if (!empty($attribute->attribute)) {
                                        $json = json_decode($attribute->attribute);
                                        if (!empty($json)) {
                                            $temp_id = "";
                                            foreach ($json as $json_item) {
                                                $temp_id .= $json_item->id . "-";
                                            }
                                            $temp_id = rtrim($temp_id, '-');
                                            /*if($temp_id==$all_id){
                                                $price = $attribute->price;
                                                $qty = $attribute->qty;
                                                $is_default = $attribute->is_default;
                                                $id = $attribute->id;
                                                break;
                                            }*/
                                        }
                                    }
                                }
                            }

                            $temp = [];
                            $temp[] = [
                                'id' => $one_value['id'],
                                'name' => $one_value['name'],
                                'color' => $one_value['color']
                            ];
                            $temp[] = [
                                'id' => $second_value['id'],
                                'name' => $second_value['name'],
                                'color' => $second_value['color']
                            ];
                            $temp[] = [
                                'id' => $third_value['id'],
                                'name' => $third_value['name'],
                                'color' => $third_value['color']
                            ];
                            $temp[] = [
                                'id' => $fourth_value['id'],
                                'name' => $fourth_value['name'],
                                'color' => $fourth_value['color']
                            ];
                            $temp[] = [
                                'id' => $five_value['id'],
                                'name' => $five_value['name'],
                                'color' => $five_value['color']
                            ];
                            $push = [
                                'combine_id' => $combine_id,
                                'name' => $name,
                                'data' => $temp,
                                'price' => $price,
                                'qty' => $qty,
                                'id' => $id,
                                'is_default' => $is_default
                            ];
                            //reset values
                            $price = 0;
                            $qty = 0;
                            $is_default = 0;
                            $id = 0;
                            array_push($result, $push);
                        }
                    }
                }
            }
        }
        return $result;
    }

    function six($data)
    {
        $product_id = $_POST['product_id'];
        $product = Product::find($product_id);
        $price = 0;
        $qty = 0;
        $is_default = 0;
        $id = 0;
        $combine_id = "";


        $result = [];
        $first = $data[0];
        $second = $data[1];
        $third = $data[2];
        $fourth = $data[3];
        $five = $data[4];
        $six = $data[5];
        foreach ($first as $one_index => $one_value) {
            foreach ($second as $second_index => $second_value) {
                foreach ($third as $third_index => $third_value) {
                    foreach ($fourth as $fourth_index => $fourth_value) {
                        foreach ($five as $five_index => $five_value) {
                            foreach ($six as $six_index => $six_value) {
                                $name = $one_value['name'] . "-" . $second_value['name'] . "-" . $third_value['name'] . "-" . $fourth_value['name'] . "-" . $five_value['name'] . "-" . $six_value['name'];
                                $combine_id = $one_value['id'] . "-" . $second_value['id'] . "-" . $third_value['id'] . "-" . $fourth_value['id'] . "-" . $five_value['id'] . "-" . $six_value['id'];

                                //check id
                                $all_id = $one_value['id'] . "-" . $second_value['id'] . "-" . $third_value['id'] . "-" . $fourth_value['name'] . "-" . $five_value['name'] . "-" . $six_value['name'];
                                if (!empty($product->productAttributes)) {
                                    foreach ($product->productAttributes as $attribute) {
                                        if (!empty($attribute->attribute)) {
                                            $json = json_decode($attribute->attribute);
                                            if (!empty($json)) {
                                                $temp_id = "";
                                                foreach ($json as $json_item) {
                                                    $temp_id .= $json_item->id . "-";
                                                }
                                                $temp_id = rtrim($temp_id, '-');
                                                /*if($temp_id==$all_id){
                                                $price = $attribute->price;
                                                $qty = $attribute->qty;
                                                $is_default = $attribute->is_default;
                                                $id = $attribute->id;
                                                break;
                                            }*/
                                            }
                                        }
                                    }
                                }

                                $temp = [];
                                $temp[] = [
                                    'id' => $one_value['id'],
                                    'name' => $one_value['name'],
                                    'color' => $one_value['color']
                                ];
                                $temp[] = [
                                    'id' => $second_value['id'],
                                    'name' => $second_value['name'],
                                    'color' => $second_value['color']
                                ];
                                $temp[] = [
                                    'id' => $third_value['id'],
                                    'name' => $third_value['name'],
                                    'color' => $third_value['color']
                                ];
                                $temp[] = [
                                    'id' => $fourth_value['id'],
                                    'name' => $fourth_value['name'],
                                    'color' => $fourth_value['color']
                                ];
                                $temp[] = [
                                    'id' => $five_value['id'],
                                    'name' => $five_value['name'],
                                    'color' => $five_value['color']
                                ];
                                $temp[] = [
                                    'id' => $six_value['id'],
                                    'name' => $six_value['name'],
                                    'color' => $six_value['color']
                                ];
                                $push = [
                                    'combine_id' => $combine_id,
                                    'name' => $name,
                                    'data' => $temp,
                                    'price' => $price,
                                    'qty' => $qty,
                                    'id' => $id,
                                    'is_default' => $is_default
                                ];
                                //reset values
                                $price = 0;
                                $qty = 0;
                                $is_default = 0;
                                $id = 0;
                                array_push($result, $push);
                            }
                        }
                    }
                }
            }
        }
        return $result;
    }

    function seven($data)
    {
        $product_id = $_POST['product_id'];
        $product = Product::find($product_id);
        $price = 0;
        $qty = 0;
        $is_default = 0;
        $id = 0;
        $combine_id = "";


        $result = [];
        $first = $data[0];
        $second = $data[1];
        $third = $data[2];
        $fourth = $data[3];
        $five = $data[4];
        $six = $data[5];
        $seven = $data[6];
        foreach ($first as $one_index => $one_value) {
            foreach ($second as $second_index => $second_value) {
                foreach ($third as $third_index => $third_value) {
                    foreach ($fourth as $fourth_index => $fourth_value) {
                        foreach ($five as $five_index => $five_value) {
                            foreach ($six as $six_index => $six_value) {
                                foreach ($seven as $seven_index => $seven_value) {
                                    $name = $one_value['name'] . "-" . $second_value['name'] . "-" . $third_value['name'] . "-" . $fourth_value['name'] . "-" . $five_value['name'] . "-" . $six_value['name'] . "-" . $seven_value['name'];
                                    $combine_id = $one_value['id'] . "-" . $second_value['id'] . "-" . $third_value['id'] . "-" . $fourth_value['id'] . "-" . $five_value['id'] . "-" . $six_value['id'] . "-" . $seven_value['id'];

                                    //check id
                                    $all_id = $one_value['id'] . "-" . $second_value['id'] . "-" . $third_value['id'] . "-" . $fourth_value['name'] . "-" . $five_value['name'] . "-" . $six_value['name'] . "-" . $seven_value['name'];
                                    if (!empty($product->productAttributes)) {
                                        foreach ($product->productAttributes as $attribute) {
                                            if (!empty($attribute->attribute)) {
                                                $json = json_decode($attribute->attribute);
                                                if (!empty($json)) {
                                                    $temp_id = "";
                                                    foreach ($json as $json_item) {
                                                        $temp_id .= $json_item->id . "-";
                                                    }
                                                    $temp_id = rtrim($temp_id, '-');
                                                }
                                            }
                                        }
                                    }

                                    $temp = [];
                                    $temp[] = [
                                        'id' => $one_value['id'],
                                        'name' => $one_value['name'],
                                        'color' => $one_value['color']
                                    ];
                                    $temp[] = [
                                        'id' => $second_value['id'],
                                        'name' => $second_value['name'],
                                        'color' => $second_value['color']
                                    ];
                                    $temp[] = [
                                        'id' => $third_value['id'],
                                        'name' => $third_value['name'],
                                        'color' => $third_value['color']
                                    ];
                                    $temp[] = [
                                        'id' => $fourth_value['id'],
                                        'name' => $fourth_value['name'],
                                        'color' => $fourth_value['color']
                                    ];
                                    $temp[] = [
                                        'id' => $five_value['id'],
                                        'name' => $five_value['name'],
                                        'color' => $five_value['color']
                                    ];
                                    $temp[] = [
                                        'id' => $six_value['id'],
                                        'name' => $six_value['name'],
                                        'color' => $six_value['color']
                                    ];
                                    $temp[] = [
                                        'id' => $seven_value['id'],
                                        'name' => $seven_value['name'],
                                        'color' => $seven_value['color']
                                    ];
                                    $push = [
                                        'combine_id' => $combine_id,
                                        'name' => $name,
                                        'data' => $temp,
                                        'price' => $price,
                                        'qty' => $qty,
                                        'id' => $id,
                                        'is_default' => $is_default
                                    ];
                                    //reset values
                                    $price = 0;
                                    $qty = 0;
                                    $is_default = 0;
                                    $id = 0;
                                    array_push($result, $push);
                                }
                            }
                        }
                    }
                }
            }
        }
        return $result;
    }

    function eight($data)
    {
        $product_id = $_POST['product_id'];
        $product = Product::find($product_id);
        $price = 0;
        $qty = 0;
        $is_default = 0;
        $id = 0;
        $combine_id = "";


        $result = [];
        $first = $data[0];
        $second = $data[1];
        $third = $data[2];
        $fourth = $data[3];
        $five = $data[4];
        $six = $data[5];
        $seven = $data[6];
        $eight = $data[7];
        foreach ($first as $one_index => $one_value) {
            foreach ($second as $second_index => $second_value) {
                foreach ($third as $third_index => $third_value) {
                    foreach ($fourth as $fourth_index => $fourth_value) {
                        foreach ($five as $five_index => $five_value) {
                            foreach ($six as $six_index => $six_value) {
                                foreach ($seven as $seven_index => $seven_value) {
                                    foreach ($eight as $eight_index => $eight_value) {
                                        $name = $one_value['name'] . "-" . $second_value['name'] . "-" . $third_value['name'] . "-" . $fourth_value['name'] . "-" . $five_value['name'] . "-" . $six_value['name'] . "-" . $seven_value['name'] . "-" . $eight_value['name'];
                                        $combine_id = $one_value['id'] . "-" . $second_value['id'] . "-" . $third_value['id'] . "-" . $fourth_value['id'] . "-" . $five_value['id'] . "-" . $six_value['id'] . "-" . $seven_value['id'] . "-" . $eight_value['id'];

                                        //check id
                                        $all_id = $one_value['id'] . "-" . $second_value['id'] . "-" . $third_value['id'] . "-" . $fourth_value['name'] . "-" . $five_value['name'] . "-" . $six_value['name'] . "-" . $seven_value['name'] . "-" . $eight_value['name'];
                                        if (!empty($product->productAttributes)) {
                                            foreach ($product->productAttributes as $attribute) {
                                                if (!empty($attribute->attribute)) {
                                                    $json = json_decode($attribute->attribute);
                                                    if (!empty($json)) {
                                                        $temp_id = "";
                                                        foreach ($json as $json_item) {
                                                            $temp_id .= $json_item->id . "-";
                                                        }
                                                        $temp_id = rtrim($temp_id, '-');
                                                    }
                                                }
                                            }
                                        }

                                        $temp = [];
                                        $temp[] = [
                                            'id' => $one_value['id'],
                                            'name' => $one_value['name'],
                                            'color' => $one_value['color']
                                        ];
                                        $temp[] = [
                                            'id' => $second_value['id'],
                                            'name' => $second_value['name'],
                                            'color' => $second_value['color']
                                        ];
                                        $temp[] = [
                                            'id' => $third_value['id'],
                                            'name' => $third_value['name'],
                                            'color' => $third_value['color']
                                        ];
                                        $temp[] = [
                                            'id' => $fourth_value['id'],
                                            'name' => $fourth_value['name'],
                                            'color' => $fourth_value['color']
                                        ];
                                        $temp[] = [
                                            'id' => $five_value['id'],
                                            'name' => $five_value['name'],
                                            'color' => $five_value['color']
                                        ];
                                        $temp[] = [
                                            'id' => $six_value['id'],
                                            'name' => $six_value['name'],
                                            'color' => $six_value['color']
                                        ];
                                        $temp[] = [
                                            'id' => $seven_value['id'],
                                            'name' => $seven_value['name'],
                                            'color' => $seven_value['color']
                                        ];
                                        $temp[] = [
                                            'id' => $eight_value['id'],
                                            'name' => $eight_value['name'],
                                            'color' => $eight_value['color']
                                        ];
                                        $push = [
                                            'combine_id' => $combine_id,
                                            'name' => $name,
                                            'data' => $temp,
                                            'price' => $price,
                                            'qty' => $qty,
                                            'id' => $id,
                                            'is_default' => $is_default
                                        ];
                                        //reset values
                                        $price = 0;
                                        $qty = 0;
                                        $is_default = 0;
                                        $id = 0;
                                        array_push($result, $push);
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        return $result;
    }

    function dynamic($data)
    {
        $product_id = $_POST['product_id'];
        $product = Product::find($product_id);
        $price = 0;
        $qty = 0;
        $is_default = 0;
        $id = 0;
        $combineIdArr = [];
        $combineNameArr = [];
        $result = [];
        $temp = [];
        foreach ($data as $item) {
            foreach ($item as $item1) {
                $combineIdArr[] = $item1["id"];
                $combineNameArr[] = $item1["name"];
                if (!empty($product->productAttributes)) {
                    foreach ($product->productAttributes as $attribute) {
                        if (!empty($attribute->attribute)) {
                            $json = json_decode($attribute->attribute);
                            if (!empty($json)) {
                                $temp_id = "";
                                foreach ($json as $json_item) {
                                    $temp_id .= $json_item->id . "-";
                                }
                                $temp_id = rtrim($temp_id, '-');
                            }
                        }
                    }
                }
                $temp[] = [
                    'id' => $item1['id'],
                    'name' => $item1['name'],
                    'color' => $item1['color']
                ];
                //reset values
                $price = 0;
                $qty = 0;
                $is_default = 0;
                $id = 0;
            }
        }
        $result[] = [
            'combine_id' => implode("-", $combineIdArr),
            'name' => implode("-", $combineNameArr),
            'data' => $temp,
            'price' => $price,
            'qty' => $qty,
            'id' => $id,
            'is_default' => $is_default
        ];
        return $result;
    }
    /* saveProductAttr */
    function saveProductAttr(Request $request)
    {
   
        $sign = Currency::where('is_default', '=', 1)->first();
        $all = $request->all();
        $data = $request->get('data');
        $group_id = $request->get('group_id');
        $productOptions = [];
       $maxProductId = Product::max('id');


       $newProductId = $maxProductId + 1;
        ProductMainAttribute::where('product_id', '=',  $newProductId)->delete();
        ProductOption::where('product_id', '=',  $newProductId)->delete();
        
        $inserted_id = [];
        $productQty = Product::where('id' ,  $newProductId)->first();
        // $productQty->update([
        //     'stock' => null,
        // ]);
        if (isset($data) && !empty($data)) {
            
            foreach ($data as $index => $value) {
                //is default
                $is_default = 0;
                if ($request->get('is_default') == $index) {
                    $is_default = 1;
                   
                }
                if (!empty($value)) {
               
                    $value = json_decode($value, true);
                    if (is_array($value)) {
                             
                        foreach ($value as $value_index => $value_row) {
                         
                            $value[$value_index]['is_default'] = $is_default;
                            //push to options
                            if (!in_array($value_row['id'], $productOptions)) {
                                   
                                array_push($productOptions, $value_row['id']);
                                //  dd('1',$value_row['id'],$productOptions);
                            }
                        }
                    }
                   
                    $value = json_encode($value);
                  
                }

                //check if insert or delete
                $option_id = $all['id'][$index];
                   
                if ($option_id == 0) {
                    $ProductAttribute = new ProductAttribute();
                    $ProductAttribute->name = $all['name'][$index];
                   
                    $ProductAttribute->product_id =  $newProductId;
                    if ($ProductAttribute === 'undefined') {
    $ProductAttribute = 0; // Set product_id to 0 if it's 'undefined'
}
                    $product_id =  $newProductId;
if ($product_id === 'undefined') {
    $product_id = 0; // Set product_id to 0 if it's 'undefined'
}
                    
                    $ProductAttribute->attribute = $value;
                    $ProductAttribute->qty = $all['qty'][$index];
                    //  dd('1', $request->get('product_id'));
                    $ProductAttribute->price = $all['price'][$index] / $sign->value;
                    $ProductAttribute->is_default = $is_default;
                    $ProductAttribute->save();
                    
                    $productQty = Product::where('id' ,  $newProductId)->first();
                    // if($productQty->stock == null){
                    //     $productQty->update([
                    //         'stock' => $all['qty'][$index],
                    //     ]);
                    // }else{
                    //     $productQty->update([
                    //         'stock' => $all['qty'][$index] + $productQty->stock,
                    //     ]);
                    // }
                    array_push($inserted_id, $ProductAttribute->id);
                } else {
                      dd('12');
                    $ProductAttribute = ProductAttribute::find($option_id);
                    if (!empty($ProductAttribute)) {
                        $ProductAttribute->name = $all['name'][$index];
                        $ProductAttribute->product_id =  $newProductId;
                        $ProductAttribute->attribute = $value;
                        $ProductAttribute->qty = $all['qty'][$index];
                        $ProductAttribute->price = $all['price'][$index] / $sign->value;
                        $ProductAttribute->is_default = $is_default;
                        $ProductAttribute->save();
                        $productQty = Product::where('id' ,  $newProductId)->first();
                        // if($productQty->stock == null){
                        //     $productQty->update([
                        //         'stock' => $all['qty'][$index],
                        //     ]);
                        // }else{
                        //     $productQty->update([
                        //         'stock' => $all['qty'][$index] + $productQty->stock,
                        //     ]);
                        // }
                        array_push($inserted_id, $option_id);
                    }
                }
            }
            //push
             
            if (isset($group_id) && !empty($group_id)) {
                foreach ($group_id as $index => $item) {
                    ProductMainAttribute::create([
                        'product_id' =>  $newProductId,
                        'attribute_id' => $item
                    ]);
                }
            }
        }

        //check inserted id
        if (!empty($inserted_id)) {
            DB::table('products_options_attributes')
                ->where('product_id', '=',  $newProductId)
                ->whereNotIn('id', $inserted_id)->delete();
        } else {
            DB::table('products_options_attributes')
                ->where('product_id', '=',  $newProductId)
                ->delete();
        }

        //product options
        if (!empty($productOptions)) {
            foreach ($productOptions as $option) {
                ProductOption::insert([
                    'product_id' =>  $newProductId,
                    'option_id' => $option
                ]);
            }
        }

        return response()->json([]);
    }

    function xx()
    {
        if (!empty($data)) {
            $count = 0;
            $first_row = [];
            $max_count = 0;
            $total = 1;
            foreach ($data as $index => $value) {
                if (count($value) > $max_count) {
                    $max_count = count($value);
                }
            }
            //reset data
            //array_multisort(array_map('count', $data), SORT_DESC, $data);
            foreach ($data as $index => $datum) {
                if ($count != 0) {
                    break;
                }
                $first_row = $datum;
                unset($data[$index]);
                $count++;
            }
            $result = $data;
            foreach ($first_row as $index => $value) {
                $name = $value['name'] . ' , ';
                foreach ($data as $data_index => $data_value) {
                    foreach ($data_value as $last_index => $last_value) {
                        if (count($data_value) > 1) {
                        } else {
                            $name .= $last_value['name'] . ' , ';
                            unset($data_value[$last_index]);
                        }
                    }
                }
                echo $name . '<br>';
            }
        }
    }
}
