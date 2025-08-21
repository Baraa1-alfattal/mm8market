@extends('front.layout')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ url('assets/css/auth/register.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-Fo3rlrZj/k7ujTnHg4CGR2D7kSs0v4LLanw2qksYuRlEzO+tcaEPQogQ0KaoGN26/zrn20ImR1DfuLWnOo7aBA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    .show-password {
    position: absolute;
    right: 22px;
    top: 8px;
    color: #7a7878;
}
.show-password:hover {
    color: #7a7878;
}
@if( app()->getLocale()=="ar")
.show-password {
    position: absolute;
    left: 22px;
    top: 8px;
    color: #7a7878;
    right:inherit;
}
@endif
</style>
@endpush

@section('content')
    <h1 class="title">
        {{ __('front.Create an account') }}
    </h1>
    <form method="post" id="formVendorRegister" autocomplete="off">
        {{--<div class="mb-4 text-center">
            <a class="text-center black" href="https://tas-jeel.com/{{ app()->getLocale() }}/login_vendor">
                {{ __('front.Already have an account? Log in instead!') }}
            </a><br>
        </div>--}}
        <div class="row m-0 mb-3">
            <div class="col-md-12">
                <label class=" d-block">{{ __('front.company_name') }} {{ __('front.(As per trade licence)') }}</label>
            </div>
            <div class="col-md-12">
                <input  required type="text" class="form-control" name="company_name">
            </div>
        </div>
        <div class="row m-0 mb-3">
            <div class="col-md-12">
                <label class=" d-block">{{ __('front.email') }} *</label>
            </div>
            <div class="col-md-12">
                <input autocomplete="new-password"  required type="email" class="form-control" name="email">
            </div>
        </div>
        <div class="row m-0 mb-3 d-left">
            <div class="col-md-12">
                <label class=" d-block">{{ __('front.phone') }} *</label>
            </div>
            <div class="col-md-12">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" id="basic-addon1">+971</span>
                    </div>
                    <input value="" maxlength="10" required type="text" class="form-control" name="phone" id="vendor-phone">
                </div>
            </div>
        </div>
        <div class="row m-0 mb-3">
            <div class="col-md-12">
                <label class=" d-block">{{ __('front.password') }} *</label>
            </div>
            <div class="col-md-12">
                <input  required type="password" class="form-control" name="password">
                <a href="#" class="show-password"><i class="fa fa-eye"></i></a>
            </div>
        </div>
        <div class="row m-0 mb-3">
            <div class="col-md-12">
                <label class=" d-block">{{ __('front.confirm_password') }} *</label>
            </div>
            <div class="col-md-12">
                <input  required type="password" class="form-control" name="password_confirmation">
                <a href="#" class="show-password"><i class="fa fa-eye"></i></a>
            </div>
        </div>
        <div class="row m-0 mb-3">
            <div class="col-md-12">
                <label class=" d-block">{{ __('front.bushiness') }} *</label>
            </div>
            <div class="col-md-12">
                <input   type="text" class="form-control" placeholder="shipping" readonly>
                <!--<select class="form-control" name="business">-->
                <!--    @if(!empty($system_list))-->
                <!--        @foreach($system_list as $item)-->
                <!--            <option value="{{ $item }}">-->
                <!--                @if($item=="e_commerce")-->
                <!--                    {{ __('s.SHOPPING') }}-->
                <!--                @elseif($item=="saloons")-->
                <!--                    {{ __('s.SALON') }}-->
                <!--                @elseif($item=="consultations")-->
                <!--                    {{ __('s.CONSULTANCY') }}-->
                <!--                @elseif($item=="services")-->
                <!--                    {{ __('s.LAUNDRY') }}-->
                <!--                @elseif($item=="classification")-->
                <!--                    {{ __('s.CLASSIFICATION') }}-->
                <!--                @elseif($item=="restaurant")-->
                <!--                    {{ __('s.FOOD & BEVERAGES') }}-->
                <!--                @else-->
                <!--                    {{ ucfirst(str_replace('_','-',$item)) }}-->
                <!--                @endif-->
                <!--            </option>-->
                <!--        @endforeach-->
                <!--    @endif-->
                <!--</select>-->
            </div>
        </div>


        <div class="row m-0 mb-3">
            <div class="col-md-12">
                <button type="submit" class="btn btn-main save w-100">{{ __('front.Create an account') }}</button>
                {{--<button type="button" id="vendor-create" style="visibility: visible">22</button>--}}
            </div>
        </div>

    </form>

    <p class="font-12 d-right">

        @if(app()->getLocale()=="ar")
            من خلال إنشاء حساب ، فإنك توافق على شروط استخدام Kshkat UAEAE و
            <a target="_blank" href="https://kshkat.com/en/policy">إشعار الخصوصية</a>
            @else
            By creating an account, you agree to Kshkat UAE Conditions of Use and
            <a target="_blank" href="https://kshkat.com/en/policy">Privacy</a>
            Notice.
            @endif
    </p>
    <div class="footer d-right">
        {{ __('front.Already have an account?') }}
        <a href="https://tas-jeel.com/{{ app()->getLocale() }}/login_vendor" class="font-12" target="_blank">
            {{ __('front.Log in instead!') }}
        </a>
    </div>

    @endsection

    @include('front.modal')

    @push('scripts')
        @include('front.scriptRegister')
    @endpush
