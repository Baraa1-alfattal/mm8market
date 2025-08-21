<div id="content" class=" col-md-9 col-sm-8  col-xs-12">
    <div class="products-category">
        <!-- GRID VIEW -->
        <div class="page-product-details">
            <div class="module cus-style-supper-cate">
                <div class="left-content-product">
                    <div class="row">
                        <div class="content-product-left col-md-6 col-xs-12">
                            <div id="thumb-slider" class="thumb-vertical-outer">
                                <div id="thumb-slider-next" class="slider-btn lSNext"><i class="fa fa-chevron-up"></i>
                                </div>
                                <ul class="thumb-vertical previews-list">
                                    <li class="owl2-item">
                                        <a data-index="0" class="img thumbnail"
                                            data-image="{{ asset('assets/images/products/' . $productt->photo) }}"
                                            title="">
                                            <img src="{{ asset('assets/images/products/' . $productt->photo) }}"
                                                title="" alt="" />
                                        </a>
                                    </li>
                                    @foreach ($productt->galleries as $gal)
                                        <li class="owl2-item">
                                            <a data-index="0" class="img thumbnail"
                                                data-image="{{ asset('assets/images/galleries/' . $gal->photo) }}"
                                                title="">
                                                <img src="{{ asset('assets/images/galleries/' . $gal->photo) }}"
                                                    title="" alt="" />
                                            </a>
                                        </li>
                                    @endforeach
                                    <!-- Start Product = display-1-2 -->
                                </ul>
                                <div id="thumb-slider-prev" class="slider-btn lSPrev"><i class="fa fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="large-image  vertical">
                                <img id="zoom_mw" src="{{ asset('assets/images/products/' . $productt->photo) }}"
                                    data-zoom-image="{{ asset('assets/images/products/' . $productt->photo) }}"
                                    itemprop="image" class="product-image-zoom" title="" alt="" />
                            </div>
                        </div>

                        <div class="content-product-right col-md-6 col-xs-12">

                            <div class="title-product">
                                <h1>{{ $lang == 'en' ? $productt->name : $productt["name_$lang"] }}</h1>
                            </div>
                            <div class="product-label">
                                @include('new.product.stock', [
                                    'show_out_of_stock' => $show_out_of_stock,
                                    'hide_cart' => $hide_cart,
                                ])
                                <div class="product_page_price price" itemprop="offerDetails" itemscope="" itemtype="">
                                    <span class="price" itemprop="price">{{ $curr->sign }}</span>
                                    <span class="price"
                                        id="product_price_text">{{ number_format($productt->showPrice(false, 0, true) + $default_extra_price, 2, '.', 0) }}</span>
                                    <small>
                                        <del>{{ $productt->showPreviousPrice() }}</del>
                                    </small>
                                </div>
                            </div>
                            <!--Countdown box-->
                            <!--End countdown box-->
                            <!--product-box-desc-->
                            @include('new.product.attr', [
                                'default_extra_stock' => $default_extra_stock,
                                'productt' => $productt,
                            ])

                            <div class="product-table">
                                <div class="product-box-desc">
                                    <div class="inner-box-desc">
                                        @if ($productt->ship != null)
                                            <div class="model">
                                                <label>{{ $langg->lang86 }}: </label>
                                                <label><strong>{{ $productt->ship }}</strong></label>
                                            </div>
                                        @endif

                                        @if ($productt->sku != null)
                                            <div class="model">
                                                <label>{{ $langg->lang77 }}: </label>
                                                <label><strong>{{ $productt->sku }}</strong></label>
                                            </div>
                                        @endif

                                        @if ($productt->width != null && $gs->shipping_calculation_value != null)
                                            <div class="model">
                                                <label>{{ $langg->lang838 }}: </label>
                                                <label><strong>{{ $productt->width * $productt->height * $productt->weight * $gs->shipping_calculation_value }}</strong></label>
                                            </div>
                                        @endif

                                    </div>
                                </div>
                                @if (isset($main_attributes) && empty($main_attributes))
                                    <div class="product-box-desc" style="padding: 0;text-align: center">
                                        <br>
                                        <input style="width: 50px" class="text-center" type="number"
                                            id="product_number" min="1" max="{{ $default_extra_stock }}" value="1">
                                        <br><br>
                                        <button class="btn btn-sm add_to" data-product-id="{{ $productt->id }}"
                                            id="add_to_cart_btn">
                                            {{ $langg->lang56 }}
                                        </button>
                                    </div>
                                @endif

                                {{-- <div class="product-box-desc">
                                    <div class="inner-box-desc">
                                        <div class="price-tax"><span>Condition:</span> <a
                                                    href="../../site/loginb9c9.html?id=2037&amp;module=Product&amp;title=Asfour-Kristalle---Asfour-Crystals---Kristalldeko---Tierfiguren---Figures-"
                                                    data-toggle="tooltip" data-container="body" data-placement="top"
                                                    data-original-title="Ask supplier "> ( <i
                                                        class="fa fa-question-circle" aria-hidden="true"></i> <b
                                                        style='color:red'>Ask Supplier </b> )</a></div>
                                        <div class="watched"><span><i class="fa fa-calendar"></i> Last Visit </span>02-03-2022
                                        </div>
                                        <div class="minimum-order">
                                            <label>Minimum Order: </label>
                                            <label><b><span style="font-family:arial">
                  1</span> /Piece</b></label>
                                        </div>
                                    </div>
                                </div> --}}
                            </div>
                            <!--<div class="about-product-details">

                                @if ($productt->ship != null)
