@extends('layouts.front')
@section('style')
    <style>
        .slider-arrow .slider-btn.slider-next i {

            position: absolute !important;
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) !important;
        }

        .slider-arrow .slider-btn.slider-prev i {

            position: absolute !important;
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) !important;
        }

        .twitter-typeahead {
            width: 100% !important;
        }

        .product-img.product-img-zoom {
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .slider-responsive-new1 {
            position: absolute !important;
            /*bottom: 3%;*/
            left: 50%;
            transform: translateX(-50%);
        }

        .product-img.product-img-zoom .test {
            position: relative;
            width: 100%;
            padding-bottom: 100%;
            /* Maintain a 1:1 aspect ratio, adjust as needed */
        }

        /*.link{*/
        /*    display: none;*/
        /*}*/

        .banner-features_new {
            text-align: center;
            padding: 10px !important;
            border-radius: 4px;
            border: none !important;
            -webkit-box-shadow: 20px 20px 54px rgba(0, 0, 0, .03);
            box-shadow: 20px 20px 54px rgba(0, 0, 0, .03);
            background: linear-gradient(180deg, #4F211C 0%, rgba(79, 33, 28, 0) 100%) !important;
            border-radius: 19px !important;
            box-shadow: 5px 5px 8px rgba(79, 33, 28, 0.35);
        }

        @media (min-width: 360px) and (max-width: 768px) {
            .banner-features_new {

                padding: 5px !important;

            }

            .tttt {
                font-size: 11px !important;
            }
        }

        .banner-features_new img {
            width: 1000% !important;
        }

        .slider-img-child {
            width: 100% !important;
            border-top-right-radius: 15px;
            border-top-left-radius: 15px;
        }


        .product-img.product-img-zoom img {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100% !important;
            height: 100%;
            object-fit: contain;

            transform: translate(-50%, -50%);
        }



        .mt-15 {
            margin-top: 15px;
        }

        .justify-center {
            justify-content: center;
        }

        .loadingSpinnerh4 {
            display: none;
            font-size: 24px;
            position: absolute;
            top: 80%;
            left: 45%;
            transform: translate(-50%, -50%);
            color: #fff;
            animation: spin 1s linear infinite;
        }


        .test-h4 {
            width: 130px !important;
        }

        .slide .banner-features {
            width: 180px;
            height: 200px;
        }

        .countdown-section-responsive {
            margin-bottom: 0 !important;

        }

        .slider-img {
            height: 130px;
        }

        .counter-pd {
            margin-bottom: 0 !important;
        }

        .deals-countdown-responsive {
            display: flex;
            justify-content: start;
            align-items: center;
        }

        .slider-responsive-new {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
        }


        [lang="en"] .deals-countdown .countdown-section {
            margin-left: 0 !important;
        }

        [lang="ar"] .deals-countdown .countdown-section {
            margin-right: 0 !important;
        }

        [lang="ar"] .test-h4 {
            direction: rtl;
        }

        .buyButton {
            position: relative;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .showmsg {
            font-weight: bold;
            text-decoration: underline;
            transition: top 0.3s ease;
            position: relative;
        }

        .showmsg:hover {
            top: -5px;
            /* Adjust the value according to your preference */
        }

        .loadingSpinner {
            display: none;
            font-size: 24px;
            position: absolute;
            top: 15%;
            left: 40%;
            transform: translate(-50%, -30%);
            color: #fff;
            animation: spin 1s linear infinite;
        }

        .loadingSpinnericon {
            display: none;
            font-size: 30px;
            position: absolute;
            top: 0;
            left: 20%;
            transform: translate(-50%, -30%);
            color: #fff;
            animation: spin 1s linear infinite;
        }

        .slider-responsive {
            position: relative;
            display: inline-block;
            /* Add any additional styling for your div */
            background-color: transparent !important;
        }

        .loader {
            display: none;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #3498db;
            /* You can change the color of the spinner */
            font-size: 24px;
            /* Adjust the size of the spinner */
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .test-h4 {
            color: #111111 !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-weight: bold !important;
            /*font-size: 20px !important;*/
        }

        .show-right {
            right: 20px !important;
        }

        .showmsg {
            font-weight: bold;
            text-decoration: underline;
            transition: top 0.3s ease;
            position: relative;
        }

        .showmsg:hover {
            top: -5px;
            /* Adjust the value according to your preference */
        }

        @media (min-width: 360px) and (max-width:600px) {
            .slider-responsive-new {
                position: absolute;
                bottom: 5%;
                left: 50%;
                transform: translateX(-50%);
            }
        }

        @media (min-width: 360px) and (max-width: 768px) {
            .product-height {
                height: 480px;
            }

            .loadingSpinner {
                position: absolute;
                top: 5%;
                left: 40%;
                transform: translate(-50%, -30%);
                color: #fff;
            }

            .loadingSpinnericon {
                top: -3%;
                left: 25%;
                transform: translate(-50%, -50%);
            }

            .loadingSpinnerh4 {

                top: 91%;
                left: 37%;
                transform: translate(-50%, -50%);
            }

            [lang="en"] .show-right {
                right: -20px !important;
            }

        }



        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @media (min-width: 360px) and (max-width:400px) {


            .deals-countdown-responsive {
                display: flex;
                justify-content: center;
                align-items: center;
            }

        }

        @media (min-width: 360px) and (max-width:480px) {
            .counter-pd {
                margin-bottom: 15px !important;
            }



        }

        @media (min-width: 360px) and (max-width:600px) {


            .slide .banner-features {
                width: 100px;
                height: 120px;
            }

            .slider-responsive {
                display: flex;
                justify-content: center;
                width: 100%;
            }

            .countdown-section-responsive {
                font-size: 8px !important;
                margin-bottom: 0 !important;
            }

            .slider-img {
                height: 80px;
                /*width: 90px;*/
                /*position: absolute;*/
                /*left: 50%;*/
                /*transform: translateX(-50%);*/
            }

            .slider-img-new {
                height: 80px;
                width: 90px;
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
            }

            .slider-img img {
                height: 90%;
            }
        }

        @media (min-width: 360px) and (max-width:768px) {

            .tt-width {
                width: 66% !important;
                margin-left: 0;
                margin-right: 0;
                padding: 8px !important;
                font-size: 12px !important;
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
        {{-- Slides start --}}
        <section class="home-slider position-relative pt-25 pb-20">
            <div class="container">
                @if (session('success'))
                    @if (session('type') == 'cart')
                        <div class="alert alert-info">{{ session('success') }}
                            <a href="{{ route('checkout.show') }}">{{ session('msgRoute') }}</a>
                        </div>
                    @else
                        <div class="alert alert-info">{{ session('success') }}</div>
                    @endif
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if ($slides != [])
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="position-relative">
                                <div class="hero-slider-1 style-3 dot-style-1 dot-style-1-position-1">
                                    @foreach ($slides as $slide)
                                        <div class="single-hero-slider single-animation-wrap">
                                            <div class="container">
                                                <div class="slider-1-height-3 slider-animated-1">
                                                    <div class="hero-slider-content-2">
                                                        @if (!empty($slide->subtitle_text))
                                                            <h2 style="color:{{ $slide->subtitle_color }}">
                                                                {{ $slide->subtitle_text }}</h2>
                                                        @endif
                                                        @if (!empty($slide->title_text))
                                                            <h1 style="color:{{ $slide->title_color }}">
                                                                {{ $slide->title_text }}</h1>
                                                        @endif
                                                        @if (!empty($slide->details_text))
                                                            <h4 style="color:{{ $slide->details_color }}">
                                                                {{ $slide->details_text }}</h4>
                                                        @endif
                                                    </div>
                                                    <div class="slider-img" style="height: 100%">
                                                        <!-- Check the conditions for type and option -->
                                                        @if ($slide->type == 1)
                                                            <!-- Go to a specific route for type 1 and option 'latest' -->
                                                            <a
                                                                href="{{ route('product.show2', ['id' => $slide->option]) }}">
                                                            @elseif ($slide->type == 3)
                                                                <a href="{{ asset('/') }}">
                                                                @else
                                                                    <!-- Default case: Go to the link specified in the slide -->
                                                                    <a
                                                                        href="{{ route('product.show2', ['id' => $slide->option]) }}">
                                                        @endif
                                                        <img width="100%" height="100%"
                                                            src="{{ asset('assets/images/sliders/' . $slide->photo) }}"
                                                            alt="slider">
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="slider-arrow hero-slider-1-arrow style-3"></div>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </section>
        {{-- end slides --}}

        @if ($categories2 != [])
            <section class="featured ">
                <!-- Your existing HTML structure -->
                <style>
                    .categories {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        flex-wrap: wrap;
                        /*padding:  0px 20px 20px;*/
                    }

                    .slider {
                        margin: 0 auto;
                        position: relative;
                        width: 600px;
                        overflow: hidden;
                        margin-top: 15px;
                    }

                    .slides-container {
                        display: flex;
                        transition: transform 0.6s ease-in-out;
                    }

                    .slide {
                        flex: 0 0 33.33%;
                        box-sizing: border-box;
                        background-size: cover;
                        height: 100%;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        margin-top: 20px !important;
                    }

                    .slider-nav {
                        text-align: center;
                        /*margin-top: 20px;*/
                    }

                    .arrow-prev,
                    .arrow-next {
                        display: inline-block;
                        font-size: 24px;
                        cursor: pointer;
                        margin-top: 9px;
                    }

                    .slider-dots {
                        list-style: none;
                        display: flex;
                        padding-left: 0;
                        margin-bottom: 0;
                        justify-content: center;
                        padding: 10px
                    }

                    .dot {
                        color: #bbbcbc;
                        font-size: 30px;
                        margin: 0 5px;
                        cursor: pointer;
                    }

                    .dot.active-dot {
                        color: #363636;
                    }

                    @media(min-width:360px) and (max-width:600px) {
                        .slider {
                            width: 360px;
                        }
                    }

                    @media(min-width:1124px) and (max-width:1665px) {
                        .categories {
                            width: 90% !important;
                            position: relative;
                            left: 50%;
                            transform: translateX(-50%);
                        }

                        .slide {
                            flex: 0 0 19.33% !important;
                        }
                    }

                    @media(min-width:1666px) and (max-width:2560px) {
                        .categories {
                            width: 75% !important;
                            position: relative;
                            left: 50%;
                            transform: translateX(-50%);
                        }

                        .slide {
                            flex: 0 0 19.33% !important;
                        }
                    }
                </style>


                <head>
                    <!-- Other head content -->
                    <meta name="csrf-token" content="{{ csrf_token() }}">
                    <!-- Include other meta tags, stylesheets, and scripts -->
                </head>

                <div class="categories">


                    <!-- Category links -->
                    @foreach ($categories2 as $key => $category)
                        <div class="slide">
                            <a href="#" class="category-link" data-category-id="{{ $category->id }}">
                                <div class="banner-features_new banner-features wow fadeIn animated hover-up animated"
                                    style="position: relative">
                                    {{-- Display number of products in the category --}}
                                    <div
                                        style='width: 23px;height: 23px;border-radius: 50%;background-color: #4F211C ;position: absolute;right: 8%;top: 8%; z-index: 2'>
                                        <p style='color: #fff; font-weight:bold; font-size:11px'>
                                            {{ $category->products->count() }}</p>
                                    </div>
                                    <div class="slider-img-new slider-img">
                                        <img src="{{ asset('assets/images/categories/' . $category->photo) }}"
                                            alt="{{ $category->name }}" loading="lazy" class="slider-img-child">

                                    </div>
                                    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                        <button aria-label="{{ trans('front.F116') }}"
                                            class="slider-responsive slider-responsive-new slider-responsive-new1"
                                            style="border:none;padding:0;" name="buy_now"
                                            onclick="buycategories{{ $key }}()">
                                            <h4 class="test-h4 " id="buttonTexth4{{ $key }}"
                                                style=" color:#111 !important; white-space: nowrap;
                                    font-size:20px; font-weight: bold !important;
                                    overflow: hidden; text-overflow: ellipsis;">
                                                {{ $category->name_ar }}
                                            </h4>
                                        </button>
                                    @else
                                        <button aria-label="{{ trans('front.F116') }}"
                                            class="slider-responsive slider-responsive-new slider-responsive-new1"
                                            style="border:none;padding:0;" name="buy_now"
                                            onclick="buycategories{{ $key }}()">
                                            <h4 class="test-h4" id="buttonTexth4{{ $key }}"
                                                style=" color:#111 !important; white-space: nowrap;
                                    overflow: hidden; text-overflow: ellipsis;">
                                                {{ $category->name }}
                                            </h4>
                                        </button>
                                    @endif
                                    <div id="loadingSpinnerh4{{ $key }}" class="loadingSpinnerh4">&#9696;</div>
                                    <script>
                                        function buycategories{{ $key }}() {
                                            var buttonText = document.getElementById("buttonTexth4{{ $key }}");
                                            var loadingSpinner = document.getElementById("loadingSpinnerh4{{ $key }}");

                                            // Hide the button text and show the loading spinner
                                            buttonText.style.opacity = "0";
                                            loadingSpinner.style.display = "block";

                                            // Simulate an asynchronous action (e.g., an API call) with a timeout
                                            setTimeout(function() {
                                                // After the action is complete, show the button text again and hide the loading spinner
                                                buttonText.style.opacity = "1";
                                                loadingSpinner.style.display = "none";
                                            }, 1000); // You can adjust the timeout duration as needed
                                        }
                                    </script>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
                </div>


                <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

                <script>
                    var main = function() {
                        var slideWidth = $(".slide").width();
                        var slideIndex = 0;
                        var slidesPerPage = 3; // Number of slides to display at a time

                        var totalCategories = $(".slide").length;
                        var totalDots = Math.ceil(totalCategories / slidesPerPage);
                        var dotsContainer = $(".slider-dots");

                        for (var i = 0; i < totalDots; i++) {
                            dotsContainer.append("<li class='dot'>&bull;</li>");
                        }

                        // Add the "active-dot" class to the first dot by default
                        dotsContainer.find(".dot").first().addClass("active-dot");

                        $(".arrow-next").click(function() {
                            slideIndex = (slideIndex + 1) % totalDots;
                            updateSlider();
                        });

                        $(".arrow-prev").click(function() {
                            slideIndex = (slideIndex - 1 + totalDots) % totalDots;
                            updateSlider();
                        });

                        $(".dot").click(function() {
                            slideIndex = $(this).index();
                            updateSlider();
                        });

                        function updateSlider() {
                            var translateValue = slideIndex * slideWidth * slidesPerPage;
                            $(".slides-container").css("transform", "translateX(" + -translateValue + "px)");
                            $(".dot").removeClass("active-dot");
                            $(".dot").eq(slideIndex).addClass("active-dot");
                        }
                        // Detect the current language and set direction accordingly
                        var currentLanguage = LaravelLocalization.getCurrentLocaleName();
                        if (currentLanguage == 'Arabic') {
                            $(".slides-container").css("direction", "ltr"); // Change direction to left-to-right
                        } else {
                            $(".slides-container").css("direction", "ltr"); // Default to left-to-right for other languages
                        }
                    };

                    $(document).ready(main);
                </script>


                <!--<div class="slider-nav">-->
                <!--  <div class="arrow-prev">&lt;</div>-->
                <!--    <ul class="slider-dots">-->

                <!--    </ul>-->
                <!-- <div class="arrow-next">&gt;</div>-->
                <!--</div>-->



                <div id="subcategory-container" class="subcategories">

                    <!-- Subcategory data will be dynamically loaded here -->
                </div>

                <div id="childcategory-container" class="child-categories">
                    <!-- Child category data will be dynamically loaded here -->
                </div>

                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                <script>
                    $(document).ready(function() {
                        var screenWidth = $(window).width();




                        function loadSubcategories(categoryID) {
                            console.log(categoryID);
                            var url = '/subcategories/' + categoryID + '/' + screenWidth;

                            console.log(url); // Log the URL
                            window.location.href = url;

                        }

                        function loadChildCategories(subcategoryID, categoryID) {
                            $.ajax({
                                url: '/childcategories/' + subcategoryID,
                                method: 'GET',
                                success: function(response) {
                                    $('#childcategory-container').empty(); // Clear existing content

                                    if (response.data.length === 0) {
                                        redirectToCategory2(categoryID, subcategoryID);
                                    } else {
                                        response.data.forEach(function(child) {
                                            var childHtml =
                                                '<div class="child-item" ' +
                                                'data-category-id="' + categoryID + '" ' +
                                                'data-subcategory-id="' + subcategoryID + '" ' +
                                                'data-childcategory-id="' + child.id + '">' +
                                                '<img src="' + child.photo + '" alt="' + child.name + '">' +
                                                '<h4>' + child.name + '</h4>' +

                                                '</div>';

                                            $('#childcategory-container').append(childHtml);
                                        });
                                    }
                                },
                                error: function(xhr, status, error) {
                                    console.error(error);
                                }
                            });
                        }


                        function redirectToCategory2(categoryID, subcategoryID, childCategoryID = null) {


                            var requestData = {
                                category_id: categoryID,
                                subcategory_id: subcategoryID
                            };

                            if (childCategoryID !== null) {
                                requestData.child_category_id = childCategoryID;
                            }

                            var url = '/Category2?' + $.param(requestData); // Construct the URL

                            console.log(url); // Log the URL
                            window.location.href = url;
                        }



                        $('.category-link').on('click', function(event) {
                            event.preventDefault();
                            var categoryID = $(this).data('category-id');
                            var subcategoryID = $(this).data('subcategory_id');
                            console.log(categoryID, 'categoryID', subcategoryID);
                            loadSubcategories(categoryID);
                            $('#childcategory-container').empty(); // Clear child category content on category click
                        });

                        $('#subcategory-container').on('click', '.subcategory-item', function() {
                            var subcategoryID = $(this).data('subcategory-id');
                            loadChildCategories(subcategoryID);
                        });

                        $('#childcategory-container').on('click', '.child-item', function() {
                            var categoryID = $(this).data('category-id');
                            var subcategoryID = $(this).data('subcategory-id');
                            var childCategoryID = $(this).data('childcategory-id');
                            redirectToCategory2(categoryID, subcategoryID, childCategoryID);
                        });
                    });
                </script>



            </section>
        @endif




        <section class="product-tabs  wow fadeIn animated">
            <br>
            <div class="container">
                <div class="tab-header">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        @if ($featuredproducts != [])
                            <li class="nav-item mt-2" role="presentation">
                                <button class="nav-link active link" id="nav-tab-one" data-bs-toggle="tab"
                                    data-bs-target="#tab-one" type="button" role="tab" aria-controls="tab-one"
                                    aria-selected="true">{{ trans('front.F020') }}</button>
                            </li>
                        @endif
                        @if ($trendingproducts != [])
                            <li class="nav-item mt-2" role="presentation">
                                <button class="nav-link link" id="nav-tab-two" data-bs-toggle="tab"
                                    data-bs-target="#tab-two" type="button" role="tab" aria-controls="tab-two"
                                    aria-selected="false">{{ trans('front.F021') }}</button>
                            </li>
                        @endif
                        @if ($latest_products != [])
                            <li class="nav-item mt-2" role="presentation">
                                <button class="nav-link link" id="nav-tab-three" data-bs-toggle="tab"
                                    data-bs-target="#tab-three" type="button" role="tab" aria-controls="tab-three"
                                    aria-selected="false">{{ trans('front.F022') }}</button>
                            </li>
                        @endif
                        {{-- @if ($discount_products != [])
                            <li class="nav-item mt-2 link" role="presentation">
                                <button class="link nav-link" id="nav-tab-four" data-bs-toggle="tab"
                                    data-bs-target="#tab-four" type="button" role="tab" aria-controls="tab-four"
                                    aria-selected="false">{{ trans('front.F165') }}</button>
                            </li>
                        @endif --}}
                        @if ($top_products2 != [])
                            <li class="nav-item mt-2" role="presentation">
                                <button class="nav-link link" id="nav-tab-five" data-bs-toggle="tab"
                                    data-bs-target="#tab-five" type="button" role="tab" aria-controls="tab-five"
                                    aria-selected="false">{{ trans('front.F212') }}</button>
                            </li>
                        @endif
                        @if ($big_products2 != [])
                            <li class="nav-item mt-2" role="presentation">
                                <button class="nav-link link" id="nav-tab-six" data-bs-toggle="tab"
                                    data-bs-target="#tab-six" type="button" role="tab" aria-controls="tab-six"
                                    aria-selected="false">{{ trans('front.F211') }}</button>
                            </li>
                        @endif
                    </ul>
                    {{-- <a href="#" class="view-more d-none d-md-flex">View More<i
                            class="fi-rs-angle-double-small-right"></i></a> --}}
                </div>
                <!--End nav-tabs-->
                <div class="tab-content wow fadeIn animated" id="myTabContent">
                    <div class="tab-pane fade  show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                        <div class="row product-grid-4">
                            @foreach ($featuredproducts as $key => $item)
                                <div class="col-lg-3 col-md-4 col-6 col-sm-6">
                                    <div class="product-cart-wrap mb-30 ">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('product.show', $item->name) }}">
                                                    <div class="test">
                                                        <img class="default-img"
                                                            src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                            alt="{{ $item->name }}" loading="lazy">

                                                    </div>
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
                                                        href="{{ route('product.show', $item->name) }}">{{ Str::limit($item->name_ar, 15) }}</a>
                                                @else
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ Str::limit($item->name, 15) }}</a>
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
                                            @if (Auth::guard('web')->check())
                                                <div class="form-group mt-2">
                                                    <form action="{{ route('cart.store') }}" method="POST">
                                                        {{ csrf_field() }}
                                                        <input type="hidden" name="product_id"
                                                            value="{{ $item->id }}">
                                                        <input type="hidden" name="price"
                                                            value="{{ $item->price }}">
                                                        <input type="hidden" name="quantity" value="1">
                                                        <input type="hidden" name="type" value="showProd">
                                                        <button type="submit" class="btn btn-fill-out hover-up tttt"
                                                            style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                            name="buy_now">{{ trans('front.F192') }}</button>
                                                    </form>
                                                </div>
                                            @else
                                                <div class="form-group mt-2">
                                                    <form action="{{ route('cart.quest.store') }}" method="POST">
                                                        {{ csrf_field() }}
                                                        <input type="hidden" name="product_id"
                                                            value="{{ $item->id }}">
                                                        <input type="hidden" name="price"
                                                            value="{{ $item->price }}">
                                                        <input type="hidden" name="quantity" value="1">
                                                        <input type="hidden" name="type" value="buy_now">
                                                        <button type="submit" class="btn btn-fill-out hover-up tttt"
                                                            style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                            name="buy_now">{{ trans('front.F192') }}</button>
                                                    </form>
                                                </div>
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
                                <div class="col-lg-3 col-md-4 col-6 col-sm-6">
                                    <div class="product-cart-wrap mb-30">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('product.show', $item->name) }}">
                                                    <div class="test">
                                                        <img class="default-img"
                                                            src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                            alt="{{ $item->name }}" loading="lazy">

                                                    </div>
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
                                                        href="{{ route('product.show', $item->name) }}">{{ Str::limit($item->name_ar, 30) }}</a>
                                                @else
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ Str::limit($item->name, 30) }}</a>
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

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $item->id }}">
                                                    <input type="hidden" name="price" value="{{ $item->price }}">
                                                    <input type="hidden" name="quantity" value="1">

                                                    <div class="product-action-1 show">
                                                        <button aria-label="{{ trans('front.F116') }}"
                                                            class="action-btn hover-up"><i
                                                                class="fi-rs-shopping-bag-add"></i></button>
                                                    </div>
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
                                                        <input type="hidden" name="type" value="showProd">
                                                        <button type="submit" class="btn btn-fill-out hover-up tttt"
                                                            style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                            name="buy_now">{{ trans('front.F192') }}</button>
                                                    </form>
                                                </div>
                                            @else
                                                <div class="form-group mt-2">
                                                    <form action="{{ route('cart.quest.store') }}" method="POST">
                                                        {{ csrf_field() }}
                                                        <input type="hidden" name="product_id"
                                                            value="{{ $item->id }}">
                                                        <input type="hidden" name="price"
                                                            value="{{ $item->price }}">
                                                        <input type="hidden" name="quantity" value="1">
                                                        <input type="hidden" name="type" value="buy_now">
                                                        <button type="submit" class="btn btn-fill-out hover-up tttt"
                                                            style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                            name="buy_now">{{ trans('front.F192') }}</button>
                                                    </form>
                                                </div>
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
                                <div class="col-lg-3 col-md-4 col-6 col-sm-6">
                                    <div class="product-cart-wrap mb-30">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('product.show', $item->name) }}">
                                                    <div class="test">
                                                        <img class="default-img"
                                                            src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                            alt="{{ $item->name }}" loading="lazy">

                                                    </div>
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                {{-- <a aria-label="Quick view" class="action-btn hover-up"
                                                data-bs-toggle="modal" data-bs-target="#quickViewModal"><i
                                                    class="fi-rs-eye"></i></a> --}}
                                                <form action="{{ route('wishlist.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $item->id }}">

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
                                                        href="{{ route('product.show', $item->name) }}">{{ Str::limit($item->name_ar, 30) }}</a>
                                                @else
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ Str::limit($item->name, 30) }}</a>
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

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $item->id }}">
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

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $item->id }}">
                                                    <input type="hidden" name="price" value="{{ $item->price }}">
                                                    <input type="hidden" name="quantity" value="1">

                                                    <div class="product-action-1 show">
                                                        <button aria-label="{{ trans('front.F116') }}"
                                                            class="action-btn hover-up"><i
                                                                class="fi-rs-shopping-bag-add"></i></button>
                                                    </div>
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
                                                        <input type="hidden" name="type" value="showProd">
                                                        <button type="submit" class="btn btn-fill-out hover-up tttt"
                                                            style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                            name="buy_now">{{ trans('front.F192') }}</button>
                                                    </form>
                                                </div>
                                            @else
                                                <div class="form-group mt-2">
                                                    <form action="{{ route('cart.quest.store') }}" method="POST">
                                                        {{ csrf_field() }}
                                                        <input type="hidden" name="product_id"
                                                            value="{{ $item->id }}">
                                                        <input type="hidden" name="price"
                                                            value="{{ $item->price }}">
                                                        <input type="hidden" name="quantity" value="1">
                                                        <input type="hidden" name="type" value="buy_now">
                                                        <button type="submit" class="btn btn-fill-out hover-up tttt"
                                                            style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                            name="buy_now">{{ trans('front.F192') }}</button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="tab-pane fade " id="tab-four" role="tabpanel" aria-labelledby="tab-four">
                        <div class="row product-grid-4">
                            @foreach ($discount_products as $key => $item)
                                <div class="col-lg-3 col-md-4 col-6 col-sm-6">
                                    <div class="product-cart-wrap mb-30">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('product.show', $item->name) }}">
                                                    <div class="test">
                                                        <img class="default-img"
                                                            src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                            alt="{{ $item->name }}" loading="lazy">
                                                    </div>
                                                </a>
                                            </div>

                                            <div class="product-action-1">
                                                {{-- <a aria-label="Quick view" class="action-btn hover-up"
                                                data-bs-toggle="modal" data-bs-target="#quickViewModal"><i
                                                    class="fi-rs-eye"></i></a> --}}
                                                <form action="{{ route('wishlist.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $item->id }}">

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
                                                        href="{{ route('product.show', $item->name) }}">{{ Str::limit($item->name_ar, 30) }}</a>
                                                @else
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ Str::limit($item->name, 30) }}</a>
                                                @endif
                                            </h2>
                                            <div class="rating-result" title="90%">
                                                <span>
                                                    <span>{{ round($item->percent_discount, 0) }} %</span>
                                                </span>
                                            </div>
                                            <div class="product-price">
                                                <span>{{ $item->price }} {{ trans('front.F023') }} </span>
                                                <span class="old-price"> {{ $item->previous_price }}
                                                    {{ trans('front.F023') }} </span>
                                            </div>
                                            @php

                                                $currentDateText = date('Y-m-d H:i:s');
                                                $targetDateText = $item->discount_date;
                                                $targetDate = \Carbon\Carbon::parse($targetDateText);
                                                $interval = $targetDate->diff($currentDateText);
                                                $hoursDifference = $interval->h + $interval->days * 24;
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

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $item->id }}">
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

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $item->id }}">
                                                    <input type="hidden" name="price" value="{{ $item->price }}">
                                                    <input type="hidden" name="quantity" value="1">

                                                    <div class="product-action-1 show">
                                                        <button aria-label="{{ trans('front.F116') }}"
                                                            class="action-btn hover-up"><i
                                                                class="fi-rs-shopping-bag-add"></i></button>
                                                    </div>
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
                                                        <input type="hidden" name="type" value="showProd">
                                                        <button type="submit" class="btn btn-fill-out hover-up"
                                                            style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                            name="buy_now">{{ trans('front.F192') }}</button>
                                                    </form>
                                                </div>
                                            @else
                                                <div class="form-group mt-2">
                                                    <form action="{{ route('cart.quest.store') }}" method="POST">
                                                        {{ csrf_field() }}
                                                        <input type="hidden" name="product_id"
                                                            value="{{ $item->id }}">
                                                        <input type="hidden" name="price"
                                                            value="{{ $item->price }}">
                                                        <input type="hidden" name="quantity" value="1">
                                                        <input type="hidden" name="type" value="buy_now">
                                                        <button type="submit" class="btn btn-fill-out hover-up"
                                                            style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                            name="buy_now">{{ trans('front.F192') }}</button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!--End product-grid-4-->
                    </div>

                    <div class="tab-pane fade " id="tab-five" role="tabpanel" aria-labelledby="tab-five">
                        <div class="row product-grid-4">
                            @foreach ($top_products2 as $key => $item)
                                <div class="col-lg-3 col-md-4 col-6 col-sm-6">
                                    <div class="product-cart-wrap mb-30">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('product.show', $item->name) }}">
                                                    <div class="test">
                                                        <img class="default-img"
                                                            src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                            alt="{{ $item->name }}" loading="lazy">

                                                    </div>
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                {{-- <a aria-label="Quick view" class="action-btn hover-up"
                                                data-bs-toggle="modal" data-bs-target="#quickViewModal"><i
                                                    class="fi-rs-eye"></i></a> --}}
                                                <form action="{{ route('wishlist.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $item->id }}">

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
                                                        href="{{ route('product.show', $item->name) }}">{{ Str::limit($item->name_ar, 30) }}</a>
                                                @else
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ Str::limit($item->name, 30) }}</a>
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

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $item->id }}">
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

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $item->id }}">
                                                    <input type="hidden" name="price" value="{{ $item->price }}">
                                                    <input type="hidden" name="quantity" value="1">

                                                    <div class="product-action-1 show">
                                                        <button aria-label="{{ trans('front.F116') }}"
                                                            class="action-btn hover-up"><i
                                                                class="fi-rs-shopping-bag-add"></i></button>
                                                    </div>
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
                                                        <input type="hidden" name="type" value="showProd">
                                                        <button type="submit" class="btn btn-fill-out hover-up"
                                                            style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                            name="buy_now">{{ trans('front.F192') }}</button>
                                                    </form>
                                                </div>
                                            @else
                                                <div class="form-group mt-2">
                                                    <form action="{{ route('cart.quest.store') }}" method="POST">
                                                        {{ csrf_field() }}
                                                        <input type="hidden" name="product_id"
                                                            value="{{ $item->id }}">
                                                        <input type="hidden" name="price"
                                                            value="{{ $item->price }}">
                                                        <input type="hidden" name="quantity" value="1">
                                                        <input type="hidden" name="type" value="buy_now">
                                                        <button type="submit" class="btn btn-fill-out hover-up"
                                                            style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                            name="buy_now">{{ trans('front.F192') }}</button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!--End product-grid-4-->
                    </div>

                    <div class="tab-pane fade " id="tab-six" role="tabpanel" aria-labelledby="tab-six">
                        <div class="row product-grid-4">
                            @foreach ($big_products2 as $key => $item)
                                <div class="col-lg-3 col-md-4 col-6 col-sm-6">
                                    <div class="product-cart-wrap mb-30">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('product.show', $item->name) }}">
                                                    <div class="test">
                                                        <img class="default-img"
                                                            src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                            alt="{{ $item->name }}" loading="lazy">

                                                    </div>
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                {{-- <a aria-label="Quick view" class="action-btn hover-up"
                                                data-bs-toggle="modal" data-bs-target="#quickViewModal"><i
                                                    class="fi-rs-eye"></i></a> --}}
                                                <form action="{{ route('wishlist.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $item->id }}">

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
                                                        href="{{ route('product.show', $item->name) }}">{{ Str::limit($item->name_ar, 30) }}</a>
                                                @else
                                                    <a
                                                        href="{{ route('product.show', $item->name) }}">{{ Str::limit($item->name, 30) }}</a>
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

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $item->id }}">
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

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $item->id }}">
                                                    <input type="hidden" name="price" value="{{ $item->price }}">
                                                    <input type="hidden" name="quantity" value="1">

                                                    <div class="product-action-1 show">
                                                        <button aria-label="{{ trans('front.F116') }}"
                                                            class="action-btn hover-up"><i
                                                                class="fi-rs-shopping-bag-add"></i></button>
                                                    </div>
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
                                                        <input type="hidden" name="type" value="showProd">
                                                        <button type="submit" class="btn btn-fill-out hover-up"
                                                            style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                            name="buy_now">{{ trans('front.F192') }}</button>
                                                    </form>
                                                </div>
                                            @else
                                                <div class="form-group mt-2">
                                                    <form action="{{ route('cart.quest.store') }}" method="POST">
                                                        {{ csrf_field() }}
                                                        <input type="hidden" name="product_id"
                                                            value="{{ $item->id }}">
                                                        <input type="hidden" name="price"
                                                            value="{{ $item->price }}">
                                                        <input type="hidden" name="quantity" value="1">
                                                        <input type="hidden" name="type" value="buy_now">
                                                        <button type="submit" class="btn btn-fill-out hover-up"
                                                            style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                            name="buy_now">{{ trans('front.F192') }}</button>
                                                    </form>
                                                </div>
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

        @if ($banner != null)
            <section class="col-12  d-sm-block d-md-none d-lg-none">
                <div class="banner-img banner-1 wow fadeIn  animated home-3" style="max-height:200px !important">
                    <img class="border-radius-10" src="{{ asset('assets/front//imgs/banner/banner-5.webp') }}"
                        alt="category name">
                    <div class="banner-text text-center banner-top" style="margin-top: 10% !important">
                        <h3 class="fw-600 mb-20"> {{ trans('front.F153') }}</h3>

                        <h4 class="mb-15 mt-40 text-brand">{{ trans('front.F154') }} </h4>


                    </div>
                </div>
            </section>

            <section class="banner-2 section-padding pb-0 text-center  d-md-block d-lg-block">
                <div class="container">
                    <div class="banner-img banner-big wow fadeIn animated f-none">
                        @if (isset($banner))
                            <img src="{{ asset('assets/images/middle_image/' . $banner->photo) }}" alt="Bannser En"
                                loading="lazy">
                        @endif
                        <!--@if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
    -->
                        <!--      <img src="{{ asset('assets/front/imgs/banner/BannerA2.png') }}" alt="Bannser Ar" loading="lazy">-->
                    <!--  @else-->
                        <!--      <img src="{{ asset('assets/front/imgs/banner/bannerE1.png') }}" alt="Banner En" loading="lazy">-->
                        <!--
    @endif-->

                        <!--<div class="banner-text banner-md-request" style="right: 20%;">-->

                        <!--        <h4 class="mb-15 mt-40 text-brand">{{ trans('front.F154') }} </h4>-->

                        <!--    <h3 class="fw-600 mb-20"> {{ trans('front.F153') }}</h3>-->

                        <!--</div>-->

                    </div>
                </div>
            </section>
        @endif
        </section>



        <section class="banners mb-20">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="banner-img wow fadeIn animated">
                            <img src="{{ asset('assets/front/imgs/banner/banner-1.png') }}" alt="">
                            <div class="banner-text text-center banner-bottom">
                                <div class="row ml-4 mt-6">
                                    <div class="col-6 ">
                                        <div class="ml-20 mt-10">

                                            <h4>{{ trans('front.F131') }}</h4>
                                            <a href="{{ route('category.show', 'Electronics') }}">{{ trans('front.F033') }}
                                                <i class="fi-rs-arrow-right"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <img class="cat_img"
                                            src="{{ asset('assets/front/imgs/banner/Electronic.webp') }}" alt=""
                                            loading="lazy"
                                            style="max-width: 130% !important;padding-right:6px !important">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="banner-img wow fadeIn animated">
                            <img src="{{ asset('assets/front/imgs/banner/banner-1.png') }}" alt="">
                            <div class="banner-text text-center banner-bottom">
                                <div class="row mt-4 ml-4">
                                    <div class="col-6">
                                        <div class="ml-20 mt-10">

                                            <h4>{{ trans('front.F132') }}</h4>
                                            <a href="{{ route('category.show', 'Fashion') }}">{{ trans('front.F033') }}
                                                <i class="fi-rs-arrow-right"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <img class="cat_img" src="{{ asset('assets/front/imgs/banner/Fashion.webp') }}"
                                            alt="" style="margin-left: 20px;padding-bottom: 4px !important"
                                            loading="lazy">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="banner-img wow fadeIn animated">
                            <img src="{{ asset('assets/front/imgs/banner/banner-1.png') }}" alt="">
                            <div class="banner-text text-center banner-bottom">
                                <div class="row mt-4 ml-4">
                                    <div class="col-6">
                                        <div class="ml-20 mt-10">
                                            <h4>{{ trans('front.F133') }}</h4>
                                            <a href="{{ route('category.show', 'Home & Kitchen') }}">{{ trans('front.F033') }}
                                                <i class="fi-rs-arrow-right"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <img class="cat_img" src="{{ asset('assets/front/imgs/banner/Home.webp') }}"
                                            alt="" style="max-width: 130% !important;margin-right: 4px !important"
                                            loading="lazy">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </section>

        {{-- @if ($bestproducts != [])
            <section class="bg-grey-9 section-padding">
                <div class="container pt-15 pb-25">
                    <div class="heading-tab d-flex">
                        <div class="heading-tab-left wow fadeIn animated link">
                            <h3 class="section-title mb-20">
                                <span> {{ trans('front.F031') }} {{ trans('front.F030') }}</span>
                            </h3>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 tt">
                            <div class="tab-content wow fadeIn animated" id="myTabContent-1">
                                <div class="tab-pane  fade show active" id="tab-one-1" role="tabpanel"
                                    aria-labelledby="tab-one-1">
                                    <div class="carausel-4-columns-cover arrow-center position-relative">
                                        <div class="slider-arrow slider-arrow-2 carausel-4-columns-arrow"
                                            id="carausel-4-columns-arrows"></div>
                                        <div class="carausel-4-columns carausel-arrow-center" id="carausel-4-columns">
                                            @foreach ($bestproducts as $item)
                                                <div class="product-cart-wrap product-height">
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="{{ route('product.show', $item->name) }}">
                                                                <div class="test">
                                                                    <img class="default-img"
                                                                        src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                                        alt="{{ $item->name }}">

                                                                </div>
                                                            </a>
                                                        </div>
                                                        <div class="product-action-1">
                                                            <<form action="{{ route('wishlist.store') }}"
                                                                method="POST">
                                                                {{ csrf_field() }}

                                                                <input type="hidden" name="product_id"
                                                                    value="{{ $item->id }}">

                                                                <button aria-label="{{ trans('front.F117') }}"
                                                                    class="action-btn hover-up"><i
                                                                        class="fi-rs-heart"></i></button>
                                                                </form>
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
                                                                <span>70%</span>
                                                            </span>
                                                        </div>
                                                        <div class="product-price">
                                                            <span>{{ $item->price }} {{ trans('front.F023') }}</span>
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
                                                            <form action="{{ route('cart.quest.store') }}"
                                                                method="POST">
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
                                                        @if (Auth::guard('web')->check())
                                                            <div class="form-group mt-2">
                                                                <form action="{{ route('cart.store') }}" method="POST">
                                                                    {{ csrf_field() }}
                                                                    <input type="hidden" name="product_id"
                                                                        value="{{ $item->id }}">
                                                                    <input type="hidden" name="price"
                                                                        value="{{ $item->price }}">
                                                                    <input type="hidden" name="quantity" value="1">
                                                                    <input type="hidden" name="type"
                                                                        value="showProd">
                                                                    <button type="submit"
                                                                        class="btn btn-fill-out hover-up"
                                                                        style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                                        name="buy_now">{{ trans('front.F192') }}</button>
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
                                                                    <button type="submit"
                                                                        class="btn btn-fill-out hover-up"
                                                                        style="width: 60% !important ;margin-left:10px ; margin-right:10px;padding:8px !important"
                                                                        name="buy_now">{{ trans('front.F192') }}</button>
                                                                </form>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif --}}

        @if ($siteFeatures != null)
            <section class="featured section-padding">
                <div class="container">
                    <div class="row">
                        @foreach ($siteFeatures as $siteFeature)
                            <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                                @if ($siteFeature->photo && $siteFeature->name)
                                    <div class="banner-features wow fadeIn animated hover-up animated">
                                        <img src="{{ asset('assets/images/site_feature/' . $siteFeature->photo) }}"
                                            alt="{{ $siteFeature->name }}" loading="lazy">
                                        <h4 class="bg-3">{{ $siteFeature->name }}</h4>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </main>
