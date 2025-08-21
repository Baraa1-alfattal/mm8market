@extends('layouts.front')
@section('content')
    <!-- Breadcrumb Area Start -->
    <div class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <ul class="pages">
                        <li>
                            <a href="{{ route('home') }}">
                                {{ $langg->lang17 }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('front.custom_order') }}">
                                {{ $langg->lang813 }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End -->

    <!-- CUSTOM ORDER Area Start -->
    <section class="contact-us">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="contact-section-title">
                        <h4 class="subtitle">{{$langg->lang813}}</h4>
                        <h2 class="title">{{$langg->lang815}}</h2>
                        <span>{{$langg->lang814}}</span>
                        <br>
                    </div>
                </div>
            </div>
            <div class="row justify-content-between">
                <div class="col-xl-12 col-lg-12 col-md-12">
                    <div class="left-area">
                        <div class="contact-form">
                            <div class="gocover"
                                 style="background: url({{ asset('assets/images/'.$gs->loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>
                            <form id="contactform" action="{{route('front.custom_order.submit')}}" method="POST">
                                {{csrf_field()}}
                                @include('includes.admin.form-both')
                                <div class="row">
                                    <div class="col-xl-6 col-lg-12 col-md-12">
                                        <div class="form-input">
                                            <input type="text" name="product" placeholder="{{$langg->lang71}} *"
                                                   required="">
                                            <i class="icofont-prestashop"></i>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-12 col-md-12">
                                        <div class="form-input">
                                            <input type="number" name="qty" placeholder="{{ __('Qty') }} *" required="">
                                            <i class="icofont-numbered"></i>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-12 col-md-12">
                                        <div class="form-input">
                                            <input type="text" name="name" placeholder="{{ $langg->lang47 }} *"
                                                   required="">
                                            <i class="icofont-user-alt-5"></i>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-12 col-md-12">
                                        <div class="form-input">
                                            <input type="text" name="phone" placeholder="{{ $langg->lang48 }} *">
                                            <i class="icofont-ui-call"></i>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-12 col-md-12">
                                        <div class="form-input">
                                            <input type="email" name="email" placeholder="{{ $langg->lang49 }} *"
                                                   required="">
                                            <i class="icofont-envelope"></i>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-12 col-md-12">
                                        <div class="form-input">
                                            <input type="text" name="address" placeholder="{{ $langg->lang155 }} *"
                                                   required="">
                                            <i class="icofont-location-pin"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-input">
                                    <textarea name="text" placeholder="{{ $langg->lang50 }} *" required=""></textarea>
                                </div>

                                @if($gs->is_capcha == 1)

                                    <ul class="captcha-area">
                                        <li>
                                            <p><img class="codeimg1" src="{{asset("assets/images/capcha_code.png")}}"
                                                    alt=""> <i class="fas fa-sync-alt pointer refresh_code"></i></p>
                                        </li>
                                        <li>
                                            <input name="codes" type="text" class="input-field"
                                                   placeholder="{{ $langg->lang51 }}" required="">
                                        </li>
                                    </ul>
                                @endif
                                <input type="hidden" name="to" value="{{ $ps->contact_email }}">
                                <button class="submit-btn" type="submit">{{ $langg->lang389 }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CUSTOM ORDER Area End-->
@endsection
