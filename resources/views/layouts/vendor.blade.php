<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, maximum-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="author" content="GeniusOcean">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Title -->
    <title>{{ $gs->title }}</title>
    <!-- favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/' . $gs->favicon) }}" />
    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
        <link rel="stylesheet" href="{{ asset('/assets/front/css/main-ar.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('/assets/front/css/main-en.css') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('/assets/front/css/main.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/front/css/my-style.css') }}">
    <!-- Bootstrap -->
    <link href="{{ asset('/assets/vendor/css/bootstrap.min.css') }}" rel="stylesheet" />
    <!-- Fontawesome -->
    <link rel="stylesheet" href="{{ asset('/assets/vendor/css/fontawesome.css') }}">
    <!-- icofont -->
    <link rel="stylesheet" href="{{ asset('/assets/vendor/css/icofont.min.css') }}">
    <!-- Sidemenu Css -->
    <link href="{{ asset('/assets/admin/plugins/fullside-menu/css/dark-side-style.css') }}" rel="stylesheet" />
    <link href="{{ asset('/assets/vendor/plugins/fullside-menu/waves.min.css') }}" rel="stylesheet" />

    <link href="{{ asset('/assets/vendor/css/plugin.css') }}" rel="stylesheet" />

    <link href="{{ asset('/assets/vendor/css/jquery.tagit.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('/assets/vendor/css/bootstrap-coloroicker.css') }}">
    <!-- Main Css -->
    {{--  {{ $langg->rtl }}
    @if ($langg->rtl == '1')  --}}
    {{--  <link href="{{ asset('assets/admin/css/rtl/style.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/admin/css/rtl/custom.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/admin/css/rtl/responsive.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/admin/css/common.css') }}" rel="stylesheet" />  --}}
    {{--  @else  --}}
    <link href="{{ asset('assets/admin/css/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/admin/css/custom.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/admin/css/responsive.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/admin/css/common.css') }}" rel="stylesheet" />
    {{--  @endif  --}}

    @yield('styles')
    <style>
        body {
            direction: ltr !important;
        }

        .mr-breadcrumb {
            text-align: left;
        }

        .page .header .menu-toggle-button .nav-link {
            right: 75%;
        }

        .add-product-content .product-description .body-area .left-area {
            justify-content: start;
        }
    </style>

</head>

