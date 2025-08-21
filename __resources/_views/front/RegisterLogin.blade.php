<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <title>Cocos Cake | Register - Login</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta property="og:title" content="">
    <meta property="og:type" content="">
    <meta property="og:url" content="">
    <meta property="og:image" content="">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/imgs/theme/favicon.svg">
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/front/css/main.css') }}">


</head>

<body>
    <header class="header-area header-style-3 header-height-2">
        <div class="header-top header-top-ptb-1 d-none d-lg-block">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-4">
                        <div class="header-info">
                            <ul>
                                <li><i class="fi-rs-smartphone"></i> <a href="#">+971 50 314 0232</a></li>
                                <li><i class="fi-rs-marker"></i><a href="{{ route('front.contact') }}">{{trans('front.F001')}}</a>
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
                                    <a class="language-dropdown-active"  href="{{ LaravelLocalization::getLocalizedURL('en') }}"> <i class="fi-rs-world"></i>
                                        English <i class="fi-rs-angle-small-down"></i></a>
                                    <ul class="language-dropdown">
                                        <li><a  href="{{ LaravelLocalization::getLocalizedURL('ar') }}"><img
                                                    src="{{ asset('assets/front/imgs/theme/flag-ar.png') }}"
                                                    alt="">Arbic</a></li>

                                    </ul>
                                </li>
                                @if (Auth::guard('web')->check())
                                    <li>
                                        <a class="language-dropdown-active"> <i class="fi-rs-user"></i>
                                            Hi {{ Auth::guard('web')->user()->name }} <i
                                                class="fi-rs-angle-small-down"></i></a>
                                        <ul class="language-dropdown">
                                            <li><a href="{{ route('user-profile') }}">{{trans('front.F002')}}</a></li>

                                            <li><a href="{{ route('user-logout') }}">{{trans('front.F003')}}</a></li>
                                        </ul>
                                    </li>
                                @else
                                    <i class="fi-rs-user"></i>

                                    <a href="{{ route('user.login') }}">{{trans('front.F004')}}</a>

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
                        <a href="{{ route('home') }}"><img src="{{ asset('assets/front/imgs/theme/cocologo.jpg') }}"
                                alt="logo"></a>
                    </div>
                    <div class="header-right">
                        <div class="search-style-2">
                            <input class="typeahead form-control" id="search" type="text">
                        </div>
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
                        <a href="{{ route('home') }}"><img src="{{ asset('assets/front/imgs/theme/cocologo.jpg') }}"
                                alt="logo"></a>
                    </div>
                    <div class="header-nav d-none d-lg-flex">
                        <div class="main-categori-wrap d-none d-lg-block">
                            <a class="categori-button-active" href="#">
                                <span class="fi-rs-apps"></span> {{trans('front.F008')}}
                            </a>
                            <div class="categori-dropdown-wrap categori-dropdown-active-large">
                                <ul>
                                    @foreach ($categories as $category)
                                        <li><a
                                                href="{{ route('category.show', $category->name) }}">{{ $category->name }}</a>
                                        </li>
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
                                    <li><a class="active" href="{{ route('home') }}">{{trans('front.F009')}} </i></a>


                                    </li>
                                    <li>
                                        <a href="{{ route('front.about') }}">{{trans('front.F010')}}</a>
                                    </li>



                                    <li><a href="#">Pages <i class="fi-rs-angle-down"></i></a>
                                        <ul class="sub-menu">

                                            <li><a href="{{ route('front.contact') }}">{{trans('front.F011')}}</a></li>

                                            <li><a href="{{ route('user.login') }}">{{trans('front.F004')}}</a></li>
                                            <li><a href="{{ route('front.policy') }}">{{trans('front.F012')}}</a></li>
                                            <li><a href="{{ route('front.term') }}">{{trans('front.F013')}}</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="hotline d-none d-lg-block">
                        <p><i class="fi-rs-headset"></i><span>Hotline</span> 1900 - 888 </p>
                    </div>
                    <div class="header-action-right d-block d-lg-none">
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
                    <a href="{{ route('home') }}"><img src="{{ asset('assets/front/imgs/theme/cocologo.jpg') }}"
                            alt="logo"></a>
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
                        <button type="submit"><i class="fi-rs-search"></i></button>
                    </form>
                </div>
                <div class="mobile-menu-wrap mobile-header-border">
                    <div class="main-categori-wrap mobile-header-border">
                        <a class="categori-button-active-2" href="#">
                            <span class="fi-rs-apps"></span> {{trans('front.F008')}}
                        </a>
                        <div class="categori-dropdown-wrap categori-dropdown-active-small">
                            <ul>
                                @foreach ($categories as $category)
                                    <li><a
                                            href="{{ route('category.show', $category->name) }}">{{ $category->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <!-- mobile menu start -->
                    <nav>
                        <ul class="mobile-menu">
                            <li class="menu-item-has-children"><a href="{{ route('home') }}">{{trans('front.F009')}}</a>
                            <li><a href="{{ route('front.about') }}">{{trans('front.F010')}}</a></li>
                            <li><a href="{{ route('front.contact') }}">{{trans('front.F011')}}</a></li>
                            <li><a href="{{ route('user.login') }}">{{trans('front.F004')}}</a></li>
                            <li><a href="{{ route('front.policy') }}">{{trans('front.F012')}}</a></li>
                            <li><a href="{{ route('front.term') }}">{{trans('front.F013')}}</a></li>

                        </ul>
                    </nav>
                    <!-- mobile menu end -->
                </div>
                <div class="mobile-header-info-wrap mobile-header-border">
                    <div class="single-mobile-header-info mt-30">
                        <a href="{{ route('front.contact') }}"> {{trans('front.F001')}} </a>
                    </div>
                    <div class="single-mobile-header-info">
                        <a href="{{ route('user.login') }}">{{trans('front.F004')}} </a>
                    </div>
                    <div class="single-mobile-header-info">
                        <a href="#">+971 50 314 0232 </a>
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
                    <a href="{{ route('home') }}" rel="nofollow">{{trans('front.F009')}}</a><span> {{trans('front.F004')}}</span>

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
                                            <h3 class="mb-30">{{trans('front.F042')}}</h3>
                                        </div>
                                        <form action="{{ route('user.login.submit') }}" method="POST">
                                            {{ csrf_field() }}
                                            <div class="form-group">
                                                <input type="email" required="" name="email"
                                                    placeholder="{{trans('front.F035')}}">
                                            </div>
                                            <div class="form-group">
                                                <input required="" type="password" name="password"
                                                    placeholder="{{trans('front.F043')}}">
                                            </div>
                                            <div class="login_footer form-group">
                                                <div class="chek-form">
                                                    <div class="custome-checkbox">
                                                        <input class="form-check-input" type="checkbox"
                                                            name="checkbox" id="exampleCheckbox1" value="">
                                                        <label class="form-check-label"
                                                            for="exampleCheckbox1"><span>Remember me</span></label>
                                                    </div>
                                                </div>
                                                <a class="text-muted" href="{{ route('user-forgot') }}">Forgot
                                                    password?</a>
                                            </div>

                                            <div class="form-group">
                                                <button type="submit" class="btn btn-fill-out btn-block hover-up"
                                                    name="login">{{trans('front.F042')}}</button>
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
                                            <h3 class="mb-30">{{trans('front.F044')}}</h3>
                                        </div>
                                        <p class="mb-50 font-sm">
                                            {{trans('front.F045')}}
                                        </p>
                                        <form action="{{ route('user-register-submit') }}" method="POST">
                                            {{ csrf_field() }}

                                            <div class="form-group">
                                                <input type="text" required="" name="name"
                                                    placeholder="{{trans('front.F046')}}">
                                            </div>
                                            <div class="form-group">
                                                <input type="email" required="" name="email"
                                                    placeholder="{{trans('front.F047')}}">
                                            </div>
                                            <div class="form-group">
                                                <input type="text" required="" name="phone"
                                                    placeholder="{{trans('front.F048')}}">
                                            </div>
                                            <div class="form-group">
                                                <input type="text" required="" name="address"
                                                    placeholder="{{trans('front.F037')}}">
                                            </div>
                                            <div class="form-group">
                                                <input required="" type="password" name="password"
                                                    placeholder="{{trans('front.F043')}}">
                                            </div>
                                            <div class="form-group">
                                                <input required="" type="password" name="password_confirmation"
                                                    placeholder="{{trans('front.F049')}}">
                                            </div>
                                            <div class="login_footer form-group">
                                                <div class="chek-form">
                                                    <div class="custome-checkbox">
                                                        <input class="form-check-input" type="checkbox"
                                                            name="checkbox" id="exampleCheckbox12" value="">
                                                        {{-- <label class="form-check-label" for="exampleCheckbox12"><span>I agree to terms &amp; Policy.</span></label> --}}
                                                    </div>
                                                </div>
                                                {{-- <a href="page-privacy-policy.html"><i class="fi-rs-book-alt mr-5 text-muted"></i>Lean more</a> --}}
                                            </div>
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-fill-out btn-block hover-up"
                                                    name="login">{{trans('front.F050')}} &amp; {{trans('front.F051')}}</button>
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
                                <h4 class="font-size-20 mb-0 ml-3">{{trans('front.F034')}}</h4>
                            </div>
                            <div class="col my-4 my-md-0 des">
                                <h5 class="font-size-15 ml-4 mb-0">...and receive <strong>$25 coupon for first
                                        shopping.</strong></h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <!-- Subscribe Form -->
                        <form class="form-subcriber d-flex wow fadeIn animated">
                            <input type="email" class="form-control bg-white font-small"
                                placeholder="{{trans('front.F035')}}">
                            <button class="btn bg-dark text-white" type="submit">{{trans('front.F036')}}</button>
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
                                        src="{{ asset('assets/front/imgs/theme/cocologo.jpg') }}"
                                        alt="logo"></a>
                            </div>
                            <h5 class="mt-20 mb-10 fw-600 text-grey-4 wow fadeIn animated">{{trans('front.F011')}}</h5>
                            <p class="wow fadeIn animated">
                                <strong>{{trans('front.F037')}}: </strong>Dubai, Sheikh Zayed Road,
                                Trade Center DIFC Trade Center 1
                                Dubai - Aspin commercial
                                Tower 50 floor - 5007 office
                            </p>
                            <p class="wow fadeIn animated">
                                <strong>{{trans('front.F038')}}: </strong>+971 50 314 0232
                            </p>
                            <p class="wow fadeIn animated">
                                <strong>{{trans('front.F039')}}: </strong>10:00 - 18:00, {{trans('front.F066')}} - {{trans('front.F067')}}
                            </p>
                            <h5 class="mb-10 mt-30 fw-600 text-grey-4 wow fadeIn animated">Follow Us</h5>
                            <div class="mobile-social-icon wow fadeIn animated mb-sm-5 mb-md-0">
                                <a href="#"><img
                                        src="{{ asset('assets/front/imgs/theme/icons/icon-facebook.svg') }}"
                                        alt=""></a>
                                <a href="#"><img
                                        src="{{ asset('assets/front/imgs/theme/icons/icon-twitter.svg') }}"
                                        alt=""></a>
                                <a href="#"><img
                                        src="{{ asset('assets/front/imgs/theme/icons/icon-instagram.svg') }}"
                                        alt=""></a>
                                <a href="#"><img
                                        src="{{ asset('assets/front/imgs/theme/icons/icon-pinterest.svg') }}"
                                        alt=""></a>
                                <a href="#"><img
                                        src="{{ asset('assets/front/imgs/theme/icons/icon-youtube.svg') }}"
                                        alt=""></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3">
                        <h5 class="widget-title wow fadeIn animated">{{trans('front.F010')}}</h5>
                        <ul class="footer-list wow fadeIn animated mb-sm-5 mb-md-0">
                            <li><a href="{{ route('front.about') }}">{{trans('front.F010')}}</a></li>
                            <li><a href="{{ route('front.policy') }}">{{trans('front.F012')}}</a></li>
                            <li><a href="{{ route('front.term') }}">{{trans('front.F013')}}</a></li>
                            <li><a href="{{ route('front.contact') }}">{{trans('front.F011')}}</a></li>

                        </ul>
                    </div>
                    <div class="col-lg-2  col-md-3">
                        <h5 class="widget-title wow fadeIn animated">{{trans('front.F040')}}</h5>
                        <ul class="footer-list wow fadeIn animated">
                            <li><a href="{{ route('user.login') }}">{{trans('front.F004')}}</a></li>
                            {{-- <li><a href="#">View Cart</a></li> --}}
                            {{-- <li><a href="#">My Wishlist</a></li> --}}
                            <li><a href="#">Help</a></li>
                            <li><a href="#">Order</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4">
                        <h5 class="widget-title wow fadeIn animated">Install App</h5>
                        <div class="row">
                            <div class="col-md-8 col-lg-12">
                                <p class="wow fadeIn animated">From App Store or Google Play</p>
                                <div class="download-app wow fadeIn animated">
                                    <a href="#" class="hover-up mb-sm-4 mb-lg-0"><img class="active"
                                            src="{{ asset('assets/front/imgs/theme/app-store.jpg') }}"
                                            alt=""></a>
                                    <a href="#" class="hover-up"><img
                                            src="{{ asset('assets/front/imgs/theme/google-play.jpg') }}"
                                            alt=""></a>
                                </div>
                            </div>
                            <div class="col-md-4 col-lg-12 mt-md-3 mt-lg-0">
                                <p class="mb-20 wow fadeIn animated">{{trans('front.F041')}}</p>
                                <img class="wow fadeIn animated"
                                    src="{{ asset('assets/front/imgs/theme/payment-method.png') }}" alt="">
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
                    <p class="float-md-left font-sm text-muted mb-0">&copy; 2022, <strong
                            class="text-brand">TechnoCode </strong> - HTML Ecommerce Template </p>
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
</body>

</html>
