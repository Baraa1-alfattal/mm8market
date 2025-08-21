<!-- print attr -->
@if(isset($main_attributes) && !empty($main_attributes))
    @php
        $selected_main_id = "";
    @endphp
    <div class="row">
        <div class="col-md-6">
            @foreach($main_attributes as $main_attribute)
                <div class="options content-color" style="
    clear: both;
">
                    <div class="option">
                        <strong>{{ $main_attribute['name'] }}</strong>
                    </div>
                    <div class="option">
                        @if(!empty($main_attribute['options']))
                            <div class="form-group">
                                <select class="form-control" name="option_{{ $main_attribute['id'] }}">
                                    @foreach($main_attribute['options'] as $option)
                                        @php
                                            if(!in_array($option['id'],$options_ids)){
                                             continue;
                                            }
                                            $active = "";
                                            $checked = "";
                                           if(app('App\Http\Controllers\Front\CatalogController')::get_is_default($option['id'],$attributes)){
                                            $active = "active";
                                            $selected_main_id.=$option['id']."_";
                                            $checked = "selected='selected'";
                                           }
                                        @endphp
                                        <option {{ $checked }} value="{{ $option['id'] }}">
                                            {{ $option['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        <!--<ul style="margin-top: 5px;margin-bottom: 5px;">
                        @foreach($main_attribute['options'] as $option)
                            <li class="@if(empty($option['color_code'])) {{ $active }} size @endif">
                                <a href="#" class="@if(!empty($option['color_code'])) {{ $active }} @endif">
                                    <input style="
    visibility: hidden;
    width: 0;
" data-group-id="{{ $main_attribute['id'] }}" data-group="{{ $main_attribute['name'] }}"
                                           data-value="{{ $option['name'] }}" data-color="{{ $option['color_code'] }}"
                                           {{ $checked }} class="input-color" type="radio" data-product-attribute="2"
                                           name="option_{{ $main_attribute['id'] }}" value="{{ $option['id'] }}">
                                    <span class="color @if(empty($option['color_code'])) auto-size @endif"
                                          style="@if(!empty($option['color_code'])) background-color: {{ $option['color_code'] }} @endif">
                                        @if(!empty($option['color_code']))
                                <i class="fa fa-check"></i>
@else
                                    {{ $option['name'] }}
                                @endif
                                    </span>
                                                </a>
                                            </li>
@endforeach
                                </ul>-->
                        @endif
                    </div>

                </div>
            @endforeach
        </div>
        <div class="col-md-6 text-center">
            <br>
            <input style="width: 50px" class="text-center" type="number" id="product_number" min="1" max="{{ $default_extra_stock }}" value="1">
            <br><br>
            <button class="btn btn-sm add_to"
                    data-product-id="{{ $productt->id }}"
               id="add_to_cart_btn">
                {{ __('lang.add_to_cart') }}
            </button>
        </div>
    </div>
@endif