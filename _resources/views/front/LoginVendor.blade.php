@extends('front.layout')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ url('assets/css/auth/register.css') }}">
@endpush

@section('content')
    <h1 class="title">
        {{ trans('front.sign_in') }}
   
    </h1>
    <form method="post" id="formLogin" action="{{ route('vendor.login.submit') }}">
        @csrf 
        <div class="col-md-12">
            <div class="form-group">
                <label>{{ trans('front.email') }}</label>
                <input type="email" required name="email" class="form-control">
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label>
                    {{ trans('front.password') }}<a href="" class="float-right">{{ __('front.forget_password') }}</a>
                </label>
                <input type="password" required name="password" class="form-control">
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group forget-password text-center">
                <button class="btn btn-main save w-100" type="submit">{{ __('front.sign_in') }}</button>
            </div>
        </div>
       
    </form>
     <p class="font-12 d-right">

        @if(app()->getLocale()=="ar")
            من خلال إنشاء حساب ، فإنك توافق على شروط استخدام Kshkat UAEAE و
            <a target="_blank" href="https://kshkat.com/en/policy">إشعار الخصوصية</a>
            @else
            <p class="font-12">By creating an account, you agree to Kshkat Conditions of Use and <a target="_blank" href="https://kshkat.com/en/policy">Privacy</a> Notice.</p>
            <a target="_blank" href="https://kshkat.com/en/policy">Privacy</a>
            Notice.
            @endif
    </p>
    
    <div class="note-new-account font-12 col-md-12">
        <span>{{ __('front.New to Kshkat?') }}</span>
    </div>
    <div class="col-md-12 register-content">
      
    </div>
    @endsection