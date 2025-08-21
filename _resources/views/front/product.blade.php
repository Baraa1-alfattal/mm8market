@extends('layouts.front')


@section('style')
    <style>
        .custom-cursor {
            cursor: not-allowed;
        }
        .twitter-typeahead {
            width: 100% !important;
        }
        .deposit-details {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 5px;
}

.deposit-message, .deposit-price {
    margin-right: 10px;
    background-color: #f5f5f5;
    padding: 5px;
    border-radius: 5px;
    color: #333;
}

.deposit-price {
    color: #ff6600; /* Example color for price */
    font-weight: bold;
}

        @media only screen and (max-width: 480px) {
            .search-container{
                margin-top:-2px !important
            }
        }
        
        #full-stars-example-two {

            /* use display:inline-flex to prevent whitespace issues. alternatively, you can put all the children of .rating-group on a single line */
            .rating-group {
                display: inline-flex;
            }

            /* make hover effect work properly in IE */
            .rating__icon {
                pointer-events: none;
            }

            /* hide radio inputs */
            .rating__input {
                position: absolute !important;
                left: -9999px !important;
            }

            /* hide 'none' input from screenreaders */
            .rating__input--none {
                display: none
            }

            /* set icon padding and size */
            .rating__label {
                cursor: pointer;
                padding: 0 0.1em;
                font-size: 2rem;
            }

            /* set default star color */
            .rating__icon--star {
                color: orange;
            }

            /* if any input is checked, make its following siblings grey */
            .rating__input:checked~.rating__label .rating__icon--star {
                color: #ddd;
            }

            /* make all stars orange on rating group hover */
            .rating-group:hover .rating__label .rating__icon--star {
                color: orange;
            }

            /* make hovered input's following siblings grey on hover */
            .rating__input:hover~.rating__label .rating__icon--star {
                color: #ddd;
            }
        }

    </style>
@endsection
@section('content')
    <div class="container search-container mb-5 mt-0">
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
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="#" rel="nofollow">{{ trans('front.F094') }}</a>
                    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                        <span></span> {{ $productDetails->category->name_ar }}
                        <span></span> {{ $productDetails->name_ar }}
                    @else
                        <span></span> {{ $productDetails->category->name }}
                        <span></span> {{ $productDetails->name }}
                    @endif
                </div>
            </div>
        </div>
        
        <section class="mt-50 mb-50">
            <div class="container">
                @if (session('success'))
                    @if (session('type') == 'cart')
                        <div class="alert alert-info">{{ session('success') }} <a href="{{ route('checkout.show') }}">
                                {{ session('msgRoute') }}</a></div>
                    @else
                        <div class="alert alert-info">{{ session('success') }}</div>
                    @endif
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                <div class="row">
                    <div class="col-lg-12">
                        <div class="product-detail accordion-detail" @if (app()->getLocale() === 'ar') dir="rtl" @endif>
                            <div class="row mb-50">
                                <div class="col-lg-5 col-md-4 col-sm-12 col-xs-12">
    <div class="detail-gallery">
        <!-- MAIN SLIDES -->
        <div class="product-image-slider">
            @if(isset($galleries) && !$galleries->isEmpty() )
                @foreach($galleries as $gallery)
                    <figure class="border-radius-10">
                        <!-- Adding an ID to the image tag -->
                        
                        <img id="largeImage" style="min-height: auto; max-width: 100%; height: auto;" src="{{ asset('assets/images/galleries/' . $gallery->photo) }}" alt="product image">
                        
                    </figure>
                @endforeach
            @else
                <figure class="border-radius-10">
                    <!-- Adding an ID to the image tag -->
                    <img id="largeImage" src="{{ asset('assets/images/products/' . $productDetails->photo) }}" alt="product image">
                </figure>
            @endif
        </div>
        <!-- THUMBNAILS -->
    </div>
    <!-- End Gallery -->
