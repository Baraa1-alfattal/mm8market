@extends('layouts.admin')

@section('content')
    <div class="content-area">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('Edit Post') }} <a class="add-btn"
                            href="{{ route('admin-blog-index') }}"><i class="fas fa-arrow-left"></i>
                            {{ __('Back') }}</a>
                    </h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                        </li>
                        <li><a href="javascript:;">{{ __('Blog') }}</a></li>
                        <li>
                            <a href="{{ route('admin-blog-index') }}">{{ __('Posts') }}</a>
                        </li>
                        <li>
                            <a href="{{ route('admin-blog-edit', $data->id) }}">{{ __('Edit Post') }}</a>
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
                            <form id="geniusform" action="{{ route('admin-blog-update', $data->id) }}" method="POST"
                                enctype="multipart/form-data">
                                {{ csrf_field() }}


                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Category') }}*</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <select name="category_id" required="">
                                            <option value="">{{ __('Select Category') }}</option>
                                            @foreach ($cats as $cat)
                                                <option value="{{ $cat->id }}"
                                                    {{ $data->category_id == $cat->id ? 'selected' : '' }}>
                                                    {{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 align-self-center">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} EN* </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field" placeholder="{{ __('Enter Title') }}"
                                            value="{{ $data->title }}" name="title" required="">
                                        <span class="fa fa-language hand translate-text ml-2 align-self-center "
                                            title="Click to translate other fields according to this field" data-from="en"
                                            data-name="title"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 align-self-center">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} AR* </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field" value="{{ $data->title_ar }}"
                                            placeholder="{{ __('Enter Title (AR)') }}" name="title_ar" required="">
                                        <span class="fa fa-language hand translate-text ml-2 align-self-center"
                                            title="Click to translate other fields according to this field" data-from="ar"
                                            data-name="title"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 align-self-center">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} TR* </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field" value="{{ $data->title_tr }}"
                                            placeholder="{{ __('Enter Title (TR)') }}" name="title_tr" required="">
                                        <span class="fa fa-language hand translate-text ml-2 align-self-center"
                                            title="Click to translate other fields according to this field" data-from="tr"
                                            data-name="title"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 align-self-center">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} FR* </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field" value="{{ $data->title_fr }}"
                                            placeholder="{{ __('Enter Title (FR)') }}" name="title_fr" required="">
                                        <span class="fa fa-language hand translate-text ml-2 align-self-center"
                                            title="Click to translate other fields according to this field" data-from="fr"
                                            data-name="title"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 align-self-center">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} CH* </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field" value="{{ $data->title_ch }}"
                                            placeholder="{{ __('Enter Title (CH)') }}" name="title_ch" required="">
                                        <span class="fa fa-language hand translate-text ml-2 align-self-center"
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
                                                style="background: url({{ $data->photo ? asset('assets/images/blogs/' . $data->photo) : asset('assets/images/noimage.png') }});">
                                                <label for="image-upload" class="img-label" id="image-label"><i
                                                        class="icofont-upload-alt"></i>{{ __('Upload Image') }}</label>
                                                <input type="file" name="photo" class="img-upload" id="image-upload">
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Description') }} EN*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <div class="text-editor">
                                            <textarea class="nic-edit-p" name="details" id="details">{{ $data->details }}</textarea>
                                        </div>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="en"
                                            data-name="details"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Description') }} AR*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <div class="text-editor">
                                            <textarea class="nic-edit-p" name="details_ar" id="details_ar">{{ $data->details_ar }}</textarea>
                                        </div>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="ar"
                                            data-name="details"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Description') }} TR*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <div class="text-editor">
                                            <textarea class="nic-edit-p" name="details_tr" id="details_tr">{{ $data->details_tr }}</textarea>
                                        </div>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="tr"
                                            data-name="details"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Description') }} FR*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <div class="text-editor">
                                            <textarea class="nic-edit-p" name="details_fr" id="details_fr">{{ $data->details_fr }}</textarea>
                                        </div>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="fr"
                                            data-name="details"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">
                                                {{ __('Description') }} CH*
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <div class="text-editor">
                                            <textarea class="nic-edit-p" name="details_ch" id="details_ch">{{ $data->details_ch }}</textarea>
                                        </div>
                                        <span class="fa fa-language hand translate-text ml-2"
                                            title="Click to translate other fields according to this field" data-from="ch"
                                            data-name="details"></span>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Source') }} *</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <input type="text" class="input-field" name="source"
                                            placeholder="{{ __('Source') }}" required="" value="{{ $data->source }}">

                                        <div class="checkbox-wrapper">
                                            <input type="checkbox" name="secheck" class="checkclick"
                                                id="allowProductSEO"
                                                {{ $data->meta_tag != null || strip_tags($data->meta_description) != null ? 'checked' : '' }}>
                                            <label for="allowProductSEO">{{ __('Allow Blog SEO') }}</label>
                                        </div>

                                    </div>
                                </div>

                                <div
                                    class="{{ $data->meta_tag == null && strip_tags($data->meta_description) == null ? 'showbox' : '' }}">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="left-area">
                                                <h4 class="heading">{{ __('Meta Tags') }} *</h4>
                                            </div>
                                        </div>
                                        <div class="col-lg-7">
                                            <ul id="metatags" class="myTags">
                                                @foreach (explode(',', $data->meta_tag) as $element)
                                                    <li>{{ $element }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="left-area">
                                                <h4 class="heading">
                                                    {{ __('Meta Description') }} *
                                                </h4>
                                            </div>
                                        </div>
                                        <div class="col-lg-7">
                                            <div class="text-editor">
                                                <textarea class="input-field" name="meta_description"
                                                    placeholder="{{ __('Meta Description') }}">{{ $data->meta_description }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Tags') }} *</h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <ul id="tags" class="myTags">
                                            @foreach (explode(',', $data->tags) as $element)
                                                <li>{{ $element }}</li>
                                            @endforeach
                                        </ul>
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

@section('scripts')
    <script type="text/javascript">
        {{-- TAGIT --}}

        $("#metatags").tagit({
            fieldName: "meta_tag[]",
            allowSpaces: true
        });

        $("#tags").tagit({
            fieldName: "tags[]",
            allowSpaces: true
        });
        {{-- TAGIT ENDS --}}
    </script>
@endsection
