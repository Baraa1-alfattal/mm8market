@extends('layouts.front')
@section('style')
    <style>
        .twitter-typeahead {
            width: 100% !important;
        }
         @media only screen and (max-width: 480px) {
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
                    <a href="index.html" rel="nofollow">{{trans('front.F009')}}</a>
                    <span></span> {{trans('front.F068')}}
                    <span></span> {{trans('front.F012')}}
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="single-page pr-30">
                            <div class="single-header style-2">
                                <h2>{{trans('front.F012')}}</h2>
                                {{-- <div class="entry-meta meta-1 font-xs mt-15 mb-15">
                                    <span class="post-by">By <a href="#">Jonh</a></span>
                                    <span class="post-on has-dot">9 April 2020</span>
                                    <span class="time-reading has-dot">8 mins read</span>
                                    <span class="hit-count has-dot">69k Views</span>
                                </div> --}}
                            </div>
                            <div class="single-content">
                                <!--<h3>{{trans('front.F099')}}</h3>-->
                                @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")

                                <h4>{!! $policy->details !!}
                                </h4>
                                @else
                                <h4>{!! $policy->details_ar !!}
                                </h4>
                                @endif



                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 primary-sidebar sticky-sidebar">
                        <div class="widget-area">

                            <!--Widget categories-->

                            \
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