</div>
<div class="col-lg-1 col-md-2 col-sm-12 col-xs-12 mb-2">
    <div class="slider-nav-thumbnails">
        @if(isset($galleries) && !$galleries->isEmpty() )
            @foreach($galleries as $gallery)
                <div>
                    <img style="min-height: auto; max-width: 100%; height: auto;" class="p-2 thumbnail-image" src="{{ asset('assets/images/galleries/' . $gallery->photo) }}" alt="product image">
                </div>
            @endforeach
        @else
            <div>
                <img class="thumbnail-image" src="{{ asset('assets/images/products/' . $productDetails->photo) }}" alt="product image">
            </div>
        @endif
    </div>
</div>

                                
                                <div class="col-md-6 col-sm-12 col-xs-12 mt-2">
                                    <div class="detail-info">
                                        <h2 class="title-detail">
                                            @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                {{ $productDetails->name_ar }}
                                            @else
                                                {{ $productDetails->name }}
                                            @endif

                                        </h2>
                                        <div class="product-detail-rating">
                                            <div class="pro-details-brand">


                                            </div>
                                            <div class="product-rate-cover text-end">
                                                <span> {{ trans('front.F115') }} :
                                                    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                        <a
                                                            href="{{ route('category.show', $productDetails->category->name) }}">{{ $productDetails->category->name_ar }}</a>
                                                </span>
                                            @else
                                                <a
                                                    href="{{ route('category.show', $productDetails->category->name) }}">{{ $productDetails->category->name }}</a></span>
                                                @endif

                                            </div>
                                        </div>
                                        <div class="clearfix product-price-cover">
                                            <div class="product-price primary-color float-left">
                                                <ins><span id='price_span' class="text-brand">{{ $productDetails->price }}
                                                        {{ trans('front.F023') }}</span></ins>
                                                <ins><span class="old-price font-md ml-15">
                                                        @if ($productDetails->is_discount)
                                                            {{ $productDetails->previous_price }}
                                                    </span></ins>
                                                @endif
                                                <span class="save-price  font-md color3 ml-15">
                                                    @if ($productDetails->is_discount)
                                                        {{ $productDetails->percent_discount }}%
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                        @if ($productDetails->deposit_price && $productDetails->deposit_message)
    <div class="deposit-info mt-3">
        <div class="deposit-label font-md"><strong>{{trans('front.f20')}}</strong></div>
        <div class="deposit-details">
            <div style="display:flex; flex-direction:column; gap: 15px ">
                <span class="deposit-price label-deposit">{{trans('front.f21')}}</span>
                <span class="deposit-price label-deposit">{{ $productDetails->deposit_price }}</span>
            </div>
            <div style="display:flex; flex-direction:column; gap: 15px ">
                <span class="deposit-price label-deposit">{{trans('front.f22')}}</span>
                <span class="deposit-price label-deposit">{{ $productDetails->deposit_message }}</span>
            </div>
            <!--<span class="deposit-message label-deposit">-->
            <!--    {{ $productDetails->deposit_message }}</span>-->
            <!--<span class="deposit-price label-deposit">Deposit Price: {{ $productDetails->deposit_price }} {{ trans('front.F023') }}</span>-->
        </div>
    </div>
