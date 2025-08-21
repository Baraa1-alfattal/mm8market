@extends('layouts.admin')

@section('content')
    <div class="content-area">
        <div class="mr-breadcrumb">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <h4 class="heading d-inline-block">
                        <span class="text-capitalize"></span> {{ __('Categories') }}
                        <a href="{{ url()->previous() }}" class="add-btn"><i class="fas fa-angle-left"></i>
                            {{ __('Back') }}</a>
                    </h4>
                    <ul class="links d-inline-block">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                        </li>
                        <li><a href="javascript:;">{{ __('Mange Attribute') }}</a></li>
                        <li>
                            <a href="#"><span class="text-capitalize"></span> {{ __('Attribute') }}</a>
                        </li>
                        <li><a href="javascript:;">{{ __('Edit') }}</a></li>
                    </ul>

                </div>
            </div>
        </div>
        <div class="product-area">
            <div class="row">
                <div class="col-lg-12">
                    <div class="py-5" id="app">

                        <div class="add-product-content1">
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-10">
                                    <div class="gocover"
                                        style="background: url({{ asset('assets/images/' . $gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);">
                                    </div>
                                    <form id="geniusform" action="{{ route('admin-attr-update', $attr->id) }}"
                                        method="post" enctype="multipart/form-data">
                                        {{ csrf_field() }}

                                        @include('includes.admin.form-both')
                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <label for=""><strong>{{ __('Name') }} EN</strong></label>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="en" data-name="name"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="">
                                                    <input type="text" class="input-field" name="name"
                                                        value="{{ $attr->name }}"
                                                        placeholder="{{ __('Enter Name') }} EN" required>
                                                </div>
                                                @if ($errors->has('name'))
                                                    <p class="text-danger mb-0">{{ $errors->first('name') }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <label for=""><strong>{{ __('Name') }} AR</strong></label>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="ar" data-name="name"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="">
                                                    <input type="text" class="input-field" name="name_ar"
                                                        value="{{ $attr->name_ar }}"
                                                        placeholder="{{ __('Enter Name') }} AR" required>
                                                </div>
                                                @if ($errors->has('name_ar'))
                                                    <p class="text-danger mb-0">{{ $errors->first('name_ar') }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <label for=""><strong>{{ __('Name') }} TR</strong></label>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="tr" data-name="name"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="">
                                                    <input type="text" class="input-field" name="name_tr"
                                                        value="{{ $attr->name_tr }}"
                                                        placeholder="{{ __('Enter Name') }} TR" required>
                                                </div>
                                                @if ($errors->has('name_tr'))
                                                    <p class="text-danger mb-0">{{ $errors->first('name_tr') }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <label for=""><strong>{{ __('Name') }} FR</strong></label>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="fr" data-name="name"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="">
                                                    <input type="text" class="input-field" name="name_fr"
                                                        value="{{ $attr->name_fr }}"
                                                        placeholder="{{ __('Enter Name') }} FR" required>
                                                </div>
                                                @if ($errors->has('name_fr'))
                                                    <p class="text-danger mb-0">{{ $errors->first('name_fr') }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <label for=""><strong>{{ __('Name') }} CH</strong></label>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="ch" data-name="name"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="">
                                                    <input type="text" class="input-field" name="name_ch"
                                                        value="{{ $attr->name_ch }}"
                                                        placeholder="{{ __('Enter Name') }} CH" required>
                                                </div>
                                                @if ($errors->has('name_ch'))
                                                    <p class="text-danger mb-0">{{ $errors->first('name_ch') }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="row" id="optionarea">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for=""><strong>{{ __('Options') }}</strong></label>
                                                    <div class="row mb-2 counterrow" v-for="option in options"
                                                        :key="option.id">
                                                        <div class="col-md-2">
                                                            <input class="input-field optionin" type="text" name="options[]"
                                                                :value="option.name"
                                                                placeholder="{{ __('Option label') }}EN" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input class="input-field optionin" type="text"
                                                                name="options_ar[]" :value="option.name_ar"
                                                                placeholder="{{ __('Option label') }} AR" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input class="input-field optionin" type="text"
                                                                name="options_tr[]" :value="option.name_tr"
                                                                placeholder="{{ __('Option label') }} TR" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input class="input-field optionin" type="text"
                                                                name="options_fr[]" :value="option.name_fr"
                                                                placeholder="{{ __('Option label') }} FR" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input class="input-field optionin" type="text"
                                                                name="options_ch[]" :value="option.name_ch"
                                                                placeholder="{{ __('Option label') }} CH" required>
                                                        </div>

                                                        <div class="col-md-2">
                                                            <button type="button" class="btn btn-danger text-white"
                                                                @click="removeExistingOption(option.id)"><i
                                                                    class="fa fa-times"></i></button>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-2 counterrow" v-for="n in counter"
                                                        :id="'newOption' + n">
                                                        <div class="col-md-2">
                                                            <input class="input-field optionin" type="text" name="options[]"
                                                                value="" placeholder="{{ __('Option label') }} EN"
                                                                required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input class="input-field optionin" type="text"
                                                                name="options_ar[]" value=""
                                                                placeholder="{{ __('Option label') }} AR" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input class="input-field optionin" type="text"
                                                                name="options_tr[]" value=""
                                                                placeholder="{{ __('Option label') }} TR" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input class="input-field optionin" type="text"
                                                                name="options_fr[]" value=""
                                                                placeholder="{{ __('Option label') }} FR" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input class="input-field optionin" type="text"
                                                                name="options_ch[]" value=""
                                                                placeholder="{{ __('Option label') }} CH" required>
                                                        </div>

                                                        <div class="col-md-1">
                                                            <button type="button" class="btn btn-danger text-white"
                                                                @click="removeOption(n)"><i
                                                                    class="fa fa-times"></i></button>
                                                        </div>
                                                    </div>
                                                    <button type="button" class="btn btn-success text-white"
                                                        @click="addOption()"><i class="fa fa-plus"></i>
                                                        {{ __('Add Option') }}</button>
                                                    @if ($errors->has('options.*') || $errors->has('options'))
                                                        <p class="text-danger mb-0">{{ $errors->first('options.*') }}</p>
                                                        <p class="text-danger mb-0">{{ $errors->first('options') }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row mt-1">
                                            <div class="col-lg-12">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" id="priceStatus1" name="price_status"
                                                        class="custom-control-input"
                                                        {{ $attr->price_status == 1 ? 'checked' : '' }} value="1">
                                                    <label class="custom-control-label" for="priceStatus1">Allow Price
                                                        Field</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-4">
                                            <div class="col-lg-12">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" id="detailsStatus1" name="details_status"
                                                        class="custom-control-input"
                                                        {{ $attr->details_status == 1 ? 'checked' : '' }} value="1">
                                                    <label class="custom-control-label" for="detailsStatus1">Show on Details
                                                        Page</label>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="text-left">
                                            <button type="submit"
                                                class="btn btn-primary addProductSubmit-btn">{{ __('UPDATE FIELD') }}</button>
                                        </div>
                                    </form>

                                </div>
                                <div class="col-md-1"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                options: [],
                counter: 0
            },
            created() {
                $.get("{{ route('admin-attr-options', $attr->id) }}", (data) => {
                    for (var i = 0; i < data.length; i++) {
                        this.options.push(data[i]);
                    }
                });
            },
            methods: {
                addOption() {
                    this.counter++;
                },
                removeExistingOption(optionid) {
                    for (var i = 0; i < this.options.length; i++) {
                        if (this.options[i].id == optionid) {
                            this.options.splice(i, 1);
                        }
                    }
                },
                removeOption(n) {
                    $("#newOption" + n).remove();
                }
            }
        })
    </script>
@endsection
