@extends('layout')

@section('content')
    <div id="preloader">
        <div class="wrapper">
            <div class="cssload-loader"></div>
        </div>
    </div>
    @include('home.en.header')
    @include('home.en.slide')
    @include('home.en.feature')
    @include('home.en.products')
    @include('home.en.second_feature')
    {{--@include('home.en.touch')--}}
    @include('home.en.getting_started')
    {{--@include('home.en.collection')--}}
    {{--@include('home.en.best')--}}
    @include('home.en.dashboard')
    {{--@include('home.en.team')--}}
    @include('home.en.faq')
    @include('home.en.mobile')
    {{--@include('home.en.contact')--}}
    @include('home.en.map')
    {{--@include('home.en.purchase')--}}
    @include('home.en.footer')
    @endsection