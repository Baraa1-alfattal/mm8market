@extends('layouts.admin')

@section('content')

            <div class="content-area">
              <div class="mr-breadcrumb">
                <div class="row">
                  <div class="col-lg-12">
                      <h4 class="heading">{{ __('Edit Slider') }} <a class="add-btn" href="{{route('admin-sl-index')}}"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a></h4>
                      <ul class="links">
                        <li>
                          <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                        </li>
                        <li>
                          <a href="javascript:;">{{ __('Home Page Settings') }}</a>
                        </li>
                        <li>
                          <a href="{{ route('admin-sl-index') }}">{{ __('Sliders') }}</a>
                        </li>
                        <li>
                          <a href="{{route('admin-sl-edit',$data->id)}}">{{ __('Edit') }}</a>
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
                      <div class="gocover" style="background: url({{asset('assets/images/'.$gs->admin_loader)}}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>
                      <form id="geniusform" action="{{route('admin-sl-update',$data->id)}}" method="POST" enctype="multipart/form-data">
                        {{csrf_field()}}
                      @include('includes.admin.form-both')

                                      {{-- Sub Title Section --}}

                                      <div class="panel panel-default slider-panel">
                                                <div class="panel-heading text-center"><h3>{{ __('Sub Title') }}</h3></div>
                                                <div class="panel-body">
                                              <div class="form-group">
                                                  <div class="col-sm-12">
                                                    <label class="control-label" for="subtitle_text">{{ __('Text') }}*</label>

                                                  <textarea class="form-control" name="subtitle_text" id="subtitle_text" rows="5"  placeholder="{{ __('Enter Title Text') }}">{{$data->subtitle_text}}</textarea>
                                                </div>
                                              </div>


                                              <div class="form-group">
                                                  <div class="col-sm-12">
                                                   <div class="row">
                                                      <div class="col-sm-4">
                                                      <label class="control-label" for="subtitle_size">{{ __('Font Size') }} *<span> {{ __('(px)') }}</span></label>
                                                      <input class="form-control" type="number" name="subtitle_size" value="{{$data->subtitle_size}}" min="1">
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <label class="control-label" for="subtitle_color">{{ __('Font Color') }} *</label>
                                                      <div class="input-group colorpicker-component cp">
                                                        <input type="text" name="subtitle_color" value="{{$data->subtitle_color}}"  class="form-control cp"  />
                                                        <span class="input-group-addon"><i></i></span>
                                                      </div>

                                                    </div>
                                                    <div class="col-sm-4">
                                                        <label class="control-label" for="subtitle_anime">{{ __('Animation') }} *</label>
                                                          <select class="form-control" id="subtitle_anime" name="subtitle_anime">
                                                                <option value="fadeIn" {{$data->subtitle_anime == 'fadeIn' ? 'selected' :''}}>fadeIn</option>
                                                                <option value="fadeInDown" {{$data->subtitle_anime == 'fadeInDown' ? 'selected' :''}}>fadeInDown</option>
                                                                <option value="fadeInLeft" {{$data->subtitle_anime == 'fadeInLeft' ? 'selected' :''}}>fadeInLeft</option>
                                                                <option value="fadeInRight" {{$data->subtitle_anime == 'fadeInRight' ? 'selected' :''}}>fadeInRight</option>
                                                                <option value="fadeInUp" {{$data->subtitle_anime == 'fadeInUp' ? 'selected' :''}}>fadeInUp</option>
                                                                <option value="flip" {{$data->subtitle_anime == 'flip' ? 'selected' :''}}>flip</option>
                                                                <option value="flipInX" {{$data->subtitle_anime == 'flipInX' ? 'selected' :''}}>flipInX</option>
                                                                <option value="flipInY" {{$data->subtitle_anime == 'flipInY' ? 'selected' :''}}>flipInY</option>
                                                                <option value="slideInUp" {{$data->subtitle_anime == 'slideInUp' ? 'selected' :''}}>slideInUp</option>
                                                                <option value="slideInDown" {{$data->subtitle_anime == 'slideInDown' ? 'selected' :''}}>slideInDown</option>
                                                                <option value="slideInLeft" {{$data->subtitle_anime == 'slideInLeft' ? 'selected' :''}}>slideInLeft</option>
                                                                <option value="slideInRight" {{$data->subtitle_anime == 'slideInRight' ? 'selected' :''}}>slideInRight</option>
                                                                <option value="rollIn" {{$data->subtitle_anime == 'rollIn' ? 'selected' :''}}>rollIn</option>
                                                          </select>
                                                    </div>
                                                   </div>

                                                </div>
                                              </div>
                                        </div>
                                        </div>

                                      {{-- Sub Title Section Ends--}}

                                      {{-- Title Section --}}

                                      <div class="panel panel-default slider-panel">
                                                <div class="panel-heading text-center"><h3>{{ __('Title') }}</h3></div>
                                                <div class="panel-body">
                                              <div class="form-group">
                                                  <div class="col-sm-12">
                                                    <label class="control-label" for="title_text">{{ __('Text') }}*</label>

                                                  <textarea class="form-control" name="title_text" id="title_text" rows="5"  placeholder="{{ __('Enter Title Text') }}">{{$data->title_text}}</textarea>
                                                </div>
                                              </div>


                                              <div class="form-group">
                                                  <div class="col-sm-12">
                                                   <div class="row">
                                                      <div class="col-sm-4">
                                                      <label class="control-label" for="title_size">{{ __('Font Size') }} *<span> {{ __('(px)') }}</span></label>
                                                      <input class="form-control" type="number" name="title_size" value="{{$data->title_size}}" min="1">
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <label class="control-label" for="title_color">{{ __('Font Color') }} *</label>
                                                      <div class="input-group colorpicker-component cp">
                                                        <input type="text" name="title_color" value="{{$data->title_color}}"  class="form-control cp"  />
                                                        <span class="input-group-addon"><i></i></span>
                                                      </div>

                                                    </div>
                                                    <div class="col-sm-4">
                                                        <label class="control-label" for="title_anime">{{ __('Animation') }} *</label>
                                                          <select class="form-control" id="title_anime" name="title_anime">
                                                                <option value="fadeIn" {{$data->title_anime == 'fadeIn' ? 'selected' :''}}>fadeIn</option>
                                                                <option value="fadeInDown" {{$data->title_anime == 'fadeInDown' ? 'selected' :''}}>fadeInDown</option>
                                                                <option value="fadeInLeft" {{$data->title_anime == 'fadeInLeft' ? 'selected' :''}}>fadeInLeft</option>
                                                                <option value="fadeInRight" {{$data->title_anime == 'fadeInRight' ? 'selected' :''}}>fadeInRight</option>
                                                                <option value="fadeInUp" {{$data->title_anime == 'fadeInUp' ? 'selected' :''}}>fadeInUp</option>
                                                                <option value="flip" {{$data->title_anime == 'flip' ? 'selected' :''}}>flip</option>
                                                                <option value="flipInX" {{$data->title_anime == 'flipInX' ? 'selected' :''}}>flipInX</option>
                                                                <option value="flipInY" {{$data->title_anime == 'flipInY' ? 'selected' :''}}>flipInY</option>
                                                                <option value="slideInUp" {{$data->title_anime == 'slideInUp' ? 'selected' :''}}>slideInUp</option>
                                                                <option value="slideInDown" {{$data->title_anime == 'slideInDown' ? 'selected' :''}}>slideInDown</option>
                                                                <option value="slideInLeft" {{$data->title_anime == 'slideInLeft' ? 'selected' :''}}>slideInLeft</option>
                                                                <option value="slideInRight" {{$data->title_anime == 'slideInRight' ? 'selected' :''}}>slideInRight</option>
                                                                <option value="rollIn" {{$data->title_anime == 'rollIn' ? 'selected' :''}}>rollIn</option>
                                                          </select>
                                                    </div>
                                                   </div>

                                                </div>
                                              </div>
                                        </div>
                                        </div>

                                      {{-- Title Section Ends--}}


                                      {{-- Details Section --}}

                                      <div class="panel panel-default slider-panel">
                                                <div class="panel-heading text-center"><h3>{{ __('Description') }}</h3></div>
                                                <div class="panel-body">
                                              <div class="form-group">
                                                  <div class="col-sm-12">
                                                    <label class="control-label" for="details_text">{{ __('Text') }}*</label>

                                                  <textarea class="form-control" name="details_text" id="details_text" rows="5"  placeholder="Enter Title Text">{{$data->details_text}}</textarea>
                                                </div>
                                              </div>


                                              <div class="form-group">
                                                  <div class="col-sm-12">
                                                   <div class="row">
                                                      <div class="col-sm-4">
                                                      <label class="control-label" for="details_size">{{ __('Font Size') }} *<span> {{ __('(px)') }}</span></label>
                                                      <input class="form-control" type="number" name="details_size" value="{{$data->details_size}}" min="1">
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <label class="control-label" for="details_color">{{ __('Font Color') }} *</label>
                                                      <div class="input-group colorpicker-component cp">
                                                        <input type="text" name="details_color" value="{{$data->details_color}}"  class="form-control cp" />
                                                        <span class="input-group-addon"><i></i></span>
                                                      </div>

                                                    </div>
                                                    <div class="col-sm-4">
                                                        <label class="control-label" for="details_anime">{{ __('Animation') }} *</label>
                                                          <select class="form-control" id="details_anime" name="details_anime">
                                                                <option value="fadeIn" {{$data->details_anime == 'fadeIn' ? 'selected' :''}}>fadeIn</option>
                                                                <option value="fadeInDown" {{$data->details_anime == 'fadeInDown' ? 'selected' :''}}>fadeInDown</option>
                                                                <option value="fadeInLeft" {{$data->details_anime == 'fadeInLeft' ? 'selected' :''}}>fadeInLeft</option>
                                                                <option value="fadeInRight" {{$data->details_anime == 'fadeInRight' ? 'selected' :''}}>fadeInRight</option>
                                                                <option value="fadeInUp" {{$data->details_anime == 'fadeInUp' ? 'selected' :''}}>fadeInUp</option>
                                                                <option value="flip" {{$data->details_anime == 'flip' ? 'selected' :''}}>flip</option>
                                                                <option value="flipInX" {{$data->details_anime == 'flipInX' ? 'selected' :''}}>flipInX</option>
                                                                <option value="flipInY" {{$data->details_anime == 'flipInY' ? 'selected' :''}}>flipInY</option>
                                                                <option value="slideInUp" {{$data->details_anime == 'slideInUp' ? 'selected' :''}}>slideInUp</option>
                                                                <option value="slideInDown" {{$data->details_anime == 'slideInDown' ? 'selected' :''}}>slideInDown</option>
                                                                <option value="slideInLeft" {{$data->details_anime == 'slideInLeft' ? 'selected' :''}}>slideInLeft</option>
                                                                <option value="slideInRight" {{$data->details_anime == 'slideInRight' ? 'selected' :''}}>slideInRight</option>
                                                                <option value="rollIn" {{$data->details_anime == 'rollIn' ? 'selected' :''}}>rollIn</option>
                                                          </select>
                                                    </div>
                                                   </div>

                                                </div>
                                              </div>
                                        </div>
                                        </div>

                                      {{-- Title Section Ends--}}


                        <div class="row">
                          <div class="col-lg-4">
                            <div class="left-area">
                                <h4 class="heading">{{ __('Current Featured Image') }} *</h4>
                            </div>
                          </div>
                          <div class="col-lg-7">
                            <div class="img-upload full-width-img">
                                <div id="image-preview" class="img-preview" style="background: url({{ $data->photo ? asset('assets/images/sliders/'.$data->photo):asset('assets/images/noimage.png') }});">
                                    <label for="image-upload" class="img-label" id="image-label"><i class="icofont-upload-alt"></i>{{ __('Upload Image') }}</label>
                                    <input type="file" name="photo" class="img-upload" id="image-upload">
                                  </div>
                                  <p class="text">{{ __('Prefered Size: (1920x800) or Square Sized Image') }}</p>
                            </div>

                          </div>
                        </div>


                        
        <!-- Existing Link Section -->
        <!-- Existing Link Section -->
        <div class="row">
            <div class="col-lg-4">
                <div class="left-area">
                    <h4 class="heading">{{ __('Link Type') }}*</h4>
                </div>
            </div>
            <div class="col-lg-7">
                <!-- Image Dropdown for the First Option with Select2 -->
                <div class="form-check">
                    <div class="form-check">
            <input class="form-check-input" type="radio" name="link_type" id="product-link" value="product"
                {{ $data->link_type === 'product' ? 'checked' : '' }} required>
            <label class="form-check-label" for="product-link">
                {{ __('Product Link') }}
            </label>
        </div>
