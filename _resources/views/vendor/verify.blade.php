@extends('layouts.vendor')

@section('styles')
    <!-- Font Icon -->
    <link rel="stylesheet"
          href="{{ url('assets/plugins/wizard/fonts/material-icon/css/material-design-iconic-font.min.css') }}">
    <!-- Main css -->
    <link rel="stylesheet" href="{{ url('assets/plugins/wizard/css/style.css') }}">
@endsection

<style>
    label.success {
        font-size: 12px;
        color: #1ed760;
        position: absolute;
        bottom: -30px;
        left: 12px;
    }
    .error2 {
        font-size: 12px;
        color: #f63726;
        position: absolute;
        bottom: -30px;
        left: 12px;
    }

    .elegant-pricing-tables:hover {
        cursor: pointer;
    }

    .elegant-pricing-tables.style-2 {
        border: 2px solid rgba(0, 0, 0, 0.15);
        border-radius: 10px;
    }

    .elegant-pricing-tables .pricing-head {
        position: relative;
        padding: 25px 0 0px;
    }

    .elegant-pricing-tables h3 {
        font-size: 26px;
        line-height: 30px;
        font-weight: bold;
        color: #333;
        margin: 8px 0 17px;
        /*letter-spacing: -0.05em;*/
        /* text-transform: uppercase; */
        letter-spacing: 5px;
        text-transform: uppercase;
    }

    .elegant-pricing-tables * {
        -webkit-box-sizing: border-box;
        -moz-box-sizing: border-box;
        box-sizing: border-box;
    }

    .elegant-pricing-tables h3 .price-sticker, .elegant-pricing-tables:hover, .elegant-pricing-tables.active, .elegant-pricing-tables:hover .price, .elegant-pricing-tables.active .price, .elegant-pricing-tables.style-2 .price, .elegant-pricing-tables .btn {
        background: #c2943c;
    }

    .elegant-pricing-tables.style-2 .price {
        color: #fff;
        border: 0;
    }

    .elegant-pricing-tables .price sup {
        top: -18px;
        font-style: italic;
        font-size: 16px;
    }

    .elegant-pricing-tables .price-digit {
        font-size: 26px;
        font-weight: bold;
    }

    .elegant-pricing-tables.style-2 .price .price-month {
        padding-top: 10px;
        display: inline-block;
        direction: ltr;
    }

    .elegant-pricing-tables, .elegant-pricing-tables .btn, .elegant-pricing-tables .pricing-detail li, .elegant-pricing-tables .price {
        -webkit-transition: all .3s;
        -moz-transition: all .3s;
        transition: all .3s;
    }

    .elegant-pricing-tables .price {
        display: inline-block;
        line-height: 17px;
        border: 2px solid #fff;
        background: #fff;
        border-radius: 50%;
        width: 122px;
        height: 122px;
        padding-top: 43px;
    }

    .elegant-pricing-tables .pricing-detail {
        padding-top: 25px;
        padding-bottom: 25px;
    }

    .elegant-pricing-tables.style-2 .pricing-detail li {
        padding: 6px 0;
        margin: 0px 35px;
    }

    .elegant-pricing-tables.style-2 .pricing-detail li:nth-child(odd) {
        background: inherit;
    }

    .elegant-pricing-tables.style-2 .pricing-detail li:last-child {
        padding-bottom: 0;
    }

    .elegant-pricing-tables.style-2 .btn {
        border-radius: 20px;
    }

    .elegant-pricing-tables h3 .price-sticker, .elegant-pricing-tables:hover, .elegant-pricing-tables.active, .elegant-pricing-tables:hover .price, .elegant-pricing-tables.active .price, .elegant-pricing-tables.style-2 .price, .elegant-pricing-tables .btn {
        background: #c2943c;
    }

    .elegant-pricing-tables .btn {
        display: inline-block;
        padding: 10px 20px;
        margin: 25px 0;
        color: #fff;
        border: 0;
        border-radius: 3px;
        font-weight: bold;
        /* text-transform: uppercase; */
    }

    .small, small {
        font-size: 80%;
        font-weight: 400;
    }

    .elegant-pricing-tables:hover h3, .elegant-pricing-tables.active h3 {
        color: #fff;
    }

    .elegant-pricing-tables.style-2:hover .price, .elegant-pricing-tables.style-2.active .price, .elegant-pricing-tables.style-2.active .pricing-detail span {
        background: #fff !important;
    }

    .elegant-pricing-tables.style-2:hover .pricing-detail li > i, .elegant-pricing-tables.style-2.active .pricing-detail li > i, .elegant-pricing-tables.style-2:hover .pricing-detail span {
        color: #fff !important;
    }

    .elegant-pricing-tables:hover .btn, .elegant-pricing-tables.active .btn {
        background-color: #fff;
    }

    .elegant-pricing-tables:hover h3 .price-sticker,
    .elegant-pricing-tables.active h3 .price-sticker,
    .elegant-pricing-tables:hover .btn,
    .elegant-pricing-tables.active .btn,
    .elegant-pricing-tables.style-2:hover .price,
    .elegant-pricing-tables.style-2.active .price {
        color: #143250;
    }

    .elegant-pricing-tables:hover .pricing-detail,
    .elegant-pricing-tables.active .pricing-detail {
        color: #FFFFFF !important;
    }

    .elegant-pricing-tables:hover .price, .elegant-pricing-tables.active .price {
        color: #fff;
        border-color: #fff;
        -webkit-animation: toRightFromLeft 0.5s forwards !important;
        -moz-animation: toRightFromLeft 0.5s forwards !important;
        animation: toRightFromLeft 0.5s forwards !important;
    }

    .elegant-pricing-tables:hover .pricing-detail li, .elegant-pricing-tables.active .pricing-detail li, .elegant-pricing-tables.style-2.active .pricing-detail span, .elegant-pricing-tables:hover small, .elegant-pricing-tables:hover a.hover-white {
        color: #fff !important;
    }

    .elegant-pricing-tables.style-2 {
        border: 1px solid rgba(0, 0, 0, 0.15);
        margin-bottom: 25px;
    }

    select[name="method"] {
        padding: 0 11px !important;
        color: #333;
    }

    #map {
        height: 300px;
        width: 100%;
    }
