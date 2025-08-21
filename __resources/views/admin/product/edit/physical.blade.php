@extends('layouts.admin')
@section('styles')
    <link href="{{ asset('assets/admin/css/product.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/admin/css/jquery.Jcrop.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/admin/css/Jcrop-style.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
        integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
@endsection
@section('content')
    <div class="content-area">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading"> {{ __('Edit Product') }} <a class="add-btn" href="{{ url()->previous() }}"><i
                                class="fas fa-arrow-left"></i> {{ __('Back') }}</a></h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                        </li>
                        <li>
                            <a href="{{ route('admin-prod-index') }}">{{ __('Products') }} </a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('Physical Product') }}</a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('Edit') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <form id="geniusform" action="{{ route('admin-prod-update', $data->id) }}" method="POST"
            enctype="multipart/form-data">
            {{ csrf_field() }}

            <div class="row">
                <div class="col-lg-8">

                    <div class="add-product-content">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="product-description">
                                    <div class="body-area">

                                        <div class="gocover"
                                            style="background: url({{ asset('assets/images/' . $gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);">
                                        </div>


                                        @include('includes.admin.form-both')

                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Product Name') }}* </h4>
                                                    <p class="sub-heading">
                                                        EN</p>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="en" data-name="name"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                    placeholder="{{ __('Enter Product Name') }}" name="name"
                                                    required="" value="{{ $data->name }}">
                                            </div>
                                        </div>

                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Product Name') }}* </h4>
                                                    <p class="sub-heading">AR</p>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="ar" data-name="name"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                    placeholder="{{ __('Enter Product Name') }}" name="name_ar"
                                                    value="{{ $data->name_ar }}">
                                            </div>
                                        </div>

                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Product Name') }} </h4>
                                                    <p class="sub-heading">TR</p>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="tr" data-name="name"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                    placeholder="{{ __('Enter Product Name') }}" name="name_tr"
                                                    value="{{ $data->name_tr }}">
                                            </div>
                                        </div>


                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Product Name') }} </h4>
                                                    <p class="sub-heading">FR</p>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="fr" data-name="name"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                    placeholder="{{ __('Enter Product Name') }}" name="name_fr"
                                                    value="{{ $data->name_fr }}">
                                            </div>
                                        </div>

                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Product Name') }} </h4>
                                                    <p class="sub-heading">CH</p>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="ch" data-name="name"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                    placeholder="{{ __('Enter Product Name') }}" name="name_ch"
                                                    value="{{ $data->name_ch }}">
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Product Barcode') }}* </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                    placeholder="{{ __('Enter Product Barcode') }}" name="barcode"
                                                    required="" value="{{ $data->barcode }}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Product Sku') }}* </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                    placeholder="{{ __('Enter Product Sku') }}" name="sku"
                                                    required="" value="{{ $data->sku }}">

                                                <div class="checkbox-wrapper">
                                                    <input type="checkbox" name="product_condition_check"
                                                        class="checkclick" id="conditionCheck" value="1"
                                                        {{ $data->product_condition != 0 ? 'checked' : '' }}>
                                                    <label
                                                        for="conditionCheck">{{ __('Allow Product Condition') }}</label>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="{{ $data->product_condition == 0 ? 'showbox' : '' }}">

                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading">{{ __('Product Condition') }}*</h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <select name="product_condition">
                                                        <option value="2"
                                                            {{ $data->product_condition == 2 ? 'selected' : '' }}>
                                                            {{ __('New') }}</option>
                                                        <option value="1"
                                                            {{ $data->product_condition == 1 ? 'selected' : '' }}>
                                                            {{ __('Used') }}</option>
                                                    </select>
                                                </div>

                                            </div>


                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Category') }}*</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <select id="cat" name="category_id" required="">
                                                    <option>{{ __('Select Category') }}</option>

                                                    @foreach ($cats as $cat)
                                                        <option data-href="{{ route('admin-subcat-load', $cat->id) }}"
                                                            value="{{ $cat->id }}"
                                                            {{ $cat->id == $data->category_id ? 'selected' : '' }}>
                                                            {{ $cat->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Sub Category') }}*</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <select id="subcat" name="subcategory_id">
                                                    <option value="">{{ __('Select Sub Category') }}</option>
                                                    @if ($data->subcategory_id == null)
                                                        @foreach ($data->category->subs as $sub)
                                                            <option
                                                                data-href="{{ route('admin-childcat-load', $sub->id) }}"
                                                                value="{{ $sub->id }}">{{ $sub->name }}</option>
                                                        @endforeach
                                                    @else
                                                        @foreach ($data->category->subs as $sub)
                                                            <option
                                                                data-href="{{ route('admin-childcat-load', $sub->id) }}"
                                                                value="{{ $sub->id }}"
                                                                {{ $sub->id == $data->subcategory_id ? 'selected' : '' }}>
                                                                {{ $sub->name }}</option>
                                                        @endforeach
                                                    @endif


                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Child Category') }}*</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <select id="childcat" name="childcategory_id"
                                                    {{ $data->subcategory_id == null ? 'disabled' : '' }}>
                                                    <option value="">{{ __('Select Child Category') }}</option>
                                                    @if ($data->subcategory_id != null)
                                                        @if ($data->childcategory_id == null)
                                                            @foreach ($data->subcategory->childs as $child)
                                                                <option value="{{ $child->id }}">{{ $child->name }}
                                                                </option>
                                                            @endforeach
                                                        @else
                                                            @foreach ($data->subcategory->childs as $child)
                                                                <option value="{{ $child->id }} "
                                                                    {{ $child->id == $data->childcategory_id ? 'selected' : '' }}>
                                                                    {{ $child->name }}</option>
                                                            @endforeach
                                                        @endif
                                                    @endif
                                                </select>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-md-12">
                                                <a href="#" class="add-btn open-attribute-modal">
                                                    {{ __('Attributes') }}
                                                </a>
                                            </div>
                                        </div>
                                        @php
                                            $selectedAttrs = json_decode($data->attributes, true);
                                            // dd($selectedAttrs);
                                        @endphp


                                        {{-- Attributes of category starts --}}
                                        <!--<div id="catAttributes">
                                                                 @php
                                                                     $catAttributes = !empty($data->category->attributes) ? $data->category->attributes : '';
                                                                 @endphp
                                                                 @if (!empty($catAttributes))
                                                                  @foreach ($catAttributes as $catAttribute)
    <div class="row">
                                                                    <div class="col-lg-12">
                                                                      <div class="left-area">
                                                                       <h4 class="heading">{{ $catAttribute->name }} *</h4>
                                                                      </div>
                                                                    </div>
                                                                    <div class="col-lg-12">
                                                                     @php
                                                                         $i = 0;
                                                                     @endphp
                                                                     @foreach ($catAttribute->attribute_options as $optionKey => $option)
    @php
        $inName = $catAttribute->input_name;
        $checked = 0;
    @endphp


                                                                      <div class="row">
                                                                       <div class="col-lg-5">
                                                                        <div class="custom-control custom-checkbox">
                                                      <input type="checkbox" id="{{ $catAttribute->input_name }}{{ $option->id }}" name="{{ $catAttribute->input_name }}[]" value="{{ $option->name }}" class="custom-control-input attr-checkbox"
                                                      @if (is_array($selectedAttrs) && array_key_exists($catAttribute->input_name, $selectedAttrs)) @if (is_array($selectedAttrs["$inName"]['values']) && in_array($option->name, $selectedAttrs["$inName"]['values']))
		 																					 checked
																							 @php
																							 	$checked = 1;
																							 @endphp @endif
                                                      @endif
                                                      >
                                                      <label class="custom-control-label" for="{{ $catAttribute->input_name }}{{ $option->id }}">{{ $option->name }}</label>
                                                      </div>
                                                                       </div>

                                                                       <div class="col-lg-7 {{ $catAttribute->price_status == 0 ? 'd-none' : '' }}">
                                                                         <div class="row">
                                                                          <div class="col-2">
                                                                            +
                                                                          </div>
                                                                          <div class="col-10">
                                                                            <div class="price-container">
                                                                             <span class="price-curr">{{ $sign->sign }}</span>
                                                                             <input type="text" class="input-field price-input" id="{{ $catAttribute->input_name }}{{ $option->id }}_price" data-name="{{ $catAttribute->input_name }}_price[]" placeholder="0.00 (Additional Price)" value="{{ !empty($selectedAttrs["$inName"]['prices'][$i]) && $checked == 1 ? $selectedAttrs["$inName"]['prices'][$i] : '' }}">
                                                                            </div>
                                                                          </div>
                                                                         </div>
                                                                       </div>
                                                                      </div>


                                                                      @php
                                                                          if ($checked == 1) {
                                                                              $i++;
                                                                          }
                                                                      @endphp
    @endforeach
                                                                    </div>

                                                                   </div>
    @endforeach
                                                                 @endif
                                                                </div>-->
                                        {{-- Attributes of category ends --}}


                                        {{-- Attributes of subcategory starts --}}
                                        <!--<div id="subcatAttributes">
                                                                 @php
                                                                     $subAttributes = !empty($data->subcategory->attributes) ? $data->subcategory->attributes : '';
                                                                 @endphp
                                                                 @if (!empty($subAttributes))
                                                                  @foreach ($subAttributes as $subAttribute)
    <div class="row">
                                                                    <div class="col-lg-12">
                                                                      <div class="left-area">
                                                                       <h4 class="heading">{{ $subAttribute->name }} *</h4>
                                                                      </div>
                                                                    </div>
                                                                    <div class="col-lg-12">
                                                                      @php
                                                                          $i = 0;
                                                                      @endphp
                                                                      @foreach ($subAttribute->attribute_options as $option)
    @php
        $inName = $subAttribute->input_name;
        $checked = 0;
    @endphp

                                                                       <div class="row">
                                                                       <div class="col-lg-5">
                                                                       <div class="custom-control custom-checkbox">
                                                                       <input type="checkbox" id="{{ $subAttribute->input_name }}{{ $option->id }}" name="{{ $subAttribute->input_name }}[]" value="{{ $option->name }}" class="custom-control-input attr-checkbox"
                                                                       @if (is_array($selectedAttrs) && array_key_exists($subAttribute->input_name, $selectedAttrs)) @php
																			          $inName = $subAttribute->input_name;
																			          @endphp
																			          @if (is_array($selectedAttrs["$inName"]['values']) && in_array($option->name, $selectedAttrs["$inName"]['values']))
																			          checked
																					  @php
																					 	$checked = 1;
																					  @endphp @endif
                                                                       @endif
                                                                       >
                                                                       <label class="custom-control-label" for="{{ $subAttribute->input_name }}{{ $option->id }}">{{ $option->name }}</label>
                                                                       </div>
                                                                       </div>
                                                                       <div class="col-lg-7 {{ $subAttribute->price_status == 0 ? 'd-none' : '' }}">
                                                                       <div class="row">
                                                                       <div class="col-2">
                                                                       +
                                                                       </div>
                                                                       <div class="col-10">
                                                                       <div class="price-container">
                                                                       <span class="price-curr">{{ $sign->sign }}</span>
                                                                       <input type="text" class="input-field price-input" id="{{ $subAttribute->input_name }}{{ $option->id }}_price" data-name="{{ $subAttribute->input_name }}_price[]" placeholder="0.00 (Additional Price)" value="{{ !empty($selectedAttrs["$inName"]['prices'][$i]) && $checked == 1 ? $selectedAttrs["$inName"]['prices'][$i] : '' }}">
                                                                       </div>
                                                                       </div>
                                                                       </div>
                                                                       </div>
                                                                       </div>
                                                                       @php
                                                                           if ($checked == 1) {
                                                                               $i++;
                                                                           }
                                                                       @endphp
    @endforeach

                                                                    </div>
                                                                   </div>
    @endforeach
                                                                 @endif
                                                                </div>-->
                                        {{-- Attributes of subcategory ends --}}


                                        {{-- Attributes of child category starts --}}
                                        <!--<div id="childcatAttributes">
                                                                 @php
                                                                     $childAttributes = !empty($data->childcategory->attributes) ? $data->childcategory->attributes : '';
                                                                 @endphp
                                                                 @if (!empty($childAttributes))
                                                                  @foreach ($childAttributes as $childAttribute)
    <div class="row">
                                                                    <div class="col-lg-12">
                                                                      <div class="left-area">
                                                                       <h4 class="heading">{{ $childAttribute->name }} *</h4>
                                                                      </div>
                                                                    </div>
                                                                    <div class="col-lg-12">
                                                                     @php
                                                                         $i = 0;
                                                                     @endphp
                                                                     @foreach ($childAttribute->attribute_options as $optionKey => $option)
    @php
        $inName = $childAttribute->input_name;
        $checked = 0;
    @endphp
                                                                      <div class="row">
                                                                        <div class="col-lg-5">
                                                                         <div class="custom-control custom-checkbox">
                                                       <input type="checkbox" id="{{ $childAttribute->input_name }}{{ $option->id }}" name="{{ $childAttribute->input_name }}[]" value="{{ $option->name }}" class="custom-control-input attr-checkbox"
                                                       @if (is_array($selectedAttrs) && array_key_exists($childAttribute->input_name, $selectedAttrs)) @php
			 																					$inName = $childAttribute->input_name;
			 																				 @endphp
			 																				 @if (is_array($selectedAttrs["$inName"]['values']) && in_array($option->name, $selectedAttrs["$inName"]['values']))
			 																					 checked
																								 @php
																								 	$checked = 1;
																								 @endphp @endif
                                                       @endif
                                                       >
                                                       <label class="custom-control-label" for="{{ $childAttribute->input_name }}{{ $option->id }}">{{ $option->name }}</label>
                                                       </div>
                                                                       </div>


                                                                        <div class="col-lg-7 {{ $childAttribute->price_status == 0 ? 'd-none' : '' }}">
                                                                         <div class="row">
                                                                          <div class="col-2">
                                                                            +
                                                                          </div>
                                                                           <div class="col-10">
                                                                            <div class="price-container">
                                                                              <span class="price-curr">{{ $sign->sign }}</span>
                                                                              <input type="text" class="input-field price-input" id="{{ $childAttribute->input_name }}{{ $option->id }}_price" data-name="{{ $childAttribute->input_name }}_price[]" placeholder="0.00 (Additional Price)" value="{{ !empty($selectedAttrs["$inName"]['prices'][$i]) && $checked == 1 ? $selectedAttrs["$inName"]['prices'][$i] : '' }}">
                                                                            </div>
                                                                           </div>
                                                                         </div>
                                                                        </div>
                                                                      </div>
                                                                      @php
                                                                          if ($checked == 1) {
                                                                              $i++;
                                                                          }
                                                                      @endphp
    @endforeach
                                                                    </div>

                                                                   </div>
    @endforeach
                                                                 @endif
                                                                </div>-->
                                        {{-- Attributes of child category ends --}}


                                        {{-- <div class="row">
                                            <div class="col-lg-12">
                                                <ul class="list">
                                                    <li>
                                                        <input class="checkclick1" name="shipping_time_check"
                                                            type="checkbox" id="check1" value="1"
                                                            {{ $data->ship != null ? 'checked' : '' }}>
                                                        <label
                                                            for="check1">{{ __('Allow Estimated Shipping Time') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div> --}}

                                        {{--

                                        <div class="{{ $data->ship != null ? '' : 'showbox' }}">

                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading">
                                                            {{ __('Product Estimated Shipping Time') }}* </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <input type="text" class="input-field"
                                                        placeholder="{{ __('Estimated Shipping Time') }}" name="ship"
                                                        value="{{ $data->ship == null ? '' : $data->ship }}">
                                                </div>
                                            </div>


                                        </div> --}}

                                        <!--	<div class="row">
                                                                 <div class="col-lg-12">
                                                                  <div class="left-area">

                                                                  </div>
                                                                 </div>
                                                                 <div class="col-lg-12">
                                                                  <ul class="list">
                                                                   <li>
                                                                    <input name="size_check" type="checkbox" id="size-check" value="1" {{ !empty($data->size) ? 'checked' : '' }}>
                                                                    <label for="size-check">{{ __('Allow Product Sizes') }}</label>
                                                                   </li>
                                                                  </ul>
                                                                 </div>
                                                                </div>
                                                                 <div class="{{ !empty($data->size) ? '' : 'showbox' }}" id="size-display">
                                                                 <div class="row">
                                                                   <div  class="col-lg-12">
                                                                   </div>
                                                                   <div  class="col-lg-12">
                                                                    <div class="product-size-details" id="size-section">
                                                                     @if (!empty($data->size))
                                                                     @foreach ($data->size as $key => $data1)
    <div class="size-area">
                                                                      <span class="remove size-remove"><i class="fas fa-times"></i></span>
                                                                      <div  class="row">
                                                                        <div class="col-md-4 col-sm-6">
                                                                         <label>
                                                                          {{ __('Size Name') }} :
                                                                          <span>
                                                                           {{ __('(eg. S,M,L,XL,XXL,3XL,4XL)') }}
                                                                          </span>
                                                                         </label>
                                                                         <input type="text" name="size[]" class="input-field" placeholder="Size Name" value="{{ $data->size[$key] }}">
                                                                        </div>
                                                                        <div class="col-md-4 col-sm-6">
                                                                          <label>
                                                                           {{ __('Size Qty') }} :
                                                                           <span>
                                                                            {{ __('(Number of quantity of this size)') }}
                                                                           </span>
                                                                          </label>
                                                                         <input type="number" name="size_qty[]" class="input-field" placeholder="Size Qty" min="1" value="{{ optional($data->size_qty)[$key] }}">
                                                                        </div>
                                                                        <div class="col-md-4 col-sm-6">
                                                                          <label>
                                                                           {{ __('Size Price') }} :
                                                                           <span>
                                                                            {{ __('(This price will be added with base price)') }}
                                                                           </span>
                                                                          </label>
                                                                         <input type="number" name="size_price[]" class="input-field" placeholder="{{ __('Size Price') }}" min="0" value="{{ round(optional($data->size_price)[$key] * $sign->value, 2) }}">
                                                                        </div>
                                                                       </div>
                                                                      </div>
    @endforeach
@else
    <div class="size-area">
                                                                      <span class="remove size-remove"><i class="fas fa-times"></i></span>
                                                                      <div  class="row">
                                                                        <div class="col-md-4 col-sm-6">
                                                                         <label>
                                                                          {{ __('Size Name') }} :
                                                                          <span>
                                                                           {{ __('(eg. S,M,L,XL,XXL,3XL,4XL)') }}
                                                                          </span>
                                                                         </label>
                                                                         <input type="text" name="size[]" class="input-field" placeholder="Size Name">
                                                                        </div>
                                                                        <div class="col-md-4 col-sm-6">
                                                                          <label>
                                                                           {{ __('Size Qty') }} :
                                                                           <span>
                                                                            {{ __('(Number of quantity of this size)') }}
                                                                           </span>
                                                                          </label>
                                                                         <input type="number" name="size_qty[]" class="input-field" placeholder="Size Qty" value="1" min="1">
                                                                        </div>
                                                                        <div class="col-md-4 col-sm-6">
                                                                          <label>
                                                                           {{ __('Size Price') }} :
                                                                           <span>
                                                                            {{ __('(This price will be added with base price)') }}
                                                                           </span>
                                                                          </label>
                                                                         <input type="number" name="size_price[]" class="input-field" placeholder="Size Price" value="0" min="0">
                                                                        </div>
                                                                       </div>
                                                                      </div>
                                                                     @endif
                                                                    </div>

                                                                    <a href="javascript:;" id="size-btn" class="add-more"><i class="fas fa-plus"></i>{{ __('Add More Size') }} </a>
                                                                   </div>
                                                                 </div>
                                                                </div>

                                                                <div class="row">
                                                                 <div class="col-lg-12">
                                                                  <div class="left-area">

                                                                  </div>
                                                                 </div>
                                                                 <div class="col-lg-12">
                                                                  <ul class="list">
                                                                   <li>
                                                                    <input class="checkclick1" name="color_check" type="checkbox" id="check3" value="1" {{ !empty($data->color) ? 'checked' : '' }}>
                                                                    <label for="check3">{{ __('Allow Product Colors') }}</label>
                                                                   </li>
                                                                  </ul>
                                                                 </div>
                                                                </div>



                                                          <div class="{{ !empty($data->color) ? '' : 'showbox' }}">

                                                                 <div class="row">
                                                                  @if (!empty($data->color))
                                                                   <div  class="col-lg-12">
                                                                    <div class="left-area">
                                                                     <h4 class="heading">
                                                                      {{ __('Product Colors') }}*
                                                                     </h4>
                                                                     <p class="sub-heading">
                                                                      {{ __('(Choose Your Favorite Colors)') }}
                                                                     </p>
                                                                    </div>
                                                                   </div>
                                                                   <div  class="col-lg-12">
                                                                     <div class="select-input-color" id="color-section">
                                                                      @foreach ($data->color as $key => $data1)
    <div class="color-area">
                                                                       <span class="remove color-remove"><i class="fas fa-times"></i></span>
                                                               <div class="input-group colorpicker-component cp">
                                                               <input type="text" name="color[]" value="{{ $data->color[$key] }}"  class="input-field cp"/>
                                                               <span class="input-group-addon"><i></i></span>
                                                               </div>
                                                               </div>
    @endforeach
                                                               </div>
                                                                     <a href="javascript:;" id="color-btn" class="add-more mt-4 mb-3"><i class="fas fa-plus"></i>{{ __('Add More Color') }} </a>
                                                                   </div>
@else
    <div  class="col-lg-12">
                                                                    <div class="left-area">
                                                                     <h4 class="heading">
                                                                      {{ __('Product Colors') }}*
                                                                     </h4>
                                                                     <p class="sub-heading">
                                                                      {{ __('(Choose Your Favorite Colors)') }}
                                                                     </p>
                                                                    </div>
                                                                   </div>
                                                                   <div  class="col-lg-12">
                                                                     <div class="select-input-color" id="color-section">
                                                                      <div class="color-area">
                                                                       <span class="remove color-remove"><i class="fas fa-times"></i></span>
                                                               <div class="input-group colorpicker-component cp">
                                                               <input type="text" name="color[]" value="#000000"  class="input-field cp"/>
                                                               <span class="input-group-addon"><i></i></span>
                                                               </div>
                                                               </div>
                                                               </div>
                                                                     <a href="javascript:;" id="color-btn" class="add-more mt-4 mb-3"><i class="fas fa-plus"></i>{{ __('Add More Color') }} </a>
                                                                   </div>


                                                                  @endif
                                                                 </div>

                                                          </div>-->



                                        {{-- <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">

                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <ul class="list">
                                                    <li>
                                                        <input class="checkclick1" name="whole_check" type="checkbox"
                                                            id="whole_check" value="1"
                                                            {{ !empty($data->whole_sell_qty) ? 'checked' : '' }}>
                                                        <label
                                                            for="whole_check">{{ __('Allow Product Whole Sell') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div> --}}

                                        {{-- <div class="{{ !empty($data->whole_sell_qty) ? '' : 'showbox' }}">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">

                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="featured-keyword-area">
                                                        <div class="feature-tag-top-filds" id="whole-section">
                                                            @if (!empty($data->whole_sell_qty))

                                                                @foreach ($data->whole_sell_qty as $key => $data1)
                                                                    <div class="feature-area">
                                                                        <span class="remove whole-remove"><i
                                                                                class="fas fa-times"></i></span>
                                                                        <div class="row">
                                                                            <div class="col-lg-6">
                                                                                <input type="number"
                                                                                    name="whole_sell_qty[]"
                                                                                    class="input-field"
                                                                                    placeholder="{{ __('Enter Quantity') }}"
                                                                                    min="0"
                                                                                    value="{{ $data->whole_sell_qty[$key] }}"
                                                                                    required="">
                                                                            </div>

                                                                            <div class="col-lg-6">
                                                                                <input type="number"
                                                                                    name="whole_sell_discount[]"
                                                                                    class="input-field"
                                                                                    placeholder="{{ __('Enter Discount Percentage') }}"
                                                                                    min="0"
                                                                                    value="{{ $data->whole_sell_discount[$key] }}"
                                                                                    required="">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            @else
                                                                <div class="feature-area">
                                                                    <span class="remove whole-remove"><i
                                                                            class="fas fa-times"></i></span>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <input type="number" name="whole_sell_qty[]"
                                                                                class="input-field"
                                                                                placeholder="{{ __('Enter Quantity') }}"
                                                                                min="0">
                                                                        </div>

                                                                        <div class="col-lg-6">
                                                                            <input type="number"
                                                                                name="whole_sell_discount[]"
                                                                                class="input-field"
                                                                                placeholder="{{ __('Enter Discount Percentage') }}"
                                                                                min="0" />
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            @endif
                                                        </div>

                                                        <a href="javascript:;" id="whole-btn" class="add-fild-btn"><i
                                                                class="icofont-plus"></i>
                                                            {{ __('Add More Field') }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> --}}


                                        <div class="{{ !empty($data->size) ? 'showbox' : '' }}" id="stckprod">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading">{{ __('Product Stock Alert') }}</h4>

                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <input name="stock_alert" type="text" class="input-field"
                                                        placeholder="e.g 5" value="{{ $data->stock_alert }}">

                                                    <div class="checkbox-wrapper">
                                                        <input type="checkbox" name="is_delivery_option"
                                                            class="checkclick1" id="allowProductDelivery" value="1"
                                                            {{ $data->is_delivery_option == 0 ? '' : 'checked' }}>
                                                        <label
                                                            for="allowProductDelivery">{{ __('Allow Product Delivery Option') }}</label>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="{{ $data->is_delivery_option == 0 ? 'showbox' : '' }}">

                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading">{{ __('Product Delivery Option') }}*
                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    {{-- <select id="product_measure">
                                                    <option value=""
                                                        {{ $data->measure == null ? 'selected' : '' }}>
                                                        {{ __('None') }}</option>
                                                    <option value="Gram"
                                                        {{ $data->measure == 'Gram' ? 'selected' : '' }}>
                                                        {{ __('Gram') }}</option>
                                                    <option value="Kilogram"
                                                        {{ $data->measure == 'Kilogram' ? 'selected' : '' }}>
                                                        {{ __('Kilogram') }}</option>
                                                    <option value="Litre"
                                                        {{ $data->measure == 'Litre' ? 'selected' : '' }}>
                                                        {{ __('Litre') }}</option>
                                                    <option value="Pound"
                                                        {{ $data->measure == 'Pound' ? 'selected' : '' }}>
                                                        {{ __('Pound') }}</option>
                                                    <option value="Custom"
                                                        {{ in_array($data->measure, explode(',', 'Gram,Kilogram,Litre,Pound')) ? '' : 'selected' }}>
                                                        {{ __('Custom') }}</option>
                                                </select> --}}
                                                    <div class="text-editor">
                                                        <textarea class="nic-edit-p" name="delivery_option" id="delivery_option">{{ $data->is_delivery_option == 0 ? '' : $delivery_option->option }} </textarea>
                                                    </div>
                                                </div>
                                                {{-- <div class="col-lg-6 {{ in_array($data->measure, explode(',', 'Gram,Kilogram,Litre,Pound')) ? 'hidden' : '' }}"
                                                    id="measure">
                                                    <input name="measure" type="text" id="measurement"
                                                        class="input-field" placeholder="Enter Unit"
                                                        value="{{ $data->measure }}">
                                                </div> --}}
                                            </div>

                                        </div>


                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Description') }} EN*
                                                    </h4>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="en" data-name="details"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="text-editor">
                                                    <textarea class="nic-edit-p" name="details" id="details">{{ $data->details }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Description') }} AR*
                                                    </h4>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="ar" data-name="details"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="text-editor">
                                                    <textarea class="nic-edit-p" name="details_ar" id="details_ar">{{ $data->details_ar }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Description') }} TR
                                                    </h4>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="tr" data-name="details"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="text-editor">
                                                    <textarea class="nic-edit-p" id="details_tr" name="details_tr">{{ $data->details_tr }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Description') }} FR
                                                    </h4>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="fr" data-name="details"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="text-editor">
                                                    <textarea class="nic-edit-p" name="details_fr" id="details_fr">{{ $data->details_fr }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Description') }} CH
                                                    </h4>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="ch" data-name="details"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="text-editor">
                                                    <textarea class="nic-edit-p" name="details_ch" id="details_ch">{{ $data->details_ch }}</textarea>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Buy/Return Policy') }} EN*
                                                    </h4>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="en" data-name="policy"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="text-editor">
                                                    <textarea class="nic-edit-p" name="policy" id="policy">{{ $data->policy }}</textarea>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Buy/Return Policy') }} AR*
                                                    </h4>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="ar" data-name="policy"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="text-editor">
                                                    <textarea class="nic-edit-p" name="policy_ar" id="policy_ar">{{ $data->policy_ar }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Buy/Return Policy') }} TR
                                                    </h4>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="tr" data-name="policy"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="text-editor">
                                                    <textarea class="nic-edit-p" name="policy_tr" id="policy_tr">{{ $data->policy_tr }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Buy/Return Policy') }} FR
                                                    </h4>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="fr" data-name="policy"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="text-editor">
                                                    <textarea class="nic-edit-p" name="policy_fr" id="policy_fr">{{ $data->policy_fr }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row translate-container">
                                            <div class="col-lg-12 flex justify-content-space-between">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Buy/Return Policy') }} CH
                                                    </h4>
                                                </div>
                                                <div class="right-area">
                                                    <span class="fa fa-language hand translate-text"
                                                        title="Click to translate other fields according to this field"
                                                        data-from="ch" data-name="policy"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="text-editor">
                                                    <textarea class="nic-edit-p" name="policy_ch" id="policy_ch">{{ $data->policy_ch }}</textarea>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="checkbox-wrapper">
                                                    <input type="checkbox" name="seo_check" value="1"
                                                        class="checkclick" id="allowProductSEO"
                                                        {{ $data->meta_tag != null || strip_tags($data->meta_description) != null ? 'checked' : '' }}>
                                                    <label for="allowProductSEO">{{ __('Allow Product SEO') }}</label>
                                                </div>
                                            </div>
                                        </div>



                                        <div
                                            class="{{ $data->meta_tag == null && strip_tags($data->meta_description) == null ? 'showbox' : '' }}">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading">{{ __('Meta Tags') }} *</h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <ul id="metatags" class="myTags">
                                                        @if (!empty($data->meta_tag))
                                                            @foreach ($data->meta_tag as $element)
                                                                <li>{{ $element }}</li>
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading">
                                                            {{ __('Meta Description') }} *
                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="text-editor">
                                                        <textarea name="meta_description" class="input-field" placeholder="{{ __('Details') }}">{{ $data->meta_description }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Lama Edit --}}
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ $langg->lang835 }} </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                    placeholder="{{ $langg->lang835 }}" name="width"
                                                    value="{{ $data->width }}">

                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ $langg->lang836 }} </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                    placeholder="{{ $langg->lang836 }}" name="height"
                                                    value="{{ $data->height }}">

                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ $langg->lang837 }} </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                    placeholder="{{ $langg->lang837 }}" name="weight"
                                                    value="{{ $data->weight }}">

                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12 text-center">
                                                <button class="addProductSubmit-btn"
                                                    type="submit">{{ __('Save') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">

                    <div class="add-product-content">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="product-description">
                                    <div class="body-area">


                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Feature Image') }} *</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">

                                                <div class="panel panel-body">
                                                    <div class="span4 cropme text-center" id="landscape"
                                                        style="width: 100%; height: 285px; border: 1px dashed #ddd; background: #f1f1f1;">
                                                        <a href="javascript:;" id="crop-image"
                                                            class="d-inline-block mybtn1">
                                                            <i class="icofont-upload-alt"></i>
                                                            {{ __('Upload Image Here') }}
                                                        </a>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>

                                        <input type="hidden" id="feature_photo" name="photo"
                                            value="{{ $data->photo }}" accept="image/*">

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Gallery Images') }} *
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="javascript" class="set-gallery" data-toggle="modal"
                                                    data-target="#setgallery">
                                                    <input type="hidden" value="{{ $data->id }}">
                                                    <i class="icofont-plus"></i> {{ __('Set Gallery') }}
                                                </a>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Current Price') }}*
                                                    </h4>
                                                    <p class="sub-heading">
                                                        ({{ __('In') }} {{ $sign->name }})
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input name="price" type="number" class="input-field"
                                                    placeholder="e.g 20" step="0.01" min="0"
                                                    value="{{ round($data->price * $sign->value, 2) }}" required="">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Product Previous Price') }}*</h4>
                                                    <p class="sub-heading">{{ __('(Optional)') }}</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input name="previous_price" step="0.01" type="number"
                                                    class="input-field" placeholder="e.g 20"
                                                    value="{{ round($data->previous_price * $sign->value, 2) }}"
                                                    min="0">
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="checkbox-wrapper">
                                                    <input type="checkbox" name="seo_check" value="1"
                                                        class="checkclick" id="allowProductSEO"
                                                        {{ $data->meta_tag != null || strip_tags($data->meta_description) != null ? 'checked' : '' }}>
                                                    <label for="allowProductSEO">{{ __('Allow Product SEO') }}</label>
                                                </div>
                                            </div>
                                        </div>




                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">

                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="featured-keyword-area">
                                                    <div class="left-area">
                                                        <h4 class="heading">{{ __('Feature Tags') }}</h4>
                                                    </div>

                                                    <div class="feature-tag-top-filds" id="feature-section">
                                                        @if (!empty($data->features))

                                                            @foreach ($data->features as $key => $data1)
                                                                <div class="feature-area">
                                                                    <span class="remove feature-remove"><i
                                                                            class="fas fa-times"></i></span>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <input type="text" name="features[]"
                                                                                class="input-field"
                                                                                placeholder="{{ __('Enter Your Keyword') }}"
                                                                                value="{{ $data->features[$key] }}">
                                                                        </div>

                                                                        <div class="col-lg-6">
                                                                            <div
                                                                                class="input-group colorpicker-component cp">
                                                                                <input type="text" name="colors[]"
                                                                                    value="{{ $data->colors[$key] }}"
                                                                                    class="input-field cp" />
                                                                                <span
                                                                                    class="input-group-addon"><i></i></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        @else
                                                            <div class="feature-area">
                                                                <span class="remove feature-remove"><i
                                                                        class="fas fa-times"></i></span>
                                                                <div class="row">
                                                                    <div class="col-lg-6">
                                                                        <input type="text" name="features[]"
                                                                            class="input-field"
                                                                            placeholder="{{ __('Enter Your Keyword') }}">
                                                                    </div>

                                                                    <div class="col-lg-6">
                                                                        <div class="input-group colorpicker-component cp">
                                                                            <input type="text" name="colors[]"
                                                                                value="#000000" class="input-field cp" />
                                                                            <span class="input-group-addon"><i></i></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        @endif
                                                    </div>

                                                    <a href="javascript:;" id="feature-btn" class="add-fild-btn"><i
                                                            class="icofont-plus"></i> {{ __('Add More Field') }}</a>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Tags') }} *</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <ul id="tags" class="myTags">
                                                    @if (!empty($data->tags))
                                                        @foreach ($data->tags as $element)
                                                            <li>{{ $element }}</li>
                                                        @endforeach
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>

    <div class="modal fade" id="setgallery" tabindex="-1" role="dialog" aria-labelledby="setgallery"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">{{ __('Image Gallery') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="top-area">
                        <div class="row">
                            <div class="col-sm-6 text-right">
                                <div class="upload-img-btn">
                                    <form method="POST" enctype="multipart/form-data" id="form-gallery">
                                        {{ csrf_field() }}
                                        <input type="hidden" id="pid" name="product_id" value="">
                                        <input type="file" name="gallery[]" class="hidden" id="uploadgallery"
                                            accept="image/*" multiple>
                                        <label for="image-upload" id="prod_gallery"><i
                                                class="icofont-upload-alt"></i>{{ __('Upload File') }}</label>
                                    </form>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <a href="javascript:;" class="upload-done" data-dismiss="modal"> <i
                                        class="fas fa-check"></i> {{ __('Done') }}</a>
                            </div>
                            <div class="col-sm-12 text-center">(
                                <small>{{ __('You can upload multiple Images.') }}</small> )
                            </div>
                        </div>
                    </div>
                    <div class="gallery-images">
                        <div class="selected-image">
                            <div class="row">


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('admin.product.edit.attribute')
@endsection

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    @include('admin.product.edit.attribute_script')

    <script type="text/javascript">
        // Gallery Section Update

        $(document).on("click", ".set-gallery", function() {
            var pid = $(this).find('input[type=hidden]').val();
            $('#pid').val(pid);
            $('.selected-image .row').html('');
            $.ajax({
                type: "GET",
                url: "{{ route('admin-gallery-show') }}",
                data: {
                    id: pid
                },
                success: function(data) {
                    if (data[0] == 0) {
                        $('.selected-image .row').addClass('justify-content-center');
                        $('.selected-image .row').html('<h3>{{ __('No Images Found.') }}</h3>');
                    } else {
                        $('.selected-image .row').removeClass('justify-content-center');
                        $('.selected-image .row h3').remove();
                        var arr = $.map(data[1], function(el) {
                            return el
                        });

                        for (var k in arr) {
                            $('.selected-image .row').append('<div class="col-sm-6">' +
                                '<div class="img gallery-img">' +
                                '<span class="remove-img"><i class="fas fa-times"></i>' +
                                '<input type="hidden" value="' + arr[k]['id'] + '">' +
                                '</span>' +
                                '<a href="' + '{{ asset('assets/images/galleries') . '/' }}' +
                                arr[
                                    k]['photo'] + '" target="_blank">' +
                                '<img src="' + '{{ asset('assets/images/galleries') . '/' }}' +
                                arr[
                                    k]['photo'] + '" alt="gallery image">' +
                                '</a>' +
                                '</div>' +
                                '</div>');
                        }
                    }

                }
            });
        });


        $(document).on('click', '.remove-img', function() {
            var id = $(this).find('input[type=hidden]').val();
            $(this).parent().parent().remove();
            $.ajax({
                type: "GET",
                url: "{{ route('admin-gallery-delete') }}",
                data: {
                    id: id
                }
            });
        });

        $(document).on('click', '#prod_gallery', function() {
            $('#uploadgallery').click();
        });


        $("#uploadgallery").change(function() {
            $("#form-gallery").submit();
        });

        $(document).on('submit', '#form-gallery', function() {
            $.ajax({
                url: "{{ route('admin-gallery-store') }}",
                method: "POST",
                data: new FormData(this),
                dataType: 'JSON',
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {
                    if (data != 0) {
                        $('.selected-image .row').removeClass('justify-content-center');
                        $('.selected-image .row h3').remove();
                        var arr = $.map(data, function(el) {
                            return el
                        });
                        for (var k in arr) {
                            $('.selected-image .row').append('<div class="col-sm-6">' +
                                '<div class="img gallery-img">' +
                                '<span class="remove-img"><i class="fas fa-times"></i>' +
                                '<input type="hidden" value="' + arr[k]['id'] + '">' +
                                '</span>' +
                                '<a href="' + '{{ asset('assets/images/galleries') . '/' }}' +
                                arr[
                                    k]['photo'] + '" target="_blank">' +
                                '<img src="' + '{{ asset('assets/images/galleries') . '/' }}' +
                                arr[
                                    k]['photo'] + '" alt="gallery image">' +
                                '</a>' +
                                '</div>' +
                                '</div>');
                        }
                    }

                }

            });
            return false;
        });


        // Gallery Section Update Ends
    </script>

    <script src="{{ asset('assets/admin/js/jquery.Jcrop.js') }}"></script>

    <script src="{{ asset('assets/admin/js/jquery.SimpleCropper.js') }}"></script>

    <script type="text/javascript">
        $('.cropme').simpleCropper();
    </script>


    <script type="text/javascript">
        $(document).ready(function() {

            let html =
                `<img src="{{ empty($data->photo) ? asset('assets/images/noimage.png') : (filter_var($data->photo, FILTER_VALIDATE_URL) ? $data->photo : asset('assets/images/products/' . $data->photo)) }}" alt="">`;
            $(".span4.cropme").html(html);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

        });


        $('.ok').on('click', function() {

            setTimeout(
                function() {

                    var img = $('#feature_photo').val();

                    $.ajax({
                        url: "{{ route('admin-prod-upload-update', $data->id) }}",
                        type: "POST",
                        data: {
                            "image": img
                        },
                        success: function(data) {
                            if (data.status) {
                                $('#feature_photo').val(data.file_name);
                            }
                            if ((data.errors)) {
                                for (var error in data.errors) {
                                    $.notify(data.errors[error], "danger");
                                }
                            }
                        }
                    });

                }, 1000);

        });
    </script>

    <script type="text/javascript">
        $('#imageSource').on('change', function() {
            var file = this.value;
            if (file == "file") {
                $('#f-file').show();
                $('#f-link').hide();
            }
            if (file == "link") {
                $('#f-file').hide();
                $('#f-link').show();
            }
        });
    </script>

    <script src="{{ asset('assets/admin/js/product.js') }}"></script>
@endsection
