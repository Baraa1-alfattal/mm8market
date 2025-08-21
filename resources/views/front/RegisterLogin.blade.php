<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <title>mm8market | Register - Login</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, user-scalable=no, maximum-scale=1" />
    <meta property="og:title" content="">
    <meta property="og:type" content="">
    <meta property="og:url" content="">
    <meta property="og:image" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/front/imgs/theme/marhabaLogo.png">
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/front/css/main.css') }}">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.11/css/intlTelInput.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
        <link rel="stylesheet" href="{{ asset('assets/front/css/main-ar.css') }}">
    @endif

    <style>
        .password-wrapper {
            position: relative;
        }

        .eye-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .eye-icon i {
            font-size: 18px;
            color: #aaa;
        }

        input[type="password"] {
            padding-right: 35px;
            /* Give space for the icon */
        }

        @media only screen and (max-width: 480px) {

            .sticky-bar {
                background-color: #f4ece5 !important;
            }
        }

        .d-row {
            display: block !important;
        }

        .google-btn {
            width: 100%;
            height: 48px;
            background-color: #4285f4;
            border-radius: 6px;
            box-shadow: 0 3px 4px 0 rgba(0, 0, 0, 0.25);
        }

        .google-icon-wrapper {
            position: absolute;
            margin-top: 1px;
            margin-left: 1px;
            width: 42px;
            height: 46px;
            border-radius: 5px 0px 0px 5px;
            background-color: #fff;
        }

        .google-icon {
            position: absolute;
            margin-top: 11px;
            margin-left: 11px;
            width: 22px;
            height: 24px;
        }

        .btn-text {
            text-align: center;
            padding-top: 10px;
            margin: 11px 11px 0 0;
            color: #fff;
            font-size: 15px;
            letter-spacing: 0.2px;
            /* font-family: "Roboto"; */
            font-weight: 500px;

        }

        .google-btn:hover {
            box-shadow: 0 0 6px #4285f4;
            cursor: pointer;
            -webkit-transform: translateY(-5px);
            transform: translateY(-5px);
            -webkit-transition: all 0.25s cubic-bezier(0.02, 0.01, 0.47, 1);
            transition: all 0.25s cubic-bezier(0.02, 0.01, 0.47, 1);
        }

        .google-btn:active {
            background: #1669f2;
        }
    </style>
</head>

