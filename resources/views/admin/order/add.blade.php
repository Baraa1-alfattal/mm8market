@extends('layouts.admin')

@section('styles')
    <link href="{{ asset('assets/admin/css/product.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/admin/css/jquery.Jcrop.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/admin/css/Jcrop-style.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
        integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
        integrity="sha512-Fo3rlrZj/k7ujTnHqzWIYlXgF5r2bbR1gkL8AwFhgsHg1BBK7yPsJQ1thhfuS/L2Z+V1hd6Jg5D2kQFFJm3/2w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .intl-tel-input {
            width: 100%;
        }

        .intl-tel-input .flag-container {
            display: flex;
            align-items: center;
        }

        .intl-tel-input .input-group {
            display: flex;
        }

        .intl-tel-input .intl-tel-input {
            border: 1px solid #ced4da;
        }

        .intl-tel-input .input-group .form-control {
            border-left: none;
        }

        .iti {
            width: 100% !important;
        }

        #selected-products .d-flex {
            flex-wrap: wrap;
        }

        @media (max-width: 767px) {
            #selected-products .d-flex span {
                width: 300px;
            }

            #selected-products label {
                width: 200px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="content-area">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('create Order') }} <a class="add-btn"
                            href="{{ route('admin-order-index') }}"><i class="fas fa-arrow-left"></i>
                            {{ __('Back') }}</a>
                    </h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('Order') }} </a>
                        </li>
                        <li>
                            <a href="{{ route('admin-prod-index') }}">{{ __('All Orders') }}</a>
                        </li>
                        <li>
                            <a href="{{ route('admin-prod-types') }}">{{ __('Add Order') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <form id="geniusform" action="{{ route('admin-save-order') }}" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="row">
                <input type="hidden" id="user-id-input" name="user_id">
                <div class="col-lg-12">
                    <div class="add-product-content">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="product-description">
                                    <div class="body-area">

                                        <div class="col-lg-12">
                                            <div class="left-area">
                                                <h4 class="heading">{{ __('User') }} *</h4>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <select id="user-dropdown" class="form-control">
                                                <option value="">{{ __('Select User') }}</option>
                                                <option value="create_new">{{ __('Create New Customer') }}</option>
                                                @foreach ($users as $user)
                                                    <option value="{{ $user->id }}" data-phone="{{ $user->phone }}"
                                                        data-email="{{ $user->email }}">
                                                        {{ $user->name }} - {{ $user->phone }} - {{ $user->email }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-lg-12" style="margin-top: 15px">
                                            <div class="left-area">
                                                <h4 class="heading">{{ __('Categories') }} *</h4>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <select id="category-dropdown" class="form-control">
                                                <option value="">{{ __('Select Category') }}</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}"
                                                        data-image="https://www.mm8market.com/assets/images/categories/{{ $category->photo }}">
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-lg-12" style="margin-top: 15px">
                                            <div class="left-area">
                                                <h4 class="heading">{{ __('Products') }} *</h4>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <select id="product-dropdown" class="form-control">
                                                <option value="">{{ __('Select Product') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-12 mt-3">
                                            <button id="add-product"
                                                class="btn btn-primary">{{ __('Add Product') }}</button>
                                        </div>
                                        <ul id="selected-products" class="mt-3">
                                            <!-- Selected products will be appended here -->
                                        </ul>
                                        <div class="col-lg-12 mt-3">
                                            <div class="left-area">
                                                <h4 class="heading">{{ __('Payment Method') }} *</h4>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <select id="payment-method" name="payment_method" class="form-control">
                                                <option value="">{{ __('Select Payment Method') }}</option>
                                                <option value="COD">{{ __('Cash On Delivery (COD)') }}</option>
                                                <option value="Link">{{ __('Payment Link') }}</option>
                                                <option value="Visa">{{ __('Visa') }}</option>
                                                <option value="MasterCard">{{ __('MasterCard') }}</option>
                                            </select>
                                        </div>
                                        <!-- Inputs to display the sum of quantities and prices -->
                                        <div class="col-lg-12 mt-3">
                                            <label>Total Quantity:</label>
                                            <input type="number" id="total-quantity" class="form-control" readonly>
                                        </div>
                                        <div class="col-lg-12 mt-3">
                                            <label>Total Price:</label>
                                            <input type="number" id="total-price" class="form-control" step="0.01"
                                                readonly>
                                        </div>
                                        <div class="col-lg-12 mt-3">
                                            <label for="customer-city">{{ __('City') }}</label>
                                            <select class="form-control" id="customer-city" name="city">
                                                <option value="">{{ __('Select Country') }}</option>
                                                <!-- Options will be dynamically populated by JavaScript -->
                                            </select>
                                        </div>
                                        <div class="col-lg-12 mt-3">
                                            <label for="customer-name">{{ __('Country') }}</label>
                                            <input type="text" class="form-control" id="Country" name="Country"
                                                placeholder="{{ __('Enter Country') }}">
                                        </div>
                                        <div class="col-lg-12 mt-3">
                                            <label for="customer-address">{{ __('Area') }}</label>
                                            <input type="text" class="form-control" id="customer-address"
                                                name="address" placeholder="{{ __('Enter Address') }}">
                                        </div>
                                        <!-- Hidden input to store selected product IDs, quantities, and prices -->
                                        <input type="hidden" id="related-products-input" name="related_products">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-12 mt-3">
                <button type="button" id="save-order-btn" class="btn btn-success">{{ __('Confirm Order') }}</button>
            </div>
        </form>

        <!-- Create New Customer Modal -->


    </div>

    <div class="modal fade" id="createCustomerModal" tabindex="-1" role="dialog"
        aria-labelledby="createCustomerModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createCustomerModalLabel">{{ __('Create New Customer') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="createCustomerForm">
                        <div class="form-group">
                            <label for="customer-name">{{ __('Name') }}</label>
                            <input type="text" class="form-control" id="customer-name" name="name"
                                placeholder="{{ __('Enter Name') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="customer-email">{{ __('Email') }}</label>
                            <input type="email" class="form-control" id="customer-email" name="email"
                                placeholder="{{ __('Enter Email') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="customer-city">{{ __('City') }}</label>
                            <select class="form-control" id="customer-city-user" name="city" required>
                                <option value="">{{ __('Select Country') }}</option>
                                <!-- Options will be dynamically populated by JavaScript -->
                            </select>
                        </div>


                        <div class="form-group">
                            <label for="customer-name">{{ __('Country') }}</label>
                            <input type="text" class="form-control" id="Country" name="Country"
                                placeholder="{{ __('Enter Country') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="customer-address">{{ __('Area') }}</label>
                            <input type="text" class="form-control" id="customer-address" name="address"
                                placeholder="{{ __('Enter Address') }}">
                        </div>
                        <div class="form-group">
                            <label for="customer-phone">{{ __('Phone') }}</label>

                            <div class="form-group">
                                <!--<label for="customer-phone">{{ __('Phone') }}</label>-->
                                <input type="tel" class="form-control" id="customer-phone" name="phone"
                                    placeholder="{{ __('Enter Phone Number') }}" style="width:100%">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
                    <button type="button" class="btn btn-primary" id="saveCustomerBtn">{{ __('Save') }}</button>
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
    <script src="{{ asset('assets/admin/js/jquery.Jcrop.js') }}"></script>
    <script src="{{ asset('assets/admin/js/jquery.SimpleCropper.js') }}"></script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize Select2 for the category dropdown with image template
            $('#category-dropdown').select2({
                templateResult: formatCategory,
                templateSelection: formatCategory,
                placeholder: "{{ __('Select Category') }}",
                allowClear: true
            });

            // Function to display image and name in Select2
            function formatCategory(category) {
                if (!category.id) {
                    return category.text;
                }
                var image = $(category.element).data('image');
                var $category = $('<span><img src="' + image +
                    '" style="width:20px; height:20px; margin-right:5px;" /> ' + category.text + '</span>');
                return $category;
            }

            // When a category is selected, populate the product dropdown
            $('#category-dropdown').on('change', function() {
                var categoryId = $(this).val();

                // Clear product dropdown
                $('#product-dropdown').html('<option value="">{{ __('Select Product') }}</option>');

                // Get all products
                var products = @json($productsByCategory);

                if (categoryId && products[categoryId]) {
                    // Populate products based on selected category
                    products[categoryId].forEach(function(product) {
                        $('#product-dropdown').append('<option value="' + product.id +
                            '" data-image="https://www.mm8market.com/assets/images/products/' +
                            product.photo + '">' + product.name + '</option>');
                    });

                    // Initialize Select2 for the product dropdown
                    $('#product-dropdown').select2({
                        templateResult: formatProduct,
                        templateSelection: formatProduct,
                        placeholder: "{{ __('Select Product') }}",
                        allowClear: true
                    });
                }
            });

            // Function to display image and name in Select2 for products
            function formatProduct(product) {
                if (!product.id) {
                    return product.text;
                }
                var image = $(product.element).data('image');
                var $product = $('<span><img src="' + image +
                    '" style="width:20px; height:20px; margin-right:5px;" /> ' + product.text + '</span>');
                return $product;
            }
        });
    </script>

    <script type="text/javascript">
        document.getElementById('product-dropdown').addEventListener('change', function() {
            var selectedValue = this.value;

            if (selectedValue) {
                console.log('Fetching product details for ID:', selectedValue);

                // Generate the route URL with the selectedValue and append the lang parameter
                var url = `{{ route('admin-get-product-details', ['id' => ':id']) }}`.replace(':id',
                    selectedValue) + '?lang=en';

                // Fetch product details using fetch with Laravel route
                fetch(url, {
                        method: 'GET',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content') // CSRF token
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            createProductItem(data.product_data, selectedValue);
                        } else {
                            alert('Error fetching product details: ' + data.message);
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }
        });
        document.getElementById('add-product').addEventListener('click', function() {
            var dropdown = document.getElementById('product-dropdown');
            var selectedValue = dropdown.value;

            if (selectedValue) {
                console.log('Fetching product details for ID:', selectedValue);

                var url = `{{ route('admin-get-product-details', ['id' => ':id']) }}`.replace(':id',
                    selectedValue);

                fetch(url, {
                        method: 'GET',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log(data, 'data');

                        // Check if stock is 0 and attributes are empty
                        if (data.product_data.stock_alert === 0 && (!data.product_data.attributes || data
                                .product_data.attributes.length === 0)) {
                            alert('This product is out of stock');
                            return; // Prevent adding the product
                        }

                        // Proceed to handle attributes if they exist
                        if (data.product_data.attributes && data.product_data.attributes.length > 0) {
                            let allAttributesHaveOptions = true; // Flag to check if all attributes have options

                            data.product_data.attributes.forEach(attribute => {
                                // Check if this attribute has options available
                                const hasAvailableOption = attribute.options.some(option => {
                                    const matchingPrice = data.product_data.attributes_price
                                        .find(price => price.ids == option.id);
                                    return matchingPrice && matchingPrice.qty >
                                        0; // Return true if option is available
                                });

                                if (!hasAvailableOption) {
                                    alert(`No available options for ${attribute.name}.`);
                                    allAttributesHaveOptions =
                                        false; // Mark that not all attributes have options
                                    return; // Exit the current iteration of the forEach loop
                                }
                            });

                            // If any attribute doesn't have options, don't add the product
                            if (!allAttributesHaveOptions) {
                                return; // Exit early if any attribute has no available options
                            }
                        }

                        // If we reach here, it means all checks passed and we can proceed to add the product
                        createProductItem(data.product_data, selectedValue);
                    })
                    .catch(error => console.error('Error:', error));
            }
        });

        // Function to add the product item to the list
        function createProductItem(productDetails, selectedValue) {
            var listItem = document.createElement('li');
            listItem.setAttribute('data-id', selectedValue);
            listItem.className = 'd-flex align-items-center justify-content-between mb-2';

            // Product name
            var productName = document.createElement('span');
            productName.textContent = document.getElementById('product-dropdown').options[document.getElementById(
                'product-dropdown').selectedIndex].text;
            listItem.appendChild(productName);

            // Quantity label and input
            var quantityLabel = document.createElement('label');
            quantityLabel.textContent = 'Quantity:';
            quantityLabel.className = 'ml-3';
            listItem.appendChild(quantityLabel);

            var quantityInput = document.createElement('input');
            quantityInput.type = 'number';
            quantityInput.min = 1;
            quantityInput.value = 1;
            quantityInput.className = 'form-control ml-1';
            quantityInput.style.width = '80px';
            quantityInput.addEventListener('input', updateHiddenInput);
            listItem.appendChild(quantityInput);

            // Price label and input
            var priceLabel = document.createElement('label');
            priceLabel.textContent = 'Price:';
            priceLabel.className = 'ml-3';
            listItem.appendChild(priceLabel);

            var priceInput = document.createElement('input');
            priceInput.type = 'number';
            priceInput.min = 0;
            priceInput.step = 0.01;
            priceInput.className = 'form-control ml-1';
            priceInput.style.width = '100px';
            priceInput.value = productDetails.price || 0;
            priceInput.addEventListener('input', updateHiddenInput);
            listItem.appendChild(priceInput);

            // Handling multiple attributes
            if (productDetails.attributes && productDetails.attributes.length > 0) {
                productDetails.attributes.forEach(attribute => {
                    if (attribute.options && attribute.options.length > 0) {
                        // Create label for the attribute
                        var attributeSelectLabel = document.createElement('label');
                        attributeSelectLabel.textContent = `Select ${attribute.name || 'Attribute'}:`;
                        attributeSelectLabel.className = 'ml-3';
                        listItem.appendChild(attributeSelectLabel);

                        // Create select dropdown for the attribute
                        var attributeSelect = document.createElement('select');
                        attributeSelect.className = 'form-control ml-1';
                        attributeSelect.style.width = '150px';

                        // Add default "Select Attribute" option
                        var defaultOption = document.createElement('option');
                        defaultOption.textContent = 'Select Attribute';
                        defaultOption.value = '';
                        attributeSelect.appendChild(defaultOption);

                        // Filter options based on qty > 0
                        attribute.options.forEach(option => {
                            const matchingPrice = productDetails.attributes_price.find(price => price.ids ==
                                option.id);

                            if (matchingPrice) {
                                // Create an option element
                                var optionElement = document.createElement('option');
                                optionElement.value = option.id;
                                optionElement.textContent = option.name;

                                // Check if the matching price has quantity greater than 0
                                if (matchingPrice.qty > 0) {
                                    // Option is available
                                    optionElement.disabled = false; // Enable the option
                                } else {
                                    // Option is not available
                                    optionElement.disabled = true; // Disable the option
                                    optionElement.textContent +=
                                        ' (Out of stock)'; // Optionally, add a message to the text
                                }

                                // Set as selected if it's the default
                                if (option.is_default) {
                                    optionElement.selected = true;
                                }

                                // Append option element to select
                                attributeSelect.appendChild(optionElement);
                            }
                        });

                        // Append the attribute select to the list item
                        attributeSelect.addEventListener('change', updateHiddenInput);
                        listItem.appendChild(attributeSelect);
                    }
                });
            }

            // Append the list item to the target element (not shown in original code)
            // document.getElementById('product-list').appendChild(listItem); // Ensure you have a product-list element








            // Remove button
            var removeBtn = document.createElement('button');
            removeBtn.textContent = 'Remove';
            removeBtn.className = 'btn btn-danger btn-sm ml-2';
            removeBtn.onclick = function() {
                listItem.remove();
                updateHiddenInput();
            };
            listItem.appendChild(removeBtn);

            // Add the new list item to the selected products list
            document.getElementById('selected-products').appendChild(listItem);

            // Update the hidden input field
            updateHiddenInput();
        }

        function updateHiddenInput() {
            var selectedProducts = [];
            var productItems = document.getElementById('selected-products').children;
            var totalQuantity = 0;
            var totalPrice = 0;

            // Loop through each list item in the selected products list
            for (var i = 0; i < productItems.length; i++) {
                var productId = productItems[i].getAttribute('data-id');
                var quantity = parseInt(productItems[i].querySelector('input[type="number"]').value);
                var price = parseFloat(productItems[i].querySelectorAll('input[type="number"]')[1]
                    .value); // Adjusted to select the second input

                // Collect all selected attribute IDs for this product
                var attributeIds = [];
                var attributeSelects = productItems[i].querySelectorAll('select');
                attributeSelects.forEach(function(select) {
                    if (select.value) {
                        attributeIds.push(select.value);
                    }
                });

                // Join multiple attribute IDs with a separator (e.g., '-')
                var attributeIdsString = attributeIds.join('-');

                selectedProducts.push(productId + ':' + quantity + ':' + price + ':' +
                    attributeIdsString); // Store as "product_id:quantity:price:attribute_ids"

                // Update total quantity and total price
                totalQuantity += quantity;
                totalPrice += price * quantity;
            }

            // Set the value of the hidden input field to the selected product IDs, quantities, prices, and attributes
            document.getElementById('related-products-input').value = selectedProducts.join(',');

            // Update total quantity and total price inputs
            document.getElementById('total-quantity').value = totalQuantity;
            document.getElementById('total-price').value = totalPrice.toFixed(2);
        }
    </script>

    <script type="text/javascript">
        $('.cropme').simpleCropper();
    </script>

    <script src="{{ asset('assets/admin/js/product.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize Select2 with custom templateResult and templateSelection
            $('#user-dropdown').select2({
                placeholder: "Select User",
                allowClear: true,
                templateResult: function(data) {
                    if (!data.id) {
                        return data.text;
                    }

                    // Check if it's the "Create New Customer" option
                    if (data.id === 'create_new') {
                        return $('<span><i class="fas fa-plus-circle"></i> <strong>' + data.text +
                            '</strong></span>');
                    }

                    return data.text;
                },
                templateSelection: function(data) {
                    if (data.id === 'create_new') {
                        return $('<span><i class="fas fa-plus-circle"></i> <strong>' + data.text +
                            '</strong></span>');
                    }
                    return data.text;
                }
            });

            // Handle the Create New Customer option
            $('#user-dropdown').on('select2:select', function(e) {
                var selectedValue = e.params.data.id;
                if (selectedValue === 'create_new') {
                    // Open the popup
                    $('#createCustomerModal').modal('show');
                }
            });

            $('#product-dropdown').select2({
                placeholder: "Select Product",
                allowClear: true
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Initialize the phone input with intl-tel-input
            const phoneInput = document.querySelector("#customer-phone");
            const iti = window.intlTelInput(phoneInput, {
                initialCountry: "auto",
                geoIpLookup: function(success, failure) {
                    $.get("https://ipinfo.io", function() {}, "jsonp").always(function(resp) {
                        const countryCode = (resp && resp.country) ? resp.country : "us";
                        success(countryCode);
                    });
                },
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js" // Just for formatting/placeholders etc
            });

            // Function to update flag and country code display
            function updateFlagAndCode() {
                const countryData = iti.getSelectedCountryData();
                // Update flag and code display in the input
                $(phoneInput).intlTelInput("setCountry", countryData.iso2);
            }

            // Initial update on page load
            updateFlagAndCode();

            // Update flag and code when the country changes
            phoneInput.addEventListener("countrychange", updateFlagAndCode);
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('saveCustomerBtn').addEventListener('click', function() {
                const saveCustomerBtn = document.getElementById('saveCustomerBtn');
                const formElement = document.getElementById('createCustomerForm');

                if (!formElement) {
                    console.error('Form element not found');
                    return;
                }

                // Create FormData object from the form element
                const formData = new FormData(formElement);

                // Send data using fetch
                fetch('{{ route('admin-order-add-customer') }}', { // Adjust the URL to your route
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content') // CSRF token
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            toastr.success('Customer saved successfully!');
                            $('#createCustomerModal').modal('hide'); // Hide the modal
                            // Refresh the user dropdown
                            refreshUserDropdown();
                        } else {
                            alert('Error saving customer: ' + data.message);
                        }
                    })
                    .catch(error => console.error('Error:', error));
            });

            function refreshUserDropdown() {
                fetch('{{ route('admin-fetch-users') }}') // Adjust the URL to your route
                    .then(response => response.json())
                    .then(users => {
                        const userDropdown = document.getElementById('user-dropdown');
                        userDropdown.innerHTML =
                            '<option value="">{{ __('Select User') }}</option>'; // Clear existing options
                        userDropdown.innerHTML +=
                            '<option value="create_new">{{ __('Create New Customer') }}</option>'; // Add "Create New Customer" option

                        // Add new options
                        for (const user of users) {
                            userDropdown.innerHTML += `<option value="${user.id}" data-phone="${user.phone}" data-email="${user.email}">
                    ${user.name} - ${user.phone} - ${user.email}
                </option>`;
                        }

                        // Reinitialize Select2
                        $('#user-dropdown').select2({
                            width: '100%',
                            placeholder: '{{ __('Select User') }}',
                            templateResult: formatUserOption,
                            templateSelection: formatUserSelection
                        });
                    })
                    .catch(error => console.error('Error fetching users:', error));
            }

            function formatUserOption(option) {
                if (!option.id) {
                    return option.text;
                }
                var $option = $(
                    `<div class="d-flex justify-content-between">
                        <div>${option.text}</div>
                        <div>${$(option.element).data('phone')}</div>
                        <div>${$(option.element).data('email')}</div>
                    </div>`
                );
                return $option;
            }

            function formatUserSelection(option) {
                return option.text || option.id;
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const citySelect = $('#customer-city');

            // Function to fetch countries from the API
            function fetchCountries() {
                const apiUrl = 'https://restcountries.com/v3.1/all';

                fetch(apiUrl)
                    .then(response => response.json())
                    .then(countries => {
                        populateCountries(countries);
                    })
                    .catch(error => console.error('Error fetching country data:', error));
            }

            // Function to populate countries into the select element
            function populateCountries(countries) {
                // Clear existing options
                citySelect.empty().append('<option value="">{{ __('Select Country') }}</option>');

                // Add a new option for each country
                countries.forEach(country => {
                    const option = $('<option></option>')
                        .attr('value', country.cca2)
                        .text(country.name.common);
                    citySelect.append(option);
                });

                // Initialize Select2 after populating options
                citySelect.select2();
            }

            fetchCountries(); // Fetch countries when the page loads
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const citySelect = document.getElementById('customer-city-user');

            // Function to fetch countries from the API
            function fetchCountries() {
                const apiUrl = 'https://restcountries.com/v3.1/all';

                fetch(apiUrl)
                    .then(response => response.json())
                    .then(countries => {
                        populateCountries(countries);
                    })
                    .catch(error => console.error('Error fetching country data:', error));
            }

            // Function to populate countries into the select element
            function populateCountries(countries) {
                // Clear existing options
                citySelect.innerHTML = '<option value="">{{ __('Select Country') }}</option>';

                // Add a new option for each country
                countries.forEach(country => {
                    const option = document.createElement('option');
                    option.value = country.cca2; // Country code, adjust if necessary
                    option.textContent = country.name.common; // Country name
                    citySelect.appendChild(option);
                });
            }

            fetchCountries(); // Fetch countries when the page loads
        });
    </script>

    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            // Add event listener for save order button
            document.getElementById('save-order-btn').addEventListener('click', function() {
                const userIdInput = document.getElementById('user-id-input');
                const userDropdown = document.getElementById('user-dropdown');
                const formElement = document.getElementById('geniusform'); // Use 'geniusform' ID here

                if (!userIdInput || !userDropdown || !formElement) {
                    console.error('One or more elements not found');
                    return;
                }

                // Set the user ID in the hidden input
                userIdInput.value = userDropdown.value;

                // Create FormData object from the form element
                const formData = new FormData(formElement);

                // Send data using fetch
                fetch('{{ route('admin-save-order') }}', { // Ensure this route matches your web.php
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content') // CSRF token
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            toastr.success('Order saved successfully!');
                            formElement.reset();
                            location.reload();
                            userDropdown.selectedIndex = 0; // Reset to the first option

                            // Reset product dropdown
                            if (productDropdown) {
                                productDropdown.selectedIndex = 0; // Reset to the first option
                            }

                            // Optionally clear the user ID input if needed
                            userIdInput.value = '';

                            // Optionally, clear the form or perform other actions
                        } else {
                            toastr.error('Error saving order: ' + data.message);
                        }
                    })
                    .catch(error => console.error('Error:', error));
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#user-dropdown').select2({
                width: '100%',
                placeholder: '{{ __('Select User') }}',
                templateResult: formatUserOption,
                templateSelection: formatUserSelection
            });

            function formatUserOption(option) {
                if (!option.id) {
                    return option.text;
                }
                var $option = $(
                    `<div class="d-flex justify-content-between">
                    <div>${option.text}</div>
                    <div>${$(option.element).data('phone')}</div>
                    <div>${$(option.element).data('email')}</div>
                </div>`
                );
                return $option;
            }

            function formatUserSelection(option) {
                return option.text || option.id;
            }
        });
    </script>
@endsection
