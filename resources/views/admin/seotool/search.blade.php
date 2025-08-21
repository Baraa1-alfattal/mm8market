@extends('layouts.admin')

@section('content')
    <input type="hidden" id="headerdata" value="{{ __('Search Process') }}">
    <div class="content-area">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('Search Process') }}</h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }} </a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('Search Process') }} </a>
                        </li>
                        <li>
                            <a href="{{ route('admin-prod-index') }}">{{ __('Search Process') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row row-cards-one">
            <div class="col-md-12 col-lg-12 col-xl-12">
                <div class="card">
                    <h5 class="card-header">{{ __('Most Searched Products') }}</h5>
                    <div class="card-body">
                        <div class="table-responsiv dashboard-home-table">
                            <table id="pproducts" class="table table-hover dt-responsive" cellspacing="0"
                                width="100%">
                                <thead>
                                    <tr>
                                        <th>{{ __('Num') }}</th>
                                        <th>
                                            {{ __('Prod Image') }}
                                        </th>
                                        <th>{{ __('Prod Name') }}</th>
                                        <th>{{ __('Number of searches ') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($Most_searched_products as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                <img class="default-img"
                                                    src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                    alt="">
                                            </td>
                                            <td>
                                                {{ $item->search }}
                                            </td>
                                            <td>
                                                {{ $item->total }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>

        </div>
        {{-- <div class="product-area mb-4">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mr-table allproduct">
                        @include('includes.form-error')
                        @include('includes.form-success')
                        <h3 class="title mt-4 mb-4">{{ __('Most Searched Products') }}</h3>
                        <div class="table-responsiv">
                            <table id="example" class="table table-hover dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>{{ __('Num') }}</th>
                                        <th>
                                            {{ __('Prod Image') }}
                                        </th>
                                        <th>{{ __('Search Prod') }}</th>
                                        <th>{{ __('Number of searches ') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($Most_searched_products as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                <img class="default-img"
                                                    src="{{ asset('assets/images/products/' . $item->photo) }}"
                                                    alt="">
                                            </td>
                                            <td>
                                                {{ $item->search }}
                                            </td>
                                            <td>
                                                {{ $item->total }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
        <div class="product-area mt-4">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mr-table allproduct">
                        <div class="table-responsiv">
                            <table id="geniustable" class="table table-hover dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>
                                            {{ __('Prod Image') }}
                                        </th>
                                        <th>{{ __('Prod Name') }}</th>
                                        <th>{{ __('Search By ') }}</th>
                                        <th>{{ __('Email') }}</th>

                                        <th>{{ __('Date') }}</th>
                                    </tr>
                                </thead>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection



@section('scripts')
    <script type="text/javascript">
        var table = $('#geniustable').DataTable({
            ordering: true,
            processing: true,
            serverSide: true,
            ajax: '{{ route('admin-search-datatables') }}',
            columns: [{
                    data: 'photo',
                    name: 'photo',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'search',
                    name: 'search'
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'email',
                    name: 'email'
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                },

            ],
            language: {
                processing: '<img src="{{ asset('assets/images/' . $gs->admin_loader) }}">'
            },
            drawCallback: function(settings) {
                $('.select').niceSelect();
            }
        });
    </script>
     <script type="text/javascript">
        $('#pproducts').dataTable({
            "ordering": false,
            'lengthChange': false,
            'searching': false,
            'ordering': false,
            'info': false,
            'autoWidth': false,
            'responsive': true,
            'paging': false
        });
    </script>
@endsection
