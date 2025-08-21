<style>
    .btn-delete {
        padding: 5px 10px !important;
        border: 1px solid #fff !important;
        background-color: #db1001 !important
    }

    .btn-delete:hover {
        border: 1px solid #fff !important;
        background-color: #db1001 !important
    }
    
    .test-respon{
        position: relative;
    left: 50%;
    transform: translateX(-50%);
    }
</style>
@extends('layouts.fronttest')

@section('content')
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('home') }}" rel="nofollow">{{ trans('front.F009') }}</a>
                    <span></span> {{ trans('front.F053') }}
                    <span></span> {{ trans('front.F006') }}
                </div>
            </div>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
       
            <section class="mt-50 mb-50">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="divider mt-50 mb-50"></div>
                        </div>
                    </div>
                    <div class="row test-respon">
                   
                        <div class="col-md-6 mt-4 test-respon">
                            <div class="order_review text-center">
                                <form method="post" name="customerData" id="myForm" action="{{ url('/save-customer-details') }}">
                                    {{ csrf_field() }}
                                    <div class="mb-25">
                                        <h4>{{ trans('front.F102') }}</h4>
                                    </div>
                                  
                                   
                                     <input type="hidden" name="total" value="{{ $total }}">
<input type="hidden" name="cart" value="{{ json_encode($cart) }}">


                                    
                                    <div class="input-group mb-3">
                                        <span class="input-group-text" id="basic-addon1"><img
                                                src="{{ asset('assets/front/imgs/theme/icons/person-bl.png') }}"
                                                alt=""></span>
                                        <input type="text" class="form-control" name="customer_name" required=""
                                            placeholder="{{ trans('front.F056') }} *" aria-label="Username"
                                            aria-describedby="basic-addon1">
                                    </div>
                                    <!--<div class="input-group mb-3">-->
                                    <!--    <span class="input-group-text" id="basic-addon1"><img width="24"-->
                                    <!--            src="{{ asset('assets/front/imgs/theme/icons/phone-bl.png') }}"-->
                                    <!--            alt=""></span>-->
                                    <!--    <span class="input-group-text">+971</span>-->
                                    <!--    <input type="text" class="form-control" name="customer_phone" required=""-->
                                    <!--        placeholder="{{ trans('front.F038') }} *" aria-label="Username"-->
                                    <!--        aria-describedby="basic-addon1">-->
                                    <!--</div>-->
                                    <div class="input-group mb-3">
                                        <span class="input-group-text" id="basic-addon1"><img width="24"
                                                src="{{ asset('assets/front/imgs/theme/icons/mail-bl.png') }}"
                                                alt=""></span>
                                        <input type="email" class="form-control" name="customer_email" required=""
                                            placeholder="{{ trans('front.F047') }} *" aria-label="Username"
                                            aria-describedby="basic-addon1">
                                    </div>
                                    <!--<div class="input-group mb-3">-->
                                    <!--    <span class="input-group-text" id="basic-addon1"><i style="font-size: 22px"-->
                                    <!--            class="fi-rs-world"></i></span>-->
                                    <!--    <input type="text" class="form-control" name="customer_country" disabled-->
                                    <!--        placeholder="{{ trans('front.F103') }}" value="{{ trans('front.F147') }}"-->
                                    <!--        aria-label="Username" aria-describedby="basic-addon1">-->
                                    <!--</div>-->
                                   <div class="input-group mb-3">
    <span class="input-group-text" id="basic-addon1"><img width="24" src="{{ asset('assets/front/imgs/theme/icons/map-bl.png') }}" alt=""></span>
    <input type="text" class="form-control" name="customer_country" placeholder="{{ trans('front.F037') }}" aria-label="Customer Address" aria-describedby="basic-addon1">
</div>

                                    <div class="input-group mb-3">
                                        <span class="input-group-text" id="basic-addon1"><img width="24"
                                                src="{{ asset('assets/front/imgs/theme/icons/home-bl.png') }}"
                                                alt=""></span>
                                        <input type="text" class="form-control" name="customer_city" required=""
                                            placeholder="{{ trans('front.F105') }} *" aria-label="Username"
                                            aria-describedby="basic-addon1">
                                    </div>


                                    <br>
                      
                                    <INPUT TYPE="submit" id='CheckOut' value="place order" 
                                        class="btn btn-fill-out btn-block mt-30">
                                </form>
                            </div>


                        </div>
                    </div>

                </div>
            </section>
       
      
      
    </main>
@endsection


