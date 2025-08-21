<!DOCTYPE html>
<!--[if IE]><![endif]-->
<!--[if IE 8 ]><html dir="ltr" lang="1" class="ie8"><![endif]-->
<!--[if IE 9 ]><html dir="ltr" lang="1" class="ie9"><![endif]-->
<!--[if (gt IE 9)|!(IE)]><!-->
<html dir="ltr" lang="en">
<!--<![endif]-->

<!-- Mirrored from www.toggar.com/en by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 02 Mar 2022 09:09:35 GMT -->
<!-- Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->

<head>
    <meta charset="UTF-8" />

    {{-- <script src="{{ asset('assets/new/cdn-cgi/apps/head/y1QAe5xE8jCH6aV15rsYyD4hk8U.js') }}"></script> --}}


    <!-- Google Tag Manager -->

    <meta name="csrf-param" content="_csrf">
    <meta name="csrf-token" content="MGQ3TzUzVEheJngLQEptOQYychtNcAQqRTZHKQ0HFQFWVkQ9XwdgGA==">

    <title>{{ $gs->title }}</title>

    @if (isset($page->meta_tag) && isset($page->meta_description))
        <meta name="keywords" content="{{ $page->meta_tag }}">
        <meta name="description" content="{{ $page->meta_description }}">
        <title>{{ $gs->title }}</title>
    @elseif(isset($blog->meta_tag) && isset($blog->meta_description))
        <meta name="keywords" content="{{ $blog->meta_tag }}">
        <meta name="description" content="{{ $blog->meta_description }}">
        <title>{{ $gs->title }}</title>
    @elseif(isset($productt))
        <meta name="keywords" content="{{ !empty($productt->meta_tag) ? implode(',', $productt->meta_tag) : '' }}">
        <meta name="description"
            content="{{ $productt->meta_description != null ? $productt->meta_description : strip_tags($productt->description) }}">
        <meta property="og:title" content="{{ $productt->name }}" />
        <meta property="og:description"
            content="{{ $productt->meta_description != null ? $productt->meta_description : strip_tags($productt->description) }}" />
        <meta property="og:image" content="{{ asset('assets/images/thumbnails/' . $productt->thumbnail) }}" />
        <meta name="author" content="GeniusOcean">
        <title>{{ substr($productt->name, 0, 11) . '-' }}{{ $gs->title }}</title>
    @else
        <meta name="keywords" content="{{ $seo->meta_keys }}">
        <meta name="author" content="GeniusOcean">
        <title>{{ $gs->title }}</title>
    @endif
    <script src="https://code.jquery.com/jquery-1.12.4.min.js"
        integrity="sha256-ZosEbRLbNQzLpnKIkEdrPv7lOy9C27hHQ+Xp8a4MxAQ=" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/new/a8efdc8d/yii.js') }}" type="19b82cd054f24beb258b8377-text/javascript"></script>
    <meta name="viewport" content="width=device-width, user-scalable=no, maximum-scale=1" />
    <!--[if IE]><meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"><![endif]-->

    <script src="{{ asset('assets/front/js/toastr.js') }}"></script>

    <link rel="stylesheet" href="{{ asset('assets/front/css/all.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/front/css/test.css') }}" type="text/css">

    <link href="{{ asset('assets/new') }}/frontend/themes/new_theme/js/lightslider/lightslider.css" type="text/css"
        rel="stylesheet" media="screen" />

    <link href="{{ asset('assets/images/' . $gs->favicon) }}" rel="icon" />
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,500,300,700,900' rel='stylesheet' type='text/css'>
    <link href="{{ asset('assets/new') }}/frontend/themes/new_theme/css/newletter.css" type="text/css" rel="stylesheet"
        media="screen" />

    <link href="{{ asset('assets/new') }}/frontend/themes/new_theme/css/bootstrap.mindabd.css?v=masa33642"
        rel="stylesheet" />
    <link href="{{ asset('assets/new') }}/frontend/themes/new_theme/css/font-awesome.mindabd.css?v=masa33642"
        rel="stylesheet" />
    <link href="{{ asset('assets/new') }}/frontend/themes/new_theme/css/libdabd.css?v=masa33642" rel="stylesheet">
    <link id="color_scheme"
        href="{{ asset('assets/new') }}/frontend/themes/new_theme/css/theme-orangedabd.css?v=masa33642"
        rel="stylesheet">
    <link href="{{ asset('assets/new') }}/frontend/themes/new_theme/css/customdabd.css?v=masa33642" type="text/css"
        rel="stylesheet" media="screen" />


    <link
        href="{{ asset('assets/new') }}/frontend/themes/new_theme/javascript/so_megamenu/wide-griddabd.css?v=masa33642"
        type="text/css" rel="stylesheet" media="screen" />
    <link href="{{ asset('assets/new') }}/frontend/themes/new_theme/javascript/so_deals/css/styledabd.css?v=masa33642"
        type="text/css" rel="stylesheet" media="screen" />
    <link href="{{ asset('assets/new') }}/frontend/themes/new_theme/javascript/so_deals/css/css3dabd.css?v=masa33642"
        type="text/css" rel="stylesheet" media="screen" />
    <link
        href="{{ asset('assets/new') }}/frontend/themes/new_theme/javascript/so_deals/css/animatedabd.css?v=masa33642"
        type="text/css" rel="stylesheet" media="screen" />
    <link
        href="{{ asset('assets/new') }}/frontend/themes/new_theme/javascript/so_deals/css/owl.carouseldabd.css?v=masa33642"
        type="text/css" rel="stylesheet" media="screen" />
    <link
        href="{{ asset('assets/new') }}/frontend/themes/new_theme/javascript/so_super_category/css/styledabd.css?v=masa33642"
        type="text/css" rel="stylesheet" media="screen" />
    <link
        href="{{ asset('assets/new') }}/frontend/themes/new_theme/javascript/so_latest_blog/css/styledabd.css?v=masa33642"
        type="text/css" rel="stylesheet" media="screen" />
    <!--<link href="/frontend/themes/new_theme/javascript/shortcode/shortcodes.css?v=masa33642" type="text/css" rel="stylesheet" media="screen" />-->
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/new') }}/frontend/themes/new_theme/css/responsivedabd.css?v=masa33642"
        media="screen" />
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/new') }}/frontend/themes/new_theme/css/ie9-and-updabd.css?v=masa33642" />
    <link rel="stylesheet"
        href="{{ asset('assets/new') }}/frontend/themes/new_theme/js/vectormap/jquery-jvectormap-rtldabd.css?v=masa33642">
    <link rel="stylesheet"
        href="{{ asset('assets/new') }}/frontend/themes/my_theme/v3/css/iconsdabd.css?v=masa33642">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
        integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script type="text/javascript">
        var mainurl = '{{ url('') }}';
    </script>
    <script src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/vectormap/jquery-1.11.mindabd.js?v=masa33642"
        type="text/javascript"></script>

    <link rel="stylesheet"
        href="{{ asset('assets/new') }}/frontend/themes/new_theme/css/jquery-confirmdabd.css?v=masa33642">
    <script type="19b82cd054f24beb258b8377-text/javascript"
        src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/jquery-confirmdabd.js?v=masa33642"></script>

    @include('layouts.new.css.cart')

    <style type="text/css">
        /*body , .h1, .h2, .h3, .h4, .h5, .h6, h1, h2, h3, h4, h5, h6 {font-family: 'Cairo';}
  body {background-color:inherit;}*/
    </style>

    <script async src='{{ asset('assets/new') }}/cdn-cgi/challenge-platform/h/g/scripts/invisible.js'></script>
</head>

@yield('styles')
<style>
    .header-top .navbar-left,
    .header-top .navbar-right {
        display: flex !important;
        flex-direction: row !important;
    }

    .page-menu {
        display: none;
    }

    .menu-breadcrumbs li {
        display: inline;
    }

    .so-vertical-menu:hover ul.megamenu {
        display: block !important;
    }

    #header {
        margin-bottom: 0 !important;
    }

    .breadcrumb-area .pages li a::after {
        top: -1px !important;
    }

    .page-center ul.pagination li {
        border-radius: 0 !important;
        background: #ffffff !important;
    }

    .recent-post-widget .post-list li .post {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
    }

    .recent-post-widget .post-list li .post .post-img {
        margin-right: 15px;
    }

    .recent-post-widget .post-list li .post .post-details {
        -webkit-box-flex: 1;
        -ms-flex: 1;
        flex: 1;
    }

    .recent-post-widget .post-list li .post .post-details .post-title {
        color: #333333 !important;
    }

    .header-top ul.dropdown-menu {
        position: absolute;
    }
</style>

<body>



    <body class="common-home ltr res layout-1">
        @include('layouts.new.header')

        @yield('content')
        @include('layouts.new.footer')


        @include('layouts.new.modal')
    </body>

</html>
