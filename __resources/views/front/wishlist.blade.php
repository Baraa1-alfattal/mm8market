@extends('layouts.front')

@section('content')
    <main class="main">

        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('home') }}" rel="nofollow">{{trans('front.F009')}}</a>
                    <span></span> {{trans('front.F053')}}
                    <span></span> {{trans('front.F093')}}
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
                            <table class="table shopping-summery text-center">
                                <thead>
                                    <tr class="main-heading">
                                        <th scope="col" colspan="2">{{trans('front.F094')}}</th>
                                        <th scope="col">{{trans('front.F057')}}</th>
                                        <th scope="col">{{trans('front.F095')}}</th>
                                        <th scope="col">{{trans('front.F096')}}</th>
                                        <th scope="col">{{trans('front.F061')}}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($wishlists as $item)
                                        <tr>
                                            <td class="image product-thumbnail"><img
                                                    src="{{ asset('assets/images/products/' . $item->product->photo) }}"
                                                    alt="#"></td>
                                            <td class="product-des product-name">
                                                <h5 class="product-name"><a
                                                        href="shop-product-right.html">{{ $item->product->name }}</a>
                                                </h5>
                                                <br>
                                                <p class="font-xs">{!! $item->product->details !!}
                                                </p>
                                                <br>
                                            </td>
                                            <td class="price" data-title="Price"><span>{{ $item->product->price }}
                                                {{trans('front.F023')}} </span></td>
                                            <td class="text-center" data-title="Stock">
                                                <span class="color3 font-weight-bold">{{trans('front.F097')}}</span>
                                            </td>
                                            <form action="{{ route('cart.store') }}" method="POST">
                                                {{ csrf_field() }}

                                                <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                                <input type="hidden" name="price" value="{{ $item->product->price }}">

                                                <td class="text-right" data-title="Cart">
                                                    <button class="btn btn-sm"><i class="fi-rs-shopping-bag mr-5"></i>{{trans('front.F098')}}</button>
                                                </td>
                                            </form>

                                            <td class="action" data-title="Remove"><a
                                                    href="{{ route('wishlist.remove', $item->id) }}"><i
                                                        class="fi-rs-trash"></i></a></td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
