@extends('layout')

@section('content')
    <div id="preloader">
        <div class="wrapper">
            <div class="cssload-loader"></div>
        </div>
    </div>
    @include('home.ar.header')
    @include('home.ar.slide')
    @include('home.ar.feature')
    @include('home.ar.products')
    @include('home.ar.second_feature')
    {{--@include('home.ar.touch')--}}
    @include('home.ar.getting_started')
    {{--@include('home.ar.collection')--}}
    {{--@include('home.ar.best')--}}
    @include('home.ar.dashboard')
    {{--@include('home.ar.team')--}}
    @include('home.ar.faq')
    @include('home.ar.mobile')
    {{--@include('home.ar.contact')--}}
    @include('home.ar.map')
    {{--@include('home.ar.purchase')--}}
    @include('home.ar.footer')
    @endsection