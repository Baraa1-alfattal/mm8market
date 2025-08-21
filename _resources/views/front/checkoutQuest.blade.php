<style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
  .form-respon{
      display: flex;
   width: 50%;
      justify-content: center;
     align-items: center;
    margin: auto;
    flex-direction: column;
  
    }
    .iti_center{
        justify-content:center;
    }
   
     .order_review_border{
            border: 1px solid white !important;
        }
    .card{
        width: 60% !important;
    }
    .card_position{
        left: 50%;
        transform: translateX(-50%);
    }
    .btn-delete {
        padding: 5px 10px !important;
        border: 1px solid #fff !important;
        background-color: #db1001 !important
    }

    .btn-delete:hover {
        border: 1px solid #fff !important;
        background-color: #db1001 !important
    }
  
     .twitter-typeahead {
            width: 100% !important;
        }
        .disable{
            color: white;
        }
  .button_style{
            width: 60% !important;
    display: flex;
    justify-content: center;
    position: relative;
    left: 50%;
    transform: translateX(-50%);
        }

    @media only screen and (max-width: 480px) {
         .form-check-label_design{
        padding-left: 120px !important;
    }
      
        .container-order {
            padding: 0px !important;
        }
        .card{
        width: 100% !important;
    }
        .form-respon{
      display: flex;
     width: 100%;
      justify-content: center;
     align-items: center;
    margin: auto;
    flex-direction: column;
  
    }

        .title-checkout {
            text-align: left;
        }

        .checkout-bottom {
            display: block !important;
        }
        .checkout-bg-screen{
                 display: none !important; 
        }

        .order_summary {
            background-color: #B2BEB5;
            padding: 0;
            margin: 0;
            height: 250px;
            display: block !important;
            margin-top:-30px;
            opacity:0.6;
            border-radius:10px;
        }

        .order_details {
            background-color: white;
            padding: 10px;
            border-radius:10px;
        }

        .order_details_one {
            padding-bottom: 10px;
        }

        .order_summary_big {
            display: none;
        }
        .order_review{
            padding:10px !important;
        }
       
        .hh{
    position: absolute;
  left: 50%;
  transform: translateX(-50%);
}
 
    }

.checkout-bg-screen{
             display: block; 
        }
    .checkout-bottom {
        z-index: 9999;
        position: fixed;
        bottom: -130px;
        left: 0;
        width: 100%;
        background-color: #fff;
        border-top: 1px solid #ccc;
        padding: 12px 0;
        box-shadow: 0px -2px 5px rgba(0, 0, 0, 0.2);
        display: none;
    }

    .left-checkout {
        text-align: left;
    }

    .right-checkout {
        text-align: right;
    }

    .order_summary {
        display: none;
    }
        .test-respon{
        position: relative;
    left: 50%;
    transform: translateX(-50%);
    }
</style>
@extends('layouts.front')

