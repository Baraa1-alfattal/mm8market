<div class="shopping-cart" style="display: none">
    <div class="shopping-cart-header">
        <a href="{{ url('carts') }}">{{ __('lang.view_cart') }}</a>
        {{-- <i class="fa fa-shopping-cart cart-icon"></i>
        <span class="badge">
            {{ Session::has('cart') ? count(Session::get('cart')->items) : '0' }}
        </span> --}}
        <div class="shopping-cart-total">
            <span class="lighter-text">Total:</span>
            <span class="main-color-text">
                {{ Session::has('cart') ? App\Models\Product::convertPrice(Session::get('cart')->totalPrice) : '0.00' }}
            </span>
        </div>
    </div>
    <!--end shopping-cart-header -->

    <ul class="shopping-cart-items">
        @if (Session::has('cart'))
            @foreach (Session::get('cart')->items as $product)
                @php
                    $main_id = '';
                    $url = $product['item']['id'];
                    $attr = '';
                    if (isset($product['main_id']) && !empty($product['main_id'])) {
                        $url = $product['item']['id'] . $product['main_id'];
                        $attr = \App\Models\ProductAttribute::find($product['main_id']);
                        if (!empty($attr)) {
                            $attr = $attr->name;
                        }
                    }

                @endphp

                <li class="clearfix">
                    <img src="{{ $product['item']['photo'] ? (filter_var($product['item']['photo'], FILTER_VALIDATE_URL) ? $product['item']['photo'] : asset('assets/images/products/' . $product['item']['photo'])) : asset('assets/images/noimage.png') }}"
                        alt="product">
                    <span class="item-name">
                        {{ mb_strlen($product['item']['name'], 'utf-8') > 45 ? mb_substr($product['item']['name'], 0, 45, 'utf-8') . '...' : $product['item']['name'] }}
                    </span>
                    <span class="item-price">{{ App\Models\Product::convertPrice($product['item_price']) }}</span>
                    <span class="item-quantity">Quantity: {{ $product['qty'] }}</span>
                    <span><a href="{{ url('removecart/' . $url) }}"
                            class="remove-from-cart-popup btn btn-danger btn-sm"><i
                                class="fa fa-times"></i></a></span>
                </li>
            @endforeach
        @endif
    </ul>

    <a href="{{ url('checkout') }}" class="button">Checkout</a>
</div>
<!--end shopping-cart -->
