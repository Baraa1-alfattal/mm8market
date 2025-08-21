@extends('layouts.front')
@section('style')
    <style>
        .twitter-typeahead {
            width: 100% !important;
        }
    </style>
@endsection

@section('content')
    <div class="container mb-5 mt-5">
        <div class="header-right">

            <div class="search-style-2">

                <form action="#" method="post">
                    {{ csrf_field() }}
                    <input id="search-input" type="text" name="productName" class="form-control" placeholder="Search">
                </form>
            </div>
        </div>
    </div>
    <main class="main">

        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('home') }}" rel="nofollow">{{ trans('front.F009') }}</a>
                    <span></span> {{ trans('front.F053') }}
                    <span></span> {{ trans('front.F054') }}
                </div>
            </div>
        </div>
        @if (session('success'))
            <div class="alert alert-info">{{ session('success') }}</div>
        @endif
        @if (session('errors'))
            <div class="alert alert-danger">{{ session('errors') }}</div>
        @endif
        @if (count($data) > 0)
            <section class="mt-50 mb-50">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="table-responsive">
                                <table class="table shopping-summery text-center clean">
                                    <thead>
                                        <tr class="main-heading">
                                            <th scope="col">{{ trans('front.F055') }}</th>
                                            <th scope="col">{{ trans('front.F056') }}</th>
                                            <th scope="col">{{ trans('front.F057') }}</th>
                                            <th scope="col">{{ trans('front.F058') }}</th>
                                            {{-- <th scope="col">{{ trans('front.F059') }}</th> --}}
                                            {{-- <th scope="col">{{ trans('front.F060') }}</th> --}}
                                            <th scope="col">{{ trans('front.F061') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $item)
                                            <tr>
                                                <td class="image product-thumbnail"><img
                                                        src="{{ asset('assets/images/products/' . $item->product->photo) }}"
                                                        alt="#"></td>
                                                <td class="product-des product-name">
                                                    <h5 class="product-name">
                                                        @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                            <a
                                                                href="shop-product-right.html">{{ $item->product->name_ar }}</a>
                                                        @else
                                                            <a
                                                                href="shop-product-right.html">{{ $item->product->name }}</a>
                                                        @endif

                                                    </h5>
                                                    <br>

                                                    <p class="font-xs">{!! $item->product->details !!} </pr>
                                                        <br>
                                                </td>
                                                <td class="price" data-title="Price"><span>{{ $item->product->price }}
                                                        {{ trans('front.F023') }}</span></td>
                                                @csrf
                                                <td class="text-center" data-title="Stock">
                                                    <div class="detail-qty border radius  m-auto">
                                                        {{-- <a href="#" class="qty-down"><i
                                                                class="fi-rs-angle-small-down "></i></a> --}}
                                                        <span class="qty-val" name="quantity">1</span>
                                                        {{-- <a href="#" class="qty-up"><i
                                                                class="fi-rs-angle-small-up"></i></a> --}}
                                                    </div>
                                                </td>
                                                <td class="action" data-title="Remove"><a
                                                        href="{{ route('cart.quest.remove', $item['id']) }}"
                                                        class="text-muted"><i class="fi-rs-trash"></i></a></td>
                                                <input type="hidden" name="quantity">

                                                {{-- <td class="action" data-title="Update"><button type="submit" class="btn "><i
                                                            class="fi-rs-shopping-bag mr-10"></i>{{ trans('front.F060') }}</button>
                                                </td> --}}
                                                {{-- </form> --}}
                                                {{-- <td class="action" data-title="Remove"><a
                                                    href="{{ route('cart.remove', $item->product->id) }}"
                                                    class="text-muted"><i class="fi-rs-trash"></i></a></td> --}}
                                            </tr>
                                        @endforeach

                                        {{-- <tr>
                                        <td colspan="6" class="text-end">
                                            <a href="#" class="text-muted"> <i class="fi-rs-cross-small"></i> Clear Cart</a>
                                        </td>
                                    </tr> --}}
                                    </tbody>
                                </table>
                            </div>
                            <div class="cart-action text-end">
                                {{-- <a class="btn  mr-10 mb-sm-15"><i class="fi-rs-shuffle mr-10"></i>Update Cart</a> --}}
                                {{-- <a class="btn "><i class="fi-rs-shopping-bag mr-10"></i>Continue Shopping</a> --}}
                            </div>
                            <div class="divider center_icon mt-50 mb-50"><i class="fi-rs-fingerprint"></i></div>
                            <div class="row mb-50">
                                <div class="col-lg-6 col-md-12">
                                    <div class="border p-md-4 p-30 border-radius cart-totals">
                                        <div class="heading_s1 mb-3">
                                            <h4>{{ trans('front.F062') }}</h4>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table">
                                                <tbody>
                                                    <tr>
                                                        <td class="cart_total_label">{{ trans('front.F063') }}</td>
                                                        <td class="cart_total_amount"><span
                                                                class="font-lg fw-900 text-brand">{{ $total }}</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="cart_total_label">{{ trans('front.F064') }}</td>
                                                        <td class="cart_total_amount"> <i
                                                                class="ti-gift mr-5"></i>{{ trans('front.F014') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="cart_total_label">{{ trans('front.F007') }}</td>
                                                        <td class="cart_total_amount">
                                                            <strong>
                                                                <span
                                                                    class="font-xl fw-900 text-brand">{{ $total }}</span>
                                                            </strong>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <a href="{{ route('checkout.show') }}" class="btn ">
                                            <i class="fi-rs-box-alt mr-10"></i>
                                            {{ trans('front.F065') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @else
            <section class="mt-50 mb-50">
                <div class="container">
                    <div class="row">
                        <div class="col-12">



                            <div class="container text-center">
                                <h2 class="mb-3 mt-4">{{ trans('front.F137') }}</h2>
                                <a class="btn mt-4  mr-10 mb-sm-15"
                                    href="{{ route('home') }}"style="background-color:#551e19">
                                    <h4 class="text-white">{{ trans('front.F138') }}</h4>
                                </a>

                            </div>
                            <div class="divider center_icon mt-50 mb-50"><i class="fi-rs-fingerprint"></i></div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </main>
@endsection

<script>
    // console.log('asf');
</script>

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
