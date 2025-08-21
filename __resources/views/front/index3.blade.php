@extends('layouts.front')

@section('content')
    <main class="main">
        {{-- Slides start --}}
        <section class="home-slider position-relative pt-25 pb-20">
            <div class="container">
                  @if (session('success'))
                    @if (session('type') == 'cart')
                        <div class="alert alert-info">{{ session('success') }} <a href="{{route('checkout.show')}}"> {{ session('msgRoute') }}</a></div>
                    @else
                        <div class="alert alert-info">{{ session('success') }}</div>
                    @endif
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>

                @endif
                <div class="row">
                    <div class="col-lg-9">
                        <div class="position-relative">
                            <div class="hero-slider-1 style-3 dot-style-1 dot-style-1-position-1">
                                @foreach ($slides as $slide)
                                    <div class="single-hero-slider single-animation-wrap">
                                        <div class="container">
                                            <div class="slider-1-height-3 slider-animated-1">
                                                <div class="hero-slider-content-2">
                                                    <!--<a class="animated btn btn-brush btn-brush-3" href="#"> Shop Now </a>-->
                                                </div>
                                                <div class="slider-img" style="height: 100%">
                                                    <img width="100%" height="100%" src="{{ asset('assets/images/sliders/' . $slide->photo) }}"
                                                        alt="" loading="lazy">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="slider-arrow hero-slider-1-arrow style-3"></div>
                        </div>
                    </div>
                    <div class="col-lg-3 d-md-none d-lg-block">
                        <div class="banner-img banner-1 wow fadeIn  animated home-3">
                            <img class="border-radius-10" src="{{ asset('assets/front//imgs/banner/banner-5.jpg') }}"
                                alt="" loading="lazy">
                            <div class="banner-text text-center" style="margin-top: 20% !important ">
                                {{-- @foreach ($categories as $item)
                                    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                        <span>{{ $item->name_ar }}</span> <br>
                                    @else
                                        <span>{{ $item->name }}</span> <br>
                                    @endif
                                @endforeach --}}
                               @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                    <p style="font-size:18px !important" >{{trans('front.F126')}}</p>
                                    <p style="font-size:18px !important" >{{trans('front.F127')}}</p>
                                    <p style="font-size:18px !important" >{{trans('front.F128')}}</p>
                                    <p style="font-size:18px !important" >{{trans('front.F129')}}</p>
                                    <p style="font-size:18px !important" >{{trans('front.F130')}}</p>
                                @else
                                    <p style="font-size:13px !important" >{{trans('front.F126')}}</p>
                                    <p style="font-size:13px !important" >{{trans('front.F127')}}</p>
                                    <p style="font-size:13px !important" >{{trans('front.F128')}}</p>
                                    <p style="font-size:13px !important" >{{trans('front.F129')}}</p>
                                    <p style="font-size:13px !important" >{{trans('front.F130')}}</p>
                                @endif
                                {{-- <h4>Save 17% on <br>Autumn Hat</h4> --}}
                                {{-- <a href="#">Shop Now <i class="fi-rs-arrow-right"></i></a> --}}
                            </div>
                        </div>
                        <div class="banner-img banner-2 wow fadeIn  animated mb-0">
                            <img class="border-radius-10" src="{{ asset('assets/images/banners/' . $banner->photo) }}"
                                alt="" loading="lazy">
                            <div class="banner-text">
                                {{-- <span>Smart Offer</span> --}}
                                {{-- <h4>Save 20% on <br>Eardrop</h4> --}}
                                {{-- <a href="#">Shop Now <i class="fi-rs-arrow-right"></i></a> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        {{-- end slides --}}

        <section class="product-tabs section-padding wow fadeIn animated">
            <div class="container">
                <div class="tab-header">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item mt-2" role="presentation">
                            <button class="nav-link active" id="nav-tab-one" data-bs-toggle="tab" data-bs-target="#tab-one"
                                type="button" role="tab" aria-controls="tab-one"
                                aria-selected="true">{{ trans('front.F020') }}</button>
                        </li>
                        <li class="nav-item mt-2" role="presentation">
                            <button class="nav-link" id="nav-tab-two" data-bs-toggle="tab" data-bs-target="#tab-two"
                                type="button" role="tab" aria-controls="tab-two"
                                aria-selected="false">{{ trans('front.F021') }}</button>
                        </li>
                        <li class="nav-item mt-2" role="presentation">
                            <button class="nav-link" id="nav-tab-three" data-bs-toggle="tab" data-bs-target="#tab-three"
                                type="button" role="tab" aria-controls="tab-three"
                                aria-selected="false">{{ trans('front.F022') }}</button>
                        </li>
                        <li class="nav-item mt-2" role="presentation">
                            <button class="nav-link" id="nav-tab-four" data-bs-toggle="tab" data-bs-target="#tab-four"
                                type="button" role="tab" aria-controls="tab-four"
                                aria-selected="false">{{ trans('front.F165') }}</button>
                        </li>
                    </ul>
                    {{-- <a href="#" class="view-more d-none d-md-flex">View More<i
                            class="fi-rs-angle-double-small-right"></i></a> --}}
                </div>
                <!--End nav-tabs-->
                <div class="tab-content wow fadeIn animated" id="myTabContent">
                    <div class="tab-pane fade  show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                        <div class="row product-grid-4">
                            @foreach ($featuredproducts as $key => $item)
                                <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                    <div class="product-cart-wrap mb-30">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('product.show', $item->name) }}">
                                                    <img class="default-img"
                                                        src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                        alt="" loading="lazy">
                                                    <img class="hover-img"
                                                        src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                        alt="" loading="lazy">
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                {{-- <a  aria-label="Quick view" class="action-btn hover-up"
                                                data-bs-toggle="modal" data-bs-target="#quickViewModal"><i
                                                    class="fi-rs-eye"></i></a> --}}
                                                <form action="{{ route('wishlist.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id" value="{{ $item->id }}">

                                                    <button aria-label="{{ trans('front.F117') }}"
                                                        class="action-btn hover-up"><i class="fi-rs-heart"></i></button>
                                                </form>
                                            </div>
                                            <div class="product-badges product-badges-position product-badges-mrg">
                                                {{-- <span class="hot">Hot</span> --}}
                                            </div>
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->category->name_ar }}</a>
                                                @else
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->category->name }}</a>
                                                @endif

                                            </div>
                                            <h2>
                                                @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->name_ar }}</a>
                                                @else
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->name }}</a>
                                                @endif
                                            </h2>
                                            <div class="rating-result" title="90%">
                                                <span>
                                                    <span>90%</span>
                                                </span>
                                            </div>
                                            <div class="product-price">
                                                <span>{{ $item->price }} {{ trans('front.F023') }} </span>
                                                {{-- <span class="old-price">$245.8</span> --}}
                                            </div>
                                            @if (Auth::guard('web')->check())
                                                <form action="{{ route('cart.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id" value="{{ $item->id }}">
                                                    <input type="hidden" name="price" value="{{ $item->price }}">

                                                    <div class="product-action-1 show">
                                                        <button aria-label="{{ trans('front.F116') }}"
                                                            class="action-btn hover-up"><i
                                                                class="fi-rs-shopping-bag-add"></i></button>
                                                    </div>
                                                </form>
                                            @else
                                                <form action="{{ route('cart.quest.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id" value="{{ $item->id }}">
                                                    <input type="hidden" name="price" value="{{ $item->price }}">
                                                    <input type="hidden" name="quantity" value="1">

                                                    <div class="product-action-1 show">
                                                        <button aria-label="{{ trans('front.F116') }}"
                                                            class="action-btn hover-up"><i
                                                                class="fi-rs-shopping-bag-add"></i></button>
                                                    </div>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                        <!--End product-grid-4-->
                    </div>
                    <!--En tab one (Featured)-->
                    <div class="tab-pane fade " id="tab-two" role="tabpanel" aria-labelledby="tab-two">
                        <div class="row product-grid-4">
                            @foreach ($trendingproducts as $key => $item)
                                <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                    <div class="product-cart-wrap mb-30">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('product.show', $item->name) }}">

                                                    <img class="default-img"
                                                        src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                        alt="" loading="lazy">
                                                    <img class="hover-img"
                                                        src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                        alt="" loading="lazy">
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                {{-- <a aria-label="Quick view" class="action-btn hover-up"
                                                data-bs-toggle="modal" data-bs-target="#quickViewModal"><i
                                                    class="fi-rs-eye"></i></a> --}}
                                                <form action="{{ route('wishlist.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id" value="{{ $item->id }}">

                                                    <button aria-label="{{ trans('front.F117') }}"
                                                        class="action-btn hover-up"><i class="fi-rs-heart"></i></button>
                                                </form>
                                            </div>
                                            <div class="product-badges product-badges-position product-badges-mrg">
                                                {{-- <span class="hot">Hot</span> --}}
                                            </div>
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->category->name_ar }}</a>
                                                @else
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->category->name }}</a>
                                                @endif

                                            </div>
                                            <h2>
                                                @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->name_ar }}</a>
                                                @else
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->name }}</a>
                                                @endif
                                            </h2>
                                            </h2>
                                            <div class="rating-result" title="90%">
                                                <span>
                                                    <span>90%</span>
                                                </span>
                                            </div>
                                            <div class="product-price">
                                                <span>{{ $item->price }} {{ trans('front.F023') }} </span>
                                                {{-- <span class="old-price">$245.8</span> --}}
                                            </div>
                                            @if (Auth::guard('web')->check())
                                                <form action="{{ route('cart.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id" value="{{ $item->id }}">
                                                    <input type="hidden" name="price" value="{{ $item->price }}">

                                                    <div class="product-action-1 show">
                                                        <button aria-label="{{ trans('front.F116') }}"
                                                            class="action-btn hover-up"><i
                                                                class="fi-rs-shopping-bag-add"></i></button>
                                                    </div>
                                                </form>
                                            @else
                                                <form action="{{ route('cart.quest.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id" value="{{ $item->id }}">
                                                    <input type="hidden" name="price" value="{{ $item->price }}">
                                                    <input type="hidden" name="quantity" value="1">

                                                    <div class="product-action-1 show">
                                                        <button aria-label="{{ trans('front.F116') }}"
                                                            class="action-btn hover-up"><i
                                                                class="fi-rs-shopping-bag-add"></i></button>
                                                    </div>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!--End product-grid-4-->
                    </div>
                    <!--En tab two (Popular)-->
                    <div class="tab-pane fade " id="tab-three" role="tabpanel" aria-labelledby="tab-three">
                        <div class="row product-grid-4">
                            @foreach ($latest_products as $key => $item)
                                <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                    <div class="product-cart-wrap mb-30">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('product.show', $item->name) }}">
                                                    <img class="default-img"
                                                        src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                        alt="" loading="lazy">
                                                    <img class="hover-img"
                                                        src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                        alt="" loading="lazy">
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                {{-- <a aria-label="Quick view" class="action-btn hover-up"
                                                data-bs-toggle="modal" data-bs-target="#quickViewModal"><i
                                                    class="fi-rs-eye"></i></a> --}}
                                                <form action="{{ route('wishlist.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id" value="{{ $item->id }}">

                                                    <button aria-label="{{ trans('front.F117') }}"
                                                        class="action-btn hover-up"><i class="fi-rs-heart"></i></button>
                                                </form>
                                            </div>
                                            <div class="product-badges product-badges-position product-badges-mrg">
                                                {{-- <span class="hot">Hot</span> --}}
                                            </div>
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->category->name_ar }}</a>
                                                @else
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->category->name }}</a>
                                                @endif

                                            </div>
                                            <h2>
                                                @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->name_ar }}</a>
                                                @else
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->name }}</a>
                                                @endif
                                            </h2>
                                            <div class="rating-result" title="90%">
                                                <span>
                                                    <span>90%</span>
                                                </span>
                                            </div>
                                            <div class="product-price">
                                                <span>{{ $item->price }} {{ trans('front.F023') }} </span>
                                                {{-- <span class="old-price">$245.8</span> --}}
                                            </div>
                                            @if (Auth::guard('web')->check())
                                                <form action="{{ route('cart.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id" value="{{ $item->id }}">
                                                    <input type="hidden" name="price" value="{{ $item->price }}">

                                                    <div class="product-action-1 show">
                                                        <button aria-label="{{ trans('front.F116') }}"
                                                            class="action-btn hover-up"><i
                                                                class="fi-rs-shopping-bag-add"></i></button>
                                                    </div>
                                                </form>
                                            @else
                                                <form action="{{ route('cart.quest.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id" value="{{ $item->id }}">
                                                    <input type="hidden" name="price" value="{{ $item->price }}">
                                                    <input type="hidden" name="quantity" value="1">

                                                    <div class="product-action-1 show">
                                                        <button aria-label="{{ trans('front.F116') }}"
                                                            class="action-btn hover-up"><i
                                                                class="fi-rs-shopping-bag-add"></i></button>
                                                    </div>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!--End product-grid-4-->
                    </div>
                    <!--En tab three (New added)-->
                    <!--En tab four (flash deal)-->
                    <div class="tab-pane fade " id="tab-four" role="tabpanel" aria-labelledby="tab-four">
                        <div class="row product-grid-4">
                            @foreach ($discount_products as $key => $item)
                                <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                    <div class="product-cart-wrap mb-30">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('product.show', $item->name) }}">
                                                    <img class="default-img"
                                                        src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                        alt="" loading="lazy">
                                                    <img class="hover-img"
                                                        src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                        alt="" loading="lazy">
                                                </a>
                                            </div>

                                            <div class="product-action-1">
                                                {{-- <a aria-label="Quick view" class="action-btn hover-up"
                                                data-bs-toggle="modal" data-bs-target="#quickViewModal"><i
                                                    class="fi-rs-eye"></i></a> --}}
                                                <form action="{{ route('wishlist.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id" value="{{ $item->id }}">

                                                    <button aria-label="{{ trans('front.F117') }}"
                                                        class="action-btn hover-up"><i class="fi-rs-heart"></i></button>
                                                </form>
                                            </div>
                                            <div class="product-badges product-badges-position product-badges-mrg">
                                                {{-- <span class="hot">Hot</span> --}}
                                            </div>
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->category->name_ar }}</a>
                                                @else
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->category->name }}</a>
                                                @endif

                                            </div>
                                            <h2>
                                                @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->name_ar }}</a>
                                                @else
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ $item->name }}</a>
                                                @endif
                                            </h2>
                                            <div class="rating-result" title="90%">
                                                <span>
                                                    <span>{{ round($item->percent_discount,0) }} %</span>
                                                </span>
                                            </div>
                                            <div class="product-price">
                                                <span>{{ $item->price }} {{ trans('front.F023') }} </span>
                                                <span class="old-price"> {{ $item->previous_price }} {{ trans('front.F023') }} </span>
                                            </div>
                                            @php

                                                $currentDateText = date("Y-m-d H:i:s");
                                                $targetDateText = $item->discount_date ;
                                                $targetDate = \Carbon\Carbon::parse($targetDateText);
                                                $interval = $targetDate->diff($currentDateText);
                                                $hoursDifference = $interval->h + ($interval->days * 24);
                                                $days = floor($hoursDifference / 24);
                                                $hours = $hoursDifference % 24;

                                            @endphp
                                            <div class="deals-countdown">
                                                <p>{{ trans('front.F166') }} :</p>
                                                <span class="countdown-section">
                                                    <span class="countdown-amount hover-up">{{ $days }}</span>
                                                    <span class="countdown-period">{{ trans('front.F167') }}</span>
                                                </span>
                                                <span class="countdown-section">
                                                    <span class="countdown-amount hover-up">{{ $hours }}</span>
                                                    <span class="countdown-period">{{ trans('front.F168') }}</span>
                                                </span>
                                            </div>

                                            @if (Auth::guard('web')->check())
                                                <form action="{{ route('cart.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id" value="{{ $item->id }}">
                                                    <input type="hidden" name="price" value="{{ $item->price }}">

                                                    <div class="product-action-1 show">
                                                        <button aria-label="{{ trans('front.F116') }}"
                                                            class="action-btn hover-up"><i
                                                                class="fi-rs-shopping-bag-add"></i></button>
                                                    </div>
                                                </form>
                                            @else
                                                <form action="{{ route('cart.quest.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id" value="{{ $item->id }}">
                                                    <input type="hidden" name="price" value="{{ $item->price }}">
                                                    <input type="hidden" name="quantity" value="1">

                                                    <div class="product-action-1 show">
                                                        <button aria-label="{{ trans('front.F116') }}"
                                                            class="action-btn hover-up"><i
                                                                class="fi-rs-shopping-bag-add"></i></button>
                                                    </div>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!--End product-grid-4-->
                    </div>
                    <!--En tab four (flash deal)-->
                </div>
                <!--End tab-content-->
            </div>
        </section>
        
        <section class="col-12  d-sm-block d-md-none d-lg-none">
            <div class="banner-img banner-1 wow fadeIn  animated home-3" style="max-height:200px !important">
                <img class="border-radius-10" src="{{ asset('assets/front//imgs/banner/banner-5.jpg') }}"
                    alt="" loading="lazy">
                <div class="banner-text text-center banner-top" style="margin-top: 10% !important">
                    <h3 class="fw-600 mb-20"> {{ trans('front.F153') }}</h3>
                    <a href="https://api.whatsapp.com/send?phone=971561527171" target="_blank" rel="noopener"
                        data-track-event="click" data-track-action="link_clicked" idfm="1091294661">
                        <h4 class="mb-15 mt-40 text-brand">{{ trans('front.F154') }} </h4>
                    </a>

                </div>
            </div>
        </section>
        
       <section class="banner-2 section-padding pb-0 text-center d-sm-none d-md-block d-lg-block">
            <div class="container">
                <div class="banner-img banner-big wow fadeIn animated f-none">
                    <img src="{{ asset('assets/front/imgs/banner/banner-4.png') }}" alt="" loading="lazy">
                    <div class="banner-text banner-md-request" style="right: 20%;">
                         <a href="https://api.whatsapp.com/send?phone=971561527171" target="_blank" rel="noopener"
                            data-track-event="click" data-track-action="link_clicked" idfm="1091294661">
                            <h4 class="mb-15 mt-40 text-brand">{{ trans('front.F154') }} </h4>
                        </a>
                        <h3 class="fw-600 mb-20"> {{ trans('front.F153') }}</h3>
                       
                    </div>

                </div>
            </div>
        </section>
        </section>
        <section class="popular-categories section-padding 5">
            <div class="container wow fadeIn animated">
                <h3 class="section-title mb-20"><span>{{ trans('front.F029') }} {{ trans('front.F028') }} </span> </h3>
                <div class="carausel-6-columns-cover position-relative">
                    {{-- <div class="slider-arrow slider-arrow-2 carausel-6-columns-arrow" id="carausel-6-columns-arrows">
                    </div> --}}
                    <div class="carausel-6-columns" id="carausel-6-columns">
                        @foreach ($categories as $category)
                            <div class="card-1">
                                <figure class=" img-hover-scale overflow-hidden">
                                    <a href="{{ route('category.show', $category->name) }}"><img width="200" height="200"
                                            src="{{ asset('assets/images/categories/' . $category->photo) }}"
                                            alt="" loading="lazy"></a>
                                </figure>
                                <h5>
                                    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                        <a
                                            href="{{ route('category.show', $category->name) }}">{{ $category->name_ar }}</a>
                                    @else
                                        <a
                                            href="{{ route('category.show', $category->name) }}">{{ $category->name }}</a>
                                    @endif
                                </h5>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </section>
        <section class="banners mb-20">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="banner-img wow fadeIn animated">
                            <img src="{{ asset('assets/front/imgs/banner/banner-1.png') }}" alt="" loading="lazy">
                            <div class="banner-text text-center banner-bottom"  style="right: 30%;">
                                <h4>{{trans('front.F131')}}<br> {{trans('front.F134')}}</h4>
                                <a href="{{ route('category.show', 'Chocolate Cake') }}">{{trans('front.F033')}} <i
                                        class="fi-rs-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="banner-img wow fadeIn animated">
                            <img src="{{ asset('assets/front/imgs/banner/banner-2.png') }}" alt="" loading="lazy">
                            <div class="banner-text text-center banner-bottom" style="right: 30%;">
                                <h4>{{trans('front.F132')}}<br> {{trans('front.F134')}}</h4>
                                <a href="{{ route('category.show', 'Red Velvet Cake') }}">{{trans('front.F033')}} <i
                                        class="fi-rs-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="banner-img wow fadeIn animated">
                            <img src="{{ asset('assets/front/imgs/banner/banner-3.png') }}" alt="" loading="lazy">
                            <div class="banner-text text-center banner-bottom mr-4"  style="right: 30%;">
                                <h4>{{trans('front.F133')}}<br> {{trans('front.F134')}}</h4>
                                <a href="{{ route('category.show', 'Cherry Cake') }}">{{trans('front.F033')}} <i
                                        class="fi-rs-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>



        <section class="bg-grey-9 section-padding">
            <div class="container pt-15 pb-25">
                <div class="heading-tab d-flex">
                    <div class="heading-tab-left wow fadeIn animated">
                        <h3 class="section-title mb-20"><span> {{ trans('front.F031') }} {{ trans('front.F030') }} </span>

                        </h3>
                    </div>

                </div>
                <div class="row">
                    {{-- <div class="col-lg-3 d-none d-lg-flex">
                        <div class="banner-img style-2 wow fadeIn animated">
                            <img src="{{ asset('assets/front/imgs/banner/banner-9.jpg') }}" alt="" loading="lazy">
                            <div class="banner-text">
                                <span>{{ trans('front.F032') }}</span>
                                <h4 class="mt-5">Save 17% on <br>Cake</h4>
                                <a href="#" class="text-white">{{ trans('front.F033') }} <i
                                        class="fi-rs-arrow-right"></i></a>
                            </div>
                        </div>
                    </div> --}}
                    {{-- @dump(Session::get('user_number_id')) --}}
                    <div class="col-lg-12 col-md-12">
                        <div class="tab-content wow fadeIn animated" id="myTabContent-1">
                            <div class="tab-pane  fade show active" id="tab-one-1" role="tabpanel"
                                aria-labelledby="tab-one-1">
                                <div class="carausel-4-columns-cover arrow-center position-relative">
                                    <div class="slider-arrow slider-arrow-2 carausel-4-columns-arrow"
                                        id="carausel-4-columns-arrows"></div>
                                    <div class="carausel-4-columns carausel-arrow-center" id="carausel-4-columns">
                                        @foreach ($bestproducts as $item)
                                            <div class="product-cart-wrap">
                                                <div class="product-img-action-wrap">
                                                    <div class="product-img product-img-zoom">
                                                        <a href="{{ route('product.show', $item->name) }}">
                                                            <img class="default-img"
                                                                src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                                alt="" loading="lazy">
                                                            <img class="hover-img"
                                                                src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                                alt="" loading="lazy">
                                                        </a>
                                                    </div>
                                                    <div class="product-action-1">
                                                        {{-- <a aria-label="Quick view" class="action-btn small hover-up"
                                                        data-bs-toggle="modal" data-bs-target="#quickViewModal">
                                                        <i class="fi-rs-eye"></i></a> --}}
                                                        <<form action="{{ route('wishlist.store') }}" method="POST">
                                                            {{ csrf_field() }}

                                                            <input type="hidden" name="product_id"
                                                                value="{{ $item->id }}">

                                                            <button aria-label="{{ trans('front.F117') }}"
                                                                class="action-btn hover-up"><i
                                                                    class="fi-rs-heart"></i></button>
                                                            </form>
                                                    </div>
                                                    {{-- <div
                                                    class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="hot">Hot</span>
                                                </div> --}}
                                                </div>
                                                <div class="product-content-wrap">
                                                    <div class="product-category">
                                                        @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                            <a
                                                                href="{{ route('product.show', $item->name) }}">{{ $item->category->name_ar }}</a>
                                                        @else
                                                            <a
                                                                href="{{ route('product.show', $item->name) }}">{{ $item->category->name }}</a>
                                                        @endif

                                                    </div>
                                                    <h2>
                                                        @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                            <a
                                                                href="{{ route('product.show', $item->name) }}">{{ $item->name_ar }}</a>
                                                        @else
                                                            <a
                                                                href="{{ route('product.show', $item->name) }}">{{ $item->name }}</a>
                                                        @endif
                                                    </h2>
                                                    <div class="rating-result" title="90%">
                                                        <span>
                                                            <span>70%</span>
                                                        </span>
                                                    </div>
                                                    <div class="product-price">
                                                        <span>{{ $item->price }} {{ trans('front.F023') }}</span>
                                                        {{-- <span class="old-price">$245.8</span> --}}
                                                    </div>
                                                    @if (Auth::guard('web')->check())
                                                        <form action="{{ route('cart.store') }}" method="POST">
                                                            {{ csrf_field() }}

                                                            <input type="hidden" name="product_id"
                                                                value="{{ $item->id }}">
                                                            <input type="hidden" name="price"
                                                                value="{{ $item->price }}">

                                                            <div class="product-action-1 show">
                                                                <button aria-label="{{ trans('front.F116') }}"
                                                                    class="action-btn hover-up"><i
                                                                        class="fi-rs-shopping-bag-add"></i></button>
                                                            </div>
                                                        </form>
                                                    @else
                                                        <form action="{{ route('cart.quest.store') }}" method="POST">
                                                            {{ csrf_field() }}

                                                            <input type="hidden" name="product_id"
                                                                value="{{ $item->id }}">
                                                            <input type="hidden" name="price"
                                                                value="{{ $item->price }}">
                                                            <input type="hidden" name="quantity" value="1">

                                                            <div class="product-action-1 show">
                                                                <button aria-label="{{ trans('front.F116') }}"
                                                                    class="action-btn hover-up"><i
                                                                        class="fi-rs-shopping-bag-add"></i></button>
                                                            </div>
                                                        </form>
                                                    @endif

                                                </div>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            </div>
                            <!--End tab-pane-->


                        </div>
                        <!--End tab-content-->
                    </div>
                    <!--End Col-lg-9-->
                </div>
            </div>
        </section>
        <section class="featured section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0 d-sm-none d-md-block d-lg-block">

                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up animated">
                            <img src="{{ asset('assets/front/imgs/theme/icons/feature-2.png') }}" alt="" loading="lazy">
                            <h4 class="bg-3">{{ trans('front.F015') }}</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up animated">
                            <img src="{{ asset('assets/front/imgs/theme/icons/feature-3.png') }}" alt="" loading="lazy">
                            <h4 class="bg-2">{{ trans('front.F016') }}</h4>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up animated">
                            <img src="{{ asset('assets/front/imgs/theme/icons/feature-5.png') }}" alt="" loading="lazy">
                            <h4 class="bg-5">{{ trans('front.F018') }}</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up animated">
                            <img src="{{ asset('assets/front/imgs/theme/icons/feature-6.png') }}" alt="" loading="lazy">
                            <h4 class="bg-6">{{ trans('front.F019') }}</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0 d-sm-none d-md-block d-lg-block">

                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
