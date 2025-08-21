<table class="table table-bordered">
    <thead>
    <tr>
        <th>{{ $name }}</th>
    </tr>
    </thead>
    <tbody>
    <tr class="product-attribute-row" data-id="{{ $id }}">
        @foreach($options as $attribute_option)
            @php
            $checked = "";
            if(!empty($product) && !empty($product->options)){
             foreach ($product->options as $option){
               if($option->option_id==$attribute_option->id){
                  $checked = "checked=''";
               }
             }
            }
            @endphp
            <td>
                <div class="checkbox">
                    <label>{{ $attribute_option->name }}</label><br>
                    <input {{ $checked }} class="product-attribute-option" type="checkbox" name="product_attribute_option[]" value="{{ $attribute_option->id }}">
                    <input type="hidden" class="product-attribute-name" value="{{ $attribute_option->name }}">
                    <input type="hidden" class="product-attribute-color" value="{{ $attribute_option->color_code }}">
                </div>
            </td>
        @endforeach
    </tr>
    </tbody>
</table>
