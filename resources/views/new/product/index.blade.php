@extends('layouts.new.layout')
@section('content')
    <!-- get selected main id -->
    @php
    $selected_main_id = '';
    $default_extra_price = 0;
    $default_extra_stock = 0;
    @endphp

    <!-- Attr -->
    @if (isset($main_attributes) && !empty($main_attributes))
        @foreach ($main_attributes as $main_attribute)
            @if (!empty($main_attribute['options']))
                @foreach ($main_attribute['options'] as $option)
                    @php
                        if (!in_array($option['id'], $options_ids)) {
                            continue;
                        }
                        $active = '';
                        if (app('App\Http\Controllers\Front\CatalogController')::get_is_default($option['id'], $attributes)) {
                            $active = 'active';
                            $selected_main_id .= $option['id'] . '_';
                        }

                    @endphp
                @endforeach
            @endif
        @endforeach
    @else
        @php
            $default_extra_stock = $productt['stock'];
        @endphp
    @endif

    @php
    if (!empty($selected_main_id)) {
        $get_main_info = app('App\Http\Controllers\Front\CatalogController')::get_main_info(rtrim($selected_main_id, '_'), $attributes);
        $default_extra_price = $get_main_info['price'];
        $default_extra_stock = $get_main_info['qty'];
    }
    @endphp

    <!-- End Attr -->

    @php
    $attrPrice = 0;

    if ($productt->user_id != 0) {
        //$attrPrice = $productt->price + $gs->fixed_commission + ($productt->price/100) * $gs->percentage_commission ;
    }

    if (!empty($productt->size) && !empty($productt->size_price)) {
        //$attrPrice += $productt->size_price[0];
    }

    if (!empty($productt->attributes)) {
        $attrArr = json_decode($productt->attributes, true);
    }
    @endphp


    @if (!empty($attrArr))
        @foreach ($attrArr as $attrKey => $attrVal)
            @if (array_key_exists('details_status', $attrVal) && $attrVal['details_status'] == 1)
                @foreach ($attrVal['values'] as $optionKey => $optionVal)
                    @if ($loop->first)
                        @if (!empty($attrVal['prices'][$optionKey]))
                            @php
                                $attrPrice = $attrPrice + $attrVal['prices'][$optionKey] * $curr->value;
                            @endphp
                        @endif
                    @endif
                @endforeach
            @endif
        @endforeach
    @endif

    @php
    $withSelectedAtrributePrice = $attrPrice + $productt->price;
    $withSelectedAtrributePrice = round($withSelectedAtrributePrice * $curr->value, 2);

    @endphp
    @php
    $hide_cart = "style='display:none !important';";
    $show_out_of_stock = 'style=display:block !important;';
    if ($default_extra_stock != 0) {
        $hide_cart = 'style=display:block !important;';
        $show_out_of_stock = 'style=display:none !important;';
    }
    @endphp

    <div class="container">
        <div class="row">

            <!-- left -->
            @include('new.product.left', [
                'show_out_of_stock' => $show_out_of_stock,
                'default_extra_price' => $default_extra_price,
                'default_extra_stock' => $default_extra_stock,
            ])
            <!-- End-left -->

            <!-- sidebar right-->
            {{-- @include('new.product.right') --}}
        </div>
    </div>

    <div style='display: none' class='product-options'>
        <input type='hidden' name='max_qty' value="{{ $default_extra_stock }}">
        <input type='hidden' name='extra_price' value="{{ $default_extra_price }}">
        <input type='hidden' name='product_price' id="main_price" value="{{ $productt->showPrice(false, 0, true) }}">
        <input type='hidden' name='m' value="{{ rtrim($selected_main_id, '_') }}" id="main_idd">
        @if (!empty($attributes))
            @foreach ($attributes as $attributes)
                <input type='hidden' class='option-row' data-price="{{ $attributes->price * $curr->value }}"
                    data-qty="{{ $attributes->qty }}" data-main-id="{{ $attributes->id }}"
                    data-options-id="{{ $attributes->main_id }}" />
            @endforeach
        @endif
    </div>
    @if (isset($user_products))
    @include('new.product.user_interest_products', [
        'user_products' => $user_products,
    ])
    @endif
