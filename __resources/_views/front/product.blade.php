@extends('layouts.front')

@section('content')
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="#" rel="nofollow">{{trans('front.F094')}}</a>
                    @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                        <span></span> {{ $productDetails->category->name_ar }}
                        <span></span> {{ $productDetails->name_ar }}
                    @else
                        <span></span> {{ $productDetails->category->name }}
                        <span></span> {{ $productDetails->name }}
                    @endif
                </div>a
            </div>
        </div>
        @if (session('success'))
            <div class="alert alert-info">{{ session('success') }}</div>
        @endif
        <section class="mt-50 mb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="product-detail accordion-detail">
                            <div class="row mb-50">
                                <div class="col-md-6 col-sm-12 col-xs-12">
                                    <div class="detail-gallery">
                                        <span class="zoom-icon"><i class="fi-rs-search"></i></span>
                                        <!-- MAIN SLIDES -->
                                        <div class="product-image-slider">
                                            <figure class="border-radius-10">
                                                <img src="{{ asset('assets/images/products/' . $productDetails->photo) }}"
                                                    alt="product image">
                                            </figure>

                                        </div>
                                        <!-- THUMBNAILS -->

                                    </div>
                                    <!-- End Gallery -->
                                </div>
                                <div class="col-md-6 col-sm-12 col-xs-12">
                                    <div class="detail-info">
                                        <h2 class="title-detail">
                                            @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                                {{ $productDetails->name_ar }}
                                            @else
                                                {{ $productDetails->name }}
                                            @endif

                                        </h2>
                                        <div class="product-detail-rating">
                                            <div class="pro-details-brand">
                                                {{-- <span> {{trans('front.F115')}} :
                                                    @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                                    <a href="{{ route('category.show', $productDetails->category->name) }}">{{ $productDetails->category->name_ar }}</a></span>
                                                @else
                                                <a href="{{ route('category.show', $productDetails->category->name) }}">{{ $productDetails->category->name }}</a></span>
                                                @endif --}}

                                            </div>
                                            <div class="product-rate-cover text-end">
                                                <span> {{trans('front.F115')}} :
                                                    @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                                    <a href="{{ route('category.show', $productDetails->category->name) }}">{{ $productDetails->category->name_ar }}</a></span>
                                                @else
                                                <a href="{{ route('category.show', $productDetails->category->name) }}">{{ $productDetails->category->name }}</a></span>
                                                @endif
                                                {{-- <div class="product-rate d-inline-block">
                                                    <div class="product-rating" style="width:90%">
                                                    </div>
                                                </div> --}}
                                                {{-- <span class="font-small ml-5 text-muted"> (25 reviews)</span> --}}
                                            </div>
                                        </div>
                                        <div class="clearfix product-price-cover">
                                            <div class="product-price primary-color float-left">
                                                <ins><span class="text-brand">{{ $productDetails->price }}
                                                    {{trans('front.F023')}}</span></ins>
                                                <ins><span class="old-price font-md ml-15">
                                                        @if ($productDetails->is_discount)
                                                            {{ $productDetails->percent_discount * $productDetails->price }}
                                                    </span></ins>
                                                @endif
                                                <span class="save-price  font-md color3 ml-15">
                                                    @if ($productDetails->is_discount)
                                                        {{ $productDetails->is_discount }}%
                                                    @endif
                                                </span>
                                            </div>
                                        </div>

                                        <div class="bt-1 border-color-1 mt-15 mb-15"></div>
                                        <div class="short-desc mb-30">
                                            @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                                <p>{!! $productDetails->details_ar !!}</p>
                                            @else
                                            <p>{!! $productDetails->details !!}</p>

                                            @endif
                                        </div>
                                        <div class="product_sort_info font-xs mb-30">
                                          
                                            <br>
                                            <ul>
                                                {{-- <li class="mb-10"><i class="fi-rs-crown mr-5"></i> 1 Year AL Jazeera Brand Warranty</li> --}}
                                                {{-- <li class="mb-10"><i class="fi-rs-refresh mr-5"></i> 30 Day Return Policy</li> --}}
                                                <li><i class="fi-rs-credit-card mr-5"></i> Cash on Delivery available
                                                </li>
                                            </ul>
                                            {{-- <div class="attr-detail attr-size">
                                                <strong class="mr-10">{{$productDetails->attributes}}</strong>
                                                @foreach ($productDetails->attributes as $item)
                                                        {{$item}}
                                                @endforeach
                                                <ul class="list-filter size-filter font-small">
                                                    <li><a href="#">S</a></li>
                                                    <li class="active"><a href="#">M</a></li>
                                                    <li><a href="#">L</a></li>
                                                    <li><a href="#">XL</a></li>
                                                    <li><a href="#">XXL</a></li>
                                                </ul>
                                            </div> --}}
                                        </div>


                                        <div class="bt-1 border-color-1 mt-30 mb-30"></div>

                                        <div class="detail-extralink">
                                            {{-- <div class="detail-qty border radius">
                                            <a href="#" class="qty-down"><i
                                                    class="fi-rs-angle-small-down"></i></a>
                                            <span class="qty-val">1</span>
                                            <a href="#" class="qty-up"><i
                                                    class="fi-rs-angle-small-up"></i></a>
                                        </div> --}}
                                            <div class="product-extra-link2">
                                                <form action="{{ route('cart.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $productDetails->id }}">
                                                    <input type="hidden" name="price"
                                                        value="{{ $productDetails->price }}">

                                                    <button type="submit" class="button button-add-to-cart">{{trans('front.F116')}}</button>
                                                </form>

                                                {{-- <form action="{{ route('wishlist.store') }}" method="POST">
                                                {{ csrf_field() }}

                                                <input type="hidden" name="product_id"
                                                    value="{{ $productDetails->id }}">
                                                <button aria-label="Add To Wishlist"
                                                    class="action-btn hover-up"><i
                                                        class="fi-rs-heart"></i></button>
                                            </form> --}}

                                            </div>

                                            <div class="product-extra-link2">


                                                <form action="{{ route('wishlist.store') }}" method="POST">
                                                    {{ csrf_field() }}

                                                    <input type="hidden" name="product_id"
                                                        value="{{ $productDetails->id }}">
                                                    {{-- <button aria-label="Add To Wishlist"
                                                    class="action-btn hover-up"><i
                                                        class="fi-rs-heart"></i></button> --}}
                                                    <button type="submit" class="button button-add-to-cart">{{trans('front.F117')}}</button>
                                                </form>

                                            </div>

                                        </div>
                                        <ul class="product-meta font-xs color-grey mt-50">

                                            <li>{{trans('front.F120')}} : <span
                                                    class="in-stock text-success ml-5">{{ $productDetails->stock }}
                                                    {{trans('front.F119')}}</span></li>
                                        </ul>
                                    </div>
                                    <!-- Detail Info -->
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-10 m-auto entry-main-content">
                                    <h2 class="section-title style-1 mb-30">{{trans('front.F118')}}</h2>
                                    <div class="description mb-50">

                                        @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                            <p>{!! $productDetails->details_ar !!}</p>
                                        @else
                                        <p>{!! $productDetails->details !!}</p>

                                        @endif

                                        {{-- <ul class="product-more-infor mt-30">
                                            <li><span>Type Of Packing</span> Bottle</li>
                                            <li><span>Color</span> Green, Pink, Powder Blue, Purple</li>
                                            <li><span>Quantity Per Case</span> 100ml</li>
                                            <li><span>Ethyl Alcohol</span> 70%</li>
                                            <li><span>Piece In One</span> Carton</li>
                                        </ul> --}}
                                        {{-- <hr class="wp-block-separator is-style-dots">
                                        <p>Laconic overheard dear woodchuck wow this outrageously taut beaver hey hello far meadowlark imitatively egregiously hugged that yikes minimally unanimous pouted flirtatiously as beaver beheld above forward
                                            energetic across this jeepers beneficently cockily less a the raucously that magic upheld far so the this where crud then below after jeez enchanting drunkenly more much wow callously irrespective limpet.</p>
                                        <h4 class="mt-30">Packaging & Delivery</h4>
                                        <hr class="wp-block-separator is-style-wide">
                                        <p>Less lion goodness that euphemistically robin expeditiously bluebird smugly scratched far while thus cackled sheepishly rigid after due one assenting regarding censorious while occasional or this more crane
                                            went more as this less much amid overhung anathematic because much held one exuberantly sheep goodness so where rat wry well concomitantly.
                                        </p>
                                        <p>Scallop or far crud plain remarkably far by thus far iguana lewd precociously and and less rattlesnake contrary caustic wow this near alas and next and pled the yikes articulate about as less cackled dalmatian
                                            in much less well jeering for the thanks blindly sentimental whimpered less across objectively fanciful grimaced wildly some wow and rose jeepers outgrew lugubrious luridly irrationally attractively
                                            dachshund.
                                        </p> --}}
                                    </div>
                                    {{-- <h3 class="section-title style-1 mb-30">Additional info</h3> --}}
                                    {{-- <table class="font-md mb-30">
                                        <tbody>
                                            <tr class="stand-up">
                                                <th>Stand Up</th>
                                                <td>
                                                    <p>35″L x 24″W x 37-45″H(front to back wheel)</p>
                                                </td>
                                            </tr>
                                            <tr class="folded-wo-wheels">
                                                <th>Folded (w/o wheels)</th>
                                                <td>
                                                    <p>32.5″L x 18.5″W x 16.5″H</p>
                                                </td>
                                            </tr>
                                            <tr class="folded-w-wheels">
                                                <th>Folded (w/ wheels)</th>
                                                <td>
                                                    <p>32.5″L x 24″W x 18.5″H</p>
                                                </td>
                                            </tr>
                                            <tr class="door-pass-through">
                                                <th>Door Pass Through</th>
                                                <td>
                                                    <p>24</p>
                                                </td>
                                            </tr>
                                            <tr class="frame">
                                                <th>Frame</th>
                                                <td>
                                                    <p>Aluminum</p>
                                                </td>
                                            </tr>
                                            <tr class="weight-wo-wheels">
                                                <th>Weight (w/o wheels)</th>
                                                <td>
                                                    <p>20 LBS</p>
                                                </td>
                                            </tr>
                                            <tr class="weight-capacity">
                                                <th>Weight Capacity</th>
                                                <td>
                                                    <p>60 LBS</p>
                                                </td>
                                            </tr>
                                            <tr class="width">
                                                <th>Width</th>
                                                <td>
                                                    <p>24″</p>
                                                </td>
                                            </tr>
                                            <tr class="handle-height-ground-to-handle">
                                                <th>Handle height (ground to handle)</th>
                                                <td>
                                                    <p>37-45″</p>
                                                </td>
                                            </tr>
                                            <tr class="wheels">
                                                <th>Wheels</th>
                                                <td>
                                                    <p>12″ air / wide track slick tread</p>
                                                </td>
                                            </tr>
                                            <tr class="seat-back-height">
                                                <th>Seat back height</th>
                                                <td>
                                                    <p>21.5″</p>
                                                </td>
                                            </tr>
                                            <tr class="head-room-inside-canopy">
                                                <th>Head room (inside canopy)</th>
                                                <td>
                                                    <p>25″</p>
                                                </td>
                                            </tr>
                                            <tr class="pa_color">
                                                <th>Color</th>
                                                <td>
                                                    <p>Black, Blue, Red, White</p>
                                                </td>
                                            </tr>
                                            <tr class="pa_size">
                                                <th>Size</th>
                                                <td>
                                                    <p>M, S</p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table> --}}


                                </div>
                            </div>
                            <div class="row mt-60">
                                <div class="col-12">
                                    <h3 class="section-title style-1 mb-30">{{trans('front.F121')}}</h3>
                                </div>
                                <div class="col-12">
                                    <div class="row related-products">
                                        @foreach ($relatedProduct as $key => $item)
                                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                                <div class="product-cart-wrap small hover-up">
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="{{ route('product.show', $item->id) }}" tabindex="0">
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

                                                                <input type="hidden" name="product_id"
                                                                    value="{{ $item->id }}">

                                                                <button aria-label="{{trans('front.F117')}}"
                                                                    class="action-btn hover-up"><i
                                                                        class="fi-rs-heart"></i></button>
                                                            </form>
                                                        </div>

                                                    </div>
                                                    <div class="product-content-wrap">
                                                        <h2><a href="{{ route('product.show', $item->id) }}"
                                                                tabindex="0">
                                                                @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")

                                                                {{ $item->name_ar }}
                                                                @else
                                                                {{ $item->name }}
                                                            @endif
                                                            </a></h2>
                                                        <div class="rating-result" title="90%">
                                                            <span>
                                                            </span>
                                                        </div>
                                                        <div class="product-price">
                                                            <span>{{ $item->price }} {{trans('front.F023')}}</span>
                                                            {{-- <span class="old-price">$245.8</span> --}}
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
        </section>
    </main>
@endsection
