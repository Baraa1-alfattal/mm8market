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
        
        <div class="container search-container">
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
                    <span></span> {{ trans('front.F205') }}
                </div>
            </div>
        </div>
        
        @if (session('success'))
            <div class="alert alert-info">{{ session('success') }}</div>
        @endif
        @if (session('errors'))
            <div class="alert alert-danger">{{ session('errors') }}</div>
        @endif
        
        <div class="container mt-30 mb-30">
            
            <div class="filter-container mt-10 mb-20">
                <form action="{{ route('notifications') }}" method="get">
                    <div class="row">
                        <div class="col-6">
                            <select name="notification_type" class="form-select" aria-label="Default select example">
                                <option value="all">{{ trans('front.F206') }}</option>
                                <option value="offer">{{ trans('front.F207') }}</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <button type="submit" style="padding:7px 32px !important">{{ trans('front.F208') }}r</button>
                        </div>
                    </div>
                </form>
            </div>
            
            <ul class="notification-items">
                @if(count($notifications) > 0)
                    @foreach ($notifications as $key => $notification)
                        <li style="margin: 0 0 5px !important;justify-content: center;opacity: 0.8;">
                            <div class="shopping-cart-title">
                                @php
                                    $link = '#';
                                @endphp
                                <div class="row">
                                    <div class="col-8">
                                        <a
                                            href="{{ $notification->product_id != null ? route('product.show', $notification->product->name) : route('order.show', $notification->order_id) }}">
                                            <h4 class="pt-2">
                                                {{ $notification->title }}
                                            </h4>
                                            <p class="ml-5 pt-2">
                                                {{ $notification->message }}
                                            </p>
                                            <p class="ml-5 pt-1">
                                                {{ Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $notification->created_at)->diffForHumans() }}
                                            </p>
                                        </a>
                                    </div>
                                    <div class="col-4">
                                        <img class="border-radius-10" style="margin-top: 2rem"
                                            src="{{ $notification->product_id != null ? asset('assets/images/products/' . $notification->product->photo) : asset('assets/images/services/order.jpg') }}">
                                    </div>
                                </div>
                            </div>
                        </li>
                        @if (!$loop->last)
                            <hr>
                        @endif
                    @endforeach
                @else
                <li style="margin: 0 0 5px !important;justify-content: center;opacity: 0.8;">
                        <div class="shopping-cart-title">
                            <div class="row">
                                <div class="col-8">
                                    <h4 class="mt-20">{{ trans('front.F209') }} !</h4>
                                </div>
                            </div>
                        </div>
                    </li>
                @endif
            </ul>
        </div>
    </main>
@endsection
