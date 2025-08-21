@extends('layouts.load')

@section('content')
    <div class="content-area">

        <div class="add-product-content1">
            <div class="row">
                <div class="col-lg-12">
                    <div class="product-description">
                        <div class="body-area">
                            @include('includes.admin.form-error')
                            <form id="geniusformdata" action="{{ route('admin-service-update', $data->id) }}"
                                method="POST" enctype="multipart/form-data">
                                {{ csrf_field() }}


                                <div class="row translate-container">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} EN*</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field" name="title"
                                            placeholder="{{ __('Title') }}" required="" value="{{ $data->title }}">
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="en"
                                            data-name="title"></span>

                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} AR*</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field" name="title_ar"
                                            placeholder="{{ __('Title') }}" required="" value="{{ $data->title_ar }}">
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="ar"
                                            data-name="title"></span>

                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} TR*</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field" name="title_tr"
                                            placeholder="{{ __('Title') }}" required="" value="{{ $data->title_tr }}">
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="tr"
                                            data-name="title"></span>

                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} FR*</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field" name="title_fr"
                                            placeholder="{{ __('Title') }}" required="" value="{{ $data->title_fr }}">
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="fr"
                                            data-name="title"></span>

                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} CH*</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field" name="title_ch"
                                            placeholder="{{ __('Title') }}" required="" value="{{ $data->title_ch }}">
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="ch"
                                            data-name="title"></span>

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Current Featured Image') }} *</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="img-upload">
                                            <div id="image-preview" class="img-preview"
                                                style="background: url({{ $data->photo ? asset('assets/images/services/' . $data->photo) : asset('assets/images/noimage.png') }});">
                                                <label for="image-upload" class="img-label" id="image-label"><i
                                                        class="icofont-upload-alt"></i>{{ __('Upload Image') }}</label>
                                                <input type="file" name="photo" class="img-upload" id="image-upload">
                                            </div>
                                            <p class="text">
                                                {{ __('Prefered Size: (600x600) or Square Sized Image') }}</p>
                                        </div>

                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Description') }} EN*</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <textarea class="input-field" name="details"
                                            placeholder="{{ __('Description') }}">{{ $data->details }}</textarea>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="en"
                                            data-name="details"></span>

                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Description') }} AR*</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <textarea class="input-field" name="details_ar"
                                            placeholder="{{ __('Description') }}">{{ $data->details_ar }}</textarea>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="ar"
                                            data-name="details"></span>

                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Description') }} TR*</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <textarea class="input-field" name="details_tr"
                                            placeholder="{{ __('Description') }}">{{ $data->details_tr }}</textarea>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="tr"
                                            data-name="details"></span>

                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Description') }} FR*</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <textarea class="input-field" name="details_fr"
                                            placeholder="{{ __('Description') }}">{{ $data->details_fr }}</textarea>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="fr"
                                            data-name="details"></span>

                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Description') }} CH*</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <textarea class="input-field" name="details_ch"
                                            placeholder="{{ __('Description') }}">{{ $data->details_ch }}</textarea>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="ch"
                                            data-name="details"></span>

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
