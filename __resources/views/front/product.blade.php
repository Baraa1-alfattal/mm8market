@extends('layouts.front')


@section('style')
    <style>
        .custom-cursor {
            cursor: not-allowed;
        }
    </style>
@endsection
@section('content')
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
        @if (session('success'))
            @if (session('type') == 'cart')
                <div class="alert alert-info">{{ session('success') }} <a href="{{ route('checkout.show') }}">
                        {{ session('msgRoute') }}</a></div>
            @else
                <div class="alert alert-info">{{ session('success') }}</div>
            @endif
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

                                                    <li><i class="fi-rs-credit-card mr-5"></i> Cash on Delivery available
                                                    </li>
                                                </ul>

                                            </div>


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

                                                            <button type="submit"
                                                                class="button button-add-to-cart mt-2">{{ trans('front.F116') }}</button>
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

                                                            <button type="submit"
                                                                class="button button-add-to-cart mt-2">{{ trans('front.F116') }}</button>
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
                                                <li>Availability:<span id="stock" class="in-stock ml-5"
                                                        style="color: #33CC99">{{ $default_attributes[0]->qty }} Items In
                                                        Stock</span></li>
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
                                <div class="row mt-60">
                                    <div class="col-12">
                                        <h3 class="section-title style-1 mb-30">{{ trans('front.F121') }}</h3>
                                    </div>
                                    <div class="col-12">
                                        <div class="row related-products">
                                            @foreach ($relatedProduct as $key => $item)
                                                <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                                    <div class="product-cart-wrap small hover-up">
                                                        <div class="product-img-action-wrap">
                                                            <div class="product-img product-img-zoom">
                                                                <a href="{{ route('product.show', $item->name) }}"
                                                                    tabindex="0">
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
                                                                <form action="{{ route('wishlist.store') }}"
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
                                                            <h2><a href="{{ route('product.show', $item->name) }}"
                                                                    tabindex="0">
                                                                    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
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
                                                                <span>{{ $item->price }} {{ trans('front.F023') }}</span>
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

    $('.btn-group .btn').on("click", function() {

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
            attribute_id: parseInt(match[1]),
            value: $(this).text(),
            group: $(this)[0].classList[3]
        };

        const value_index = attribute_values.indexOf($(this).text());
        if (value_index > -1) attribute_values.splice(value_index, 1);

        const attributes_index = attributes.indexOf(JSON.stringify(obj));
        if (attributes_index > -1) attributes.splice(attributes_index, 1);
        else {
            for (var index = 0; index < attributes.length; ++index) {
                var attribute = JSON.parse(attributes[index]);

                if (attribute.attribute_id == $(this).val()) {
                    is_exists = true;

                    const attribute_index = attributes.indexOf(JSON.stringify(attribute));
                    if (attribute_index > -1) attributes.splice(attribute_index, 1);

                    const value_index = attribute_values.indexOf(attribute.value);
                    if (value_index > -1) attribute_values.splice(value_index, 1);

                    const obj = {
                        attribute_id: parseInt(match[1]),
                        value: $(this).text(),
                        group: $(this)[0].classList[3]
                    };
                    for (var index = 0; index < attributes.length; index++) {
                        var attribute = JSON.parse(attributes[index]);
                        var group_btn = $(this)[0].classList[3];
                        console.log('grob');
                        console.log(group_btn);
                        if (attribute.group == group_btn) {
                            const attribute_index = attributes.indexOf(JSON.stringify(attribute));
                            if (attribute_index > -1) attributes.splice(attribute_index, 1);

                            const value_index = attribute_values.indexOf(attribute.value);
                            if (value_index > -1) attribute_values.splice(value_index, 1);

                        }
                    }
                    attributes.push(JSON.stringify(obj));
                    attribute_values.push($(this).text());

                    break;
                }
            }
            if (!is_exists) {
                for (var index = 0; index < attributes.length; index++) {
                    var attribute = JSON.parse(attributes[index]);
                    var group_btn = $(this)[0].classList[3];
                    console.log('grob');
                    console.log(group_btn);
                    if (attribute.group == group_btn) {
                        const attribute_index = attributes.indexOf(JSON.stringify(attribute));
                        if (attribute_index > -1) attributes.splice(attribute_index, 1);

                        const value_index = attribute_values.indexOf(attribute.value);
                        if (value_index > -1) attribute_values.splice(value_index, 1);

                    }
                }
                attributes.push(JSON.stringify(obj));
                attribute_values.push($(this).text());
            }
        }
        $.ajax({
            type: "get",
            dataType: "json",
            indexValue: attributes,
            url: '{{ route('product.getprice') }}',
            data: {
                product_id: $('#product_id').val(),
                attributes: attribute_values,
            },
            success: function(data) {
                $("#price_span").text(data['total_price'] + ' AED');
                if (data['stock'] == 0) {
                    document.getElementById("stock").style.color = '#FF0000'
                    $("#stock").text(' Items Out Of The Stock');
                    $(".button-add-to-cart").prop('disabled', true).addClass('custom-cursor');; // Disable the button

                } else {
                    document.getElementById("stock").style.color = '#33CC99'
                    $("#stock").text(data['stock'] + ' Items In Stock');
                    $(".button-add-to-cart").prop('disabled', false).removeClass('custom-cursor'); // Enable the button
                }
                $("#price").val(data);
                $("#attributes").val(JSON.stringify(this.indexValue));
            },
        });
    })
</script>
@endsection
