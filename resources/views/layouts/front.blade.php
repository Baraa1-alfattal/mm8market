<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="google-site-verification" content="ox2BpzwtkYrct3pjdlsiysCLSGgQN52DHZnmidRfzdA" />
    <meta charset="utf-8">
    <title>{{ $gs->title }} </title>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="{{ trans('front.F210') }}">
    <meta name="viewport" content="width=device-width, user-scalable=no, maximum-scale=1" />
    <meta property="og:title" content="">
    <meta property="og:type" content="">
    <meta property="og:url" content="">
    <meta property="og:image" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
        <link rel="stylesheet" href="{{ asset('/assets/front/css/main-ar.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('/assets/front/css/main-en.css') }}">
    @endif

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="{{ asset('vendor/myfatoorah/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('/assets/front/css/main.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/front/css/my-style.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/admin/css/fontawesome.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/front/css/chatbot.css') }}">

    <link rel="shortcut icon" type="image/x-icon"
        href="https://www.mm8market.com/assets/front/imgs/theme/marhabaLogo.png">

    @yield('style')

    <style>
        @media only screen and (max-width: 480px) {

            .sticky-bar {
                background-color: {{ $gs->colors }} !important;
            }

            .language-dropdown-active {
                color: white !important;
            }

            .language-dropdown {
                color: white !important;
            }

            .search-container {
                background-color: {{ $gs->colors }} !important;
            }

            .search-input {
                height: 40px !important;
            }

            .search-style-2 form input {
                border-color: #333 !important;
                border-radius: 3px !important;
                border-width: 1px !important;
                background-color: {{ $gs->colors }} !important;
            }

            .search-container {
                display: block !important;
            }

            .header-action-2 .header-action-icon-2:hover .cart-dropdown-wrap {
                opacity: 1 !important;
                visibility: visible !important;
                top: 6% !important;
                position: fixed !important;
                right: 6% !important;
            }
        }

        @media only screen and (max-width: 768px) {

            /* For Tab screen: */
            .mobile_bottom_nav {
                margin-top: 25%;
                display: block !important;
            }

            .bottom-nav {
                z-index: 9999;
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
                background-color: #fff;
                border-top: 1px solid #ccc;
                display: flex;
                justify-content: space-around;
                align-items: center;
                padding: 10px 0;
                box-shadow: 0px -2px 5px rgba(0, 0, 0, 0.2);
            }

            .nav-link {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-decoration: none;
                color: #333;
                font-size: 12px;
            }

            .nav-link i {
                margin-bottom: 5px;
            }

            .nav-link.active {
                color: #007bff;
            }

            .sticky-bar {
                background-color: {{ $gs->colors }} !important;
            }

            .language-dropdown-active {
                color: white !important;
            }

            .language-dropdown {
                color: white !important;
            }

            .search-container {
                background-color: {{ $gs->colors }} !important;
            }

            .search-input {
                height: 40px !important;
            }

            .search-style-2 form input {
                border-color: #333 !important;
                border-radius: 3px !important;
                border-width: 1px !important;
                background-color: {{ $gs->colors }} !important;
            }

            .search-container {
                display: block !important;
            }

            .header-action-2 .header-action-icon-2:hover .cart-dropdown-wrap {
                opacity: 1 !important;
                visibility: visible !important;
                top: 6% !important;
                position: fixed !important;
                right: 6% !important;
            }
        }

        .cart-dropdown-wrap {
            max-height: 400px;
            overflow-y: scroll;
        }

        .search-container {
            display: none;
        }

        #search-input-normal {
            border-color: #333 !important;
            border-radius: 3px !important;
            border-width: 1px !important;
            background-color: {{ $gs->colors }} !important;

        }

        .tt-hint {
            opacity: 0 !important;
        }

        .toast-success {
            background-color: #4caf50 !important;
            /* Custom green */
            color: white !important;
        }

        .toast-error {
            background-color: #f44336 !important;
            /* Custom red */
            color: white !important;
        }

        .change-color {
            background-color: #0E93B1 !important;
        }
    </style>
</head>