<body>
    <header class="header-area header-style-3 header-height-2">
        <div class="header-top header-top-ptb-1 d-none d-lg-block">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-4">
                        <div class="header-info">
                            <ul>
                                <li>
                                    <i class="fi-rs-smartphone" style= "color:#333"></i>
                                    <a href="tel:+ 971 508886691" target="_blank" style= "color:#333">
                                        {{ $gs->header_phone }}
                                    </a>
                                </li>
                                <li>
                                    <i class="fi-rs-marker" style= "color:#333"></i>
                                    <a href="https://goo.gl/maps/uJFXhvWbv5u9bNQv5" target="_blank" style= "color:#333">
                                        {{ trans('front.F001') }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-4">
                        <div class="text-center">
                            {{-- <div id="news-flash" class="d-inline-block">
                                <ul>
                                    <li>Get great devices up to 50% off <a href="#">View details</a>
                                    </li>
                                    <li>Supper Value Deals - Save more with coupons</li>
                                    <li>Trendy 25silver jewelry, save up 35% off today <a href="#">Shop now</a>
                                    </li>
                                </ul>
                            </div> --}}
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-4">
                        <div class="header-info header-info-right">
                            <ul>
                                <li>
                                    <a class="language-dropdown-active"
                                        href="{{ LaravelLocalization::getLocalizedURL('en') }}" style="color:#333">
                                        <i class="fi-rs-world" style="color:#333"></i>
                                        English
                                        <i class="fi-rs-angle-small-down" style="color:#333"></i>
                                    </a>
                                    <ul class="language-dropdown" style="color:#333">
                                        <li>
                                            <a href="{{ LaravelLocalization::getLocalizedURL('ar') }}"
                                                style="color:#333">
                                                <img src="{{ asset('assets/front/imgs/theme/flag-ar.png') }}"
                                                    alt=""style="color:#333">
                                                Arabic
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                @if (Auth::guard('web')->check())
                                    <li>
                                        <a class="language-dropdown-active">
                                            <i class="fi-rs-user" style="color:#333"></i>
                                            Hi {{ Auth::guard('web')->user()->name }}
                                            <i class="fi-rs-angle-small-down" style="color:#333"></i>
                                        </a>
                                        <ul class="language-dropdown">
                                            <li>
                                                <a href="{{ route('user-profile') }}"
                                                    style="color:#333">{{ trans('front.F002') }}</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('user-logout') }}"
                                                    style="color:#333">{{ trans('front.F003') }}</a>
                                            </li>
                                        </ul>
                                    </li>
                                @else
                                    <i class="fi-rs-user" style="color:#333"></i>
                                    <a href="{{ route('user.login') }}"
                                        style="color:#333">{{ trans('front.F004') }}</a>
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
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('assets/front/imgs/theme/newlogo-removebg-preview.png') }}"
                                alt="marhabauae">
                        </a>
                    </div>
                    <div class="header-right">
                        {{-- <div class="search-style-2">
                            <input class="typeahead form-control" id="search" type="text">
                        </div> --}}
                        <div class="header-action-right">
                            <div class="header-action-2">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="header-bottom header-bottom-bg-color sticky-bar">
            <div class="container">
                <div class="header-wrap header-space-between position-relative  main-nav">
                    <div class="logo logo-width-1 d-block d-lg-none">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('assets/front/imgs/theme/newlogo-removebg-preview.png') }}"
                                alt="marhabauae">
                        </a>
                    </div>

                    <div class="header-nav d-none d-lg-flex">
                        <div class="main-categori-wrap d-none d-lg-block">
                            <a class="categori-button-active" href="#">
                                <span class="fi-rs-apps"></span> {{ trans('front.F008') }}
                            </a>
                            <div class="categori-dropdown-wrap categori-dropdown-active-large">
                                <ul>
                                    @foreach ($categories as $category)
                                        <li>
                                            <a
                                                href="{{ route('category.show', $category->name) }}">{{ $category->name }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block">
                            <nav>
                                <ul>
                                    <li>
                                        <a class="active" href="{{ route('home') }}">
                                            {{ trans('front.F009') }}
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
                                            <li>
                                                <a href="{{ route('front.contact') }}">{{ trans('front.F011') }}</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('front.blog') }}">{{ trans('front.F157') }}</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('user.login') }}">{{ trans('front.F004') }}</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('front.policy') }}">{{ trans('front.F012') }}</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('front.term') }}">{{ trans('front.F013') }}</a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="hotline d-none d-lg-block">
                        <p>
                            <i class="fi-rs-headset"></i>
                            <span>{{ trans('front.F122') }}</span>
                            {{ $gs->header_phone }}
                        </p>
                    </div>

                    <div class="header-action-right d-none">
                        <div class="header-action-2">
                            <div class="header-action-icon-2 d-block d-lg-none">
                                <div class="burger-icon burger-icon-white">
                                    <span class="burger-icon-top"></span>
                                    <span class="burger-icon-mid"></span>
                                    <span class="burger-icon-bottom"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="mobile-header-active mobile-header-wrapper-style">
        <div class="mobile-header-wrapper-inner">
            <div class="mobile-header-top">
                <div class="mobile-header-logo">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('assets/front/imgs/theme/marhabaLogo.png') }}" alt="marhabauae">
                    </a>
                </div>
                <div class="mobile-menu-close close-style-wrap close-style-position-inherit">
                    <button class="close-style search-close">
                        <i class="icon-top"></i>
                        <i class="icon-bottom"></i>
                    </button>
                </div>
            </div>
            <div class="mobile-header-content-area">
                <div class="mobile-search search-style-3 mobile-header-border">
                    <form action="#">
                        <input type="text" placeholder="Search for items…">
                        <button type="submit">
                            <i class="fi-rs-search"></i>
                        </button>
                    </form>
                </div>

                <div class="mobile-menu-wrap mobile-header-border">
                    <div class="main-categori-wrap mobile-header-border">
                        <a class="categori-button-active-2" href="#">
                            <span class="fi-rs-apps"></span>
                            {{ trans('front.F008') }}
                        </a>
                        <div class="categori-dropdown-wrap categori-dropdown-active-small">
                            <ul>
                                @foreach ($categories as $category)
                                    <li>
                                        <a
                                            href="{{ route('category.show', $category->name) }}">{{ $category->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <nav>
                        <ul class="mobile-menu">
                            <li class="menu-item-has-children">
                                <a href="{{ route('home') }}">{{ trans('front.F009') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('front.about') }}">{{ trans('front.F010') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('front.contact') }}">{{ trans('front.F011') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('front.blog') }}">{{ trans('front.F157') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('user.login') }}">{{ trans('front.F004') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('front.policy') }}">{{ trans('front.F012') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('front.term') }}">{{ trans('front.F013') }}</a>
                            </li>
                        </ul>
                    </nav>

                </div>

                <div class="mobile-header-info-wrap mobile-header-border">
                    <div class="single-mobile-header-info mt-30">
                        <a href="{{ route('front.contact') }}"> {{ trans('front.F001') }} </a>
                    </div>
                    <div class="single-mobile-header-info">
                        <a href="{{ route('user.login') }}">{{ trans('front.F004') }} </a>
                    </div>
                    <div class="single-mobile-header-info">
                        <a href="tel:+ 971 557543362" target="_blank"> +
                            971 557543362</a>
                    </div>
                </div>

                <div class="mobile-social-icon">
                    <h5 class="mb-15 text-grey-4">Follow Us</h5>
                    <a href="#"><img src="{{ asset('assets/front/imgs/theme/icons/icon-facebook.svg') }}"
                            alt=""></a>
                    <a href="#"><img src="{{ asset('assets/front/imgs/theme/icons/icon-twitter.svg') }}"
                            alt=""></a>
                    <a href="#"><img src="{{ asset('assets/front/imgs/theme/icons/icon-instagram.svg') }}"
                            alt=""></a>
                    <a href="#"><img src="{{ asset('assets/front/imgs/theme/icons/icon-pinterest.svg') }}"
                            alt=""></a>
                    <a href="#"><img src="{{ asset('assets/front/imgs/theme/icons/icon-youtube.svg') }}"
                            alt=""></a>
                </div>
            </div>
        </div>
    </div>
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('home') }}" rel="nofollow">{{ trans('front.F009') }}</a><span>
                        {{ trans('front.F004') }}</span>

                </div>
            </div>
        </div>
        @if (session('success'))
            <div class="alert alert-info">{{ session('success') }}</div>
        @endif
        @if (session('errors'))
            <div class="alert alert-danger">{{ session('errors') }}</div>
        @endif

        <section class="pt-150 pb-150">
            <div class="container">
                <div class="row">
                    <div class="col-lg-10 m-auto">
                        <div class="row">
                            <div class="col-lg-5">
                                <div
                                    class="login_wrap widget-taber-content p-30 background-white border-radius-10 mb-md-5 mb-lg-0 mb-sm-5">
                                    <div class="padding_eight_all bg-white">
                                        <div class="heading_s1">
                                            <h3 class="mb-30">{{ trans('front.F042') }}</h3>
                                        </div>
                                        <form>
                                            <div class="input-group mb-3 iti_center"
                                                style="border:1px solid #ddd; border-radius: 8px; justify-content:space-between; flex-wrap: nowrap;">
                                                <input type="tel" class="form-control iti" id="customer_phone"
                                                    name="customer_phone" required
                                                    placeholder="{{ trans('front.F038') }} *" aria-label="Username"
                                                    aria-describedby="basic-addon1">
                                            </div>

                                            <div class="form-group">
                                                <input required type="password" name="password"
                                                    placeholder="{{ trans('front.F043') }}">
                                            </div>

                                            <div class="login_footer form-group">
                                                <div class="chek-form">
                                                    <div class="custome-checkbox">
                                                        <input class="form-check-input" type="checkbox"
                                                            name="checkbox" id="exampleCheckbox1" value="">
                                                        <label class="form-check-label" for="exampleCheckbox1">
                                                            <span>Remember me</span>
                                                        </label>
                                                    </div>
                                                </div>
                                                <a class="text-muted" href="{{ route('user-forgot') }}">
                                                    Forgot password?
                                                </a>
                                            </div>

                                            <div class="form-group">
                                                <button type="button" id="login-button"
                                                    class="btn btn-fill-out hover-up w-100"
                                                    style="background-color:rgba(35, 92, 100, 0.2)"
                                                    onclick="handleLogin(event)">
                                                    {{ trans('front.F042') }}
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-1"></div>
                            <div class="col-lg-6">
                                <div class="login_wrap widget-taber-content p-30 background-white border-radius-5">
                                    <div class="padding_eight_all bg-white">
                                        <div class="heading_s1">
                                            <h3 class="mb-30">{{ trans('front.F044') }}</h3>
                                        </div>
                                        <p class="mb-50 font-sm">
                                            {{ trans('front.F045') }}
                                        </p>
                                        <form>
                                            <div style="display: flex; align-items:center;">
                                                <div class="input-group mb-3 iti_center"
                                                    style="border:1px solid #ddd; border-radius: 8px; justify-content:space-between; flex-wrap: nowrap;">
                                                    <input type="tel" class="form-control iti"
                                                        id="register_customer_phone" name="register_customer_phone"
                                                        required placeholder="{{ trans('front.F038') }} *"
                                                        aria-label="Username" aria-describedby="basic-addon1">
                                                </div>
                                                <button type="button" id="send-verification" class="btn btn-primary"
                                                    style="margin: 5px; margin-bottom: 20px; background-color: rgba(35, 92, 100, 0.2) !important; border-radius:20px; color: black">{{ __('front.Verify') }}</button>
                                            </div>

                                            <div id="otp-container"
                                                style="margin-bottom: 10px;margin-top: 10px; display: none; align-items: center; justify-content:space-evenly">
                                                <label for="otp"
                                                    style="display: block; margin-bottom: 5px;">{{ __('front.Enter OTP') }}</label>
                                                <div class="otp-inputs" style="display: flex; gap: 5px;direction: ltr;">
                                                    <input type="number" class="otp-box" min="0"
                                                        max="9" id="otp-1"
                                                        style="width: 40px; text-align: center; padding-left: 0 !important; border: 1px solid #ddd" />
                                                    <input type="number" class="otp-box" min="0"
                                                        max="9" id="otp-2"
                                                        style="width: 40px; text-align: center; padding-left: 0 !important; border: 1px solid #ddd" />
                                                    <input type="number" class="otp-box" min="0"
                                                        max="9" id="otp-3"
                                                        style="width: 40px; text-align: center; padding-left: 0 !important; border: 1px solid #ddd" />
                                                    <input type="number" class="otp-box" min="0"
                                                        max="9" id="otp-4"
                                                        style="width: 40px; text-align: center; padding-left: 0 !important; border: 1px solid #ddd" />
                                                </div>
                                                <button type="button" id="validate-otp" class="btn btn-success"
                                                    style="margin-top: 10px; background-color: rgba(35, 92, 100, 0.2) !important; border-radius:20px; color: black">{{ __('front.Verify') }}</button>
                                            </div>

                                            <div class="form-group">
                                                <input required type="text" id="name" name="name"
                                                    placeholder="{{ trans('front.name') }}">
                                            </div>

                                            <div class="form-group">
                                                <div class="password-wrapper">
                                                    <input required type="password" id="register_password"
                                                        name="register_password"
                                                        placeholder="{{ trans('front.F043') }}">
                                                    <span class="eye-icon" id="toggle-register_password"
                                                        onclick="togglePasswordVisibility('register_password')">
                                                        <i class="fa fa-eye"></i>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <div class="password-wrapper">
                                                    <input required type="password"
                                                        id="register_password_confirmation"
                                                        name="register_password_confirmation"
                                                        placeholder="{{ trans('front.F049') }}">
                                                    <span class="eye-icon" id="toggle-register_password_confirmation"
                                                        onclick="togglePasswordConfirmationVisibility('register_password_confirmation')">
                                                        <i class="fa fa-eye"></i>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="login_footer form-group">
                                                <div class="chek-form">
                                                    <div class="custome-checkbox">
                                                        <input class="form-check-input" type="checkbox"
                                                            name="checkbox" id="exampleCheckbox12" value="">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <button type="submit" class="btn btn-fill-out btn-block hover-up"
                                                    onclick="handleRegister(event)"
                                                    style="background-color:rgba(35, 92, 100, 0.2)">{{ trans('front.F050') }}
                                                    &amp; {{ trans('front.F051') }}</button>
                                            </div>
                                        </form>

                                        {{-- <div class="divider-text-center mt-15 mb-15">
                                            <span> or</span>
                                        </div> --}}
                                        {{-- <ul class="btn-login list_none text-center mb-15">
                                            <li><a href="#" class="btn btn-facebook hover-up mb-lg-0 mb-sm-4">Login With Facebook</a></li>
                                            <li><a href="#" class="btn btn-google hover-up">Login With Google</a></li>
                                        </ul> --}}
                                        {{-- <div class="text-muted text-center">Already have an account? <a href="#">Sign in now</a></div> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <hr>

    <footer class="main">
        <section class="section-padding footer-mid">
            <div class="container pt-15 pb-20">
                <div class="row">
                    <div class="d-row  col-lg-4 col-md-6">
                        <div class="widget-about font-md mb-md-5 mb-lg-0">
                            <div class="logo logo-width-1 wow fadeIn animated">
                                <a href="{{ route('home') }}"><img
                                        src="{{ asset('assets/front/imgs/theme/newlogo-removebg-preview.png') }}"
                                        alt="marhabauae"></a>
                            </div>
                            <h5 class="mt-20 mb-10 fw-600 text-grey-4 wow fadeIn animated">{{ trans('front.F011') }}
                            </h5>
                            <p class="wow fadeIn animated">
                                <strong>{{ trans('front.F037') }}: </strong> Dubai, UAE
                            </p>
                            <p class="wow fadeIn animated">
                                <strong>{{ trans('front.F038') }}: </strong>
                                {{ $gs->header_phone }}
                            </p>
                            <p class="wow fadeIn animated">
                                <strong>{{ trans('front.F039') }}: </strong>10:00 - 18:00, {{ trans('front.F066') }}
                                - {{ trans('front.F067') }}

                            </p>
                            <h5 class="mb-10 mt-30 fw-600 text-grey-4 wow fadeIn animated">Follow Us</h5>
                            <div class="mobile-social-icon wow fadeIn animated mb-sm-5 mb-md-0">
                                <a href="#"><img
                                        src="{{ asset('assets/front/imgs/theme/icons/icon-facebook.svg') }}"
                                        alt=""></a>
                                <a href="#"><img
                                        src="{{ asset('assets/front/imgs/theme/icons/icon-instagram.svg') }}"
                                        alt=""></a>
                            </div>
                        </div>
                    </div>
                    <div class="d-row col-lg-4 col-md-4">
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.11/js/intlTelInput.min.js"></script>

    <script>
        var isVerify = false;
        var verifyPhone = null;
        var verifyCountryCode = null;

        document.addEventListener('DOMContentLoaded', function() {
            const phoneInput = document.getElementById('register_customer_phone');
            const iti = window.intlTelInput(phoneInput, {
                initialCountry: 'ae',
                separateDialCode: true
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const phoneInput = document.getElementById('customer_phone');
            const iti = window.intlTelInput(phoneInput, {
                initialCountry: 'ae',
                separateDialCode: true
            });
        });
    </script>

    <script>
        $("#register_customer_phone").on("keyup", function() {
            const phoneInputElement = document.getElementById('register_customer_phone');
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
    </script>

    <script>
        function handleLogin(e) {
            e.preventDefault();

            const phoneInput = document.getElementById('customer_phone');
            const phone = phoneInput.value.trim();
            if (!phone) {
                toastr.error("Please enter a valid phone number.");
                return;
            }

            const iti = window.intlTelInputGlobals.getInstance(phoneInput);
            const countryCode = '+' + iti.getSelectedCountryData().dialCode;
            const password = document.querySelector('input[name="password"]').value;
            const deviceType = "web";
            const deviceToken = "sample_device_token";

            if (!password) {
                toastr.error("Please enter a password.");
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const data = {
                phone: phone,
                password: password,
                country_code: countryCode,
                device_type: deviceType,
                device_token: deviceToken,
                _token: csrfToken,
            };

            fetch("{{ url('login_new') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify(data),
                })
                .then(response => response.json())
                .then(responseData => {
                    if (responseData.success) {
                        toastr.success(responseData.message);
                        window.location.href = "{{ route('home') }}"

                        localStorage.setItem('authToken', token);
                        localStorage.setItem('mobile', responseData.info.phone);
                        localStorage.setItem('id', responseData.info.id);
                        localStorage.setItem('country_code', responseData.info.country_code);
                    } else {
                        toastr.error(responseData.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        function handleRegister(e) {
            e.preventDefault();

            if (!isVerify) {
                toastr.error("Please verify phone number");
                return;
            }

            const phoneInput = document.getElementById('register_customer_phone');
            const phone = phoneInput.value.trim();;
            if (!phone) {
                toastr.error("Please enter a valid phone number.");
                return;
            }

            const iti = window.intlTelInputGlobals.getInstance(phoneInput);
            const countryCode = '+' + iti.getSelectedCountryData().dialCode;
            const name = document.querySelector('input[name="name"]').value;
            const password = document.querySelector('input[name="register_password"]').value;
            const confirmPassword = document.querySelector('input[name="register_password_confirmation"]').value;

            const deviceType = "web";
            const deviceToken = "sample_device_token";

            if (!name) {
                toastr.error("Please enter a name.");
                return;
            }

            if (!password) {
                toastr.error("Please enter a password.");
                return;
            }

            if (password !== confirmPassword) {
                toastr.error("Password and Confirm Password do not match.");
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const data = {
                phone: phone,
                country_code: countryCode,
                name: name,
                password: password,
                device_type: deviceType,
                device_token: deviceToken,
                _token: csrfToken,
            };

            fetch("{{ url('register_new') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify(data),
                })
                .then(response => response.json())
                .then(responseData => {
                    if (responseData.success === true) {
                        toastr.success(responseData.msg);
                        window.location.href = "{{ route('home') }}"
                    } else {
                        toastr.error(responseData.msg.phone);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }
    </script>

    <script>
        document.getElementById('send-verification').addEventListener('click', function() {
            const phoneInputElement = document.getElementById('register_customer_phone');
            const phoneInputValue = phoneInputElement.value.trim();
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
            const phoneInputElement = document.getElementById('register_customer_phone');
            const phoneInputValue = phoneInputElement.value.trim();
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
                        document.getElementById("otp-container").style.display = "none";
                        const sendVerification = document.getElementById("send-verification");
                        sendVerification.innerHTML =
                            '<img width="24" src="{{ asset('assets/front/imgs/theme/icons/true.jpg') }}" alt="Validated">';
                        sendVerification.disabled = true;
                        isVerify = true;
                        verifyPhone = mobile;
                        verifyCountryCode = countryCode;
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
    </script>

    <script>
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
        function togglePasswordVisibility(inputId) {
            const input = document.getElementById(inputId);
            const eyeIcon = document.querySelector(`#toggle-${inputId} i`);

            if (input.type === "password") {
                input.type = "text";
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        function togglePasswordConfirmationVisibility(inputId) {
            const input = document.getElementById(inputId);
            const eyeIcon = document.querySelector(`#toggle-${inputId} i`);

            if (input.type === "password") {
                input.type = "text";
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>

</html>