</style>

<style>
    input[type=file] {
        border: 1px solid;
    }

    .steps ul li {
        text-align: center;
    }

    .steps ul li a {
        width: 40px;
        border-radius: 100%;
        height: 40px;
    }

    .steps ul li a {
        padding: 10px 0 !important;
        display: block;
        margin: auto;
    }

    .steps ul .current a {
        background: #c2943c !important;
    }

    /*.steps ul li:not(:last-child):after{
        width:80%;
        height:2px;
        content:'';
        position: absolute;
        top: 20px;
        left: 40px;
        background: #c5c5c5;
    }*/
    .steps ul li:nth-child(1):before {
        width: 100%;
        height: 2px;
        content: 'General information';
        position: absolute;
        bottom: -10px;
        left: 0;
        color: #c2943c;
        background: none;
        font-weight: bold;
        text-align: center;
    }

    .steps ul li:nth-child(2):before {
        width: 100%;
        height: 2px;
        content: 'Company details';
        position: absolute;
        bottom: -10px;
        color: #c2943c;
        background: none;
        font-weight: bold;
        left: 0;
    }

    .steps ul li:nth-child(3):before {
        width: 100%;
        height: 2px;
        content: 'Bank & Address';
        position: absolute;
        bottom: -10px;
        /*left: -5px;*/
        color: #c2943c;
        background: none;
        font-weight: bold;
        left: 0;
    }

    .steps ul li:nth-child(4):before {
        width: 100%;
        height: 2px;
        content: 'Packages';
        position: absolute;
        bottom: -10px;
        left: -5px;
        color: #c2943c;
        background: none;
        font-weight: bold;
        left: 0;
    }

    .steps ul li:nth-child(5):before {
        width: 100%;
        height: 2px;
        content: 'Payment';
        position: absolute;
        bottom: -10px;
        left: -5px;
        color: #c2943c;
        background: none;
        font-weight: bold;
        left: 0;
    }

    .steps ul li {
        position: relative;
    }

    .steps ul li:hover a {
        background: #827f7f !important;
    }

    .actions ul li a {
        width: 100px !important;
        height: 40px !important;
        background: #827f7f !important;
    }

    @if($langg->rtl == "1")
        .actions ul li:nth-child(2), .actions ul li:last-child {
        float: left !important;
    }

    .actions ul li:first-child {
        float: right !important;
    }

    #content-packages-details .package-row {
        background: #f2f2f2;
        padding: 40px;
    }

    #content-packages-details .package-row:hover {
        background: #1ED760;
        color: #FFFFFF !important;
        cursor: pointer;
    }

    #content-packages-details .package-row:hover h4, #content-packages-details .package-row:hover span {
        color: #FFFFFF !important;
        cursor: pointer;
    }

    #content-packages-details .package-row div.price {
        border-bottom: 1px solid;
        padding-bottom: 10px;
    }

    #content-packages-details .package-row h4 {
        margin-top: 10px;
    }
    @endif
