@extends('layouts.front')

@section('styles')
    <style>
        .c-ad-t{
            margin-top:30px;
        }
        .content-color{
            margin-bottom: 20px;
            width: 100%;
            float: left;
        }
        .content-color .color{
            padding:5px;
        }
        .content-color .option strong{
            margin-bottom: 11px;
            display: block;
        }
    </style>
    <style>
        .custom-radio .custom-control-input:checked~.custom-control-label::after{
            display:none;
        }
        .custom-control.custom-radio.active label{
            border:1px solid #d81080 !important;
        }
        .custom-control.custom-radio label{
            padding: 5px;
            border-radius: 2px;
            cursor:pointer;
        }
        .custom-control-label::before{
            display:none !important;
        }
        .custom-control.custom-radio{
            padding-left:0px !important;
            padding-right:0px !important;
        }
    </style>
@endsection

@section('content')

    <!-- get selected main id -->
    @php
        $selected_main_id = "";
        $default_extra_price = 0;
        $default_extra_stock = 0;
    @endphp

    <!-- Attr -->
    @if(isset($main_attributes) && !empty($main_attributes))
        @foreach($main_attributes as $main_attribute)
            @if(!empty($main_attribute['options']))
                @foreach($main_attribute['options'] as $option)
                    @php
                        if(!in_array($option['id'],$options_ids)){
                         continue;
                        }
                        $active = "";
                       if(app('App\Http\Controllers\Front\CatalogController')::get_is_default($option['id'],$attributes)){
                        $active = "active";
                        $selected_main_id.=$option['id']."_";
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
        if(!empty($selected_main_id)){
         $get_main_info = app('App\Http\Controllers\Front\CatalogController')::get_main_info(rtrim($selected_main_id,'_'),$attributes);
         $default_extra_price = $get_main_info['price'];
         $default_extra_stock = $get_main_info['qty'];
        }
    @endphp

    <!-- End Attr -->

    @php
        $attrPrice = 0;

        if($productt->user_id != 0){
          //$attrPrice = $productt->price + $gs->fixed_commission + ($productt->price/100) * $gs->percentage_commission ;
          }

      if(!empty($productt->size) && !empty($productt->size_price)){
            //$attrPrice += $productt->size_price[0];
        }

        if(!empty($productt->attributes)){
          $attrArr = json_decode($productt->attributes, true);
        }
    @endphp


    @if (!empty($attrArr))
        @foreach ($attrArr as $attrKey => $attrVal)
            @if (array_key_exists("details_status",$attrVal) && $attrVal['details_status'] == 1)
                @foreach ($attrVal['values'] as $optionKey => $optionVal)
                    @if ($loop->first)
                        @if (!empty($attrVal['prices'][$optionKey]))
                            @php
                                $attrPrice = $attrPrice + $attrVal['prices'][$optionKey] * $curr->value
                            @endphp
                        @endif
                    @endif
                @endforeach
            @endif
        @endforeach
    @endif

    @php
        $withSelectedAtrributePrice = $attrPrice+$productt->price;
        $withSelectedAtrributePrice = round(($withSelectedAtrributePrice) * $curr->value,2)

    @endphp



    <div class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <ul class="pages">
                        <li><a href="{{route('home')}}">{{ $langg->lang17 }}</a></li>
                        <li>
                            <a href="{{route('front.category',$productt->category->slug)}}">{{ $lang == 'en' ? $productt->category->name : $productt->category["name_$lang"] }}</a>
                        </li>
                        @if($productt->subcategory_id != null)
                            <li><a
                                    href="{{ route('front.subcat',['slug1' => $productt->category->slug, 'slug2' => $productt->subcategory->slug]) }}">{{ $lang == 'en' ? $productt->subcategory->name : $productt->subcategory["name_$lang"] }}</a>
                            </li>
                        @endif
                        @if($productt->childcategory_id != null)
                            <li><a
                                    href="{{ route('front.childcat',['slug1' => $productt->category->slug, 'slug2' => $productt->subcategory->slug, 'slug3' => $productt->childcategory->slug]) }}">{{ $lang == 'en' ? $productt->childcategory->name : $productt->childcategory["name_$lang"] }}</a>
                            </li>
                        @endif
                        <li><a href="{{ route('front.product', $productt->slug) }}">{{ $lang == 'en' ? $productt->name : $productt["name_$lang"] }}</a>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Details Area Start -->
    <section class="product-details-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-{{ $gs->reg_vendor == 1 ? '9' : '12' }}">
                    <div class="row">
                        <div class="col-lg-5 col-md-12">

                            <div class="xzoom-container">
                                <img class="xzoom5" id="xzoom-magnific"
                                     src="{{filter_var($productt->photo, FILTER_VALIDATE_URL) ?$productt->photo:asset('assets/images/products/'.$productt->photo)}}"
                                     xoriginal="{{filter_var($productt->photo, FILTER_VALIDATE_URL) ?$productt->photo:asset('assets/images/products/'.$productt->photo)}}"/>
                                <div class="xzoom-thumbs">

                                    <div class="all-slider">
                                        <a href="{{filter_var($productt->photo, FILTER_VALIDATE_URL) ?$productt->photo:asset('assets/images/products/'.$productt->photo)}}">
                                            <img class="xzoom-gallery5" width="80"
                                                 src="{{filter_var($productt->photo, FILTER_VALIDATE_URL) ?$productt->photo:asset('assets/images/products/'.$productt->photo)}}"
                                                 title="The description goes here">
                                        </a>
                                        @foreach($productt->galleries as $gal)
                                            <a href="{{asset('assets/images/galleries/'.$gal->photo)}}">
                                                <img class="xzoom-gallery5" width="80"
                                                     src="{{asset('assets/images/galleries/'.$gal->photo)}}"
                                                     title="The description goes here">
                                            </a>
                                        @endforeach
                                    </div>

                                </div>
                            </div>

                        </div>

                        <div class="col-lg-7">
                            <div class="right-area">
                                <div class="product-info">
                                    <h4 class="product-name">{{ $lang == 'en' ? $productt->name : $productt["name_$lang"] }}</h4>
                                    <div class="info-meta-1">
                                        <ul>

                                            @if($productt->type == 'Physical')
                                                @if($productt->emptyStock()  && empty($main_attributes))

                                                    <li class="product-outstook">
                                                        <p>
                                                            <i class="icofont-close-circled"></i>
                                                            {{ $langg->lang78 }}
                                                        </p>
                                                    </li>
                                                @else
                                                    @php
                                                        $hide_cart = "style='display:none !important';";
                                                        $show_out_of_stock = 'style=display:block !important;';
                                                        if($default_extra_stock!=0){
                                                         $hide_cart = 'style=display:block !important;';
                                                         $show_out_of_stock = 'style=display:none !important;';
                                                        }
                                                    @endphp
                                                    <li class="product-outstook" {{ $show_out_of_stock }}>
                                                        <p>
                                                            <i class="icofont-close-circled"></i>
                                                            {{ $langg->lang78 }}
                                                        </p>
                                                    </li>
                                                    <li class="product-isstook" {!! $hide_cart !!}>
                                                        <p>
                                                            <i class="icofont-check-circled"></i>
                                                            {{ $gs->show_stock == 0 ? '' : $productt->stock }} {{ $langg->lang79 }}
                                                        </p>
                                                    </li>
                                                @endif
                                            @endif
                                            <li>
                                                <div class="ratings">
                                                    <div class="empty-stars"></div>
                                                    <div class="full-stars"
                                                         style="width:{{App\Models\Rating::ratings($productt->id)}}%"></div>
                                                </div>
                                            </li>
                                            <li class="review-count">
                                                <p>{{count($productt->ratings)}} {{ $langg->lang80 }}</p>
                                            </li>
                                            @if($productt->product_condition != 0)
                                                <li>
                                                    <div
                                                        class="{{ $productt->product_condition == 2 ? 'mybadge' : 'mybadge1' }}">
                                                        {{ $productt->product_condition == 2 ? 'New' : 'Used' }}
                                                    </div>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>

                                    <div class="product-price">
                                        <p class="title">{{ $langg->lang87 }} :</p>
                                        @if(isset($vendor_offers))
                                            <p class="price vendor_offers">
                            <span id="sizeprice">
                                @php
                                    $withSelectedAtrributePriceOffer = $vendor_offers->price;
                                    $withSelectedAtrributePriceOffer = round(($withSelectedAtrributePriceOffer) * $curr->value,2)
                                @endphp
                                {{ $withSelectedAtrributePriceOffer != 0 ?  $gs->currency_format == 0 ? $curr->sign.$withSelectedAtrributePriceOffer : $withSelectedAtrributePriceOffer.$curr->sign : $vendor_offers->price.$curr->sign }}
                            </span>
                                            </p>
                                        @else
                                            <p class="price">
                            <span id="sizeprice">
                                {!! $attrPrice != 0 ?  $gs->currency_format == 0 ? $curr->sign.$withSelectedAtrributePrice : $withSelectedAtrributePrice.$curr->sign :$productt->showPrice(true,$default_extra_price)  !!}
                            </span>
                                                <small>
                                                    <del>{{ $productt->showPreviousPrice() }}</del>
                                                </small>
                                            </p>
                                        @endif
                                        @if($productt->youtube != null)
                                            <a href="{{ $productt->youtube }}" class="video-play-btn mfp-iframe">
                                                <i class="fas fa-play"></i>
                                            </a>
                                        @endif
                                    </div>

                                    <div class="info-meta-2">
                                        <ul>

                                            @if($productt->type == 'License')

                                                @if($productt->platform != null)
                                                    <li>
                                                        <p>{{ $langg->lang82 }}: <b>{{ $productt->platform }}</b></p>
                                                    </li>
                                                @endif

                                                @if($productt->region != null)
                                                    <li>
                                                        <p>{{ $langg->lang83 }}: <b>{{ $productt->region }}</b></p>
                                                    </li>
                                                @endif

                                                @if($productt->licence_type != null)
                                                    <li>
                                                        <p>{{ $langg->lang84 }}: <b>{{ $productt->licence_type }}</b>
                                                        </p>
                                                    </li>
                                                @endif

                                            @endif

                                        </ul>
                                    </div>


                                    @if(!empty($productt->size))
                                        <!--<div class="product-size">
                                            <p class="title">{{ $langg->lang88 }} :</p>
                                            <ul class="siz-list">
                                                @php
                                                    $is_first = true
                                                @endphp
                                                @foreach($productt->size as $key => $data1)
                                                    <li class="{{ $is_first ? 'active' : '' }}">
                        <span class="box">{{ $data1 }}
                          <input type="hidden" class="size" value="{{ $data1 }}">
                          <input type="hidden" class="size_qty"
                                 value="{{ is_array($productt->size_qty) ? $productt->size_qty[$key] : $productt->size_qty }}">
                          <input type="hidden" class="size_key" value="{{$key}}">
                          <input type="hidden" class="size_price"
                                 value="{{is_array($productt->size_qty) ? round($productt->size_price[$key] * $curr->value,2) :  round($productt->size_price != null ? $productt->size_price : 0 * $curr->value,2)}}">
                        </span>
                                                    </li>
                                                    @php
                                                        $is_first = false
                                                    @endphp
                                                @endforeach
                                                <li>
                                            </ul>
                                        </div>-->
                                    @endif

                                    @if(!empty($productt->color))
                                        <!--<div class="product-color">
                                            <p class="title">{{ $langg->lang89 }} :</p>
                                            <ul class="color-list">
                                                @php
                                                    $is_first = true
                                                @endphp
                                                @foreach($productt->color as $key => $data1)
                                                    <li class="{{ $is_first ? 'active' : '' }}">
                                                        <span class="box" data-color="{{ $productt->color[$key] }}"
                                                              style="background-color: {{ $productt->color[$key] }}"></span>
                                                    </li>
                                                    @php
                                                        $is_first = false
                                                    @endphp
                                                @endforeach

                                            </ul>
                                        </div>-->
                                    @endif

                                    @if(!empty($productt->size))

                                        <input type="hidden" id="stock"
                                               value="{{ is_array($productt->size_qty) ? $productt->size_qty[0] : $productt->size_qty }}">
                                    @else
                                        @php
                                            $stck = (string)$productt->stock
                                        @endphp
                                        @if($stck != null)
                                            <input type="hidden" id="stock" value="{{ $stck }}">
                                        @elseif($productt->type != 'Physical')
                                            <input type="hidden" id="stock" value="0">
                                        @else
                                            <input type="hidden" id="stock" value="">
                                        @endif

                                    @endif
                                    <input type="hidden" id="product_price"
                                           value="{{ isset($vendor_offers) ? round($vendor_offers->price * $curr->value,2) : round($productt->vendorPrice() * $curr->value,2) }}">

                                    <input type="hidden" id="vendo_offer_price"
                                           value="{{ isset($vendor_offers) ? $vendor_offers->price : 0 }}">
                                    <input type="hidden" id="product_id" value="{{ $productt->id }}">
                                    <input type="hidden" id="curr_pos" value="{{ $gs->currency_format }}">
                                    <input type="hidden" id="curr_sign" value="{{ $curr->sign }}">
                                    <div class="info-meta-3">
                                        <ul class="meta-list">
                                            @if($productt->product_type != "affiliate")
                                                <li class="d-block count {{ $productt->type == 'Physical' ? '' : 'd-none' }}" @if(isset($hide_cart)) {!! $hide_cart !!} @endif>
                                                    <div class="qty">
                                                        <ul>
                                                            <li>
                              <span class="qtminus">
                                <i class="icofont-minus"></i>
                              </span>
                                                            </li>
                                                            <li>
                                                                <span class="qttotal">1</span>
                                                            </li>
                                                            <li>
                              <span class="qtplus">
                                <i class="icofont-plus"></i>
                              </span>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                            @endif

                                            @if (!empty($productt->attributes))
                                                @php
                                                    $attrArr = json_decode($productt->attributes, true)
                                                @endphp
                                            @endif
                                            @if (!empty($attrArr))
                                                <!--<div class="product-attributes my-4">
                                                    <div class="row">
                                                        @foreach ($attrArr as $attrKey => $attrVal)
                                                            @if (array_key_exists("details_status",$attrVal) && $attrVal['details_status'] == 1)

                                                                <div class="col-lg-6">
                                                                    <div class="form-group mb-2">
                                                                        <strong for=""
                                                                                class="text-capitalize">{{ str_replace("_", " ", $attrKey) }}
                                                                            :</strong>
                                                                        <div class="">
                                                                            @foreach ($attrVal['values'] as $optionKey => $optionVal)
                                                                                @if ($loop->first)
                                                                                    @if (!empty($attrVal['prices'][$optionKey]))
                                                                                        @php
                                                                                            $attrPrice = $attrPrice + $attrVal['prices'][$optionKey] * $curr->value
                                                                                        @endphp
                                                                                    @endif
                                                                                @endif
                                                                                <div
                                                                                    class="custom-control custom-radio">
                                                                                    <input type="hidden" class="keys"
                                                                                           value="">
                                                                                    <input type="hidden" class="values"
                                                                                           value="">
                                                                                    <input type="radio"
                                                                                           id="{{$attrKey}}{{ $optionKey }}"
                                                                                           name="{{ $attrKey }}"
                                                                                           class="custom-control-input product-attr"
                                                                                           data-key="{{ $attrKey }}"
                                                                                           data-price="{{ $attrVal['prices'][$optionKey] * $curr->value }}"
                                                                                           value="{{ $optionVal }}" {{ $loop->first ? 'checked' : '' }}>
                                                                                    <label class="custom-control-label"
                                                                                           for="{{$attrKey}}{{ $optionKey }}">{{ $optionVal }}

                                                                                        @if (!empty($attrVal['prices'][$optionKey]))
                                                                                            +
                                                                                            {{$curr->sign}} {{$attrVal['prices'][$optionKey] * $curr->value}}
                                                                                        @endif
                                                                                    </label>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>-->
                                            @endif
                                            @php

                                                @endphp

                                            {{-- <h3>Price: {{$attrPrice}}</h3> --}}

                                                <!-- print attr -->
                                                @if(isset($main_attributes) && !empty($main_attributes))
                                                    @php
                                                        $selected_main_id = "";
                                                    @endphp
                                                    @foreach($main_attributes as $main_attribute)
                                                        <div class="options content-color" style="
    clear: both;
">
                                                            <div class="option">
                                                                <strong>{{ $main_attribute['name'] }}</strong>
                                                            </div>
                                                            <div class="option">
                                                                @if(!empty($main_attribute['options']))
                                                                    <ul style="margin-top: 5px;margin-bottom: 5px;">
                                                                        @foreach($main_attribute['options'] as $option)
                                                                            @php
                                                                                if(!in_array($option['id'],$options_ids)){
                                                                                 continue;
                                                                                }
                                                                                $active = "";
                                                                                $checked = "";
                                                                               if(app('App\Http\Controllers\Front\CatalogController')::get_is_default($option['id'],$attributes)){
                                                                                $active = "active";
                                                                                $selected_main_id.=$option['id']."_";
                                                                                $checked = "checked='checked'";
                                                                               }

                                                                            @endphp
                                                                            <li class="@if(empty($option['color_code'])) {{ $active }} size @endif">
                                                                                <a href="#" class="@if(!empty($option['color_code'])) {{ $active }} @endif">
                                                                                    <input style="
    visibility: hidden;
    width: 0;
" data-group-id="{{ $main_attribute['id'] }}" data-group="{{ $main_attribute['name'] }}" data-value="{{ $option['name'] }}" data-color="{{ $option['color_code'] }}" {{ $checked }} class="input-color" type="radio" data-product-attribute="2" name="option_{{ $main_attribute['id'] }}" value="{{ $option['id'] }}">
                                                                                    <span  class="color @if(empty($option['color_code'])) auto-size @endif" style="@if(!empty($option['color_code'])) background-color: {{ $option['color_code'] }} @endif" >
                                        @if(!empty($option['color_code']))
                                                                                            <i class="fa fa-check"></i>
                                                                                        @else
                                                                                            {{ $option['name'] }}
                                                                                        @endif
                    </span>
                                                                                </a>
                                                                            </li>
                                                                        @endforeach
                                                                        @endif
                                                                    </ul>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endif

                                                <div style="
    clear: both;
"></div>
                                                <!-- end print attr -->



                                            @if($productt->product_type == "affiliate")

                                                <li class="addtocart">
                                                    <a href="{{ route('affiliate.product', $productt->slug) }}"
                                                       target="_blank"><i
                                                            class="icofont-cart"></i> {{ $langg->lang251 }}</a>
                                                </li>
                                            @else
                                                @if($productt->emptyStock() && $gs->not_ready_to_ship && empty($main_attributes))
                                                    <li class="addtocart">
                                                        <a href="javascript:"
                                                           @if($gs->not_ready_to_ship) rel-toggle="tooltip"
                                                           title="{{ $langg->lang822 }}"
                                                           @endif class="cart-out-of-stock @if($gs->not_ready_to_ship) red-btn @endif">
                                                            <i class="icofont-close-circled"></i>
                                                            {{ $langg->lang78 }}</a>
                                                    </li>
                                                    @if($gs->not_ready_to_ship)
                                                        <li class="addtocart">
                                                            <a href="javascript:" id="addcrt"><i
                                                                    class="icofont-cart"></i>{{ $langg->lang90 }}
                                                            </a>
                                                        </li>

                                                        <li class="addtocart">
                                                            <a id="qaddcrt" href="javascript:">
                                                                <i class="icofont-cart"></i>{{ $langg->lang251 }}
                                                            </a>
                                                        </li>
                                                        <br>
                                                        <br>

                                                    @endif
                                                @else

                                                    <li class="addtocart" @if(isset($hide_cart)) {!! $hide_cart !!} @endif>
                                                        <a href="javascript:" id="addcrt"><i
                                                                class="icofont-cart"></i>{{ $langg->lang90 }}</a>
                                                    </li>

                                                    <!--<li class="addtocart">
                                                        <a id="qaddcrt" href="javascript:">
                                                            <i class="icofont-cart"></i>{{ $langg->lang251 }}
                                                        </a>
                                                    </li>-->
                                                @endif

                                            @endif

                                            @if(Auth::guard('web')->check())
                                                <li class="favorite">
                                                    <a href="javascript:" class="add-to-wish"
                                                       data-href="{{ route('user-wishlist-add',$productt->id) }}"><i
                                                            class="icofont-heart-alt"></i></a>
                                                </li>
                                            @else
                                                <li class="favorite">
                                                    <a href="javascript:" data-toggle="modal"
                                                       data-target="#comment-log-reg"><i
                                                            class="icofont-heart-alt"></i></a>
                                                </li>
                                            @endif
                                            <li class="compare">
                                                <a href="javascript:" class="add-to-compare"
                                                   data-href="{{ route('product.compare.add',$productt->id) }}"><i
                                                        class="icofont-exchange"></i></a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="social-links social-sharing a2a_kit a2a_kit_size_32">
                                        <ul class="link-list social-links">
                                            <li>
                                                <a class="facebook a2a_button_facebook" href="">
                                                    <i class="fab fa-facebook-f"></i>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="twitter a2a_button_twitter" href="">
                                                    <i class="fab fa-twitter"></i>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="linkedin a2a_button_linkedin" href="">
                                                    <i class="fab fa-linkedin-in"></i>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="pinterest a2a_button_pinterest" href="">
                                                    <i class="fab fa-pinterest-p"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    <script async src="https://static.addtoany.com/menu/page.js"></script>


                                    @if($productt->ship != null)
                                        <p class="estimate-time">{{ $langg->lang86 }}: <b> {{ $productt->ship }}</b></p>
                                    @endif
                                    @if( $productt->sku != null )
                                        <p class="p-sku">
                                            {{ $langg->lang77 }}: <span class="idno">{{ $productt->sku }}</span>
                                        </p>
                                    @endif
                                    @if($gs->is_report)

                                        {{-- PRODUCT REPORT SECTION --}}

                                        @if(Auth::guard('web')->check())

                                            <div class="report-area">
                                                <a href="javascript:" data-toggle="modal"
                                                   data-target="#report-modal"><i
                                                        class="fas fa-flag"></i> {{ $langg->lang776 }}</a>
                                            </div>

                                        @else

                                            <div class="report-area">
                                                <a href="javascript:" data-toggle="modal"
                                                   data-target="#comment-log-reg"><i
                                                        class="fas fa-flag"></i> {{ $langg->lang776 }}</a>
                                            </div>
                                        @endif

                                        {{-- PRODUCT REPORT SECTION ENDS --}}

                                    @endif


                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div id="product-details-tab">
                                <div class="top-menu-area">
                                    <ul class="tab-menu">
                                        <li><a href="#tabs-1">{{ $langg->lang92 }}</a></li>
                                        <li><a href="#tabs-2">{{ $langg->lang93 }}</a></li>
                                        <li><a href="#tabs-3">{{ $langg->lang94 }}({{ count($productt->ratings) }})</a>
                                        </li>
                                        @if($gs->is_comment == 1)
                                            <li><a href="#tabs-4">{{ $langg->lang95 }}(<span
                                                        id="comment_count">{{ count($productt->comments) }}</span>)</a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                                <div class="tab-content-wrapper">
                                    <div id="tabs-1" class="tab-content-area">
                                        <p>{!! $productt->details !!}</p>
                                    </div>
                                    <div id="tabs-2" class="tab-content-area">
                                        <p>{!! $productt->policy !!}</p>
                                    </div>
                                    <div id="tabs-3" class="tab-content-area">
                                        <div class="heading-area">
                                            <h4 class="title">
                                                {{ $langg->lang96 }}
                                            </h4>
                                            <div class="reating-area">
                                                <div class="stars"><span
                                                        id="star-rating">{{App\Models\Rating::rating($productt->id)}}</span>
                                                    <i
                                                        class="fas fa-star"></i></div>
                                            </div>
                                        </div>
                                        <div id="replay-area">
                                            <div id="reviews-section">
                                                @if(count($productt->ratings) > 0)
                                                    <ul class="all-replay">
                                                        @foreach($productt->ratings as $review)
                                                            <li>
                                                                <div class="single-review">
                                                                    <div class="left-area">
                                                                        <img
                                                                            src="{{ $review->user->photo ? asset('assets/images/users/'.$review->user->photo):asset('assets/images/noimage.png') }}"
                                                                            alt="">
                                                                        <h5 class="name">{{ $review->user->name }}</h5>
                                                                        <p class="date">
                                                                            {{ Carbon\Carbon::createFromFormat('Y-m-d H:i:s',$review->review_date)->diffForHumans() }}
                                                                        </p>
                                                                    </div>
                                                                    <div class="right-area">
                                                                        <div class="header-area">
                                                                            <div class="stars-area">
                                                                                <ul class="stars">
                                                                                    <div class="ratings">
                                                                                        <div class="empty-stars"></div>
                                                                                        <div class="full-stars"
                                                                                             style="width:{{$review->rating*20}}%"></div>
                                                                                    </div>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                        <div class="review-body">
                                                                            <p>
                                                                                {{$review->review}}
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                @endforeach
                                                            </li>
                                                    </ul>
                                                @else
                                                    <p>{{ $langg->lang97 }}</p>
                                                @endif
                                            </div>
                                            @if(Auth::guard('web')->check())
                                                <div class="review-area">
                                                    <h4 class="title">{{ $langg->lang98 }}</h4>
                                                    <div class="star-area">
                                                        <ul class="star-list">
                                                            <li class="stars" data-val="1">
                                                                <i class="fas fa-star"></i>
                                                            </li>
                                                            <li class="stars" data-val="2">
                                                                <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i>
                                                            </li>
                                                            <li class="stars" data-val="3">
                                                                <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i>
                                                            </li>
                                                            <li class="stars" data-val="4">
                                                                <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i>
                                                            </li>
                                                            <li class="stars active" data-val="5">
                                                                <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="write-comment-area">
                                                    <div class="gocover"
                                                         style="background: url({{ asset('assets/images/'.$gs->loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);">
                                                    </div>
                                                    <form id="reviewform" action="{{route('front.review.submit')}}"
                                                          data-href="{{ route('front.reviews',$productt->id) }}"
                                                          method="POST">
                                                        @include('includes.admin.form-both')
                                                        {{ csrf_field() }}
                                                        <input type="hidden" id="rating" name="rating" value="5">
                                                        <input type="hidden" name="user_id"
                                                               value="{{Auth::guard('web')->user()->id}}">
                                                        <input type="hidden" name="product_id"
                                                               value="{{$productt->id}}">
                                                        <div class="row">
                                                            <div class="col-lg-12">
                                                                <textarea name="review"
                                                                          placeholder="{{ $langg->lang99 }}"
                                                                          required=""></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-lg-12">
                                                                <button class="submit-btn"
                                                                        type="submit">{{ $langg->lang100 }}</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            @else
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <br>
                                                        <h5 class="text-center"><a href="javascript:"
                                                                                   data-toggle="modal"
                                                                                   data-target="#comment-log-reg"
                                                                                   class="btn login-btn mr-1">{{ $langg->lang101 }}</a> {{ $langg->lang102 }}
                                                        </h5>
                                                        <br>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    @if($gs->is_comment == 1)
                                        <div id="tabs-4" class="tab-content-area">
                                            <div id="comment-area">

                                                @include('includes.comment-replies')

                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @if($gs->reg_vendor == 1)
                    <div class="col-lg-3">

                        @if(!empty($productt->whole_sell_qty))
                            <div class="table-area wholesell-details-page">
                                <h3>{{ $langg->lang770 }}</h3>
                                <table class="table">
                                    <tr>
                                        <th>{{ $langg->lang768 }}</th>
                                        <th>{{ $langg->lang769 }}</th>
                                    </tr>
                                    @foreach($productt->whole_sell_qty as $key => $data1)
                                        <tr>
                                            <td>{{ $productt->whole_sell_qty[$key] }}+</td>
                                            <td>{{ $productt->whole_sell_discount[$key] }}% {{ $langg->lang771 }}</td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                        @endif


                        <div class="seller-info mt-3">
                            <div class="content">
                                <h4 class="title">
                                    {{ $langg->lang246 }}
                                </h4>

                                <p class="stor-name">
                                    @if( $productt->user_id  != 0)
                                        @if(isset($productt->user))
                                            {{ $productt->user->shop_name }}

                                            @if($productt->user->checkStatus())
                                                <br>
                                                <a class="verify-link" href="javascript:" data-toggle="tooltip"
                                                   data-placement="top" title="{{ $langg->lang783 }}">
                                                    {{--  {{ $langg->lang783 }}  --}}
                                                    <i class="fas fa-check-circle"></i>

                                                </a>
                                            @endif

                                        @else
                                            {{ $langg->lang247 }}
                                        @endif
                                    @else
                                        {{ App\Models\Admin::find(1)->shop_name }}
                                    @endif
                                </p>

                                <div class="total-product">

                                    @if( $productt->user_id  != 0)
                                        <p>{{ App\Models\Product::where('user_id','=',$productt->user_id)->get()->count() }}</p>
                                    @else
                                        <p>{{ App\Models\Product::where('user_id','=',0)->get()->count() }}</p>
                                    @endif
                                    <span>{{ $langg->lang248 }}</span>
                                </div>
                            </div>
                            @if( $productt->user_id  != 0)
                                <a href="{{ route('front.vendor',str_replace(' ', '-', $productt->user->shop_name)) }}"
                                   class="view-stor">{{ $langg->lang249 }}</a>
                            @endif

                            {{-- CONTACT SELLER --}}


                            <div class="contact-seller">

                                {{-- If The Product Belongs To A Vendor --}}

                                @if($productt->user_id != 0)


                                    <ul class="list">


                                        @if(Auth::guard('web')->check())

                                            <li>

                                                @if(
                                                Auth::guard('web')->user()->favorites()->where('vendor_id','=',$productt->user->id)->get()->count() >
                                                0)

                                                    <a class="view-stor" href="javascript:">
                                                        <i class="icofont-check"></i>
                                                        {{ $langg->lang225 }}
                                                    </a>

                                                @else

                                                    <a class="favorite-prod view-stor"
                                                       data-href="{{ route('user-favorite',[Auth::guard('web')->user()->id,$productt->user->id]) }}"
                                                       href="javascript:">
                                                        <i class="icofont-plus"></i>
                                                        {{ $langg->lang224 }}
                                                    </a>


                                                @endif

                                            </li>

                                            <li>
                                                <a class="view-stor" href="javascript:" data-toggle="modal"
                                                   data-target="#vendorform1">
                                                    <i class="icofont-ui-chat"></i>
                                                    {{ $langg->lang81 }}
                                                </a>
                                            </li>
                                        @else

                                            <li>

                                                <a class="view-stor" href="javascript:" data-toggle="modal"
                                                   data-target="#comment-log-reg">
                                                    <i class="icofont-plus"></i>
                                                    {{ $langg->lang224 }}
                                                </a>


                                            </li>

                                            <li>

                                                <a class="view-stor" href="javascript:" data-toggle="modal"
                                                   data-target="#comment-log-reg">
                                                    <i class="icofont-ui-chat"></i>
                                                    {{ $langg->lang81 }}
                                                </a>
                                            </li>

                                        @endif

                                    </ul>


                                    {{-- VENDOR PART ENDS HERE :) --}}
                                @else


                                    {{-- If The Product Belongs To Admin  --}}

                                    <ul class="list">
                                        @if(Auth::guard('web')->check())
                                            <li>
                                                <a class="view-stor" href="javascript:" data-toggle="modal"
                                                   data-target="#vendorform">
                                                    <i class="icofont-ui-chat"></i>
                                                    {{ $langg->lang81 }}
                                                </a>
                                            </li>
                                        @else
                                            <li>
                                                <a class="view-stor" href="javascript:" data-toggle="modal"
                                                   data-target="#comment-log-reg">
                                                    <i class="icofont-ui-chat"></i>
                                                    {{ $langg->lang81 }}
                                                </a>
                                            </li>

                                        @endif

                                    </ul>

                                @endif

                            </div>

                            {{-- CONTACT SELLER ENDS --}}

                        </div>


                        <div class="categori  mt-30">
                            <div class="section-top">
                                <h2 class="section-title">
                                    {{ $langg->lang245 }}
                                </h2>
                            </div>
                            <div class="hot-and-new-item-slider">

                                @foreach($vendors->chunk(3) as $chunk)
                                    <div class="item-slide">
                                        <ul class="item-list">
                                            @foreach($chunk as $prod)
                                                @include('includes.product.list-product')
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach

                            </div>

                        </div>


                    </div>
                @endif
            </div>
            <div class="row">
                <div class="col-lg-12">

                </div>
            </div>
        </div>
        <!-- Trending Item Area Start -->
        <div class="trending">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 remove-padding">
                        <div class="section-top">
                            <h2 class="section-title">
                                {{ $langg->lang216 }}
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12 remove-padding">
                        <div class="trending-item-slider">
                            @foreach($productt->category->products()->where('status','=',1)->where('id','!=',$productt->id)->take(8)->get()
                            as $prod)
                                @include('includes.product.slider-product')
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- Tranding Item Area End -->
    </section>
    <!-- Product Details Area End -->



    {{-- MESSAGE MODAL --}}
    <div class="message-modal">
        <div class="modal" id="vendorform" tabindex="-1" role="dialog" aria-labelledby="vendorformLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="vendorformLabel">{{ $langg->lang118 }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid p-0">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="contact-form">
                                        <form id="emailreply1">
                                            {{csrf_field()}}
                                            <ul>
                                                <li>
                                                    <input type="text" class="input-field" id="subj1" name="subject"
                                                           placeholder="{{ $langg->lang119}}" required="">
                                                </li>
                                                <li>
                        <textarea class="input-field textarea" name="message" id="msg1"
                                  placeholder="{{ $langg->lang120 }}" required=""></textarea>
                                                </li>
                                                <input type="hidden" name="type" value="Ticket">
                                            </ul>
                                            <button class="submit-btn" id="emlsub"
                                                    type="submit">{{ $langg->lang118 }}</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MESSAGE MODAL ENDS --}}


        @if(Auth::guard('web')->check())

            @if($productt->user_id != 0)

                {{-- MESSAGE VENDOR MODAL --}}


                <div class="modal" id="vendorform1" tabindex="-1" role="dialog" aria-labelledby="vendorformLabel1"
                     aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="vendorformLabel1">{{ $langg->lang118 }}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid p-0">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="contact-form">
                                                <form id="emailreply">
                                                    {{csrf_field()}}
                                                    <ul>

                                                        <li>
                                                            <input type="text" class="input-field" readonly=""
                                                                   placeholder="Send To {{ $productt->user->shop_name }}"
                                                                   readonly="">
                                                        </li>

                                                        <li>
                                                            <input type="text" class="input-field" id="subj"
                                                                   name="subject"
                                                                   placeholder="{{ $langg->lang119}}" required="">
                                                        </li>

                                                        <li>
                        <textarea class="input-field textarea" name="message" id="msg"
                                  placeholder="{{ $langg->lang120 }}" required=""></textarea>
                                                        </li>

                                                        <input type="hidden" name="email"
                                                               value="{{ Auth::guard('web')->user()->email }}">
                                                        <input type="hidden" name="name"
                                                               value="{{ Auth::guard('web')->user()->name }}">
                                                        <input type="hidden" name="user_id"
                                                               value="{{ Auth::guard('web')->user()->id }}">
                                                        <input type="hidden" name="vendor_id"
                                                               value="{{ $productt->user->id }}">

                                                    </ul>
                                                    <button class="submit-btn" id="emlsub1"
                                                            type="submit">{{ $langg->lang118 }}</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- MESSAGE VENDOR MODAL ENDS --}}


            @endif

        @endif

    </div>


    @if($gs->is_report)

        @if(Auth::check())

            {{-- REPORT MODAL SECTION --}}

            <div class="modal fade" id="report-modal" tabindex="-1" role="dialog" aria-labelledby="report-modal-Title"
                 aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">

                            <div class="gocover"
                                 style="background: url({{ asset('assets/images/'.$gs->loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

                            <div class="login-area">
                                <div class="header-area forgot-passwor-area">
                                    <h4 class="title">{{ $langg->lang777 }}</h4>
                                    <p class="text">{{ $langg->lang778 }}</p>
                                </div>
                                <div class="login-form">

                                    <form id="reportform" action="{{ route('product.report') }}" method="POST">

                                        @include('includes.admin.form-login')

                                        {{ csrf_field() }}
                                        <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                                        <input type="hidden" name="product_id" value="{{ $productt->id }}">
                                        <div class="form-input">
                                            <input type="text" name="title" class="User Name"
                                                   placeholder="{{ $langg->lang779 }}" required="">
                                            <i class="icofont-notepad"></i>
                                        </div>

                                        <div class="form-input">
                                            <textarea name="note" class="User Name" placeholder="{{ $langg->lang780 }}"
                                                      required=""></textarea>
                                        </div>

                                        <button type="submit" class="submit-btn">{{ $langg->lang196 }}</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- REPORT MODAL SECTION ENDS --}}

        @endif

    @endif


    <div style='display: none' class='product-options'>
        <input type='hidden' name='max_qty' value="{{ $default_extra_stock }}">
        <input type='hidden' name='extra_price' value="{{ $default_extra_price }}">
        <input type='hidden' name='product_price' id="main_price" value="{{ $productt->showPrice(false,0,true) }}">
        <input type='hidden' name='m' value="{{ $selected_main_id }}" id="main_idd">
        @if(!empty($attributes))
        @foreach($attributes as $attributes)

            <input type='hidden' class='option-row' data-price="{{$attributes->price * $curr->value}}"
                   data-qty="{{$attributes->qty}}" data-main-id="{{$attributes->id}}" data-options-id="{{$attributes->main_id}}" />
        @endforeach
            @endif
    </div>

