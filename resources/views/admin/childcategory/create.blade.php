@extends('layouts.load')

@section('content')
    <div class="content-area">

        <div class="add-product-content1">
            <div class="row">
                <div class="col-lg-12">
                    <div class="product-description">
                        <div class="body-area">
                            @include('includes.admin.form-error')
                            <form id="geniusformdata" action="{{ route('admin-childcat-create') }}" method="POST"
                                enctype="multipart/form-data">
                                {{ csrf_field() }}

                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Category') }} *</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <select id="cat" required="">
                                            <option value="">{{ __('Select Category') }}</option>
                                            @foreach ($cats as $cat)
                                                <option data-href="{{ route('admin-subcat-load', $cat->id) }}"
                                                    value="{{ $cat->id }}">{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Sub Category') }} *</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <select id="subcat" name="subcategory_id" required="" disabled=""></select>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 align-self-center">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Name') }} EN* </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field" placeholder="{{ __('Enter Name') }}"
                                            name="name" required="">
                                        <span class="fa fa-language hand translate-text ml-2 align-self-center "
                                            title="Click to translate other fields according to this field" data-from="en"
                                            data-name="name"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 align-self-center">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Name') }} AR* </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field"
                                            placeholder="{{ __('Enter Name (AR)') }}" name="name_ar" required="">
                                        <span class="fa fa-language hand translate-text ml-2 align-self-center"
                                            title="Click to translate other fields according to this field" data-from="ar"
                                            data-name="name"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 align-self-center">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Name') }} TR* </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field"
                                            placeholder="{{ __('Enter Name (TR)') }}" name="name_tr" required="">
                                        <span class="fa fa-language hand translate-text ml-2 align-self-center"
                                            title="Click to translate other fields according to this field" data-from="tr"
                                            data-name="name"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 align-self-center">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Name') }} FR* </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field"
                                            placeholder="{{ __('Enter Name (FR)') }}" name="name_fr" required="">
                                        <span class="fa fa-language hand translate-text ml-2 align-self-center"
                                            title="Click to translate other fields according to this field" data-from="fr"
                                            data-name="name"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 align-self-center">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Name') }} CH* </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field"
                                            placeholder="{{ __('Enter Name (CH)') }}" name="name_ch" required="">
                                        <span class="fa fa-language hand translate-text ml-2 align-self-center"
                                            title="Click to translate other fields according to this field" data-from="ch"
                                            data-name="name"></span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Slug') }} *</h4>
                                            <p class="sub-heading">{{ __('(In English)') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <input type="text" class="input-field" name="slug"
                                            placeholder="{{ __('Enter Slug') }}" required="" value="">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Set Icon') }} *</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="img-upload">
                                            <div id="image-preview" class="img-preview"
                                                style="background: url({{ asset('assets/admin/images/upload.png') }});">
                                                <label for="image-upload" class="img-label" id="image-label"><i
                                                        class="icofont-upload-alt"></i>{{ __('Upload Icon') }}</label>
                                                <input type="file" name="photo" class="img-upload" id="image-upload">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                
                                
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Commission') }} *</h4>
                                            <p class="sub-heading">{{ __('Default is 0') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <input type="number" class="input-field" name="commission_value"
                                            placeholder="{{ __('Enter Commission Value') }}" value="">
                                    </div>
                                </div>

                                <br>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">

                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <button class="addProductSubmit-btn" type="submit">{{ __('Create') }}</button>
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
