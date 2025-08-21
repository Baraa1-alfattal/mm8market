@extends('layouts.admin')

@section('content')
    <div class="content-area">


        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('Edit Page') }} <a class="add-btn"
                            href="{{ url()->previous() }}"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a></h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('Menu Page Settings') }} </a>
                        </li>
                        <li>
                            <a href="{{ route('admin-page-index') }}">{{ __('Pages') }}</a>
                        </li>
                        <li>
                            <a href="{{ route('admin-page-edit', $data->id) }}">{{ __('Edit') }}</a>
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


                            <form id="geniusform" action="{{ route('admin-page-update', $data->id) }}" method="POST"
                                enctype="multipart/form-data">
                                {{ csrf_field() }}

                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Title') }} EN*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <input type="text" class="input-field" name="title"
                                            placeholder="{{ __('Title') }}" required="" value="{{ $data->title }}">
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="en"
                                            data-name="title"></span>
                                    </div>
                                </div>


                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Title') }} AR*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <input type="text" class="input-field" name="title_ar"
                                            placeholder="{{ __('Title') }}" required="" value="{{ $data->title_ar }}">
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="ar"
                                            data-name="title"></span>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Title') }} TR*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <input type="text" class="input-field" name="title_tr"
                                            placeholder="{{ __('Title') }}" required="" value="{{ $data->title_tr }}">
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="tr"
                                            data-name="title"></span>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Title') }} FR*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <input type="text" class="input-field" name="title_fr"
                                            placeholder="{{ __('Title') }}" required="" value="{{ $data->title_fr }}">
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="fr"
                                            data-name="title"></span>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Title') }} CH*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <input type="text" class="input-field" name="title_ch"
                                            placeholder="{{ __('Title') }}" required="" value="{{ $data->title_ch }}">
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="ch"
                                            data-name="title"></span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Slug') }} *</h4>
                                            <p class="sub-heading">{{ __('(In English)') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-9">
                                        <input type="text" class="input-field" name="slug"
                                            placeholder="{{ __('Slug') }}" required="" value="{{ $data->slug }}">
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Description') }} EN*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <div class="tawk-area">
                                            <textarea class="nic-edit-p" name="details"
                                                placeholder="{{ __('Description') }}">{{ $data->details }}</textarea>
                                        </div>

                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="ch"
                                            data-name="details"></span>
                                    </div>
                                </div>
                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Description') }} AR*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <div class="tawk-area">
                                            <textarea class="nic-edit-p" name="details_ar"
                                                placeholder="{{ __('Description') }}">{{ $data->details_ar }}</textarea>
                                        </div>

                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="ar"
                                            data-name="details"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Description') }} TR*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <div class="tawk-area">
                                            <textarea class="nic-edit-p" name="details_tr"
                                                placeholder="{{ __('Description') }}">{{ $data->details_tr }}</textarea>
                                        </div>

                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="tr"
                                            data-name="details"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Description') }} FR*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <div class="tawk-area">
                                            <textarea class="nic-edit-p" name="details_fr"
                                                placeholder="{{ __('Description') }}">{{ $data->details_fr }}</textarea>
                                        </div>

                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="fr"
                                            data-name="details"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-3">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Description') }} CH*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 flex">
                                        <div class="tawk-area">
                                            <textarea class="nic-edit-p" name="details_ch"
                                                placeholder="{{ __('Description') }}">{{ $data->details_ch }}</textarea>
                                        </div>

                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="ch"
                                            data-name="details"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                    </div>
                                    <div class="col-lg-9">
                                        <div class="checkbox-wrapper">
                                            <input type="checkbox" name="secheck" class="checkclick"
                                                id="allowProductSEO"
                                                {{ $data->meta_tag != null || strip_tags($data->meta_description) != null ? 'checked' : '' }}>
                                            <label for="allowProductSEO">{{ __('Allow Page SEO') }}</label>
                                        </div>

                                    </div>
                                </div>

                                <div
                                    class="{{ $data->meta_tag == null && strip_tags($data->meta_description) == null ? 'showbox' : '' }}">
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="left-area">
                                                <h4 class="heading">{{ __('Meta Tags') }} *</h4>
                                            </div>
                                        </div>
                                        <div class="col-lg-9">
                                            <ul id="metatags" class="myTags">
                                                @foreach (explode(',', $data->meta_tag) as $element)
                                                    <li>{{ $element }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="left-area">
                                                <h4 class="heading">
                                                    {{ __('Meta Description') }} *
                                                </h4>
                                            </div>
                                        </div>
                                        <div class="col-lg-9">
                                            <div class="text-editor">
                                                <textarea name="meta_description" class="input-field"
                                                    placeholder="{{ __('Meta Description') }}">{{ $data->meta_description }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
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

@section('scripts')
    <script type="text/javascript">
        {{-- TAGIT --}}

        $("#metatags").tagit({
            fieldName: "meta_tag[]",
            allowSpaces: true
        });

        {{-- TAGIT ENDS --}}
    </script>
@endsection
