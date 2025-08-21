<style>
    .change-color{
        background-color: #0E93B1 !important;
    }
</style>

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="google-site-verification" content="ox2BpzwtkYrct3pjdlsiysCLSGgQN52DHZnmidRfzdA" />
    <meta charset="utf-8">
    <title>{{ $gs->title }} </title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
     
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="{{ trans('front.F210')}}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta property="og:title" content="">
    <meta property="og:type" content="">
    <meta property="og:url" content="">
    <meta property="og:image" content="">
    

    
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('https://www.mm8market.com/assets/front/imgs/theme/marhabaLogo.png') }}">
    <!-- Template CSS -->
    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
        <link rel="stylesheet" href="{{ asset('/assets/front/css/main-ar.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('/assets/front/css/main-en.css') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('/assets/front/css/main.min.css') }}">
    <!-- Fontawesome -->
    <link rel="stylesheet" href="{{ asset('/assets/admin/css/fontawesome.css') }}">

    @yield('style')
    <style>
        @media only screen and (max-width: 480px) {

            .sticky-bar {
                background-color: {{$gs->colors}} !important;
            }

            .language-dropdown-active {
                color: white !important;
            }

            .language-dropdown {
                color: white !important;
            }
            .search-container {
                background-color: {{$gs->colors}} !important;
            }

            .search-input {
                height: 40px !important;
            }

            .search-style-2 form input {
               border-color: #333 !important;
                border-radius: 3px !important;
                border-width: 1px !important;
                background-color: {{$gs->colors}} !important;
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
                background-color: {{$gs->colors}} !important;
            }

            .language-dropdown-active {
                color: white !important;
            }

            .language-dropdown {
                color: white !important;
            }
            .search-container {
                background-color: {{$gs->colors}} !important;
            }

            .search-input {
                height: 40px !important;
            }

            .search-style-2 form input {
                border-color: #333 !important;
                border-radius: 3px !important;
                border-width: 1px !important;
                background-color: {{$gs->colors}} !important;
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
        #search-input-normal{
            border-color: #333 !important;
            border-radius: 3px !important;
            border-width: 1px !important;
            background-color: {{$gs->colors}} !important;
        
        }
        .tt-hint{
            opacity:0 !important;
        }
    </style>

</head>

<body>
    <!-- <a href="https://api.whatsapp.com/send/?phone=8613610009015" class="floatqq whatsapp" target="_blank" rel="noopener"
        data-track-event="click" data-track-action="link_clicked" idfm="1091294661">
        <img style="margin-top: 12px; margin-left: 2px;" alt="marhabauae" class="phone-icon" width="35"
            src="{{ asset('assets/front/imgs/theme/icons/whatsapp.svg') }}">
    </a> -->
    <!-- <a href="tel:+ 971 557543362" class="floatqq phone" target="_blank" rel="noopener" data-track-event="click"
        data-track-action="link_clicked" idfm="1091294661">
        <img style="margin-top: 12px; margin-left: 2px;" alt="mm8market" class="phone-icon" width="35"
            src="{{ asset('assets/front/imgs/theme/icons/phone.png') }}">
    </a> -->
    <header class="header-area header-style-3 header-height-2">
        <div class="header-top header-top-ptb-1 d-none d-lg-block"  style= "background-color:{{$gs->colors}}">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-4">
                        <!-- <div class="header-info">
                            <ul>
                                <li><i class="fi-rs-smartphone" style= "color:#333"></i> <a href="tel:{{$gs->header_phone}}" target="_blank" style= "color:#333">{{$gs->header_phone}}</a></li>
                    
                            </ul>
                        </div> -->
                    </div>
                    <div class="col-xl-6 col-lg-4">

                    </div>
                    <div class="col-xl-3 col-lg-4">
                        <div class="header-info header-info-right">
                            <ul>
                                <li>
                                    <a class="language-dropdown-active"
                                        href="{{ LaravelLocalization::getLocalizedURL('en') }}" style= "color:#333"> <i
                                            class="fi-rs-world" style= "color:#333"></i>
                                        English <i class="fi-rs-angle-small-down" style= "color:#333"></i></a>
                                    <ul class="language-dropdown" style= "color:#333">
                                        <li><a href="{{ LaravelLocalization::getLocalizedURL('ar') }}" style= "color:#333"><img
                                                    src="{{ asset('assets/front/imgs/theme/flag-ar.png') }}"
                                                    alt="">Arbic</a></li>

                                    </ul>
                                </li>

                                @if (Auth::guard('web')->check())
                                    <li>
                                        <a class="language-dropdown-active" style= "color:#333"> <i class="fi-rs-user" style= "color:#333"></i>
                                        
                                  
                                             {{ trans('front.F075') }}{{ Auth::guard('web')->user()->name }} 
                                           
                                            <i
                                                class="fi-rs-angle-small-down" style= "color:#333"></i></a>
                                        <ul class="language-dropdown" style= "color:#333">
                                            <li><a href="{{ route('user-profile') }}" style= "color:#333">{{ trans('front.F002') }}</a>
                                            </li>

                                            <li><a href="{{ route('user-logout') }}" style= "color:#333">{{ trans('front.F003') }}</a>
                                            </li>

                                        </ul>
                                    </li>
                                @else
                                    <i class="fi-rs-user" style= "color:#333"></i>
                                    <a href="{{ route('user.login') }}" style= "color:#333">{{ trans('front.F004') }}</a>
                                @endif



                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-middle header-middle-ptb-1 d-none d-lg-block" style="background-color: {{$gs->colors}}">
            <div class="container">
                <div class="header-wrap">
                    <div class="logo logo-width-1">
    <a href="{{ url(app()->getLocale() === 'ar' ? 'https://www.mm8market.com/ar' : 'https://www.mm8market.com/en') }}">
        <img src="{{ asset('assets/images/' . $gs->logo) }}" alt="">
    </a>
</div>

                    <div class="header-right" >
                        <div class="search-style-2" style="max-width: 1000px !important ; margin-left:0 !important" style= "background-color:{{$gs->colors}}" !important>
                           <form action="#" method="post" style="border-color:{{$gs->colors}} !important">
                                {{ csrf_field() }}
                                <input id="search-input-normal" type="text" name="productName" class="form-control"
                                    placeholder="{{ trans('front.F171') }}" style="border-radius: 6px !important">
                            </form>
                        </div>
                        
                        <div class="header-action-right">
                            @if (Auth::guard('web')->check())
                                
                                <div class="header-action-2">
                                    <div class="header-action-icon-2">
                                        <a href="#" >
                                            <img class="svgInject" alt="Evara"
                                                src="{{ asset('assets/front/imgs/theme/icons/notification.svg') }}">
                                            <span
                                                class="pro-count blue change-color">
                                                @if($notifications)
                                                
                                                {{ $notifications->filter(function ($notification) {return $notification->is_read == 0;})->count() }}</span>
                                                @else
                                                0
                                                @endif
                                        </a>
                                        @if ($notifications)
                                            <div class="cart-dropdown-wrap notification-card cart-dropdown-hm2"
                                                >
                                                <ul style="text-align: center">
                                                    @foreach ($notifications as $key => $notification)
                                                        {{-- @php

                                                            $yourDateVariable = $notification->created_at; // Replace this with your actual date variable
                                                            $formattedDate = Carbon::parse($yourDateVariable)->format('F jS Y, g:i:s A');
                                                        @endphp --}}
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
                                                src="{{ asset('assets/front/imgs/theme/icons/icon-heart-white.svg') }}">
                                            <span class="pro-count blue change-color">{{ count($wishes) }}</span>
                                        </a>
                                    </div>
                                    <div class="header-action-icon-2">
                                        <a class="mini-cart-icon" href="{{ route('checkout.show') }}">
                                            <img alt="Evara"
                                                src="{{ asset('assets/front/imgs/theme/icons/icon-cart-white.svg') }}">
                                            <span class="pro-count blue change-color">{{ count($cartItems) }}</span>
                                        </a>
                                        @if ($cartItems)

                                            <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                                <ul>
                                                    @foreach ($cartItems as $key => $item)
                                                        <li>
                                                            <div class="shopping-cart-img">
                                                                <a href="{{ route('checkout.show') }}"><img
                                                                        alt="Evara"
                                                                        src="{{ asset('assets/images/products/' . $item['photo']) }}"></a>
                                                            </div>
                                                            <div class="shopping-cart-title">
                                                                <h4>
                                                                    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                                        <a
                                                                            href="{{ route('checkout.show') }}">{{ $item['name_ar'] }}</a>
                                                                    @else
                                                                        <a
                                                                            href="{{ route('checkout.show') }}">{{ $item['name'] }}</a>
                                                                    @endif
                                                                </h4>
                                                                <h4><span>{{ $item['quantity'] }} ×
                                                                    </span>{{ $item['price'] }}</h4>
                                                            </div>
                                                            <div class="shopping-cart-delete">
                                                                <a
                                                                    href="{{ route('cart.remove', $item['cartItemId']) }}"><i
                                                                        class="fi-rs-cross-small"></i></a>
                                                            </div>
                                                        </li>
                                                        @if ($key == 1)
                                                        @break
                                                    @endif
                                                @endforeach
                                            </ul>
                                            <div class="shopping-cart-footer">
                                                <div class="shopping-cart-total">
                                                    <h4>{{ trans('front.F007') }} <span>{{ $cart->total }}</span>
                                                    </h4>
                                                </div>
                                                <div class="shopping-cart-button">
                                                    <a href="{{ route('checkout.show') }}"
                                                        class="outline">{{ trans('front.F006') }}</a>
                                                    <!--<a-->
                                                    <!--    href="{{ route('checkout.show') }}">{{ trans('front.F006') }}</a>-->
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="header-action-2" >
                                <div class="header-action-icon-2">
                                    <a class="mini-cart-icon" href="{{ route('checkout.show') }}">
                                        <img alt="Evara"
                                            src="{{ asset('assets/front/imgs/theme/icons/icon-cart-white.svg') }}">
                                        <span class="pro-count blue change-color">
                                            @if (isset($cart))
                                                {{ count($cart) }}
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
    <div class="header-bottom header-bottom-bg-color sticky-bar"  style= "background-color:{{$gs->colors}} !important; border-bottom:{{$gs->colors}} !important">
        <div class="container">
            <div class="header-wrap header-space-between position-relative  main-nav" style= "background-color:{{$gs->colors}}">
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
                    <a>                            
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

                                {{-- <li>
                                        <ul class="more_slide_open" style="display: none;">
                                            <li><a href="shop-grid-right.html"><i class="evara-font-desktop"></i>Beauty, Health</a></li>
                                            <li><a href="shop-grid-right.html"><i class="evara-font-cpu"></i>Bags and Shoes</a></li>
                                            <li><a href="shop-grid-right.html"><i class="evara-font-diamond"></i>Consumer Electronics</a></li>
                                            <li><a href="shop-grid-right.html"><i class="evara-font-home"></i>Automobiles & Motorcycles</a></li>
                                        </ul>
                                    </li> --}}
                            </ul>
                            {{-- <div class="more_categories">Show more...</div> --}}
                        </div>
                    </div>
                    <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block">
                        <nav>
                            <ul>
                                <li><a class="active" href="{{ url(app()->getLocale() === 'ar' ? 'https://www.mm8market.com/ar' : 'https://www.mm8market.com/en') }}">{{ trans('front.F009') }}
                                        </i></a>


                                </li>
                                <li>
                                    <a href="{{ route('front.about') }}">{{ trans('front.F010') }}</a>
                                </li>



                                <li><a href="#">{{ trans('front.F068') }} <i
                                            class="fi-rs-angle-down"></i></a>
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
                            <a class="text-white" href="{{ LaravelLocalization::getLocalizedURL('en') }}" style= "color:#333 !important"> <i
                                    class="fi-rs-world"></i>
                                English </a>
                        @else
                            <a class="text-white" href="{{ LaravelLocalization::getLocalizedURL('ar') }}" style= "color:#333 !important"> <i
                                    class="fi-rs-world"></i>
                                Arabic </a>
                        @endif

                    </div>
                </div>
                <div class="d-block d-lg-none">
                    <div class="header-action-right">
                        @if (Auth::guard('web')->check())
                            <div class="header-action-2">
                                <div class="header-action-icon-2">
                                        <a href="#" >
                                            <img class="svgInject" alt="Evara"
                                                src="{{ asset('assets/front/imgs/theme/icons/notification.svg') }}">
                                            <span
                                                class="pro-count blue change-color">
                                                @if($notifications)
                                                
                                                {{ $notifications->filter(function ($notification) {return $notification->is_read == 0;})->count() }}</span>
                                                @else
                                                0
                                                @endif
                                        </a>
                                        @if ($notifications)
                                            <div class="cart-dropdown-wrap notification-card cart-dropdown-hm2"
                                                >
                                                <ul style="text-align: center">
                                                    @foreach ($notifications as $key => $notification)
                                                        {{-- @php

                                                            $yourDateVariable = $notification->created_at; // Replace this with your actual date variable
                                                            $formattedDate = Carbon::parse($yourDateVariable)->format('F jS Y, g:i:s A');
                                                        @endphp --}}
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
                                            src="{{ asset('assets/front/imgs/theme/icons/icon-heart-white.svg') }}">
                                        <span class="pro-count blue change-color">{{ count($wishes) }}</span>
                                    </a>
                                </div>
                                <div class="header-action-icon-2">
                                    <a class="mini-cart-icon" href="{{ route('checkout.show') }}">
                                        <img alt="Evara"
                                            src="{{ asset('assets/front/imgs/theme/icons/icon-cart-white.svg') }}">
                                        <span class="pro-count blue change-color">{{ count($cartItems) }}</span>
                                    </a>
                                    @if ($cartItems)

                                        <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                            <ul>
                                                @foreach ($cartItems as $key => $item)
                                                    <li>
                                                        <div class="shopping-cart-img">
                                                            <a href="{{ route('checkout.show') }}"><img
                                                                    alt="Evara"
                                                                    src="{{ asset('assets/images/products/' . $item['photo']) }}"></a>
                                                        </div>
                                                        <div class="shopping-cart-title">
                                                            <h4>
                                                                @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                                    <a
                                                                        href="{{ route('checkout.show') }}">{{ $item['name_ar'] }}</a>
                                                                @else
                                                                    <a
                                                                        href="{{ route('checkout.show') }}">{{ $item['name'] }}</a>
                                                                @endif
                                                            </h4>
                                                            <h4><span>{{ $item['quantity'] }} ×
                                                                </span>{{ $item['price'] }}</h4>
                                                        </div>
                                                        <div class="shopping-cart-delete">
                                                            <a
                                                                href="{{ route('cart.remove', $item['cartItemId']) }}"><i
                                                                    class="fi-rs-cross-small"></i></a>
                                                        </div>
                                                    </li>
                                                    @if ($key == 1)
                                                    @break
                                                @endif
                                            @endforeach
                                        </ul>
                                        <div class="shopping-cart-footer">
                                            <div class="shopping-cart-total">
                                                <h4>{{ trans('front.F007') }} <span>{{ $cart->total }}</span>
                                                </h4>
                                            </div>
                                            <div class="shopping-cart-button">
                                                <a href="{{ route('checkout.show') }}"
                                                    class="outline">{{ trans('front.F006') }}</a>
                                                <!--<a-->
                                                <!--    href="{{ route('checkout.show') }}">{{ trans('front.F006') }}</a>-->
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
                                        @if (isset($cart))
                                            {{ count($cart) }}
                                        @endif
                                    </span>
                                </a>

                            </div>
                    @endif
                </div>
            </div>

            <!-- <div class="hotline d-none d-lg-block">
                <p><i class="fi-rs-headset"></i><span>{{ trans('front.F122') }}</span> {{$gs->header_phone}} </p>
            </div> -->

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
                    <a class="language-dropdown-active"> <i class="fi-rs-world"></i>
                        <i class="fi-rs-angle-small-down"></i></a>
                    <ul class="language-dropdown">
                        <li><a href="{{ LaravelLocalization::getLocalizedURL('ar') }}"><img
                                    src="{{ asset('assets/front/imgs/theme/flag-ar.png') }}"
                                    alt="">Arbic</a></li>
                        <li><a href="{{ LaravelLocalization::getLocalizedURL('en') }}"><img
                                    src="{{ asset('assets/front/imgs/theme/flag-ar.png') }}"
                                    alt="">English</a></li>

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
                            <span class="pro-count blue change-color">{{ count($wishes) }}</span>
                        </a>
                    </div>
                    <div class="header-action-icon-2">
                        <a class="mini-cart-icon" href="{{ route('checkout.show') }}">
                            <img alt="Evara"
                                src="{{ asset('assets/front/imgs/theme/icons/icon-cart-.svg') }}">
                            <span class="pro-count blue change-color">{{ count($cartItems) }}</span>
                        </a>
                        @if ($cartItems)

                            <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                <ul>
                                    @foreach ($cartItems as $key => $item)
                                        <li>
                                            <div class="shopping-cart-img">
                                                <a href="{{ route('checkout.show') }}"><img alt="Evara"
                                                        src="{{ asset('assets/images/products/' . $item['photo']) }}"></a>
                                            </div>
                                            <div class="shopping-cart-title">
                                                <h4>
                                                    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                        <a
                                                            href="{{ route('checkout.show') }}">{{ $item['name_ar'] }}</a>
                                                    @else
                                                        <a
                                                            href="{{ route('checkout.show') }}">{{ $item['name'] }}</a>
                                                    @endif
                                                </h4>
                                                <h4><span>{{ $item['quantity'] }} ×
                                                    </span>{{ $item['price'] }}</h4>
                                            </div>
                                            <div class="shopping-cart-delete">
                                                <a href="{{ route('cart.remove', $item['cartItemId']) }}"><i
                                                        class="fi-rs-cross-small"></i></a>
                                            </div>
                                        </li>
                                        @if ($key == 1)
                                        @break
                                    @endif
                                @endforeach
                            </ul>
                            <div class="shopping-cart-footer">
                                <div class="shopping-cart-total">
                                    <h4>{{ trans('front.F007') }} <span>{{ $cart->total }}</span>
                                    </h4>
                                </div>
                                <div class="shopping-cart-button">
                                    <a href="{{ route('checkout.show') }}"
                                        class="outline">{{ trans('front.F006') }}</a>
                                    <!--<a-->
                                    <!--    href="{{ route('checkout.show') }}">{{ trans('front.F006') }}</a>-->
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
                            @if (isset($cart))
                                {{ count($cart) }}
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


<div class="mobile-header-content-area" style="background-color:{{$gs->colors}}">
    <div class="search-style-2" style="background-color:{{$gs->colors}}">
      
    <!--    <form action="#" method="post">-->
    <!--        {{ csrf_field() }}-->
    <!--        <input id="search-input" type="text" name="productName" class="form-control"-->
    <!--            placeholder="Search">-->

    <!--    </form>-->
    </div>
    <div class="mobile-menu-wrap mobile-header-border"  style= "background-color:{{$gs->colors}}">

        <!-- mobile menu start -->
        <nav>
            <ul class="mobile-menu">
               

                <li class="menu-item-has-children"><a
                        >{{ trans('front.F009') }}</a>
                <li>
                    <a href="{{ route('front.about') }}">{{ trans('front.F010') }}</a></li>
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
        <!-- mobile menu end -->
    </div>
    <div class="mobile-header-info-wrap mobile-header-border">
        <div class="single-mobile-header-info mt-30">
            <a href="https://goo.gl/maps/uJFXhvWbv5u9bNQv5" target="_blank"> {{ trans('front.F001') }}
            </a>
        </div>

        <!-- <div class="single-mobile-header-info">
            <a href="tel:{{$gs->header_phone}}" target="_blank">{{$gs->header_phone}} </a>
        </div> -->
    </div>
    <div class="mobile-social-icon">
        <h5 class="mb-15 text-grey-4">Follow Us</h5>
        @if(isset($ss) && $ss->f_status)<a href="{{$ss->facebook}}"><img src="{{ asset('assets/front/imgs/theme/icons/icon-facebook.svg') }}" alt=""></a>@endif
        @if(isset($ss) && $ss->instagram_status)<a href="#"><img src="{{ asset('assets/front/imgs/theme/icons/icon-instagram.svg') }}" alt=""></a>@endif
        @if(isset($ss) && $ss->snapchat_status)<a href="#"><img src="{{ asset('assets/front/imgs/theme/icons/snapchat.svg') }}" alt=""></a>@endif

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
                    <a >                            
                        <img src="{{ asset('assets/images/' . $gs->footer_logo) }}" alt="">
                    </a>
                </div>
                <h5 class="mt-20 mb-10 fw-600 text-grey-4 wow fadeIn animated">{{ trans('front.F011') }}
                </h5>
                <!-- <p class="wow fadeIn animated">
                    <strong>{{ trans('front.F038') }}: </strong> {{$gs->header_phone}}
                </p> -->
                <p class="wow fadeIn animated">
                    <strong>{{ trans('front.F039') }}: </strong>10:00 - 18:00, {{ trans('front.F066') }}
                    - {{ trans('front.F067') }}

                </p>
                <h5 class="mb-10 mt-30 fw-600 text-grey-4 wow fadeIn animated">Follow Us</h5>
                <div class="mobile-social-icon wow fadeIn animated mb-sm-5 mb-md-0">
                     @if(isset($ss) && $ss->f_status)<a href="{{$ss->facebook}}"><img src="{{ $ss->facebook_icon ? asset('assets/images/' . $ss->facebook_icon):asset('assets/front/imgs/theme/icons/icon-facebook.svg') }}" alt=""></a>@endif
                   <!-- @if(isset($ss) && $ss->instagram_status)<a href="{{$ss->instagram}}"><img src="{{  $ss->instagram_icon ? asset('assets/images/' . $ss->instagram_icon):asset('assets/front/imgs/theme/icons/icon-instagram.svg') }}" alt=""></a>@endif -->
                    @if(isset($ss) && $ss->snapchat_status)<a href="{{$ss->snapchat}}"><img src="{{$ss->snapchat_icon ? asset('assets/images/' . $ss->snapchat_icon): asset('assets/front/imgs/theme/icons/snapchat.svg') }}" alt=""></a>@endif
                   
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4">
            <h5 class="widget-title wow fadeIn animated">{{ trans('front.F010') }}</h5>
            <ul class="footer-list wow fadeIn animated mb-sm-5 mb-md-0">
                <li><a href="{{ route('front.about') }}">{{ trans('front.F010') }}</a></li>
                <li><a href="{{ route('front.policy') }}">{{ trans('front.F012') }}</a></li>
                <li><a href="{{ route('front.term') }}">{{ trans('front.F013') }}</a></li>
                <!-- <li><a href="{{ route('front.contact') }}">{{ trans('front.F011') }}</a></li> -->
                <li><a href="{{ route('front.blog') }}">{{ trans('front.F157') }}</a>
                </li>

            </ul>
        </div>
        <div class="col-lg-4  col-md-4">
            <h5 class="widget-title wow fadeIn animated">{{ trans('front.F040') }}</h5>
            <ul class="footer-list wow fadeIn animated">
                <li><a href="{{ route('user.login') }}">{{ trans('front.F004') }}</a></li>
                 <li><a href="https://sub.tas-jeel.com/">{{ trans('front.F215') }}</a></li>
                {{-- <li><a href="#">View Cart</a></li> --}}
                {{-- <li><a href="#">My Wishlist</a></li> --}}
                {{-- <li><a href="#">Help</a></li>
                    <li><a href="#">Order</a></li> --}}
            </ul>
            <div class="row mt-4">
                <div class="col-2 d-flex mb-2">
                    <img style="width:40px" class="svg-icon img-fluid" src="{{ asset('assets/images/icons/visa.svg')}}" />
                </div>
                <div class="col-2 d-flex mb-2">
                    <img style="width:40px" class="svg-icon img-fluid" src="{{ asset('assets/images/icons/mastercard.svg')}}" alt="Icon 1">
                </div>
                <div class="col-2 d-flex mb-2">
                    <img style="width:40px" class="svg-icon img-fluid" src="{{ asset('assets/images/icons/amex.svg')}}" alt="Icon 1">
                </div>
                <div class="col-2 d-flex mb-2">
                    <img style="width:40px" class="svg-icon img-fluid" src="{{ asset('assets/images/icons/samsung-pay.svg')}}" alt="Icon 1">
                </div>
                <div class="col-2 d-flex mb-2">
                    <img style=" width:40px" class="svg-icon img-fluid" src="{{ asset('assets/images/icons/apple-pay.svg')}}" alt="Icon 1">
                </div>
                <div class="col-2 d-flex mb-2">
                    <img style="border-radius:50%; width:40px" class="svg-icon img-fluid" src="{{ asset('assets/images/icons/tabby.svg')}}" alt="Icon 1">
                </div>
                
                <!--<div class="col-2 d-flex mb-2">-->
                <!--    <img style=" width:40px" class="svg-icon img-fluid" src="{{ asset('assets/images/icons/instagram.svg')}}" alt="Icon 1">-->
                <!--</div>-->
                <!--<div class="col-2 d-flex mb-2">-->
                <!--    <img style=" width:40px" class="svg-icon img-fluid" src="{{ asset('assets/images/icons/snapchat.svg')}}" alt="Icon 1">-->
                <!--</div>-->
 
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
<a  class="nav-link">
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

<!-- Preloader Start -->
<!--<div id="preloader-active">-->
<!--<div class="preloader d-flex align-items-center justify-content-center">-->
<!--<div class="preloader-inner position-relative">-->
<!--    <div class="text-center">-->
<!--        <h5 class="mb-5">Now Loading</h5>-->
<!--        <div class="loader">-->
<!--            <div class="bar bar1"></div>-->
<!--            <div class="bar bar2"></div>-->
<!--            <div class="bar bar3"></div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
<!--</div>-->
<!--</div>-->

<!-- Vendor JS-->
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
<!-- Template  JS -->
<script src="{{ asset('/assets/front/js/main.min.js') }}"></script>

@if (app()->getLocale() == 'ar')
<script src="{{ asset('assets/front/js/shop-ar.js') }}"></script>
    @else
<script src="{{ asset('assets/front/js/shop.js') }}"></script>
    @endif
    
<!--<script src="{{ asset('assets/front/js/shop.js') }}"></script>-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>

<!--<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCt3FV8iIfCj-3EjejSkc7M6ZzcVghbyps&libraries=places"></script>-->
<!--AIzaSyCt3FV8iIfCj-3EjejSkc7M6ZzcVghbyps-->
<!--<script async-->
<!--    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCt3FV8iIfCj-3EjejSkc7M6ZzcVghbyps&callback=initMap">-->
<!--</script>-->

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
        })

    });
    
         $('.nav-link').click(function() {
        $('.nav-link').removeClass('active'); // Remove 'active' class from all links
        $(this).addClass('active'); // Add 'active' class to the clicked link
    });
    });

