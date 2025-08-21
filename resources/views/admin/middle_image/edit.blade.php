@extends('layouts.admin')

@section('content')
<style>
    .image-size-message {
        color: red;
    }
</style>
            <div class="content-area">
              <div class="mr-breadcrumb">
                <div class="row">
                  <div class="col-lg-12">
                      <h4 class="heading">{{ __('Edit Middle Images') }} <a class="add-btn" href="{{route('admin-im-index')}}"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a></h4>
                      <ul class="links">
                        <li>
                          <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                        </li>
                        <li>
                          <a href="javascript:;">{{ __('Home Page Settings') }}</a>
                        </li>
                        <li>
                          <a href="{{ route('admin-im-index') }}">{{ __('Middle Images') }}</a>
                        </li>
                        <li>
                          <a href="{{route('admin-im-edit',$data->id)}}">{{ __('Edit') }}</a>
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
                      <form id="geniusform" action="{{route('admin-im-update',$data->id)}}" method="POST" enctype="multipart/form-data">
                        {{csrf_field()}}
                      @include('includes.admin.form-both')

                                     


                        
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="left-area">
                                    <h4 class="heading">{{ __('Current Featured Image') }} *</h4>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="img-upload full-width-img">
                                    <div id="image-preview" class="img-preview" style="background: url({{ $data->photo ? asset('assets/images/middle_image/'.$data->photo):asset('assets/images/noimage.png') }});">
                        
                                        <label for="image-upload" class="img-label" id="image-label">
                                            <i class="icofont-upload-alt"></i>{{ __('Upload Image') }}
                                        </label>
                                        <input type="file" name="photo" class="img-upload" id="image-upload" accept="image/*" onchange="validateImage()">
                                    </div>
                                    <p class="text">{{ __('Prefered Size: (1200x300) ') }}</p>
                                    <br>
                                <br>
                                <br>
                                 <div id="image-size-message"></div>
                                </div>
                            </div>
                        </div>
                        
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const imageUpload = document.getElementById('image-upload');
                                const form = document.getElementById('geniusform');
                                const submitButton = document.querySelector('.addProductSubmit-btn');
                                const messageContainer = document.getElementById('image-size-message');
                        
                                form.addEventListener('submit', function(event) {
                                    const fileInput = imageUpload;
                                    const file = fileInput.files[0];
                        
                                    if (file) {
                                        const img = new Image();
                        
                                        img.onload = function() {
                                            if (img.width > 1500 || img.height > 300) {
                                                messageContainer.innerText = 'Invalid image dimensions. Please upload an image with dimensions under 1200x300.';
                                                messageContainer.classList.add('image-size-message'); // Add the class to apply styles
                                                event.preventDefault(); // Prevent form submission
                                            } else {
                                                // Continue with form submission if dimensions are valid
                                            }
                                        };
                        
                                        img.src = URL.createObjectURL(file);
                                    }
                                });
                        
                                imageUpload.addEventListener('change', function() {
                                    const fileInput = imageUpload;
                                    const file = fileInput.files[0];
                        
                                    if (file) {
                                        const img = new Image();
                        
                                        img.onload = function() {
                                            if (img.width > 1500 || img.height > 300) {
                                                submitButton.disabled = true;
                                                messageContainer.innerText = 'Invalid image dimensions. Please upload an image with dimensions under 1200x300.';
                                                messageContainer.classList.add('image-size-message'); // Add the class to apply styles
                                            } else {
                                                submitButton.disabled = false;
                                                messageContainer.innerText = ''; // Clear the message when dimensions are valid
                                                messageContainer.classList.remove('image-size-message'); // Remove the class to clear styles
                                            }
                                        };
                        
                                        img.src = URL.createObjectURL(file);
                                    }
                                });
                            });
                        </script>




                        <div class="row">
                        <div class="col-lg-4">
                            <div class="left-area">
                                <h4 class="heading">{{ __('Name') }} *</h4>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <input type="text" class="input-field" name="name" placeholder="{{ __('Name') }}" required="" value="{{ old('name', $data->name) }}">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="left-area">
                                <h4 class="heading">{{ __('Status') }} *</h4>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="active" value="1" required {{ $data->status == 1 ? 'checked' : '' }}>
                                <label class="form-check-label" for="active">
                                    {{ __('Active') }}
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="inactive" value="0" required {{ $data->status == 0 ? 'checked' : '' }}>
                                <label class="form-check-label" for="inactive">
                                    {{ __('Inactive') }}
                                </label>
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
