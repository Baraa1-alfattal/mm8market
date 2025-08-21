<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, maximum-scale=1" />
    <title></title>
    <style>
        .scrollable-container {
            max-height: 300px;
            /* Set the maximum height for the container */
            overflow-y: auto;
            /* Enable vertical scrolling */
        }

        .col-header,
        .col-content {
            width: 40px;
            /* Set the fixed width for both header and content cells */
            padding: 20px 20px 20px;
            /* Optional: Center the content in the cells */
        }

        .col-header {
            padding: 10px;
            /* Add padding to increase space between text and table lines */
        }


        .col-content {
            min-width: 100px;
            /* Set the minimum width for both header and content cells */
            /* Allow the width to grow as needed */
            padding: 20px;
            /* Optional: Adjust padding as needed */
        }
    </style>
</head>

<body>

    <div class="scrollable-container">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th class="col-header">{{ $name }}</th>
                </tr>
            </thead>
            <tbody>
                <tr class="product-attribute-row" data-id="{{ $id }}">
                    @if (!empty($options))
                        @foreach ($options as $attribute_option)
                            @php
                                $checked = '';
                                $selectedImageId = ''; // Initialize selected image ID
                                if (!empty($product) && !empty($product->options)) {
                                    foreach ($product->options as $option) {
                                        if ($option->option_id == $attribute_option->id) {
                                            $checked = "checked=''";
                                            // Get the selected image ID for this option if it exists
                                            $selectedImageId = $option->image_id ?? '';
                                        }
                                    }
                                }
                            @endphp
                            <td class="col-content">
                                @if (isset($attribute_option->id))
                                    <div class="checkbox">
                                        <label>{{ $attribute_option->name }}</label><br>
                                        <input {{ $checked }} class="product-attribute-option" type="checkbox"
                                            name="product_attribute_option[]" value="{{ $attribute_option->id }}">
                                        <input type="hidden" class="product-attribute-name"
                                            value="{{ $attribute_option->name }}">
                                        <input type="hidden" class="product-attribute-color"
                                            value="{{ $attribute_option->color_code }}">
                                        <!-- Hidden input field to store image ID for this option -->
                                        <input type="hidden" class="selected-image-id"
                                            data-option-id="{{ $attribute_option->id }}" value="{{ $selectedImageId }}">
                                    </div>
                                    <!-- Select dropdown with images -->
                                    @if ($name == 'Color' || $name == 'color' || $name == 'color ' || $name == 'colore' || $name == 'Colore')
                                        <select class="js-example-basic-single selectpicker bs-select form-control"
                                            data-show-subtext="true" data-live-search="true" data-size="8"
                                            name="drawing_{{ $attribute_option->id }}">
                                            <option value=""></option>

                                            @if (empty($selectedImageId) && isset($attribute_option->id))
                                                <!-- Check if no image is selected -->
                                                <?php
                                                $gallery = DB::table('galleries')
                                                    ->where('color_atterbute_id', $attribute_option->id)
                                                    ->where('product_id', optional($product)->id)
                                                    ->first();
                                                ?>
                                                @if ($gallery)
                                                    <option
                                                        data-image="{{ asset('/assets/images/galleries/' . $gallery->photo) }}"
                                                        value="{{ $gallery->id }}" selected>
                                                        {{ $gallery->photo }}
                                                    </option>
                                                @endif
                                            @endif
                                            @if (!empty($product->galleries))
                                                @foreach ($product->galleries as $gallery)
                                                    @if ($selectedImageId == $gallery->id)
                                                        <!-- Skip the already selected image -->
                                                        @continue
                                                    @endif
                                                    <option
                                                        data-image="{{ asset('/assets/images/galleries/' . $gallery->photo) }}"
                                                        value="{{ $gallery->id }}">
                                                        {{ $gallery->photo }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    @endif
                                @endif
                            </td>
                        @endforeach
                    @endif
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>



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
            $('.selected-image-id[data-option-id="' + optionId + '"]').val(
            selectedImageId); // Set the hidden input field value for this option
        });

        function formatState(state) {
            if (!state.id) {
                return state.text;
            }
            var $state = $(
                '<span><img src="' + state.element.getAttribute("data-image") +
                '" class="img-flag image-preview" /> ' + state.text + '</span>'
            );
            return $state;
        }
    });
</script>
