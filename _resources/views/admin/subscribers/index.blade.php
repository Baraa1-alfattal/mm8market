@extends('layouts.admin')

@section('content')

					<div class="content-area">
						<div class="mr-breadcrumb">
							<div class="row">
								<div class="col-lg-12">
										<h4 class="heading">{{ __("Subscribers") }}</h4>
										<ul class="links">
											<li>
												<a href="{{ route('admin.dashboard') }}">{{ __("Dashboard") }} </a>
											</li>
											<li>
												<a href="{{ route('admin-subs-index') }}">{{ __("Subscribers") }}</a>
											</li>
										</ul>
								</div>
							</div>
						</div>
						<div class="product-area">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="mr-table allproduct">
                                        @include('includes.admin.form-both')
                                        <div class="table-responsiv">
                                            <table id="example" class="table table-hover dt-responsive" cellspacing="0"
                                                   width="100%">
                                                <thead>
                                                <tr>
                                                    <th>{{ __("#Sl") }}</th>
                                                    <th>{{ __("Email") }}</th>
                                                    <th>{{ __("Options") }}</th>
                                                </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- MESSAGE MODAL --}}
                    <div class="sub-categori">
                        <div class="modal" id="vendorform" tabindex="-1" role="dialog" aria-labelledby="vendorformLabel"
                             aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"
                                            id="vendorformLabel">{{ __("Send Promotional Offer") }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="container-fluid p-0">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="contact-form">
                                                        <form id="promotionalofferemail">
                                                            {{csrf_field()}}
                                                            <ul>
                                                                <li>
                                                                    <select id="cat" name="category_id" required="">
                                                                        <option value="">{{ $langg->lang691 }}</option>
                                                                        @foreach($cats as $cat)
                                                                            <option
                                                                                data-href="{{ route('admin-subcat-load',$cat->id) }}"
                                                                                value="{{ $cat->id }}">{{$cat->name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </li>
                                                                <li>
                                                                    <select id="subcat" name="subcategory_id"
                                                                            disabled="">
                                                                        <option value="">{{ $langg->lang639 }}</option>
                                                                    </select>
                                                                </li>
                                                                <li>
                                                                    <select id="childcat" name="childcategory_id"
                                                                            disabled="">
                                                                        <option value="">{{ $langg->lang641 }}</option>
                                                                    </select>
                                                                </li>
                                                                <li>
                                                                    <select id="product_id" name="product_id"
                                                                            disabled="">
                                                                        <option value="">{{ $langg->lang632 }}</option>
                                                                    </select>
                                                                </li>
                                                                <li>
                                                                    <input type="email" class="input-field eml-val"
                                                                           id="eml1" name="to"
                                                                           placeholder="{{ __("Email") }} *" value=""
                                                                           required="">
                                                                </li>
                                                                <li>
                                                                    <input type="text" class="input-field" id="subj1"
                                                                           name="subject"
                                                                           placeholder="{{ __("Subject") }} *"
                                                                           required="">
                                                                </li>
                                                                <li>
                                                                    <textarea class="input-field textarea"
                                                                              name="message" id="msg1"
                                                                              placeholder="{{ __("Your Message") }} *"
                                                                              required=""></textarea>
                                                                </li>
                                                            </ul>
                                                            <button class="submit-btn" id="emlsub1"
                                                                    type="submit">{{ __("Send Message") }}</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- MESSAGE MODAL ENDS --}}
@endsection



@section('scripts')

    <script type="text/javascript">

        $('#example').DataTable({
            ordering: false,
            processing: true,
               serverSide: true,
               ajax: '{{ route('admin-subs-datatables') }}',
            columns: [
                {data: 'id', name: 'id'},
                {data: 'email', name: 'email'},
                {data: 'action', searchable: false, orderable: false}
            ],
            language: {
                processing: '<img src="{{asset('assets/images/'.$gs->admin_loader)}}">'
            }
        });

        $(function () {
            $(".btn-area").append('<div class="col-sm-4 text-right">' +
                '<a class="add-btn" href="{{route('admin-subs-download')}}">' +
                '<i class="fa fa-download"></i> {{ __("Download") }}' +
                '</a>' +
                '</div>');
        });

    </script>
    <script type="text/javascript">
        $(document).on('change', '#childcat', function () {
            $('#product_id').html('');
            cat = $('#cat').val();
            subcat = $('#subcat').val();
            childcat = $('#childcat').val();
            $.get("{{ route('admin-products') }}", {cat: cat, subcat: subcat, childcat: childcat})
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
@endsection
