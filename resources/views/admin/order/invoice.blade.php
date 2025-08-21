@extends('layouts.admin')

@section('content')
    <div class="content-area">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('Order Invoice') }} <a class="add-btn" href="javascript:history.back();"><i
                                class="fas fa-arrow-left"></i> {{ __('Back') }}</a></h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('Orders') }}</a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('Invoice') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="order-table-wrap">
            <div class="invoice-wrap">
                <div class="invoice__title">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="invoice__logo text-left">
                                <img src="{{ asset('assets/images/' . $gs->invoice_logo) }}" alt="woo commerce logo">
                            </div>
                        </div>
                        <div class="col-lg-6 text-right">
                            <a class="btn  add-newProduct-btn print" href="{{ route('admin-order-print', $order->id) }}"
                                target="_blank"><i class="fa fa-print"></i> {{ __('Print Invoice') }}</a>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row invoice__metaInfo mb-4">
                    <div class="col-lg-6">
                        <div class="invoice__orderDetails">

                            <p><strong>{{ __('Order Details') }} </strong></p>
                            <span><strong>{{ __('Invoice Number') }} :</strong>
                                {{ sprintf("%'.08d", $order->id) }}</span><br>
                            <span><strong>{{ __('Order Date') }} :</strong>
                                {{ date('d-M-Y', strtotime($order->created_at)) }}</span><br>
                            <span><strong>{{ __('Order ID') }} :</strong> {{ $order->order_number }}</span><br>
                            @if ($order->dp == 0)
                                <span> <strong>{{ __('Shipping Method') }} :</strong>
                                    @if ($order->shipping == 'pickup')
                                        {{ __('Pick Up') }}
                                    @else
                                        {{ __('Ship To Address') }}
                                    @endif
                                </span><br>
                            @endif
                            <span> <strong>{{ __('Payment Method') }} :</strong> {{ $order->method }}</span>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="buyer">
                            <p><strong>{{ __('Shipping Address') }}</strong></p>
                            <span><strong>{{ __('Customer Name') }}</strong>: {{ $user_details->name }}</span><br>
                            <span><strong>{{ __('Customer Email') }}</strong>: {{ $user_details->email }}</span><br>
                            <span><strong>{{ __('Customer Phone') }}</strong>: {{ $user_details->country_code . $user_details->phone }}</span><br>

                            @if ($order->address_id) 
                                <span><strong>{{ __('City') }}</strong>: {{ $order->address->city }}</span><br>
                                <span><strong>{{ __('Street') }}</strong>: {{ $order->address->street }}</span><br>
                                <span><strong>{{ __('Building') }}</strong>: {{ $order->address->floor }}</span><br>
                                <span><strong>{{ __('Floor') }}</strong>: {{ $order->address->building }}</span><br>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row invoice__metaInfo">
                </div>

                <div class="row">
                    <div class="col-lg-12 order-details-table">
                        <div class="mr-table">
                            <h4 class="title">{{ __('Products Ordered') }}</h4>
                            <div class="table-responsiv">
                                <table id="example2" class="table table-hover dt-responsive" cellspacing="0"
                                    width="100%">
                                    <thead>
                                        <tr>
                                            <th width="10%">{{ __('ID#') }}</th>
                                            <th>{{ __('Product Image') }}</th>
                                            <th>{{ __('Product Title') }}</th>
                                            <th>{{ __('Details') }}</th>
                                            <th width="10%">{{ __('Total Price') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($cartProd) > 0)
                                            @foreach ($cartProd as $key => $product)
                                                <tr>
                                                    <td><input type="hidden"
                                                            value="{{ $key }}">{{ $key + 1 }}</td>
                                                    <td>
                                                        <img class="hover-img rounded"
                                                            src="{{ asset('assets/images/products/' . $product['product_photot']) }}"
                                                            alt="">
                                                    </td>
                                                    <td>{{ $product['product_title'] }}</td>
                                                    <td>
                                                        <p>
                                                            <strong>{{ __('Price') }} :</strong>
                                                            {{ $order->currency_sign }}
                                                            {{ $product['total_price'] / $product['detais'] }}
                                                            @if ($product['total_price'] != null)
                                                                <p>
                                                                    <strong>{{ __('Note') }} :</strong>
                                                                    {{ __('This product has a deposit and the deposit price is') }}
                                                                    {{ $order->currency_sign }}
                                                                    {{ $product['total_price'] }}
                                                                </p>
                                                            @endif
                                                        </p>
                                                        <p>
                                                            <strong>{{ __('Qty') }} :</strong>
                                                            {{ $product['detais'] }}
                                                        </p>
                                                        @if (!empty($attributes))
                                                            <div>
                                                                <strong>{{ __('Attributes') }} :</strong>
                                                                <ul>
                                                                    @foreach ($attributes as $attribute)
                                                                        <li>{{ $attribute['attribute_name'] }}:
                                                                            {{ $attribute['attribute_option']->name }}</li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        @endif

                                                        @if (!empty($productAttributesNew))
                                                            <div>
                                                                <strong>{{ __('Attributes') }}:</strong>
                                                                <ul>
                                                                    @foreach ($productAttributesNew as $orderItemAttributes)
                                                                        @foreach ($orderItemAttributes['attributes'] as $attribute)
                                                                            <li>{{ $attribute['attribute_name'] ?? 'Size' }}:
                                                                                {{ $attribute['attribute_value'] }}</li>
                                                                        @endforeach
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        @endif

                                                        @if (!empty($product['attributes']))
                                                            <div>
                                                                <strong>{{ __('Attributes') }} :</strong>
                                                                <ul>
                                                                    @foreach ($product['attributes'] as $attribute)
                                                                        <li>{{ $attribute['attribute_name'] }}:
                                                                            {{ $attribute['attribute_value'] }}</li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>{{ $order->currency_sign }} {{ $product['total_price'] }}</td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Main Content Area End -->
    </div>
    </div>
    </div>

@endsection