@endsection

@section('footer_script')
    <script type="text/javascript"
        src="{{ asset('assets/new') }}/frontend/themes/new_theme/javascript/jquery/jquery.elevateZoom-3.0.8.min.js">
    </script>

    <script type="text/javascript">
        $("#zoom_mw").elevateZoom({
            scrollZoom: true
        });
        $(document).ready(function() {
            var zoomCollection = '.large-image img';
            $(zoomCollection).elevateZoom({
                lensSize: "200",
                easing: true,
                zoomType: "inner",
                cursor: "crosshair",
                gallery: 'thumb-slider',
                galleryActiveClass: "active"
            });
            /*$('.large-image img').magnificPopup({
                    items: [
                    {src :'https://www.toggar.com/uploads/original_images/1456477719_798593.jpg'},
                  ],
                  gallery: { enabled: true, preload: [0,2] },
                  type: 'image',
                  mainClass: 'mfp-fade',
                  callbacks: {
                    open: function() {
                      var activeIndex = parseInt($('#thumb-slider .img.active').attr('data-index'));
                      var magnificPopup = $.magnificPopup.instance;
                      magnificPopup.goTo(activeIndex);
                    }
                  }
                });*/

        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {

            $('.product-options li').click(function() {
                $(this).addClass(function() {
                    if ($(this).hasClass("active")) return "";
                    return "active";
                });

                $(this).siblings("li").removeClass("active");
                $(this).parent().find('.selected-option').html('<span class="label label-success">' + $(
                    this).find('img').data('original-title') + '</span>');
            })

            //Call JQuery lightSlider Settings
            var thumbslider = $(".thumb-vertical-outer .thumb-vertical").lightSlider({
                item: 4,
                autoWidth: false,
                vertical: true,
                slideMargin: 0,
                verticalHeight: 420,
                pager: false,
                controls: false,
                prevHtml: '<i class="fa fa-angle-up"></i>',
                nextHtml: '<i class="fa fa-angle-down"></i>',
                responsive: [{
                        breakpoint: 1199,
                        settings: {
                            verticalHeight: 312,
                            item: 3,
                        }
                    },
                    {
                        breakpoint: 1024,
                        settings: {
                            verticalHeight: 500,
                            item: 4,
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            verticalHeight: 360,
                            item: 3,
                        }
                    },
                    {
                        breakpoint: 479,
                        settings: {
                            verticalHeight: 120,
                            item: 1,
                        }
                    }
                ]
            });

            //Call JQuery lightSlider - Go to previous slide
            if (6 >= 4) {
                $('#thumb-slider-prev').click(function() {
                    thumbslider.goToPrevSlide();
                });
                $('#thumb-slider-next').click(function() {
                    thumbslider.goToNextSlide();
                });
            } else {
                $('#thumb-slider .slider-btn').hide();
            }


            $("#thumb-slider .owl2-item").each(function() {
                $(this).find("[data-index='0']").addClass('active');
            });

            /*$('.thumb-video').magnificPopup({
              type: 'iframe',
              iframe: {
                patterns: {
                  youtube: {
                          index: 'youtube.com/', // String that detects type of video (in this case YouTube). Simply via url.indexOf(index).
                          id: 'v=', // String that splits URL in a two parts, second part should be %id%
                          src: '//www.youtube.com/embed/%id%?autoplay=1' // URL that will be set as a source for iframe.
                        },
                      }
                    }
                  });*/
        });
    </script>
    <script type="text/javascript"
        src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/lightslider/lightslider.js"></script>
    <script type="text/javascript"
        src="{{ asset('assets/new') }}/frontend/themes/new_theme/javascript/jquery/jquery.elevateZoom-3.0.8.mindabd.js?v=masa33642">
    </script>
    @include('new.product.script')
@endsection
