<style>
    .btn-delete {
        padding: 5px 10px !important;
        border: 1px solid #fff !important;
        background-color: #db1001 !important
    }

    .btn-delete:hover {
        border: 1px solid #fff !important;
        background-color: #db1001 !important
    }
</style>
@extends('layouts.front')

@section('content')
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
                        <div class="col-12">
                            <div class="divider mt-50 mb-50"></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mt-4">
                            <div class="order_review text-center">
                                <div class="mb-20">
                                    <h4>{{ trans('front.F109') }}</h4>
                                </div>
                                <div class="container">
                                    <div class="row">
                                        <div class="col-12">
                                            <table class="table">
                                                <thead>
                                                    <tr>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data as $key => $item)
                                                        <tr>
                                                            <td class="image product-thumbnail"><img
                                                                    src="{{ asset('assets/images/products/' . $item['photo']) }}"
                                                                    alt="#"></td>
                                                            <td class="text-center">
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
                                                                                            <br>{{ $attribute_value['attribute_value'] }}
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
                                                            </td>
                                                        </tr>
                                                    @endforeach

                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="col-12">
                                            <table class="table">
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
                                                        <td colspan="2"><em>{{ trans('front.F014') }}</em></td>
                                                    </tr>
                                                    <tr>
                                                        <th>VAT 5%</th>
                                                        <td colspan="2"><em>{{ round($total * 0.05, 2) }}
                                                                {{ trans('front.F023') }}</em></td>
                                                    </tr>
                                                    <tr>
                                                        <th>{{ trans('front.F007') }}</th>
                                                        <td colspan="2" class="product-subtotal"><span
                                                                class="font-xl text-brand fw-900">{{ round($total * 0.05 + $total, 2) }}
                                                                {{ trans('front.F023') }}</span>
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                            <p>

                                                <button class="btn btn-fill-out btn-block mt-30" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapseExample"
                                                    aria-expanded="false" aria-controls="collapseExample">
                                                    {{ trans('front.F148') }}
                                                </button>
                                            </p>
                                            <div class="collapse" id="collapseExample">
                                                <div class="card card-body">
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
                                                                    value="{{ $total * 0.05 + $total }}">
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
                                    </div>
                                </div>
                                <div class="bt-1 border-color-1 mb-30"></div>
                            </div>
                        </div>
                        <div class="col-md-6 mt-4">
                            <div class="order_review text-center">
                                <form method="post" name="customerData" id="myForm">
                                    <input type="hidden" name="merchant_id" id="merchant_id" value="50403">
                                    <input type="hidden" name="order_id" id="order_id" value="123654789">
                                    <input type="hidden" name="total_amount" id="total_amount"
                                        value="{{ $total }}">
                                    <input type="hidden" name="amount" id="amount" value="{{ $total }}">
                                    <input type="hidden" name="currency" id="currency" value="AED">
                                    <input type="hidden" name="redirect_url" id="redirect_url"
                                        value="https://cocoscake.com/project/app/Http/Controllers/PHP_Kit/IFRAME_KIT/ccavResponseHandler.php">
                                    <input type="hidden" name="cancel_url" id="cancel_url"
                                        value="https://cocoscake.com/project/app/Http/Controllers/PHP_Kit/IFRAME_KIT/ccavResponseHandler.php">
                                    <input type="hidden" name="language" id="language" value="EN">
                                    <input type="hidden" name="billing_name" id="billing_name" value="">
                                    <input type="hidden" name="billing_address" id="billing_address" value="">
                                    <input type="hidden" name="billing_city" id="billing_city" value="">
                                    <input type="hidden" name="billing_state" id="billing_state" value="">
                                    <input type="hidden" name="billing_zip" id="billing_zip" value="">
                                    <input type="hidden" name="billing_country" id="billing_country" value="">
                                    <input type="hidden" name="billing_tel" id="billing_tel" value="">
                                    <input type="hidden" name="billing_email" id="billing_email" value="">
                                    <input type="hidden" name="delivery_name" id="delivery_name" value="Chaplin">
                                    <input type="hidden" name="delivery_address" id="delivery_address"
                                        value="room no.701 near bus stand">
                                    <input type="hidden" name="delivery_city" id="delivery_city" value="Hyderabad">
                                    <input type="hidden" name="delivery_state" id="delivery_state" value="Andhra">
                                    <input type="hidden" name="delivery_zip" id="delivery_zip" value="425001">
                                    <input type="hidden" name="delivery_country" id="delivery_country" value="India">
                                    <input type="hidden" name="delivery_tel" id="delivery_tel" value="9595226054">
                                    <input type="hidden" name="merchant_param1" id="merchant_param1"
                                        value="additional Info.">
                                    <input type="hidden" name="merchant_param2" id="merchant_param2"
                                        value="additional Info.">
                                    <input type="hidden" name="merchant_param3" id="merchant_param3"
                                        value="additional Info.">
                                    <input type="hidden" name="merchant_param4" id="merchant_param4"
                                        value="additional Info.">
                                    <input type="hidden" name="merchant_param5" id="merchant_param5"
                                        value="additional Info.">
                                    <input type="hidden" name="promo_code" id="promo_code" value="">
                                    <input type="hidden" name="customer_identifier" id="customer_identifier"
                                        value="">
                                    <input type="hidden" name="integration_type" id="integration_type"
                                        value="iframe_normal">


                                    @if (Auth::guard('web')->check())
                                        <input type="hidden" name="type" id="type" value="web">
                                    @else
                                        <input type="hidden" name="type" id="type" value="quest">
                                    @endif
                                    {{ csrf_field() }}

                                    <input type="hidden" name="coupon" id="couponValue">

                                    <div class="mb-25">
                                        <h4>{{ trans('front.F102') }}</h4>
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text" id="basic-addon1"><img
                                                src="{{ asset('assets/front/imgs/theme/icons/person-bl.png') }}"
                                                alt=""></span>
                                        <input type="text" class="form-control" name="name" required=""
                                            placeholder="{{ trans('front.F056') }} *" aria-label="Username"
                                            aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text" id="basic-addon1"><img width="24"
                                                src="{{ asset('assets/front/imgs/theme/icons/phone-bl.png') }}"
                                                alt=""></span>
                                        <span class="input-group-text">+971</span>
                                        <input type="text" class="form-control" name="phone" required=""
                                            placeholder="{{ trans('front.F038') }} *" aria-label="Username"
                                            aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text" id="basic-addon1"><img width="24"
                                                src="{{ asset('assets/front/imgs/theme/icons/mail-bl.png') }}"
                                                alt=""></span>
                                        <input type="email" class="form-control" name="email" required=""
                                            placeholder="{{ trans('front.F047') }} *" aria-label="Username"
                                            aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text" id="basic-addon1"><i style="font-size: 22px"
                                                class="fi-rs-world"></i></span>
                                        <input type="text" class="form-control" name="country" disabled
                                            placeholder="{{ trans('front.F103') }}" value="{{ trans('front.F147') }}"
                                            aria-label="Username" aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text" id="basic-addon1"><img width="24"
                                                src="{{ asset('assets/front/imgs/theme/icons/map-bl.png') }}"
                                                alt=""></span>
                                        <select class="form-select" name="address" aria-label="Default select example">
                                            <option selected>{{ trans('front.F037') }}</option>
                                            <option value="Abu Dhabi">{{ trans('front.F139') }}</option>
                                            <option value="Dubai">{{ trans('front.F140') }}</option>
                                            <option value="Ajman">{{ trans('front.F141') }}</option>
                                            <option value="Al Ain">{{ trans('front.F142') }}</option>
                                            <option value="Fujairah">{{ trans('front.F143') }}</option>
                                            <option value="Ras Al-Khaimah">{{ trans('front.F144') }}</option>
                                            <option value="Sharjah">{{ trans('front.F145') }}</option>
                                            <option value="Umm Al Quwain">{{ trans('front.F146') }}</option>

                                        </select>
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text" id="basic-addon1"><img width="24"
                                                src="{{ asset('assets/front/imgs/theme/icons/home-bl.png') }}"
                                                alt=""></span>
                                        <input type="text" class="form-control" name="street" required=""
                                            placeholder="{{ trans('front.F105') }} *" aria-label="Username"
                                            aria-describedby="basic-addon1">
                                    </div>

                                    <div class="mb-20">
                                        <h5>{{ trans('front.F107') }}</h5>
                                    </div>
                                    <div class="form-group mb-30">
                                        <textarea rows="5" name="note" value="" placeholder="{{ trans('front.F108') }}"></textarea>
                                    </div>
                                    <br>
                                    <div class="card card-pay">
                                        <h5 class="card-header">{{ trans('front.F152') }}</h5>
                                        <div class="card-body">
                                            <div class="form-check" style="text-align: left !important">
                                                <input class="form-check-input" type="radio" name="typePay"
                                                    id="flexRadioDefault1" value="flexRadioDefault1" required>
                                                <label class="form-check-label" for="flexRadioDefault1">
                                                    Cash On Delivery
                                                </label>
                                            </div>
                                            <div class="form-check" style="text-align: left !important">
                                                <input class="form-check-input" type="radio" name="typePay"
                                                    id="flexRadioDefault2" value="flexRadioDefault2">
                                                <label class="form-check-label" for="flexRadioDefault2">
                                                    By Visa
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <INPUT TYPE="submit" id='CheckOut' value="CheckOut" onclick="sendCoupon()"
                                        class="btn btn-fill-out btn-block mt-30">
                                </form>
                            </div>


                        </div>
                    </div>

                </div>
            </section>
        @else
            <section class="mt-50 mb-50">
                <div class="container">
                    <div class="row">
                        <div class="col-12">



                            <div class="container text-center">
                                <h2 class="mb-3 mt-4">{{ trans('front.F137') }}</h2>
                                <a class="btn mt-4  mr-10 mb-sm-15 " href="{{ route('home') }}">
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
    <script type="text/javascript">
        $(document).ready(function() {
            $('input[type="radio"][name="typePay"]').click(function() {
                console.log($(this).val());

                if ($(this).val() == 'flexRadioDefault2') {
                    console.log($(this).val());
                    $('#myForm').attr('action',
                        'project/app/Http/Controllers/PHP_Kit/IFRAME_KIT/ccavResponseHandler.php');
                } else if ($(this).val() == 'flexRadioDefault1') {
                    console.log($(this).val());

                    $('#myForm').attr('action', 'order/store/quest/cash');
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
        }
    </script>
@endsection
