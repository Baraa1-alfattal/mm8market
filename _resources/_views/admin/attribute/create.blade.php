@extends('layouts.load')

@section('content')
    <div class="content-area" id="app">

        <div class="add-product-content1">
            <div class="row">
                <div class="col-lg-12">
                    <div class="product-description">
                        <div class="body-area">
                            @include('includes.admin.form-error')
                            <form id="geniusformdata" action="{{ route('admin-attr-store') }}" method="POST"
                                enctype="multipart/form-data">
                                {{ csrf_field() }}

                                <input type="hidden" name="type" value="{{ $type }}">
                                <input type="hidden" name="category_id" value="{{ $data->id }}">

                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Name') }} EN</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="name"
                                                placeholder="{{ __('Enter Name') }} EN" required>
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
                                        <label for=""><strong>{{ __('Name') }} AR</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="name_ar"
                                                placeholder="{{ __('Enter Name') }} AR" required>
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="ar" data-name="name"></span>
                                        </div>
                                        @if ($errors->has('name_ar'))
                                            <p class="text-danger mb-0">{{ $errors->first('name_ar') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Name') }} TR</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="name_tr"
                                                placeholder="{{ __('Enter Name') }} TR" required>
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="tr" data-name="name"></span>
                                        </div>
                                        @if ($errors->has('name_tr'))
                                            <p class="text-danger mb-0">{{ $errors->first('name_tr') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Name') }} FR</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="name_fr"
                                                placeholder="{{ __('Enter Name') }} FR" required>
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="fr" data-name="name"></span>
                                        </div>
                                        @if ($errors->has('name_fr'))
                                            <p class="text-danger mb-0">{{ $errors->first('name_fr') }}</p>
                                        @endif
                                    </div>
                                </div>


                                <div class="row translate-container">
                                    <div class="col-lg-4 text-right">
                                        <label for=""><strong>{{ __('Name') }} CH</strong></label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="flex justify-content-space-between">
                                            <input type="text" class="input-field" name="name_ch"
                                                placeholder="{{ __('Enter Name') }} CH" required>
                                            <span class="fa fa-language hand translate-text ml-2"
                                                title="Click to translate other fields according to this field"
                                                data-from="ch" data-name="name"></span>
                                        </div>
                                        @if ($errors->has('name_ch'))
                                            <p class="text-danger mb-0">{{ $errors->first('name_ch') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <br>


                                <div class="row" v-if="counter > 0" id="optionarea">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Options') }} *</h4>
                                                </div>
                                            </div>
                                            <div class="row mb-2 counterrow" v-for="n in counter" :id="'counterrow' + n">
                                                <div class="col-lg-2 pl-0">
                                                    <input :id="'optionfield' + n" type="text" class="input-field"
                                                        name="options[]" value="" placeholder="Option label" required>
                                                </div>
                                                <div class="col-lg-2 pl-0">
                                                    <input :id="'optionfield' + n" type="text" class="input-field"
                                                        name="options_ar[]" value="" placeholder="Option label AR" required>
                                                </div>
                                                <div class="col-lg-2 pl-0">
                                                    <input :id="'optionfield' + n" type="text" class="input-field"
                                                        name="options_tr[]" value="" placeholder="Option label TR" required>
                                                </div>
                                                <div class="col-lg-2 pl-0">
                                                    <input :id="'optionfield' + n" type="text" class="input-field"
                                                        name="options_fr[]" value="" placeholder="Option label FR" required>
                                                </div>
                                                <div class="col-lg-2 pl-0">
                                                    <input :id="'optionfield' + n" type="text" class="input-field"
                                                        name="options_ch[]" value="" placeholder="Option label CH" required>
                                                </div>
                                                <div class="col-lg-2 text-right">
                                                    <button type="button" class="btn btn-danger text-white"
                                                        @click="removeOption(n)"><i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-7 offset-lg-4">
                                                    <button type="button" class="btn btn-success text-white"
                                                        @click="addOption()"><i class="fa fa-plus"></i> Add
                                                        Option</button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-lg-7 offset-lg-4">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" id="priceStatus1" name="price_status"
                                                class="custom-control-input" checked value="1">
                                            <label class="custom-control-label" for="priceStatus1">Allow Price Field</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-7 offset-lg-4">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" id="detailsStatus1" name="details_status"
                                                class="custom-control-input" checked value="1">
                                            <label class="custom-control-label" for="detailsStatus1">Show on Details
                                                Page</label>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="left-area">

                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <button class="addProductSubmit-btn"
                                            type="submit">{{ __('Create Attribute') }}</button>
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
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                counter: 1
            },
            methods: {
                addOption() {
                    $("#optionarea").addClass('d-block');
                    this.counter++;
                },
                removeOption(n) {
                    $("#counterrow" + n).remove();
                    if ($(".counterrow").length == 0) {
                        this.counter = 0;
                    }
                }
            }
        })
    </script>
@endsection
