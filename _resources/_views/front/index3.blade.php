@extends('layouts.front')

@section('content')
    <main class="main">
        @if (session('success'))
            <div class="alert alert-info">{{ session('success') }}</div>
        @endif
        {{-- Slides start --}}
        <section class="home-slider position-relative pt-25 pb-20">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="position-relative">
                            <div class="hero-slider-1 style-3 dot-style-1 dot-style-1-position-1">
                                @foreach ($slides as $slide)
                                    <div class="single-hero-slider single-animation-wrap">
                                        <div class="container">
                                            <div class="slider-1-height-3 slider-animated-1">
                                                <div class="hero-slider-content-2">
                                                    {{-- <h4 class="animated">{{ $slide->subtitle_text }}</h4> --}}
                                                    {{-- <h2 class="animated fw-900">Supper Value Deals</h2> --}}
                                                    {{-- <h1 class="animated fw-900 text-brand">On All Products</h1> --}}
                                                    {{-- <p class="animated">Save more with coupons & up to 70% off</p> --}}
                                                    {{-- <a class="animated btn btn-brush btn-brush-3" --}}
                                                    {{-- href="shop-product-right.html"> Shop Now </a> --}}
                                                </div>
                                                <div class="slider-img">
                                                    <img src="{{ asset('assets/images/sliders/' . $slide->photo) }}"
                                                        alt="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                {{-- <div class="single-hero-slider single-animation-wrap">
                                    <div class="container">
                                        <div class="slider-1-height-3 slider-animated-1">
                                            <div class="hero-slider-content-2">
                                                <h4 class="animated">Tech Promotions</h4>
                                                <h2 class="animated fw-900">Tech Trending</h2>
                                                <h1 class="animated fw-900 text-brand">Great Collection</h1>
                                                <p class="animated">Save more with coupons & up to 20% off</p>
                                                <a class="animated btn btn-brush btn-brush-3" href="shop-product-right.html"> Shop Now </a>
                                            </div>
                                            <div class="slider-img">
                                                <img src="{{asset('assets/front/imgs/slider/slider-5.png')}}" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}
                            </div>
                            <div class="slider-arrow hero-slider-1-arrow style-3"></div>
                        </div>
                    </div>
                    <div class="col-lg-3 d-md-none d-lg-block">
                        <div class="banner-img banner-1 wow fadeIn  animated home-3">
                            <img class="border-radius-10" src="{{ asset('assets/front//imgs/banner/banner-5.jpg') }}"
                                alt="">
                            <div class="banner-text">
                                @foreach ($categories as $item)
                                    @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                        <span>{{ $item->name_ar }}</span> <br>
                                    @else
                                        <span>{{ $item->name }}</span> <br>
                                    @endif
                                @endforeach
                                {{-- <h4>Save 17% on <br>Autumn Hat</h4> --}}
                                {{-- <a href="#">Shop Now <i class="fi-rs-arrow-right"></i></a> --}}
                            </div>
                        </div>
                        <div class="banner-img banner-2 wow fadeIn  animated mb-0">
                            <img class="border-radius-10" src="{{ asset('assets/images/banners/' . $banner->photo) }}"
                                alt="">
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
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="nav-tab-one" data-bs-toggle="tab" data-bs-target="#tab-one"
                                type="button" role="tab" aria-controls="tab-one"
                                aria-selected="true">{{ trans('front.F020') }}</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="nav-tab-two" data-bs-toggle="tab" data-bs-target="#tab-two"
                                type="button" role="tab" aria-controls="tab-two"
                                aria-selected="false">{{ trans('front.F021') }}</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="nav-tab-three" data-bs-toggle="tab" data-bs-target="#tab-three"
                                type="button" role="tab" aria-controls="tab-three"
                                aria-selected="false">{{ trans('front.F022') }}</button>
                        </li>
                    </ul>
                    {{-- <a href="#" class="view-more d-none d-md-flex">View More<i
                            class="fi-rs-angle-double-small-right"></i></a> --}}
                </div>
                <!--End nav-tabs-->
                <div class="tab-content wow fadeIn animated" id="myTabContent">
                    <div class="tab-pane fade show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                        <div class="row product-grid-4">
                            @foreach ($featuredproducts as $key => $item)
                                <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                    <div class="product-cart-wrap mb-30">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('product.show', $item->id) }}">
                                                    <img class="default-img"
                                                        src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                        alt="">
                                                    <img class="hover-img"
                                                        src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                {{-- <a  aria-label="Quick view" class="action-btn hover-up"
                                                data-bs-toggle="modal" data-bs-target="#quickViewModal"><i
                                                    class="fi-rs-eye"></i></a> --}}
                                                <form action="{{ route('wishlist.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id" value="{{ $item->id }}">

                                                    <button aria-label="{{trans('front.F117')}}" class="action-btn hover-up"><i
                                                            class="fi-rs-heart"></i></button>
                                                </form>
                                            </div>
                                            <div class="product-badges product-badges-position product-badges-mrg">
                                                {{-- <span class="hot">Hot</span> --}}
                                            </div>
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                                <a href="{{ route('product.show', $item->id) }}">{{ $item->category->name_ar }}</a>
                                                @else
                                                <a href="{{ route('product.show', $item->id) }}">{{ $item->category->name }}</a>
                                                @endif

                                            </div>
                                            <h2>
                                                @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                                    <a href="{{ route('product.show', $item->id) }}">{{ $item->name_ar }}</a>
                                                @else
                                                    <a href="{{ route('product.show', $item->id) }}">{{ $item->name }}</a>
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
                                            <form action="{{ route('cart.store') }}" method="POST">
                                                {{ csrf_field() }}

                                                <input type="hidden" name="product_id" value="{{ $item->id }}">
                                                <input type="hidden" name="price" value="{{ $item->price }}">

                                                <div class="product-action-1 show">
                                                    <button aria-label="{{trans('front.F116')}}" class="action-btn hover-up"><i
                                                            class="fi-rs-shopping-bag-add"></i></button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                        <!--End product-grid-4-->
                    </div>
                    <!--En tab one (Featured)-->
                    <div class="tab-pane fade" id="tab-two" role="tabpanel" aria-labelledby="tab-two">
                        <div class="row product-grid-4">
                            @foreach ($trendingproducts as $key => $item)
                                <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                    <div class="product-cart-wrap mb-30">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('product.show', $item->id) }}">

                                                    <img class="default-img"
                                                        src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                        alt="">
                                                    <img class="hover-img"
                                                        src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                {{-- <a aria-label="Quick view" class="action-btn hover-up"
                                                data-bs-toggle="modal" data-bs-target="#quickViewModal"><i
                                                    class="fi-rs-eye"></i></a> --}}
                                                <form action="{{ route('wishlist.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id" value="{{ $item->id }}">

                                                    <button aria-label="{{trans('front.F117')}}" class="action-btn hover-up"><i
                                                            class="fi-rs-heart"></i></button>
                                                </form>
                                            </div>
                                            <div class="product-badges product-badges-position product-badges-mrg">
                                                {{-- <span class="hot">Hot</span> --}}
                                            </div>
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                                <a href="{{ route('product.show', $item->id) }}">{{ $item->category->name_ar }}</a>
                                                @else
                                                <a href="{{ route('product.show', $item->id) }}">{{ $item->category->name }}</a>
                                                @endif

                                            </div>
                                            <h2>
                                                @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                                    <a href="{{ route('product.show', $item->id) }}">{{ $item->name_ar }}</a>
                                                @else
                                                    <a href="{{ route('product.show', $item->id) }}">{{ $item->name }}</a>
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
                                            <form action="{{ route('cart.store') }}" method="POST">
                                                {{ csrf_field() }}

                                                <input type="hidden" name="product_id" value="{{ $item->id }}">
                                                <input type="hidden" name="price" value="{{ $item->price }}">

                                                <div class="product-action-1 show">
                                                    <button aria-label="{{trans('front.F116')}}" class="action-btn hover-up"><i
                                                            class="fi-rs-shopping-bag-add"></i></button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!--End product-grid-4-->
                    </div>
                    <!--En tab two (Popular)-->
                    <div class="tab-pane fade" id="tab-three" role="tabpanel" aria-labelledby="tab-three">
                        <div class="row product-grid-4">
                            @foreach ($latest_products as $key => $item)
                                <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                    <div class="product-cart-wrap mb-30">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('product.show', $item->id) }}">
                                                    <img class="default-img"
                                                        src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                        alt="">
                                                    <img class="hover-img"
                                                        src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                {{-- <a aria-label="Quick view" class="action-btn hover-up"
                                                data-bs-toggle="modal" data-bs-target="#quickViewModal"><i
                                                    class="fi-rs-eye"></i></a> --}}
                                                <form action="{{ route('wishlist.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id" value="{{ $item->id }}">

                                                    <button aria-label="{{trans('front.F117')}}" class="action-btn hover-up"><i
                                                            class="fi-rs-heart"></i></button>
                                                </form>
                                            </div>
                                            <div class="product-badges product-badges-position product-badges-mrg">
                                                {{-- <span class="hot">Hot</span> --}}
                                            </div>
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                                <a href="{{ route('product.show', $item->id) }}">{{ $item->category->name_ar }}</a>
                                                @else
                                                <a href="{{ route('product.show', $item->id) }}">{{ $item->category->name }}</a>
                                                @endif

                                            </div>
                                            <h2>
                                                @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                                    <a href="{{ route('product.show', $item->id) }}">{{ $item->name_ar }}</a>
                                                @else
                                                    <a href="{{ route('product.show', $item->id) }}">{{ $item->name }}</a>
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
                                            <form action="{{ route('cart.store') }}" method="POST">
                                                {{ csrf_field() }}

                                                <input type="hidden" name="product_id" value="{{ $item->id }}">
                                                <input type="hidden" name="price" value="{{ $item->price }}">

                                                <div class="product-action-1 show">
                                                    <button aria-label="{{trans('front.F116')}}" class="action-btn hover-up"><i
                                                            class="fi-rs-shopping-bag-add"></i></button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!--End product-grid-4-->
                    </div>
                    <!--En tab three (New added)-->
                </div>
                <!--End tab-content-->
            </div>
        </section>
        <section class="banner-2 section-padding pb-0">
            <div class="container">
                <div class="banner-img banner-big wow fadeIn animated f-none">
                    <img src="{{ asset('assets/front/imgs/banner/banner-4.png') }}" alt="">
                    <div class="banner-text d-md-block d-none">
                        <h4 class="mb-15 mt-40 text-brand">Coco's Bakery </h4>
                        {{-- <h1 class="fw-600 mb-20">{{ trans('front.F026') }} <br>{{ trans('front.F025') }}</h1> --}}
                        <h3 class="fw-600 mb-20"> Order Your Favourite Cakes </h3>
                        {{-- <a href="#" class="btn">{{ trans('front.F027') }} <i
                                class="fi-rs-arrow-right"></i></a> --}}
                    </div>
                </div>
            </div>
        </section>
        <section class="popular-categories section-padding mt-15">
            <div class="container wow fadeIn animated">
                <h3 class="section-title mb-20"><span>{{ trans('front.F028') }}</span> {{ trans('front.F029') }}</h3>
                <div class="carausel-6-columns-cover position-relative">
                    <div class="slider-arrow slider-arrow-2 carausel-6-columns-arrow" id="carausel-6-columns-arrows">
                    </div>
                    <div class="carausel-6-columns" id="carausel-6-columns">
                        @foreach ($categories as $category)
                            <div class="card-1">
                                <figure class=" img-hover-scale overflow-hidden">
                                    <a href="{{ route('category.show', $category->name) }}"><img
                                            src="{{ asset('assets/images/categories/' . $category->photo) }}"
                                            alt=""></a>
                                </figure>
                                <h5>
                                    @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                        <a href="{{ route('category.show', $category->name) }}">{{ $category->name_ar }}</a>
                                    @else
                                        <a href="{{ route('category.show', $category->name) }}">{{ $category->name }}</a>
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
                            <img src="{{ asset('assets/front/imgs/banner/banner-1.png') }}" alt="">
                            <div class="banner-text text-center">
                                <h4>Order Best Chocolate Cake<br> in Dubai</h4>
                                <a href="{{ route('category.show', 'Chocolate Cake') }}">Shop Now <i class="fi-rs-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="banner-img wow fadeIn animated">
                            <img src="{{ asset('assets/front/imgs/banner/banner-2.png') }}" alt="">
                            <div class="banner-text text-center">
                                <h4>Order Best Red Velvet Cake<br> in Dubai</h4>

                                <a href="{{ route('category.show', 'Red Velvet Cake') }}">Shop Now <i class="fi-rs-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 d-md-none d-lg-flex">
                        <div class="banner-img wow fadeIn animated  mb-sm-0">
                            <img src="{{ asset('assets/front/imgs/banner/banner-3.png') }}" alt="">
                            <div class="banner-text text-center">
                                <h4>Order Best Cherry Cake<br> in Dubai</h4>
                                <a href="{{ route('category.show', 'Cherry Cake') }}">Shop Now <i class="fi-rs-arrow-right"></i></a>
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
                        <h3 class="section-title mb-20"><span>{{ trans('front.F030') }}</span> {{ trans('front.F031') }}
                        </h3>
                    </div>

                </div>
                <div class="row">
                    <div class="col-lg-3 d-none d-lg-flex">
                        <div class="banner-img style-2 wow fadeIn animated">
                            <img src="{{ asset('assets/front/imgs/banner/banner-9.jpg') }}" alt="">
                            <div class="banner-text">
                                <span>{{ trans('front.F032') }}</span>
                                <h4 class="mt-5">Save 17% on <br>Cake</h4>
                                <a href="#" class="text-white">{{ trans('front.F033') }} <i
                                        class="fi-rs-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-12">
                        <div class="tab-content wow fadeIn animated" id="myTabContent-1">
                            <div class="tab-pane fade show active" id="tab-one-1" role="tabpanel"
                                aria-labelledby="tab-one-1">
                                <div class="carausel-4-columns-cover arrow-center position-relative">
                                    <div class="slider-arrow slider-arrow-2 carausel-4-columns-arrow"
                                        id="carausel-4-columns-arrows"></div>
                                    <div class="carausel-4-columns carausel-arrow-center" id="carausel-4-columns">
                                        @foreach ($bestproducts as $item)
                                            <div class="product-cart-wrap">
                                                <div class="product-img-action-wrap">
                                                    <div class="product-img product-img-zoom">
                                                        <a href="{{ route('product.show', $item->id) }}">
                                                            <img class="default-img"
                                                                src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                                alt="">
                                                            <img class="hover-img"
                                                                src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                                alt="">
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

                                                            <button aria-label="{{trans('front.F117')}}"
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
                                                        @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                                            <a href="{{ route('product.show', $item->id) }}">{{ $item->category->name_ar }}</a>
                                                        @else
                                                            <a href="{{ route('product.show', $item->id) }}">{{ $item->category->name }}</a>
                                                        @endif

                                                    </div>
                                                    <h2>
                                                        @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                                            <a href="{{ route('product.show', $item->id) }}">{{ $item->name_ar }}</a>
                                                        @else
                                                            <a href="{{ route('product.show', $item->id) }}">{{ $item->name }}</a>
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
                                                    <form action="{{ route('cart.store') }}" method="POST">
                                                        {{ csrf_field() }}

                                                        <input type="hidden" name="product_id"
                                                            value="{{ $item->id }}">
                                                        <input type="hidden" name="price"
                                                            value="{{ $item->price }}">

                                                        <div class="product-action-1 show">
                                                            <button aria-label="{{trans('front.F116')}}"
                                                                class="action-btn hover-up"><i
                                                                    class="fi-rs-shopping-bag-add"></i></button>
                                                        </div>
                                                    </form>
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
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up animated">
                            <img src="{{ asset('assets/front/imgs/theme/icons/feature-1.png') }}" alt="">
                            <h4 class="bg-1">{{ trans('front.F014') }}</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up animated">
                            <img src="{{ asset('assets/front/imgs/theme/icons/feature-2.png') }}" alt="">
                            <h4 class="bg-3">{{ trans('front.F015') }}</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up animated">
                            <img src="{{ asset('assets/front/imgs/theme/icons/feature-3.png') }}" alt="">
                            <h4 class="bg-2">{{ trans('front.F016') }}</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up animated">
                            <img src="{{ asset('assets/front/imgs/theme/icons/feature-4.png') }}" alt="">
                            <h4 class="bg-4">{{ trans('front.F017') }}</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up animated">
                            <img src="{{ asset('assets/front/imgs/theme/icons/feature-5.png') }}" alt="">
                            <h4 class="bg-5">{{ trans('front.F018') }}</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up animated">
                            <img src="{{ asset('assets/front/imgs/theme/icons/feature-6.png') }}" alt="">
                            <h4 class="bg-6">{{ trans('front.F019') }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection
