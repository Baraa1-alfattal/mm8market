@extends('layouts.front')
@section('style')
    <style>
        .navbar {
            /* width: 100px; */
            background-color: rgb(240, 242, 247);
            overflow: scroll;
            /* text-align: center */
        }

        .nav-item {
            padding: 10px;
            /* width: 150%; */

            cursor: pointer;

        }

        .nav-item.active {
            background-color: #fff;
            /* width: 150%; */

        }

        .content {
            flex-grow: 1;
            padding: 20px;
        }

        .page {
            display: none;
        }

        .page.active {
            display: block;
        }

        .active {
            /* background-color: #fff; */

        }

        .row>* {
            /* padding: 0 !important; */
            padding-right: 0 !important;
        }

        .col-3 {
            margin: 0 !important;
            padding: 0 !important;
            height: 500px;
            overflow: scroll;
        }

        .col-9 {
            background-color: #f1f1f1;
            height: 500px;
            overflow: scroll;

        }

        ul {
            width: 100%;
        }

        .accordion {
            border: 1px solid #ccc;
        }

        .accordion-item {
            border-top: 1px solid #ccc;
            border-bottom: 1px solid #ccc;
        }

        .accordion-header {
            background-color: #f1f1f1;
            padding: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        .accordion-content {
            padding: 10px;
            display: none;
        }

        .accordion-btn {
            /* position: absolute; */
            /* right: 30px; */
            border: none;
            background-color: transparent;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
        }

        .col-6 {
            display: flex;
            flex: 1 1 0%;
            flex-direction: column;
            -webkit-box-align: center;
            align-items: center;
            margin: 0px 5px;
            padding-bottom: 10px;
            text-align: center;
        }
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
    <div class="category-page">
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
        <div class="container ">
            <div class="row ">
                <div class="col-3 navbar ">
                    <ul>
                        @foreach ($categories as $category)
                            <li class="nav-item text-center  active" data-page="{{ $category->id }}"
                                onclick="changeContent('{{ $category->id }}')">
                                 @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                    {{ $category->name_ar }} 
                                 @else
                                    {{ $category->name }}
                                 @endif
                            </li>
                        @endforeach
                    </ul>

                </div>
                <div class="col-9">
                    <div class="content">
                        @foreach ($data as $item)
                            <div id="{{ $item['category']->id }}" class="page">
                                <h5 class="mb-3 mt-2 fw-bold">
                                    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                        {{ $item['category']->name_ar }}
                                     @else
                                        {{ $item['category']->name }}
                                    @endif
                                    </h5>
                

                                @if (count($item['subCatWithChilds']))
                                    <div class="accordion ">
                                        <div class="accordion-item ">
                                            @foreach ($item['subCatWithChilds'] as $sub)
                                            <div class="col-6 " style="width:45% !important;display:block !important;float:left !important">
                                                                        <div class="">
                                                                            <a
                                                                                href="{{ route('product.show', $sub->name) }}">
                                                                                <img 
                                                                                    class="mb-2"
                                                                                    src="{{ asset('assets/images/products/' . $sub->photo) }}"
                                                                                    alt="" loading="lazy">
                                                                                <p style="text-overflow: ellipsis;white-space: nowrap;overflow: hidden;">
                                                                                    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                                                        {{ $sub->name_ar }}
                                                                                    @else
                                                                                        {{ $sub->name }}
                                                                                    @endif
                                                                                </p>
                                                                            </a>

                                                                        </div>
                                                                    </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @elseif (count($item['subCatWithoutChilds']))
                                    <div class="row">
                                        @foreach ($item['subCatWithoutChilds'] as $sub)
                                            <div class="col-6">
                                                <div class="">
                                                    <a href="{{ route('category.show', $sub->name) }}">

                                                        <img height="70" width="70" class="mb-2"
                                                            src="{{ asset('assets/images/subcategories/' . $sub->photo) }}"
                                                            alt="" loading="lazy">
                                                        <p>
                                                            @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                                {{ $sub->name_ar }}
                                                            @else
                                                               {{ $sub->name }}
                                                            @endif
                                                        </p>
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>


        </div>

    </div>
@endsection


@section('scripts')
    <script>
        function changeContent(pageId) {
            var pages = document.querySelectorAll('.page');
            var navItems = document.querySelectorAll('.nav-item');

            // Hide all pages and remove active class from nav items
            pages.forEach(function(page) {
                page.classList.remove('active');
            });
            navItems.forEach(function(item) {
                item.classList.remove('active');
            });

            // Show selected page and add active class to selected nav item
            var selectedPage = document.getElementById(pageId);
            var selectedNavItem = document.querySelector('.nav-item[data-page="' + pageId + '"]');
            selectedPage.classList.add('active');
            selectedNavItem.classList.add('active');

        }
        document.addEventListener('DOMContentLoaded', function() {
            // Get the ID of the first page
            var firstPageId = document.querySelector('.nav-item:first-child').getAttribute('data-page');

            // Call the changeContent function with the first page ID
            changeContent(firstPageId);
        });
        // Get all accordion headers
        const headers = document.querySelectorAll('.accordion-header');

        // Add click event listener to each header
        headers.forEach(header => {
            header.addEventListener('click', () => {
                // Toggle the display of accordion content
                const content = header.nextElementSibling;
                content.style.display = content.style.display === 'block' ? 'none' : 'block';

                // Toggle the active class on accordion header
                header.classList.toggle('active');

                // Toggle the expand/collapse button
                const btn = header.querySelector('.accordion-btn');
                btn.textContent = btn.textContent === '+' ? '-' : '+';
            });
        });
    </script>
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
