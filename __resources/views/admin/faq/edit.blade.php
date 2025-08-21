@extends('layouts.admin')
@section('content')
    <div class="content-area">

        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('Edit Faq') }} <a class="add-btn"
                            href="{{ url()->previous() }}"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a></h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('Menu Page Settings') }} </a>
                        </li>
                        <li>
                            <a href="{{ route('admin-faq-index') }}">{{ __('Faq') }}</a>
                        </li>
                        <li>
                            <a href="{{ route('admin-faq-edit', $data->id) }}">{{ __('Edit') }}</a>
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

                            <div class="gocover"
                                style="background: url({{ asset('assets/images/' . $gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);">
                            </div>

                            @include('includes.admin.form-both')
                            <form id="geniusform" action="{{ route('admin-faq-update', $data->id) }}" method="POST">
                                {{ csrf_field() }}

                                <div class="row translate-container col-lg-8 offset-md-2">
                                    <div class="col-lg-12 flex justify-content-space-between">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} EN </h4>
                                        </div>
                                        <div class="right-area">
                                            <span class="fa fa-language hand translate-text"
                                                title="Click to translate other fields according to this field"
                                                data-from="en" data-name="title"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <input type="text" class="input-field" placeholder="{{ __('Enter Title') }}"
                                            name="title" value="{{ $data->title }}">
                                    </div>
                                </div>

                                <div class="row translate-container col-lg-8 offset-md-2">
                                    <div class="col-lg-12 flex justify-content-space-between">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} AR</h4>
                                        </div>
                                        <div class="right-area">
                                            <span class="fa fa-language hand translate-text"
                                                title="Click to translate other fields according to this field"
                                                data-from="ar" data-name="title"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <input type="text" class="input-field" placeholder="{{ __('Enter Title') }}"
                                            name="title_ar" value="{{ $data->title_ar }}">
                                    </div>
                                </div>
                                <div class="row translate-container col-lg-8 offset-md-2">
                                    <div class="col-lg-12 flex justify-content-space-between">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} TR</h4>
                                        </div>
                                        <div class="right-area">
                                            <span class="fa fa-language hand translate-text"
                                                title="Click to translate other fields according to this field"
                                                data-from="tr" data-name="title"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <input type="text" class="input-field" placeholder="{{ __('Enter Title') }}"
                                            name="title_tr" value="{{ $data->title_tr }}">
                                    </div>
                                </div>
                                <div class="row translate-container col-lg-8 offset-md-2">
                                    <div class="col-lg-12 flex justify-content-space-between">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} FR</h4>
                                        </div>
                                        <div class="right-area">
                                            <span class="fa fa-language hand translate-text"
                                                title="Click to translate other fields according to this field"
                                                data-from="fr" data-name="title"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <input type="text" class="input-field" placeholder="{{ __('Enter Title') }}"
                                            name="title_fr" value="{{ $data->title_fr }}">
                                    </div>
                                </div>
                                <div class="row translate-container col-lg-8 offset-md-2">
                                    <div class="col-lg-12 flex justify-content-space-between">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} CH </h4>
                                        </div>
                                        <div class="right-area">
                                            <span class="fa fa-language hand translate-text"
                                                title="Click to translate other fields according to this field"
                                                data-from="ch" data-name="title"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <input type="text" class="input-field" placeholder="{{ __('Enter Title') }}"
                                            name="title_ch" value="{{ $data->title_ch }}">
                                    </div>
                                </div>


                                <div class="row translate-container col-lg-8 offset-md-2">
                                    <div class="col-lg-12 flex justify-content-space-between">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Description') }} EN </h4>
                                        </div>
                                        <div class="right-area">
                                            <span class="fa fa-language hand translate-text"
                                                title="Click to translate other fields according to this field"
                                                data-from="en" data-name="details"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <textarea class="nic-edit" name="details" placeholder="{{ __('Description') }}">{{ $data->details }}</textarea>
                                    </div>
                                </div>

                                <div class="row translate-container col-lg-8 offset-md-2">
                                    <div class="col-lg-12 flex justify-content-space-between">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Description') }} AR </h4>
                                        </div>
                                        <div class="right-area">
                                            <span class="fa fa-language hand translate-text"
                                                title="Click to translate other fields according to this field"
                                                data-from="ar" data-name="details"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <textarea class="nic-edit" name="details_ar" placeholder="{{ __('Description') }}">{{ $data->details_ar }}</textarea>
                                    </div>
                                </div>

                                <div class="row translate-container col-lg-8 offset-md-2">
                                    <div class="col-lg-12 flex justify-content-space-between">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Description') }} TR </h4>
                                        </div>
                                        <div class="right-area">
                                            <span class="fa fa-language hand translate-text"
                                                title="Click to translate other fields according to this field"
                                                data-from="tr" data-name="details"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <textarea class="nic-edit" name="details_tr" placeholder="{{ __('Description') }}">{{ $data->details_tr }}</textarea>
                                    </div>
                                </div>

                                <div class="row translate-container col-lg-8 offset-md-2">
                                    <div class="col-lg-12 flex justify-content-space-between">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Description') }} FR </h4>
                                        </div>
                                        <div class="right-area">
                                            <span class="fa fa-language hand translate-text"
                                                title="Click to translate other fields according to this field"
                                                data-from="fr" data-name="details"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <textarea class="nic-edit" name="details_fr" placeholder="{{ __('Description') }}">{{ $data->details_fr }}</textarea>
                                    </div>
                                </div>

                                <div class="row translate-container col-lg-8 offset-md-2">
                                    <div class="col-lg-12 flex justify-content-space-between">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Description') }} CH </h4>
                                        </div>
                                        <div class="right-area">
                                            <span class="fa fa-language hand translate-text"
                                                title="Click to translate other fields according to this field"
                                                data-from="ch" data-name="details"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <textarea class="nic-edit" name="details_ch"
                                            placeholder="{{ __('Description') }}">{{ $data->details_ch }}</textarea>
                                    </div>
                                </div>




                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">

                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <button class="addProductSubmit-btn" type="submit">{{ __('Save') }}</button>
                                    </div>
                                </div>
                            </form>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
