@extends('layouts.vendor')
@section('styles')
    <link href="{{asset('assets/admin/css/product.css')}}" rel="stylesheet"/>
    <link href="{{asset('assets/admin/css/jquery.Jcrop.css')}}" rel="stylesheet"/>
    <link href="{{asset('assets/admin/css/Jcrop-style.css')}}" rel="stylesheet"/>
@endsection
@section('content')
    <div class="content-area">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ $langg->lang820 }} <a class="add-btn" href="{{ route('admin-prod-types') }}">
                            <i class="fas fa-arrow-left"></i> {{ $langg->lang550 }}</a>
                    </h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('vendor-dashboard') }}">{{ $langg->lang441 }} </a>
                        </li>
                        <li>
                            <a href="javascript:">{{ $langg->lang817 }} </a>
                        </li>
                        <li>
                            <a href="{{ route('vendor-offers-index') }}">{{ $langg->lang818 }}</a>
                        </li>
                        <li>
                            <a href="{{ route('vendor-offers-index') }}">{{ $langg->lang820 }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <form id="geniusform" action="{{route('vendor-offers-update',$data->id)}}" method="POST"
              enctype="multipart/form-data">
            {{csrf_field()}}
            <div class="row">
                <div class="col-lg-8">
                    <div class="add-product-content">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="product-description">
                                    <div class="body-area">
                                        <div class="gocover"
                                             style="background: url({{asset('assets/images/'.$gs->admin_loader)}}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>
                                        @include('includes.admin.form-both')
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ $langg->lang510 }}* </h4>
                                                    <p class="sub-heading">EN{{-- $langg->lang517 --}}</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                       placeholder="{{ $langg->lang510 }}"
                                                       name="title" required="" value="{{ $data->title }}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ $langg->lang510 }}* </h4>
                                                    <p class="sub-heading">Ar {{-- $langg->lang517 --}}</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                       placeholder="{{ $langg->lang510 }}"
                                                       name="title_ar" required="" value="{{ $data->title_ar }}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ $langg->lang637 }}*</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <select id="cat" name="category_id" required="">
                                                    <option value="">{{ $langg->lang691 }}</option>
                                                    @foreach($cats as $cat)
                                                        <option data-href="{{ route('vendor-subcat-load',$cat->id) }}"
                                                                value="{{$cat->id}}" {{$cat->id == $data->category_id ? "selected":""}}>
                                                            {{$cat->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ $langg->lang638 }}*</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <select id="subcat" name="subcategory_id" disabled="">
                                                    <option value="">{{ $langg->lang639 }}</option>
                                                    @if($data->subcategory_id == null)
                                                        @foreach($data->category->subs as $sub)
                                                            <option
                                                                data-href="{{ route('admin-childcat-load',$sub->id) }}"
                                                                value="{{$sub->id}}">{{$sub->name}}</option>
                                                        @endforeach
                                                    @else
                                                        @foreach($data->category->subs as $sub)
                                                            <option
                                                                data-href="{{ route('admin-childcat-load',$sub->id) }}"
                                                                value="{{$sub->id}}" {{$sub->id == $data->subcategory_id ? "selected":""}}>
                                                                {{$sub->name}}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ $langg->lang640 }}*</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <select id="childcat" name="childcategory_id" disabled="">
                                                    {{$data->subcategory_id == null ? "disabled":""}}>
                                                    <option value="">{{ $langg->lang641 }}</option>
                                                    @if($data->subcategory_id != null)
                                                        @if($data->childcategory_id == null)
                                                            @foreach($data->subcategory->childs as $child)
                                                                <option value="{{$child->id}}">{{$child->name}}</option>
                                                            @endforeach
                                                        @else
                                                            @foreach($data->subcategory->childs as $child)
                                                                <option value="{{$child->id}} "
                                                                    {{$child->id == $data->childcategory_id ? "selected":""}}>{{$child->name}}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ $langg->lang632 }}*</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <select id="product_id" name="product_id" disabled="">
                                                    {{$data->product_id == null ? "disabled":""}}>
                                                    <option value="">{{ $langg->lang641 }}</option>
                                                    @if($data->product_id != null)
                                                        @if($data->product_id == null)
                                                            @foreach($prods as $prod)
                                                                <option value="{{$prod->id}}">{{$prod->name}}</option>
                                                            @endforeach
                                                        @else
                                                            @foreach($prods as $prod)
                                                                <option value="{{$prod->id}} "
                                                                    {{$prod->id == $data->product_id ? "selected":""}}>{{$prod->name}}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ $langg->lang669 }}*</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input name="stock" type="text" class="input-field"
                                                       placeholder="{{ $langg->lang666 }}" value="{{$data->stock}}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12 text-center">
                                                <button class="addProductSubmit-btn"
                                                        type="submit">{{ $langg->lang739 }} {{ $langg->lang817 }}</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="add-product-content">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="product-description">
                                    <div class="body-area">

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ $langg->lang511 }} *</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="img-upload custom-image-upload">
                                                    <div id="image-preview" class="img-preview"
                                                         style="background: url({{ $data->photo ? asset('assets/images/vendoroffers/'.$data->photo):asset('assets/images/noimage.png') }});">
                                                        <label for="image-upload" class="img-label" id="image-label"><i
                                                                class="icofont-upload-alt"></i>{{ __('Upload Image') }}
                                                        </label>
                                                        <input type="file" name="photo" class="img-upload"
                                                               id="image-upload"
                                                            {{ filter_var($data->photo,FILTER_VALIDATE_URL) ? 'required' : '' }}>
                                                    </div>
                                                    <p class="img-alert mt-2 text-danger d-none"></p>
                                                    <p class="text"> {{ 'Prefered Size: (1920x800) or Square Size.' }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ $langg->lang664 }}*
                                                    </h4>
                                                    <p class="sub-heading">
                                                        ({{ $langg->lang665 }} {{$sign->name}})
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input name="price" step="0.1" type="number" class="input-field"
                                                       placeholder="{{ $langg->lang666 }}" required="" min="0"
                                                       value="{{$data->price}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <form>
    </div>
@endsection
@section('scripts')
    <script src="{{asset('assets/admin/js/jquery.Jcrop.js')}}"></script>
    <script src="{{asset('assets/admin/js/jquery.SimpleCropper.js')}}"></script>
    <script type="text/javascript">
        $('.cropme').simpleCropper();
    </script>
    <script type="text/javascript">
        $(document).on('change', '#childcat', function () {
            cat = $('#cat').val();
            subcat = $('#subcat').val();
            childcat = $('#childcat').val();
            $.get("getproducts", {cat: cat, subcat: subcat, childcat: childcat})
                .done(function (data) {
                    $('#product_id').removeAttr("disabled")
                    $.each(data, function (i, item) {
                        $('#product_id').append($('<option>', {
                            value: item.id,
                            text: item.name
                        }));
                    });
                });
        });
    </script>
    <script src="{{asset('assets/vendor/js/product.js')}}"></script>
@endsection
