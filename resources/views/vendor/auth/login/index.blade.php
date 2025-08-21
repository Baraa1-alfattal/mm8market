@extends('auth.layout')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ url('assets/css/auth/register.css') }}">
@endpush

@section('content')
    <h1 class="title">
        {{ __('s.Sign-In') }}
    </h1>
    <form method="post" id="formLogin" action="{{ route('submit.signin',['locale'=>app()->getLocale()]) }}">
        @csrf 
        <div class="col-md-12">
            <div class="form-group">
                <label>{{ __('s.email') }}</label>
                <input type="email" required name="email" class="form-control">
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label>
                    {{ __('s.password') }} <a href="" class="float-right">{{ __('s.forget_password') }}</a>
                </label>
                <input type="password" required name="password" class="form-control">
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group forget-password text-center">
                <button class="btn btn-main save w-100" type="submit">{{ __('s.sign_in') }}</button>
            </div>
        </div>
        {{--<div class="col-12">
            <div class="form-group forget-password text-center">
                <a href="{{ url(route('register')) }}" class="black ">{{ __('s.No account? Create one here') }}</a>
            </div>
        </div>--}}
    </form>
    <p class="font-12">By creating an account, you agree to Kshkat Conditions of Use and <a target="_blank" href="https://kshkat.com/en/policy">Privacy</a> Notice.</p>
    <div class="note-new-account font-12 col-md-12">
        <span>{{ __('s.New to Kshkat?') }}</span>
    </div>
    <div class="col-md-12 register-content">
        <div class="form-group forget-password text-center">
            <a class="btn btn-black save w-100" href="{{ route('register',['locale'=>app()->getLocale()]) }}">{{ __('s.Create your Kshkat account') }}</a>
        </div>
    </div>
    @endsection