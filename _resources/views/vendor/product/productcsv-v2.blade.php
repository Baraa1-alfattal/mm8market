@extends('layouts.vendor')
@section('styles')
    <link href="{{ asset('assets/vendor/css/product.css') }}" rel="stylesheet" />
    <style type="text/css">
        .dropdown-menu-action {
            left: -130%;
        }

        .btn-group-action .btn-action {
            cursor: default
        }

        #box-header-module {
            box-shadow: 10px 10px 10px #dddddd;
        }

        .nav-tabs>li.active>a,
        .nav-tabs>li.active>a:focus,
        .nav-tabs>li.active>a:hover {
            border: none;
        }

        .nav-tabs>li>a {
            border: none;
        }

        .breadcrumb {
            margin: 0 0 0 0;
            padding: 0 0 0 0;
        }

        .nav-tabs li {
            padding: 7px;
        }

        .hide {
            display: none;
        }

    </style>
@endsection
@section('content')
    <div class="content-area">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('Product Bulk Upload') }}</h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('Products') }} </a>
                        </li>
                        <li>
                            <a href="{{ route('vendor-prod-index') }}">{{ __('All Products') }}</a>
                        </li>
                        <li>
                            <a href="{{ route('vendor-prod-import') }}">{{ __('Bulk Upload') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="add-product-content">
            <div class="row">
                <div class="col-lg-12 p-5">
                    @if (Request::get('file') && Request::get('import'))
                        <ul class='nav nav-tabs mb-3'>
                            <li style="background:#eeeeee"><a style="color:#111"
                                    onclick="if(confirm('Are you sure want to leave ?')) location.href=''"
                                    href='javascript:;'><i class='fa fa-download'></i> Upload a File &raquo;</a></li>
                            <li style="background:#eeeeee"><a style="color:#111" href='#'><i class='fa fa-cogs'></i>
                                    Adjustment
                                    &raquo;</a>
                            </li>
                            <li style="background:#ffffff" class='active'><a style="color:#111" href='#'><i
                                        class='fa fa-cloud-download'></i> Importing &raquo;</a></li>
                        </ul>

                        <!-- Box -->
                        <div id='box_main' class="box box-primary pl-3">
                            <div class="box-header with-border">
                                <h3 class="box-title">Importing</h3>
                                <div class="box-tools">
                                </div>
                            </div>

                            <div class="box-body">

                                <p style='font-weight: bold' id='status-import'><i class='fa fa-spin fa-spinner'></i> Please
                                    wait
                                    importing...</p>
                                <div class="progress">
                                    <div id='progress-import' class="progress-bar progress-bar-primary progress-bar-striped"
                                        role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"
                                        style="width: 0%">
                                        <span class="sr-only">40% Complete (success)</span>
                                    </div>
                                </div>

                                @push('bottom')
                                    <script type="text/javascript">
                                        $(function() {
                                            var total = {{ intval(Session::get('total_data_import')) }};

                                            var int_prog = setInterval(function() {
                                                console.log("lama")
                                                $.post("{{ url('vendor/products/do-import-chunk?file=' . Request::get('file')) }}", {
                                                    resume: 1,
                                                    _token: "{{ csrf_token() }}"
                                                }, function(resp) {
                                                    console.log(resp.progress);
                                                    $('#progress-import').css('width', resp.progress + '%');
                                                    $('#status-import').html(
                                                        "<i class='fa fa-spin fa-spinner'></i> Please wait importing... (" +
                                                        resp.progress + "%)");
                                                    $('#progress-import').attr('aria-valuenow', resp.progress);
                                                    if (resp.progress >= 100) {
                                                        $('#status-import').addClass('text-success').html(
                                                            "<i class='fa fa-check-square-o'></i> Import Data Completed !");
                                                        clearInterval(int_prog);
                                                    }
                                                })


                                            }, 2500);

                                            $.post("{{ url('vendor/products/do-import-chunk') . '?file=' . Request::get('file') }}", {
                                                _token: "{{ csrf_token() }}"
                                            }, function(
                                                resp) {
                                                if (resp.status == true) {
                                                    $('#progress-import').css('width', '100%');
                                                    $('#progress-import').attr('aria-valuenow', 100);
                                                    $('#status-import').addClass('text-success').html(
                                                        "<i class='fa fa-check-square-o'></i> Import Data Completed !");
                                                    clearInterval(int_prog);
                                                    $('#upload-footer').show();
                                                    console.log('Import Success');
                                                }
                                            })

                                        })
                                    </script>
                                @endpush

                            </div><!-- /.box-body -->

                            <div class="box-footer mt-3" id='upload-footer' style="display:none">
                                <div class='pull-right'>
                                    <a href='{{ url('vendor/products/import-v2') }}' class='btn btn-default'><i
                                            class='fa fa-upload'></i>
                                        Upload
                                        Other
                                        File</a>
                                    <a href='{{ url('vendor/products') }}' class='btn btn-success'>Finish</a>
                                </div>
                            </div><!-- /.box-footer-->

                        </div><!-- /.box -->
                    @endif

                    @if (Request::get('file') && !Request::get('import'))
                        <ul class='nav nav-tabs mb-3'>
                            <li style="background:#eeeeee"><a style="color:#111"
                                    onclick="if(confirm('Are you sure want to leave ?')) location.href='{{ url('vendor/products/import-v2') }}'"
                                    href='javascript:;'><i class='fa fa-download'></i> Upload a File &raquo;</a></li>
                            <li style="background:#ffffff" class='active'><a style="color:#111" href='#'><i
                                        class='fa fa-cogs'></i>
                                    Adjustment &raquo;</a></li>
                            <li style="background:#eeeeee"><a style="color:#111" href='#'><i
                                        class='fa fa-cloud-download'></i>
                                    Importing
                                    &raquo;</a></li>
                        </ul>

                        <!-- Box -->
                        <div id='box_main' class="box box-primary pl-3">
                            @php
                                $action = url('vendor/products/done-import') . '?file=' . Request::get('file') . '&import=1';
                            @endphp

                            <form method='post' id="form" enctype="multipart/form-data" action='{{ $action }}'>
                                <div class="box-header with-border">
                                    <h3 class="box-title">Adjustment</h3>
                                    <div class="box-tools">
                                        <div class='callout callout-info'>
                                            * Just ignoring the column where you are not sure the data is suit with the
                                            column
                                            or
                                            not.<br />
                                            * Warning !, Unfortunately at this time, the system can't import column that
                                            contains
                                            image or
                                            photo
                                            url.
                                        </div>
                                        <div class="row pt-3">
                                            <div class="col-sm-3">
                                                <select name="product_type" id="product_type" required>
                                                    <option value="">Select Product Type</option>
                                                    @foreach ($data['product_types'] as $item)
                                                        <option value="{{ $item }}">{{ $item }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-sm-3">
                                                <select name="category_id" id="category_id" required>
                                                    <option value="">Select Category</option>
                                                    @foreach ($data['categories'] as $item)
                                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-sm-3">
                                                <select name="subcategory_id" id="subcategory_id">
                                                    <option value="">Select Sub Category</option>
                                                    @foreach ($data['sub_categories'] as $item)
                                                        <option value="{{ $item->id }}" class="hide"
                                                            data-category="{{ $item->category_id }}">{{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-sm-3">
                                                <select name="childcategory_id" id="childcategory_id">
                                                    <option value="">Select Child Category</option>
                                                    @foreach ($data['child_categories'] as $item)
                                                        <option value="{{ $item->id }}" class="hide"
                                                            data-sub-category="{{ $item->subcategory_id }}">
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                    </div>
                                </div>


                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <div class="box-body table-responsive no-padding">

                                    @push('head')
                                        <style type="text/css">
                                            th,
                                            td {
                                                white-space: nowrap;
                                            }

                                        </style>
                                    @endpush
                                    <table class='table table-bordered' style="width:130%">
                                        <thead>
                                            <tr class='success'>
                                                @foreach ($table_columns as $k => $column)
                                                    @php
                                                        $help = '';
                                                        if (in_array($column, ['id', 'created_at', 'updated_at', 'deleted_at', 'product_type', 'user_id', 'category_id', 'subcategory_id', 'childcategory_id', 'attributes', 'thumbnail', 'file', 'size', 'size_qty', 'size_price', 'status', 'views', 'tags', 'features', 'colors', 'product_condition', 'ship', 'is_meta', 'meta_tag', 'meta_description', 'youtube', 'type', 'catalog_id', 'is_catalog', 'whole_sell_discount', 'whole_sell_qty', 'discount_date', 'is_discount', 'sale', 'trending', 'big', 'latest', 'hot', 'featured', 'measure', 'previous_price', 'stock', 'license_qty', 'license', 'platform', 'link', 'region', 'licence_type', 'best', 'top'])) {
                                                            continue;
                                                        }
                                                        if (substr($column, 0, 3) == 'id_') {
                                                            $relational_table = substr($column, 3);
                                                            $help = "<a href='#' title='This is foreign key, so the System will be inserting new data to table `$relational_table` if doesn`t exists'><strong>(?)</strong></a>";
                                                        }
                                                    @endphp
                                                    <th data-no-column='{{ $k }}'>{{ $column }}
                                                        {!! $help !!}
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <tr>
                                                @foreach ($table_columns as $k => $column)
                                                    @php
                                                        if (in_array($column, ['id', 'created_at', 'updated_at', 'deleted_at', 'product_type', 'user_id', 'category_id', 'subcategory_id', 'childcategory_id', 'attributes', 'thumbnail', 'file', 'size', 'size_qty', 'size_price', 'status', 'views', 'tags', 'features', 'colors', 'product_condition', 'ship', 'is_meta', 'meta_tag', 'meta_description', 'youtube', 'type', 'catalog_id', 'is_catalog', 'whole_sell_discount', 'whole_sell_qty', 'discount_date', 'is_discount', 'sale', 'trending', 'big', 'latest', 'hot', 'featured', 'measure', 'previous_price', 'stock', 'license_qty', 'license', 'platform', 'link', 'region', 'licence_type', 'best', 'top'])) {
                                                            continue;
                                                        }
                                                    @endphp
                                                    <td data-no-column='{{ $k }}'>
                                                        @php
                                                            $required = $column == 'sku' || $column == 'name' || $column == 'price' ? 'required' : '';
                                                        @endphp
                                                        <select style='width:120px' class='form-control select_column'
                                                            {{ $required }} name='select_column[{{ $k }}]'>
                                                            <option value=''>** Set Column for {{ $column }}</option>

                                                            @foreach ($data_import_column as $key => $import_column)
                                                                <option value='{{ $key }}'>
                                                                    {{ $import_column }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                @endforeach
                                            </tr>
                                        </tbody>
                                    </table>


                                </div><!-- /.box-body -->

                                @push('bottom')
                                    <script type="text/javascript">
                                        $(function() {
                                            var total_selected_column = 0;
                                            setInterval(function() {
                                                total_selected_column = 0;
                                                $('.select_column').each(function() {
                                                    var n = $(this).val();
                                                    if (n) total_selected_column = total_selected_column + 1;
                                                })
                                            }, 200);
                                        })

                                        function check_selected_column() {
                                            var total_selected_column = 0;
                                            $('.select_column').each(function() {
                                                var n = $(this).val();
                                                if (n) total_selected_column = total_selected_column + 1;
                                            })
                                            if (total_selected_column == 0) {
                                                swal("Oops...", "Please at least 1 column that should adjusted...", "error");
                                                return false;
                                            } else {
                                                return true;
                                            }
                                        }
                                    </script>
                                @endpush

                                <div class="box-footer">
                                    <div class='pull-right'>
                                        <a onclick="if(confirm('Are you sure want to leave ?')) location.href='{{ url('vendor/products/import-v2') }}'"
                                            href='javascript:;' class='btn btn-default'>Cancel</a>
                                        <input type='submit' class='btn btn-primary' name='submit'
                                            onclick='return check_selected_column()' value='Import Data' />
                                    </div>
                                </div><!-- /.box-footer-->
                            </form>
                        </div><!-- /.box -->
                    @endif

                    @if (!Request::get('file'))
                        <ul class='nav nav-tabs mb-3'>
                            <li style="background:#ffffff" class='active'><a style="color:#111"
                                    onclick="if(confirm('Are you sure want to leave ?')) location.href='{{ url('vendor/products/import-v2') }}'"
                                    href='javascript:;'><i class='fa fa-download'></i> Upload a File &raquo;</a></li>
                            <li style="background:#eeeeee"><a style="color:#111" href='#'><i class='fa fa-cogs'></i>
                                    Adjustment
                                    &raquo;</a>
                            </li>
                            <li style="background:#eeeeee"><a style="color:#111" href='#'><i
                                        class='fa fa-cloud-download'></i>
                                    Importing
                                    &raquo;</a></li>
                        </ul>

                        <!-- Box -->
                        <div id='box_main' class="box box-primary pl-3">
                            <div class="box-header with-border">
                                <h3 class="box-title">Upload a File</h3>
                                <div class="box-tools">

                                </div>
                            </div>

                            @php
                                $action = url('vendor/products/do-upload-import-data');
                            @endphp

                            <form method='post' id="form" enctype="multipart/form-data" action='{{ $action }}'>
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <div class="box-body">

                                    <div class='callout callout-success'>
                                        <h5>Before doing upload a file, its better to read this bellow instructions:</h5>
                                        * File format should be : xls or xlsx or csv<br />
                                        * If you have a big file data, we can't guarantee. So, please split those files into
                                        some parts
                                        of
                                        file (at least max 5 MB).<br />
                                        * This tool is generate data automatically so, be carefull about your table xls
                                        structure.
                                        Please
                                        make sure correctly the table
                                        structure.<br />
                                        * Table structure : Line 1 is heading column , and next is the data.
                                    </div>

                                    <div class='form-group'>
                                        <label>File XLS / CSV</label>
                                        <input type='file' name='userfile' class='form-control pl-0' required
                                            style="border: none;" />
                                        <div class='help-block'>File type supported only : XLS, XLSX, CSV</div>
                                    </div>
                                </div><!-- /.box-body -->

                                <div class="box-footer">
                                    <div class='pull-right'>
                                        <input type='submit' class='btn btn-primary mybtn1' name='submit' value='Upload' />
                                    </div>
                                </div><!-- /.box-footer-->
                            </form>
                        </div><!-- /.box -->
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        $(function() {
            $("#category_id").change(function() {
                let category = $(this).val();
                $("#subcategory_id option").addClass("hide");
                $("#subcategory_id option[data-category='" + category + "']").removeClass("hide");
                $("#subcategory_id").val("");
                $("#childcategory_id").val("");
                $("#childcategory_id option").addClass("hide");
            });
            $("#subcategory_id").change(function() {
                let subcategory = $(this).val();
                $("#childcategory_id").val("");
                $("#childcategory_id option").addClass("hide");
                $("#childcategory_id option[data-sub-category='" + subcategory + "']").removeClass("hide");
            });
        })
    </script>
@endsection
