@extends('layouts.admin')

@section('content')
    <div class="content-area">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('Contact Us') }}</h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('Menu Page Settings') }}</a>
                        </li>
                        <li>
                            <a href="{{ route('admin-ps-contact') }}">{{ __('Contact Us Page') }}</a>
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
                            <form id="geniusform" action="{{ route('admin-ps-update') }}" method="POST"
                                enctype="multipart/form-data">
                                {{ csrf_field() }}

                                @include('includes.admin.form-both')

                                <div class="row justify-content-center">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Contact Page') }}:
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9">
                                        <div class="action-list">
                                            <select
                                                class="process select droplinks {{ $gs->is_contact == 1 ? 'drop-success' : 'drop-danger' }}">
                                                <option data-val="1" value="{{ route('admin-gs-iscontact', 1) }}"
                                                    {{ $gs->is_contact == 1 ? 'selected' : '' }}>{{ __('Activated') }}
                                                </option>
                                                <option data-val="0" value="{{ route('admin-gs-iscontact', 0) }}"
                                                    {{ $gs->is_contact == 0 ? 'selected' : '' }}>
                                                    {{ __('Deactivated') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Contact Title') }} EN*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <div class="tawk-area">
                                            <textarea class="nic-edit" name="contact_title"> {{ $data->contact_title }} </textarea>
                                        </div>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="en"
                                            data-name="contact_title"></span>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Contact Title') }} AR*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <div class="tawk-area">
                                            <textarea class="nic-edit" name="contact_title_ar"> {{ $data->contact_title_ar }} </textarea>
                                        </div>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="ar"
                                            data-name="contact_title"></span>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Contact Title') }} TR*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <div class="tawk-area">
                                            <textarea class="nic-edit" name="contact_title_tr"> {{ $data->contact_title_tr }} </textarea>
                                        </div>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="tr"
                                            data-name="contact_title"></span>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Contact Title') }} FR*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <div class="tawk-area">
                                            <textarea class="nic-edit" name="contact_title_fr"> {{ $data->contact_title_fr }} </textarea>
                                        </div>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="fr"
                                            data-name="contact_title"></span>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Contact Title') }} CH*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <div class="tawk-area">
                                            <textarea class="nic-edit" name="contact_title_ch"> {{ $data->contact_title_ch }} </textarea>
                                        </div>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="ch"
                                            data-name="contact_title"></span>
                                    </div>
                                </div>


                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Contact Text') }} EN*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <div class="tawk-area">
                                            <textarea class="nic-edit" name="contact_text"> {{ $data->contact_text }} </textarea>
                                        </div>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="en"
                                            data-name="contact_text"></span>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Contact Text') }} AR*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <div class="tawk-area">
                                            <textarea class="nic-edit" name="contact_text_ar"> {{ $data->contact_text_ar }} </textarea>
                                        </div>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="ar"
                                            data-name="contact_text"></span>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Contact Text') }} TR*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <div class="tawk-area">
                                            <textarea class="nic-edit" name="contact_text_tr"> {{ $data->contact_text_tr }} </textarea>
                                        </div>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="tr"
                                            data-name="contact_text"></span>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Contact Text') }} FR*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <div class="tawk-area">
                                            <textarea class="nic-edit" name="contact_text_fr"> {{ $data->contact_text_fr }} </textarea>
                                        </div>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="fr"
                                            data-name="contact_text"></span>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Contact Text') }} CH*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <div class="tawk-area">
                                            <textarea class="nic-edit" name="contact_text_ch"> {{ $data->contact_text_ch }} </textarea>
                                        </div>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="ch"
                                            data-name="contact_text"></span>
                                    </div>
                                </div>


                                <div class="row justify-content-center">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Contact Us Email Address') }} *
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9">
                                        <input type="text" class="input-field"
                                            placeholder="{{ __('Contact Us Email Address') }}" name="contact_email"
                                            value="{{ $data->contact_email }}">

                                    </div>
                                </div>


                                <div class="row justify-content-center">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Contact Form Success Text') }} *
                                                <p class="sub-heading">{{ __('(In Any Language)') }}</p>
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9">
                                        <div class="tawk-area">
                                            <textarea name="contact_success"> {{ $data->contact_success }} </textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row justify-content-center">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Email') }} *
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9">
                                        <input type="email" class="input-field" placeholder="{{ __('Enter Email') }}"
                                            name="email" value="{{ $data->email }}">
                                    </div>
                                </div>


                                <div class="row justify-content-center">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Website') }} *
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9">
                                        <input type="text" class="input-field" placeholder="{{ __('Enter Website') }}"
                                            name="site" value="{{ $data->site }}">
                                    </div>
                                </div>

                                <div class="row justify-content-center">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Street Address') }} *
                                                <p class="sub-heading">{{ __('(In Any Language)') }}</p>
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9">
                                        <div class="tawk-area">
                                            <textarea name="street" placeholder="Enter Street Address"> {{ $data->street }} </textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row justify-content-center">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Phone') }} *
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9">
                                        <input type="text" class="input-field" placeholder="{{ __('Enter Phone') }}"
                                            name="phone" value="{{ $data->phone }}">
                                    </div>
                                </div>

                                <div class="row justify-content-center">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Fax') }} *
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9">
                                        <input type="text" class="input-field" placeholder="{{ __('Enter Fax') }}"
                                            name="fax" value="{{ $data->fax }}">
                                    </div>
                                </div>


                                <div class="row justify-content-center">
                                    <div class="col-lg-3">
                                        <div class="left-area">

                                        </div>
                                    </div>
                                    <div class="col-lg-9">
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