@section('content')
    <div class="container search-container mb-5">
            <div class="header-right">
                <div class="search-style-2 pb-5 pt-3">
                    <form action="#" method="post">
                        {{ csrf_field() }}
                        <input id="search-input" type="text" name="productName" class="form-control search-input mb-5"
                            placeholder="{{ trans('front.F171') }}">
                    </form>
                </div>
            </div>
        </div>
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('home') }}" rel="nofollow">{{ trans('front.F009') }}</a>
                    <span></span> {{ trans('front.F053') }}
                    <span></span> {{ trans('front.F006') }}
                </div>
            </div>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if (count($data) > 0)
            <section class="mt-50 mb-50">
                <div class="container">
                    <div class="row">
                      
                    </div>
                    <div class="row">
                        <div class="col-md-6 mt-4 test-respon">
                            <div class="order_review text-center ">
                                <div class="mb-20">
                                </div>
                                <div class="container container-order">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row mb-2 container-order order_summary_big">
                                                <div class="col-8 container-order order_summary_big">
                                                    <h4 class="mb-5 pb-5 left-checkout">
                                                        {{ trans('front.F177') }}
                                                </div>
                                                <div class="col-4 container-order order_summary_big">
                                                    <h5 class="right-checkout">{{ count($cart) }}
                                                        {{ trans('front.F178') }}</h5>
                                                </div>
                                            </div>
                                            <table class="table order_summary_big">
                                                <thead>
                                                    <tr>
                                                    </tr>
                                                </thead>
                                                <tbody>


                                                    <tr>
                                                        <th>{{ trans('front.F059') }}</th>
                                                        <td class="product-subtotal" colspan="2">{{ $total }}
                                                            {{ trans('front.F023') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>{{ trans('front.F064') }}</th>
                                                        <td colspan="2"><em>{{ trans('front.F214') }}</em></td>
                                                    </tr>
                                                    <!--<tr>-->
                                                    <!--    <th>VAT 5%</th>-->
                                                    <!--    <td colspan="2"><em>{{ round($total * 0.05, 2) }}-->
                                                    <!--            {{ trans('front.F023') }}</em></td>-->
                                                    <!--</tr>-->
                                                    <tr>
                                                        <th>{{ trans('front.F007') }}</th>
                                                        <td colspan="2" class="product-subtotal"><span
                                                                class="font-xl text-brand fw-900">{{$total}}
                                                            <!--{{ round($total * 0.05 + $total, 2) }}-->
                                                                {{ trans('front.F023') }}</span>
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                            <div class="order_summary container">
                                                <div class="row mb-2 pt-4">
                                                    <div class="col-8">
                                                        <h4 class="mb-5 pb-5 left-checkout">
                                                            {{ trans('front.F177') }}
                                                    </div>
                                                    <div class="col-4">
                                                        <h5 class="right-checkout">{{ count($cart) }}
                                                            {{ trans('front.F178') }}</h5>
                                                    </div>
                                                </div>
                                                <div class="order_details">
                                                    <div class="row order_details_one">
                                                        <div class="col-6">
                                                            <p>{{ trans('front.F059') }}</p>
                                                        </div>
                                                        <div class="col-6">
                                                            <p>{{ $total }} {{ trans('front.F023') }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row order_details_one">
                                                        <div class="col-6">
                                                            <p>{{ trans('front.F064') }}</p>
                                                        </div>
                                                        <div class="col-6">
                                                            <p><em style="color: #03c04a">{{ trans('front.F214') }}</em>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <div class="row order_details_one">

                                                        <!--<div class="col-6">-->
                                                        <!--    <p>VAT 5%</p>-->
                                                        <!--</div>-->
                                                        <!--<div class="col-6">-->
                                                        <!--    <p><em>{{ round($total * 0.05, 2) }}-->
                                                        <!--            {{ trans('front.F023') }}</em></p>-->
                                                        <!--</div>-->
                                                    </div>
                                                    <div class="row order_details_one">

                                                        <div class="col-6">
                                                            <p>{{ trans('front.F007') }}</p>
                                                        </div>
                                                        <div class="col-6">
                                                            <p><span class="font-xl text-brand fw-900">{{$total}}
                                                                <!--{{ round($total * 0.05 + $total, 2) }}-->
                                                                    {{ trans('front.F023') }}</span></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <p>

                                                <button class="btn btn-fill-out btn-block mt-30 mb-30" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapseExample"
                                                    aria-expanded="false" aria-controls="collapseExample">
                                                    {{ trans('front.F148') }}
                                                </button>
                                            </p>
                                            <div class="collapse" id="collapseExample">
                                                <div class="card card-body card_position" style="width: 60%;">
                                                    <form action="{{ route('checkCoupon.check') }}" method="POST">
                                                        {{ csrf_field() }}
                                                        <div class="row">
                                                            <div class="col-md-8">

                                                                <div class="input-group mb-3">
                                                                    <span class="input-group-text" id="basic-addon1"><img
                                                                            width="24"
                                                                            src="{{ asset('assets/front/imgs/theme/icons/coupon.png') }}"
                                                                            alt=""></span>
                                                                    <input type="text" class="form-control"
                                                                        name="coupon" id="coupon"
                                                                        placeholder="{{ trans('front.F149') }} "
                                                                        aria-label="Username"
                                                                        aria-describedby="basic-addon1">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input type="hidden" name="totaocoupon"
                                                                    value="{{ $total}}">
                                                                <button type="submit" class=""
                                                                    style="font-size: 17px ;padding:10px !important">{{ trans('front.F150') }}</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            @if (session('success'))
                                                <div class="alert alert-info mt-4">{{ session('success') }}</div>
                                            @endif
                                        </div>
                                        <div class="col-12">
                                            <h4 class="mb-5 pb-5 mt-5 title-checkout">{{ trans('front.F176') }}</h4>

                                            <div class="row" style="border: gainsboro solid 1px;margin:0">
                                                @foreach ($data as $key => $item)
                                                    <div class="col-4 mt-2" style="border-bottom: gainsboro solid 1px">
                                                        <img src="{{ asset('assets/images/products/' . $item['photo']) }}"
                                                            alt="#">
                                                    </div>
                                                    <div class="col-8 mt-2" style="border-bottom: gainsboro solid 1px">
                                                        <div class="text-center">
                                                            @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                                <h5><a
                                                                        href="shop-product-full.html">{{ $item['name_ar'] }}</a>
                                                                @else
                                                                    <h5><a
                                                                            href="shop-product-full.html">{{ $item['name'] }}</a>
                                                            @endif

                                                            <div class="cart-product-quantity mt-2">
                                                                <div class="custom-qty cart-product-qty">
                                                                    <div class="cart-qty-label">Qty</div>

                                                                    <div class="row mt-2">

                                                                        <div class="col-4">

                                                                            <form
                                                                                action="{{ route('cart.quest.update', $cart[$key]['product_id']) }}"
                                                                                method="POST">
                                                                                {{ csrf_field() }}
                                                                                @method('PUT')

                                                                                <input type="hidden" name="quantity"
                                                                                    id="quantityDB{{ $key }}"
                                                                                    value="{{ $cart[$key]['quantity'] }}">

                                                                                <input type="hidden" name="productId"
                                                                                    value="{{ $item['id'] }}">
                                                                                <input type="hidden" name="type"
                                                                                    value="plus">
                                                                                <input type="hidden" name="quantity"
                                                                                    id="quantityDB{{ $key }}"
                                                                                    value="{{ $cart[$key]['quantity'] }}">

                                                                                <input type="hidden" name="price"
                                                                                    id="{{ $cart[$key]['price'] }}"
                                                                                    value="{{ $cart[$key]['price'] }}">
                                                                                <input type="hidden" name="cartItemId"
                                                                                    value="{{ $cart[$key]['id'] }}">

                                                                                <button
                                                                                    onclick="plus({{ $key }})"
                                                                                    type="submit"
                                                                                    style="padding: 8px 12px !important"
                                                                                    class="btn  btn-qty-up">+</button>
                                                                            </form>
                                                                        </div>
                                                                        <div class="col-4">

                                                                            <input type="number"
                                                                                id="quantityvalue{{ $key }}"
                                                                                value="{{ $cart[$key]['quantity'] }}"
                                                                                name="quantity">
                                                                        </div>
                                                                        <div class="col-4">
                                                                            <form
                                                                                action="{{ route('cart.quest.update', $cart[$key]['product_id']) }}"
                                                                                method="POST">
                                                                                {{ csrf_field() }}
                                                                                @method('PUT')

                                                                                <input type="hidden" name="quantity"
                                                                                    id="quantityDB{{ $key }}"
                                                                                    value="{{ $cart[$key]['quantity'] }}">

                                                                                <input type="hidden" name="productId"
                                                                                    value="{{ $item['id'] }}">
                                                                                <input type="hidden" name="type"
                                                                                    value="minus">
                                                                                <input type="hidden" name="quantity"
                                                                                    id="quantityDB{{ $key }}"
                                                                                    value="{{ $cart[$key]['quantity'] }}">

                                                                                <input type="hidden" name="price"
                                                                                    id="{{ $cart[$key]['price'] }}"
                                                                                    value="{{ $cart[$key]['price'] }}">
                                                                                <input type="hidden" name="cartItemId"
                                                                                    value="{{ $cart[$key]['id'] }}">

                                                                                <button
                                                                                    onclick="minus({{ $key }})"
                                                                                    type="submit"
                                                                                    style="padding: 8px 12px !important"
                                                                                    class="btn  btn-qty-up">-</button>
                                                                            </form>
                                                                        </div>

                                                                        @if (isset($attribute_values))
                                                                            @foreach ($attribute_values as $attribute_value)
                                                                                @if ($cart[$key]['id'] == $attribute_value['cart_item_id'])
                                                                                    <div class="cart-qty-label">
                                                                                        <br>{{ $attribute_value['attribute_name'] }} : {{ $attribute_value['attribute_value'] }}
                                                                                    </div>
                                                                                @endif
                                                                            @endforeach
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <form
                                                                action="{{ route('cart.quest.remove', $cart[$key]['id']) }}"
                                                                method="get">
                                                                {{ csrf_field() }}


                                                                <button type="submit" style=""
                                                                    class="btn btn-delete mt-2 mb-2"><i
                                                                        class="fi-rs-trash"></i>{{ trans('front.F151') }}</button>
                                                            </form>
                                                            {{-- <a href="{{ route('cart.remove', $item['cartItemId']) }}"
                                                                class="text-muted"><i style="font-size: 20px"
                                                                    class="fi-rs-trash"></i></a> --}}
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>




                                        </div>
                                    </div>
                                </div>
                                <div class="bt-1 border-color-1 mb-30"></div>
                            </div>
                        </div>
                    </div>
                </div>
                        
                        <div class="col-md-6 mt-4 test-respon">
                            <div class="order_review_border order_review text-center">
              
                            </div>
                        </div>
                                        <form method="post" name="customerData " id="myForm" class="form-respon" onsubmit="setPhoneNumber()">
                                <input type="hidden" name="merchant_id" id="merchant_id" value="50403">
                                <input type="hidden" name="order_id" id="order_id" value="123654789">
                                <input type="hidden" name="total_amount" id="total_amount" value="{{ $total }}">
                                <input type="hidden" name="amount" id="amount" value="{{ $total }}">
                                <input type="hidden" name="currency" id="currency" value="AED">
                                <input type="hidden" name="redirect_url" id="redirect_url" value="https://mm8market.com/project/app/Http/Controllers/PHP_Kit/IFRAME_KIT/ccavResponseHandler.php">
                                <input type="hidden" name="cancel_url" id="cancel_url" value="https://mm8market.com/project/app/Http/Controllers/PHP_Kit/IFRAME_KIT/ccavResponseHandler.php">
                                <input type="hidden" name="language" id="language" value="EN">
                                <input type="hidden" name="billing_name" id="billing_name" value="">
                		        <input type="hidden" name="billing_address" id="billing_address" value="">
                		        <input type="hidden" name="billing_city" id="billing_city" value="United Arab Emirates">
                		        <input type="hidden" name="billing_state" id="billing_state" value="">
                				<input type="hidden" name="billing_zip" id="billing_zip" value="">
                		        <input type="hidden" name="billing_country" id="billing_country" value="">
                		        <input type="hidden" name="billing_tel" id="billing_tel" value="">
                		        <input type="hidden" name="billing_email" id="billing_email" value="">
                				<input type="hidden" name="delivery_name" id="delivery_name" value="Chaplin">
                		        <input type="hidden" name="delivery_address" id="delivery_address" value="room no.701 near bus stand">
                		        <input type="hidden" name="delivery_city" id="delivery_city" value="Hyderabad">
                		        <input type="hidden" name="delivery_state" id="delivery_state" value="Andhra">
                		        <input type="hidden" name="delivery_zip" id="delivery_zip" value="425001">
                				<input type="hidden" name="delivery_country" id="delivery_country" value="India">
                		        <input type="hidden" name="delivery_tel" id="delivery_tel" value="9595226054">
                				<input type="hidden" name="merchant_param1" id="merchant_param1" value="additional Info.">
                				<input type="hidden" name="merchant_param2" id="merchant_param2" value="additional Info.">
                				<input type="hidden" name="merchant_param3" id="merchant_param3" value="additional Info.">
                				<input type="hidden" name="merchant_param4" id="merchant_param4" value="additional Info.">
                				<input type="hidden" name="merchant_param5" id="merchant_param5" value="additional Info.">
                				<input type="hidden" name="promo_code" id="promo_code" value="">
                				<input type="hidden" name="customer_identifier" id="customer_identifier" value="">			
                				<input type="hidden" name="integration_type" id="integration_type" value="iframe_normal">
   <div class="input-group mb-3 iti_center">
    <span class="input-group-text" id="basic-addon1">
        <!-- Optionally, you can remove the image tag for the phone icon if the library provides its own -->
        <img width="24" src="{{ asset('assets/front/imgs/theme/icons/phone-bl.png') }}" alt="">
    </span>
    <!-- Add the `iti` class to the input field to apply the library styles -->
    <input type="tel" class="form-control iti" name="customer_phone" required=""
           placeholder="{{ trans('front.F038') }} *" aria-label="Username" aria-describedby="basic-addon1">
    <!-- Add a hidden input field to store the concatenated value of country code and phone number -->
    <input type="hidden" id="customer_phone_full" name="customer_phone_full">
</div>

                                    @if (Auth::guard('web')->check())
                                        <input type="hidden" name="type" id="type" value="web">
                                    @else
                                        <input type="hidden" name="type" id="type" value="quest">
                                    @endif
                                    {{ csrf_field() }}

                                    <input type="hidden" name="coupon" id="couponValue">
                                    
                                      <div class="card card-pay card_position">
                                        <h5 class="card-header title-checkout">{{ trans('front.F152') }}</h5>
                                        <div class="card-body">
                                            
                                            
                                            
                                            <div class="form-check check2" id="check2"
                                                style="text-align: left !important ; border: #fff solid 1px ; border-radius: 8px ; padding: 10px ">
                                                <div class="row">
                                                    <div class="col-9">

                                                        <input class="form-check-input" style="margin-left: 2px"
                                                            style="padding: 5px" type="radio" name="typePay"
                                                            id="flexRadioDefault2" value="flexRadioDefault2" checked>
                                                        <label class="form-check-label form-check-label_design" style="padding-left: 10px"
                                                            for="flexRadioDefault2" checked>
                                                            {{ trans('front.F173') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-3" style="text-align: right">
                                                        <img width="25px"
                                                            src="{{ asset('assets/front/imgs/theme/icons/credit-card1.svg') }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-check check3" id="check3"
                                                style="text-align: left !important ;  border: #fff solid 1px;border-radius: 8px ; padding: 10px ">
                                                <input class="form-check-input" style="margin-left: 2px" type="radio"
                                                    name="typePay" id="flexRadioDefault3" value="flexRadioDefault3"
                                                    type="hidden"
                                                    disabled>

                                            </div>
                                            
                                        </div>
                                    </div>
                                    <!--<p id="paymentErrorMessage" style="display: none; color: red;">Please select a payment type.</p>-->

                                    
                                    <INPUT TYPE="submit" id='CheckOut' style="width: 80%"
                                            value="{{ trans('front.F213') }}" onclick="sendCoupon()"
                                            class="btn btn-fill-out btn-block mt-10 checkout-bg-screen hh button_style">
                                     <section class="checkout-bottom">

                                        <div class="row">
                                            <div class="col-1"></div>
                                            <div class="col-6 left-checkout">
                                                <h5>
                                                    {{ count($cart) }} {{ trans('front.F178') }}

                                                </h5>
                                            </div>
                                            <div class="col-4 right-checkout">
                                                <p style="font-weight: bold">
{{$total}}
                                                    <!--{{round($total * 0.05 + $total, 2)}} {{ trans('front.F023') }}-->
                                                </p>
                                            </div>
                                            <div class="col-1"></div>

                                        </div>

                                        <INPUT TYPE="submit" id='CheckOut' style="width: 80%"
                                            value="{{ trans('front.F213') }}" onclick="sendCoupon()"
                                            class="btn btn-fill-out btn-block mt-10 hh">

                                   
                                
                                        <input type="text" class="form-control disable" name="name" required=""
                                            placeholder="{{ trans('front.F056') }} *" aria-label="Username"
                                            aria-describedby="basic-addon1" type="hidden" value="test" style="color: white;">
                                  
                                   
                                        <input type="text" class="form-control disable" name="phone" required=""
                                            placeholder="{{ trans('front.F038') }} *" aria-label="Username"
                                            aria-describedby="basic-addon1" type="hidden" value="66666666" style="color: white;">
                                
                                
                                        <input type="email" class="form-control disable" name="email" required=""
                                            placeholder="{{ trans('front.F047') }} *" aria-label="Username"
                                            aria-describedby="basic-addon1" type="hidden" value="test@gmail.com" style="color: white;">
                                   
                                   
                                 
                                        <input type="text" class="form-control" name="country" disabled
                                            placeholder="{{ trans('front.F103') }}" value="{{ trans('front.F147') }}"
                                            aria-label="Username" aria-describedby="basic-addon1" type="hidden" value="test" style="color: white;">
                                   
                                  
                                        <input id="address" type="text" class="form-control" name="address" required=""
                                            placeholder="{{ trans('front.F037') }} *" aria-label="Username"
                                            aria-describedby="basic-addon1" type="hidden" value="test" style="color: white;">
                               
                                    </div>
                                    
                                   
                                        <input  type="text" class="form-control" name="street" required=""
                                            placeholder="{{ trans('front.F105') }} *" aria-label="Username"
                                            aria-describedby="basic-addon1" value="test" type="hidden" style="color: white;">
                             
                                   


                                 
                                
                                  
                                  

                                    </section>
                                </form>
            </section>
        @else
            <section class="mt-50 mb-50">
                <div class="container">
                    <div class="row">
                        <div class="col-12">

                            <div class="container text-center">
                                <h2 class="mb-3 mt-4">{{ trans('front.F137') }}</h2>
                                <a class="btn mt-4  mr-10 mb-sm-15 " href="{{ route('home') }}" style= "background-color:#551e19">
                                    <h4 class="text-white">{{ trans('front.F138') }}</h4>
                                </a>

                            </div>
                            <div class="divider center_icon mt-50 mb-50"><i class="fi-rs-fingerprint"></i></div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </main>
@endsection

@section('scripts')

<!--<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCt3FV8iIfCj-3EjejSkc7M6ZzcVghbyps&libraries=places"></script>-->
<!--AIzaSyCt3FV8iIfCj-3EjejSkc7M6ZzcVghbyps-->
<script async
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCt3FV8iIfCj-3EjejSkc7M6ZzcVghbyps&libraries=places&callback=initMap">
</script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>

<!-- Your existing HTML code -->

<script>
    // Initialize the International Telephone Input library
    var input = document.querySelector(".iti");
    var iti = window.intlTelInput(input, {
        initialCountry: "ae",
        separateDialCode: true
    });

    // Listen for the form submission event
    document.getElementById("myForm").addEventListener("submit", function(event) {
        
        var countryCode = iti.getSelectedCountryData().dialCode;
        
        var phoneNumber = input.value;
        var fullPhoneNumber = countryCode + phoneNumber;
        console.log(fullPhoneNumber);
        this.elements.namedItem("customer_phone_full").value = fullPhoneNumber;
        
    });
</script>
    <script type="text/javascript">
    let map;
    window.markers = [];
    
    async function initMap() {
        const { Map } = await google.maps.importLibrary("maps");
    
        map = new Map(document.getElementById("map"), {
            center: { lat: 25.2048, lng: 55.2708 },
            zoom: 12,
            mapTypeId: google.maps.MapTypeId.ROADMAP, // Use ROADMAP to display only non-satellite view
                disableDefaultUI: true, // Disables all default UI controls
                zoomControl: true, // Display only zoom control
                zoomControlOptions: {
                    position: google.maps.ControlPosition.RIGHT_BOTTOM // Position the zoom control at the bottom right corner
                },         
            
        });
        var autocomplete = new google.maps.places.Autocomplete(document.getElementById('address'));
     
        google.maps.event.addListener(autocomplete, 'place_changed', function () {
            var place = autocomplete.getPlace();
            
            deleteAllMarkers();
            // Update map center and marker position
            map.setCenter(place.geometry.location);
            var marker = new google.maps.Marker({
                map: map,
                position: place.geometry.location
             });
             window.markers.push(marker);
        });


      console.log('map is ready', map, 'autocomplete',autocomplete );
    }
    
    function deleteAllMarkers(){
        for (let i = 0; i < window.markers.length; i++) {
            window.markers[i].setMap(null);
         }
        window.markers = [];
    }

        // $(document).ready(function() {
            // console.log(autocomplete);
            // var map = new google.maps.Map(document.getElementById('map'), {
            //     zoom: 14,
            //     center: { lat: 0, lng: 0 } // Default center, you can set your desired default center
            // });
        // });
        // $(document).ready(function() {
        //     $check2 = document.getElementById('check2');
        //     $check3 = document.getElementById('check3');
        //     $('input[type="radio"][name="typePay"]').click(function() {
        //         console.log($(this).val());
        //         if ($(this).val() == 'flexRadioDefault2') {
        //             console.log($(this).val());
        //             $check2.style.borderColor = "gray";
        //             $check3.style.borderColor = "white";
        //             $('#myForm').attr('action','{{ route("order.store.quest.ngenius") }}');
        //         }
        //     });
        // });
        
        // $(document).ready(function() {
        //         var routeUrl = '{{ route("order.store.quest.ngenius") }}';
        //         var paymentSelected = false; // Flag to track payment selection
        //         var $check2 = document.getElementById('check2');
        //         var $check3 = document.getElementById('check3');
            
        //         $('input[type="radio"][name="typePay"]').click(function() {
        //             if ($(this).val() === 'flexRadioDefault2') {
        //                 $check2.style.borderColor = "gray";
        //                 $check3.style.borderColor = "white";
        //                 paymentSelected = true; // Set flag to true when payment type selected
        //                 $('#myForm').attr('action', routeUrl);
        //             } else {
        //                 paymentSelected = false; // Set flag to false if another option is clicked
        //             }
        //         });
            
        //         // Handle form submission
        //         $('#myForm').submit(function(event) {
        //             if (!paymentSelected) {
        //                 event.preventDefault();
        //                 alert('Please select a payment type.');
        //             }
        //         });
        //     });
        
$(document).ready(function() {
    var routeUrl = '{{ route("order.store.quest.ngenius") }}';
    var paymentSelected = $('#flexRadioDefault2').prop('checked'); // Check if the radio button is checked by default
    var $check2 = document.getElementById('check2');
    var $check3 = document.getElementById('check3');
    var $paymentError = $('#paymentErrorMessage'); // Reference to the error message element
    
    $('#myForm').attr('action', routeUrl);
    
    // Check if the radio button is checked by default
    if (paymentSelected) {
        $check2.style.borderColor = "gray";
        $check3.style.borderColor = "white";
    }

    // Handle radio button click event
    $('input[type="radio"][name="typePay"]').click(function() {
        if ($(this).val() === 'flexRadioDefault2') {
            $check2.style.borderColor = "gray";
            $check3.style.borderColor = "white";
            paymentSelected = true;
            $('#myForm').attr('action', routeUrl);
            $paymentError.hide(); // Hide the error message if payment selected
        } else {
            paymentSelected = false;
        }
    });

    // Handle form submission
    $('#myForm').submit(function(event) {
        if (!paymentSelected) {
            event.preventDefault();
            $paymentError.show(); // Show the error message within the label section
        }
    });
});



        function plus($key) {
            console.log($key)
            var count = Number(document.getElementById("count" + $key).value);

            if (count == 0) {
                var qty = Number(document.getElementById("quantityDB" + $key).value);

                var qtyup = qty + 1;

                count = 1;
                document.getElementById('count' + $key).value = 1;

            } else {
                var qty = Number(document.getElementById("quantityvalue" + $key).value);

                var qtyup = qty + 1;
            }
            document.getElementById('quantityvalue' + $key).value = qtyup;
        }

        function minus($key) {
            console.log($key)

            var count = Number(document.getElementById("count" + $key).value);
            if (count == 0) {
                var qty = Number(document.getElementById("quantityDB" + $key).value);


                if (qty == 0) {

                    var qtyup = 0;
                } else {
                    var qtyup = qty - 1;
                }
            } else {
                var qty = Number(document.getElementById("quantityvalue" + $key).value);
                if (qty == 0) {
                    var qtyup = 0;

                } else {
                    var qtyup = qty - 1;
                }
            }

            document.getElementById('quantityvalue' + $key).value = qtyup;
        }

        function sendValue($key) {
            var qty = Number(document.getElementById("quantityvalue" + $key).value);

            document.getElementById('qty' + $key).value = qty;

        }

        function sendCoupon() {

            var coupon = document.getElementById("coupon").value;
            document.getElementById('couponValue').value = coupon;

           document.getElementById('billing_email').value = $("input[name=email]").val();
            document.getElementById('billing_name').value = $("input[name=name]").val();
            document.getElementById('billing_address').value = $("input[name=address]").val();
            document.getElementById('billing_tel').value = $("input[name=phone]").val();
            document.getElementById('billing_country').value = $("input[name=country]").val();
            document.getElementById('billing_state').value = $("input[name=street]").val();
            document.getElementById('billing_city').value = $("input[name=billing_city]").val();
        }
    </script>
@endsection

@section('script')
    <script type="text/javascript">
        var path = "{{ route('search-product') }}";
        
        var pathHistory = "{{ route('search_history') }}";

        var prod = [];

        $('.single-item-rtl').slick({
            rtl: true
        });



        jQuery(document).ready(function($) {

            // Handle key press event on the search input field
            $("#search-input").keydown(function(event) {
                if (event.keyCode === 13) {
                    // Enter key pressed
                    event.preventDefault();
                    var query = $(this).val();
                    // Perform your desired action or search operation

                    var url = "{{ URL('search/product') }}" + "/" + query;

                    window.location.href = url;
                }
            });
            // Set the Options for "Bloodhound" suggestion engine

            $("#search-input").typeahead({
                hint: true,
                highlight: true,
                minLength: 0
            }, {
                source: function(query, process) {
                    // return $.get(path, {
                    //     query: query
                    // }, function(data) {
                    //     prod = data
                    //     return process(data);
                    // });
                },

                // This will be appended to "tt-dataset-" to form the class name of the suggestion menu.


                // the key from the array we want to display (name,id,email,etc...)
                templates: {
                    empty: function() {
                        var searchHistory = [];
                        var allData = [];

                        $.ajax({
                            url: path,
                            method: 'GET',
                            data: {
                                query: $("#search-input").val()
                            },
                            async: false,
                            success: function(data) {
                                allData = data;
                                console.log(allData)
                                console.log($("#search-input").val());
                            }
                        });
                        if (allData.length > 0) {
                            var historyHtml = allData.map(function(item) {
                                var prodName = item.name;
                                var url = "{{ URL('search/product') }}" + "/" + prodName;
                                return '<div class="list-group-item"><a href="' + url +
                                    '">' +
                                    item.name + '</a></div>';

                            }).join('');

                            return '<div class="list-group search-results-dropdown">' + historyHtml +
                                '</div>';
                        } else {
                            $.ajax({
                                url: pathHistory,
                                method: 'GET',
                                async: false,
                                success: function(data) {
                                    searchHistory = data.history;
                                }
                            });
                            if (searchHistory.length > 0) {
                                var historyHtml = searchHistory.map(function(item) {
                                    var prodName = item.name;
                                    var url = "{{ URL('product') }}" + "/" + prodName;
                                    return '<div class="list-group-item"><a href="' + url +
                                        '">' +
                                        item.name + '</a></div>';
                                }).join('');

                                return '<div class="list-group search-results-dropdown">' +
                                    historyHtml +
                                    '</div>';
                            } else {
                                return '<div class="list-group search-results-dropdown"><div class="list-group-item">Nothing found.</div></div>';
                            }
                        }
                    },
                    header: [
                        '<div class="list-group search-results-dropdown">'
                    ],

                }
            });


        });
    </script>
@endsection

            

