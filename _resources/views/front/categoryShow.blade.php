@extends('layouts.front')

@section('style')
    <style>
        .twitter-typeahead {
            width: 100% !important;
        }
        .hero-2{
            min-height:1200px !important;
        }
        
        .product-cart-wrap .product-img-action-wrap .product-img a img.hover-img{
            position: none !important;
        }
        
        .label-design{
         background-color: red;
    color: white;
    font-weight: bold;
    padding: 10px;
    z-index: 1;
    position: absolute;
        }
        @media only screen and (max-width: 480px) {
            .hero-2{
            min-height:1770px !important;
            }
         .search-container{
                margin-top:-2px !important
            }
        }
         
    </style>
@endsection

@section('content')

<main class="main">
    <div class="container search-container mb-5">
            <div class="header-right">
                <div class="search-style-2 pb-5 pt-3">
                    <form action="#" method="post">
                        {{ csrf_field() }}
                        <input id="search-input" type="text" name="productName" class="form-control search-input mb-5"
                            placeholder="{{ trans('front.F171') }}">
                    </form>
                </div>
            </div>
        </div>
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
                        <div class="col-lg-3 col-md-4 col-6">
                            <div class="product-cart-wrap mb-30">
                                <div class="product-img-action-wrap">
                                         @if ($item->deposit_price && $item->deposit_message)
                    <div class="product-label">
                        <span class="label-deposit label-design">Special Deposit</span>
                    </div>
                @endif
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
                                            <a href="{{ route('product.show', $item->name) }}">
                                                {{ Str::limit($item->name_ar , 70) }}
                                            </a>
                                            <!--{{ Str::limit($item->details_ar, 150) }}-->
                                        @else
                                            <a href="{{ route('product.show', $item->name) }}">{{ Str::limit($item->name , 50) }}</a>
                                        @endif
                                    </h2>
                                    <div class="rating-result" title="90%">
                                        <span>
                                            <span>90%</span>
                                        </span>
                                    </div>
                                    <div class="product-price">
                                        <span>{{ $item->price }} AED</span>
                                        {{-- <span class="old-price">$245.8</span> --}}
                                    </div>
                                    @if (Auth::guard('web')->check())
                                        <form action="{{ route('cart.store') }}" method="POST">
                                            {{ csrf_field() }}
    
                                            <input type="hidden" name="product_id" value="{{ $item->id }}">
                                            <input type="hidden" name="price" value="{{ $item->price }}">
    
                                           <!-- <div class="product-action-1 show">
                                                <button aria-label="{{trans('front.F116')}}" class="action-btn hover-up"><i
                                                        class="fi-rs-shopping-bag-add"></i></button>
                                            </div> -->
                                        </form>
                                    @else
                                        <form action="{{ route('cart.quest.store') }}" method="POST">
                                            {{ csrf_field() }}
    
                                            <input type="hidden" name="product_id" value="{{ $item->id }}">
                                            <input type="hidden" name="price" value="{{ $item->price }}">
                                            <input type="hidden" name="quantity" value="1">
                                            
                                            <!-- <div class="product-action-1 show">
                                                <button aria-label="{{trans('front.F116')}}" class="action-btn hover-up"><i
                                                        class="fi-rs-shopping-bag-add"></i></button>
                                            </div> -->
                                        </form>
                                    @endif
                                @if (Auth::guard('web')->check())
                                    <div class="form-group mt-2">
                                        <form action="{{ route('cart.store') }}" method="POST">
                                            {{ csrf_field() }}
                                            <input type="hidden" name="product_id"
                                                value="{{ $item->id }}">
                                            <input type="hidden" name="price"
                                                value="{{ $item->price }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <input type="hidden" name="type" value="buy_now">
                                            <!-- <button type="submit" class="btn btn-fill-out hover-up"
                                                style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                name="buy_now">{{ trans('front.F192') }}</button> -->
                                        </form>
                                    </div>
                                @else
                                    <div class="form-group mt-2">
                                        <form action="{{ route('cart.quest.store') }}"
                                            method="POST">
                                            {{ csrf_field() }}
                                            <input type="hidden" name="product_id"
                                                value="{{ $item->id }}">
                                            <input type="hidden" name="price"
                                                value="{{ $item->price }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <input type="hidden" name="type" value="buy_now">
                                           <!-- <button type="submit" class="btn btn-fill-out hover-up"
                                                style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                name="buy_now">{{ trans('front.F192') }}</button> -->
                                        </form>
                                    </div>
                                @endif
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

@section('script')
    <script type="text/javascript">
        var path = "{{ route('search-product') }}";
        var pathHistory = "{{ route('search_history') }}";

        var prod = [];

        $('.single-item-rtl').slick({
            rtl: true
        });



        jQuery(document).ready(function($) {

            // Handle key press event on the search input field
            $("#search-input").keydown(function(event) {
                if (event.keyCode === 13) {
                    // Enter key pressed
                    event.preventDefault();
                    var query = $(this).val();
                    // Perform your desired action or search operation

                    var url = "{{ URL('search/product') }}" + "/" + query;

                    window.location.href = url;
                }
            });
            // Set the Options for "Bloodhound" suggestion engine

            $("#search-input").typeahead({
                hint: true,
                highlight: true,
                minLength: 0
            }, {
                source: function(query, process) {
                    // return $.get(path, {
                    //     query: query
                    // }, function(data) {
                    //     prod = data
                    //     return process(data);
                    // });
                },

                // This will be appended to "tt-dataset-" to form the class name of the suggestion menu.


                // the key from the array we want to display (name,id,email,etc...)
                templates: {
                    empty: function() {
                        var searchHistory = [];
                        var allData = [];

                        $.ajax({
                            url: path,
                            method: 'GET',
                            data: {
                                query: $("#search-input").val()
                            },
                            async: false,
                            success: function(data) {
                                allData = data;
                                console.log(allData)
                                console.log($("#search-input").val());
                            }
                        });
                        if (allData.length > 0) {
                            var historyHtml = allData.map(function(item) {
                                var prodName = item.name;
                                var url = "{{ URL('search/product') }}" + "/" + prodName;
                                return '<div class="list-group-item"><a href="' + url +
                                    '">' +
                                    item.name + '</a></div>';

                            }).join('');

                            return '<div class="list-group search-results-dropdown">' + historyHtml +
                                '</div>';
                        } else {
                            $.ajax({
                                url: pathHistory,
                                method: 'GET',
                                async: false,
                                success: function(data) {
                                    searchHistory = data.history;
                                }
                            });
                            if (searchHistory.length > 0) {
                                var historyHtml = searchHistory.map(function(item) {
                                    var prodName = item.name;
                                    var url = "{{ URL('product') }}" + "/" + prodName;
                                    return '<div class="list-group-item"><a href="' + url +
                                        '">' +
                                        item.name + '</a></div>';
                                }).join('');

                                return '<div class="list-group search-results-dropdown">' +
                                    historyHtml +
                                    '</div>';
                            } else {
                                return '<div class="list-group search-results-dropdown"><div class="list-group-item">Nothing found.</div></div>';
                            }
                        }
                    },
                    header: [
                        '<div class="list-group search-results-dropdown">'
                    ],

                }
            });


        });
    </script>
@endsection