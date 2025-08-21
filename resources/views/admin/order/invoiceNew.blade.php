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

                            <div>
                                <span> <strong>{{ __('Created By') }} :</strong>{{ $creator_name }} -
                                    {{ $creator_email }}</span>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="buyer">
                            <p><strong>{{ __('Shipping Address') }}</strong></p>
                            <span><strong>{{ __('Customer Name') }}</strong>: {{ $order->customer_name }}</span><br>
                            <span><strong>{{ __('Customer Email') }}</strong>: {{ $order->shipping_email }}</span><br>
                            <span><strong>{{ __('Customer Phone') }}</strong>: {{ $order->shipping_phone }}</span><br>
                            <span><strong>{{ __('City') }}</strong>: {{ $order->customer_country }}</span><br>
                            <span><strong>{{ __('Street') }}</strong>: {{ $order->shipping_address }}</span><br>



                        </div>
                    </div>
                </div>
                <div class="row invoice__metaInfo">
                    {{-- @if ($order->dp == 0)
                <div class="col-lg-6">
                        <div class="invoice__shipping">
                            <p><strong>{{ __('Shipping Address') }}</strong></p>
                           <span><strong>{{ __('Customer Name') }}</strong>: {{ $order->shipping_name == null ? $order->customer_name : $order->shipping_name}}</span><br>
                           <span><strong>{{ __('Address') }}</strong>: {{ $order->shipping_address == null ? $order->customer_address : $order->shipping_address }}</span><br>
                           <span><strong>{{ __('City') }}</strong>: {{ $order->shipping_city == null ? $order->customer_city : $order->shipping_city }}</span><br>
                           <span><strong>{{ __('Country') }}</strong>: {{ $order->shipping_country == null ? $order->customer_country : $order->shipping_country }}</span>

                        </div>
                </div>

            @endif --}}

                    <!--<div class="col-lg-6">-->
                    <!--        <div class="buyer">-->
                    <!--            <p><strong>{{ __('Shipping Address') }}</strong></p>-->
                    <!--           <span><strong>{{ __('Customer Name') }}</strong>: {{ $order->shipping_name == null ? $order->customer_name : $order->shipping_name }}</span><br>-->
                    <!--           <span><strong>{{ __('Address') }}</strong>: {{ $order->shipping_address == null ? $order->customer_address : $order->shipping_address }}</span><br>-->
                    <!--           <span><strong>{{ __('City') }}</strong>: {{ $order->shipping_city == null ? $order->customer_city : $order->shipping_city }}</span><br>-->
                    <!--           <span><strong>{{ __('Country') }}</strong>: {{ $order->shipping_country == null ? $order->customer_country : $order->shipping_country }}</span>-->
                    <!--        </div>-->
                    <!--</div>-->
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
                                                            src="{{ asset('assets/images/products/' . $product['product_photo']) }}"
                                                            alt="">
                                                    </td>
                                                    <td>{{ $product['product_title'] }}</td>
                                                    <td>
                                                        <p>
                                                            <strong>{{ __('Price') }} :</strong>
                                                            {{ $order->currency_sign }} {{ $product['total_price'] }}


                                                        </p>
                                                        <p>
                                                            <strong>{{ __('Qty') }} :</strong>
                                                            {{ $product['quantity'] }}
                                                        </p>
                                                        @if (!empty($product['attribute_values']))
                                                            <div>
                                                                <strong>{{ __('Attributes') }} :</strong>
                                                                <ul>
                                                                    @foreach ($product['attribute_values'] as $attribute)
                                                                        <li>{{ $attribute['attribute_name'] }}:
                                                                            {{ $attribute['attribute_value'] }}</li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td> {{ $order->currency_sign }}
                                                        {{ $product['quantity'] * $product['total_price'] }}</td>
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
