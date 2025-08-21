@extends('layouts.admin') 

@section('content')  
					<input type="hidden" id="headerdata" value="{{ __("VERIFICATION") }}">
					<div class="content-area">
						<div class="mr-breadcrumb">
							<div class="row">
								<div class="col-lg-12">
										<h4 class="heading">{{ __("Vendor Verifications") }}</h4>
										<ul class="links">
											<li>
												<a href="{{ route('admin.dashboard') }}">{{ __("Dashboard") }} </a>
											</li>
											<li><a href="javascript:;">{{ __('Vendor Verifications') }}</a></li>
											<li>
												<a href="{{ route('admin-vr-index') }}">{{ __("All Verifications") }}</a>
											</li>
										</ul>
								</div>
							</div>
						</div>
						<div class="product-area">
							<div class="row">
								<div class="col-lg-12">



									<div class="mr-table allproduct">
										@include('includes.admin.form-success') 
										<div class="table-responsiv">
												<table id="geniustable" class="table table-hover dt-responsive" cellspacing="0" width="100%">
													<thead>
														<tr>
		                                                  <th>{{ __("Vendor Name") }}</th>
		                                                  <th>{{ __("Vendor Email") }}</th>
		                                                  <th>{{ __("Descriptions") }}</th>
		                                                  <th>{{ __("Status") }}</th>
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

{{-- ADD / EDIT MODAL --}}

			<div class="modal fade" id="modal1" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
										
					<div class="modal-dialog modal-dialog-centered" role="document">
						<div class="modal-content">
												<div class="submit-loader">
														<img  src="{{asset('assets/images/'.$gs->admin_loader)}}" alt="">
												</div>
											<div class="modal-header">
											<h5 class="modal-title"></h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
											</div>
											<div class="modal-body">

											</div>
											<div class="modal-footer">
											<button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __("Close") }}</button>
											</div>
						</div>
					</div>

			</div>

{{-- ADD / EDIT MODAL ENDS --}}

{{-- DELETE MODAL --}}

<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

	<div class="modal-header d-block text-center">
		<h4 class="modal-title d-inline-block">{{ __("Confirm Delete") }}</h4>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>
	</div>

      <!-- Modal body -->
      <div class="modal-body">
            <p class="text-center">{{__("You are about to delete this Verification.")}}</p>
            <p class="text-center">{{ __("Do you want to proceed?") }}</p>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer justify-content-center">
            <button type="button" class="btn btn-default" data-dismiss="modal">{{ __("Cancel") }}</button>
            <a class="btn btn-danger btn-ok">{{ __("Delete") }}</a>
      </div>

    </div>
  </div>
</div>

{{-- DELETE MODAL ENDS --}}


{{-- STATUS MODAL --}}

<div class="modal fade" id="confirm-delete1" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

    <div class="modal-header d-block text-center">
        <h4 class="modal-title d-inline-block">{{ __("Update Status") }}</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
    </div>

      <!-- Modal body -->
      <div class="modal-body">
            <p class="text-center">{{ __("You are about to change the status.") }}</p>
            <p class="text-center">{{ __("Do you want to proceed?") }}</p>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer justify-content-center">
            <button type="button" class="btn btn-default" data-dismiss="modal">{{ __("Cancel") }}</button>
            <a class="btn btn-success btn-ok">{{ __("Update") }}</a>
      </div>

    </div>
  </div>
</div>

{{-- STATUS MODAL ENDS --}}


{{-- GALLERY MODAL --}}