<div class="product-select product-Size half-row">
                                <label>{{ $langg->lang86 }}: </label>
                                        <label><strong>{{ $productt->ship }}</strong></label>
                                    </div>
@endif
                        @if ($productt->sku != null)
<div class="product-select product-Size half-row">
                                <label>{{ $langg->lang77 }}: </label>
                                        <label><strong>{{ $productt->sku }}</strong></label>
                                    </div>
@endif
                                <div class="product-details-icon">
                                    <img data-toggle="tooltip" data-container="body" data-placement="top"
                                         title="Gold Membership"
                                         src="../../frontend/themes/new_theme/images/member-icons/gold-membernew.png">


                                </div>
                                <div class="product-select product-type half-row">
                                    <label>Delivery Time: </label>
                                    <label><b><span style="font-family:arial">
                                            <a href="../../site/loginb9c9.html?id=2037&amp;module=Product&amp;title=Asfour-Kristalle---Asfour-Crystals---Kristalldeko---Tierfiguren---Figures-"
                                               data-toggle="tooltip" data-container="body" data-placement="top"
                                               data-original-title="Ask supplier "> ( <i class="fa fa-question-circle"
                                                                                         aria-hidden="true"></i> <b
                                                        style='color:red'>Ask Supplier </b> )</a></span></b></label>
                                </div>
                                <div class="product-select product-date">
                                    <label>Shipping Methods: </label>
                                    <label><b>DHL</b></label>
                                </div>

                                <div class="product-select product-type">
                                    <label>Payment Methods: </label>
                                    <label><b>Bank Transfer, Paypal, Cash</b></label>
                                </div>


                                <div class="product-select product-date">
                                    <label>Shipping to: </label>
                                    <label><b>Europe</b></label>
                                </div>

                            </div>-->
                            <!--End product-box-desc-->

                            <!--<div id="product">
                                <div class="form-group box-info-product">
                                    <div class="option quantity">
                                        <div class="input-group quantity-control" unselectable="on"
                                             style="user-select: none;">
                                        </div>
                                    </div>

                                    <div class="wishlist">
                                        <a id="button-cart" class="btn btn-primary btn-sm"
                                           href="../../site/loginb9c9.html?id=2037&amp;module=Product&amp;title=Asfour+Kristalle+-+Asfour+Crystals+-+Kristalldeko+-+Tierfiguren+-+Figures+">

                                            <i class="fa fa-envelope"></i>
                                            Contact Supplier
                                        </a>
                                        <a class="btn btn-sm fav_icon" message-id="2037">
                                            <i class="fa fa-heart"></i>

                                        </a>

                                        <a class="btn btn-sm add_to"
                                           user-id="859"
                                           id="MakeMalesMyCircle"

                                        >
                                            Add to Contacts
                                        </a>


                                    </div>
                                </div>
                            </div>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--// End product-details-->
        <!-- Tabs company -->
        <div class="company-details">
            <ul class="nav nav-tabs tabs-level2" role="tablist">
                <li role="presentation" class="active" id="top_suppliers">
                    <a href="#description" aria-controls="home" role="tab" data-toggle="tab">
                        {{ $langg->lang92 }}
                    </a>
                </li>
                <li role="presentation" id="top_products">
                    <a href="#about_Company" aria-controls="profile" role="tab" data-toggle="tab">
                        {{ $langg->lang93 }}
                    </a>
                </li>
                <li role="presentation" id="top_products">
                    <a href="#rating" aria-controls="profile" role="tab" data-toggle="tab">
                        {{ $langg->lang94 }}({{ count($productt->ratings) }})
                    </a>
                </li>
                @if ($gs->is_comment == 1)
                    <li role="presentation" id="top_products">
                        <a href="#comments" aria-controls="profile" role="tab" data-toggle="tab">
                            {{ $langg->lang95 }}({{ count($productt->comments) }})
                        </a>
                    </li>
                @endif
            </ul>
            <div class="module cus-style-supper-cate des_box">

                <div class="tab-content">
                    <div class="tab-pane active" id="description">
                        <p>
                            @if ($lang == 'en')
                                {!! $productt->details !!}
                            @else
                                {!! $productt["details_$lang"] !!}
                            @endif
                        </p>
                    </div>
                    <div class="tab-pane" id="about_Company">
                        <p style="margin: 5px 0;">
                            {!! $productt->policy !!}
                            @if ($lang == 'en')
                                {!! $productt->policy !!}
                            @else
                                {!! $productt["policy_$lang"] !!}
                            @endif
                        </p>
                    </div>
                    <div class="tab-pane" id="rating">
                        <div class="heading-area">
                            <h4 class="title">
                                {{ $langg->lang96 }}
                            </h4>
                            <div class="reating-area">
                                <div class="stars"><span
                                        id="star-rating">{{ App\Models\Rating::rating($productt->id) }}</span>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <div id="replay-area">
                            <div id="reviews-section">
                                @if (count($productt->ratings) > 0)
                                    <ul class="all-replay">
                                        @foreach ($productt->ratings as $review)
                                            <li>
                                                <div class="single-review">
                                                    <div class="left-area">
                                                        <img src="{{ $review->user->photo ? asset('assets/images/users/' . $review->user->photo) : asset('assets/images/noimage.png') }}"
                                                            alt="">
                                                        <h5 class="name">{{ $review->user->name }}</h5>
                                                        <p class="date">
                                                            {{ Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $review->review_date)->diffForHumans() }}
                                                        </p>
                                                    </div>
                                                    <div class="right-area">
                                                        <div class="header-area">
                                                            <div class="stars-area">
                                                                <ul class="stars">
                                                                    <div class="ratings">
                                                                        <div class="empty-stars"></div>
                                                                        <div class="full-stars"
                                                                            style="width:{{ $review->rating * 20 }}%">
                                                                        </div>
                                                                    </div>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <div class="review-body">
                                                            <p>
                                                                {{ $review->review }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                        @endforeach
                                        </li>
                                    </ul>
                                @else
                                    <p>{{ $langg->lang97 }}</p>
                                @endif
                            </div>
                            @if (Auth::guard('web')->check())
                                <div class="review-area">
                                    <h4 class="title">{{ $langg->lang98 }}</h4>
                                    <div class="star-area">
                                        <ul class="star-list">
                                            <li class="stars" data-val="1">
                                                <i class="fas fa-star"></i>
                                            </li>
                                            <li class="stars" data-val="2">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                            </li>
                                            <li class="stars" data-val="3">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                            </li>
                                            <li class="stars" data-val="4">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                            </li>
                                            <li class="stars active" data-val="5">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="write-comment-area">
                                    <div class="gocover"
                                        style="background: url({{ asset('assets/images/' . $gs->loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);">
                                    </div>
                                    <form id="reviewform" action="{{ route('front.review.submit') }}"
                                        data-href="{{ route('front.reviews', $productt->id) }}" method="POST">
                                        @include('includes.admin.form-both')
                                        {{ csrf_field() }}
                                        <input type="hidden" id="rating" name="rating" value="5">
                                        <input type="hidden" name="user_id"
                                            value="{{ Auth::guard('web')->user()->id }}">
                                        <input type="hidden" name="product_id" value="{{ $productt->id }}">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <textarea name="review" placeholder="{{ $langg->lang99 }}" required=""></textarea>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <button class="submit-btn"
                                                    type="submit">{{ $langg->lang100 }}</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            @else
                                <div class="row">
                                    <div class="col-lg-12">
                                        <br>
                                        <h5 class="text-center"><a href="javascript:" data-toggle="modal"
                                                data-target="#comment-log-reg"
                                                class="btn login-btn mr-1">{{ $langg->lang101 }}</a>
                                            {{ $langg->lang102 }}
                                        </h5>
                                        <br>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    @if ($gs->is_comment == 1)
                        <div class="tab-pane" id="comments">
                            <div id="comment-area">
                                @include('includes.comment-replies')
                            </div>
                        </div>
                    @endif
                </div><!-- tab content -->
            </div>
        </div>
        <!-- End tabs company -->
        <!-- company products -->
        <!--End content-->
    </div>
</div>
