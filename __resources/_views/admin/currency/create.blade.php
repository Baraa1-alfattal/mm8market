@extends('layouts.load')

@section('content')
    <div class="content-area">

        <div class="add-product-content1">
            <div class="row">
                <div class="col-lg-12">
                    <div class="product-description">
                        <div class="body-area">
                            @include('includes.admin.form-error')
                            <form id="geniusformdata" action="{{ route('admin-currency-create') }}" method="POST"
                                enctype="multipart/form-data">
                                {{ csrf_field() }}

                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Name') }}*</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="name"
                                                placeholder="{{ __('Enter Currency Name') }}" required="" value="">
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="en" data-name="name"></span>
                                        </div>
                                        @if ($errors->has('name'))
                                            <p class="text-danger mb-0">{{ $errors->first('name') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Name') }} AR*</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="name_ar"
                                                placeholder="{{ __('Enter Currency Name') }}" required="" value="">
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="ar" data-name="name"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Name') }} TR*</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="name_tr"
                                                placeholder="{{ __('Enter Currency Name') }}" required="" value="">
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="tr" data-name="name"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Name') }} FR*</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="name_fr"
                                                placeholder="{{ __('Enter Currency Name') }}" required="" value="">
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="fr" data-name="name"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Name') }} CH*</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="name_ch"
                                                placeholder="{{ __('Enter Currency Name') }}" required="" value="">
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="ch" data-name="name"></span>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Sign') }} *</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <input type="text" class="input-field" name="sign"
                                            placeholder="{{ __('Enter Currency Sign') }}" required="" value="">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Value') }} *</h4>
                                            <small>{{ __('(Please Enter The Value For 1 USD = ?)') }}</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <input type="text" class="input-field" name="value"
                                            placeholder="{{ __('Enter Currency Value') }}" required="" value="">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">

                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <button class="addProductSubmit-btn"
                                            type="submit">{{ __('Create Currency') }}</button>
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
