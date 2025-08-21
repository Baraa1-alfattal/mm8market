<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Cocos Cake </title>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta property="og:title" content="">
    <meta property="og:type" content="">
    <meta property="og:url" content="">
    <meta property="og:image" content="">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/front/imgs/theme/logoNew.png') }}">
    <!-- Template CSS -->
    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
        <link rel="stylesheet" href="{{ asset('assets/front/css/main-ar.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('assets/front/css/main-en.css') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('assets/front/css/main.css') }}">

@yield('style')

</head>

<body>
    <a href="https://api.whatsapp.com/send?phone=971561527171" class="floatqq whatsapp" target="_blank" rel="noopener"
        data-track-event="click" data-track-action="link_clicked" idfm="1091294661">
        <img style="margin-top: 12px; margin-left: 2px;" alt="cocosckae" class="phone-icon" width="35"
            src="{{ asset('assets/front/imgs/theme/icons/whatsapp.svg') }}">
    </a>
    <a href="tel:+ 971 561527171" class="floatqq phone" target="_blank" rel="noopener" data-track-event="click"
        data-track-action="link_clicked" idfm="1091294661">
        <img style="margin-top: 12px; margin-left: 2px;" alt="cocosckae" class="phone-icon" width="35"
            src="{{ asset('assets/front/imgs/theme/icons/phone.png') }}">
    </a>
    <header class="header-area header-style-3 header-height-2">
        <div class="header-top header-top-ptb-1 d-none d-lg-block">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-4">
                        <div class="header-info">
                            <ul>
                                <li><i class="fi-rs-smartphone"></i> <a href="tel:+ 971 561527171" target="_blank"> +
                                        971 561527171</a></li>
                                <li><i class="fi-rs-marker"></i><a
                                        href="https://goo.gl/maps/uJFXhvWbv5u9bNQv5" target="_blank">{{ trans('front.F001') }}</a>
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
                                        href="{{ LaravelLocalization::getLocalizedURL('en') }}"> <i
                                            class="fi-rs-world"></i>
                                        English <i class="fi-rs-angle-small-down"></i></a>
                                    <ul class="language-dropdown">
                                        <li><a href="{{ LaravelLocalization::getLocalizedURL('ar') }}"><img
                                                    src="{{ asset('assets/front/imgs/theme/flag-ar.png') }}"
                                                    alt="">Arbic</a></li>

                                    </ul>
                                </li>

                                @if (Auth::guard('web')->check())
                                    <li>
                                        <a class="language-dropdown-active"> <i class="fi-rs-user"></i>
                                            {{ trans('front.F075') }} {{ Auth::guard('web')->user()->name }} <i
                                                class="fi-rs-angle-small-down"></i></a>
                                        <ul class="language-dropdown">
                                            <li><a href="{{ route('user-profile') }}">{{ trans('front.F002') }}</a>
                                            </li>

                                            <li><a href="{{ route('user-logout') }}">{{ trans('front.F003') }}</a>
                                            </li>

                                        </ul>
                                    </li>
                                @else
                                    <i class="fi-rs-user"></i>
                                    <a href="{{ route('user.login') }}">{{ trans('front.F004') }}</a>
                                @endif



                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-middle header-middle-ptb-1 d-none d-lg-block">
            <div class="container">
                <div class="header-wrap">
                    <div class="logo logo-width-1">
                        <a href="{{ route('home') }}"><img src="{{ asset('assets/front/imgs/theme/logoNew.png') }}"
                                alt="logo"></a>
                    </div>
                    <div class="header-right">
                        <div class="search-style-2">
                            <form action="{{ route('search-product-name') }}" method="post">
                                {{ csrf_field() }}
                                <input type="text" name="productName" id="search"
                                    placeholder="{{ trans('front.F052') }}">
                            </form>
                        </div>
                        <div class="header-action-right">
                            @if (Auth::guard('web')->check())
                                <div class="header-action-2">
                                    <div class="header-action-icon-2">
                                        <a href="{{ route('wishlist.show') }}">
                                            <img class="svgInject" alt="Evara"
                                                src="{{ asset('assets/front/imgs/theme/icons/icon-heart.svg') }}">
                                            <span class="pro-count blue">{{ count($wishes) }}</span>
                                        </a>
                                    </div>
                                    <div class="header-action-icon-2">
                                        <a class="mini-cart-icon" href="{{ route('checkout.show') }}">
                                            <img alt="Evara"
                                                src="{{ asset('assets/front/imgs/theme/icons/icon-cart.svg') }}">
                                            <span class="pro-count blue">{{ count($cartItems) }}</span>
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
                                            src="{{ asset('assets/front/imgs/theme/icons/icon-cart.svg') }}">
                                        <span class="pro-count blue">{{ count($cart) }}</span>
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header-bottom header-bottom-bg-color sticky-bar">
        <div class="container">
            <div class="header-wrap header-space-between position-relative  main-nav">
                <div class="header-action-2 d-block d-sm-none">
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
                    <a href="{{ route('home') }}"><img src="{{ asset('assets/front/imgs/theme/logoNew.png') }}"
                            alt="logo"></a>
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
                                <li><a class="active" href="{{ route('home') }}">{{ trans('front.F009') }}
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
                            <a href="{{ LaravelLocalization::getLocalizedURL('en') }}"> <i
                                    class="fi-rs-world"></i>
                                English </a>
                        @else
                            <a href="{{ LaravelLocalization::getLocalizedURL('ar') }}"> <i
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
                                    <a href="{{ route('wishlist.show') }}">
                                        <img class="svgInject" alt="Evara"
                                            src="{{ asset('assets/front/imgs/theme/icons/icon-heart.svg') }}">
                                        <span class="pro-count blue">{{ count($wishes) }}</span>
                                    </a>
                                </div>
                                <div class="header-action-icon-2">
                                    <a class="mini-cart-icon" href="{{ route('checkout.show') }}">
                                        <img alt="Evara"
                                            src="{{ asset('assets/front/imgs/theme/icons/icon-cart.svg') }}">
                                        <span class="pro-count blue">{{ count($cartItems) }}</span>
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
                                        src="{{ asset('assets/front/imgs/theme/icons/icon-cart.svg') }}">
                                    <span class="pro-count blue">{{ count($cart) }}</span>
                                </a>

                            </div>
                    @endif
                </div>
            </div>

            <div class="hotline d-none d-lg-block">
                <p><i class="fi-rs-headset"></i><span>{{ trans('front.F122') }}</span> + 971 561527171 </p>
            </div>

        </div>
    </div>
