<header id="header" class=" variant">
    <div class="mob-lang" style="display: none;">
        <button type="button" class="btn btn-default" data-toggle="modal" data-target="#myModal">Language</button>
        <div class="modal fade" id="myModal" role="dialog">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-body">
                        <ul>
                            <li>
                                <a href="#">
                                    <img class="right-5"
                                        src="{{ asset('assets/new') }}/frontend/themes/my_theme/images/en.jpg" />English
                                </a>
                            <li><a href="ar.html"><img class="right-5"
                                        src="{{ asset('assets/new') }}/frontend/themes/my_theme/images/ar.jpg" />عربي</a>
                            </li>
                            <li><a href="de.html"><img class="right-5"
                                        src="{{ asset('assets/new') }}/frontend/themes/my_theme/images/de.jpg" />Deutsch</a>
                            </li>
                            <li><a href="fr.html"><img class="right-5"
                                        src="{{ asset('assets/new') }}/frontend/themes/my_theme/images/fr.jpg" />Français</a>
                            </li>
                            <li><a href="es.html"><img class="right-5"
                                        src="{{ asset('assets/new') }}/frontend/themes/my_theme/images/es.jpg" />Español</a>
                            </li>



                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>

    </div>
    <!--header-top-->
    <div class="header-top compact-hidden">

        <!-- left -->
        <nav class="navbar navbar-default" role="navigation">
            <div class="container">
                <div class="col-xs-10" style="display: none;">
                    <a href="en.html"><img src="{{ asset('assets/new') }}/frontend/themes/new_theme/images/logo.png"
                            title="Toggar" alt="Toggar"></a>
                </div>
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                        data-target="#bs-slide-dropdown">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                </div>

                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="bs-slide-dropdown">
                    <ul class="nav navbar-nav navbar-right">

                        {{-- <li><a href="{{ url('about') }}">{{ $langg->lang1 }}</a></li> --}}
                        <li><a href="{{ url('contact') }}">{{ $langg->lang20 }}</a></li>
                        @foreach ($recent_pages as $data)
                            <li><a href="{{ route('front.page', $data->slug) }}">{{ $langg->{$data->slug} }}</a>
                            </li>
                        @endforeach
                        <li class="dropdown language">
                            <a class="dropdown-toggle hidden-xs" data-toggle="dropdown" href="#">
                                <img class="right-5"
                                    src="{{ asset('assets/new') }}/frontend/themes/my_theme/images/en.jpg" />
                                {{ $lang == 'en' ? 'English' : ($lang == 'ar' ? 'العربية' : ($lang == 'ch' ? 'China' : ($lang == 'tr' ? 'Turkish' : 'Franch'))) }}
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                @foreach (DB::table('languages')->get() as $language)
                                    <li><a href="{{ route('front.language', $language->id) }}">
                                            {{ $language->language }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    </ul>

                </div>
                <!-- /.navbar-collapse -->
            </div><!-- /.container-fluid -->
        </nav>
        <!-- End-right -->
    </div>
    <!--End-header-top-->
    <!--header-center-->
    <div class="header-center compact-hidden">
        <div class="container">
            <!--logo-->
            <div class="navbar-logo col-md-3 col-sm-3">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('assets/images/' . $gs->logo) }}" alt="">
                </a>
            </div>
            <!--End-logo-->
            <!-- Search -->
            <div class="col-lg-6 col-md-6 col-sm-5 col-xs-12 header_search">
                <div id="sosearchpro" class="sosearchpro-wrapper so-search compact-hidden">
                    <form id="searchForm" method="get"
                        action="{{ route('front.category', [Request::route('category'), Request::route('subcategory'), Request::route('childcategory')]) }}">
                        @if (!empty(request()->input('sort')))
                            <input type="hidden" name="sort" value="{{ request()->input('sort') }}">
                        @endif
                        @if (!empty(request()->input('minprice')))
                            <input type="hidden" name="minprice" value="{{ request()->input('minprice') }}">
                        @endif
                        @if (!empty(request()->input('maxprice')))
                            <input type="hidden" name="maxprice" value="{{ request()->input('maxprice') }}">
                        @endif
                        <div id="search1" class="search input-group">
                            <div class="select_category filter_type icon-select">
                                <select class="no-border" name="category" id="category_select">
                                    <option value="">{{ $langg->lang1 }}</option>
                                    @foreach ($categories as $data)
                                        <option value="{{ $data->slug }}"
                                            {{ Request::route('category') == $data->slug ? 'selected' : '' }}>
                                            {{ $lang == 'en' ? $data->name : $data["name_$lang"] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <input class="autosearch-input form-control" id="autosearch-input" type="text"
                                value="{{ request()->input('search') }}" size="50" autocomplete="on"
                                placeholder=" ..." name="search" required="required">

                            <!-- <ul class="dropdown-menu"></ul> -->
                            <span class="bg-orange input-group-btn">
                                <button type="submit" class="button-search btn btn-default btn-lg"><i
                                        class="fa fa-search"></i></button>
                            </span>
                        </div>
                        <div id="auto_div"></div>
                    </form>
                </div>
            </div>
            <!-- membership -->
            <div class="header_custom_link membership">
                <a href="#" id="cart"><i class="fa fa-shopping-cart"></i> Cart <span
                        class="badge">{{ Session::has('cart') ? count(Session::get('cart')->items) : '0' }}</span></a>
                {{-- <a href="en/site/memberships.html">Memberships</a> --}}
            </div>
            <div id="header_content_cart">
                @include('layouts.new.cart')
            </div>
            <!-- End-membership -->
            <!-- Sign in -->
            <div class="header_custom_link">
                <div class="sc-hd">
                    <div class="sc-hd-header">
                        <div class="sc-hd-row sc-hd-main">
                            <div class="sc-hd-cell sc-hd-hide-s sc-hd-m-notify sc-hd-float-r">
                                <div class="J-hd-m-notify-tab sc-hd-ms-tab sc-hd-ms-ma J-sc-hd-ms-ma" data-tab="ma">
                                    @if (!Auth::guard('web')->check())
                                        <div class="J-hd-m-notify-tab-trigger  sc-hd-ms-trigger sc-hd-ms-unsign"
                                            data-tab="ma">
                                            <div class="sc-hd-ms-icon sc-hd-i-unsignavatar"></div>
                                            <div class="sc-hd-ms-title-top" style="height: auto">
                                                <span class="sc-hd-ms-login" style="margin-top: 10px;display: block;">
                                                    <a href="{{ url('user/login') }}">
                                                        {{ $langg->lang13 . ' | ' . $langg->lang12 }}
                                                    </a>
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="J-hd-m-notify-tab-trigger  sc-hd-ms-trigger sc-hd-ms-unsign"
                                            data-tab="ma">
                                            <div class="sc-hd-ms-icon sc-hd-i-unsignavatar"></div>
                                            <div class="sc-hd-ms-title">
                                                <a style="margin-top: 10px;display: block"
                                                    href="en/site/loginf80f.html?return_url=/en/dashboard/profile"
                                                    target="_self">{{ $langg->lang11 }}</a>
                                            </div>
                                        </div>
                                        <div class="sc-hd-ms-panel hidden-xs">
                                            <a class="sc-hd-ms-maentrys" target="_self"
                                                href="{{ route('user-dashboard') }}">{{ $langg->lang221 }}</a>
                                            <a class="sc-hd-ms-maentrys" target="_self"
                                                href="{{ route('user-profile') }}">{{ $langg->lang205 }}</a>
                                            @if (Auth::user()->IsVendor())
                                                <a class="sc-hd-ms-maentrys" target="_self"
                                                    href="{{ route('vendor-dashboard') }}">{{ $langg->lang222 }}</a>
                                            @endif
                                            <a class="sc-hd-ms-maentrys" target="_self"
                                                href="{{ route('user-logout') }}">{{ $langg->lang223 }}</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End sign in -->
            <!-- End-Search -->
        </div>
    </div>
    <!--End-header-center-->
    <!--header-bottom-->
    <div class="header-bottom">
        <div class="container">
            <div class="row">
                <div class="header-bottom-inner">
                    <div class="header-bottom-left col-md-3 col-sm-2 col-xs-2">
                        <div class="responsive so-megamenu">
                            <div class="so-vertical-menu no-gutter">
                                <nav class="navbar-default">
                                    <div class=" container-megamenu container vertical">
                                        <div id="menuHeading">
                                            <div class="megamenuToogle-wrapper">
                                                <div class="megamenuToogle-pattern">
                                                    <div class="container">
                                                        <a href="en/categories.html">{{ $langg->lang1 }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="navbar-header hidden-lg hidden-md">
                                            <button type="button" id="show-verticalmenu" data-toggle="collapse"
                                                class="navbar-toggle">
                                                <span class="icon-bar"></span>
                                                <span class="icon-bar"></span>
                                                <span class="icon-bar"></span>
                                            </button>
                                        </div>
                                        <div class="vertical-wrapper"><span id="remove-verticalmenu"
                                                class="fa fa-times"></span>
                                            <div class="megamenu-pattern">
                                                <div class="container">
                                                    @include('layouts.new.categories')
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </nav>
                            </div>
                        </div>
                    </div>
                    <div class="header-breadcrumbs col-md-9 col-sm-10 hidden-xs">
                        <ul class="menu-breadcrumbs">

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End-header-bottom-->
</header>
<!--End-Header-->