</style>
<style>
    @media (min-width: 320px) and (max-width: 961px) {
        .signup-form {
            padding-left: 0px !important;
            padding-right: 0px !important;
        }

        .add-product-content1 .product-description .body-area {
            padding: 0px !important;
        }

        .actions.clearfix.test {
            padding: 5px !important;
        }

        .steps.clearfix {
            display: none !important;
        }
    }

</style>
@section('content')

    <div class="content-area">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('Vendor Verification') }}</h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('vendor-dashboard') }}">{{ __('Dashboard') }}</a>
                        </li>
                        <li>
                            <a href="{{ route('vendor-verify') }}">{{ __('Vendor Verification') }}</a>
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

                        

                                @include('includes.admin.form-both')

                                <div class="gocover"
                                     style="background: url({{asset('assets/images/'.$gs->admin_loader)}}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>
                                <form id="verifyform" class="signup-form" action="{{route('vendor-verify-submit')}}"
                                      method="POST" enctype="multipart/form-data">
                                    {{csrf_field()}}

                                    <h3>
                                        1
                                    </h3>

                                    <fieldset>
                                    {{--<div class="row">
                                        <div  class="col-lg-4">
                                            <div class="left-area">
                                                <h4 class="heading">
                                                    {{ __('Attachment') }}*
                                                </h4>
                                                <p class="sub-heading">
                                                    (Maximum Size is 10 MB)<br>
                                                    Allowed extensions are: jpeg,jpg,png,svg
                                                </p>
                                            </div>
                                        </div>
                                        <div  class="col-lg-6">
                                            <div class="attachments" id="attachment-section">
                                                <div class="attachment-area">
                                                    <a href="javascript:void(0)" class="btn btn-danger btn-sm remove attachment-remove"><i class="fas fa-times"></i></a>
                                                    <input class="attachment-file" type="file" name="attachments[]" required accept=".jpeg,.jpg,.png,.svg">
                                                </div>
                                            </div>
                                            <a style="width: 100%" href="javascript:;" id="attachment-btn" class="add-more mt-4"><i class="fas fa-plus"></i>{{ __('Add More Attachment') }} </a>
                                        </div>
                                    </div>--}}
                                    <!-- Activity -->


                                        {{--  <div class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ $langg->lang637 }}*
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="activty">
                                                    <div class="attachment-area">
                                                       
                                                        <select required class="form-control" name="category_id">
                                                            @if(!empty($categories_list))
                                                                @foreach($categories_list as $item)
                                                                    <option value="{{ $item->id  }}">{{ $item->name  }}</option>
                                                                @endforeach
                                                            @endif
                                                           
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>  --}}

                                        <div id="content_other" style="display: none" class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ $langg->lang637 }}  {{ $langg->lang47  }} *
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="activty">
                                                    <div class="attachment-area">
                                                        <input type="text" class="form-control" name="other">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>



                                        <!-- Shop name -->
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{  __('Business Name') }} *
                                                    </h4>
                                                    <p class="sub-heading">
                                                        {{ __('As per Trade license') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="shop_name">
                                                    <div style="position: relative">
                                                        <input type="text" class="form-control" name="shop_name">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Commercial license -->
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Commercial license') }}*
                                                    </h4>
                                                    <p class="sub-heading">
                                                        (Maximum Size is 1 MB)<br>
                                                        Allowed extension is pdf
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="activty">
                                                    <div>
                                                        <input class="attachment-file" type="file"
                                                               name="commercial_license" required accept=".pdf">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>

                                    <h3>
                                        2
                                    </h3>
                                    <fieldset>
                                        <!--- owner name -->
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        Owner Name*
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="owner_name">
                                                    <div>
                                                        <input type="text" class="form-control" name="owner_name"
                                                               required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- owner mobile -->
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        Mobile Owner *
                                                    </h4>
                                                    <span>E.g. +971 *******</span>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="owner_mobile">
                                                    <div>
                                                        <input type="text" id="mobile-owner" minlength="13" value="+971"
                                                               maxlength="13" class="form-control" name="owner_mobile"
                                                               required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- owner email -->
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        Email *
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="owner_email">
                                                    <div>
                                                        <input type="email" class="form-control" name="owner_email"
                                                               required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Manger name -->
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        Manager Name *
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="manager_name">
                                                    <div>
                                                        <input type="text" class="form-control" name="manager_name"
                                                               required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Manger mobile -->
                                    {{--<div class="row">
                                        <div  class="col-lg-4">
                                            <div class="left-area">
                                                <h4 class="heading">
                                                    {{ $langg->lang1007 }}*
                                                </h4>
                                            </div>
                                        </div>
                                        <div  class="col-lg-6">
                                            <div  id="manager_mobile">
                                                <div>
                                                    <input type="text" class="form-control" name="manager_mobile" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>--}}
                                    <!-- Manger email -->
                                    {{--<div class="row">
                                        <div  class="col-lg-4">
                                            <div class="left-area">
                                                <h4 class="heading">
                                                    {{ $langg->lang1008 }}*
                                                </h4>
                                            </div>
                                        </div>
                                        <div  class="col-lg-6">
                                            <div  id="manager_email">
                                                <div>
                                                    <input type="email" class="form-control" name="manager_email" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>--}}
                                    <!-- Land phone -->
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Office Number') }}
                                                    </h4>

                                                    <span>E.g. +971 ********</span>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="land_phone2">
                                                    <div>
                                                        <input type="text" id="land_phone" maxlength="13" value="+971"
                                                               class="form-control" name="land_phone">
                                                    </div>
                                                </div>
                                                {{--<div style="display:none" id="land_phone-error2"><label  class="error2" for="land_phone">Land phone is invalid</label></div>--}}
                                            </div>
                                        </div>
                                        <!-- Shop email -->
                                        {{--<div class="row">
                                            <div  class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ $langg->lang1010 }}
                                                    </h4>
                                                </div>
                                            </div>
                                            <div  class="col-lg-6">
                                                <div  id="shop_email">
                                                    <div>
                                                        <input type="text" class="form-control" name="shop_email">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>--}}
                                    </fieldset>

                                    <h3>
                                        3
                                    </h3>
                                    <fieldset>
                                        <!-- Seal -->
                                    {{--<div class="row">
                                        <div  class="col-lg-4">
                                            <div class="left-area">
                                                <h4 class="heading">
                                                    {{ $langg->lang1011 }}
                                                </h4>
                                                <p class="sub-heading">
                                                    (Maximum Size is 10 MB)<br>
                                                    Allowed extensions are: jpeg,jpg,png,svg
                                                </p>
                                            </div>
                                        </div>
                                        <div  class="col-lg-6">
                                            <div  id="seal">
                                                <div>
                                                    <input class="attachment-file" type="file" name="seal" accept=".jpeg,.jpg,.png,.svg">
                                                </div>
                                            </div>
                                        </div>
                                    </div>--}}
                                    <!-- Id nationality -->
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ (isset($langg->lang1020)) ? $langg->lang1020:'Emirates ID Number' }}
                                                        *
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="id_nationality">
                                                    <div>
                                                        <input type="text" class="form-control" name="id_nationality"
                                                               required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <label class="text-center" style="
    font-size: 18px;
