@extends('layouts.admin')

@section('content')

<div class="content-area">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('Product Shipping') }}</h4>
                <ul class="links">
                    <li>
                        <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                    </li>
                    <li>
                        <a href="javascript:;">{{ __('General Settings') }}</a>
                    </li>
                    <li>
                        <a href="#">{{ __('Product Shipping') }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="add-product-content1">
        <div class="row">
            <div class="col-lg-12">
                <div class="product-description">
                    <div class="body-area">
                        <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>
                        <form action="{{ route('admin-update-shipping') }}" id="geniusform" method="POST" enctype="multipart/form-data">
                            {{ csrf_field() }}

                            @include('includes.admin.form-both')

                            <div class="row justify-content-center">
                                <div class="col-lg-3">
                                    <div class="left-area">
                                        <h4 class="heading">{{ __('Price information EN') }} *</h4>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <input type="text" class="input-field" placeholder="{{ __('Write Your information about taxs and shipping') }}" name="tax" value="{{ $taxs->taxs }}" required="">
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-lg-3">
                                    <div class="left-area">
                                        <h4 class="heading">{{ __('Price information AR') }} *</h4>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <input type="text" class="input-field" placeholder="{{ __('Write Your information about taxs and shipping') }}" name="tax_ar" value="{{ $taxs->taxs_ar }}" required="">
                                </div>
                            </div>

                            <div class="row justify-content-center">
                                <div class="col-lg-3">
                                    <div class="left-area">
                                        <h4 class="heading">{{ __('Earn information EN') }} *</h4>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <input type="text" class="input-field" placeholder="{{ __('Write Your Purchase') }}" name="earn" value="{{ $taxs->earn }}" required="">
                                </div>
                            </div>
                            
                            <div class="row justify-content-center">
                                <div class="col-lg-3">
                                    <div class="left-area">
                                        <h4 class="heading">{{ __('Earn information AR') }} *</h4>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <input type="text" class="input-field" placeholder="{{ __('Write Your Purchase') }}" name="earn_ar" value="{{ $taxs->earn_ar }}" required="">
                                </div>
                            </div>

                            <div class="row justify-content-center">
                                <div class="col-lg-3">
                                    <div class="left-area"></div>
                                </div>
                                <div class="col-lg-6">
                                    <button class="addProductSubmit-btn" type="submit">{{ __('Save') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
