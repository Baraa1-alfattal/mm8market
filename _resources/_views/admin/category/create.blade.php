@extends('layouts.load')

@section('content')
    <div class="content-area">

        <div class="add-product-content1">
            <div class="row">
                <div class="col-lg-12">
                    <div class="product-description">
                        <div class="body-area">
                            @include('includes.admin.form-error')
                            <form id="geniusformdata" action="{{ route('admin-cat-create') }}" method="POST"
                                enctype="multipart/form-data">
                                {{ csrf_field() }}

                                <div class="row translate-container">
                                    <div class="col-lg-4 align-self-center">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Name') }} EN* </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field"
                                            placeholder="{{ __('Enter Name') }}" name="name" required="">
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
                                            <p class="sub-heading">{{ __('In English') }}</p>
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
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="checkbox-wrapper">
                                            <input type="checkbox" name="is_featured" class="checkclick"
                                                id="is_featured" value="1">
                                            <label for="is_featured">{{ __('Allow Featured Category') }}</label>
                                        </div>

                                    </div>
                                </div>

                                <div class="showbox">

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="left-area">
                                                <h4 class="heading">{{ __('Set Feature Image') }} *</h4>
                                            </div>
                                        </div>
                                        <div class="col-lg-7">
                                            <div class="img-upload">
                                                <div id="image-preview" class="img-preview"
                                                    style="background: url({{ asset('assets/admin/images/upload.png') }});">
                                                    <label for="image-upload" class="img-label"><i
                                                            class="icofont-upload-alt"></i>{{ __('Upload Image') }}</label>
                                                    <input type="file" name="image" class="img-upload">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>



                                <br>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">

                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <button class="addProductSubmit-btn"
                                            type="submit">{{ __('Create Category') }}</button>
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