</div>
</header>
<div class="mobile-header-active mobile-header-wrapper-style">
<div class="mobile-header-wrapper-inner">
    <div class="mobile-header-top">


        <div class="mobile-header-logo">
            <a href="{{ route('home') }}"><img src="{{ asset('assets/front/imgs/theme/logoNew.png') }}"
                    alt="logo"></a>
        </div>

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
                            <span class="pro-count blue">{{ count($wishes) }}</span>
                        </a>
                    </div>
                    <div class="header-action-icon-2">
                        <a class="mini-cart-icon" href="{{ route('checkout.show') }}">
                            <img alt="Evara"
                                src="{{ asset('assets/front/imgs/theme/icons/icon-cart.svg') }}">
                            <span class="pro-count blue">{{ count($cartItems) }}</span>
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
                            src="{{ asset('assets/front/imgs/theme/icons/icon-cart.svg') }}">
                        <span class="pro-count blue">{{ count($cart) }}</span>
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


<div class="mobile-header-content-area">
    <div class="search-style-2">
        <form action="{{ route('search-product-name') }}" method="post">
            {{ csrf_field() }}
            <input type="text" name="productName" id="search"
                placeholder="{{ trans('front.F052') }}">
        </form>
    </div>
    <div class="mobile-menu-wrap mobile-header-border">

        <!-- mobile menu start -->
        <nav>
            <ul class="mobile-menu">
                @if (Auth::guard('web')->check())
                    <li class="menu-item-has-children"><a
                            href="{{ route('home') }}">{{ trans('front.F075') }}
                            {{ Auth::guard('web')->user()->name }}</a>
                @endif

                <li class="menu-item-has-children"><a
                        href="{{ route('home') }}">{{ trans('front.F009') }}</a>
                <li><a href="{{ route('front.about') }}">{{ trans('front.F010') }}</a></li>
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
            <a href="https://goo.gl/maps/uJFXhvWbv5u9bNQv5" target="_blank"> {{ trans('front.F001') }} </a>
        </div>

        <div class="single-mobile-header-info">
            <a href="tel:+ 971 561527171" target="_blank"> + 971 561527171 </a>
        </div>
    </div>
    <div class="mobile-social-icon">
        <h5 class="mb-15 text-grey-4">Follow Us</h5>
        <a href="https://www.facebook.com/mistercocos.baker"><img
                src="{{ asset('assets/front/imgs/theme/icons/icon-facebook.svg') }}" alt=""></a>

        <a href="https://www.instagram.com/mister_cocos_baker"><img
                src="{{ asset('assets/front/imgs/theme/icons/icon-instagram.svg') }}" alt=""></a>


    </div>
    </div>
    </div>