<select name="image_link_dropdown" id="image-link-dropdown" class="js-example-basic-single">
    <option data-image="{{ asset('/') }}" value="">{{ asset('/') }}</option>
    @foreach($products as $product)
        <option 
            data-image="{{ asset('assets/images/products/' . $product->photo) }}" 
            value="{{ $product->id }}"
            {{ isset($selectedproducts) && $product->id == $selectedproducts->id ? 'selected' : '' }}>
            {{ $product->name }}
        </option>
    @endforeach
</select>
                                                        <div class="form-check">
<div class="form-check">
            <input class="form-check-input" type="radio" name="link_type" id="category-link" value="category"
                {{ $data->link_type === 'category' ? 'checked' : '' }} required>
            <label class="form-check-label" for="category-link">
                {{ __('Category Link') }}
            </label>
        </div>
        
   

<!-- Category Dropdown -->
<select name="category_id" id="category_id">
    <option value="">Select Category</option>
    @foreach($cats as $cat)
        <option value="{{ $cat->id }}" {{ $cat->id == $data->category_id ? 'selected' : '' }}>
            {{ $cat->name }}
        </option>
    @endforeach
</select>

<!-- Subcategory Dropdown -->
<select name="subcategory_id" id="subcategory_id">
    <option value="">Select Subcategory</option>
    @foreach($subcategories as $subcategory)
        <option value="{{ $subcategory->id }}" {{ isset($selectedSubcategory) && $subcategory->id == $selectedSubcategory->id ? 'selected' : '' }}>
            {{ $subcategory->name }}
        </option>
    @endforeach
