{{-- <p>{!! $name !!}</p> --}}

{{-- @foreach($options as $attribute_option) --}}

    @php
        $btnPressed = false;

    @endphp

    <div class="btn-group" role="group" aria-label="Basic example">

            @if($default == 1)
                <button type="button" class="{{$class_name}} btn_{{$id}} button-group_{{$name}}  mt-2" name="product_attribute_option"
                    id ="product_attribute_option btn_{{$id}}" onclick="myFunction({{$id}},'{{$name}}')" value="{{ $options }}"
                    style="background-color: #023431;">{{ $options }}</button>
            @else
                <button type="button" class="{{$class_name}} btn_{{$id}}  button-group_{{$name}}   mt-2" name="product_attribute_option"
                    id ="product_attribute_option btn_{{$id}}" onclick="myFunction({{$id}},'{{$name}}')" value="{{ $options }}">{{ $options }}</button>
            @endif

    </div>




<script>



function myFunction(id,name) {
    var name_btn = 'btn_'+id;
    var name_groub = 'button-group_'+name;
    var buttons = document.getElementsByClassName(name_groub);
    for(var i = 0; i < buttons.length; i++){
        var button = buttons[i].style.backgroundColor = '#088178';
    }
    var ele = document.getElementsByClassName(name_btn);
    var currentColor = ele[0].style.backgroundColor;
    var newColor = currentColor === 'rgb(2, 52, 49)' ? '#088178' : '023431';
    if(ele.length > 0){
        for(var i = 0; i < ele.length; i++){
            ele[i].style.backgroundColor = newColor;
        }
    }else{
        console.log('we can`t find the element');
    }
}

</script>



