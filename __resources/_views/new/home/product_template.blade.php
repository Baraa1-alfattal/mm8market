@php
$sessionCur = session()->get('currency');
$sessionCurr = DB::table('currencies')
    ->where('id', $sessionCur)
    ->first();
$databaseCurr = DB::table('currencies')
    ->where('is_default', 1)
    ->first();
$curr = $sessionCurr ? $sessionCurr : $databaseCurr;
@endphp

@php
$product_count = 0;
@endphp
@foreach ($products as $prod)
    @if ($product_count % 6 == 0)
        <div class="item @if ($product_count++ == 0) active @endif">
    @endif
    <!--product-->
    <div class="product-list product-layout col-md-4 col-xs-12">
        <a href="{{ route('front.product', $prod->slug) }}">
            <div class="product-item-container">
                <!-- left block -->
                <div class="left-block col-md-5 col-xs-4">
                    <div class="product-image-container">
                        <img src="{{ $prod->thumbnail ? asset('assets/images/thumbnails/' . $prod->thumbnail) : asset('assets/images/noimage.png') }}"
                            title="{{ $lang == 'en' ? $prod->name : $prod["name_$lang"] }}"
                            alt="{{ $lang == 'en' ? $prod->name : $prod["name_$lang"] }}" class="img-responsive">
                    </div>
                </div>
                <!-- End left block -->
                <!-- right block -->
                <div class="right-block col-md-7 col-xs-8">
                    <!-- NAME -->
                    <div class="caption">
                        <h2>{{ $lang == 'en' ? $prod->name : $prod["name_$lang"] }}</h2>
                        <!-- PRICE -->
                        <div class="price">
                            <span class="price-new">{{ $prod->showPrice() }} </span>
                        </div>
                    </div>
                    <!-- PRICE -->
                </div>
                <!-- End right block -->
            </div>
        </a>
    </div>
    <!-- End-product -->
    @if ($product_count % 6 == 0 || $product_count == count($feature_products))
        </div>
    @endif
@endforeach
