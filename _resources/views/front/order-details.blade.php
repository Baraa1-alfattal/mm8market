@extends('layouts.front')
@section('style')
    <style>
        .twitter-typeahead {
            width: 100% !important;
        }
    </style>
@endsection

@section('content')
    <main class="main">
        <div class="container search-container mb-5">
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
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('home') }}" rel="nofollow">{{ trans('front.F009') }}</a>
                    <span></span> <a href="{{ route('user-profile') }}" rel="nofollow">{{ trans('front.F193') }}</a>
                    <span></span> {{ trans('front.F194') }}
                </div>
            </div>
        </div>
        @if (session('success'))
            <div class="alert alert-info">{{ session('success') }}</div>
        @endif
        <section class="mt-50 mb-50">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">

                            <table id="example2" class="table table-hover dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                    <tr>
                                        <th width="10%">{{ __('ID#') }}</th>
                                        <th>{{ trans('front.F195') }}</th>
                                        <th>{{ trans('front.F196') }}</th>
                                        <th width="20%">{{ trans('front.F197') }}</th>
                                        <th width="10%">{{ trans('front.F198') }}</th>
                                    </tr>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (count($cartProd) > 0)
                                        @foreach ($cartProd as $key => $product)
                                            <tr>

                                                <td><input type="hidden" value="{{ $key }}">{{ $key + 1 }}
                                                </td>
                                                <td class="image product-thumbnail"><img
                                                        src="{{ asset('assets/images/products/' . $product['product_photot']) }}"
                                                        alt="#"></td>
                                                {{-- <td>
                                                    <img class="hover-img rounded"
                                                        src="{{ asset('assets/images/products/' . $product['product_photot']) }}"
                                                        alt="">
                                                </td> --}}
                                                <td>{{ $product['product_title'] }}</td>
                                                <td>
                                                    <p>
                                                        <strong>{{ trans('front.F199') }} :</strong>
                                                        {{ $order->currency_sign }}
                                                        {{ $product['total_price'] / $product['detais'] }}
                                                    </p>
                                                    <p>
                                                        <strong>{{ trans('front.F200') }} :</strong> 
                                                        {{ $product['detais'] }}

                                                    </p>

                                                    <strong>{{ trans('front.F201') }} :</strong>
                                                    @foreach ($product['attribute_values'] as $attribute_value)
                                                        <p>
                                                            {{ $attribute_value['attribute_name'] }} : {{ $attribute_value['attribute_value'] }}
                                                        </p>
                                                    @endforeach


                                            




                                                </td>

                                                <td>{{ $order->currency_sign }} {{ $product['total_price'] }}
                                                </td>

                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
