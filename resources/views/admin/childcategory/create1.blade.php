@extends('layouts.admin')

@section('styles')
    <link href="{{ asset('assets/admin/css/product.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/admin/css/jquery.Jcrop.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/admin/css/Jcrop-style.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
        integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .row {
            margin-right: 0;
            margin-left: 0;
        }
        .col-lg-4 {
            padding-left: 0;
            padding-right: 0;
        }
        .product-description .input-field {
            width: 100%;
        }
        .heading-product{
            font-size: 12px;
        }
    </style>
@endsection

@section('content')
    <div class="content-area">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('Choose Category For Home Page') }} <a class="add-btn"
                            href="{{ route('admin-prod-types') }}"><i class="fas fa-arrow-left"></i>
                            {{ __('Back') }}</a>
                    </h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('Category') }} </a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('Choose Category For Home Page') }}</a>
                        </li>
                   
                    </ul>
                </div>
            </div>
        </div>

    <form id="geniusform" action="{{ route('admin-prod-store-home') }}" method="POST" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="row">
        <div class="col-lg-12">
            <div class="add-product-content">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="product-description">
                            <div class="body-area">
                                @include('includes.admin.form-both')
                                <div id="product-name-fields">
                                    <div class="row translate-container">
                                        <input type="hidden" name="row_id[]" value="{{ $row->id ?? '' }}">
                                        <div class="col-lg-4">
                                            <h4 class="heading">{{ __('Category Label') }}* </h4>
                                            <p class="sub-heading">EN</p>
                                            <input type="text" class="input-field" placeholder="{{ __('Enter Category Label') }}" name="name[]">
                                        </div>
                                        <div class="col-lg-4">
                                            <h4 class="heading">{{ __('Category Label') }} </h4>
                                            <p class="sub-heading">AR</p>
                                            <input type="text" class="input-field" placeholder="{{ __('Enter Category Label') }}" name="name_ar[]">
                                        </div>
                                        <div class="col-lg-4">
                                            <h4 class="heading">{{ __('Category') }} *</h4>
                                            <p class="sub-heading">general</p>
                                            <select class="input-field category-select" name="category_id[]">
                                                <option value="">{{ __('Select Category') }}</option>
                                                
                                                @foreach ($cats as $cat)
                                               
                                                    <option value="{{ $cat->id }}">{{ $cat->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Product Dropdowns -->
                                        <div class="col-lg-4">
                                            <h6 class="heading-product heading">{{ __('Product 1') }} *</h6>
                                            <select class="input-field product-dropdown" name="prod1[]">
                                                <option value="">{{ __('Select Product 1') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-4">
                                            <h6 class="heading-product heading">{{ __('Product 2') }} *</h6>
                                            <select class="input-field product-dropdown" name="prod2[]">
                                                <option value="">{{ __('Select Product 2') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-4">
                                            <h6 class="heading-product heading">{{ __('Product 3') }} *</h6>
                                            <select class="input-field product-dropdown" name="prod3[]">
                                                <option value="">{{ __('Select Product 3') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-4">
                                            <h6 class="heading-product heading">{{ __('Product 4') }} *</h6>
                                            <select class="input-field product-dropdown" name="prod4[]">
                                                <option value="">{{ __('Select Product 4') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-4">
                                            <h6 class="heading-product heading">{{ __('Product 5') }} *</h6>
                                            <select class="input-field product-dropdown" name="prod5[]">
                                                <option value="">{{ __('Select Product 5') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-4">
                                            <h6 class="heading-product heading">{{ __('Product 6') }} *</h6>
                                            <select class="input-field product-dropdown" name="prod6[]">
                                                <option value="">{{ __('Select Product 6') }}</option>
                                            </select>
                                        </div>

                                        <!-- Remove Button -->
                                        <div class="col-lg-12 mt-2">
                                            <button type="button" class="btn btn-danger remove-row">{{ __('Remove') }}</button>
                                        </div>
                                    </div>
                                </div>

                                <button type="button" id="add-more" class="btn btn-primary">
                                    {{ __('Add More') }}
                                </button>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-lg-12">
                        <button type="submit" class="btn btn-success">{{ __('Save Product') }}</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</form>

    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
    integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{ asset('assets/admin/js/jquery.Jcrop.js') }}"></script>
<script src="{{ asset('assets/admin/js/jquery.SimpleCropper.js') }}"></script>

<script type="text/javascript">
$(document).ready(function() {
    let rowIndex = 0; // Initialize row index

    // Fetch data and populate rows
    $.ajax({
        url: 'products/home-categories',
        type: 'GET',
        success: function(response) {
            if (response.length > 0) {
                $('#product-name-fields').empty(); // Clear existing rows

                response.forEach(function(item) {
                    console.log(item);
                    const newRow = `
                        <div class="row translate-container">
                            <input type="hidden" name="row_id[]" value="${item.id}"> <!-- Row ID for existing rows -->
                            <div class="col-lg-4">
                                <h4 class="heading">{{ __('Category Label') }}* </h4>
                                <p class="sub-heading">EN</p>
                                <input type="text" class="input-field" placeholder="{{ __('Enter Category Label') }}" name="name[]" value="${item.category_en}">
                            </div>
                            <div class="col-lg-4">
                                <h4 class="heading">{{ __('Category Label') }} </h4>
                                <p class="sub-heading">AR</p>
                                <input type="text" class="input-field" placeholder="{{ __('Enter Category Label') }}" name="name_ar[]" value="${item.category_ar}">
                            </div>
                            <div class="col-lg-4">
                                <h4 class="heading">{{ __('Category') }} *</h4>
                                <p class="sub-heading">general</p>
                                <select class="input-field category-select" name="category_id[]">
                                    <option value="${item.category_id}" selected>${item.cat_name}</option>
                                    @foreach ($cats as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-4">
                                <h6 class="heading-product heading">{{ __('Product 1') }} *</h6>
                                <select class="input-field product-dropdown" name="prod1[]">
                                    <option value="${item.prod1}" selected>${item.prod1_name}</option>
                                </select>
                            </div>
                            <div class="col-lg-4">
                                <h6 class="heading-product heading">{{ __('Product 2') }} *</h6>
                                <select class="input-field product-dropdown" name="prod2[]">
                                    <option value="${item.prod2}" selected>${item.prod2_name}</option>
                                </select>
                            </div>
                            <div class="col-lg-4">
                                <h6 class="heading-product heading">{{ __('Product 3') }} *</h6>
                                <select class="input-field product-dropdown" name="prod3[]">
                                    <option value="${item.prod3}" selected>${item.prod3_name}</option>
                                </select>
                            </div>
                            <div class="col-lg-4">
                                <h6 class="heading-product heading">{{ __('Product 4') }} *</h6>
                                <select class="input-field product-dropdown" name="prod4[]">
                                    <option value="${item.prod4}" selected>${item.prod4_name}</option>
                                </select>
                            </div>
                            <div class="col-lg-4">
                                <h6 class="heading-product heading">{{ __('Product 5') }} *</h6>
                                <select class="input-field product-dropdown" name="prod5[]">
                                    <option value="${item.prod5}" selected>${item.prod5_name}</option>
                                </select>
                            </div>
                            <div class="col-lg-4">
                                <h6 class="heading-product heading">{{ __('Product 6') }} *</h6>
                                <select class="input-field product-dropdown" name="prod6[]">
                                    <option value="${item.prod6}" selected>${item.prod6_name}</option>
                                </select>
                            </div>
                            <div class="col-lg-12 mt-2">
                                <button type="button" class="btn btn-danger remove-row">{{ __('Remove') }}</button>
                            </div>
                        </div>
                    `;
                    $('#product-name-fields').append(newRow);
                });

                // Populate product dropdowns with all products
                populateProductDropdowns();
            }
        },
        error: function(error) {
            console.error('Error fetching categories:', error);
        }
    });

    function populateProductDropdowns() {
        $.ajax({
            url: 'products/all-products', // URL to fetch all products
            type: 'GET',
            success: function(response) {
                const products = response.products; // Adjust based on your API response
                $('.product-dropdown').each(function() {
                    const dropdown = $(this);
                    dropdown.empty(); // Clear existing options
                    dropdown.append('<option value="">{{ __('Select Product') }}</option>'); // Default placeholder option
                    products.forEach(function(product) {
                        dropdown.append(`<option value="${product.id}">${product.name}</option>`);
                    });
                });
            },
            error: function(error) {
                console.error('Error fetching products:', error);
            }
        });
    }

    // Function to update products based on category selection
    function updateProducts(categoryId, row) {
        if (categoryId) {
            $.ajax({
                url: `products/admin-subcat-load/${categoryId}`,
                type: 'GET',
                success: function(response) {
                    const products = response.products; // Assuming response contains a 'products' array
                    row.find('select.product-dropdown').each(function() {
                        const dropdown = $(this);
                        dropdown.empty();
                        dropdown.append('<option value="">{{ __('Select Product') }}</option>');
                        products.forEach(function(product) {
                            dropdown.append(`<option value="${product.id}">${product.name}</option>`);
                        });
                    });
                },
                error: function(error) {
                    console.error('Error fetching products:', error);
                }
            });
        } else {
            row.find('select.product-dropdown').each(function() {
                $(this).empty().append('<option value="">{{ __('Select Product') }}</option>');
            });
        }
    }

    // Handle category change for the first row and newly added rows
    $('#product-name-fields').on('change', 'select.category-select', function() {
        const categoryId = $(this).val();
        const row = $(this).closest('.translate-container');
        updateProducts(categoryId, row);
    });

    $('#add-more').click(function() {
        rowIndex++;
        const newRow = $('#product-name-fields .translate-container:first').clone();
        newRow.find('input').val(''); // Clear input values
        newRow.find('select').each(function() {
            $(this).val(''); // Clear selected values
        });
        newRow.find('input[name="row_id[]"]').val(''); // Ensure row ID is empty for new rows
        newRow.appendTo('#product-name-fields');
    });

    // Handle row removal
    $('#product-name-fields').on('click', '.remove-row', function() {
        $(this).closest('.translate-container').remove();
    });

    // Handle form submission via AJAX
   $('#geniusform').off('submit').on('submit', function(event) {
    event.preventDefault(); // Prevent form from submitting normally

    $.ajax({
        type: 'POST',
        url: $(this).attr('action'),
        data: new FormData(this),
        contentType: false,
        processData: false,
        success: function(response) {
            toastr.success(response.message);
            //location.reload(); // Reload the page after success
        },
        error: function(error) {
            toastr.error('An error occurred. Please try again.');
        }
    });
});


});
</script>


@endsection
