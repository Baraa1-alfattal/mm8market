<?php

namespace App\Http\Controllers\API\Front;

use App\Http\Controllers\Controller;
use App\Http\Resources\ItemsCartResource;
use App\Http\Resources\ProductGalleriesResource;
use App\Models\AttributeOption;
use App\Models\CartItem;
use App\Models\Currency;
use App\Models\Favourites;
use App\Models\Generalsetting;
use App\Models\MyCart;
use App\Models\Order;
use App\Models\PaymentGateway;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\CartItemAttribute;
use App\Models\Attribute;
use App\Models\ProductMainAttribute;
use App\Models\User;
use App\Models\UserAddresses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class CartController extends Controller
{
    function plus_minus(Request $request)
    {
        $cart = MyCart::where("id", $request->cart_id)->first();
        $product = Product::where('id', $request->product_id)->first();
        $cart_total = 0;
        //return $request->cart_item_id;
        $cart_item = CartItem::where('id', $request->cart_item_id)->where('product_id', $request->product_id)->first();
        // return $cart_item;
        if ($request->operation === '+') {
            // Increase quantity
            if ($cart_item) {
                $cart_item->increment('quantity', $request->quantity);
                $cart_total += $product->price * $request->quantity;

                // Update the total price considering the quantity change
                $cart_item->save();
            }
        } elseif ($request->operation === '-') {
            // Decrease quantity
            if ($cart_item && $cart_item->quantity > $request->quantity) {
                $cart_item->decrement('quantity', $request->quantity);
                $cart_total -= $product->price * $request->quantity;

                // Update the total price considering the quantity change
                $cart_item->save();
            } else {
                return response()->json(array('success' => false, "cart_id" => $cart->id, 'msg' => 'there is no more item .'));
            }
        }

        // Update the cart's total price
        $cart->total += $cart_total;
        $date = new \DateTime($cart->created_at);
        $cart->timestamp = $date->getTimestamp();
        $date = new \DateTime($cart->updated_at);
        $cart->timestamp_update = $date->getTimestamp();
        $cart->save();

        return response()->json(array('success' => true, "cart_id" => $cart->id, 'msg' => 'Your cart price and quantity edited successfully.'));
    }



    // function store(Request $request)
    // {
    //     /* @var User $user */
    //     $user = auth('user_api')->user();
    //     DB::beginTransaction();
    //     try {
    //         $cart = MyCart::where("user_id", $user->id)->first();
    //         if (!$cart) {
    //             $cart = new MyCart;
    //             $cart->user_id = $user->id;
    //             $cart->address_id = $request->has('address_id') ? $request->address_id : null; 
    //             $cart->currency = Currency::where('is_default', '=', 1)->first()->id;
    //             $cart->total = 0;
    //             $cart->save();
    //         }

    //         $cart_total = 0;

    //         $product = Product::where('id', $request->product_id)->first();

    //         // Create a new CartItem with attributes for the same product
    //         $newCartItem = new CartItem;
    //         $newCartItem->cart_id = $cart->id;
    //         $newCartItem->product_id = $product->id;
    //         $newCartItem->quantity = $request->quantity;
    //         $newCartItem->price = $product->price;
    //         $newCartItem->save();
    //         $cart_total += $newCartItem->price * $request->quantity;

    //         // Store attributes for the new cart item in cart_item_attributes
    //         if ($request->has('attributes')) {
    //             foreach ($request->attributes as $attribute) {
    //                 $cartItemAttribute = new CartItemAttribute;
    //                 $cartItemAttribute->cart_item_id = $newCartItem->id;
    //                 $cartItemAttribute->attribute_id = $attribute['attribute_id'];
    //                 $cartItemAttribute->attribute_value = $attribute['attribute_value'];
    //                 $cartItemAttribute->products_options_attributes_id = $attribute['attribute_item_id'];
    //                 $cartItemAttribute->save();
    //             }
    //         }

    //         // Update cart total
    //         MyCart::where('id', $cart->id)->update(['total' => $cart_total]);

    //         $cart->total += $cart_total;
    //         $date = new \DateTime($cart->created_at);
    //         $cart->timestamp = $date->getTimestamp();
    //         $date = new \DateTime($cart->updated_at);
    //         $cart->timestamp_update = $date->getTimestamp();
    //         $cart->save();
    //         $items = CartItem::where('cart_id', $cart->id)->get();

    //         DB::commit();

    //         return response()->json(array('success' => true, "cart_id" => $cart->id, 'msg' => 'Your cart added successfully.'));
    //     } catch (\Exception $exception) {
    //         DB::rollBack();
    //         return response()->json(array($exception->getMessage()));
    //     }
    // }


    public function store3(Request $request)
    {
        // ... (existing code)
        $user = auth('user_api')->user();
        DB::beginTransaction();
        try {
            $cart = MyCart::where("user_id", $user->id)->first();
            if (!$cart) {
                $cart = new MyCart;
                $cart->user_id = $user->id;
                $cart->address_id = $request->has('address_id') ? $request->address_id : null;
                $cart->currency = Currency::where('is_default', '=', 1)->first()->id;
                $cart->total = 0;
                $cart->save();
            }

            // Check if a similar cart item exists
            $cart_total = 0;
            $product = Product::where('id', $request->product_id)->first();

            // Check if a similar cart item exists
            $existingCartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->whereHas('attributes', function (Builder $query) use ($request) {
                    // Check if a CartItemAttribute with the given attributes exists
                    $query->where('attribute_id', $request->attributes->get('id'))
                        ->where('attribute_value', $request->attributes->get('attribute_value'))
                        ->where('products_options_attributes_id', $request->attributes->get('attribute_id'));
                })
                ->first();

            if ($existingCartItem) {
                // Update the quantity of the existing cart item
                $existingCartItem->quantity += $request->quantity;
                $existingCartItem->save();
                $cart_total += $existingCartItem->price * $request->quantity;
            } else {
                // Create a new CartItem with attributes for the same product
                $existingCartItem = new CartItem;
                $existingCartItem->cart_id = $cart->id;
                $existingCartItem->product_id = $product->id;
                $existingCartItem->quantity = $request->quantity;
                $existingCartItem->price = $product->price;
                // $newCartItem->attributes_hash = $this->getAttributesHash($request->attributes);
                $existingCartItem->save();
                $cart_total += $existingCartItem->price * $request->quantity;

                // Store attributes for the new cart item in cart_item_attributes
                // if ($request->has('attributes')) {
                //     foreach ($request->attributes as $attribute) {
                //         $cartItemAttribute = new CartItemAttribute;
                //         $cartItemAttribute->cart_item_id = $newCartItem->id;
                //         $cartItemAttribute->attribute_id = $attribute['id'];
                //         $cartItemAttribute->attribute_value = $attribute['attribute_value'];
                //         $cartItemAttribute->products_options_attributes_id = $attribute['attribute_id'];
                //         $cartItemAttribute->save();
                //     }
                // }


                if ($request->has('attributes')) {
                    $attributes = $request->get('attributes');

                    $uniqueAttributes = [];

                    foreach ($attributes as $attribute) {
                        $attribute = (object) $attribute;

                        // Use the attribute_id as the key in the associative array
                        // This will automatically remove duplicates
                        $uniqueAttributes[$attribute->attribute_id] = $attribute;
                    }

                    // Convert the associative array back to a sequential array
                    $uniqueAttributes = array_values($uniqueAttributes);


                    foreach ($uniqueAttributes  as $attribute) {
                        $attribute = (object)$attribute;
                        // var_dump($attribute);



                        if (is_object($existingCartItem)) {

                            DB::table('cart_item_attributes')->insert([
                                'cart_item_id' => $existingCartItem->id,
                                'attribute_id' => $attribute->id,
                                'attribute_value' => $attribute->attribute_value,
                                'products_options_attributes_id'  =>  $attribute->attribute_id,
                            ]);
                        }
                    }
                }
            }
            // Update cart total
            MyCart::where('id', $cart->id)->update(['total' => $cart_total]);

            $cart->total += $cart_total;
            $date = new \DateTime($cart->created_at);
            $cart->timestamp = $date->getTimestamp();
            $date = new \DateTime($cart->updated_at);
            $cart->timestamp_update = $date->getTimestamp();
            $cart->save();
            $items = CartItem::where('cart_id', $cart->id)->get();

            DB::commit();

            return response()->json(array('success' => true, "cart_id" => $cart->id, 'msg' => 'Your cart added successfully.'));
        } catch (\Exception $exception) {
            DB::rollBack();
            return response()->json(array($exception->getMessage()));
        }
    }

    public function store4(Request $request)
    {
        // ... (existing code)
        $user = auth('user_api')->user();
        DB::beginTransaction();
        try {
            $cart = MyCart::where("user_id", $user->id)->first();
            if (!$cart) {
                $cart = new MyCart;
                $cart->user_id = $user->id;
                $cart->address_id = $request->has('address_id') ? $request->address_id : null;
                $cart->currency = Currency::where('is_default', '=', 1)->first()->id;
                $cart->total = 0;
                $cart->save();
            }

            // Check if a similar cart item exists
            $cart_total = 0;
            $product = Product::where('id', $request->product_id)->first();
            $existingCartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $request->product_id)->first();

            if ($existingCartItem) {
                $existingAttributes = DB::table('cart_item_attributes')
                    ->where('cart_item_id', $existingCartItem->id)
                    ->get();

                $attributesMatch = true;
                $requestAttributes = $request->get('attributes');
                //   print($requestAttributes);
                // print($request->attributes);
                foreach ($requestAttributes as $requestAttribute) {
                    $matchFound = false;


                    foreach ($existingAttributes as $existingAttribute) {
                        if (
                            $existingAttribute->attribute_id === $requestAttribute['id'] &&
                            $existingAttribute->attribute_value === $requestAttribute['attribute_value'] &&
                            $existingAttribute->products_options_attributes_id === $requestAttribute['attribute_id']
                        ) {
                            $matchFound = true;
                            break;
                        }
                    }

                    if (!$matchFound) {
                        $attributesMatch = false;
                        break;
                    }
                }

                if ($existingCartItem && $attributesMatch) {
                    //  print("kj");
                    // Update the quantity of the existing cart item
                    $existingCartItem->quantity += $request->quantity;
                    $existingCartItem->save();
                    $cart_total += $existingCartItem->price * $request->quantity;
                } else {

                    // Create a new CartItem with attributes for the same product
                    $newCartItem = new CartItem;
                    $newCartItem->cart_id = $cart->id;
                    $newCartItem->product_id = $product->id;
                    $newCartItem->quantity = $request->quantity;
                    $newCartItem->price = $product->price;
                    $newCartItem->save();
                    $cart_total += $newCartItem->price * $request->quantity;

                    // Store attributes for the new cart item in cart_item_attributes
                    if ($request->has('attributes')) {
                        $attributes = $request->get('attributes');

                        $uniqueAttributes = [];

                        foreach ($attributes as $attribute) {
                            $attribute = (object) $attribute;

                            // Use the attribute_id as the key in the associative array
                            // This will automatically remove duplicates
                            $uniqueAttributes[$attribute->attribute_id] = $attribute;
                        }

                        // Convert the associative array back to a sequential array
                        $uniqueAttributes = array_values($uniqueAttributes);


                        foreach ($uniqueAttributes  as $attribute) {
                            $attribute = (object)$attribute;
                            // var_dump($attribute);



                            if (is_object($existingCartItem)) {

                                DB::table('cart_item_attributes')->insert([
                                    'cart_item_id' => $newCartItem->id,
                                    'attribute_id' => $attribute->id,
                                    'attribute_value' => $attribute->attribute_value,
                                    'products_options_attributes_id'  =>  $attribute->attribute_id,
                                ]);
                            }
                        }
                    }
                }
            } else {
                // Create a new CartItem with attributes for the same product
                $existingCartItem = new CartItem;
                $existingCartItem->cart_id = $cart->id;
                $existingCartItem->product_id = $product->id;
                $existingCartItem->quantity = $request->quantity;
                $existingCartItem->price = $product->price;
                // $newCartItem->attributes_hash = $this->getAttributesHash($request->attributes);
                $existingCartItem->save();
                $cart_total += $existingCartItem->price * $request->quantity;

                // Store attributes for the new cart item in cart_item_attributes
                // if ($request->has('attributes')) {
                //     foreach ($request->attributes as $attribute) {
                //         $cartItemAttribute = new CartItemAttribute;
                //         $cartItemAttribute->cart_item_id = $newCartItem->id;
                //         $cartItemAttribute->attribute_id = $attribute['id'];
                //         $cartItemAttribute->attribute_value = $attribute['attribute_value'];
                //         $cartItemAttribute->products_options_attributes_id = $attribute['attribute_id'];
                //         $cartItemAttribute->save();
                //     }
                // }


                if ($request->has('attributes')) {
                    $attributes = $request->get('attributes');

                    $uniqueAttributes = [];

                    foreach ($attributes as $attribute) {
                        $attribute = (object) $attribute;

                        // Use the attribute_id as the key in the associative array
                        // This will automatically remove duplicates
                        $uniqueAttributes[$attribute->attribute_id] = $attribute;
                    }

                    // Convert the associative array back to a sequential array
                    $uniqueAttributes = array_values($uniqueAttributes);


                    foreach ($uniqueAttributes  as $attribute) {
                        $attribute = (object)$attribute;
                        // var_dump($attribute);



                        if (is_object($existingCartItem)) {

                            DB::table('cart_item_attributes')->insert([
                                'cart_item_id' => $existingCartItem->id,
                                'attribute_id' => $attribute->id,
                                'attribute_value' => $attribute->attribute_value,
                                'products_options_attributes_id'  =>  $attribute->attribute_id,
                            ]);
                        }
                    }
                }
            }
            // Update cart total
            MyCart::where('id', $cart->id)->update(['total' => $cart_total]);

            $cart->total += $cart_total;
            $date = new \DateTime($cart->created_at);
            $cart->timestamp = $date->getTimestamp();
            $date = new \DateTime($cart->updated_at);
            $cart->timestamp_update = $date->getTimestamp();
            $cart->save();
            $items = CartItem::where('cart_id', $cart->id)->get();

            DB::commit();

            return response()->json(array('success' => true, "cart_id" => $cart->id, 'msg' => 'Your cart added successfully.'));
        } catch (\Exception $exception) {
            DB::rollBack();
            return response()->json(array($exception->getMessage()));
        }
    }
    private function isIdRepeatedOrDefault($attributes, $id, $isDefault)
    {
        $count = 0;
        foreach ($attributes as $attribute) {
            $attribute = (object) $attribute;
            if ($attribute->id === $id) {
                $count++;
            }
            if ($count > 1 && $isDefault) {
                return true;
            }
        }
        return false;
    }

    public function store(Request $request)
    {


        // ... (existing code)
        $user = auth('user_api')->user();
        DB::beginTransaction();
        try {
            $cart = MyCart::where("user_id", $user->id)->first();
            if (!$cart) {
                $cart = new MyCart;
                $cart->user_id = $user->id;
                $cart->address_id = $request->has('address_id') ? $request->address_id : null;
                $cart->currency = Currency::where('is_default', '=', 1)->first()->id;
                $cart->total = 0;
                $cart->save();
            }
            //  return '12';
            // Check if a similar cart item exists
            $cart_total = 0;
            $product = Product::where('id', $request->product_id)->first();
            $existingCartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $request->product_id)->first();


            $requestAttributes = $request->get('attributes');
            $uniqueAttributes = [];

            foreach ($requestAttributes as $attribute) {
                $attribute = (object) $attribute;

                // Check if the ID is repeated or has a default status
                if (!$this->isIdRepeatedOrDefault($requestAttributes, $attribute->id, $attribute->is_default)) {
                    $uniqueAttributes[$attribute->attribute_id] = $attribute;
                }
            }

            $uniqueAttributes = array_values($uniqueAttributes);
            // var_dump($uniqueAttributes);

            if ($existingCartItem) {
                $existingCartItems = CartItem::where('cart_id', $cart->id)
                    ->where('product_id', $request->product_id)
                    ->get();

                // Loop through each existing cart item
                // Loop through each existing cart item
                foreach ($existingCartItems as $existingCartItem) {
                    $existingAttributes = DB::table('cart_item_attributes')
                        ->where('cart_item_id', $existingCartItem->id)
                        ->get();

                    $attributesMatch = true;

                    // Check if the count of attributes matches
                    if (count($existingAttributes) !== count($uniqueAttributes)) {
                        $attributesMatch = false;
                    } else {
                        // Logic to compare each attribute of existing cart item with incoming attributes
                        foreach ($uniqueAttributes as $requestAttribute) {
                            $matchFound = false;

                            foreach ($existingAttributes as $existingAttribute) {
                                if (
                                    $existingAttribute->attribute_id === $requestAttribute->id &&
                                    $existingAttribute->attribute_value === $requestAttribute->attribute_value &&
                                    $existingAttribute->products_options_attributes_id === $requestAttribute->attribute_id
                                ) {
                                    $matchFound = true;
                                    break;
                                }
                            }

                            if (!$matchFound) {
                                $attributesMatch = false;
                                break;
                            }
                        }
                    }

                    // If attributes match, update quantity and exit the loop
                    if ($attributesMatch) {
                        $existingCartItem->quantity += $request->quantity;
                        $existingCartItem->save();
                        $cart_total += $existingCartItem->price * $request->quantity;
                        break; // Exit the loop since we found a matching item
                    }
                }

                if (!$attributesMatch) {
                    // Create a new CartItem with attributes for the same product
                    $newCartItem = new CartItem;
                    $newCartItem->cart_id = $cart->id;
                    $newCartItem->product_id = $product->id;
                    $newCartItem->quantity = $request->quantity;
                    $newCartItem->price = $product->price;
                    $newCartItem->save();
                    $cart_total += $newCartItem->price * $request->quantity;

                    foreach ($uniqueAttributes as $attribute) {
                        $attribute = (object)$attribute;

                        if (is_object($existingCartItem)) {
                            DB::table('cart_item_attributes')->insert([
                                'cart_item_id' => $newCartItem->id,
                                'attribute_id' => $attribute->id,
                                'attribute_value' => $attribute->attribute_value,
                                'products_options_attributes_id' => $attribute->attribute_id,
                            ]);
                        }
                    }
                }
            } else {
                // Create a new CartItem with attributes for the same product
                $existingCartItem = new CartItem;
                $existingCartItem->cart_id = $cart->id;
                $existingCartItem->product_id = $product->id;
                $existingCartItem->quantity = $request->quantity;
                $existingCartItem->price = $product->price;
                $existingCartItem->save();
                $cart_total += $existingCartItem->price * $request->quantity;




                if ($request->has('attributes')) {
                    $attributes = $request->get('attributes');

                    $uniqueAttributes = [];

                    foreach ($attributes as $attribute) {
                        $attribute = (object) $attribute;


                        $uniqueAttributes[$attribute->attribute_id] = $attribute;
                    }

                    $uniqueAttributes = array_values($uniqueAttributes);

                    var_dump($uniqueAttributes);

                    foreach ($uniqueAttributes  as $attribute) {
                        $attribute = (object)$attribute;
                        // var_dump($attribute);

                        print($this->isIdRepeated($uniqueAttributes, $attribute->attribute_id));

                        // Remove the default attribute if ID is repeated
                        if ($this->isIdRepeated($uniqueAttributes, $attribute->id)) {
                            if ($attribute->is_default) {
                                continue;
                            }
                        }




                        if (is_object($existingCartItem)) {

                            DB::table('cart_item_attributes')->insert([
                                'cart_item_id' => $existingCartItem->id,
                                'attribute_id' => $attribute->id,
                                'attribute_value' => $attribute->attribute_value,
                                'products_options_attributes_id'  =>  $attribute->attribute_id,
                            ]);
                        }
                    }
                }
            }
            // Update cart total
            MyCart::where('id', $cart->id)->update(['total' => $cart_total]);

            $cart->total += $cart_total;
            $date = new \DateTime($cart->created_at);
            $cart->timestamp = $date->getTimestamp();
            $date = new \DateTime($cart->updated_at);
            $cart->timestamp_update = $date->getTimestamp();
            $cart->save();
            $items = CartItem::where('cart_id', $cart->id)->get();

            DB::commit();

            return response()->json(array('success' => true, "cart_id" => $cart->id, 'msg' => 'Your cart added successfully.'));
        } catch (\Exception $exception) {
            DB::rollBack();
            return response()->json(array($exception->getMessage()));
        }
    }

    public function store11(Request $request)
    {
        // ... (existing code)
        $user = auth('user_api')->user();
        DB::beginTransaction();
        try {
            $cart = MyCart::where("user_id", $user->id)->first();
            if (!$cart) {
                $cart = new MyCart;
                $cart->user_id = $user->id;
                $cart->address_id = $request->has('address_id') ? $request->address_id : null;
                $cart->currency = Currency::where('is_default', '=', 1)->first()->id;
                $cart->total = 0;
                $cart->save();
            }

            // Check if a similar cart item exists
            $cart_total = 0;
            $product = Product::where('id', $request->product_id)->first();
            $existingCartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $request->product_id)->first();


            $requestAttributes = $request->get('attributes');
            $uniqueAttributes = [];

            foreach ($requestAttributes as $attribute) {
                $attribute = (object) $attribute;

                // Check if the ID is repeated or has a default status
                if (!$this->isIdRepeatedOrDefault($requestAttributes, $attribute->id, $attribute->is_default)) {
                    $uniqueAttributes[$attribute->attribute_id] = $attribute;
                }
            }

            $uniqueAttributes = array_values($uniqueAttributes);
            // var_dump($uniqueAttributes);

            if ($existingCartItem) {
                $existingCartItems = CartItem::where('cart_id', $cart->id)
                    ->where('product_id', $request->product_id)
                    ->get();

                // Loop through each existing cart item
                foreach ($existingCartItems as $existingCartItem) {
                    $existingAttributes = DB::table('cart_item_attributes')
                        ->where('cart_item_id', $existingCartItem->id)
                        ->get();

                    $attributesMatch = true;

                    foreach ($uniqueAttributes as $requestAttribute) {
                        $matchFound = false;

                        foreach ($existingAttributes as $existingAttribute) {
                            if (
                                $existingAttribute->attribute_id === $requestAttribute->id &&
                                $existingAttribute->attribute_value === $requestAttribute->attribute_value &&
                                $existingAttribute->products_options_attributes_id === $requestAttribute->attribute_id
                            ) {
                                $matchFound = true;
                                break;
                            }
                        }

                        if (!$matchFound) {
                            $attributesMatch = false;
                            break;
                        }
                    }

                    // If attributes match, update quantity and exit the loop
                    if ($attributesMatch) {
                        $existingCartItem->quantity += $request->quantity;
                        $existingCartItem->save();
                        $cart_total += $existingCartItem->price * $request->quantity;
                        break; // Exit the loop since we found a matching item
                    }
                }
                if (!$attributesMatch) {
                    // Create a new CartItem with attributes for the same product
                    $newCartItem = new CartItem;
                    $newCartItem->cart_id = $cart->id;
                    $newCartItem->product_id = $product->id;
                    $newCartItem->quantity = $request->quantity;
                    $newCartItem->price = $product->price;
                    $newCartItem->save();
                    $cart_total += $newCartItem->price * $request->quantity;

                    foreach ($uniqueAttributes as $attribute) {
                        $attribute = (object)$attribute;

                        if (is_object($existingCartItem)) {
                            DB::table('cart_item_attributes')->insert([
                                'cart_item_id' => $newCartItem->id,
                                'attribute_id' => $attribute->id,
                                'attribute_value' => $attribute->attribute_value,
                                'products_options_attributes_id' => $attribute->attribute_id,
                            ]);
                        }
                    }
                }
            } else {
                // Create a new CartItem with attributes for the same product
                $existingCartItem = new CartItem;
                $existingCartItem->cart_id = $cart->id;
                $existingCartItem->product_id = $product->id;
                $existingCartItem->quantity = $request->quantity;
                $existingCartItem->price = $product->price;
                // $newCartItem->attributes_hash = $this->getAttributesHash($request->attributes);
                $existingCartItem->save();
                $cart_total += $existingCartItem->price * $request->quantity;

                // Store attributes for the new cart item in cart_item_attributes
                // if ($request->has('attributes')) {
                //     foreach ($request->attributes as $attribute) {
                //         $cartItemAttribute = new CartItemAttribute;
                //         $cartItemAttribute->cart_item_id = $newCartItem->id;
                //         $cartItemAttribute->attribute_id = $attribute['id'];
                //         $cartItemAttribute->attribute_value = $attribute['attribute_value'];
                //         $cartItemAttribute->products_options_attributes_id = $attribute['attribute_id'];
                //         $cartItemAttribute->save();
                //     }
                // }


                if ($request->has('attributes')) {
                    $attributes = $request->get('attributes');

                    $uniqueAttributes = [];

                    foreach ($attributes as $attribute) {
                        $attribute = (object) $attribute;

                        // Use the attribute_id as the key in the associative array
                        // This will automatically remove duplicates
                        $uniqueAttributes[$attribute->attribute_id] = $attribute;
                    }

                    // Convert the associative array back to a sequential array
                    $uniqueAttributes = array_values($uniqueAttributes);

                    // var_dump($uniqueAttributes);

                    foreach ($uniqueAttributes  as $attribute) {
                        $attribute = (object)$attribute;
                        // var_dump($attribute);

                        print($this->isIdRepeated($uniqueAttributes, $attribute->attribute_id));

                        // Remove the default attribute if ID is repeated
                        if ($this->isIdRepeated($uniqueAttributes, $attribute->id)) {
                            if ($attribute->is_default) {
                                continue;
                            }
                        }




                        if (is_object($existingCartItem)) {

                            DB::table('cart_item_attributes')->insert([
                                'cart_item_id' => $existingCartItem->id,
                                'attribute_id' => $attribute->id,
                                'attribute_value' => $attribute->attribute_value,
                                'products_options_attributes_id'  =>  $attribute->attribute_id,
                            ]);
                        }
                    }
                }
            }
            // Update cart total
            MyCart::where('id', $cart->id)->update(['total' => $cart_total]);

            $cart->total += $cart_total;
            $date = new \DateTime($cart->created_at);
            $cart->timestamp = $date->getTimestamp();
            $date = new \DateTime($cart->updated_at);
            $cart->timestamp_update = $date->getTimestamp();
            $cart->save();
            $items = CartItem::where('cart_id', $cart->id)->get();

            DB::commit();

            return response()->json(array('success' => true, "cart_id" => $cart->id, 'msg' => 'Your cart added successfully.'));
        } catch (\Exception $exception) {
            DB::rollBack();
            return response()->json(array($exception->getMessage()));
        }
    }
    public function store_(Request $request)
    {
        $user = auth('user_api')->user();
        DB::beginTransaction();

        try {
            $cart = MyCart::where("user_id", $user->id)->first();
            if (!$cart) {
                // Create a new cart if it doesn't exist
                $cart = new MyCart;
                $cart->user_id = $user->id;
                $cart->address_id = $request->has('address_id') ? $request->address_id : null;
                $cart->currency = Currency::where('is_default', '=', 1)->first()->id;
                $cart->total = 0;
                $cart->save();
            }

            $cart_total = 0;
            $product = Product::where('id', $request->product_id)->first();

            // Retrieve all existing cart items
            $existingCartItems = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $request->product_id)
                ->get();

            foreach ($existingCartItems as $existingCartItem) {
                $existingAttributes = DB::table('cart_item_attributes')
                    ->where('cart_item_id', $existingCartItem->id)
                    ->get();

                $attributesMatch = true;

                foreach ($request->attributes as $requestAttribute) {
                    $matchFound = false;

                    foreach ($existingAttributes as $existingAttribute) {
                        if (
                            $existingAttribute->attribute_id === $requestAttribute['id'] &&
                            $existingAttribute->attribute_value === $requestAttribute['attribute_value'] &&
                            $existingAttribute->products_options_attributes_id === $requestAttribute['attribute_id']
                        ) {
                            $matchFound = true;
                            break;
                        }
                    }

                    if (!$matchFound) {
                        $attributesMatch = false;
                        break;
                    }
                }

                if ($existingCartItem && $attributesMatch) {
                    // Update the quantity of the existing cart item
                    $existingCartItem->quantity += $request->quantity;
                    $existingCartItem->save();
                    $cart_total += $existingCartItem->price * $request->quantity;
                } else {
                    // Create a new CartItem with attributes for the same product
                    $newCartItem = new CartItem;
                    $newCartItem->cart_id = $cart->id;
                    $newCartItem->product_id = $product->id;
                    $newCartItem->quantity = $request->quantity;
                    $newCartItem->price = $product->price;
                    $newCartItem->save();
                    $cart_total += $newCartItem->price * $request->quantity;

                    // Store attributes for the new cart item in cart_item_attributes
                    foreach ($request->attributes as $attribute) {
                        DB::table('cart_item_attributes')->insert([
                            'cart_item_id' => $newCartItem->id,
                            'attribute_id' => $attribute['id'],
                            'attribute_value' => $attribute['attribute_value'],
                            'products_options_attributes_id' => $attribute['attribute_id'],
                        ]);
                    }
                }
            }

            // Update cart total
            MyCart::where('id', $cart->id)->update(['total' => $cart_total]);
            $cart->total += $cart_total;

            // Set timestamps and save the cart
            $date = new \DateTime($cart->created_at);
            $cart->timestamp = $date->getTimestamp();
            $date = new \DateTime($cart->updated_at);
            $cart->timestamp_update = $date->getTimestamp();
            $cart->save();

            // Retrieve cart items after modifications
            $items = CartItem::where('cart_id', $cart->id)->get();

            DB::commit();

            return response()->json([
                'success' => true,
                "cart_id" => $cart->id,
                'msg' => 'Your cart was updated successfully.'
            ]);
        } catch (\Exception $exception) {
            DB::rollBack();
            return response()->json([$exception->getMessage()]);
        }
    }


    public function store222(Request $request)
    {
        // ... (existing code)
        $user = auth('user_api')->user();
        DB::beginTransaction();
        try {
            $cart = MyCart::where("user_id", $user->id)->first();
            if (!$cart) {
                $cart = new MyCart;
                $cart->user_id = $user->id;
                $cart->address_id = $request->has('address_id') ? $request->address_id : null;
                $cart->currency = Currency::where('is_default', '=', 1)->first()->id;
                $cart->total = 0;
                $cart->save();
            }

            // Check if a similar cart item exists
            $cart_total = 0;
            $product = Product::where('id', $request->product_id)->first();
            $existingCartItems = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $request->product_id)->get();


            $requestAttributes = $request->get('attributes');
            $uniqueAttributes = [];

            foreach ($requestAttributes as $attribute) {
                $attribute = (object) $attribute;

                // Check if the ID is repeated or has a default status
                if (!$this->isIdRepeatedOrDefault($requestAttributes, $attribute->id, $attribute->is_default)) {
                    $uniqueAttributes[$attribute->attribute_id] = $attribute;
                }
            }

            $uniqueAttributes = array_values($uniqueAttributes);
            // var_dump($uniqueAttributes);

            if ($existingCartItems) {
                // Assuming you have fetched the $existingCartItems somehow...

                foreach ($existingCartItems as $existingCartItem) {
                    $existingAttributes = DB::table('cart_item_attributes')
                        ->where('cart_item_id', $existingCartItem->id)
                        ->get();

                    $attributesMatch = true;
                    $allMatchesFound = true;

                    foreach ($existingAttributes as $existingAttribute) {
                        $matchFound = false;

                        foreach ($uniqueAttributes as $requestAttribute) {
                            if (
                                $existingAttribute->attribute_id === $requestAttribute->id &&
                                $existingAttribute->attribute_value === $requestAttribute->attribute_value &&
                                $existingAttribute->products_options_attributes_id === $requestAttribute->attribute_id
                            ) {
                                $matchFound = true;
                                break;
                            }
                        }

                        if (!$matchFound) {
                            $allMatchesFound = false;
                        }
                    }

                    $existingAttributesCount = $existingAttributes->count();
                    $uniqueAttributesCount = count($uniqueAttributes);

                    if ($existingAttributesCount === $uniqueAttributesCount && $allMatchesFound) {
                        // Update the quantity of the existing cart item
                        $existingCartItem->quantity += $request->quantity;
                        $existingCartItem->save();
                        $cart_total += $existingCartItem->price * $request->quantity;
                    } else {
                        // Create a new cart item
                        $newCartItem = new CartItem;
                        $newCartItem->cart_id = $cart->id;
                        $newCartItem->product_id = $product->id;
                        $newCartItem->quantity = $request->quantity;
                        $newCartItem->price = $product->price;
                        $newCartItem->save();
                        $cart_total += $newCartItem->price * $request->quantity;

                        // Store attributes for the new cart item in cart_item_attributes
                        foreach ($uniqueAttributes as $attribute) {
                            $attribute = (object)$attribute;

                            if (is_object($existingCartItem)) {
                                DB::table('cart_item_attributes')->insert([
                                    'cart_item_id' => $newCartItem->id,
                                    'attribute_id' => $attribute->id,
                                    'attribute_value' => $attribute->attribute_value,
                                    'products_options_attributes_id' => $attribute->attribute_id,
                                ]);
                            }
                        }
                    }
                }
            } else {
                // Create a new CartItem with attributes for the same product
                $existingCartItem = new CartItem;
                $existingCartItem->cart_id = $cart->id;
                $existingCartItem->product_id = $product->id;
                $existingCartItem->quantity = $request->quantity;
                $existingCartItem->price = $product->price;
                // $newCartItem->attributes_hash = $this->getAttributesHash($request->attributes);
                $existingCartItem->save();
                $cart_total += $existingCartItem->price * $request->quantity;

                // Store attributes for the new cart item in cart_item_attributes
                // if ($request->has('attributes')) {
                //     foreach ($request->attributes as $attribute) {
                //         $cartItemAttribute = new CartItemAttribute;
                //         $cartItemAttribute->cart_item_id = $newCartItem->id;
                //         $cartItemAttribute->attribute_id = $attribute['id'];
                //         $cartItemAttribute->attribute_value = $attribute['attribute_value'];
                //         $cartItemAttribute->products_options_attributes_id = $attribute['attribute_id'];
                //         $cartItemAttribute->save();
                //     }
                // }


                if ($request->has('attributes')) {
                    $attributes = $request->get('attributes');

                    $uniqueAttributes = [];

                    foreach ($attributes as $attribute) {
                        $attribute = (object) $attribute;

                        // Use the attribute_id as the key in the associative array
                        // This will automatically remove duplicates
                        $uniqueAttributes[$attribute->attribute_id] = $attribute;
                    }

                    // Convert the associative array back to a sequential array
                    $uniqueAttributes = array_values($uniqueAttributes);

                    // var_dump($uniqueAttributes);

                    foreach ($uniqueAttributes  as $attribute) {
                        $attribute = (object)$attribute;
                        // var_dump($attribute);

                        print($this->isIdRepeated($uniqueAttributes, $attribute->attribute_id));

                        // Remove the default attribute if ID is repeated
                        if ($this->isIdRepeated($uniqueAttributes, $attribute->id)) {
                            if ($attribute->is_default) {
                                continue;
                            }
                        }




                        if (is_object($existingCartItem)) {

                            DB::table('cart_item_attributes')->insert([
                                'cart_item_id' => $existingCartItem->id,
                                'attribute_id' => $attribute->id,
                                'attribute_value' => $attribute->attribute_value,
                                'products_options_attributes_id'  =>  $attribute->attribute_id,
                            ]);
                        }
                    }
                }
            }
            // Update cart total
            MyCart::where('id', $cart->id)->update(['total' => $cart_total]);

            $cart->total += $cart_total;
            $date = new \DateTime($cart->created_at);
            $cart->timestamp = $date->getTimestamp();
            $date = new \DateTime($cart->updated_at);
            $cart->timestamp_update = $date->getTimestamp();
            $cart->save();
            $items = CartItem::where('cart_id', $cart->id)->get();

            DB::commit();

            return response()->json(array('success' => true, "cart_id" => $cart->id, 'msg' => 'Your cart added successfully.'));
        } catch (\Exception $exception) {
            DB::rollBack();
            return response()->json(array($exception->getMessage()));
        }
    }




    private function isIdRepeated($attributes, $id)
    {
        $count = 0;

        // Convert $attributes to an array if it's an object
        if (is_object($attributes)) {
            $attributes = json_decode(json_encode($attributes), true);
        }
        // print($attributes);

        foreach ($attributes as $attribute) {
            // Ensure $attribute is an array if it's an object
            $attribute = is_array($attribute) ? $attribute : (array) $attribute;
            $attribute = (object)$attribute;
            if ($attribute->id === $id) {
                //   print( $attribute->attribute_id );
                //   print( $id); 
                $count += 1;
            }
            if ($count > 1 && $attribute->is_default) {
                // print("accepted");
                return true;
            }
        }
        // print($count);
        return false;
    }


    private function getAttributesHash($attributes)
    {
        // Convert object to array
        $attributesArray = json_decode(json_encode($attributes), true);

        // Generate a hash from the attributes to identify similar cart items
        ksort($attributesArray);
        return md5(json_encode($attributesArray));
    }
    // Your existing methods in the CartController

    // Define the isIdRepeated method



    function store2(Request $request)
    {
        /* @var User $user */
        $user = auth('user_api')->user();
        DB::beginTransaction();
        try {
            $cart = MyCart::where("user_id", $user->id)->first();
            if ($cart) {
                CartItem::where("cart_id", $cart->id)->delete();
                $cart->delete();
            }
            $cart = new MyCart;
            $cart->user_id = $user->id;
            $cart->address_id = $request->address_id;
            $cart->currency = Currency::where('is_default', '=', 1)->first()->id;
            $cart->total = 0;
            $cart->save();
            $cart_total = 0;
            foreach ($request->items as $item) {
                $item = (object)$item;
                $products_count = CartItem::where('cart_id', $cart->id)->where('product_id', $item->product_id)->count();
                $product = Product::where('id', $item->product_id)->first();
                if ($products_count > 0) {
                    $cart_item = CartItem::where('cart_id', $cart->id)->where('product_id', $item->product_id)->increment('quantity', $item->quantity);
                    $cart_total += $product->price * $item->quantity;
                    //--- Lama - Add Attributes Price
                    if (optional($item)->attributes_price_id) {
                        $cart_item->attributes_price_id = $item->attributes_price_id;
                        $productAttributePrice = ProductAttribute::where("id", $item->attributes_price_id)->first();
                        $cart_item->price += $productAttributePrice->price;
                        $cart_total += $productAttributePrice->price * $item->quantity;
                    }
                    //-----------------------------//
                } else {
                    $cart_item = new CartItem;
                    $cart_item->cart_id = $cart->id;
                    $cart_item->product_id = $product->id;
                    $cart_item->quantity = $item->quantity;
                    $cart_item->price = $product->price;
                    $cart_total += $product->price * $item->quantity;
                    //--- Lama - Add Attributes Price
                    if (optional($item)->attributes_price_id) {
                        $cart_item->attributes_price_id = $item->attributes_price_id;
                        $productAttributePrice = ProductAttribute::where("id", $item->attributes_price_id)->first();
                        $cart_item->price += $productAttributePrice->price;
                        $cart_total += $productAttributePrice->price * $item->quantity;
                    }
                    //-----------------------------//
                }
                MyCart::where('id', $cart->id)->update(['total' => $cart_total]);
                $cart_item->save();
            }
            $cart->total = $cart_total;
            $date = new \DateTime($cart->created_at);
            $cart->timestamp = $date->getTimestamp();
            $date = new \DateTime($cart->updated_at);
            $cart->timestamp_update = $date->getTimestamp();
            $cart->save();
            $items = CartItem::where('cart_id', $cart->id)->get();

            DB::commit();

            return response()->json(array('success' => true, "cart_id" => $cart->id, 'msg' => 'Your cart added successfully.'));
        } catch (\Exception $exception) {
            DB::rollBack();
            return response()->json(array($exception->getMessage()));
        }
        DB::commit();

        return response()->json(array('success' => true, "cart_id" => $cart->id, 'msg' => 'Your cart added successfully.'));
    }

    public function update(Request $request)
    {
        $user = auth('user_api')->user();
        $cart = MyCart::where('user_id', auth('user_api')->user()->id)->first();
        $cart_id = $cart->id;
        DB::beginTransaction();
        try {
            $cart->user_id = $user->id;
            $cart->address_id = $cart->address_id;
            $cart->currency = Currency::where('is_default', '=', 1)->first()->id;
            $cart->total = 0;
            $cart->save();

            $cart_total = 0;
            $cart_items = CartItem::where('cart_id', $cart_id)->get();
            foreach ($cart_items as $items) {
                $items->delete();
            }
            foreach ($request->items as $item) {
                $item = (object)$item;
                $cart_item = new CartItem;
                $cart_item->cart_id = $cart_id;
                $product = Product::where('id', $item->product_id)->first();
                $cart_item->product_id = $product->id;
                $cart_item->quantity = $item->quantity;
                $cart_item->price = $product->price;
                $cart_total += $product->price * $item->quantity;
                //--- Lama - Add Attributes Price
                if (optional($item)->attributes_price_id) {
                    $cart_item->attributes_price_id = $item->attributes_price_id;
                    $productAttributePrice = ProductAttribute::where("id", $item->attributes_price_id)->first();
                    $cart_item->price += $productAttributePrice->price;
                    $cart_total += $productAttributePrice->price * $item->quantity;
                }
                //-----------------------------//
                MyCart::where('id', $cart_id)->update(['total' => $cart_total]);
                $cart_item->save();
            }

            $cart->total = $cart_total;
            $cart->save();

            $date = new \DateTime($cart->updated_at);
            $cart->timestamp_update = $date->getTimestamp();

            $cart->save();
        } catch (\Exception $exception) {
            DB::rollBack();
            return response()->json(array($exception->getMessage()));
        }
        DB::commit();
        $items = CartItem::where('cart_id', $cart_id)->get();

        return response()->json(array('success' => true, 'msg' => 'Your cart updated successfully.'));
    }

    // public function delete($id)
    // {

    //     $cart = MyCart::where('user_id', auth('user_api')->user()->id)->first();
    //     $cart_id = $cart->id;
    //     if (!$cart) {
    //         return response()->json(array('هذه السلة غير موجودة'));
    //     }
    //     // $cart->delete();
    //     CartItem::where('id', $id)->delete();
    //     // foreach ($cart_items as $items) {
    //     //     $items->delete();
    //     // }
    //     return response()->json(array("success" => true, "msg" => 'تم الحذف بنجاح'));
    // }

    public function delete($id)
    {
        $user_id = auth('user_api')->user()->id;
        $cart = MyCart::where('user_id', $user_id)->first();

        if (!$cart) {
            return response()->json(array('message' => 'هذه السلة غير موجودة'));
        }

        // Find the cart item to be deleted and retrieve its price
        $cartItem = CartItem::where('id', $id)->first();
        // return $cartItem;
        $itemPrice = $cartItem->price * $cartItem->quantity; // Calculate the total price of this item

        CartItem::where('id', $id)->delete();

        // Update the total price of the cart after deleting the item
        $cart = MyCart::find($cart->id);
        $cart->total -= $itemPrice;
        $cart->save();

        $itemsCount = CartItem::where('cart_id', $cart->id)->count();
        if ($itemsCount === 0) {
            // If no items are left in the cart, delete both the cart and its items
            CartItem::where('cart_id', $cart->id)->delete();
            $cart->delete();

            return response()->json(array("success" => true, "msg" => 'تم الحذف بنجاح '));
        }

        return response()->json(array("success" => true, "msg" => 'تم الحذف بنجاح'));
    }

    public function delete_cart()
    {
        $user_id = auth('user_api')->user()->id;

        $cart = MyCart::where('user_id', $user_id)->first();

        if (!$cart) {
            return response()->json(array('message' => 'هذه السلة غير موجودة'));
        }

        $cart_id = $cart->id;

        // Delete cart items associated with the cart
        CartItem::where('cart_id', $cart_id)->delete();

        // Delete the cart itself
        $cart->delete();

        return response()->json(array("success" => true, "msg" => 'تم الحذف بنجاح'));
    }


    public function summaryCart()
    {
        $cart = MyCart::where('user_id', auth('user_api')->user()->id)->orderBy('id', 'desc')->take(1)->first();
        $items_count = CartItem::where('cart_id', $cart->id)->count();
        $address = UserAddresses::where('id', $cart->address_id)->first();
        $gs = Generalsetting::findOrFail(1);
        $tax =  $gs->tax;
        $subtotal = (float)$cart->total;
        $total = $cart->total + $tax;
        $curr = Currency::get_currency($cart->currency);
        if (!$address)
            return response()->json(array('items_count' => $items_count, 'address' => null, 'tax' => $tax, 'subtotal' => $subtotal, 'total' => $total, 'curr' => $curr));

        if ($address['isValidAddress'] == 0) {
            $address['isValidAddress'] = false;
        } else {
            $address['isValidAddress'] = true;
        }

        return response()->json(array('items_count' => $items_count, 'address' => $address, 'tax' => $tax, 'subtotal' => $subtotal, 'total' => $total, 'curr' => $curr));
    }
    public function getMyCart(Request $request)
    {
        $cart = MyCart::where('user_id', auth('user_api')->user()->id)->orderBy('id', 'desc')->take(1)->first();
        if (!$cart) {
            // return response()->json(["success" => true, 'items' => [], 'total' => 0]);
            return response()->json(['items' => [], 'total' => 0, 'curr' => null, "id" => 0]);
        } else {

            $items = CartItem::where('cart_id', $cart->id)->get();
            if ($items->isEmpty()) {
                return response()->json(['items' => [], 'total' => 0, 'curr' => null, "id" => 0]);
            }
            $dd[] = array();
            $totalDeposit = 0;
            $curr = Currency::get_currency($request->currency_id);

            if ($request->lang) {
                $lang = $request->lang;
            } else {
                $lang = 'en';
            }


            $sign = $request->currency_id ? Currency::where("id", $request->currency_id)->first() : Currency::where("is_default", 1)->first();


            foreach ($items as $key =>  $pro) {


                $product = Product::where('id', $pro['product_id'])->first();
                 if (!$product) {
                  continue; 
                }
                // var_dump($product->id);
                // var_dump( $product->name);
                // var_dump( $product->details);
                // var_dump( $name);
                // var_dump( $text);
                // var_dump( $product->details);
                // var_dump( $product->details);
                // var_dump( $product->details);
                // var_dump( $product->details);

                //  dd($pro);

                $attributes = DB::table('cart_item_attributes')
                    ->where('cart_item_id', $pro->id)
                    ->get();

                // Process attributes for the current item




                $userProduct = Favourites::where('product_id', $pro['product_id'])->where('user_id', auth('user_api')->user()->id)->get();

                $dd[$key]['cart_item_id'] = $pro->id;
                $dd[$key]['product_id'] = $product->id;
                $name = ($lang == 'en' ? $product->name : $product["name_$lang"]);
                $text = ($lang == 'en' ? $product->details : $product["details_$lang"]);
                $dd[$key]['product_name'] = $name == null ? '' : $name;

                $dd[$key]['attributes_info'] = [];
                foreach ($attributes as $attribute) {

                    $attribute_id = $attribute->attribute_id;
                    $result = DB::table('products_attributes')
                        ->select('attribute_id')
                        ->where('id', $attribute_id)
                        ->first();

                    // Check if $result is not null and contains the attribute_id property
                    if ($result && property_exists($result, 'attribute_id')) {
                        $id = $result->attribute_id;
                        // Further processing using $id
                    } else {
                        // Handle the case where no data was found for the given $attribute_id
                        // For example:
                        $id = null; // Or set a default value
                        // You can also throw an exception or log an error based on your requirements
                    }

                    $attribute_name = Attribute::where('id', $id)->value('name');
                    $attribute_info = [
                        'attribute_id' => $attribute->attribute_id,
                        'attribute_value' => $attribute->attribute_value,
                        'attribute_name' => $attribute_name ?: '',
                    ];

                    $dd[$key]['attributes_info'][] = $attribute_info;
                }

                $dd[$key]['text'] =  $text == null ? '' : $text;
                $dd[$key]['photo']  = asset('/assets/images/products/' . $product->photo);
                // $dd[$key]['price']     = $product->price;
                // $dd[$key]['previous_price'] = $product->previous_price;
                $dd[$key]['price']     = round($product->price * $sign->value, 2);
                $dd[$key]['previous_price'] = round($product->price * $sign->value, 2);
                $dd[$key]['curr'] = $curr;
                $dd[$key]['is_top'] = $product->top == 0 ? false : true;
                $dd[$key]['deposit_price'] = $product->deposit_price;
                $dd[$key]['is_latest'] = $product->latest == 0 ? false : true;
                $dd[$key]['is_featured'] = $product->is_featured == 0 ? false : true;
                $dd[$key]['is_Fav'] = count($userProduct) > 0 ? true : false;
                $dd[$key]['weight'] = $product->weight ? $product->weight . ($product->measure ? " " . $product->measure : "") : 0;
                $dd[$key]['is_discount']  = $product->price < $product->previous_price ? true : false;
                $dd[$key]['qty_in_cart']  = $pro['quantity'];
                $temp = [];
                if (optional($pro)['attributes_price_id']) {
                    $dd[$key]['attributes_price_id']  = $pro['attributes_price_id'];
                    $temp = $this->getProductAttributes($pro['product_id'], $request, $pro['attributes_price_id']);
                    $dd[$key]['has_attributes'] = count($temp["attributes"]) > 0;
                    $dd[$key]['attributes'] = $temp["attributes"];
                    $dd[$key]['price_options'] = $temp["price_options"];
                }

                // $dd[$key]['has_attributes'] = count($temp["attributes"]) > 0;
                // $dd[$key]['attributes'] = $temp["attributes"];
                // $dd[$key]['price_options'] = $temp["price_options"];
                // $dd[$key]['percent_discount'] = $product->percent_discount;
                $dd[$key]['percent_discount'] = strval($product->percent_discount);
                $totalDeposit += $product->deposit_price * $pro['quantity'];
            }

            $totalDeposit = $totalDeposit == 0 ? null : $totalDeposit;
            if (count($items) == 0)
                return response()->json(['items' => $dd, 'total' => 0, 'total_deposit' => $totalDeposit, 'curr' => $curr, "id" => $cart->id]);
          
          
            return response()->json(['items' => $dd, 'total' => $cart->total, 'total_deposit' => $totalDeposit, 'curr' => $curr, "id" => $cart->id]);
        }
    }
    public function paymentMethod(Request $request)
    {
        if ($request->lang == "en")
            $payment_methods = PaymentGateway::select('id', 'subtitle', 'title')->get();
        else
            $payment_methods = PaymentGateway::select('id', 'subtitle_' . $request->lang, 'title_' . $request->lang)->get();

        return response()->json(array('payment_methods' => $payment_methods));
    }

    private function getProductAttributes($product_id, $request, $selectedPriceId = null)
    {
        //-------------------------//
        $attributes = ProductMainAttribute::where("product_id", $product_id)->with("attribute")->get();
        $data = array();
        $priceOptions = [];
        if (!empty($attributes)) {
            foreach ($attributes as $attribute) {
                $options = ProductAttribute::where("product_id", $product_id)->get();
                if ($selectedPriceId)
                    $options = ProductAttribute::where("id", $selectedPriceId)->get();
                $optionsIds = [];
                $defaultIds = [];
                $priceOptions = [];
                $selectedAttributes = [];
                foreach ($options as $item) {
                    $temp = json_decode($item->attribute);
                    $tempOptions = [];
                    foreach ($temp as $item1) {
                        if ($item->is_default)
                            $defaultIds[] = $item1->id;
                        $tempOptions[] = $item1->id;
                        $optionsIds[] = $item1->id;
                        if ($selectedPriceId == $item->id)
                            $selectedAttributes[] = $item1->id;
                    }
                    $priceOptions[] = [
                        "id" => $item->id,
                        "ids" => implode(",", $tempOptions),
                        "price" => $item->price,
                        "is_default" => $item->is_default ? true : false,
                    ];
                }
                if ($request->lang == "en") {
                    $attributeOptions = AttributeOption::where("attribute_id", $attribute->attribute->id)->whereIn("id", $optionsIds)->select([
                        "id",
                        "name"
                    ])->get();
                    foreach ($attributeOptions as $item) {
                        $item->is_default = false;
                        if (in_array($item["id"], $defaultIds))
                            $item->is_default = true;
                    }
                    $data[] = [
                        "id" => $attribute->id,
                        "name" => $attribute->attribute->name,
                        "options" => $attributeOptions->toArray(),
                    ];
                } else {
                    $attributeOptions = AttributeOption::where("attribute_id", $attribute->attribute->id)->whereIn("id", $optionsIds)->select([
                        "id",
                        "name_" . $request->lang . " as name"
                    ])->get();
                    $attributeOptionsArr = [];
                    foreach ($attributeOptions as $item) {
                        $item->is_default = false;
                        if (in_array($item["id"], $defaultIds))
                            $item->is_default = true;
                        if (in_array($item["id"], $selectedAttributes))
                            $attributeOptionsArr[] = $item->toArray();
                    }
                    $data[] = [
                        "id" => $attribute->id,
                        "name" => $attribute->attribute["name_" . $request->lang],
                        "options" => $attributeOptionsArr,
                    ];
                }
            }
        }
        return [
            "attributes" => $data,
            "price_options" => $priceOptions
        ];
    }
}