@endsection

@section('script')
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            // ... Your existing code ...

            // Add event listener to slider elements
            $('.single-hero-slider').on('click', function() {
                // Find the index of the clicked slider
                var index = $(this).index();

                // Get the corresponding slide object
                var slide = {!! json_encode($slides) !!}[index];

                // Check if the slide has a link property
                if (slide && slide.link) {
                    // Redirect to the link when the slider is clicked
                    window.location.href = slide.link;
                }
            });

            // ... Your existing code ...
        });


        console.log('Before DOMContentLoaded event');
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


    <script type="module">
        import {
            initializeApp
        } from "https://www.gstatic.com/firebasejs/10.1.0/firebase-app.js";
        import {
            getAnalytics
        } from "https://www.gstatic.com/firebasejs/10.1.0/firebase-analytics.js";
        import {
            getMessaging,
            onMessage,
            getToken
        } from "https://www.gstatic.com/firebasejs/10.1.0/firebase-messaging.js";

        const firebaseConfig = {
            apiKey: "AIzaSyApvzb_1Qf14VMe7h0S6L09ARynoM9ACbY",
            authDomain: "marhabauae-3102f.firebaseapp.com",
            projectId: "marhabauae-3102f",
            storageBucket: "marhabauae-3102f.appspot.com",
            messagingSenderId: "445780512728",
            appId: "1:445780512728:web:851baa61e877988a412cad",
            measurementId: "G-8FDZ4NPP94"
        };
        var path = "{{ route('save-token') }}";

        var pathSend = "{{ route('send-test') }}";

        // Initialize Firebase
        const app = initializeApp(firebaseConfig);
        const analytics = getAnalytics(app);
        const messaging = getMessaging(app);

        console.log(messaging);


        function initFirebaseMessagingRegistration() {
            Notification
                .requestPermission()
                .then(function() {
                    console.log(getToken({
                        vapidKey: "BL8ZRJRU_6TqKFzPLg4DWssjyQycP2gkf_gt1yXAMpMMMYExD4-lyK5OemVlKi7zrkXWOAxLhSglLOm7cFRT3ns"
                    }));
                    return getToken(messaging, {
                        vapidKey: "BL8ZRJRU_6TqKFzPLg4DWssjyQycP2gkf_gt1yXAMpMMMYExD4-lyK5OemVlKi7zrkXWOAxLhSglLOm7cFRT3ns"
                    });
                })
                .then(function(token) {
                    console.log(token);

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        url: path,
                        method: 'POST',
                        data: {
                            token: token
                        },
                        async: false,
                        success: function(response) {
                            alert('Token saved successfully.');
                        },
                        error: function(err) {
                            console.log('User Chat Token Error01' + err);
                        },
                    });


                }).catch(function(err) {
                    console.log('User Chat Token Error' + err);
                });
        }

        onMessage(messaging, (payload) => {
            console.log('test from here');
            const noteTitle = payload.notification.title;
            const noteOptions = {
                body: payload.notification.body,
                icon: payload.notification.icon,
            };
            new Notification(noteTitle, noteOptions);
        });
        new Notification(noteTitle, noteOptions);


        const body = document.querySelector('body');
        body.onload = initFirebaseMessagingRegistration;
    </script>
@endsection