<body>
    <div class="page">
        <div class="page-main">
            <!-- Header Menu Area Start -->
            <div class="header">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between">
                        <a class="admin-logo" target="_blank">
                            <img src="{{ asset('assets/images/' . $gs->logo) }}" alt="">
                        </a>
                        <div class="menu-toggle-button">
                            <a class="nav-link" href="javascript:" id="sidebarCollapse">
                                <div class="my-toggl-icon">
                                    <span class="bar1"></span>
                                    <span class="bar2"></span>
                                    <span class="bar3"></span>
                                </div>
                            </a>
                        </div>


                        <div class="right-eliment">
                            <ul class="list">

                                <li class="bell-area">
                                    <a id="notf_order" class="dropdown-toggle-1" href="javascript:">
                                        <i class="icofont-cart"></i>
                                        <span
                                            data-href="{{ route('vendor-order-notf-count', Auth::guard('web')->user()->id) }}"
                                            id="order-notf-count">{{ App\Models\UserNotification::countOrder(Auth::guard('web')->user()->id) }}</span>
                                    </a>
                                    <div class="dropdown-menu">
                                        <div class="dropdownmenu-wrapper"
                                            data-href="{{ route('vendor-order-notf-show', Auth::guard('web')->user()->id) }}"
                                            id="order-notf-show">
                                        </div>
                                    </div>
                                </li>

                                <li class="login-profile-area">
                                    <a class="dropdown-toggle-1" href="javascript:">
                                        <div class="user-img">
                                            @if (Auth::user()->is_provider == 1)
                                                <img src="{{ Auth::user()->photo ? asset(Auth::user()->photo) : asset('assets/images/noimage.png') }}"
                                                    alt="">
                                            @else
                                                <img src="{{ Auth::user()->photo ? asset('assets/images/users/' . Auth::user()->photo) : asset('assets/images/noimage.png') }}"
                                                    alt="">
                                            @endif
                                        </div>
                                    </a>
                                    @if (Auth::user()->IsVendor())
                                        <div class="dropdown-menu">
                                            <div class="dropdownmenu-wrapper">
                                                <ul>
                                                    <h5>{{ $langg->lang431 }}</h5>

                                                    <!--<li>-->
                                                    <!--    <a target="_blank"-->
                                                    <!--        href="{{ route('front.vendor', str_replace(' ', '-', Auth::user()->shop_name)) }}"><i-->
                                                    <!--            class="fas fa-eye"></i> {{ $langg->lang432 }}</a>-->
                                                    <!--</li>-->

                                                    <!--<li>-->
                                                    <!--    <a href="{{ route('user-dashboard') }}"><i-->
                                                    <!--            class="fas fa-sign-in-alt"></i> {{ $langg->lang433 }}</a>-->
                                                    <!--</li>-->

                                                    <li>
                                                        <a href="{{ route('vendor-profile-wizard') }}"><i
                                                                class="fas fa-user"></i> {{ $langg->lang434 }}</a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user-logout') }}"><i
                                                                class="fas fa-power-off"></i> {{ $langg->lang435 }}</a>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                    @else
                                        <div class="dropdown-menu">
                                            <div class="dropdownmenu-wrapper">
                                                <ul>
                                                    <h5>{{ $langg->lang431 }}</h5>

                                                    <li>
                                                        <a target="_blank"
                                                            href="{{ route('front.vendor', str_replace(' ', '-', Auth::user()->shop_name)) }}"><i
                                                                class="fas fa-eye"></i> {{ $langg->lang432 }}</a>
                                                    </li>

                                                    <li>
                                                        <a href="{{ route('user-dashboard') }}"><i
                                                                class="fas fa-sign-in-alt"></i>
                                                            {{ $langg->lang433 }}</a>
                                                    </li>

                                                    <li>
                                                        <a href="{{ route('vendor-profile') }}"><i
                                                                class="fas fa-user"></i> {{ $langg->lang434 }}</a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('user-logout') }}"><i
                                                                class="fas fa-power-off"></i>
                                                            {{ $langg->lang435 }}</a>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                    @endif

                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Header Menu Area End -->
            <div class="wrapper">
                <!-- Side Menu Area Start -->
                <nav id="sidebar" class="nav-sidebar">
                    <ul class="list-unstyled components" id="accordion">

                        <!--<li>-->
                        <!--    <a target="_blank"-->
                        <!--        href="{{ route('front.vendor', str_replace(' ', '-', Auth::user()->shop_name)) }}"-->
                        <!--        class="wave-effect"><i class="fas fa-eye mr-2"></i> {{ $langg->lang440 }}</a>-->
                        <!--</li>-->

                        <li>
                            <a href="{{ route('vendor-dashboard-by-id', ['id' => Auth::id()]) }}"
                                class="wave-effect "><i class="fa fa-home mr-2"></i>{{ $langg->lang441 }}</a>
                        </li>
                        <li>
                            <a href="#order" class="accordion-toggle wave-effect" data-toggle="collapse"
                                aria-expanded="false"><i
                                    class="fas fa-hand-holding-usd"></i>{{ $langg->lang442 }}</a>
                            <ul class="collapse list-unstyled" id="order" data-parent="#accordion">
                                <li>
                                    <a href="{{ route('vendor-order-index') }}"> {{ $langg->lang443 }}</a>
                                </li>
                            </ul>
                        </li>

                        <li>
                            <a href="#menu2" class="accordion-toggle wave-effect" data-toggle="collapse"
                                aria-expanded="false">
                                <i class="icofont-cart"></i>{{ $langg->lang444 }}
                            </a>
                            <ul class="collapse list-unstyled" id="menu2" data-parent="#accordion">
                                <li>
                                    <a href="{{ route('vendor-prod-types') }}"><span>{{ $langg->lang445 }}</span></a>

                                </li>
                                <li>
                                    <a href="{{ route('vendor-prod-index') }}"><span>{{ $langg->lang446 }}</span></a>
                                </li>
                                <li>
                                    <a
                                        href="{{ route('admin-vendor-catalog-index') }}"><span>{{ $langg->lang785 }}</span></a>
                                </li>
                            </ul>
                        </li>

                        <!--<li>-->
                        <!--    <a href="#affiliateprod" class="accordion-toggle wave-effect" data-toggle="collapse"-->
                        <!--        aria-expanded="false">-->
                        <!--        <i class="icofont-cart"></i>{{ $langg->lang447 }}-->
                        <!--    </a>-->
                        <!--    <ul class="collapse list-unstyled" id="affiliateprod" data-parent="#accordion">-->
                        <!--        <li>-->
                        <!--            <a-->
                        <!--                href="{{ route('vendor-import-create') }}"><span>{{ $langg->lang448 }}</span></a>-->
                        <!--        </li>-->
                        <!--        <li>-->
                        <!--            <a-->
                        <!--                href="{{ route('vendor-import-index') }}"><span>{{ $langg->lang449 }}</span></a>-->
                        <!--        </li>-->
                        <!--    </ul>-->
                        <!--</li>-->


                        <!--<li>-->
                        <!--    <a href="{{ route('vendor-prod-import') }}"><i-->
                        <!--            class="fas fa-upload"></i>{{ $langg->lang450 }}</a>-->
                        <!--</li>-->

                        <!--<li>-->
                        <!--    <a href="{{ route('vendor-prod-import-v2') }}"><i-->
                        <!--            class="fas fa-upload"></i>{{ $langg->lang450 }} V2</a>-->
                        <!--</li>-->


                        <li>
                            <a href="{{ route('vendor-wt-index') }}" class=" wave-effect"><i
                                    class="fas fa-list"></i>{{ $langg->lang451 }}</a>
                        </li>


                        <li>
                            <a href="#vendoroffers" class="accordion-toggle wave-effect" data-toggle="collapse"
                                aria-expanded="false">
                                <i class="icofont-cart"></i>{{ $langg->lang817 }}
                            </a>
                            <ul class="collapse list-unstyled" id="vendoroffers" data-parent="#accordion">
                                <!--<li>-->
                                <!--    <a-->
                                <!--        href="{{ route('vendor-offers-create') }}"><span>{{ optional($langg)->lang819 }}</span></a>-->
                                <!--</li>-->
                                <li>
                                    <a href="{{ route('vendor-offers-index') }}"><span>Store offers</span></a>
                                </li>
                            </ul>
                        </li>

                        <li>
                            <a href="#general" class="accordion-toggle wave-effect" data-toggle="collapse"
                                aria-expanded="false">
                                <i class="fas fa-cogs"></i>{{ $langg->lang452 }}
                            </a>
                            <ul class="collapse list-unstyled" id="general" data-parent="#accordion">
                                <li>
                                    <a href="{{ route('vendor-profile') }}"><span>change profile image</span></a>
                                </li>
                                <li>
                                    <a
                                        href="{{ route('vendor-service-index') }}"><span>{{ $langg->lang453 }}</span></a>
                                </li>
                                <li>
                                    <a href="{{ route('vendor-banner') }}"><span>{{ $langg->lang454 }}</span></a>
                                </li>
                                @if ($gs->vendor_ship_info == 1)
                                    <li>
                                        <a
                                            href="{{ route('vendor-shipping-index') }}"><span>{{ $langg->lang719 }}</span></a>
                                    </li>
                                @endif
                                @if ($gs->multiple_packaging == 1)
                                    <li>
                                        <a
                                            href="{{ route('vendor-package-index') }}"><span>{{ $langg->lang721 }}</span></a>
                                    </li>
                                @endif
                                <li>
                                    <a
                                        href="{{ route('vendor-social-index') }}"><span>{{ $langg->lang456 }}</span></a>
                                </li>
                            </ul>
                        </li>

                    </ul>
                </nav>
                <!-- Main Content Area Start -->
                @yield('content')
                <!-- Main Content Area End -->
            </div>
        </div>
    </div>

    @php
        use App\Models\Currency;
        $curr = Currency::where('is_default', '=', 1)->first();
    @endphp

    <script type="text/javascript">
        var mainurl = "{{ url('/') }}";
        var admin_loader = {{ $gs->is_admin_loader }};
        var whole_sell = {{ $gs->wholesell }};
        var langg = {!! json_encode($langg) !!};
        var getattrUrl = '{{ route('vendor-prod-getattributes') }}';
        var curr = {!! json_encode($curr) !!};
    </script>

    <!-- Dashboard Core -->
    <script src="{{ asset('assets/vendor/js/vendors/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/vendors/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/jqueryui.min.js') }}"></script>
    <!-- Fullside-menu Js-->
    <script src="{{ asset('assets/vendor/plugins/fullside-menu/jquery.slimscroll.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/plugins/fullside-menu/waves.min.js') }}"></script>

    <script src="{{ asset('assets/vendor/js/plugin.js') }}"></script>

    <script src="{{ asset('assets/vendor/js/Chart.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/tag-it.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/nicEdit.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap-colorpicker.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/notify.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/load.js') }}"></script>
    <!-- Custom Js-->
    <script src="{{ asset('assets/vendor/js/custom.js') }}"></script>
    <!-- AJAX Js-->
    <script src="{{ asset('assets/vendor/js/myscript.js') }}"></script>
    @yield('scripts')
    @stack('bottom')
    @if ($gs->is_admin_loader == 0)
        <style>
            div#geniustable_processing {
                display: none !important;
            }
        </style>
    @endif
    <script>
        $(function() {
            $(".translate-text").unbind("click").click(function() {
                let from = $(this).attr("data-from");
                let attr = $(this).attr("data-name");
                let text = $("form").find('[name="' + attr + '"]').val();
                let fieldName = attr + (from == "en" ? "" : "_" + from);
                if (nicEditors.findEditor(fieldName))
                    text = nicEditors.findEditor(fieldName).getContent();
                $(this).removeClass("fa-language translate-text hand").addClass("fa-spinner fa-spin");
                translateText(text, from, attr)
            });
        })

        function translateText(text, from, fieldName) {
            $.ajax({
                method: "POST",
                url: "{{ route('translate-text') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    text: text,
                    from: from
                },
                dataType: "json",
                success: function(res) {
                    res.data.forEach(element => {
                        if (element.lang == "en") {
                            if ($("form").find('input[name="' + fieldName + '"]').length > 0 && $(
                                    "form").find('input[name="' + fieldName + '"]').val() == "") {
                                $("form").find('input[name="' + fieldName + '"]').val(element.data);
                            }
                            if (nicEditors.findEditor(fieldName)) {
                                if (nicEditors.findEditor(fieldName).getContent() == "" || nicEditors
                                    .findEditor(fieldName).getContent() == "<br>")
                                    nicEditors.findEditor(fieldName).setContent(element.data);
                            }
                        } else {
                            let name = fieldName + '_' + element.lang;
                            if ($("form").find('input[name="' + name + '"]').length > 0 && $(
                                    "form").find('input[name="' + name + '"]').val() == "") {
                                $("form").find('input[name="' + name + '"]').val(element.data);
                            }
                            if (nicEditors.findEditor(name)) {
                                if (nicEditors.findEditor(name).getContent() == "" || nicEditors
                                    .findEditor(name).getContent() == "<br>")
                                    nicEditors.findEditor(name).setContent(element.data);
                            }
                        }
                        $("form").find('[data-name="' + fieldName + '"]').addClass(
                            "fa-language translate-text hand").removeClass("fa-spinner fa-spin");
                    });
                },
                error: function(res) {
                    console.log(res);
                    $("form").find('[data-name="' + fieldName + '"]').addClass(
                        "fa-language translate-text hand").removeClass("fa-spinner fa-spin");
                }
            });
        }
    </script>
</body>

</html>
