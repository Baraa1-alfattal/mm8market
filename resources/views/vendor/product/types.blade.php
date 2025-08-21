@php
    $userVerification = Auth::user()->verification;
    $isVerified = $userVerification && $userVerification->status == 'Verified';
@endphp

@extends('layouts.vendor')

@section('content')

<div class="content-area">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ $langg->lang445 }}</h4>
                <ul class="links">
                    <li>
                        <a href="{{ route('vendor-dashboard') }}">{{ $langg->lang441 }}</a>
                    </li>
                    <li>
                        <a href="javascript:;">{{ $langg->lang444 }} </a>
                    </li>
                    <li>
                        <a href="{{ route('vendor-prod-index') }}">{{ $langg->lang446 }}</a>
                    </li>
                    <li>
                        <a href="{{ route('vendor-prod-types') }}">{{ $langg->lang445 }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    @if(!$isVerified)
    <p>You can't add products because your account is not verified.
    
    @else
    
    @php
    $isVerified = Auth::user()->verification->status == 'verify';
@endphp

@extends('layouts.vendor')

@section('content')

<div class="content-area">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ $langg->lang445 }}</h4>
                <ul class="links">
                    <li>
                        <a href="{{ route('vendor-dashboard') }}">{{ $langg->lang441 }}</a>
                    </li>
                    <li>
                        <a href="javascript:;">{{ $langg->lang444 }} </a>
                    </li>
                    <li>
                        <a href="{{ route('vendor-prod-index') }}">{{ $langg->lang446 }}</a>
                    </li>
                    <li>
                        <a href="{{ route('vendor-prod-types') }}">{{ $langg->lang445 }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="add-product-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="product-description">
                    <div class="heading-area">
                        <h2 class="title">
                            {{ $langg->lang625 }}
                        </h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="ap-product-categories">
            <div class="row">
                <div class="col-lg-4">
                    <a href="{{ route('vendor-prod-physical-create') }}">
                        <div class="cat-box box1">
                            <div class="icon">
                                <i class="fas fa-tshirt"></i>
                            </div>
                            <h5 class="title">{{ $langg->lang626 }} </h5>
                        </div>
                    </a>
                </div>
                <!-- More category boxes go here -->
            </div>
        </div>
    </div>
</div>



@endsection

    
    @endif
    
</div>

<!--@if (!$isVerified)-->
<!--    <p>You can't add products because your account is not verified.</p>-->
<!--@endif-->

@endsection