@endif

                                        <div class="bt-1 border-color-1 mt-15 mb-15"></div>
                                        <div class="short-desc mb-30">
                                            @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                <p>{!! $productDetails->details_ar !!}</p>
                                            @else
                                                <p>{!! $productDetails->details !!}</p>
                                            @endif
                                        </div>

                                        <div class="short-desc mb-30">

                                            @foreach ($attr as $key => $item)
                                                    
                                                <p>{{ $key }}</p>
                                                @foreach ($item as $key1 => $option)
                                                    @php
                                                        $class_name = 'btn btn-primary_' . $key1;
                                                    @endphp
                                                    @include('front.attribute_option_template', [
                                                        'options' => $option->name,
                                                        'id' => $option->id,
                                                        'attr' => $key,
                                                        'name' => $key,
                                                        'default' => $option->is_default,
                                                        'class_name' => $class_name,
                                                    ])
                                                   
                                                @endforeach
                                            @endforeach

                                            <div class="product_sort_info font-xs mb-30">

                                                <br>
                                                <ul>
                                                    <!--<li>-->
                                                    <!--    <i class="fi-rs-credit-card mr-5"></i> Cash on Delivery available-->
                                                    <!--</li>-->
                                                    <!--<li>-->
                                                        {{-- <i class="fi-rs-credit-card mr-5"></i> --}}
                                                        {{ $productDetails->is_delivery_option == 0 ? '' : $delivery_option->delivery_option }}
                                                    </li>
                                                </ul>

                                            </div>
                                            
                                            <div id="stockNote" class="text-muted mt-2 stock-note" style="color: red !important;"></div>

                                            <div class="bt-1 border-color-1 mt-30 mb-30"></div>

                                            <div class="detail-extralink">
                                                <div class="product-extra-link2">
                                                    {{-- <form action="{{ route('cart.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $productDetails->id }}">
                                                    <input type="hidden" name="price" id = "price"
                                                        value="{{ $productDetails->price }}">
                                                    <input type="hidden" name="attributes" id = "attributes"
                                                        value="">
                                                    
                                                    
                                                    <button type="submit" class="button button-add-to-cart mt-2">{{trans('front.F116')}}</button>
                                                </form> --}}

                                                    @if (Auth::guard('web')->check())
                                                        <form action="{{ route('cart.store') }}" method="POST">
                                                            {{ csrf_field() }}

                                                            <input type="hidden" name="product_id"
                                                                value="{{ $productDetails->id }}">
                                                            <input type="hidden" name="price" id="price"
                                                                value="{{ $productDetails->price }}">
                                                            <input type="hidden" name="attributes" id="attributes"
                                                                value="">
                                                            <input type="hidden" name="type" value="showProd">
                                                            
                                                            
                                                           <!-- <button type="submit"
                                                                class="button button-add-to-cart mt-2">{{ trans('front.F116') }}</button> -->
                                                        </form>
                                                    @else
                                                        <form action="{{ route('cart.quest.store') }}" method="POST">
                                                            {{ csrf_field() }}

                                                            <input type="hidden" name="product_id"
                                                                value="{{ $productDetails->id }}">
                                                            <input type="hidden" name="price" id="price"
                                                                value="{{ $productDetails->price }}">
                                                            <input type="hidden" name="attributes" id="attributes"
                                                                value="">
                                                            <input type="hidden" name="type" value="showProd">
                                                            
                                                            
                                                            <!-- <button type="submit"
                                                                class="button button-add-to-cart mt-2">{{ trans('front.F116') }}</button> -->
                                                        </form>
                                                    @endif
                                                </div>


                                                <div class="product-extra-link2">


                                                    <form action="{{ route('wishlist.store') }}" method="POST">
                                                        {{ csrf_field() }}

                                                        <input type="hidden" name="product_id" id="product_id"
                                                            value="{{ $productDetails->id }}">
                                                    
                                                        <button type="submit"
                                                            class="button button-add-to-cart mt-2">{{ trans('front.F117') }}</button>
                                                    </form>

                                                </div>

                                            </div>
                                            <ul class="product-meta font-xs color-grey mt-50">
                                                <li class="mb-5">SKU: <a href="#">{{ $productDetails->sku }}</a>
                                                </li>
                                                {{-- <li class="mb-5">Tags: <a href="#" rel="tag">Cloth</a>, <a href="#" rel="tag">Women</a>, <a href="#" rel="tag">Dress</a> </li> --}}
                                                @if(count($default_attributes) > 0)
                                                    <li>Availability:
                                                        <span id="stock_qty" class="in-stock ml-5" style="color: #33CC99">
                                                            {{ $default_attributes[0]->qty }} Items In Stock
                                                        </span>
                                                    </li>
                                                @endif
                                                @if ($commission_value != 0)
                                                    <li style="color: #FF0000">
                                                        There is commission for this product:
                                                        <span class="ml-5" style="color: #33CC99">{{ $commission_value }} AED</span>
                                                    </li>
                                                @endif
	                                                       
                                            </ul>
                                        </div>
                                        <!-- Detail Info -->
                                    </div>
                                </div>

                                
                                
                                <div class="row mt-50">
                                    <div class="col-lg-10 m-auto entry-main-content">
                                        <h2 class="section-title style-1 mb-30">{{ trans('front.F118') }}</h2>
                                        <div class="description mb-50">
                                            @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                                <p>{!! $productDetails->details_ar !!}</p>
                                            @else
                                                <p>{!! $productDetails->details !!}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <h3 class="section-title style-1 mb-30 mt-30">{{ trans('front.F180') }} ({{ count($ratings) }})</h3>
                                    <!--Comments-->
                                    <div class="comments-area style-2">
                                        <div class="row">
                                            <div class="col-lg-8">
                                                @if(count($ratings) > 0)
                                                    <h4 class="mb-30">{{ trans('front.F181') }}</h4>
                                                @else
                                                    <h4 class="mb-30">{{ trans('front.F186') }}</h4>
                                                @endif
                                                <div class="comment-list">
                                                    @foreach ($ratings as $key => $rate)
                                                        <div class="single-comment justify-content-between d-flex">
                                                            <div class="user justify-content-between d-flex">
                                                                <div class="thumb text-center">
                                                                    {{-- <img src="assets/imgs/page/avatar-6.jpg"
                                                                        alt=""> --}}
                                                                    <h6>{{ $rate->user->name }}</h6>
                                                                </div>
                                                                <div class="desc">
                                                                    <div class="product-rate d-inline-block">
                                                                        <div class="product-rating"
                                                                            style="width:{{ $rate->rating * 2 }}0%">
                                                                        </div>
                                                                    </div>
                                                                    <p>{{ $rate->review }}
                                                                    </p>
                                                                    <div class="d-flex justify-content-between">
                                                                        <div class="d-flex align-items-center">
                                                                            <p class="font-xs mr-30">
                                                                                {{ \Carbon\Carbon::parse($rate->review_date)->format('F j, Y \a\t g:i a') }}
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                    <!--single-comment -->

                                                </div>
                                            </div>

                                            @php
                                                $one = 0;
                                                $two = 0;
                                                $three = 0;
                                                $four = 0;
                                                $five = 0;
                                                
                                                foreach ($ratings as $key => $rate) {
                                                    switch ($rate->rating) {
                                                        case 1:
                                                            $one = $one + 1;
                                                            break;
                                                        case 2:
                                                            $two = $two + 1;
                                                            break;
                                                        case 3:
                                                            $three = $three + 1;
                                                            break;
                                                        case 4:
                                                            $four = $four + 1;
                                                            break;
                                                        default:
                                                            $five = $five + 1;
                                                    }
                                                }
                                                $count = count($ratings);
                                                if ($one > 0) {
                                                    $one = $one / $count;
                                                }
                                                if ($two > 0) {
                                                    $two = $two / $count;
                                                }
                                                if ($three > 0) {
                                                    $three = $three / $count;
                                                }
                                                if ($four > 0) {
                                                    $four = $four / $count;
                                                }
                                                if ($five > 0) {
                                                    $five = $five / $count;
                                                }
                                            @endphp


                                            <div class="col-lg-4">
                                                <h4 class="mb-30">{{ trans('front.F181') }}</h4>
                                                <div class="d-flex mb-30">
                                                    <div class="product-rate d-inline-block mr-15">
                                                        <div class="product-rating"
                                                            style="width:{{ $averageRating * 2 }}0%">
                                                        </div>
                                                    </div>
                                                    <h6>{{ $averageRating }} {{ trans('front.F185') }} 5</h6>
                                                </div>
                                                <div class="progress">
                                                    <span>5 star</span>
                                                    <div class="progress-bar" role="progressbar"
                                                        style="width: {{ $five * 100 }}%;"
                                                        aria-valuenow="{{ $five * 100 }}" aria-valuemin="0"
                                                        aria-valuemax="100">{{ $five * 100 }}%
                                                    </div>
                                                </div>
                                                <div class="progress">
                                                    <span>4 star</span>
                                                    <div class="progress-bar" role="progressbar"
                                                        style="width: {{ $four * 100 }}%;"
                                                        aria-valuenow="{{ $four * 100 }}" aria-valuemin="0"
                                                        aria-valuemax="100">{{ $four * 100 }}%
                                                    </div>
                                                </div>
                                                <div class="progress">
                                                    <span>3 star</span>
                                                    <div class="progress-bar" role="progressbar"
                                                        style="width: {{ $three * 100 }}%;"
                                                        aria-valuenow="{{ $three * 100 }}" aria-valuemin="0"
                                                        aria-valuemax="100">{{ $three * 100 }}%
                                                    </div>
                                                </div>
                                                <div class="progress">
                                                    <span>2 star</span>
                                                    <div class="progress-bar" role="progressbar"
                                                        style="width: {{ $two * 100 }}%;"
                                                        aria-valuenow="{{ $two * 100 }}" aria-valuemin="0"
                                                        aria-valuemax="100">{{ $two * 100 }}%
                                                    </div>
                                                </div>
                                                <div class="progress mb-30">
                                                    <span>1 star</span>
                                                    <div class="progress-bar" role="progressbar"
                                                        style="width: {{ $one * 100 }}%;"
                                                        aria-valuenow="{{ $one * 100 }}" aria-valuemin="0"
                                                        aria-valuemax="100">{{ $one * 100 }}%
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <!--comment form-->
                                    <div class="comment-form">
                                        <h4 class="mb-15">{{ trans('front.F182') }}</h4>
                                        <div class="row">
                                            <div class="col-lg-8 col-md-12">
                                                <form class="form-contact comment_form"
                                                    action="{{ route('rating.store') }}" method="POST"
                                                    id="commentForm">
                                                    <input type="hidden" name="product_id"
                                                        value="{{ $productDetails->id }}">
                                                    @csrf
                                                    <div id="full-stars-example-two" class="p-2">
                                                        <div class="rating-group">
                                                            <input disabled checked
                                                                class="rating__input rating__input--none" name="rating"
                                                                id="rating3-none" value="0" type="radio">
                                                            <label aria-label="1 star" class="rating__label"
                                                                for="rating3-1"><i
                                                                    class="rating__icon rating__icon--star fa fa-star"></i></label>
                                                            <input class="rating__input" name="rating" id="rating3-1"
                                                                value="1" type="radio">
                                                            <label aria-label="2 stars" class="rating__label"
                                                                for="rating3-2"><i
                                                                    class="rating__icon rating__icon--star fa fa-star"></i></label>
                                                            <input class="rating__input" name="rating" id="rating3-2"
                                                                value="2" type="radio">
                                                            <label aria-label="3 stars" class="rating__label"
                                                                for="rating3-3"><i
                                                                    class="rating__icon rating__icon--star fa fa-star"></i></label>
                                                            <input class="rating__input" name="rating" id="rating3-3"
                                                                value="3" type="radio">
                                                            <label aria-label="4 stars" class="rating__label"
                                                                for="rating3-4"><i
                                                                    class="rating__icon rating__icon--star fa fa-star"></i></label>
                                                            <input class="rating__input" name="rating" id="rating3-4"
                                                                value="4" type="radio">
                                                            <label aria-label="5 stars" class="rating__label"
                                                                for="rating3-5"><i
                                                                    class="rating__icon rating__icon--star fa fa-star"></i></label>
                                                            <input class="rating__input" name="rating" id="rating3-5"
                                                                value="5" type="radio">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <textarea class="form-control w-100" name="comment" id="comment" cols="30" rows="9"
                                                                    placeholder="{{ trans('front.F183') }}"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <button type="submit" class="button button-contactForm">{{ trans('front.F184') }}</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-60">
                                    <div class="col-12">
                                        <h3 class="section-title style-1 mb-30">{{ trans('front.F121') }}</h3>
                                    </div>
                                    <div class="col-12">
    <div class="row related-products">
        @foreach ($relatedProduct as $key => $item)
            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                <div class="product-cart-wrap small hover-up">
                    <div class="product-action-1">
                        {{-- Wishlist Form --}}
                        <form action="{{ route('wishlist.store') }}" method="POST">
                            {{ csrf_field() }}
                            <input type="hidden" name="product_id" value="{{ $item->id }}">
                            <button aria-label="{{ trans('front.F117') }}" class="action-btn hover-up">
                                <i class="fi-rs-heart"></i>
                            </button>
                        </form>
                    </div>
                    {{-- Product Image --}}
                    <div class="product-image">
                        <a href="{{ route('product.show', $item->name) }}" tabindex="0">
                            <img src="{{ asset('/assets/images/products/' . $item->photo) }}" alt="{{ $item->name }}">
                        </a>
                    </div>
                    <div class="product-content-wrap">
                        <h2>
                            <a href="{{ route('product.show', $item->name) }}" tabindex="0">
                                @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                    {{ $item->name_ar }}
                                @else
                                    {{ $item->name }}
                                @endif
                            </a>
                        </h2>
                        <div class="rating-result" title="90%">
                            <span></span>
                        </div>
                        <div class="product-price">
                            <span>{{ $item->price }} {{ trans('front.F023') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @if ($key == 3)
                @break
            @endif
        @endforeach
    </div>
</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
</main>
@endsection

<style>
/*.btn-primary_1 {
background-color: #ff0 !important;
}*/
</style>


@section('scripts')
<script>
    const attributes = [];
    const attribute_values = [];
    var is_exists = false;
    const attribute_id = [] ;
    // baseImageUrl = '{{ asset('assets/images/galleries/') }}';
    // const baseImageUrl = '{{ URL::to('/') }}/assets/images/galleries/}}';// Assuming this gives the base URL
   
    
    $('.btn-group .btn').on("click", function() {
        
        console.log("khhdu");
        // 
        

        var is_exists = false;
        const str = $(this)[0].classList[2];
        console.log($(this));
        // $(this)[0].classList[3].slice(_, '"');
        const regex = /(\d+)/; // match one or more digits
        const match = str.match(regex); // extract the first match
        if (match) {
            const num = parseInt(match[1]); // convert the matched string to a number
            console.log(num);
        }
        const obj = {
            attribute_id: parseInt(match[0]),
            value: $(this).text(),
            group: $(this)[0].classList[3]
        };
        

        const value_index = attribute_values.indexOf($(this).text());
        if (value_index > -1) {attribute_values.splice(value_index, 1);
            attribute_id.splice(value_index, 1);}
        const attributes_index = attributes.indexOf(JSON.stringify(obj));
        
        if (attributes_index > -1) {attributes.splice(attributes_index, 1);
            // attribute_id.splice(attributes_index, 1);
        }
        else {
            for (var index = 0; index < attributes.length; ++index) {
                var attribute = JSON.parse(attributes[index]);
                   
                if (attribute.attribute_id == $(this).val()) {
                    is_exists = true;
                    
                    const attribute_index = attributes.indexOf(JSON.stringify(attribute));
                    if (attribute_index > -1){ attributes.splice(attribute_index, 1);
                        // attribute_id.splice(attribute_index, 1);
                    }

                    const value_index = attribute_values.indexOf(attribute.value);
                    if (value_index > -1) {attribute_values.splice(value_index, 1);attribute_id.splice(value_index, 1);}

                    const obj = {
                        attribute_id: parseInt(match[1]),
                        value: $(this).text(),
                        group: $(this)[0].classList[3]
                    };
                    for (var index = 0; index < attributes.length; index++) {
                        var attribute = JSON.parse(attributes[index]);
                        var group_btn = $(this)[0].classList[3];
                        console.log($(this).text());
                        console.log(group_btn);
                        if (attribute.group == group_btn) {
                            const attribute_index = attributes.indexOf(JSON.stringify(attribute));
                            if (attribute_index > -1){ attributes.splice(attribute_index, 1);
                                // attribute_id.splice(attribute_index, 1);
                            }

                            const value_index = attribute_values.indexOf(attribute.value);
                            if (value_index > -1) {attribute_values.splice(value_index, 1);
                                attribute_id.splice(value_index, 1);
                            }

                        }
                    }
                    attributes.push(JSON.stringify(obj));
                    attribute_id.push(parseInt(match[1]));
                    attribute_values.push($(this).text());
                    console.log("kjhjhjhdjhdjh")
                    console.log($(this));

                    break;
                }
            }
            if (!is_exists) {
                
                for (var index = 0; index < attributes.length; index++) {
                    console.log("lhfkjl")
                    console.log(attributes[index]);
                    var attribute = JSON.parse(attributes[index]);
                    var group_btn = $(this)[0].classList[3];
                    console.log($(this).text());
                    console.log(group_btn);
                    if (attribute.group == group_btn) {
                        const attribute_index = attributes.indexOf(JSON.stringify(attribute));
                        if (attribute_index > -1){ attributes.splice(attribute_index, 1);
                            // attribute_id.splice(attribute_index, 1);
                        }

                        const value_index = attribute_values.indexOf(attribute.value);
                        if (value_index > -1) {attribute_values.splice(value_index, 1);
                            attribute_id.splice(value_index, 1);
                        }

                    }
                }
                attributes.push(JSON.stringify(obj));
                attribute_id.push(parseInt(match[0]));
                attribute_values.push($(this).text());
                console.log(attributes[index]);
                 console.log("kjhjhjhdjhdjh")
                    console.log($(this));
                
            }
            console.log($(this).text());
            console.log($(this));
            
        }
        
        // const attribute_id = parseInt(match[0]);
        $.ajax({
            type: "get",
            dataType: "json",
            indexValue: attributes,
            url: '{{ route('product.getprice') }}',
            data: {
                product_id: $('#product_id').val(),
                attributes: attribute_values,
                attribute_id: attribute_id,
               
            },
            
            // console.log("product_id");
            // console.log(product_id);
            
            success: function(data) {
                
                $("#price_span").text(data['total_price'] + ' AED');
                $("#stock_qty").text(data['stock'] + ' Items In Stock');
                
                if (data['stock'] === 0) {
                    // Display a note indicating that the selected combination is out of stock
                    $("#stockNote").text('Selected combination is out of stock. Please choose a different one.') ;
            
                    // Disable the submit button
                    $("button[type='submit']").prop('disabled', true);
                } else {
                    // Continue with form submission
                    $("#stockNote").text(''); // Clear the stock status note
            
                    // Enable the submit button
                    $("button[type='submit']").prop('disabled', false);
            
                    $("#price").val(newTotalPrice);
                    $("#attributes").val(JSON.stringify(this.indexValue));
            
                    // Perform form submission here (e.g., $("#yourFormId").submit();)
                }
                
                console.log(data['attribute_photos'][0]);
              if ( data.attribute_photos.length > 0) {
                const attributePhoto =  data.attribute_photos[0];
        $('#largeImage').attr('src', attributePhoto);
        // updateLargeImage(attributePhoto); // Call the function to update the image
            } else {
                
                    let galleryPhoto;
                    @if(count($galleries) > 0)
                        galleryPhoto = '{{ asset('assets/images/galleries/') }}/{{ $galleries[0]->photo }}';
                    @else
                       
                    @endif


                $('#largeImage').attr('src', galleryPhoto); // Set the image source directly
        
                // updateLargeImage(galleryPhoto); // Call the function to update the image (optional)
            }
                // console.log($baseImageUrl);
                console.log(this);
                $("#price").val(data['total_price']);
                $("#attributes").val(JSON.stringify(this.indexValue));
            },
        });
        $('#attributes').val(JSON.stringify(attributes));
    })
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