</select>

<!-- Child Category Dropdown -->
<select name="childcategory_id" id="childcategory_id">
    <option value="">Select Child Category</option>
    @foreach($childcategories as $childcategory)
        <option value="{{ $childcategory->id }}" {{ isset($selectedChildcategory) && $childcategory->id == $selectedChildcategory->id ? 'selected' : '' }}>
            {{ $childcategory->name }}
        </option>
    @endforeach
</select>


                                    </div>
                    <input type="hidden" name="selected_image_id" class="selected-image-id" data-option-id="image-link" value="">
                </div>
        
                <!-- Dropdown for the Second Option -->
                <div class="form-check">
                   
            <input class="form-check-input" type="radio" name="link_type" id="category-link" value="option"
                {{ $data->link_type === 'option' ? 'checked' : '' }} required>
            <label class="form-check-label" for="category-link">
                {{ __('Text Link') }}
            </label>
        </div>
                    <select name="text_link_dropdown" id="text-link-dropdown">
                        <option value="latest">{{ __('Latest') }}</option>
                        <option value="special">{{ __('Featured') }}</option>
                        <option value="populer">{{ __('Populer') }}</option>
                        <option value="discount">{{ __('Discount') }}</option>
                    </select>
                </div>
            </div>
        </div>
        
        <!-- Include necessary JS files -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>
        <script>
            $(document).ready(function() {
                $('.js-example-basic-single').select2({
                    templateResult: formatState // This function will handle the image display
                });
        
                // Handle image ID on dropdown change for each option
                $('.js-example-basic-single').on('change', function() {
                    var selectedImageId = $(this).val(); // Retrieve the selected image ID
                    var optionId = $(this).attr('name').split('_')[1]; // Get the option ID
                    $('.selected-image-id[data-option-id="' + optionId + '"]').val(selectedImageId); // Set the hidden input field value for this option
                });
        
                function formatState(state) {
                    if (!state.id) {
                        return state.text;
                    }
                    var $state = $(
                        '<span><img src="' + state.element.getAttribute("data-image") + '" class="img-flag image-preview" /> ' + state.text + '</span>'
                    );
                    return $state;
                }
            });
        </script>

                       


                        <div class="row">
                          <div class="col-lg-4">
                            <div class="left-area">
                                <h4 class="heading">{{ __('Text Position') }}*</h4>
                            </div>
                          </div>
                          <div class="col-lg-7">
                              <select  name="position" required="">
                                  <option value="">{{ __('Select Position') }}</option>
                                  <option value="slide-one" {{ $data->position == 'slide-one' ? 'selected':'' }}>{{ __('Left') }}</option>
                                  <option value="slide-two" {{ $data->position  == 'slide-two' ? 'selected':'' }}>{{ __('Center') }}</option>
                                  <option value="slide-three" {{ $data->position  == 'slide-three' ? 'selected':'' }}>{{ __('Right') }}</option>
                                </select>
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
<script>
    $(document).ready(function() {
        // Update subcategories based on selected category
        $('#category_id').on('change', function() {
            
            let categoryId = $(this).val();
if (categoryId) {
    console.log('1234');
    console.log('{{ route('admin-subcat-load-new', ['id' => ':id']) }}'.replace(':id', categoryId));
    $.ajax({
        url: '{{ route('admin-subcat-load-new', ['id' => ':id']) }}'.replace(':id', categoryId),
        method: 'GET',
        success: function(data) {
            $('#subcategory_id').empty();
            $('#subcategory_id').append('<option value="">Select Subcategory</option>');

            // Data is an array of subcategories
            if (Array.isArray(data)) {
                data.forEach(function(subcategory) {
                    $('#subcategory_id').append(`<option value="${subcategory.id}">${subcategory.name}</option>`);
                });
            } else {
                console.error('Invalid data format');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX request failed:', status, error);
        }
    });
} else {
    $('#subcategory_id').empty().append('<option value="">Select Subcategory</option>');
    $('#childcategory_id').empty().append('<option value="">Select Child Category</option>');
}


        });

        // Update child categories based on selected subcategory
        $('#subcategory_id').on('change', function() {
            let subcategoryId = $(this).val();
            if (subcategoryId) {
                $.ajax({
    url: '{{ route('admin-childcat-load-new', ['id' => ':id']) }}'.replace(':id', subcategoryId),
    method: 'GET',
    success: function(data) {
        console.log('Response data:', data); // Log the entire response to inspect it
        if (Array.isArray(data)) {
            $('#childcategory_id').empty();
            $('#childcategory_id').append('<option value="">Select Child Category</option>');

            data.forEach(function(childcategory) {
                $('#childcategory_id').append(`<option value="${childcategory.id}">${childcategory.name}</option>`);
            });
        } else {
            console.error('Invalid data format');
        }
    },
    error: function(xhr, status, error) {
        console.error('AJAX request failed:', status, error);
    }
});
            } else {
                $('#childcategory_id').empty().append('<option value="">Select Child Category</option>');
            }
        });
    });
</script>

@endsection
