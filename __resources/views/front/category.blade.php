
@extends('layouts.front')

@section('content')

<main class="main">
<div class="page-header breadcrumb-wrap">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('home') }}" rel="nofollow">{{trans('front.F009')}}</a>
            <span></span> {{trans('front.F115')}}
        </div>
    </div>
</div>
<section class="mt-50 mb-50">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-product-fillter">
                    <div class="totall-product">
                        <p> {{trans('front.F113')}} <strong class="text-brand"> {{ count($products) }} </strong> {{trans('front.F114')}} !
                        </p>
                    </div>
                    <div class="sort-by-product-area">

                    </div>
                </div>
                <div class="row product-grid-3">
                    @foreach ($products as $item)
                        <div class="col-lg-3 col-md-4">
                            <div class="product-cart-wrap mb-30">
                                <div class="product-img-action-wrap">
                                    <div class="product-img product-img-zoom">
                                        <a href="{{ route('product.show', $item->name) }}">
                                            <img class="default-img"
                                                src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                alt="">
                                            <img class="hover-img"
                                                src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                alt="">
                                        </a>
                                    </div>
                                    <div class="product-action-1">

                                        <form action="{{ route('wishlist.store') }}" method="POST">
                                            {{ csrf_field() }}

                                            <input type="hidden" name="product_id"
                                                value="{{ $item->id }}">

                                            <button aria-label="{{trans('front.F117')}}"
                                                class="action-btn hover-up"><i
                                                    class="fi-rs-heart"></i></button>
                                        </form>
                                    </div>

                                </div>
                                <div class="product-content-wrap">
                                    <div class="product-category">
                                        @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                        <a href="{{ route('product.show', $item->name) }}">{{ $item->category->name_ar }}</a>
                                        @else
                                        <a href="{{ route('product.show', $item->name) }}">{{ $item->category->name }}</a>
                                        @endif

                                    </div>
                                    <h2>
                                        @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                            <a href="{{ route('product.show', $item->name) }}">{{ $item->name_ar }}</a>
                                        @else
                                            <a href="{{ route('product.show', $item->name) }}">{{ $item->name }}</a>
                                        @endif
                                    </h2>
                                    <div class="rating-result" title="90%">
                                        <span>
                                            <span>90%</span>
                                        </span>
                                    </div>
                                    <div class="product-price">
                                        <span>{{ $item->price }}</span>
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

            </div>
        </div>
    </div>
</section>
</main>
@endsection
