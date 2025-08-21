@extends('layouts.admin')

@section('styles')
    <link href="{{ asset('assets/admin/css/jquery-ui.css') }}" rel="stylesheet" type="text/css">
    <style>
        .img-preview {
            width: 100%;
            height: 200px;
            background-size: contain;
            background-position: center;
            border: 1px solid #ddd;
        }
        
        .test-img {
            background-size: contain !important; 
        }
    </style>
@endsection

@section('content')
    <div class="content-area">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('Send Notification') }} <a class="add-btn" href="#"><i
                                class="fas fa-arrow-left"></i>{{ __('Back') }}</a>
                    </h4>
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
                            
                            <div id="alert-message" class="alert alert-success validation" style="display: none;">
                                <button type="button" class="close alert-close"><span>×</span></button>
                                <p class="text-left"></p>
                            </div>

                          <form id="geniusform" method="POST" enctype="multipart/form-data">
                                {{ csrf_field() }}

                                <div class="row translate-container">
                                    <div class="col-lg-4 align-self-center">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Title') }} * </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field" placeholder="{{ __('Enter Title') }}" name="title" required="">
                                        <span class="fa fa-language hand translate-text ml-2 align-self-center"
                                            title="Click to translate other fields according to this field" data-from="en"
                                            data-name="title"></span>
                                    </div>
                                </div>

                                <div class="row translate-container">
                                    <div class="col-lg-4 align-self-center">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Message') }} * </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <input type="text" class="input-field" placeholder="{{ __('Enter Message ') }}" name="message" required="">
                                        <span class="fa fa-language hand translate-text ml-2 align-self-center"
                                            title="Click to translate other fields according to this field" data-from="ar"
                                            data-name="title"></span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-4 align-self-center">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('User Type') }} * </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 flex">
                                        <select class="input-field" name="user_type" required>
                                            <option value="all">{{ __('All Users') }}</option>
                                            <option value="registered">{{ __('Registered Users') }}</option>
                                            <option value="unregistered">{{ __('Unregistered Users') }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-4 align-self-center">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Current Image') }} </h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="img-upload">
                                            <div id="image-preview" class="test-img img-preview"
                                                style="width:100%; background: url({{ asset('assets/admin/images/upload.png') }});">
                                                <label for="image-upload" class="img-label" id="image-label"><i
                                                        class="icofont-upload-alt"></i>{{ __('Upload Image') }}</label>
                                                <input type="file" name="photo" class="img-upload" id="image-upload" accept="image/*">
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
                                        <button class="addProductSubmit-btn" type="submit">{{ __('Send Notification') }}</button>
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
        document.getElementById('geniusform').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent default form submission

    let formData = new FormData(this);

    fetch('{{ route('admin-notification-create') }}', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const alertMessage = document.getElementById('alert-message');
        const alertText = alertMessage.querySelector('p.text-left');

        console.log('Server Response:', data); // Debugging: log the server response

        if (data.status) {
            alertMessage.className = 'alert alert-success validation'; // Set class for success
            alertText.textContent = data.message; // Set the message text
        } else {
            alertMessage.className = 'alert alert-danger validation'; // Set class for error
            alertText.textContent = data.message; // Set the message text
        }

        alertMessage.style.display = 'block'; // Show the alert

        // Hide the alert after 5 seconds (5000 milliseconds)
        setTimeout(() => {
            alertMessage.style.display = 'none'; // Hide the alert
        }, 5000);
    })
    .catch(error => {
        console.error('Error:', error);
    });
});

    </script>
@endsection