</script>


    

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.1.0/firebase-app.js";
    import { getAnalytics } from "https://www.gstatic.com/firebasejs/10.1.0/firebase-analytics.js";
    import { getMessaging , onMessage ,getToken  } from  "https://www.gstatic.com/firebasejs/10.1.0/firebase-messaging.js";

    const firebaseConfig = {
      apiKey: "AIzaSyApvzb_1Qf14VMe7h0S6L09ARynoM9ACbY",
      authDomain: "marhabauae-3102f.firebaseapp.com",
      projectId: "marhabauae-3102f",
      storageBucket: "marhabauae-3102f.appspot.com",
      messagingSenderId: "445780512728",
      appId: "1:445780512728:web:851baa61e877988a412cad",
      measurementId: "G-8FDZ4NPP94"
    };
    var path = "{{ route('save-token') }}";
    
     var pathSend = "{{ route('send-test') }}";
     
    // Initialize Firebase
    const app = initializeApp(firebaseConfig);
    const analytics = getAnalytics(app);
    const messaging = getMessaging(app);

    console.log(messaging);

     function initFirebaseMessagingRegistration() {
         console.log('test here ');
         Notification
         .requestPermission()
         .then(function () {
                return getToken(messaging ,{vapidKey: "BL8ZRJRU_6TqKFzPLg4DWssjyQycP2gkf_gt1yXAMpMMMYExD4-lyK5OemVlKi7zrkXWOAxLhSglLOm7cFRT3ns"});
            })
            .then(function(token) {
                
                console.log(token);

               $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: path,
                    method: 'POST',
                    data: {
                    _token: "{{ csrf_token() }}",
                    token: token
                    },
                   
                    success: function (response) {
                        // alert('Token saved successfully.');
                    },
                    error: function (err) {
                        console.log('User Chat Token Error01'+ err);
                    },
                });


            }).catch(function (err) {
                console.log('User Chat Token Error'+ err);
            });
    }

    onMessage(messaging, (payload) => {
        console.log('test from here');
        const noteTitle = payload.notification.title;
        const noteOptions = {
            body: payload.notification.body,
            icon: payload.notification.icon,
        };
        new Notification(noteTitle, noteOptions);
    });
    
    
     const body = document.querySelector('body');
     body.onload = initFirebaseMessagingRegistration;

</script>    


@yield('scripts')

</body>

</html>
