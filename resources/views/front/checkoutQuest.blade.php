@extends('layouts.front')

@section('style')
    <style>
        .form-respon {
            display: flex;
            width: 50%;
            justify-content: center;
            align-items: center;
            margin: auto;
            flex-direction: column;

        }

        .iti_center {
            justify-content: center;
        }

        .order_review_border {
            border: 1px solid white !important;
        }

        .card {
            width: 60% !important;
        }

        .card_position {
            left: 50%;
            transform: translateX(-50%);
        }

        .btn-delete {
            padding: 5px 10px !important;
            border: 1px solid #fff !important;
            /* background-color: #db1001 !important */
        }

        .btn-delete:hover {
            border: 1px solid #fff !important;
            /* background-color: #db1001 !important */
        }

        .twitter-typeahead {
            width: 100% !important;
        }

        .disable {
            color: white;
        }

        .button_style {
            width: 60% !important;
            display: flex;
            justify-content: center;
            position: relative;
            left: 50%;
            transform: translateX(-50%);
        }

        @media only screen and (max-width: 480px) {
            .form-check-label_design {
                padding-left: 120px !important;
            }

            .container-order {
                padding: 0px !important;
            }

            .card {
                width: 100% !important;
            }

            .form-respon {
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

            .checkout-bg-screen {
                display: none !important;
            }

            .order_summary {
                background-color: #B2BEB5;
                padding: 0;
                margin: 0;
                height: 250px;
                display: block !important;
                margin-top: -30px;
                opacity: 0.6;
                border-radius: 10px;
            }

            .order_details {
                background-color: white;
                padding: 10px;
                border-radius: 10px;
            }

            .order_details_one {
                padding-bottom: 10px;
            }

            .order_summary_big {
                display: none;
            }

            .order_review {
                padding: 10px !important;
            }

            .hh {
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
            }

        }

        .checkout-bg-screen {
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

        .test-respon {
            position: relative;
            left: 50%;
            transform: translateX(-50%);
        }


        /* New Design */
        button[type="submit"]:hover {
            background-color: rgba(35, 92, 100, 0.2) !important;
        }

        .mf-payment-methods-container {
            max-width: 100% !important;
            width: 100% !important;
        }

        .mf-btn .mf-pay-now-btn {
            background-color: red !important;
        }
    </style>
@endsection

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

        @php
            $addToCart = $addToCart;
        @endphp

        @if (auth('web')->check())
            @php
                $userId = auth('web')->user()->id;
                $userPhone = auth('web')->user()->phone;
                $userCountryCode = auth('web')->user()->country_code;
            @endphp
        @else
            @php
                $userId = null;
                $userPhone = null;
                $userCountryCode = null;
            @endphp
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($cartItems->count() > 0)
            <section class="mt-50 mb-50">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="row align-items-center justify-content-center mt-3">
                            <div class="col-md-2 col-12">
                                <label for="coupon" class="col-auto me-2"
                                    style="color: #000">{{ trans('front.Enter Coupon (optional)') }}</label>
                            </div>
                            <div class="col-md-8 col-9">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="coupon" id="coupon"
                                        style="background-color: rgba(35, 92, 100, 0.2); border-radius:8px"
                                        placeholder="{{ trans('front.F149') }}">
                                </div>
                            </div>
                            <div class="col-md-2 col-3">
                                <div class="col-auto">
                                    <button class="btn btn-primary px-4" onclick="ajaxCheckCoupon()" id="ajaxCheckCoupon"
                                        style="background-color: transparent; color: rgba(136, 136, 136, 1)">
                                        {{ trans('front.Apply') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-md-6 mt-4">
                            <div class="col-12">
                                <h4 class="mb-5 pb-5 mt-5 title-checkout">{{ trans('front.F177') }}</h4>
                                <div class="row"
                                    style="border: gainsboro solid 1px; margin: 0; max-height: 400px; overflow-y: auto;">
                                    @foreach ($cartItems as $key => $item)
                                        <div class="col-12 mt-2 d-flex justify-content-between align-items-center"
                                            style="border-bottom: gainsboro solid 1px; padding: 10px;">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset('assets/images/products/' . $item->product->photo) }}"
                                                    alt="#"
                                                    style="width: 80px; height: 80px; object-fit: cover; margin: 15px;">
                                                <div>
                                                    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                        <h5>
                                                            <a
                                                                href="shop-product-full.html">{{ $item->product->name_ar }}</a>
                                                        </h5>
                                                    @else
                                                        <h5>
                                                            <a href="shop-product-full.html">{{ $item->product->name }}</a>
                                                        </h5>
                                                    @endif
                                                    @if (auth('web')->check())
                                                        <form action="{{ route('cart.remove', $item->id) }}" method="get"
                                                            class="mt-2">
                                                        @else
                                                            <form action="{{ route('cart.quest.remove', $item->id) }}"
                                                                method="get" class="mt-2">
                                                    @endif
                                                    @csrf
                                                    <button
                                                        style="padding: 8px 12px; background-color:transparent !important; color:black; border: none !important"
                                                        class="">
                                                        <i class="fi-rs-trash"></i>
                                                    </button>
                                                    </form>
                                                    @if (isset($item['attribute_name']))
                                                        <div class="cart-qty-label mt-2">
                                                            <small>
                                                                {{ $item['attribute_name'] }}:
                                                                {{ $item['attribute_value'] }}
                                                            </small>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="d-flex flex-column align-items-center"
                                                style="box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.5); width: 35px">
                                                @if (auth('web')->check())
                                                    <form action="{{ route('cart.update') }}" method="POST">
                                                    @else
                                                        <form action="{{ route('cart.quest.update') }}" method="POST">
                                                @endif
                                                {{ csrf_field() }}
                                                @method('PUT')
                                                <input type="hidden" name="quantity" id="quantityDB{{ $key }}"
                                                    value="{{ $item->quantity }}">
                                                <input type="hidden" name="productId" value="{{ $item->product->id }}">
                                                <input type="hidden" name="type" value="plus">
                                                <input type="hidden" name="price" id="{{ $item->product->price }}"
                                                    value="{{ $item->product->price }}">
                                                <input type="hidden" name="cartItemId" value="{{ $item->id }}">
                                                <button onclick="plus({{ $key }})"
                                                    style="padding: 8px 12px; background-color:transparent; color:black; border: none"
                                                    class="btn btn-qty-up">+</button>
                                                </form>

                                                <div class="cart-product-quantity mt-2"
                                                    style="background-color: rgba(35, 92, 100, 0.2);">
                                                    <input id="quantityvalue{{ $key }}"
                                                        value="{{ $item->quantity }}" name="quantity"
                                                        style="text-align: center; padding-left: 0 !important; background-color: rgba(35, 92, 100, 0.2);">
                                                </div>

                                                @if (auth('web')->check())
                                                    <form action="{{ route('cart.update') }}" method="POST"
                                                        class="mt-2">
                                                    @else
                                                        <form action="{{ route('cart.quest.update') }}" method="POST"
                                                            class="mt-2">
                                                @endif
                                                {{ csrf_field() }}
                                                @method('PUT')
                                                <input type="hidden" name="quantity" id="quantityDB{{ $key }}"
                                                    value="{{ $item->quantity }}">
                                                <input type="hidden" name="productId" value="{{ $item->product->id }}">
                                                <input type="hidden" name="type" value="minus">
                                                <input type="hidden" name="price" id="{{ $item->product->price }}"
                                                    value="{{ $item->product->price }}">
                                                <input type="hidden" name="cartItemId" value="{{ $item->id }}">
                                                <button onclick="minus({{ $key }})"
                                                    style="padding: 8px 15px; background-color:transparent; color:black; border: none"
                                                    class="btn btn-qty-up">-</button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="row mt-4" style="padding: 10px;">
                                    <div class="col-6 mt-2"
                                        style="margin-top: 5px; font-size: 15px; padding-bottom: 10px; border-bottom: 1px solid #ddd;">
                                        <strong>{{ trans('front.Discount') }}</strong>
                                    </div>
                                    <div class="col-6 mt-2 text-end"
                                        style="margin-top: 15px; font-size: 15px; padding-bottom: 10px; border-bottom: 1px solid #ddd;">
                                        <strong id="discount">0%</strong>
                                    </div>
                                    <div class="col-6 mt-2"
                                        style="margin-top: 5px; font-size: 15px; padding-bottom: 10px; border-bottom: 1px solid #ddd;">
                                        <strong>{{ trans('front.Delivery Fee') }}</strong>
                                    </div>
                                    <div class="col-6 mt-2 text-end"
                                        style="margin-top: 15px; font-size: 15px; padding-bottom: 10px; border-bottom: 1px solid #ddd;">
                                        <strong>{{ trans('front.F014') }}</strong>
                                    </div>
                                    <div class="col-6"
                                        style="color: rgba(17, 84, 106, 1); margin-top: 5px; font-size: 15px; padding-bottom: 10px; border-bottom: 1px solid #ddd;">
                                        <strong>{{ trans('front.F007') }}</strong>
                                    </div>
                                    <div class="col-6 text-end"
                                        style="color: rgba(17, 84, 106, 1); margin-top: 5px; font-size: 15px; padding-bottom: 10px; border-bottom: 1px solid #ddd;">
                                        <strong id="oldTotal">{{ $total }}</strong>
                                        <strong id="newTotal" style="display:none;">{{ $total }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mt-4">
                            <div style="display: flex; align-items:center;">
                                <div class="input-group mb-3 iti_center"
                                    style="margin: 10px; border:1px solid #ddd; border-radius: 8px; justify-content:space-between; flex-wrap: nowrap; !important">
                                    <input type="tel" class="form-control iti" id="customer_phone"
                                        name="customer_phone" required
                                        value="{{ auth('web')->check() ? auth('web')->user()->phone : null }}"
                                        placeholder="{{ trans('front.F038') }} * ({{ trans('front.Required') }})"
                                        aria-label="Username" aria-describedby="basic-addon1">
                                </div>

                                @if (auth('web')->check())
                                    <button type="button" id="send-verification" class="btn btn-primary"
                                        style="margin-left: 10px;background-color: rgba(35, 92, 100, 0.2) !important; border-radius:20px; color: black">
                                        <img width="24" src="{{ asset('assets/front/imgs/theme/icons/true.jpg') }}"
                                            alt="Validated">
                                    </button>
                                @else
                                    <button type="button" id="send-verification" class="btn btn-primary"
                                        style="margin-left: 10px;background-color: rgba(35, 92, 100, 0.2) !important; border-radius:20px; color: black">
                                        {{ __('front.Verify') }}
                                    </button>
                                @endif
                            </div>

                            <!-- OTP Input Fields -->
                            <div id="otp-container"
                                style="margin-top: 10px; display: none; align-items: center; justify-content:space-evenly">
                                <label for="otp"
                                    style="display: block; margin-bottom: 5px;">{{ __('front.Enter OTP') }}</label>
                                <div class="otp-inputs" style="display: flex; gap: 5px;direction: ltr;">
                                    <input type="number" class="otp-box" min="0" max="9" id="otp-1"
                                        style="width: 40px; text-align: center; padding-left: 0 !important; border: 1px solid #ddd" />
                                    <input type="number" class="otp-box" min="0" max="9" id="otp-2"
                                        style="width: 40px; text-align: center; padding-left: 0 !important; border: 1px solid #ddd" />
                                    <input type="number" class="otp-box" min="0" max="9" id="otp-3"
                                        style="width: 40px; text-align: center; padding-left: 0 !important; border: 1px solid #ddd" />
                                    <input type="number" class="otp-box" min="0" max="9" id="otp-4"
                                        style="width: 40px; text-align: center; padding-left: 0 !important; border: 1px solid #ddd" />
                                </div>
                                <button type="button" id="validate-otp" class="btn btn-success"
                                    style="margin-top: 10px; background-color: rgba(35, 92, 100, 0.2) !important; border-radius:20px; color: black">{{ __('front.Verify') }}</button>
                            </div>

                            <div class="input-group mb-3 iti_center"
                                style="margin: 10px; border:1px solid #ddd; border-radius: 8px; justify-content:space-between; flex-wrap: nowrap; !important">
                                <input type="text" class="form-control iti" name="customer_name" id="customer_name"
                                    value="{{ auth('web')->check() ? auth('web')->user()->name : null }}"
                                    placeholder="{{ trans('front.F056') }} * ({{ trans('front.Required') }})"
                                    aria-label="Name" aria-describedby="basic-addon3">
                                <span class="input-group-text" id="basic-addon3">
                                    <img width="24" src="{{ asset('assets/front/imgs/theme/icons/user.svg') }}"
                                        alt="">
                                </span>
                            </div>

                            <div class="input-group mb-3 iti_center"
                                style="margin: 10px; border:1px solid #ddd; border-radius: 8px; justify-content:space-between">
                                <input type="email" class="form-control iti" name="customer_email" id="customer_email"
                                    value="{{ auth('web')->check() ? auth('web')->user()->email : null }}"
                                    placeholder="{{ trans('front.F035') }} ({{ trans('front.Optional') }})"
                                    aria-label="Email" aria-describedby="basic-addon2">
                                <span class="input-group-text" id="basic-addon2">
                                    <img width="24" src="{{ asset('assets/front/imgs/theme/icons/email.svg') }}"
                                        alt="">
                                </span>
                            </div>

                            @if ($addresses)
                                <div class="address-section-header" id="address-section-header"
                                    style="cursor: pointer; background-color: rgba(35, 92, 100, 0.2); padding: 10px; border: 1px solid rgb(221, 221, 221); border-radius: 8px; margin-top: 37px;"
                                    onclick="toggleAddressSection()">
                                    <h5 class="mb-0">{{ trans('front.Choose Your Address') }}</h5>
                                    <p id="selected-address"
                                        style="margin: 0; padding: 5px; font-weight: bold; display: none;"></p>
                                    <div id="address-display" style="margin-top: 10px;">
                                        @foreach ($addresses as $address)
                                            <div id="address-parent-{{ $address->id }}"
                                                style="margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; border: 1px solid rgb(221, 221, 221); padding: 10px; border-radius: 5px;">
                                                <p id="address-{{ $address->id }}"
                                                    style="margin: 0px; padding: 5px; font-weight: bold;">
                                                    {{ $address->city . ', ' . $address->street . ', ' . $address->building . ', ' . $address->floor }},
                                                </p>
                                                <div style="display: flex; gap: 10px;">
                                                    <button
                                                        style="padding: 5px 10px; border-radius: 5px;
                                                            background-color: rgb(2, 132, 199); color: rgb(255, 255, 255);
                                                            border: none; cursor: pointer;"
                                                        onclick="chooseAddress({{ $address->id }})">
                                                        Choose
                                                    </button>
                                                    <button
                                                        style="padding: 5px 10px; border-radius: 5px;
                                                            background-color: rgb(229, 62, 62);
                                                            color: rgb(255, 255, 255); border: none; cursor: pointer;"
                                                        onclick="deleteAddress({{ $address->id }})">
                                                        Delete
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div class="address-section-header" id="address-section-header"
                                    style="display: none;cursor: pointer; background-color: rgba(35, 92, 100, 0.2); padding: 10px; border: 1px solid #ddd; border-radius: 8px; margin-top: 37px;"
                                    onclick="toggleAddressSection()">
                                    <h5 class="mb-0">{{ trans('front.Choose Your Address') }}</h5>
                                    <p id="selected-address"
                                        style="margin: 0; padding: 5px; font-weight: bold; display: none;"></p>
                                    <div id="address-display" style="margin-top: 10px;">
                                    </div>
                                </div>
                            @endif

                            <!-- Collapsible Section -->
                            <div id="address-section"
                                style="display: none; border: 1px solid #ddd; padding: 20px; margin-top: 10px; background-color: white;">
                                <div class="form-group mb-3">
                                    <input type="text" id="city" class="form-control"
                                        style="border:1px solid #ddd !important"
                                        placeholder="{{ trans('front.Enter your city') }}">
                                </div>

                                <div class="form-group mb-3">
                                    <input type="text" id="street" class="form-control"
                                        style="border:1px solid #ddd !important"
                                        placeholder="{{ trans('front.Enter your street name') }}">
                                </div>

                                <div class="form-group mb-3">
                                    <input type="text" id="area" class="form-control"
                                        style="border:1px solid #ddd !important"
                                        placeholder="{{ trans('front.Enter your area name') }}">
                                </div>
                                <div class="form-group mb-3" style="display: flex; align-items:center; gap:5px">
                                    <input type="text" id="building" class="form-control"
                                        style="border:1px solid #ddd !important"
                                        placeholder="{{ trans('front.Enter your building name') }}">
                                    <button class="btn " onclick="submitAddress()"
                                        style="background-color: #41506b !important; border-color: #41506b !important; padding: 10px 30px !important">
                                        {{ trans('front.Apply') }}</button>
                                </div>
                            </div>

                            <div class="address-section-header"
                                style="cursor: pointer; background-color: rgba(35, 92, 100, 0.2); padding: 10px; border: 1px solid #ddd; border-radius: 8px; margin-top: 10px;">
                                <h5 class="mb-0" style="margin-bottom: 5px;">{{ trans('front.Shipping Company') }}</h5>
                                <!-- MM8 Market Boutique Row -->
                                <div style="padding: 5px 0;">
                                    <p style="margin: 0; font-weight: bold;">{{ trans('front.MM8 Market Boutique') }}</p>
                                </div>

                                <!-- Point and Delivery Time Range Row -->
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <div style="display: flex; align-items:center; gap:10px;">
                                        <i class="fas fa-circle" style="font-size: 12px; color: gray;"></i>
                                        <p style="margin: 0; color: gray;">
                                            {{ trans('front.Delivery time range: 10 business days to 60') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mf-payment-methods-container" id="mf-paymentGateways">
                                {{-- <div class="mf-grey-text">
                                    {{__('myfatoorah.howWouldYouLikeToPay')}}
                                </div> --}}

                                <!-- Google Pay & Apple Pay -->
                                <div id="mf-sectionButtons">
                                    <!-- Apple Pay -->
                                    @if (!empty($paymentMethods['ap']))
                                        <div id="mf-sectionAP">
                                            <div id="mf-ap-element" style="height: 40px;"></div>
                                        </div>
                                    @endif

                                    <!-- Google Pay -->
                                    @if (!empty($paymentMethods['gp']))
                                        <div id="mf-sectionGP">
                                            <div id="mf-gp-element"></div>
                                        </div>
                                    @endif
                                </div>
                                @if (!empty($paymentMethods['cards']))
                                    <div id="mf-sectionCard">
                                        <div class="mf-divider card-divider" id="mf-payWith-cardDivider">
                                            <span class="mf-divider-span" id="mf-payWith-divider">
                                                <span id="mf-or-cardsDivider">
                                                    {{ !empty($paymentMethods['ap']) || !empty($paymentMethods['gp']) ? __('myfatoorah.or') : '' }}
                                                </span>
                                                {{ __('myfatoorah.payWith') }}
                                            </span>
                                        </div>
                                        <div id="mf-cards">
                                            @include('myfatoorah.includes.sectionCards')
                                        </div>
                                    </div>
                                @endif

                                @if (!empty($paymentMethods['form']))
                                    <div class="mf-divider">
                                        <span class="mf-divider-span">
                                            <span id="mf-or-formDivider">
                                                {{ !empty($paymentMethods['cards']) || !empty($paymentMethods['ap']) || !empty($paymentMethods['gp']) ? __('myfatoorah.or') : '' }}
                                            </span>
                                            {{ __('myfatoorah.insertCardDetails') }}
                                        </span>
                                    </div>
                                    <div id="mf-form-element" style="width:99%; max-width:800px; padding: 0rem 0.2rem">
                                    </div>

                                    <button class="mf-btn mf-pay-now-btn" onclick="submit()" type="button"
                                        id="payNowButton"
                                        style="
                                        border: none; border-radius: 8px;
                                        padding: 7px 3px; background-color: #0293cc">
                                        <span class="mf-pay-now-span">
                                            {{ __('myfatoorah.payNow') }}
                                        </span>
                                    </button>
                                @endif

                                {{-- <script src="{{ asset('vendor/myfatoorah/js/checkout.js') }}"></script> --}}
                                <script>
                                    function mfCallback(response, isValid, userId, code, phone, name, email, total, address, couponCode, addToCart) {
                                        if (isValid) {
                                            window.location.href = "{{ url('myfatoorah') }}" +
                                                "?sid=" + response.sessionId +
                                                "&userId=" + userId +
                                                "&code=" + code +
                                                "&phone=" + phone +
                                                "&name=" + name +
                                                "&email=" + email +
                                                "&total=" + total +
                                                "&address=" + address +
                                                "&couponCode=" + couponCode +
                                                "&addToCart=" + addToCart;
                                        }
                                    }

                                    function apMFCallback(response) {
                                        const code = $('.iti__selected-dial-code').html();
                                        var phone = parseInt(document.getElementById('customer_phone').value.trim());
                                        phone = phone.toString();
                                        const address = $('#selected-address').html();
                                        const name = document.getElementById('customer_name').value.trim();
                                        const email = document.getElementById('customer_email').value.trim();
                                        const total = $('#newTotal').html();

                                        if (isValid) {
                                            if (phone !== '') {
                                                if (name !== '') {
                                                    if (address !== '') {
                                                        window.location.href = "{{ url('myfatoorah') }}" +
                                                            "?sid=" + response.sessionId +
                                                            "&userId=" + userId +
                                                            "&code=" + code +
                                                            "&phone=" + phone +
                                                            "&name=" + name +
                                                            "&email=" + email +
                                                            "&total=" + total +
                                                            "&address=" + address +
                                                            "&couponCode=" + couponCode +
                                                            "&addToCart=" + addToCart;
                                                    } else {
                                                        toastr.error("Please choose or add an address.");
                                                        return;
                                                    }
                                                } else {
                                                    toastr.error("Please enter a name.");
                                                    return;
                                                }
                                            } else {
                                                toastr.error("Please enter a valid phone number.");
                                                return;
                                            }
                                        } else {
                                            toastr.error("Please enter a valid phone number.");
                                            return;
                                        }
                                    }
                                </script>

                                <!-- Google Pay Scripts -->
                                @if (!empty($paymentMethods['gp']))
                                    @include('myfatoorah.includes.sectionGooglePay')
                                @endif

                                <!-- Apple Pay Scripts -->
                                {{-- @if (!empty($paymentMethods['ap']))
                                    @include('myfatoorah.includes.sectionApplePay')
                                @endif --}}

                                <!-- Payment Form Scripts -->
                                @if (!empty($paymentMethods['form']))
                                    @include('myfatoorah.includes.sectionForm')
                                @endif
                            </div>
                            {{-- </form> --}}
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
                                <a class="btn mt-4  mr-10 mb-sm-15 " href="{{ route('home') }}"
                                    style="background-color:rgba(35, 92, 100, 0.2)">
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
    <script>
        var isValid = false;
        var verifyPhone = null;
        var verifyCountryCode = null;
        var userId = null;
        var couponCode = null;
        var addToCart = "{{ $addToCart }}";

        var loginUserId = "{{ $userId }}"
        if (loginUserId) {
            isValid = true;
            verifyPhone = "{{ $userPhone }}";
            verifyCountryCode = "{{ $userCountryCode }}";
            userId = loginUserId;
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        // Handle OTP input navigation
        document.addEventListener("DOMContentLoaded", () => {
            const otpInputs = document.querySelectorAll(".otp-box");

            otpInputs.forEach((input, index) => {
                input.addEventListener("input", (event) => {
                    const currentInput = event.target;
                    const nextInput = otpInputs[index + 1];
                    const previousInput = otpInputs[index - 1];

                    // If a number is entered, move to the next input
                    if (currentInput.value.length === 1 && nextInput) {
                        nextInput.focus();
                    }

                    // If backspace is pressed and input is empty, move to the previous input
                    currentInput.addEventListener("keydown", (e) => {
                        if (e.key === "Backspace" && currentInput.value === "" &&
                            previousInput) {
                            previousInput.focus();
                        }
                    });
                });
            });
        });
    </script>

    <script>
        $("#customer_phone").on("keyup", function() {
            const phoneInputElement = document.getElementById('customer_phone');
            const iti = window.intlTelInputGlobals.getInstance(phoneInputElement);
            const countryCode = '+' + iti.getSelectedCountryData().dialCode;

            if ($(this).val() != verifyPhone || countryCode != verifyCountryCode) {
                const sendVerification = document.getElementById("send-verification");
                sendVerification.innerHTML = "{{ __('front.Verify') }}";
                sendVerification.disabled = false;
            } else {
                const sendVerification = document.getElementById("send-verification");
                sendVerification.innerHTML =
                    '<img width="24" src="{{ asset('assets/front/imgs/theme/icons/true.jpg') }}" alt="Validated">';
                sendVerification.disabled = true;
                document.getElementById("otp-container").style.display = "none";
            }
        });

        document.getElementById('payNowButton').addEventListener('click', function(event) {
            const code = $('.iti__selected-dial-code').html();
            var phone = parseInt(document.getElementById('customer_phone').value.trim());
            phone = phone.toString();
            const address = $('#selected-address').html();
            const name = document.getElementById('customer_name').value.trim();
            const email = document.getElementById('customer_email').value.trim();
            const total = $('#newTotal').html();

            if (isValid) {
                if (phone !== '') {
                    if (name !== '') {
                        if (address !== '') {
                            submit(isValid, userId, code, phone, name, email, total, address, couponCode,
                                addToCart);
                        } else {
                            toastr.error("Please choose or add an address.");
                            event.preventDefault();
                            return;
                        }
                    } else {
                        toastr.error("Please enter a name.");
                        event.preventDefault();
                        return;
                    }
                } else {
                    toastr.error("Please enter a valid phone number.");
                    event.preventDefault();
                    return;
                }
            } else {
                toastr.error("Please enter a valid phone number.");
                event.preventDefault();
                return;
            }
        });

        function submit(isValid, userId, code, phone, name, email, total, address, couponCode, addToCart) {
            myFatoorah.submit()
                .then(function(response) {
                    console.log(response, 'response');
                    mfCallback(response, isValid, userId, code, phone, name, email, total, address, couponCode,
                        addToCart);
                })
                .catch(function(error) {
                    alert(error);
                });
        }
    </script>

    <script src="{{ $jsDomain }}/applepay/v3/applepay.js"></script>
    <script>
        var mfApConfig = {
            sessionId: "{{ $mfSession->SessionId }}", // Here you add the "SessionId" you receive from the InitiateSession endpoint.
            countryCode: "{{ $mfSession->CountryCode }}", // Here, add your country code.
            amount: $('#newTotal').html(), // Add the invoice amount.
            currencyCode: "{{ $paymentMethods['ap']->GatewayData['GatewayCurrency'] }}", // Here, add your currency code.
            cardViewId: "mf-ap-element",
            callback: apMFCallback
        };

        myFatoorahAP.init(mfApConfig);
    </script>

    <script>
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": true,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };

        document.getElementById('send-verification').addEventListener('click', function() {
            const phoneInputElement = document.getElementById('customer_phone');
            var phoneInputValue = parseInt(phoneInputElement.value.trim());
            phoneInputValue = phoneInputValue.toString();

            if (!phoneInputValue) {
                toastr.error("Please enter a valid phone number.");
                return;
            }

            const iti = window.intlTelInputGlobals.getInstance(phoneInputElement);
            const countryCode = '+' + iti.getSelectedCountryData().dialCode;
            const mobile = phoneInputValue;

            fetch("{{ url('api/user/sendVerificationCode') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        country_code: countryCode,
                        mobile: mobile
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        toastr.success(data.message);
                        document.getElementById("otp-container").style.display = "flex";
                    } else {
                        toastr.error(data.message);
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    toastr.error("An error occurred. Please try again.");
                });
        });

        document.getElementById('validate-otp').addEventListener('click', function() {
            const phoneInputElement = document.getElementById('customer_phone');
            var phoneInputValue = parseInt(phoneInputElement.value.trim());
            phoneInputValue = phoneInputValue.toString();

            const otpBoxes = document.querySelectorAll('.otp-box');
            const otpCode = Array.from(otpBoxes).map(box => box.value).join('');

            if (otpCode.length !== 4) {
                $('#otp-1').val('');
                $('#otp-2').val('');
                $('#otp-3').val('');
                $('#otp-4').val('');
                toastr.error("Please enter a valid 4-digit OTP.");
                return;
            }

            const iti = window.intlTelInputGlobals.getInstance(phoneInputElement);
            const countryCode = '+' + iti.getSelectedCountryData().dialCode;
            const mobile = phoneInputValue;

            fetch("{{ url('api/user/validateMobileNumber') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        mobile: countryCode + mobile,
                        otp_code: otpCode
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        toastr.success(data.message);
                        checkIfMobileExists(mobile, countryCode);

                        document.getElementById("otp-container").style.display = "none";

                        const sendVerification = document.getElementById("send-verification");
                        sendVerification.innerHTML =
                            '<img width="24" src="{{ asset('assets/front/imgs/theme/icons/true.jpg') }}" alt="Validated">';
                        sendVerification.disabled = true;
                    } else {
                        toastr.error(data.message);
                    }
                    $('#otp-1').val('');
                    $('#otp-2').val('');
                    $('#otp-3').val('');
                    $('#otp-4').val('');
                })
                .catch(error => {
                    console.error("Error:", error);
                    toastr.error("An error occurred. Please try again.");
                });
        });

        function checkIfMobileExists(mobile, countryCode) {
            fetch("{{ url('api/user/existMobile') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({
                        country_code: countryCode,
                        mobile: mobile,
                    }),
                })
                .then((response) => response.json())
                .then((data) => {
                    isValid = true;
                    if (data.status === true) {
                        // Mobile number does not exist, register the user
                        registerUser(mobile, countryCode);
                    } else {
                        loginUser(mobile, countryCode);
                    }
                })
                .catch((error) => {
                    console.error("Error checking if mobile number exists:", error);
                    toastr.error("An error occurred while checking the mobile number.");
                });
        }

        function registerUser(mobile, countryCode) {
            fetch("{{ url('register_new') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({
                        _token: "{{ csrf_token() }}",
                        phone: mobile,
                        password: 'admin123',
                        account_type: 'login-buy-now',
                        country_code: countryCode
                    })
                })
                .then((response) => response.json())
                .then((data) => {
                    if (data.success) {
                        userId = data.info.id;
                        toastr.success(data.msg);
                        localStorage.setItem('authToken', data.token);

                        document.getElementById('address-section-header').style.display = 'block';
                        document.getElementById('address-display').style.display = 'block';

                        fetchUserAddress(mobile, countryCode);
                        setUserData(data.info);
                    } else {
                        toastr.error(data.msg);
                    }
                })
                .catch((error) => {
                    toastr.error("An error occurred while registering the user.");
                });
        }

        function loginUser(mobile, countryCode) {
            $.ajax({
                url: "{{ url('login_new') }}",
                method: 'POST',
                dataType: 'json',
                data: {
                    _token: "{{ csrf_token() }}",
                    phone: mobile,
                    country_code: countryCode,
                    device_type: "android",
                    device_token: "your_device_token"
                },
                success: function(data) {
                    if (data.success) {
                        toastr.success("Logged in successfully!");
                        localStorage.setItem('authToken', data.user.token);

                        document.getElementById('address-section-header').style.display = 'block';
                        document.getElementById('address-display').style.display = 'block';

                        fetchUserAddress(mobile, countryCode);
                        setUserData(data.user);
                    } else {
                        toastr.error(data.msg || "Login failed.");
                    }
                },
                error: function(error) {
                    console.error("Error during login:", error);
                    toastr.error("An error occurred while logging in.");
                }
            });

            // fetch("{{ url('login_new') }}", {
            //     method: "POST",
            //     headers: {
            //         "Content-Type": "application/json",
            //     },
            //     cache: false,
            //     contentType: false,
            //     processData: false,
            //     dataType: 'json',
            //     body: JSON.stringify({
            //         _token: "{{ csrf_token() }}",
            //         phone: mobile,
            //         country_code: countryCode,
            //         device_type: "android",
            //         device_token: "your_device_token"
            //     })
            // })
            // .then((response) => response.json())
            // .then((data) => {
            //     if (data.success) {
            //         toastr.success("Logged in successfully!");
            //         localStorage.setItem('authToken', data.user.token);

            //         document.getElementById('address-section-header').style.display = 'block';
            //         document.getElementById('address-display').style.display = 'block';

            //         fetchUserAddress(mobile, countryCode);
            //         setUserData(data.user);
            //     } else {
            //         toastr.error(data.msg || "Login failed.");
            //     }
            // })
            // .catch((error) => {
            //     console.error("Error during login:", error);
            //     toastr.error("An error occurred while logging in.");
            // });
        }

        function fetchUserAddress(mobile, countryCode) {
            const addressData = {
                _token: "{{ csrf_token() }}",
                phone: mobile,
                country_code: countryCode,
            };

            const addressDisplay = document.getElementById('address-display');
            addressDisplay.innerHTML = '';

            fetch("{{ url('get-address') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify(addressData),
                })
                .then((response) => response.json())
                .then((data) => {
                    if (data.success === true) {
                        if (data.success && data.data.length > 0) {
                            data.data.forEach((address, index) => {
                                const addressContainer = document.createElement('div');
                                addressContainer.style.marginBottom = '10px';
                                addressContainer.style.display = 'flex';
                                addressContainer.style.justifyContent = 'space-between';
                                addressContainer.style.alignItems = 'center';
                                addressContainer.style.border = '1px solid #ddd';
                                addressContainer.style.padding = '10px';
                                addressContainer.style.borderRadius = '5px';

                                const addressText = document.createElement('p');
                                addressText.style.margin = '0';
                                addressText.style.padding = '5px';
                                addressText.style.fontWeight = 'bold';
                                addressText.innerText =
                                    `${address.city}, ${address.street}, ${address.building}, ${address.floor}`;

                                const buttonContainer = document.createElement('div');
                                buttonContainer.style.display = 'flex';
                                buttonContainer.style.gap = '10px'; // Space between buttons

                                const chooseButton = document.createElement('button');
                                chooseButton.innerText = 'Choose';
                                chooseButton.style.padding = '5px 10px';
                                chooseButton.style.borderRadius = '5px';
                                chooseButton.style.backgroundColor = '#0284c7';
                                chooseButton.style.color = '#fff';
                                chooseButton.style.border = 'none';
                                chooseButton.style.cursor = 'pointer';

                                chooseButton.addEventListener('click', () => {
                                    document.querySelectorAll('.selected-address-class').forEach((
                                        el) => {
                                        el.classList.remove('selected-address-class');
                                        el.style.backgroundColor = '';
                                    });

                                    addressContainer.classList.add('selected-address-class');
                                    addressContainer.style.backgroundColor = 'rgba(35, 92, 100, 0.2)';

                                    // Display selected address
                                    $('#selected-address').show();
                                    $('#selected-address').html(addressText.innerText);
                                    toastr.success('Address selected successfully!');
                                });

                                const deleteButton = document.createElement('button');
                                deleteButton.innerText = 'Delete';
                                deleteButton.style.padding = '5px 10px';
                                deleteButton.style.borderRadius = '5px';
                                deleteButton.style.backgroundColor = '#e53e3e';
                                deleteButton.style.color = '#fff';
                                deleteButton.style.border = 'none';
                                deleteButton.style.cursor = 'pointer';

                                deleteButton.addEventListener('click', () => {
                                    fetch("{{ url('api/user/address/remove') }}", {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json',
                                                'Authorization': 'Bearer ' + localStorage.getItem(
                                                    'authToken'),
                                            },
                                            body: JSON.stringify({
                                                address_id: address.id,
                                            }),
                                        })
                                        .then((response) => response.json())
                                        .then((data) => {
                                            if (data.success) {
                                                toastr.success(data.msg);
                                                addressContainer
                                                    .remove();
                                            } else {
                                                toastr.error(data.msg);
                                            }
                                        })
                                        .catch((error) => {
                                            toastr.error(
                                                "An error occurred while deleting the address.");
                                            console.error("Error deleting address:", error);
                                        });
                                });

                                buttonContainer.appendChild(chooseButton);
                                buttonContainer.appendChild(deleteButton);

                                addressContainer.appendChild(addressText);
                                addressContainer.appendChild(buttonContainer);
                                addressDisplay.appendChild(addressContainer);
                            });
                        }
                    }
                })
                .catch((error) => {
                    toastr.success("No Addresses Found");
                });
        }

        function setUserData(user) {
            userId = user.id;
            verifyPhone = user.phone;
            verifyCountryCode = user.country_code;
            $('#customer_name').val(user.name);
            $('#customer_email').val(user.email);
        }
    </script>

    <script>
        function chooseAddress(address_id) {
            var address = $('#address-' + address_id);

            // Display selected address
            $('#selected-address').show();
            $('#selected-address').html(address.html());
            toastr.success('Address selected successfully!');
        }

        function deleteAddress(address_id) {
            fetch("{{ url('api/user/address/remove') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': 'Bearer ' + localStorage.getItem('authToken'),
                    },
                    body: JSON.stringify({
                        address_id: address_id,
                    }),
                })
                .then((response) => response.json())
                .then((data) => {
                    if (data.success) {
                        toastr.success(data.msg);
                        $('#address-parent-' + address_id).remove();
                    } else {
                        toastr.error(data.msg);
                    }
                })
                .catch((error) => {
                    toastr.error("An error occurred while deleting the address.");
                    console.error("Error deleting address:", error);
                });
        }
    </script>

    <script>
        const input = document.querySelector("#customer_phone");
        const iti = window.intlTelInput(input, {
            initialCountry: "ae",
            separateDialCode: true
        });

        input.addEventListener("countrychange", function(e) {
            const phone = $('#customer_phone');
            const countryCode = '+' + iti.getSelectedCountryData().dialCode;

            if (phone.val() != verifyPhone || countryCode != verifyCountryCode) {
                const sendVerification = document.getElementById("send-verification");
                sendVerification.innerHTML = "{{ __('front.Verify') }}";
                sendVerification.disabled = false;
            } else {
                const sendVerification = document.getElementById("send-verification");
                sendVerification.innerHTML =
                    '<img width="24" src="{{ asset('assets/front/imgs/theme/icons/true.jpg') }}" alt="Validated">';
                sendVerification.disabled = true;
                document.getElementById("otp-container").style.display = "none";
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const currentUrl = window.location.href;
            const mainElement = document.querySelector('main');
            if (currentUrl.includes('/ar/checkout')) {
                mainElement.style.direction = 'rtl';
            } else if (currentUrl.includes('/en/checkout')) {
                mainElement.style.direction = 'ltr';
            }
        });
    </script>

    <script type="text/javascript">
        function toggleAddressSection() {
            var section = document.getElementById('address-section');
            var header = document.querySelector('.address-section-header');

            if (section.style.display === 'none') {
                section.style.display = 'block';
                header.style.backgroundColor = 'rgba(35, 92, 100, 0.2)'; // Reset background color when opened
            } else {
                section.style.display = 'none';
                header.style.backgroundColor = 'rgba(35, 92, 100, 0.2)'; // Change background color when closed
            }
        }

        function submitAddress() {
            const city = document.getElementById("city").value;
            const name = document.getElementById("street").value;
            const street = document.getElementById("street").value;
            const area = document.getElementById("area").value;
            const building = document.getElementById("building").value;
            const postalCode = 141414;

            const phoneInput = document.getElementById("customer_phone");
            const phone = phoneInput.value;
            const iti = window.intlTelInputGlobals.getInstance(phoneInput);
            const countryCode = '+' + iti.getSelectedCountryData().dialCode;

            const latitude = 25.0;
            const longitude = 55.0;
            const country = 1;

            if (!phone) {
                toastr.error("Phone number is required.");
                return;
            }
            if (!city || city.length < 3) {
                toastr.error("City is required and must be at least 3 characters long.");
                return;
            }
            if (!street || street.length < 3) {
                toastr.error("Street is required and must be at least 3 characters long.");
                return;
            }

            const addressData = {
                country: country,
                city: city,
                name: name,
                street: street,
                building: area,
                floor: building,
                postal_code: postalCode,
                phone: phone,
                countryCode: countryCode,
                latitude: latitude,
                longitude: longitude,
                _token: "{{ csrf_token() }}",
            };

            fetch("{{ url('add-address') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': 'Bearer ' + localStorage.getItem('authToken'),
                    },
                    body: JSON.stringify(addressData),
                })
                .then((response) => response.json())
                .then((data) => {
                    if (data.success === true) {
                        toastr.success(data.msg);

                        // Append the new address to the address-display section
                        const addressDisplay = document.getElementById('address-display');
                        const addressContainer = document.createElement('div');
                        addressContainer.style.marginBottom = '10px';
                        addressContainer.style.display = 'flex';
                        addressContainer.style.justifyContent = 'space-between';
                        addressContainer.style.alignItems = 'center';
                        addressContainer.style.border = '1px solid #ddd';
                        addressContainer.style.padding = '10px';
                        addressContainer.style.borderRadius = '5px';

                        const addressText = document.createElement('p');
                        addressText.style.margin = '0';
                        addressText.style.padding = '5px';
                        addressText.style.fontWeight = 'bold';
                        addressText.innerText = `${city}, ${street}, ${building}, ${area}`;

                        const buttonContainer = document.createElement('div');
                        buttonContainer.style.display = 'flex';
                        buttonContainer.style.gap = '10px'; // Space between buttons

                        const chooseButton = document.createElement('button');
                        chooseButton.innerText = 'Choose';
                        chooseButton.style.padding = '5px 10px';
                        chooseButton.style.borderRadius = '5px';
                        chooseButton.style.backgroundColor = '#0284c7';
                        chooseButton.style.color = '#fff';
                        chooseButton.style.border = 'none';
                        chooseButton.style.cursor = 'pointer';

                        chooseButton.addEventListener('click', () => {
                            document.querySelectorAll('.selected-address-class').forEach((el) => {
                                el.classList.remove('selected-address-class');
                                el.style.backgroundColor = '';
                            });

                            addressContainer.classList.add('selected-address-class');
                            addressContainer.style.backgroundColor = 'rgba(35, 92, 100, 0.2)';

                            $('#selected-address').show();
                            $('#selected-address').html(addressText.innerText);
                            toastr.success('Address selected successfully!');
                        });

                        const deleteButton = document.createElement('button');
                        deleteButton.innerText = 'Delete';
                        deleteButton.style.padding = '5px 10px';
                        deleteButton.style.borderRadius = '5px';
                        deleteButton.style.backgroundColor = '#e53e3e';
                        deleteButton.style.color = '#fff';
                        deleteButton.style.border = 'none';
                        deleteButton.style.cursor = 'pointer';

                        deleteButton.addEventListener('click', () => {
                            fetch("{{ url('api/user/address/remove') }}", {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Authorization': 'Bearer ' + localStorage.getItem(
                                            'authToken'),
                                    },
                                    body: JSON.stringify({
                                        address_id: data.data,
                                    }),
                                })
                                .then((response) => response.json())
                                .then((data) => {
                                    if (data.success) {
                                        toastr.success(data.msg);
                                        addressContainer
                                            .remove();
                                    } else {
                                        toastr.error(data.msg);
                                    }
                                })
                                .catch((error) => {
                                    toastr.error(
                                        "An error occurred while deleting the address.");
                                    console.error("Error deleting address:", error);
                                });
                        });

                        buttonContainer.appendChild(chooseButton);
                        buttonContainer.appendChild(deleteButton);

                        addressContainer.appendChild(addressText);
                        addressContainer.appendChild(buttonContainer);
                        addressDisplay.appendChild(addressContainer);
                    } else {
                        toastr.error(data.msg);
                    }
                })
                .catch((error) => {
                    console.error('Error:', error);
                    toastr.error("An error occurred while adding the address.");
                });
        }

        function plus($key) {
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

        function ajaxCheckCoupon() {
            var coupon = $('#coupon').val();
            var oldTotal = $('#oldTotal').html();
            var discount = $('#discount').html();

            $.ajax({
                url: "{{ route('ajaxCheckCoupon') }}",
                method: 'GET',
                data: {
                    _token: "{{ csrf_token() }}",
                    coupon: coupon,
                    total: oldTotal,
                },
                success: function(data) {
                    if (data.status) {
                        $('#newTotal').show();
                        $('#newTotal').css('color', 'green');
                        $('#newTotal').html(data.data.total);

                        $('#oldTotal').css('color', 'red');
                        $('#oldTotal').css('text-decoration-line', 'line-through');

                        $('#discount').html(data.data.discount);
                        $('#ajaxCheckCoupon').prop('disabled', true);
                        toastr.success('Coupon Check Successfully');

                        couponCode = data.data.code;
                    } else {
                        toastr.error('Coupon InValid');
                    }
                }
            });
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
                source: function(query, process) {},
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