<div class="modal fade" id="setgallery" tabindex="-1" role="dialog" aria-labelledby="setgallery" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalCenterTitle">{{ __('Attachments') }}</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

					<table class="table table-bordered">
						<tbody>
						<tr>
							<td><strong>Details</strong></td>
							<td><small id="detail"></small></td>
						</tr>
						<!--<tr>
							<td><strong>Attachments</strong></td>
							<td>
								<div class="selected-image">
									<div class="row">

									</div>
								</div>
							</td>
						</tr>-->
						<tr>
							<td><strong>{{ __('Package') }}</strong></td>
							<td id="package_title"></td>
						</tr>
						<tr>
							<td><strong>{{ __('Shop name') }}</strong></td>
							<td id="shop_name"></td>
						</tr>
						<tr>
							<td><strong>{{ __('Commercial license') }}</strong></td>
							<td id="commercial_license"></td>
						</tr>
						<tr>
							<td><strong>{{ __('Owner name') }}</strong></td>
							<td id="owner_name"></td>
						</tr>
						<tr>
							<td><strong>{{ __('Owner mobile') }}</strong></td>
							<td id="owner_mobile"></td>
						</tr>
						<tr>
							<td><strong>{{ __('Owner email') }}</strong></td>
							<td id="owner_email"></td>
						</tr>
						<!--<tr>
							<td><strong>{{ __('Manager name') }}</strong></td>
							<td id="manager_name"></td>
						</tr>-->
						<tr>
							<td><strong>{{ __('Bank branch') }}</strong></td>
							<td id="branch_name"></td>
						</tr>
						<tr>
							<td><strong>{{ __('Land phone') }}</strong></td>
							<td id="land_phone"></td>
						</tr>
						<!--<tr>
							<td><strong>{{ __('The seal') }}</strong></td>
							<td id="the_seal"></td>
						</tr>-->
						<tr>
							<td><strong>{{ __('ID nationality') }}</strong></td>
							<td id="id_nationality"></td>
						</tr>
							<td><strong>{{ __('IBAN') }}</strong></td>
							<td id="iban"></td>
						</tr>
						<tr>
							<td><strong>{{ __('Address') }}</strong></td>
							<td id="address"></td>
						</tr>
						<tr>
							<td><strong>{{ __('Latitude') }}</strong></td>
							<td id="latitude"></td>
						</tr>
						<tr>
							<td><strong>{{ __('Longitude') }}</strong></td>
							<td id="longitude"></td>
						</tr>


						</tbody>
					</table>
				</div>
				<div class="modal-footer">


									<div class="col-sm-6 text-right">
										<a id="verify-btn"  href="javascript:;"  class="btn btn-success f-btn" > <i class="fas fa-check"></i> {{ __("Verify") }}</a>
									</div>
									<div class="col-sm-6">
										<a id="decline-btn" href="javascript:;"  class="btn btn-danger f-btn" > <i class="fas fa-times"></i> {{ __("Decline") }}</a>
									</div>


				</div>

			</div>
		</div>
	</div>


{{-- GALLERY MODAL ENDS --}}


@endsection    

@section('scripts')

{{-- DATA TABLE --}}

    <script type="text/javascript">

		var table = $('#geniustable').DataTable({
			   ordering: false,
               processing: true,
               serverSide: true,
               ajax: '{{ route('admin-vr-datatables','all') }}',
               columns: [
                        { data: 'name', name: 'name' },
                        { data: 'email', name: 'email' },
                        { data: 'text', name: 'text' },
                        { data: 'status', searchable: false, orderable: false},
            			{ data: 'action', searchable: false, orderable: false }
                     ],
               language : {
                	processing: '<img src="{{asset('assets/images/'.$gs->admin_loader)}}">'
                },
				drawCallback : function( settings ) {
	    				$('.select').niceSelect();	

				}
            });


																
    </script>

{{-- DATA TABLE --}}


<script type="text/javascript">
	
	// Gallery Section Update
	
	
		$(document).on("click", ".set-gallery" , function(){
			var pid = $(this).find('input[type=hidden]').val();
			$('#pid').val(pid);
			$('.selected-image .row').html('');
				$.ajax({
						type: "GET",
						url:"{{ route('admin-vr-show') }}",
						data:{id:pid},
						success:function(data){
						$('#detail').html(data[2]);
						$('#verify-btn').attr('href',data[3]);
						$('#decline-btn').attr('href',data[4]);
						  if(data[0] == 0)
						  {
							$('.selected-image .row').addClass('justify-content-center');
							  $('.selected-image .row').html('<h3>{{ __("No Images Found.") }}</h3>');
						   }
						  else {
							$('.selected-image .row').removeClass('justify-content-center');
							  $('.selected-image .row h3').remove();      
							  var arr = $.map(data[1], function(el) {
							  return el });
	
							  for(var k in arr)
							  {
							$('.selected-image .row').append('<div class="col-sm-6">'+
											'<div class="img gallery-img">'+
												'<a class="img-popup" href="'+'{{asset('assets/images/attachments').'/'}}'+arr[k]+'">'+
												'<img  src="'+'{{asset('assets/images/attachments').'/'}}'+arr[k]+'" alt="gallery image">'+
												'</a>'+
											'</div>'+
										  '</div>');
							  }                         
						   }
	 
							$('.img-popup').magnificPopup({
							type: 'image'
						  });
	
						 $(document).off('focusin');
	
						}
	
	
					  });
		  });
	
	
	$('.f-btn').on('click',function(e){
		e.preventDefault();
		$.ajax({
		   type:"GET",
		   url:$(this).attr('href'),
		   success:function(data)
		   {
	
			if(admin_loader == 1)
			  {
				$('.submit-loader').hide();
			  }
	
				$('#setgallery').modal('toggle');
				$('.alert-danger').hide();
				$('.alert-success').show();
				$('.alert-success p').html(data[0]);
				table.ajax.reload();
		   }
		  });
	});
	
	// Gallery Section Update Ends	
	
	</script>
	
	<script type="text/javascript">

