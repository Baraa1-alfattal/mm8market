{{-- <p>{!! $options !!}</p> --}}

{{-- @foreach ($options as $attribute_option) --}}
<style>
    .circle {
        display: none;
        position: absolute;
        top: 10px;
        right: 10px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: #4cd964;


    }

    .circle.visible {
        display: block;
    }
</style>
@php
    $btnPressed = false;

@endphp

<div class="btn-group" role="group" aria-label="Basic example">

    @if ($default == 1)
        @if ($name == 'colors')
            <div class="attr-detail attr-color mb-15">
                <ul class="list-filter color-filter">
                    <li class="selected_item" onclick="myColorFunction(this)">
                        <div class="circle" id="circle">
                        </div>
                        <a href="#" data-color="{{ $options }}"
                            style="background-color: transparent !important ; border-color:transparent !important"
                            class="{{ $class_name }} btn_{{ $id }} button-group_{{ $name }}  mt-2"
                            id="product_attribute_option btn_{{ $id }}" value="{{ $options }}">
                            <span
                                style="color: transparent !important ; background: {{ $options }}">{{ $options }}</span>
                        </a>
                    </li>
                    
                </ul>
            </div>
        @else
            <button type="button"
                class="{{ $class_name }} btn_{{ $id }} button-group_{{ $name }}  mt-2"
                name="product_attribute_option" id="product_attribute_option btn_{{ $id }}"
                onclick="myFunction({{ $id }},'{{ $name }}')" value="{{ $options }}"
                style="background-color: #023431;">{{ $options }}</button>
        @endif
    @else
        @if ($name == 'colors')
            <div class="attr-detail attr-color mb-15">
                <ul class="list-filter color-filter">
                    <li class="selected_item" onclick="myColorFunction(this)">
                        <div class="circle">
                        </div>
                        <a href="#" data-color="{{ $options }}"
                            style="background-color: transparent !important; border-color:transparent !important"
                            class="{{ $class_name }} btn_{{ $id }} button-group_{{ $name }}  mt-2"
                            id="product_attribute_option btn_{{ $id }}" value="{{ $options }}">
                            <span
                                style="color: transparent !important ; background: {{ $options }}">{{ $options }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        @else
            <button type="button"
                class="{{ $class_name }} btn_{{ $id }}  button-group_{{ $name }}   mt-2"
                name="product_attribute_option" id="product_attribute_option btn_{{ $id }}"
                onclick="myFunction({{ $id }},'{{ $name }}')"
                value="{{ $options }}">{{ $options }}</button>
        @endif

    @endif

</div>




<script>
    function myFunction(id, name) {
        console.log(id);
        console.log(name);
        var name_btn = 'btn_' + id;
        var name_groub = 'button-group_' + name;
        var buttons = document.getElementsByClassName(name_groub);
        for (var i = 0; i < buttons.length; i++) {
            var button = buttons[i].style.backgroundColor = '#f4ece5';
        }
        var ele = document.getElementsByClassName(name_btn);
        var currentColor = ele[0].style.backgroundColor;
        var newColor = currentColor === 'rgb(2, 52, 49)' ? '#f4ece5' : '023431';
        if (ele.length > 0) {
            for (var i = 0; i < ele.length; i++) {
                ele[i].style.backgroundColor = newColor;
            }
        } else {
            console.log('we can`t find the element');
        }
    }

    function myColorFunction(seclect_item) {

        var circle = seclect_item.querySelector('.circle');
        var circles = document.querySelectorAll('.circle');

        // Hide circles for all seclect_item
        circles.forEach(function(circle) {
            circle.classList.remove('visible');
        });

        // Show circle for the clicked seclect_item
        circle.classList.toggle('visible');
    }

    document.addEventListener('DOMContentLoaded', function() {
        // // Show circle for the first box by default
        // var firstBox = document.querySelector('.circle_default');
        // var firstCircle = firstBox.querySelector('.circle');
        // firstCircle.classList.add('visible');

        var element = document.getElementById('circle');
        element.classList.add('visible');

    });
</script>
