@extends('layouts.front')

@section('style')
    <style>
        .twitter-typeahead {
            width: 100% !important;
        }

        .hero-2 {
            min-height: 1200px !important;
        }

        @media only screen and (max-width: 480px) {
            .hero-2 {
                min-height: 1770px !important;
            }

            .search-container {
                margin-top: -2px !important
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
                    <a href="{{ route('home') }}" rel="nofollow">{{ trans('front.F009') }}</a>
                    <span></span> {{ trans('front.F068') }}
                    <span></span> {{ trans('front.F011') }}
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-info">{{ session('success') }}</div>
        @endif

        @if (session('errors'))
            <div class="alert alert-danger">{{ session('errors') }}</div>
        @endif

        <section class="hero-2 bg-green">
            <div class="hero-content">
                <div class="container">
                    <div class="text-center">
                        <h4 class="text-brand mb-20">{{ trans('front.F155') }}</h4>
                        <h1 class="mb-20 wow fadeIn animated font-xxl fw-900">
                            {{ trans('front.F156') }}
                        </h1>
                        @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                            <p class="w-50 m-auto mb-50 wow fadeIn animated">{!! $ps->contact_title_ar !!}</p>
                        @else
                            <div class="container">

                                <p class="w-50 m-auto mb-50 wow fadeIn animated">{!! $ps->contact_title !!}</p>
                            </div>
                        @endif
                        <p class="wow fadeIn animated">
                            <a class="btn btn-brand btn-lg font-weight-bold text-white border-radius-5 btn-shadow-brand hover-up"
                                href="{{ route('front.about') }}">{{ trans('front.F010') }}</a>

                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-border pt-50 pb-50">
            <div class="container text-center">
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="mb-15 text-brand">{{ trans('front.F053') }}</h4> Macau <br>
                        {{-- <abbr title="Phone" > {{trans('front.F038')}} </abbr> 9015 1000 136 86+ <br> --}}
                    </div>
                </div>
            </div>
        </section>

        <section class="pt-50 pb-50">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-10 m-auto">
                        <div class="contact-from-area padding-20-row-col wow FadeInUp">
                            <h3 class="mb-10 text-center">{{ trans('front.F155') }}</h3>
                            <form class="contact-form-style text-center" id="contact-form"
                                action="{{ route('front.contact.submit') }}" method="post">
                                {{ csrf_field() }}

                                <div class="row">
                                    <div class="col-lg-6 col-md-6">
                                        <div class="input-style mb-20">
                                            <input name="name" placeholder="{{ trans('front.F056') }}" type="text">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="input-style mb-20">
                                            <input name="email" placeholder="{{ trans('front.F047') }}" type="email">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="input-style mb-20">
                                            <input name="phone" placeholder="{{ trans('front.F048') }}" type="tel">
                                        </div>
                                    </div>
                                    {{-- <div class="col-lg-6 col-md-6">
                                        <div class="input-style mb-20">
                                            <input name="subject" placeholder="{{trans('front.F123')}}" type="text">
                                        </div>
                                    </div> --}}
                                    <div class="col-lg-12 col-md-12">
                                        <div class="textarea-style mb-30">
                                            <textarea name="text" placeholder="{{ trans('front.F125') }}"></textarea>
                                        </div>
                                        <button class="submit submit-auto-width"
                                            type="submit">{{ trans('front.F124') }}</button>
                                    </div>
                                </div>
                            </form>
                            <p class="form-messege"></p>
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