">Bank details
                                            <!--<input type="checkbox" name="user_has_bank" style="    display: inline-block;width: auto;margin-left: 21px;">-->
                                        </label>
                                        <!--  "Branch Bank" -->
                                        <div id="content-bank-name-div" class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Bank Name') }} *
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="BranchBank">
                                                    <div>
                                                        <input type="text" class="form-control" name="branch_name">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!--  "IBAN" -->
                                        <div id="content-iban-div" class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Enter IBAN') }} *
                                                    </h4>

                                                    <span>E.g. AE35 **** **** **** **** ***</span>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="i_ban">
                                                    <div>
                                                        <input type="text" id="iban" class="form-control" name="iban">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <hr>
                                        <label class="text-center" style="
    font-size: 18px;
">Location details</label>
                                        <!-- Address -->
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        Address *
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="address">
                                                    <div>
                                                        <textarea required class="form-control"
                                                                  name="address"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Location  -->
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="row" style="margin-bottom: 30px">
                                                    <div class="col-lg-4">
                                                        <div class="left-area" style="text-align: left;margin-top: 5px">
                                                            <h4 class="heading">
                                                                {{__('Select Location')}} *
                                                            </h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-8">
                                                        <input name="google_address" id="pac-input" type="text" class="form-control" placeholder="{{ __('Enter your address') }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                {{--<input
                                                        id="pac-input"
                                                        class="form-control"
                                                        type="text"
                                                        placeholder="{{ __('Search for address') }}"
                                                />--}}
                                                <div id="map"></div>
                                            </div>
                                        </div>
                                        <!-- Latitude & longitude -->
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area" style="text-align: left ">
                                                    <h4 class="heading">
                                                        latitude : <span id="latitudeText"></span><br>
                                                        longitude : <span id="longitudeText"></span>
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="l-atitude">
                                                    <div>
                                                        <input  type="hidden" id="latitude"
                                                                class="form-control" name="latitude">
                                                    </div>
                                                    <div id="l-ongitude">
                                                        <div>
                                                            <input readonly="readonly" type="hidden" id="longitude"
                                                                   class="form-control" name="longitude">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Description') }} *
                                                    </h4>
                                                    <p class="sub-heading">{{ __('Describe your business') }}</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <textarea class="form-control" name="text" required=""
                                                          placeholder="{{ __('Enter Details') }}"></textarea>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <h3>
                                        4
                                    </h3>