</div>
@yield('content')
<footer class="main">
<section class="newsletter p-30 text-white wow fadeIn animated">
<div class="container">
    <div class="row align-items-center">
        <div class="col-lg-7 mb-md-3 mb-lg-0">
            <div class="row align-items-center">
                <div class="col flex-horizontal-center">
                    <img class="icon-email"
                        src="{{ asset('assets/front/imgs/theme/icons/icon-email.svg') }}"
                        alt="">
                    <h4 class="font-size-20 mb-0 ml-3">{{ trans('front.F034') }}</h4>
                </div>
                <div class="col my-4 my-md-0 des">

                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <!-- Subscribe Form -->
            <form class="form-subcriber d-flex wow fadeIn animated">
                <input type="email" class="form-control bg-white font-small"
                    placeholder="{{ trans('front.F035') }}">
                <button class="btn bg-dark text-white" type="submit">{{ trans('front.F036') }}</button>
            </form>
            <!-- End Subscribe Form -->
        </div>
    </div>
</div>
</section>
<section class="section-padding footer-mid">
<div class="container pt-15 pb-20">
    <div class="row">
        <div class="col-lg-4 col-md-6">
            <div class="widget-about font-md mb-md-5 mb-lg-0">
                <div class="logo logo-width-1 wow fadeIn animated">
                    <a href="{{ route('home') }}"><img
                            src="{{ asset('assets/front/imgs/theme/logoNew.png') }}"
                            alt="logo"></a>
                </div>
                <h5 class="mt-20 mb-10 fw-600 text-grey-4 wow fadeIn animated">{{ trans('front.F011') }}
                </h5>
                <p class="wow fadeIn animated">
                    <strong>{{ trans('front.F037') }}: </strong>Mazaya Center, Ground Floor,Sheikh Zayed
                    Road near Metro Station, Dubai Mall, Dubai, UAE
                </p>
                <p class="wow fadeIn animated">
                    <strong>{{ trans('front.F038') }}: </strong> + 971 561527171
                </p>
                <p class="wow fadeIn animated">
                    <strong>{{ trans('front.F039') }}: </strong>10:00 - 18:00, {{ trans('front.F066') }}
                    - {{ trans('front.F067') }}

                </p>
                <h5 class="mb-10 mt-30 fw-600 text-grey-4 wow fadeIn animated">Follow Us</h5>
                <div class="mobile-social-icon wow fadeIn animated mb-sm-5 mb-md-0">
                    <a href="https://www.facebook.com/mistercocos.baker"><img
                            src="{{ asset('assets/front/imgs/theme/icons/icon-facebook.svg') }}"
                            alt=""></a>
                    <a href="https://www.instagram.com/mister_cocos_baker"><img
                            src="{{ asset('assets/front/imgs/theme/icons/icon-instagram.svg') }}"
                            alt=""></a>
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
        <div class="col-lg-4  col-md-4">
            <h5 class="widget-title wow fadeIn animated">{{ trans('front.F040') }}</h5>
            <ul class="footer-list wow fadeIn animated">
                <li><a href="{{ route('user.login') }}">{{ trans('front.F004') }}</a></li>
                {{-- <li><a href="#">View Cart</a></li> --}}
                {{-- <li><a href="#">My Wishlist</a></li> --}}
                {{-- <li><a href="#">Help</a></li>
                    <li><a href="#">Order</a></li> --}}
            </ul>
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
        <p class="float-md-left font-sm text-muted mb-0">&copy; 2023, <strong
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

