@extends('layouts.admin')

@section('content')
    <div class="content-area">

        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('Edit Payment') }} <a class="add-btn" href="{{ url()->previous() }}"><i
                                class="fas fa-arrow-left"></i> {{ __('Back') }}</a></h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('Payment Settings') }} </a>
                        </li>
                        <li>
                            <a href="{{ route('admin-payment-edit', $data->id) }}">{{ __('Edit') }}</a>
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
                            <form id="geniusform" action="{{ route('admin-payment-update', $data->id) }}" method="POST"
                                enctype="multipart/form-data">
                                {{ csrf_field() }}

                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Title') }} EN*</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="title"
                                                placeholder="{{ __('Title') }}" required=""
                                                value="{{ $data->title }}">
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="en" data-name="title"></span>
                                        </div>
                                        @if ($errors->has('title'))
                                            <p class="text-danger mb-0">{{ $errors->first('title') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Title') }} AR*</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="title_ar"
                                                placeholder="{{ __('Title') }} AR" required="" value="{{ $data->title_ar }}">
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="ar" data-name="title"></span>
                                        </div>
                                        @if ($errors->has('title_ar'))
                                            <p class="text-danger mb-0">{{ $errors->first('title_ar') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Title') }} TR*</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="title_tr"
                                                placeholder="{{ __('Title') }} AR" required="" value="{{ $data->title_tr }}">
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="tr" data-name="title"></span>
                                        </div>
                                        @if ($errors->has('title_tr'))
                                            <p class="text-danger mb-0">{{ $errors->first('title_tr') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Title') }} FR*</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="title_fr"
                                                placeholder="{{ __('Title') }} AR" required="" value="{{ $data->title_fr }}">
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="fr" data-name="title"></span>
                                        </div>
                                        @if ($errors->has('title_fr'))
                                            <p class="text-danger mb-0">{{ $errors->first('title_fr') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Title') }} CH*</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="title_ch"
                                                placeholder="{{ __('Title') }} AR" required="" value="{{ $data->title_ch }}">
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="ch" data-name="title"></span>
                                        </div>
                                        @if ($errors->has('title_ch'))
                                            <p class="text-danger mb-0">{{ $errors->first('title_ch') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Subtitle') }} EN*</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="subtitle"
                                                placeholder="{{ __('Subtitle') }}" required="" value="{{ $data->subtitle }}">
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="en" data-name="subtitle"></span>
                                        </div>
                                        @if ($errors->has('subtitle'))
                                            <p class="text-danger mb-0">{{ $errors->first('subtitle') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Subtitle') }} AR*</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="subtitle_ar"
                                                placeholder="{{ __('Subtitle') }}" required="" value="{{ $data->subtitle_ar }}">
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="ar" data-name="subtitle"></span>
                                        </div>
                                        @if ($errors->has('subtitle_ar'))
                                            <p class="text-danger mb-0">{{ $errors->first('subtitle_ar') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Subtitle') }} TR*</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="subtitle_tr"
                                                placeholder="{{ __('Subtitle') }}" required="" value="{{ $data->subtitle_tr }}">
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="tr" data-name="subtitle"></span>
                                        </div>
                                        @if ($errors->has('subtitle_tr'))
                                            <p class="text-danger mb-0">{{ $errors->first('subtitle_tr') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Subtitle') }} FR*</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="subtitle_fr"
                                                placeholder="{{ __('Subtitle') }}" required="" value="{{ $data->subtitle_fr }}">
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="fr" data-name="subtitle"></span>
                                        </div>
                                        @if ($errors->has('subtitle_fr'))
                                            <p class="text-danger mb-0">{{ $errors->first('subtitle_fr') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Subtitle') }} CH*</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="subtitle_ch"
                                                placeholder="{{ __('Subtitle') }}" required="" value="{{ $data->subtitle_ch }}">
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="ch" data-name="subtitle"></span>
                                        </div>
                                        @if ($errors->has('subtitle_ch'))
                                            <p class="text-danger mb-0">{{ $errors->first('subtitle_ch') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-9 ml-auto flex justify-content-space-between">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Description') }} EN
                                            </h4>
                                        </div>
                                        <div class="right-area">
                                            <span class="fa fa-language hand translate-text"
                                                title="Click to translate other fields according to this field"
                                                data-from="en" data-name="details"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 ml-auto">
                                        <div class="text-editor">
                                            <textarea class="nic-edit-p" name="details" id="details">{!! $data->details !!}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-9 ml-auto flex justify-content-space-between">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Description') }} AR
                                            </h4>
                                        </div>
                                        <div class="right-area">
                                            <span class="fa fa-language hand translate-text"
                                                title="Click to translate other fields according to this field"
                                                data-from="ar" data-name="details"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 ml-auto">
                                        <div class="text-editor">
                                            <textarea class="nic-edit-p" name="details_ar" id="details_ar">{!! $data->details_ar !!}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-9 ml-auto flex justify-content-space-between">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Description') }} TR
                                            </h4>
                                        </div>
                                        <div class="right-area">
                                            <span class="fa fa-language hand translate-text"
                                                title="Click to translate other fields according to this field"
                                                data-from="tr" data-name="details"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 ml-auto">
                                        <div class="text-editor">
                                            <textarea class="nic-edit-p" name="details_tr" id="details_tr">{!! $data->details_tr !!}</textarea>
                                        </div>
                                    </div>
                                </div>


                                <div class="row translate-container">
                                    <div class="col-lg-9 ml-auto flex justify-content-space-between">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Description') }} FR
                                            </h4>
                                        </div>
                                        <div class="right-area">
                                            <span class="fa fa-language hand translate-text"
                                                title="Click to translate other fields according to this field"
                                                data-from="fr" data-name="details"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 ml-auto">
                                        <div class="text-editor">
                                            <textarea class="nic-edit-p" name="details_fr" id="details_fr">{!! $data->details_fr !!}</textarea>
                                        </div>
                                    </div>
                                </div>


                                <div class="row translate-container">
                                    <div class="col-lg-9 ml-auto flex justify-content-space-between">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Description') }} CH
                                            </h4>
                                        </div>
                                        <div class="right-area">
                                            <span class="fa fa-language hand translate-text"
                                                title="Click to translate other fields according to this field"
                                                data-from="ch" data-name="details"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 ml-auto">
                                        <div class="text-editor">
                                            <textarea class="nic-edit-p" name="details_ch" id="details_ch">{!! $data->details_ch !!}</textarea>
                                        </div>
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
