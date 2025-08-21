@php
@endphp
@if($productt->emptyStock()  && empty($main_attributes))
    <div class="stock out-of-stock-div">
        <span class="btn-danger">{{ __('lang.out_of_stock') }}</span>
    </div>
    @else
    <div class="stock out-of-stock-div" {{ $show_out_of_stock }}>
        <span class="btn-danger">{{ __('lang.out_of_stock') }}</span>
    </div>
@endif


<div class="stock in-stock-div" {!! $hide_cart !!}>
    <span class="btn-success">{{ __('lang.in_stock') }}</span>
    {{--<span class="status-stock"> <span class="glyphicons glyphicons-cargo"></span>  1  Piece</span>--}}
</div>