<!-- Preloader Start -->
<div id="preloader-active">
<div class="preloader d-flex align-items-center justify-content-center">
<div class="preloader-inner position-relative">
    <div class="text-center">
        <h5 class="mb-5">Now Loading</h5>
        <div class="loader">
            <div class="bar bar1"></div>
            <div class="bar bar2"></div>
            <div class="bar bar3"></div>
        </div>
    </div>
</div>
</div>
</div>

<!-- Vendor JS-->
<script src="{{ asset('assets/front/js/vendor/modernizr-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/front/js/vendor/jquery-3.6.0.min.js') }}"></script>
{{-- <script src="{{ asset('assets/front/js/jquery.js') }}"></script> --}}

<script src="{{ asset('assets/front/js/vendor/jquery-migrate-3.3.0.min.js') }}"></script>
<script src="{{ asset('assets/front/js/vendor/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/front/js/plugins/slick.js') }}"></script>
<script src="{{ asset('assets/front/js/plugins/jquery.syotimer.min.js') }}"></script>
<script src="{{ asset('assets/front/js/plugins/wow.js') }}"></script>
<script src="{{ asset('assets/front/js/plugins/jquery-ui.js') }}"></script>
<script src="{{ asset('assets/front/js/plugins/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('assets/front/js/plugins/magnific-popup.js') }}"></script>
<script src="{{ asset('assets/front/js/plugins/select2.min.js') }}"></script>
<script src="{{ asset('assets/front/js/plugins/waypoints.js') }}"></script>
<script src="{{ asset('assets/front/js/plugins/counterup.js') }}"></script>
<script src="{{ asset('assets/front/js/plugins/jquery.countdown.min.js') }}"></script>
<script src="{{ asset('assets/front/js/plugins/images-loaded.js') }}"></script>

<script src="{{ asset('assets/front/js/plugins/isotope.js') }}"></script>
<script src="{{ asset('assets/front/js/plugins/scrollup.js') }}"></script>
<script src="{{ asset('assets/front/js/plugins/jquery.vticker-min.js') }}"></script>
<script src="{{ asset('assets/front/js/plugins/jquery.theia.sticky.js') }}"></script>
<script src="{{ asset('assets/front/js/plugins/jquery.elevatezoom.js') }}"></script>
<!-- Template  JS -->
<script src="{{ asset('assets/front/js/main.js') }}"></script>

<script src="{{ asset('assets/front/js/shop.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.1/bootstrap3-typeahead.min.js"></script>

<script type="text/javascript">
    var path = "{{ route('search-product') }}";


    $('.single-item-rtl').slick({
        rtl: true
    });
    $('#search').typeahead({
        input: '.js-typeahead-car_v1',
        minLength: 1,
        order: "asc",
        offset: true,
        hint: true,
        source: function a(query, process) {
            return $.get(path, {
                query: query
            }, function(data) {
                return process(data);
            });
        },
        callback: {
            onClick: function(node, a, item, event) {

                console.log(node)
                console.log(a)
                console.log(item)
                console.log(event)

                console.log('onClick function triggered');

            },
            onSubmit: function(node, form, item, event) {


                console.log('onSubmit override function triggered');

            }
        },

    });
</script>






@yield('scripts')

</body>

</html>