<fieldset>
    <div class="row">
        <h2 class="text-center pt-0 w-100">{{ $langg->lang409 }}</h2>
    </div>
    <div class="row" id="content-packages-details">
        <div class="col-md-4">
            <select class="form-control" id="packageDropdown" onchange="updatePackageId(this)">
                <option value="" selected disabled>Select Package</option>
                @foreach (json_decode($packages) as $package)
                    <option value="{{ $package->id }}">{{ $package->title }} - Price: {{ $package->price }} - Days: {{ $package->days }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <!-- Hidden input field to store selected package ID -->
    <input type="hidden" name="package_id" id="selectedPackageId">
</fieldset>
                                    <h3>5</h3>
                                    <fieldset>
                                        <!-- payment -->
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Payment Method') }}
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <select name="method" id="option" class="option" required="">
                                                    {{--<option selected value="cashOnDelivery">Pay by cash</option>--}}
                                                    <option value="payment">Pay online</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- marketing code -->
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Reference code') }} <span class="ref-code"></span>
                                                    </h4>
                                                    <span   class="marketing_code_text">{{ __('lang.Optional') }}</span>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="input-group mb-3 ">
                                                    <input  type="text" class="form-control" name="marketing_code">
                                                    <div class="input-group-append">
                                                        <button type="button" class="input-group-text add-btn check-code-ava" id="basic-addon2">{{ __('lang.Check Availability') }}</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{  __('lang.terms_and_condition') }} *
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div style="position: relative">
                                                    <input style="display: inline-block;width: auto;" type="checkbox"  name="terms_and_condition" required>
                                                    {{ __('lang.vendor_checkbox') }}
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>

                                    <input type="hidden" name="warning"
                                           value="{{ isset($verify) ? $verify->admin_warning : '0' }}"/>
                                    <input type="hidden" name="verify_id"
                                           value="{{ isset($verify) ? $verify->id : '0' }}"/>
                                    {{--<div class="row">
                                      <div class="col-lg-4">
                                        <div class="left-area">

                                        </div>
                                      </div>
                                      <div class="col-lg-7">
                                        <button class="addProductSubmit-btn" type="submit">{{ __('Submitt') }}</button>
                                      </div>
                                    </div>--}}
                                </form>
                        

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')



    {{--<script src="{{ url('assets/plugins/wizard/') }}/vendor/jquery/jquery.min.js"></script>--}}
    <script src="{{ url('assets/plugins/wizard/') }}/vendor/jquery-validation/dist/jquery.validate.min.js"></script>
    <script src="{{ url('assets/plugins/wizard/') }}/vendor/jquery-validation/dist/additional-methods.min.js"></script>
    <script src="{{ url('assets/plugins/wizard/') }}/vendor/jquery-steps/jquery.steps.min.js"></script>
    @include('vendor.scripts')



    <script type="text/javascript">
        $(document).ready(function () {
            $('#iban').keyup(function () {
                var foo = $(this).val().split("-").join(""); // remove hyphens
                if (foo.length > 0) {
                    foo = foo.match(new RegExp('.{1,4}', 'g')).join("-");
                }
                $(this).val(foo);
            });

            $('#mobile-owner').on('keypress, keydown', function (event) {

                $('#mobile-owner').text(4);
                var $field = $(this);
                $('#mobile-owner').text(event.which + '1' + this.selectionStart);
                if ((event.which != 37 && (event.which != 39))
                    && ((this.selectionStart < 4)
                    || ((this.selectionStart == 4) && (event.which == 8)))) {
                    return false;
                }
            });
        });

        /*$('#land_phone').on('keypress, keydown', function(event) {

         $('#land_phone').text(4);
         var $field2 = $(this);
         $('#land_phone').text(event.which + '1' + this.selectionStart);
         if ((event.which != 37 && (event.which != 39))
         && ((this.selectionStart < 4)
         || ((this.selectionStart == 4) && (event.which == 8)))) {
         return false;
         }
         var currentVar = $(this).val();
         if(currentVar.length>4 && (currentVar[4] != 5 && currentVar[4] != 0)){
         $('#land_phone-error2').show();
         console.log('vis');
         }
         else{
         $('#land_phone-error2').hide();
         console.log('hid');
         }
         });

         $('a[href="#finish"]').html('Checkout');

         $('select[name=category_id]').select2({
         width:"100%",
         allowClear : true
         });
         });*/
    </script>


    <script type="text/javascript">
        function isEmpty(el) {
            return !$.trim(el.html())
        }
        /*$('select[name=activity_id]').selectize({
         create:true
         });*/


        $(document).on("change", "select[name=category_id]", function () {
            var self = $(this);
            if (self.val() == 0) {
                $("#content_other").show();
                $("#content_other").find("input").attr("required", "required");
            } else {
                $("#content_other").hide();
                $("#content_other").find("input").removeAttr("required");
            }
        });

        // Color Section

        $("#attachment-btn").on('click', function () {
            $("#attachment-section").append('' +
                '<div class="attachment-area  mt-2">' +
                '<a href="javascript:void(0)" class="btn btn-danger btn-sm remove attachment-remove"><i class="fas fa-times"></i></a>' +
                '<input class="attachment-file" type="file" name="attachments[]" required accept=".jpeg,.jpg,.png,.svg,.pdf">' +
                '</div>'
                + '');
        });
        $(document).on('change', '.attachment-file', function () {
            var size = this.files[0].size;
            size = size / 10000;
            if (size > 10000) {
                alert('Maximum Size is 10 MB');
                $(this).val('');
            }
            var filename = this.files[0].name;
            var extension = filename.replace(/^.*\./, '');
            extension = extension.toLowerCase();
            if (extension != "jpeg" && extension != "png" && extension != "jpg" && extension != "svg" && extension != "pdf") {
                alert('Allowed extensions are: jpeg,jpg,png,svg,pdf');
                $(this).val('');
            }

        });
        $(document).on('click', '.attachment-remove', function () {

            $(this.parentNode).remove();
            if (isEmpty($('#attachment-section'))) {

                $("#attachment-section").append('' +
                    '<div class="attachment-area  mt-2">' +
                    '<a  href="javascript:void(0)"  class="btn btn-danger btn-sm remove attachment-remove"><i class="fas fa-times"></i></a>' +
                    '<input type="file" name="attachments[]" required>' +
                    '</div>'
                    + '');

            }

        });

        // Color Section Ends
    </script>
    
    <script>
    // JavaScript function to update the value of the hidden input field
    function updatePackageId(select) {
        var selectedPackageId = select.value;
        document.getElementById('selectedPackageId').value = selectedPackageId;
    }
</script>

@endsection