<body>
    {{-- <a href="https://api.whatsapp.com/send?phone=+8613610009014" class="floatqq whatsapp" target="_blank" rel="noopener"
        data-track-event="click" data-track-action="link_clicked" idfm="1091294661">
        <img style="margin-top: 12px; margin-left: 2px;" alt="marhabauae" class="phone-icon" width="35"
            src="{{ asset('assets/front/imgs/theme/icons/whatsapp.svg') }}">
    </a> --}}
    <a href="https://wa.me/8613610009048" class="floatqq whatsapp" target="_blank" rel="noopener"
        data-track-event="click" data-track-action="link_clicked" idfm="1091294661">
        <img style="margin-top: 11px; margin-left: 2px;width: 28px;" alt="marhabauae" class="phone-icon" width="35"
            src="{{ asset('assets/front/imgs/theme/icons/whatsapp.svg') }}">
    </a>

    @if (auth('web')->check())
        @include('front.chatbot')
    @else
        @include('front.chatbot-login')
    @endif

    {{-- <a href="https://apps.apple.com/ae/app/mm8/id6642675276" class="floatqq whatsapp" target="_blank" rel="noopener"
        data-track-event="click" data-track-action="link_clicked" idfm="1091294661">
        <img style="margin-top: 12px; margin-left: 2px;" alt="marhabauae" class="phone-icon" width="35"
            src="{{ asset('assets/front/imgs/theme/icons/whatsapp.svg') }}">
    </a> --}}
    <a href="tel:+ 971 557543362" class="floatqq phone" target="_blank" rel="noopener" data-track-event="click"
        data-track-action="link_clicked" idfm="1091294661">
        <img style="margin-top: 12px; margin-left: 2px;" alt="mm8market" class="phone-icon" width="35"
            src="{{ asset('assets/front/imgs/theme/icons/phone.png') }}">
    </a>

    <header class="header-area header-style-3 header-height-2">
        <div class="header-top header-top-ptb-1 d-none d-lg-block" style= "background-color:{{ $gs->colors }}">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-4">
                        <div class="header-info">
                            <ul>
                                <li>
                                    <i class="fi-rs-smartphone" style= "color:#333"></i>
                                    <a href="tel:{{ $gs->header_phone }}" target="_blank"
                                        style= "color:#333">{{ $gs->header_phone }}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-4">
                    </div>
                    <div class="col-xl-3 col-lg-4">
                        <div class="header-info header-info-right">
                            <ul>
                                <li>
                                    <a class="language-dropdown-active"
                                        href="{{ LaravelLocalization::getLocalizedURL('en') }}" style= "color:#333">
                                        <i class="fi-rs-world" style= "color:#333"></i>
                                        English
                                        <i class="fi-rs-angle-small-down" style= "color:#333"></i>
                                    </a>
                                    <ul class="language-dropdown" style="color:#333">
                                        <li>
                                            <a href="{{ LaravelLocalization::getLocalizedURL('ar') }}"
                                                style= "color:#333">
                                                <img src="{{ asset('assets/front/imgs/theme/flag-ar.png') }}"
                                                    alt="">Arabic
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                @if (Auth::guard('web')->check())
                                    <li>
                                        <a class="language-dropdown-active" style="color:#333">
                                            <i class="fi-rs-user" style="color:#333"></i>
                                            {{ trans('front.F075') . ' ' . Auth::guard('web')->user()->name }}
                                            <i class="fi-rs-angle-small-down" style= "color:#333"></i>
                                        </a>
                                        <ul class="language-dropdown" style= "color:#333">
                                            <li><a href="{{ route('user-profile') }}"
                                                    style= "color:#333">{{ trans('front.F002') }}</a>
                                            </li>

                                            <li><a href="{{ route('user-logout') }}"
                                                    style= "color:#333">{{ trans('front.F003') }}</a>
                                            </li>

                                        </ul>
                                    </li>
                                @else
                                    <i class="fi-rs-user" style= "color:#333"></i>
                                    <a href="{{ route('user.login') }}"
                                        style= "color:#333">{{ trans('front.F004') }}</a>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="header-middle header-middle-ptb-1 d-none d-lg-block" style="background-color: {{ $gs->colors }}">
            <div class="container">
                <div class="header-wrap">
                    <div class="logo logo-width-1">
                        <a href="{{ url(app()->getLocale() === 'ar' ? url('ar') : url('en')) }}">
                            <img src="{{ asset('assets/images/' . $gs->logo) }}" alt="">
                        </a>
                    </div>

                    <div class="header-right">
                        <div class="search-style-2" style="max-width: 1000px !important ; margin-left:0 !important"
                            style= "background-color:{{ $gs->colors }}" !important>
                            <form action="#" method="post" style="border-color:{{ $gs->colors }} !important">
                                {{ csrf_field() }}
                                <input id="search-input-normal" type="text" name="productName"
                                    class="form-control" placeholder="{{ trans('front.F171') }}"
                                    style="border-radius: 6px !important">
                            </form>
                        </div>

                        <div class="header-action-right">
                            @if (Auth::guard('web')->check())
                                <div class="header-action-2">
                                    <div class="header-action-icon-2">
                                        <a href="#">
                                            <img class="svgInject" alt="Evara"
                                                src="{{ asset('assets/front/imgs/theme/icons/bell.svg') }}">
                                            <span class="pro-count blue change-color">
                                                @if (isset($notifications) && $notifications != [])
                                                    {{ $notifications?->filter(function ($notification) {return $notification?->is_read == 0;})->count() }}
                                            </span>
                                        @else
                                            0
                            @endif
                            </a>
                            @if (isset($notifications))
                                <div class="cart-dropdown-wrap notification-card cart-dropdown-hm2">
                                    <ul style="text-align: center">
                                        @foreach ($notifications as $key => $notification)
                                            @if ($notification->read == 1)
                                                <li
                                                    style="margin: 0 0 5px !important;justify-content: center;opacity: 0.8;">
                                                    <div class="shopping-cart-title">
                                                        <a href="#">
                                                            <h4>
                                                                {{ $notification->message }}
                                                            </h4>
                                                            <p>
                                                                {{ Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $notification->created_at)->diffForHumans() }}
                                                            </p>
                                                        </a>

                                                    </div>
                                                </li>
                                                <hr>
                                            @else
                                                <li
                                                    style="margin: 0 0 5px !important;justify-content: center;border-radius:4px;">
                                                    <div class="shopping-cart-title">
                                                        <a href="#">
                                                            <h4>
                                                                {{ $notification->message }}
                                                            </h4>
                                                            <p>
                                                                {{ Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $notification->created_at)->diffForHumans() }}

                                                            </p>
                                                        </a>
                                                    </div>
                                                </li>
                                                <hr>
                                            @endif
                                        @endforeach
                                    </ul>

                                </div>
                            @endif
                        </div>
                        <div class="header-action-icon-2">
                            <a href="{{ route('wishlist.show') }}">
                                <img class="svgInject" alt="Evara"
                                    src="{{ asset('assets/front/imgs/theme/icons/icon-heart.svg') }}">
                                <span
                                    class="pro-count blue change-color">{{ isset($wishes) ? count($wishes) : 0 }}</span>
                            </a>
                        </div>
                        <div class="header-action-icon-2">
                            <a class="mini-cart-icon" href="{{ route('checkout.show') }}">
                                <img alt="Evara"
                                    src="{{ asset('assets/front/imgs/theme/icons/icon-cart-white.svg') }}">
                                <span
                                    class="pro-count blue change-color">{{ isset($cartItems) ? $cartItems->count() : 0 }}</span>
                            </a>
                            @if (isset($cartItems))
                                <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                    <ul>
                                        @foreach ($cartItems as $key => $item)
                                            <li>
                                                <div class="shopping-cart-img">
                                                    <a href="{{ route('checkout.show') }}">
                                                        <img alt="Evara"
                                                            src="{{ asset('assets/images/products/' . $item->product->photo) }}">
                                                    </a>
                                                </div>
                                                <div class="shopping-cart-title">
                                                    <h4>
                                                        @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                            <a
                                                                href="{{ route('checkout.show') }}">{{ $item->product->name_ar }}</a>
                                                        @else
                                                            <a
                                                                href="{{ route('checkout.show') }}">{{ $item->product->name }}</a>
                                                        @endif
                                                    </h4>
                                                    <h4>
                                                        <span>{{ $item->quantity }} ×
                                                        </span>{{ $item->product->price }}
                                                    </h4>
                                                </div>
                                                <div class="shopping-cart-delete">
                                                    <a href="{{ route('cart.remove', $item->id) }}">
                                                        <i class="fi-rs-cross-small"></i>
                                                    </a>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="shopping-cart-footer">
                                        <div class="shopping-cart-total">
                                            @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                <h4
                                                    style="display: flex;justify-content: space-between;flex-direction: row-reverse;">
                                                    <span>{{ $total ?? ($cart->total ?? 0) }}</span>
                                                    <span>{{ trans('front.F007') }}</span>
                                                </h4>
                                            @else
                                                <h4 style="display: flex;justify-content: space-between;">
                                                    <span>{{ trans('front.F007') }}</span>
                                                    <span>{{ $total ?? ($cart->total ?? 0) }}</span>
                                                </h4>
                                            @endif
                                        </div>
                                        <div class="shopping-cart-button">
                                            <a href="{{ route('checkout.show') }}"
                                                class="outline">{{ trans('front.F006') }}</a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="header-action-2">
                        <div class="header-action-icon-2">
                            <a class="mini-cart-icon" href="{{ route('checkout.show') }}">
                                <img alt="Evara"
                                    src="{{ asset('assets/front/imgs/theme/icons/icon-cart-white.svg') }}">
                                <span class="pro-count blue change-color">
                                    @if (isset($cartItems))
                                        {{ isset($cartItems) ? $cartItems->count() : 0 }}
                                    @endif
                                </span>
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        </div>
        </div>
        <div class="header-bottom header-bottom-bg-color sticky-bar"
            style= "background-color:{{ $gs->colors }} !important; border-bottom:{{ $gs->colors }} !important">
            <div class="container">
                <div class="header-wrap header-space-between position-relative  main-nav"
                    style= "background-color:{{ $gs->colors }}">
                    <div class="header-action-2 d-block d-sm-none" style="display: none !important">
                        <div class="header-action-right d-block d-lg-none">
                            <div class="header-action-icon-2 d-block d-lg-none">
                                <div class="burger-icon burger-icon-white">
                                    <span class="burger-icon-top"></span>
                                    <span class="burger-icon-mid"></span>
                                    <span class="burger-icon-bottom"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="logo logo-width-1 d-block d-lg-none">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('assets/images/' . $gs->logo) }}" alt="">
                        </a>
                    </div>
                    <div class="header-nav d-none d-lg-flex">
                        <div class="main-categori-wrap d-none d-lg-block">
                            <a class="categori-button-active" href="#">
                                <span class="fi-rs-apps p-2"></span>{{ trans('front.F008') }}
                            </a>
                            <div class="categori-dropdown-wrap categori-dropdown-active-large">
                                <ul>
                                    @foreach ($categories as $category)
                                        @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                            <li><a
                                                    href="{{ route('category.show', $category->name) }}">{{ $category->name_ar }}</a>
                                            </li>
                                        @else
                                            <li><a
                                                    href="{{ route('category.show', $category->name) }}">{{ $category->name }}</a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block">
                            <nav>
                                <ul>
                                    <li>
                                        <a class="active"
                                            href="{{ url(app()->getLocale() === 'ar' ? url('ar') : url('en')) }}">{{ trans('front.F009') }}
                                            </i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('front.about') }}">{{ trans('front.F010') }}</a>
                                    </li>
                                    <li>
                                        <a href="#">{{ trans('front.F068') }}
                                            <i class="fi-rs-angle-down"></i>
                                        </a>
                                        <ul class="sub-menu">
                                            <li><a href="{{ route('front.contact') }}">{{ trans('front.F011') }}</a>
                                            </li>
                                            <li><a href="{{ route('front.blog') }}">{{ trans('front.F157') }}</a>
                                            </li>

                                            <li><a href="{{ route('user.login') }}">{{ trans('front.F004') }}</a>
                                            </li>
                                            <li><a href="{{ route('front.policy') }}">{{ trans('front.F012') }}</a>
                                            </li>
                                            <li><a href="{{ route('front.term') }}">{{ trans('front.F013') }}</a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="d-block d-lg-none">
                        <div class="col-xl-3 col-lg-4">

                            @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                <a class="text-white" href="{{ LaravelLocalization::getLocalizedURL('en') }}"
                                    style= "color:#333 !important"> <i class="fi-rs-world"></i>
                                    English </a>
                            @else
                                <a class="text-white" href="{{ LaravelLocalization::getLocalizedURL('ar') }}"
                                    style= "color:#333 !important"> <i class="fi-rs-world"></i>
                                    Arabic </a>
                            @endif

                        </div>
                    </div>
                    <div class="d-block d-lg-none">
                        <div class="header-action-right">
                            @if (Auth::guard('web')->check())
                                <div class="header-action-2">
                                    <div class="header-action-icon-2">
                                        <a href="#">
                                            <img class="svgInject" alt="Evara"
                                                src="{{ asset('assets/front/imgs/theme/icons/bell.svg') }}">
                                            <span class="pro-count blue change-color">
                                                @if (isset($notifications) && $notifications != [])
                                                    {{ $notifications->filter(function ($notification) {return $notification->is_read == 0;})->count() }}
                                            </span>
                                        @else
                                            0
                            @endif
                            </a>
                            @if (isset($notifications))
                                <div class="cart-dropdown-wrap notification-card cart-dropdown-hm2">
                                    <ul style="text-align: center">
                                        @foreach ($notifications as $key => $notification)
                                            @if ($notification->read == 1)
                                                <li
                                                    style="margin: 0 0 5px !important;justify-content: center;opacity: 0.8;">
                                                    <div class="shopping-cart-title">
                                                        <a href="#">
                                                            <h4>
                                                                {{ $notification->message }}
                                                            </h4>
                                                            <p>
                                                                {{ Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $notification->created_at)->diffForHumans() }}
                                                            </p>
                                                        </a>

                                                    </div>
                                                </li>
                                                <hr>
                                            @else
                                                <li
                                                    style="margin: 0 0 5px !important;justify-content: center;border-radius:4px;">
                                                    <div class="shopping-cart-title">
                                                        <a href="#">
                                                            <h4>
                                                                {{ $notification->message }}
                                                            </h4>
                                                            <p>
                                                                {{ Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $notification->created_at)->diffForHumans() }}

                                                            </p>
                                                        </a>
                                                    </div>
                                                </li>
                                                <hr>
                                            @endif
                                        @endforeach
                                    </ul>

                                </div>
                            @endif
                        </div>
                        <div class="header-action-icon-2">
                            <a href="{{ route('wishlist.show') }}">
                                <img class="svgInject" alt="Evara"
                                    src="{{ asset('assets/front/imgs/theme/icons/icon-heart.svg') }}">
                                <span
                                    class="pro-count blue change-color">{{ isset($wishes) ? count($wishes) : 0 }}</span>
                            </a>
                        </div>
                        <div class="header-action-icon-2">
                            <a class="mini-cart-icon" href="{{ route('checkout.show') }}">
                                <img alt="Evara"
                                    src="{{ asset('assets/front/imgs/theme/icons/icon-cart-white.svg') }}">
                                <span
                                    class="pro-count blue change-color">{{ isset($cartItems) ? $cartItems->count() : 0 }}</span>
                            </a>
                            @if (isset($cartItems))
                                <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                    <ul>
                                        @foreach ($cartItems as $key => $item)
                                            <li>
                                                <div class="shopping-cart-img">
                                                    <a href="{{ route('checkout.show') }}"><img alt="Evara"
                                                            src="{{ asset('assets/images/products/' . $item->product->photo) }}"></a>
                                                </div>
                                                <div class="shopping-cart-title">
                                                    <h4>
                                                        @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                            <a
                                                                href="{{ route('checkout.show') }}">{{ $item->product->name_ar }}</a>
                                                        @else
                                                            <a
                                                                href="{{ route('checkout.show') }}">{{ $item->product->name }}</a>
                                                        @endif
                                                    </h4>
                                                    <h4>
                                                        <span>{{ $item->quantity }} ×
                                                        </span>{{ $item->product->price }}
                                                    </h4>
                                                </div>
                                                <div class="shopping-cart-delete">
                                                    <a href="{{ route('cart.remove', $item->id) }}">
                                                        <i class="fi-rs-cross-small"></i>
                                                    </a>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="shopping-cart-footer">
                                        <div class="shopping-cart-total">
                                            <h4>{{ trans('front.F007') }}
                                                <span>{{ $total ?? ($cart->total ?? 0) }}</span>
                                            </h4>
                                        </div>
                                        <div class="shopping-cart-button">
                                            <a href="{{ route('checkout.show') }}"
                                                class="outline">{{ trans('front.F006') }}</a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="header-action-2">
                        <div class="header-action-icon-2">
                            <a class="mini-cart-icon" href="{{ route('checkout.show') }}">
                                <img alt="Evara"
                                    src="{{ asset('assets/front/imgs/theme/icons/icon-cart-white.svg') }}">
                                <span class="pro-count blue change-color">
                                    @if (isset($cartItems))
                                        {{ isset($cartItems) ? $cartItems->count() : 0 }}
                                    @endif
                                </span>
                            </a>

                        </div>
                        @endif
                    </div>
                </div>

                <div class="hotline d-none d-lg-block">
                    <p><i class="fi-rs-headset"></i><span>{{ trans('front.F122') }}</span> {{ $gs->header_phone }}
                    </p>
                </div>

            </div>
        </div>
        </div>
    </header>

    <div class="mobile-header-active mobile-header-wrapper-style">
        <div class="mobile-header-wrapper-inner">
            <div class="mobile-header-top">
                <div class="header-info header-info-right">
                    <ul>
                        <li>
                            <a class="language-dropdown-active">
                                <i class="fi-rs-world"></i>
                                <i class="fi-rs-angle-small-down"></i>
                            </a>
                            <ul class="language-dropdown">
                                <li>
                                    <a href="{{ LaravelLocalization::getLocalizedURL('ar') }}">
                                        <img src="{{ asset('assets/front/imgs/theme/flag-ar.png') }}"
                                            alt="">
                                        Arabic
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ LaravelLocalization::getLocalizedURL('en') }}">
                                        <img src="{{ asset('assets/front/imgs/theme/flag-ar.png') }}"
                                            alt="">English
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
                <div class="header-action-right">
                    @if (Auth::guard('web')->check())
                        <div class="header-action-2">
                            <div class="header-action-icon-2">
                                <a href="{{ route('wishlist.show') }}">
                                    <img class="svgInject" alt="Evara"
                                        src="{{ asset('assets/front/imgs/theme/icons/icon-heart.svg') }}">
                                    <span
                                        class="pro-count blue change-color">{{ isset($wishes) ? count($wishes) : 0 }}</span>
                                </a>
                            </div>
                            <div class="header-action-icon-2">
                                <a class="mini-cart-icon" href="{{ route('checkout.show') }}">
                                    <img alt="Evara"
                                        src="{{ asset('assets/front/imgs/theme/icons/icon-cart.svg') }}">
                                    <span
                                        class="pro-count blue change-color">{{ isset($cartItems) ? $cartItems->count() : 0 }}</span>
                                </a>
                                @if (isset($cartItems))
                                    <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                        <ul>
                                            @foreach ($cartItems as $key => $item)
                                                <li>
                                                    <div class="shopping-cart-img">
                                                        <a href="{{ route('checkout.show') }}"><img alt="Evara"
                                                                src="{{ asset('assets/images/products/' . $item->product->photo) }}"></a>
                                                    </div>
                                                    <div class="shopping-cart-title">
                                                        <h4>
                                                            @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                                <a
                                                                    href="{{ route('checkout.show') }}">{{ $item->product->name_ar }}</a>
                                                            @else
                                                                <a
                                                                    href="{{ route('checkout.show') }}">{{ $item->product->name }}</a>
                                                            @endif
                                                        </h4>
                                                        <h4>
                                                            <span>{{ $item->quantity }} ×
                                                            </span>{{ $item->product->price }}
                                                        </h4>
                                                    </div>
                                                    <div class="shopping-cart-delete">
                                                        <a href="{{ route('cart.remove', $item->id) }}">
                                                            <i class="fi-rs-cross-small"></i>
                                                        </a>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="shopping-cart-footer">
                                        <div class="shopping-cart-total">
                                            <h4>{{ trans('front.F007') }}
                                                <span>{{ $total ?? ($cart->total ?? 0) }}</span>
                                            </h4>
                                        </div>
                                        <div class="shopping-cart-button">
                                            <a href="{{ route('checkout.show') }}"
                                                class="outline">{{ trans('front.F006') }}</a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="header-action-2">
                            <div class="header-action-icon-2">
                                <a class="mini-cart-icon" href="{{ route('checkout.show') }}">
                                    <img alt="Evara"
                                        src="{{ asset('assets/front/imgs/theme/icons/icon-cart-white.svg') }}">
                                    <span class="pro-count blue change-color">
                                        @if (isset($cartItems))
                                            {{ isset($cartItems) ? $cartItems->count() : 0 }}
                                        @endif
                                    </span>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="mobile-menu-close close-style-wrap close-style-position-inherit">
                    <button class="close-style search-close">
                        <i class="icon-top"></i>
                        <i class="icon-bottom"></i>
                    </button>
                </div>
            </div>

            <div class="mobile-header-content-area" style="background-color:{{ $gs->colors }}">
                <div class="search-style-2" style="background-color:{{ $gs->colors }}">
                </div>
                <div class="mobile-menu-wrap mobile-header-border" style= "background-color:{{ $gs->colors }}">
                    <nav>
                        <ul class="mobile-menu">
                            <li class="menu-item-has-children"><a>{{ trans('front.F009') }}</a>
                            <li>
                                <a href="{{ route('front.about') }}">{{ trans('front.F010') }}</a>
                            </li>
                            <li><a href="{{ route('front.contact') }}">{{ trans('front.F011') }}</a></li>
                            <li><a href="{{ route('front.blog') }}">{{ trans('front.F157') }}</a>
                            </li>
                            <li><a href="{{ route('front.policy') }}">{{ trans('front.F012') }}</a></li>
                            <li><a href="{{ route('front.term') }}">{{ trans('front.F013') }}</a></li>
                            @if (Auth::guard('web')->check())
                                <li><a href="{{ route('user-profile') }}">{{ trans('front.F002') }}</a></li>
                                <li><a href="{{ route('user-logout') }}">{{ trans('front.F003') }}</a></li>
                            @else
                                <li><a href="{{ route('user.login') }}">{{ trans('front.F004') }}</a></li>
                            @endif
                        </ul>
                    </nav>
                </div>
                <div class="mobile-header-info-wrap mobile-header-border">
                    <div class="single-mobile-header-info mt-30">
                        <a href="https://goo.gl/maps/uJFXhvWbv5u9bNQv5" target="_blank"> {{ trans('front.F001') }}
                        </a>
                    </div>

                    <div class="single-mobile-header-info">
                        <a href="tel:{{ $gs->header_phone }}" target="_blank">{{ $gs->header_phone }} </a>
                    </div>
                </div>
                <div class="mobile-social-icon">
                    <h5 class="mb-15 text-grey-4">Follow Us</h5>
                    @if (isset($ss) && $ss->f_status)
                        <a href="{{ $ss->facebook }}"><img
                                src="{{ asset('assets/front/imgs/theme/icons/icon-facebook.svg') }}"
                                alt=""></a>
                    @endif
                    @if (isset($ss) && $ss->instagram_status)
                        <a href="#"><img src="{{ asset('assets/front/imgs/theme/icons/icon-instagram.svg') }}"
                                alt=""></a>
                    @endif
                    @if (isset($ss) && $ss->snapchat_status)
                        <a href="#"><img src="{{ asset('assets/front/imgs/theme/icons/snapchat.svg') }}"
                                alt=""></a>
                    @endif

                </div>
            </div>
        </div>
    </div>

    @yield('content')
    <hr>

    <footer class="main">
        <section class="section-padding footer-mid">
            <div class="container pt-15">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="widget-about font-md mb-md-5 mb-lg-0">
                            <div class="logo logo-width-1 wow fadeIn animated">
                                <a>
                                    <img src="{{ asset('assets/images/' . $gs->footer_logo) }}" alt="">
                                </a>
                            </div>
                            <h5 class="mt-20 mb-10 fw-600 text-grey-4 wow fadeIn animated">{{ trans('front.F011') }}
                            </h5>
                            <p class="wow fadeIn animated">
                                <strong>{{ trans('front.F038') }}: </strong> {{ $gs->header_phone }}
                            </p>
                            <p class="wow fadeIn animated">
                                <strong>{{ trans('front.F039') }}: </strong>10:00 - 18:00, {{ trans('front.F066') }}
                                - {{ trans('front.F067') }}

                            </p>
                            <h5 class="mb-10 mt-30 fw-600 text-grey-4 wow fadeIn animated">Follow Us</h5>
                            <div class="mobile-social-icon wow fadeIn animated mb-sm-5 mb-md-0">
                                @if (isset($ss) && $ss->f_status)
                                    <a href="{{ $ss->facebook }}">
                                        <img src="{{ $ss->facebook_icon ? asset('assets/images/' . $ss->facebook_icon) : asset('assets/front/imgs/theme/icons/icon-facebook.svg') }}"
                                            alt="">
                                    </a>
                                @endif

                                @if (isset($ss) && $ss->snapchat_status)
                                    <a href="{{ $ss->snapchat }}">
                                        <img src="{{ $ss->snapchat_icon ? asset('assets/images/' . $ss->snapchat_icon) : asset('assets/front/imgs/theme/icons/snapchat.svg') }}"
                                            alt="">
                                    </a>
                                @endif

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4">
                        <h5 class="widget-title wow fadeIn animated">{{ trans('front.F010') }}</h5>
                        <ul class="footer-list wow fadeIn animated mb-sm-5 mb-md-0">
                            <li><a href="{{ route('front.about') }}">{{ trans('front.F010') }}</a></li>
                            <li><a href="{{ route('front.policy') }}">{{ trans('front.F012') }}</a></li>
                            <li><a href="{{ route('front.term') }}">{{ trans('front.F013') }}</a></li>
                            <li><a href="{{ route('front.contact') }}">{{ trans('front.F011') }}</a></li>
                            <li><a href="{{ route('front.blog') }}">{{ trans('front.F157') }}</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-4 col-md-4">
                        <div class="row">
                            <div class="btndownloaddiv"
                                style="justify-content: center;align-items: center;margin-top: 15px;display: flex;">
                                <a target="_blank"
                                    href="https://play.google.com/store/apps/details?id=technocode.mm8.com"
                                    class="button googlebtn button"
                                    style="margin-left: 15px;margin-right: 15px;color: #000;text-align: center;background-color: rgba(0, 0, 0, 0);border: 2px solid #000;border-radius: 20px;padding-left: 25px;padding-right: 25px;">
                                    <svg id="google-play-icon-svgrepo-com" style="height: 20px;width: 20px;"
                                        xmlns="http://www.w3.org/2000/svg" width="48.023" height="51.319"
                                        viewBox="0 0 48.023 51.319">
                                        <path id="Path_31889" data-name="Path 31889"
                                            d="M154.172,109.422c6.091-3.344,10.708-5.893,11.106-6.091,1.273-.677,2.588-2.469,0-3.861-.836-.438-5.334-2.907-11.106-6.091l-8,8.081Z"
                                            transform="translate(-118.743 -75.858)" fill="#ffd900"></path>
                                        <path id="Path_31890" data-name="Path 31890"
                                            d="M35.871,136.444,10.394,162.121a3.39,3.39,0,0,0,2.069-.517c1.671-.915,19.387-10.589,31.41-17.2Z"
                                            transform="translate(-8.444 -110.842)" fill="#f43249"></path>
                                        <path id="Path_31891" data-name="Path 31891"
                                            d="M35.7,25.6l8-8.041S14.084,1.4,12.292.444a3.1,3.1,0,0,0-2.109-.4Z"
                                            transform="translate(-8.272 0)" fill="#00ee76"></path>
                                        <path id="Path_31892" data-name="Path 31892"
                                            d="M27.428,25.793,1.911.234C.875.474,0,1.388,0,3.259V48.444c0,1.713.677,2.946,1.95,3.065Z"
                                            transform="translate(0 -0.19)" fill="#00d3ff"></path>
                                    </svg>
                                    {{ __('front.google_play') }}
                                </a>
                                <a target="_blank" href="https://apps.apple.com/ae/app/mm8/id6642675276"
                                    onMouseOver="this.style.color='white'" onMouseOut="this.style.color='white'"
                                    class="button applebtn button"
                                    style="margin-left: 15px;margin-right: 15px;background-color: #313131;border: 2px solid #313131;border-radius: 20px;padding-left: 25px;padding-right: 25px;">
                                    <svg id="XMLID_228_" style="height: 20px;width: 20px;"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 42.769 52.336">
                                        <path id="XMLID_229_"
                                            d="M30.082,79.149c-4.425,7.678-1.612,19.33,3.281,26.394,2.442,3.532,4.915,6.7,8.3,6.7.064,0,.128,0,.193,0a10.252,10.252,0,0,0,3.853-1.027,10.55,10.55,0,0,1,4.564-1.082,9.922,9.922,0,0,1,4.344,1.047,9.2,9.2,0,0,0,4.162,1c3.815-.071,6.157-3.492,8.224-6.51a28.858,28.858,0,0,0,3.6-7.38l.015-.046a.429.429,0,0,0-.228-.526l-.031-.013a10.935,10.935,0,0,1-6.627-10.014,11.256,11.256,0,0,1,5.319-9.41l.042-.026a.429.429,0,0,0,.122-.6,12.379,12.379,0,0,0-9.736-5.287c-.277-.028-.562-.042-.849-.042a16.972,16.972,0,0,0-6.111,1.526,9.822,9.822,0,0,1-2.927.875,9.577,9.577,0,0,1-3.028-.885,14.671,14.671,0,0,0-5.337-1.355H41.1A13.086,13.086,0,0,0,30.082,79.149Z"
                                            transform="translate(-27.875 -59.91)" fill="#fff"></path>
                                        <path id="XMLID_230_"
                                            d="M160,0a11.95,11.95,0,0,0-7.889,4.047,11.2,11.2,0,0,0-2.834,8.3.429.429,0,0,0,.392.371c.183.014.369.021.555.022a10.108,10.108,0,0,0,7.446-3.819,11.8,11.8,0,0,0,2.774-8.54A.432.432,0,0,0,160,0Z"
                                            transform="translate(-128.39 0)" fill="#fff"></path>
                                    </svg>
                                    {{ __('front.apple_store') }}
                                </a>
                            </div>
                        </div>

                        <h5 class="widget-title wow fadeIn animated">{{ trans('front.F040') }}</h5>
                        <ul class="footer-list wow fadeIn animated">
                            <li><a href="{{ route('user.login') }}">{{ trans('front.F004') }}</a></li>
                            {{-- <li><a href="https://sub.tas-jeel.com/">{{ trans('front.F215') }}</a></li> --}}
                        </ul>
                        <div class="row mt-4">
                            <div class="col-2 d-flex mb-2">
                                <img style="width:40px" class="svg-icon img-fluid"
                                    src="{{ asset('assets/images/icons/visa.svg') }}" />
                            </div>
                            <div class="col-2 d-flex mb-2">
                                <img style="width:40px" class="svg-icon img-fluid"
                                    src="{{ asset('assets/images/icons/mastercard.svg') }}" alt="Icon 1">
                            </div>
                            <div class="col-2 d-flex mb-2">
                                <img style="width:40px" class="svg-icon img-fluid"
                                    src="{{ asset('assets/images/icons/amex.svg') }}" alt="Icon 1">
                            </div>
                            <div class="col-2 d-flex mb-2">
                                <img style="width:40px" class="svg-icon img-fluid"
                                    src="{{ asset('assets/images/icons/samsung-pay.svg') }}" alt="Icon 1">
                            </div>
                            <div class="col-2 d-flex mb-2">
                                <img style=" width:40px" class="svg-icon img-fluid"
                                    src="{{ asset('assets/images/icons/apple-pay.svg') }}" alt="Icon 1">
                            </div>
                            <div class="col-2 d-flex mb-2">
                                <img style="border-radius:50%; width:40px" class="svg-icon img-fluid"
                                    src="{{ asset('assets/images/icons/tabby.svg') }}" alt="Icon 1">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="container pb-20 wow fadeIn animated">
            <div class="row">
                <div class="col-12 mb-20">
                    <div class="footer-bottom"></div>
                </div>
                <div class="col-lg-6">
                    <p class="float-md-left font-sm text-muted mb-0">&copy; 2024, <strong
                            class="text-brand">TechnoCode </strong> </p>
                </div>
                <div class="col-lg-6">
                    <p class="text-lg-end text-start font-sm text-muted mb-0">
                        Designed by <a href="http://etechnocode.com" target="_blank">etechnocode.com</a>. All rights
                        reserved
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <section class=" mobile_bottom_nav d-md-none d-lg-none">
        <div class="bottom-nav">
            <a href="{{ route('home') }}" class="nav-link">
                <i class="fa fa-home"></i>
                <span>{{ trans('front.F009') }}</span>
            </a>
            <a href="{{ route('categories') }}" class="nav-link">
                <i class="fa fa-list"></i>
                <span>{{ trans('front.F115') }}</span>
            </a>
            @if (Auth::guard('web')->check())
                <a href="{{ route('notifications') }}" class="nav-link">
                    <i class="fa fa-bell"></i>
                    <span>{{ trans('front.F205') }}</span>
                </a>
            @else
                <a href="{{ route('user.login') }}" class="nav-link">
                    <i class="fa fa-bell"></i>
                    <span>{{ trans('front.F205') }}</span>
                </a>
            @endif
            @if (Auth::guard('web')->check())
                <a href="{{ route('user-profile') }}" class="nav-link">
                    <i class="fa fa-user"></i>
                    <span>{{ trans('front.F204') }}</span>
                </a>
                <a href="{{ route('user-logout') }}" class="nav-link">
                    <i class="fi-rs-sign-out"></i>
                    <span>{{ trans('front.F003') }}</span>
                </a>
            @else
                <a href="{{ route('user.login') }}" class="nav-link">
                    <i class="fa fa-user"></i>
                    <span>{{ trans('front.F204') }}</span>
                </a>
            @endif
            <a href="{{ route('checkout.show') }}" class="nav-link">
                <i class="fa fa-shopping-cart"></i>
                <span>{{ trans('front.F174') }}</span>
            </a>
        </div>

    </section>

    <script src="{{ asset('/assets/front/js/vendor/modernizr-3.6.0.min.js') }}"></script>
    <script src="{{ asset('/assets/front/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('/assets/front/js/vendor/jquery-migrate-3.3.0.min.js') }}"></script>
    <script src="{{ asset('/assets/front/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/slick.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/jquery.syotimer.min.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/wow.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/jquery-ui.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/magnific-popup.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/select2.min.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/waypoints.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/counterup.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/images-loaded.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/isotope.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/scrollup.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/jquery.vticker-min.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/jquery.theia.sticky.js') }}"></script>
    <script src="{{ asset('/assets/front/js/plugins/jquery.elevatezoom.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        function showToastr(type) {
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right"
            };
            if (type === 'success') {
                toastr.success("This is a success message!");
            } else if (type === 'error') {
                toastr.error("This is an error message!");
            }
        }
    </script>

    <script src="{{ asset('/assets/front/js/main.min.js') }}"></script>

    @if (app()->getLocale() == 'ar')
        <script src="{{ asset('assets/front/js/shop-ar.js') }}"></script>
    @else
        <script src="{{ asset('assets/front/js/shop.js') }}"></script>
    @endif

    <script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>

    @if (auth('web')->check())
        <script src="{{ asset('assets/front/js/chatbot.js') }}"></script>

        <script>
            const firebaseConfig = {
                apiKey: "{{ config('services.firebase.apiKey') }}",
                authDomain: "{{ config('services.firebase.authDomain') }}",
                projectId: "{{ config('services.firebase.projectId') }}",
                storageBucket: "{{ config('services.firebase.storageBucket') }}",
                messagingSenderId: "{{ config('services.firebase.messagingSenderId') }}",
                appId: "{{ config('services.firebase.appId') }}",
                measurementId: "{{ config('services.firebase.measurementId') }}",
                databaseURL: "{{ config('services.firebase.databaseURL') }}",
            };

            var userEmail = "{{ auth('web')->user()->email }}";
            var userPhone = "{{ auth('web')->user()->country_code . auth('web')->user()->phone }}";
            var userName = "{{ auth('web')->user()->name }}";
            var userId = "{{ auth('web')->user()->id }}";
            var userPhoto = "{{ asset('assets/front/imgs/chat/userPhoto.jpg') }}";
            var supportPhoto = "{{ asset('assets/front/imgs/chat/supportPhoto.jpg') }}";
        </script>

        {{-- <script type="module" src="{{ asset('assets/front/js/firebase.js') }}"></script> --}}

        <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
        <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-firestore.js"></script>

        <script src="{{ asset('assets/front/js/firebase.8.10.1.js') }}"></script>
    @endif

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

            $("#search-input").typeahead({
                hint: true,
                highlight: true,
                minLength: 0
            }, {
                source: function(query, process) {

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

            jQuery(document).ready(function($) {

                // Handle key press event on the search input field
                $("#search-input-normal").keydown(function(event) {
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

                $("#search-input-normal").typeahead({
                    hint: true,
                    highlight: true,
                    minLength: 0
                }, {
                    source: function(query, process) {
                        return $.get(path, {
                            query: query
                        }, function(data) {
                            prod = data
                            return process(data);
                        });
                    },
                    templates: {
                        empty: function() {
                            var searchHistory = [];
                            var allData = [];

                            $.ajax({
                                url: path,
                                method: 'GET',
                                data: {
                                    query: $("#search-input-normal").val()
                                },
                                async: false,
                                success: function(data) {
                                    allData = data;
                                    console.log(allData)
                                    console.log($("#search-input-normal").val());
                                }
                            });
                            if (allData.length > 0) {
                                var historyHtml = allData.map(function(item) {
                                    var prodName = item.name;
                                    var url = "{{ URL('search/product') }}" + "/" +
                                        prodName;
                                    return '<div class="list-group-item"><a href="' +
                                        url +
                                        '">' +
                                        item.name + '</a></div>';

                                }).join('');

                                return '<div class="list-group search-results-dropdown">' +
                                    historyHtml +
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
                                        var url = "{{ URL('product') }}" + "/" +
                                            prodName;
                                        return '<div class="list-group-item"><a href="' +
                                            url +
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
                })

            });

            $('.nav-link').click(function() {
                $('.nav-link').removeClass('active'); // Remove 'active' class from all links
                $(this).addClass('active'); // Add 'active' class to the clicked link
            });
        });
    </script>

    @yield('scripts')

</body>

</html>