// Gallery Section Update


    $(document).on("click", ".set-gallery" , function(){
        var pid = $(this).find('input[type=hidden]').val();
        $('#pid').val(pid);
        $('.selected-image .row').html('');
            $.ajax({
                    type: "GET",
                    url:"{{ route('admin-vr-show') }}",
                    data:{id:pid},
                    success:function(data){
					$('#detail').html(data[2]);
					$('#verify-btn').attr('href',data[3]);
					$('#decline-btn').attr('href',data[4]);
					$("#activity").html(data['activity']);
					$("#package_title").html(data['package_title']);
					$("#shop_name").html(data['shop_name']);
					$("#owner_name").html(data['owner_name']);
					$("#owner_mobile").html(data['owner_mobile']);
					$("#owner_email").html(data['owner_email']);
					/*$("#manager_name").html(data['manager_name']);*/
					$("#manager_mobile").html(data['manager_mobile']);
					$("#manager_email").html(data['manager_email']);
					$("#land_phone").html(data['land_phone']);
					$("#shop_email").html(data['shop_email']);
					$("#id_nationality").html(data['id_nationality']);
					$("#address").html(data['address']);
					$("#iban").html(data['iban']);
					$("#latitude").html(data['latitude']);
					$("#longitude").html(data['longitude']);
					$("#branch_name").html(data['manager_mobile']);
					
					if(data['commercial_license'].indexOf('pdf')>-1){
					    
					$("#commercial_license").html(
                        '<div class="img gallery-img">'+
                        '<a  target="_blank" href="'+'{{asset('assets/images/commercial_license').'/'}}'+data['commercial_license']+'">'+
                        '<img src="'+'{{asset('assets/images/pdf-icon.png')}}'+'">'+
                        '</a>'+
                        '</div>');
					} else {
					$("#commercial_license").html(
                        '<div class="img gallery-img">'+
                        '<a class="img-popup" href="'+'{{asset('assets/images/commercial_license').'/'}}'+data['commercial_license']+'">'+
                        '<img  src="'+'{{asset('assets/images/commercial_license').'/'}}'+data['commercial_license']+'" alt="gallery image">'+
                        '</a>'+
                        '</div>');
					}
					/*$("#the_seal").html(
                        '<div class="img gallery-img">'+
                        '<a class="img-popup" href="'+'{{asset('assets/images/seal').'/'}}'+data['seal']+'">'+
                        '<img  src="'+'{{asset('assets/images/seal').'/'}}'+data['seal']+'" alt="gallery image">'+
                        '</a>'+
                        '</div>');*/

                      if(data[0] == 0)
                      {
	                    $('.selected-image .row').addClass('justify-content-center');
	      				$('.selected-image .row').html('<h3>{{ __("No Images Found.") }}</h3>');
     				  }
                      else {
	                    $('.selected-image .row').removeClass('justify-content-center');
	      				$('.selected-image .row h3').remove();
                          var arr = $.map(data[1], function(el) {
                          return el });

                          for(var k in arr)
                          {
        				$('.selected-image .row').append('<div class="col-sm-6">'+
                                        '<div class="img gallery-img">'+
                                            '<a class="img-popup" href="'+'{{asset('assets/images/attachments').'/'}}'+arr[k]+'">'+
                                            '<img  src="'+'{{asset('assets/images/attachments').'/'}}'+arr[k]+'" alt="gallery image">'+
                                            '</a>'+
                                        '</div>'+
                                  	'</div>');
                          }
                       }

					    $('.img-popup').magnificPopup({
				        type: 'image'
				  	});

 					$(document).off('focusin');

                    }


                  });
      });


$('.f-btn').on('click',function(e){
	e.preventDefault();
	$.ajax({
       type:"GET",
       url:$(this).attr('href'),
       success:function(data)
       {

        if(admin_loader == 1)
          {
            $('.submit-loader').hide();
          }

            $('#setgallery').modal('toggle');
            $('.alert-danger').hide();
            $('.alert-success').show();
			$('.alert-success p').html(data[0]);
			table.ajax.reload();
       }
      });
});

// Gallery Section Update Ends

</script>

@endsection   
