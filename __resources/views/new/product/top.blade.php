<!-- get selected main id -->
@php
    $selected_main_id = "";
    $default_extra_price = 0;
    $default_extra_stock = 0;
@endphp

<!-- Attr -->
@if(isset($main_attributes) && !empty($main_attributes))
    @foreach($main_attributes as $main_attribute)
        @if(!empty($main_attribute['options']))
            @foreach($main_attribute['options'] as $option)
                @php
                    if(!in_array($option['id'],$options_ids)){
                     continue;
                    }
                    $active = "";
                   if(app('App\Http\Controllers\Front\CatalogController')::get_is_default($option['id'],$attributes)){
                    $active = "active";
                    $selected_main_id.=$option['id']."_";
                   }

                @endphp
            @endforeach
        @endif
    @endforeach
@else
    @php
        $default_extra_stock = $productt['stock'];
    @endphp
@endif

@php
    if(!empty($selected_main_id)){
     $get_main_info = app('App\Http\Controllers\Front\CatalogController')::get_main_info(rtrim($selected_main_id,'_'),$attributes);
     $default_extra_price = $get_main_info['price'];
     $default_extra_stock = $get_main_info['qty'];
    }
@endphp

<!-- End Attr -->

@php
    $attrPrice = 0;

    if($productt->user_id != 0){
      //$attrPrice = $productt->price + $gs->fixed_commission + ($productt->price/100) * $gs->percentage_commission ;
      }

  if(!empty($productt->size) && !empty($productt->size_price)){
        //$attrPrice += $productt->size_price[0];
    }

    if(!empty($productt->attributes)){
      $attrArr = json_decode($productt->attributes, true);
    }
@endphp


@if (!empty($attrArr))
    @foreach ($attrArr as $attrKey => $attrVal)
        @if (array_key_exists("details_status",$attrVal) && $attrVal['details_status'] == 1)
            @foreach ($attrVal['values'] as $optionKey => $optionVal)
                @if ($loop->first)
                    @if (!empty($attrVal['prices'][$optionKey]))
                        @php
                            $attrPrice = $attrPrice + $attrVal['prices'][$optionKey] * $curr->value
                        @endphp
                    @endif
                @endif
            @endforeach
        @endif
    @endforeach
@endif

@php
    $withSelectedAtrributePrice = $attrPrice+$productt->price;
    $withSelectedAtrributePrice = round(($withSelectedAtrributePrice) * $curr->value,2)

@endphp

