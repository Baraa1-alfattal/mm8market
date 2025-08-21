@extends('layouts.front')
@section('content')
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

        }

        .twitter-typeahead {
            width: 100% !important;
        }

        .product-img.product-img-zoom {
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .product-img.product-img-zoom .test {
            position: relative;
            width: 100%;
            padding-bottom: 100%;
            /* Maintain a 1:1 aspect ratio, adjust as needed */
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
            background-color: #551e19 !important;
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
            color: #fff !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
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

        @media (min-width: 360px) and (max-width: 768px) {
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


    <div class="categories">
        <div class="slider">
            <div class="slides-container">
                <!-- Category links -->
                @foreach ($childcategories as $key => $category)
                    <div class="slide">
                        <div class="category-item" data-category-id="{{ $categoryID }}"
                            data-subcategory-id="{{ $category->id }}">
                            <div class="banner-features wow fadeIn animated hover-up animated" style="position: relative">
                                {{-- Display number of products in the category --}}
                                <div
                                    style='width: 25px;height: 25px;border-radius: 50%;background-color: {{ $gs->copyright_color }};position: absolute;right: 2%;top: 2%;'>
                                    <p style='color: #fff'>{{ $category->products->count() }}</p>
                                </div>
                                <div class="slider-img">
                                    <img src="{{ asset('assets/images/childcategories/' . $category->photo) }}"
                                        alt="{{ $category->name }}" loading="lazy">
                                </div>
                                @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                    <button aria-label="{{ trans('front.F116') }}" class="slider-responsive"
                                        style="background-color:{{ $gs->copyright_color }} !important;border:none;padding:0"
                                        name="buy_now" onclick="buycategories{{ $key }}()">
                                        <h4 class="test-h4" id="buttonTexth4{{ $key }}"
                                            style="background-color:#551e19 !important; color:#fff !important; white-space: nowrap; 
                                    overflow: hidden; text-overflow: ellipsis;">
                                            {{ $category->name_ar }}
                                        </h4>
                                    </button>
                                @else
                                    <button aria-label="{{ trans('front.F116') }}" class="slider-responsive"
                                        style="background-color:{{ $gs->copyright_color }} !important;border:none;padding:0"
                                        name="buy_now" onclick="buycategories{{ $key }}()">
                                        <h4 class="test-h4" id="buttonTexth4{{ $key }}"
                                            style="background-color:#551e19 !important; color:#fff !important; white-space: nowrap; 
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
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    </div>

    <div id="childcategory-container" class="child-categories">
        <!-- Child category data will be dynamically loaded here -->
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


    <div class="slider-nav">
        <!--  <div class="arrow-prev">&lt;</div>-->
        <ul class="slider-dots">

        </ul>
        <!-- <div class="arrow-next">&gt;</div>-->
    </div>



    <!-- Your JavaScript/jQuery code -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script> <!-- Slick slider library -->
    <script>
        $(document).ready(function() {
            var categoryID = '{{ $categoryID }}';
            var subcategoryID = '{{ $subcategory_id }}';

            // Function to load child categories via AJAX
            function loadChildCategories(childcategoryID) {
                // Perform an AJAX request to fetch child categories
                $.ajax({
                    url: '/showchildcategories/' + childcategoryID, // Replace with your route URL
                    method: 'GET',
                    success: function(response) {
                        // Process the response - render the child categories or perform actions
                        console.log(response); // Example: Log the response for testing
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }

            // Subcategory item click handling
            $('.category-item').on('click', function() {
                var childcategoryID = $(this).data('subcategory-id');
                loadChildCategories(childcategoryID);

                // Redirect to Category2 after loading child categories (assuming this is intended)
                redirectToCategory2(categoryID, subcategoryID, childcategoryID);
            });

            // Redirect function based on category, subcategory, and child category IDs
            function redirectToCategory2(categoryID, subcategoryID, childCategoryID = null) {
                var requestData = {
                    category_id: categoryID,
                    subcategory_id: subcategoryID
                };

                if (childCategoryID !== null) {
                    requestData.child_category_id = childCategoryID;
                }

                var url = '/Category2?' + $.param(requestData);

                console.log(url); // Log the URL
                window.location.href = url;
            }
        });
    </script>
@endsection