@endsection


@section('scripts')

    <script type="text/javascript">

        $(document).on("submit", "#emailreply1", function () {
            var token = $(this).find('input[name=_token]').val();
            var subject = $(this).find('input[name=subject]').val();
            var message = $(this).find('textarea[name=message]').val();
            var $type = $(this).find('input[name=type]').val();
            $('#subj1').prop('disabled', true);
            $('#msg1').prop('disabled', true);
            $('#emlsub').prop('disabled', true);
            $.ajax({
                type: 'post',
                url: "{{URL::to('/user/admin/user/send/message')}}",
                data: {
                    '_token': token,
                    'subject': subject,
                    'message': message,
                    'type': $type
                },
                success: function (data) {
                    $('#subj1').prop('disabled', false);
                    $('#msg1').prop('disabled', false);
                    $('#subj1').val('');
                    $('#msg1').val('');
                    $('#emlsub').prop('disabled', false);
                    if (data == 0)
                        toastr.error("Oops Something Goes Wrong !!");
                    else
                        toastr.success("Message Sent !!");
                    $('.close').click();
                }

            });
            return false;
        });

    </script>


    <script type="text/javascript">

        $(document).on("submit", "#emailreply", function () {
            var token = $(this).find('input[name=_token]').val();
            var subject = $(this).find('input[name=subject]').val();
            var message = $(this).find('textarea[name=message]').val();
            var email = $(this).find('input[name=email]').val();
            var name = $(this).find('input[name=name]').val();
            var user_id = $(this).find('input[name=user_id]').val();
            var vendor_id = $(this).find('input[name=vendor_id]').val();
            $('#subj').prop('disabled', true);
            $('#msg').prop('disabled', true);
            $('#emlsub').prop('disabled', true);
            $.ajax({
                type: 'post',
                url: "{{URL::to('/vendor/contact')}}",
                data: {
                    '_token': token,
                    'subject': subject,
                    'message': message,
                    'email': email,
                    'name': name,
                    'user_id': user_id,
                    'vendor_id': vendor_id
                },
                success: function () {
                    $('#subj').prop('disabled', false);
                    $('#msg').prop('disabled', false);
                    $('#subj').val('');
                    $('#msg').val('');
                    $('#emlsub').prop('disabled', false);
                    toastr.success("{{ $langg->message_sent }}");
                    $('.ti-close').click();
                }
            });
            return false;
        });

    </script>


    <script type="text/javascript">
        $(function () {
            //content-size
            $(document).on("click",".content-color .option a",function(e){
                var self = $(this);
                e.preventDefault();
                //remove active
                if(self.closest("li").hasClass("size")) {
                    self.closest("ul").find("li").removeClass("active");
                }else{
                    self.closest("ul").find("a").removeClass("active");
                }
                //un unchecked
                self.closest("ul").find(".input-color").prop("checked", false);

                if(self.closest("li").hasClass("size")){
                    self.closest("li").addClass("active");
                }else {
                    self.addClass("active");
                }
                self.find(".input-color").prop("checked", true);
                //remove error
                self.closest(".content-color").find(".color").removeClass("has-error");
                //get selected main id
                var selected_main_id = "";
                $(".content-color .option a").each(function () {
                    if($(this).find(".input-color").is(":checked")){
                        selected_main_id+=$(this).find(".input-color").val()+"_";
                    }
                });
                if(selected_main_id!="") {
                    selected_main_id = selected_main_id.slice(0, -1);
                    $('#main_idd').val(selected_main_id);
                    //var product_price = $(".product-options input[name=product_price]").val();
                    var extra_price = $(".product-options .option-row[data-options-id='"+selected_main_id+"']").data('price');
                    if(!extra_price){
                        //selected_main_id = reverseString(selected_main_id);
                        //extra_price = $(".product-options .option-row[data-options-id='"+selected_main_id+"']").data('price');
                        var newArr = selected_main_id.split("_");
                        var newSelected = "";
                        for(var i=newArr.length-1;i>=0;i--){
                            newSelected+=newArr[i];
                            if(i-1>=0)
                                newSelected+='_';
                        }
                        ///selected_main_id = newSelected
                    }
                    extra_price = $(".product-options .option-row[data-options-id='"+selected_main_id+"']").data('price');
                    var qty = $(".product-options .option-row[data-options-id='"+selected_main_id+"']").data('qty');

                    console.log(qty)
                    //hide show qty
                    if(qty==0){
                        $(".c-ad-t").hide();
                        //$(".c-ad-out").show();
                        $('.product-isstook').hide();
                        $('.product-outstook').show();
                    }else{
                        $(".c-ad-t").css({"display":"inline-block"});
                        //$(".c-ad-out").hide();
                        $('.product-isstook').show();
                        $('.product-outstook').hide();
                    }

                    //set price and qty
                    $(".product-options input[name=max_qty]").val(qty);
                    $(".product-options input[name=extra_price]").val(extra_price);
                    //check qty
                    if(qty==0){
                        $(".add-cart-with-attribute").hide();
                        $(".out-of-stock-with-attribute").show();
                    }else{
                        $(".add-cart-with-attribute").show();
                        $(".out-of-stock-with-attribute").hide();
                    }
                    //set product price
                    // var total_price = parseFloat(product_price) + parseFloat(extra_price);
                    //total_price = total_price.toFixed(2);
                    if(!extra_price)
                        extra_price = 0;
                    var oldPrice=Number($('#main_price').val())+Number(extra_price);
                    oldPrice = oldPrice.toFixed(2);
                    var DecimalSeparator = Number("1.2").toLocaleString().substr(1,1);

                    var AmountWithCommas = oldPrice.toLocaleString();
                    var arParts = String(AmountWithCommas).split(DecimalSeparator);
                    var intPart = arParts[0];
                    var decPart = (arParts.length > 1 ? arParts[1] : '');
                    decPart = (decPart + '00').substr(0,2);

                    oldPrice= intPart + DecimalSeparator + decPart;

                    $('#sizeprice .sing-price').html(oldPrice);
                    $(".content-right-product .price strong").html(extra_price);
                    //set max qty
                    $(".product-content .actions .input-number").attr("max",qty);
                    $(".product-content .actions .input-number").val(1);
                }
            });

        });
    </script>
    <style>
        li.active span{
            border: #d81080 2px solid;
            padding: 1px;
            border-radius: 3px;
        }
        li.size {
            float: left;
        }
    </style>

@endsection
