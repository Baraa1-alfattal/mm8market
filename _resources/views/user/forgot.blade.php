@extends('layouts.front')

@section('content')

<div class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                {{-- <ul class="pages">
                    <li>
                        <a href="{{ route('home') }}">
                            {{ $langg->lang17 }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('user-forgot') }}">
                            {{ $langg->lang190 }}
                        </a>
                    </li>
                </ul> --}}
                @if (session('success'))
                <div class="alert alert-info">{{ session('success') }}</div>
            @endif
            @if (session('errors'))
                <div class="alert alert-danger">{{ session('errors') }}</div>
            @endif
            </div>
        </div>
    </div>
</div>


<section class="login-signup forgot-password m-5 p-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="login-area">
                    <div class="header-area forgot-passwor-area">
                        <h4 class="title mb-2">{{trans('front.F111')}} </h4>
                        <p class="text mb-2">{{trans('front.F112')}}</p>
                    </div>
                    <div class="login-form">
                        @include('includes.admin.form-login')
                        <form id="forgotform" action="{{route('user-forgot-submit')}}" method="POST">
                            {{ csrf_field() }}
                            <div class="form-input">
                                <input type="email" name="email" class="User Name" placeholder="{{trans('front.F035')}}"
                                    required="">
                                <i class="icofont-user-alt-5"></i>
                            </div>
                            <div class="to-login-page mt-2 mb-2">
                                <a href="{{ route('user.login') }}">
                                    {{trans('front.F042')}}
                                </a>
                            </div>
                            <input class="authdata" type="hidden" value="{{ $langg->lang195 }}" style="margin-bottom: 20px">
                            <button type="submit" class="submit-btn" style="margin: 20px">{{trans('front.F050')}}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
