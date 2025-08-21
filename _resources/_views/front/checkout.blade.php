@extends('layouts.front')

@section('content')
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('home') }}" rel="nofollow">{{trans('front.F009')}}</a>
                    <span></span> {{trans('front.F053')}}
                    <span></span> {{trans('front.F006')}}
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="divider mt-50 mb-50"></div>
                    </div>
                </div>
                <form action="{{ route('order.store') }}" method="POST">
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-25">
                                <h4>{{trans('front.F102')}}</h4>
                            </div>
                            <div class="form-group">
                                <input type="text" required="" name="name" placeholder="{{trans('front.F056')}} *">
                            </div>
                            <div class="form-group">
                                <input type="text" required="" name="address" placeholder="{{trans('front.F037')}} *">
                            </div>
                            <div class="form-group">
                                <input required="" type="text" name="country" placeholder="{{trans('front.F103')}} *">
                            </div>
                            <div class="form-group">
                                <input required="" type="text" name="city" placeholder="{{trans('front.F104')}} *">
                            </div>
                            <div class="form-group">
                                <input required="" type="text" name="street" placeholder="{{trans('front.F105')}} *">
                            </div>
                            <div class="form-group">
                                <input required="" type="number" name="postal_code" placeholder="{{trans('front.F106')}} *">
                            </div>
                            <div class="form-group">
                                <input required="" type="text" name="phone" placeholder="{{trans('front.F038')}} *">
                            </div>

                            <div class="mb-20">
                                <h5>{{trans('front.F107')}}</h5>
                            </div>
                            <div class="form-group mb-30">
                                <textarea rows="5" name="note" value="" placeholder="{{trans('front.F108')}}"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="order_review">
                                <div class="mb-20">
                                    <h4>{{trans('front.F109')}}</h4>
                                </div>
                                <div class="table-responsive order_table text-center">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th colspan="2">{{trans('front.F094')}}</th>
                                                <th>{{trans('front.F007')}}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($cartItems as $item)
                                                <tr>
                                                    <td class="image product-thumbnail"><img
                                                            src="{{ asset('assets/images/products/' . $item['photo']) }}"
                                                            alt="#"></td>
                                                    <td>
                                                        <h5><a href="shop-product-full.html">{{ $item['name'] }}</a>
                                                        </h5> <span class="product-qty">x
                                                            {{ $item['quantity'] }}</span>
                                                    </td>
                                                    <td>{{ $item['quantity'] * $item['price'] }} {{trans('front.F023')}}</td>
                                                </tr>
                                            @endforeach

                                            <tr>
                                                <th>{{trans('front.F059')}}</th>
                                                <td class="product-subtotal" colspan="2">{{ $cart->total }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{trans('front.F064')}}</th>
                                                <td colspan="2"><em>{{trans('front.F014')}}</em></td>
                                            </tr>
                                            <tr>
                                                <th>{{trans('front.F007')}}</th>
                                                <td colspan="2" class="product-subtotal"><span
                                                        class="font-xl text-brand fw-900">{{ $cart->total }}</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                                <br>
                                <button type="submit" class="btn btn-fill-out btn-block mt-30">{{trans('front.F110')}}</button>
                                <br>
                                <br>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </section>
    </main>
@endsection
