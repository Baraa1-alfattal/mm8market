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
                    <span></span> {{ trans('front.F068') }}
                    <span></span> {{ trans('front.F002') }}
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-info">{{ session('success') }}</div>
        @endif
        @if (session('errors'))
            <div class="alert alert-danger">{{ session('errors') }}</div>
        @endif

        <section class="pt-150 pb-150">
            <div class="container">
                <div class="row">
                    <div class="col-lg-10 m-auto">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="dashboard-menu">
                                    <ul class="nav flex-column" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="dashboard-tab" data-bs-toggle="tab"
                                                href="#dashboard" role="tab" aria-controls="dashboard"
                                                aria-selected="false"><i
                                                    class="fi-rs-settings-sliders mr-10"></i>{{ trans('front.F070') }}</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="orders-tab" data-bs-toggle="tab" href="#orders"
                                                role="tab" aria-controls="orders" aria-selected="false"><i
                                                    class="fi-rs-shopping-bag mr-10"></i>{{ trans('front.F071') }}</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="address-tab" data-bs-toggle="tab" href="#address"
                                                role="tab" aria-controls="address" aria-selected="true"><i
                                                    class="fi-rs-marker mr-10"></i>{{ trans('front.F072') }}</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="account-detail-tab" data-bs-toggle="tab"
                                                href="#account-detail" role="tab" aria-controls="account-detail"
                                                aria-selected="true"><i
                                                    class="fi-rs-user mr-10"></i>{{ trans('front.F073') }}</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="track-orders-tab" data-bs-toggle="tab"
                                                href="#track-orders" role="tab" aria-controls="track-orders"
                                                aria-selected="false"><i
                                                    class="fi-rs-shopping-cart-check mr-10"></i>{{ trans('front.F074') }}</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('user-logout') }}"><i
                                                    class="fi-rs-sign-out mr-10"></i>{{ trans('front.F003') }}</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="tab-content dashboard-content">
                                    <div class="tab-pane fade active show" id="dashboard" role="tabpanel"
                                        aria-labelledby="dashboard-tab">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5 class="mb-0">{{ trans('front.F075') . ' ' . $user->name }} ! </h5>
                                            </div>
                                            <div class="card-body">
                                                <p>{{ trans('front.F076') }} &amp; {{ trans('front.F077') }} <a
                                                        href="#">{{ trans('front.F078') }}</a>,
                                                    {{ trans('front.F079') }} <a
                                                        href="#">{{ trans('front.F080') }}</a>
                                                    {{ trans('front.F081') }} <a
                                                        href="#">{{ trans('front.F082') }}.</a></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="orders" role="tabpanel" aria-labelledby="orders-tab">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5 class="mb-0">{{ trans('front.F083') }}</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th>{{ trans('front.F084') }}</th>
                                                                <th>{{ trans('front.F085') }}</th>
                                                                <th>{{ trans('front.F086') }}</th>
                                                                <th>{{ trans('front.F007') }}</th>
                                                                <th>Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($orders as $key => $order)
                                                                <tr>
                                                                    <td>{{ $key + 1 }} </td>
                                                                    <td>{{ $order->order_number }} </td>
                                                                    <td> {{ \Carbon\Carbon::parse($order->created_at)->toDateString() }}
                                                                    </td>
                                                                    <td>{{ $order->pay_amount }} AED</td>
                                                                    <td><a href="{{ route('order.show', $order->id) }}"
                                                                            class="btn-small d-block">View</a>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="track-orders" role="tabpanel"
                                        aria-labelledby="track-orders-tab">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5 class="mb-0">{{ trans('front.F087') }}</h5>
                                            </div>
                                            <div class="card-body contact-from-area">
                                                {{-- <p>To track your order please enter your OrderID in the box below and press "Track" button. This was given to you on your receipt and in the confirmation email you should have received.</p> --}}
                                                <div class="row">
                                                    <div class="col-lg-8">
                                                        <form class="contact-form-style mt-30 mb-50"
                                                            action="{{ route('user-reset-submit') }}" method="post">
                                                            {{ csrf_field() }}
                                                            <div class="input-style mb-20">
                                                                <label>{{ trans('front.F088') }}</label>
                                                                <input name="cpass"
                                                                    placeholder="{{ trans('front.F088') }}"
                                                                    type="password" class="square">
                                                            </div>
                                                            <div class="input-style mb-20">
                                                                <label>{{ trans('front.F089') }}</label>
                                                                <input name="newpass"
                                                                    placeholder="{{ trans('front.F089') }}"
                                                                    type="password" class="square">
                                                            </div>
                                                            <div class="input-style mb-20">
                                                                <label>{{ trans('front.F049') }}</label>
                                                                <input name="renewpass"
                                                                    placeholder="{{ trans('front.F091') }}"
                                                                    type="password" class="square">
                                                            </div>
                                                            <button class="submit submit-auto-width"
                                                                type="submit">{{ trans('front.F090') }}</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="address" role="tabpanel"
                                        aria-labelledby="address-tab">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card mb-3 mb-lg-0">
                                                    <div class="card-header">
                                                        <h5 class="mb-0">{{ trans('front.F092') }}</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <address>{{ Auth::guard('web')->user()->address }}<br>
                                                            {{ Auth::guard('web')->user()->city }}</address>
                                                        <p>{{ Auth::guard('web')->user()->country }}</p>
                                                        {{-- <a href="#" class="btn-small">Edit</a> --}}
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- <div class="col-lg-6">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h5 class="mb-0">Shipping Address</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <address>4299 Express Lane<br>
                                                            Sarasota, <br>FL 34249 USA <br>Phone: 1.941.227.4444</address>
                                                        <p>Sarasota</p>
                                                        <a href="#" class="btn-small">Edit</a>
                                                    </div>
                                                </div>
                                            </div> --}}
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="account-detail" role="tabpanel"
                                        aria-labelledby="account-detail-tab">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>{{ trans('front.F073') }}</h5>
                                            </div>
                                            <div class="card-body">
                                                {{-- <p>Already have an account? <a href="page-login-register.html">Log in instead!</a></p> --}}
                                                <form action="{{ route('user-profile-update') }}" method="post">
                                                    {{ csrf_field() }}

                                                    <div class="row">
                                                        <div class="form-group col-md-6">
                                                            <label>Name <span></span></label>
                                                            <input required="" value="{{ $user->name }}"
                                                                class="form-control square" name="name"
                                                                type="text">
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>Phone Number <span></span></label>
                                                            <input required="" value="{{ $user->phone }}"
                                                                class="form-control square" name="phone"
                                                                type="text">
                                                        </div>
                                                        {{-- <div class="form-group col-md-6">
                                                            <label>Last Name <span class="required">*</span></label>
                                                            <input required="" class="form-control square" name="phone">
                                                        </div> --}}
                                                        <div class="form-group col-md-6">
                                                            <label>Address</label>
                                                            <input required="" value="{{ $user->address }}"
                                                                class="form-control square" name="address"
                                                                type="text">
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>Country</label>
                                                            <input required="" value="{{ $user->country }}"
                                                                class="form-control square" name="country"
                                                                type="text">
                                                        </div>
                                                        <div class="form-group col-md-12">
                                                            <label>City <span></span></label>
                                                            <input required="" class="form-control square"
                                                                value="{{ $user->city }}" name="city"
                                                                type="city">
                                                        </div>
                                                        {{-- <div class="form-group col-md-6">
                                                            <label>Email Address <span></span></label>
                                                            <input required="" value="{{$user->email}}"  class="form-control square" name="email" type="email">
                                                        </div> --}}
                                                        <div class="col-md-12">
                                                            <button type="submit" class="btn btn-fill-out submit"
                                                                name="submit" value="Submit">Save</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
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
