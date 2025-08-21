<style>
    .select-red {
    background-color: red !important;
    color: white !important;
}

.select-green {
    background-color: green !important;
    color: white !important;
}

</style>

@extends('layouts.admin')

@section('content')
					<input type="hidden" id="headerdata" value="{{ __("PRODUCT") }}">
					<div class="content-area">
						<div class="mr-breadcrumb">
							<div class="row">
								<div class="col-lg-12">
										<h4 class="heading">{{ __("Deposite Products") }}</h4>
										<ul class="links">
											<li>
												<a href="{{ route('admin.dashboard') }}">{{ __("Dashboard") }} </a>
											</li>
											<li>
												<a href="javascript:;">{{ __("Products") }} </a>
											</li>
											<li>
												<a href="{{ route('admin-prod-index') }}">{{ __("All Products") }}</a>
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
                        
<div class="label-input-area mb-3">
    <div class="row">
        <div class="col-md-6">
            <input type="text" id="productLabelEn" class="form-control" placeholder="{{ __('Enter English Label ') }}">
        </div>
        <div class="col-md-6">
            <input type="text" id="productLabelAr" class="form-control" placeholder="{{ __('Enter Arabic Label ') }}">
        </div>
    </div>
    <button id="saveLabel" class="btn btn-primary mt-2">{{ __('Save Label') }}</button>
</div>


										<div class="table-responsiv">
												<table id="geniustable" class="table table-hover dt-responsive" cellspacing="0" width="100%">
													<thead>
														<tr>
									                        <th>{{ __("Name") }}</th>
									                        <th>{{ __("Stock") }}</th>
									                        <th>{{ __("Sales") }}</th>
									                        <th>{{ __("Price") }}</th>
									                        <th>{{ __("Views") }}</th>
									                        <th>{{ __("Status") }}</th>
									                        <th>{{ __("Status Deposite") }}</th>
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



{{-- HIGHLIGHT MODAL --}}

										<div class="modal fade" id="modal2" tabindex="-1" role="dialog" aria-labelledby="modal2" aria-hidden="true">


										<div class="modal-dialog highlight" role="document">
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

{{-- HIGHLIGHT ENDS --}}

{{-- CATALOG MODAL --}}

<div class="modal fade" id="catalog-modal" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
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
            <p class="text-center">{{ __("You are about to change the status of this Product.") }}</p>
            <p class="text-center">{{ __("Do you want to proceed?") }}</p>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer justify-content-center">
            <button type="button" class="btn btn-default" data-dismiss="modal">{{ __("Cancel") }}</button>
            <a class="btn btn-success btn-ok">{{ __("Proceed") }}</a>
      </div>

    </div>
  </div>
</div>

 <div class="modal fade" id="status-deposit-modal" tabindex="-1" role="dialog" aria-labelledby="statusDepositModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header d-block text-center">
                    <h4 class="modal-title d-inline-block">{{ __("Update Status Deposite") }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="text-center">{{ __("You are about to change the status of this Product.") }}</p>
                    <p class="text-center">{{ __("Do you want to proceed?") }}</p>
                    <input type="hidden" id="status-deposit-id">
                    <input type="text" id="status-deposit-input" class="form-control" placeholder="{{ __('Enter New Status Deposit') }}">
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{ __("Cancel") }}</button>
                    <button type="button" id="update-status-deposit" class="btn btn-success">{{ __("Update") }}</button>
                </div>
            </div>
        </div>
    </div>

{{-- CATALOG MODAL ENDS --}}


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
            <p class="text-center">{{ __("You are about to delete this Product.") }}</p>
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


{{-- GALLERY MODAL --}}

		<div class="modal fade" id="setgallery" tabindex="-1" role="dialog" aria-labelledby="setgallery" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
				<div class="modal-content">
				<!-- Loading Overlay -->
                <div id="image-upload-loading-overlay" class="overlay d-none" style="
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background-color: rgba(255, 255, 255, 0.8);
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    z-index: 9999;
                    overflow: auto;
                ">
                    <img src="https://mm8market.com/assets/images/1659553497Spinner-1s-200px.gif" alt="Loading GIF" class="loading-gif">
                </div>
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalCenterTitle">{{ __("Image Gallery") }}</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="top-area">
						<div class="row">
							<div class="col-sm-6 text-right">
								<div class="upload-img-btn">
									<form  method="POST" enctype="multipart/form-data" id="form-gallery">
										{{ csrf_field() }}
									<input type="hidden" id="pid" name="product_id" value="">
									<input type="file" name="gallery[]" class="hidden" id="uploadgallery" accept="image/*" multiple>
											<label for="image-upload" id="prod_gallery"><i class="icofont-upload-alt"></i>{{ __("Upload File") }}</label>
									</form>
								</div>
							</div>
							<div class="col-sm-6">
								<a href="javascript:;" class="upload-done" data-dismiss="modal"> <i class="fas fa-check"></i> {{ __("Done") }}</a>
							</div>
							<div class="col-sm-12 text-center">( <small>{{ __("You can upload multiple Images")}}.</small> )</div>
							<div class="col-sm-12 text-center">( <small>{{ __("Prefered Type: jpeg,png") ." ) ( " . __("Prefered size: 800 X 800 Pixel") }}.</small> )</div>

						</div>
					</div>
					<div class="gallery-images">
						<div class="selected-image">
                            
							<div class="row">
                            

							</div>
						</div>
					</div>
				</div>
				</div>
			</div>
		</div>


{{-- GALLERY MODAL ENDS --}}


{{-- STATUS DEPOSIT MODAL --}}
<div class="modal fade" id="status-deposit-modal" tabindex="-1" role="dialog" aria-labelledby="statusDepositModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header d-block text-center">
        <h4 class="modal-title d-inline-block">{{ __("Update Status Deposite") }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <p class="text-center">{{ __("You are about to change the status of this Product.") }}</p>
        <p class="text-center">{{ __("Do you want to proceed?") }}</p>
        <input type="hidden" id="status-deposit-id">
        <input type="text" id="status-deposit-input" class="form-control" placeholder="{{ __('Enter New Status Deposit') }}">
      </div>

      <!-- Modal footer -->
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-default" data-dismiss="modal">{{ __("Cancel") }}</button>
        <button type="button" id="update-status-deposit" class="btn btn-success">{{ __("Update") }}</button>
      </div>
    </div>
  </div>
</div>



 <div class="modal fade" id="confirm-status-change-modal" tabindex="-1" role="dialog" aria-labelledby="statusChangeModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusChangeModalLabel">Confirm Status Change</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Date-Time Picker Input -->
                    <div class="form-group">
                        <label for="status-change-datetime">Select Date and Time:</label>
                        <input type="datetime-local" class="form-control" id="status-change-datetime">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirm-status-change">Yes, Change Status</button>
                </div>
            </div>
        </div>
    </div>




@endsection



@section('scripts')


{{-- DATA TABLE --}}

    <script type="text/javascript">

		var table = $('#geniustable').DataTable({
			   ordering: false,
               processing: true,
               serverSide: true,
               ajax: '{{ route('admin-prod-deposite-database') }}',
               columns: [
                        { data: 'name', name: 'name' },
                        { data: 'stock', name: 'stock' },
                        { data: 'sales', name: 'sales' },
                        { data: 'price', name: 'price' },
                        { data: 'views', name: 'views' },
                        { data: 'status', searchable: false, orderable: false},
                        { data: 'status_deposite', searchable: false, orderable: false},
            			{ data: 'action', searchable: false, orderable: false }

                     ],
                language : {
                	processing: '<img src="{{asset('assets/images/'.$gs->admin_loader)}}">'
                },
				drawCallback : function( settings ) {
	    				$('.select').niceSelect();
				}
            });
            

      	$(function() {
        $(".btn-area").append('<div class="col-sm-4 table-contents">'+
        	'<a class="add-btn" href="{{route('admin-prod-types')}}">'+
          '<i class="fas fa-plus"></i> <span class="remove-mobile">{{ __("Add New Product") }}<span>'+
          '</a>'+
          '</div>');
      });



{{-- DATA TABLE ENDS--}}


</script>


<script>
$(document).on('change', '.status-deposite-dropdown', function() {
    var $this = $(this);
    var selectedOption = $this.find('option:selected').data('val');
    var productId = $this.data('id');

    if (selectedOption == 2) { // Arrived
        // Open the modal to confirm the status change
        $('#confirm-status-change-modal').modal('show');

        // Store the dropdown element to be used later if the user confirms the change
        $('#confirm-status-change').data('dropdown', $this);
          $('#confirm-status-change').data('productId', productId);
    }
});

// Handle the confirmation button click
 $(document).on('click', '#confirm-status-change', function() {
            var productId = $(this).data('productId');
            var dateTime = $('#status-change-datetime').val();

            if (productId && dateTime) {
                $.ajax({
                    url: '{{ route('admin-prod-deposite-save-datetimes') }}', // Change this to your API route
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        product_id: productId,
                        status_date_time: dateTime
                    },
                    success: function(response) {
                        if (response.success) {
                            // Update the DataTable or notify the user of success
                            $('#confirm-status-change-modal').modal('hide');
                            table.ajax.reload(); // Reload the table data
                        } else {
                            alert('Failed to update status. Please try again.');
                        }
                    },
                    error: function() {
                        alert('An error occurred. Please try again.');
                    }
                });
            } else {
                alert('Please select a date and time.');
            }
        });
</script>


<script type="text/javascript">


// Gallery Section Update

    $(document).on("click", ".set-gallery" , function(){
        var pid = $(this).find('input[type=hidden]').val();
        $('#pid').val(pid);
        $('.selected-image .row').html('');
            $.ajax({
                    type: "GET",
                    url:"{{ route('admin-gallery-show') }}",
                    data:{id:pid},
                    success:function(data){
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
                                            '<span class="remove-img"><i class="fas fa-times"></i>'+
                                            '<input type="hidden" value="'+arr[k]['id']+'">'+
                                            '</span>'+
                                            '<a href="'+'{{asset('assets/images/galleries').'/'}}'+arr[k]['photo']+'" target="_blank">'+
                                            '<img src="'+'{{asset('assets/images/galleries').'/'}}'+arr[k]['photo']+'" alt="gallery image">'+
                                            '</a>'+
                                        '</div>'+
                                  	'</div>');
                          }
                       }

                    }
                  });
      });


  $(document).on('click', '.remove-img' ,function() {
    var id = $(this).find('input[type=hidden]').val();
    $(this).parent().parent().remove();
	    $.ajax({
	        type: "GET",
	        url:"{{ route('admin-gallery-delete') }}",
	        data:{id:id}
	    });
  });

  $(document).on('click', '#prod_gallery' ,function() {
    $('#uploadgallery').click();
  });


  $("#uploadgallery").change(function(){
    $("#form-gallery").submit();
  });

  $(document).on('submit', '#form-gallery' ,function() {
    showImageUploadLoadingOverlay();
  
    $.ajax({
        url:"{{ route('admin-gallery-store') }}",
        method:"POST",
        data:new FormData(this),
        dataType:'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success:function(data){
            if(data != 0){
                $('.selected-image .row').removeClass('justify-content-center');
                $('.selected-image .row h3').remove();
                var arr = $.map(data, function(el) {return el });
                for(var k in arr){
                	$('.selected-image .row').append('<div class="col-sm-6">'+
                                    '<div class="img gallery-img">'+
                                        '<span class="remove-img"><i class="fas fa-times"></i>'+
                                        '<input type="hidden" value="'+arr[k]['id']+'">'+
                                        '</span>'+
                                        '<a href="'+'{{asset('assets/images/galleries').'/'}}'+arr[k]['photo']+'" target="_blank">'+
                                        '<img src="'+'{{asset('assets/images/galleries').'/'}}'+arr[k]['photo']+'" alt="gallery image">'+
                                        '</a>'+
                                    '</div>'+
                              	'</div>');
                }
            }
            
        },//end success
        complete:function(){
            hideImageUploadLoadingOverlay();
        }
    });
    return false;
 });


// Gallery Section Update Ends
function showImageUploadLoadingOverlay(){
    $("#image-upload-loading-overlay").removeClass('d-none');
}
function hideImageUploadLoadingOverlay(){
    $("#image-upload-loading-overlay").addClass('d-none')
    
}

</script>





<script type="text/javascript">
$(document).ready(function() {
    // Fetch labels on page load
     $.ajax({
        url: '{{ route('admin.product.labels.get') }}',
        method: 'GET',
        success: function(response) {
            // Check if the response contains data
            if (response.data) {
                // Directly accessing response.data
                $('#productLabelEn').val(response.data.english_label || '');
                $('#productLabelAr').val(response.data.arabic_label || '');
            } else {
                // Handle cases where no data is returned
                $('#productLabelEn').val('');
                $('#productLabelAr').val('');
            }
        },
        error: function() {
            alert('Failed to fetch labels.');
        }
    });


    // Handle save button click
    $('#saveLabel').click(function() {
        // Get values from the input fields
        console.log('123');
        var englishLabel = $('#productLabelEn').val();
        var arabicLabel = $('#productLabelAr').val();

        // Send the data to the server using AJAX
        $.ajax({
            url: '{{ route('admin.product.labels.update') }}', // Route to your controller method
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}', // CSRF token for security
                english_label: englishLabel,
                arabic_label: arabicLabel
            },
            success: function(response) {
                if(response.success) {
                    alert('Labels saved successfully!');
                    // The following lines are commented out to keep the labels intact
                    // $('#productLabelEn').val('');
                    // $('#productLabelAr').val('');
                } else {
                    alert('Failed to save labels.');
                }
            },
            error: function() {
                alert('An error occurred.');
            }
        });
    });



});
</script>


<script>
$(document).ready(function() {
    function updateDropdownClass(selectElement) {
        var selectedOption = $(selectElement).find('option:selected');
        var selectedVal = selectedOption.data('val');
        
        // Find the corresponding div
        var $wrapper = $(selectElement).siblings('.nice-select');
        
        // Remove any existing color classes
        $wrapper.removeClass('select-red select-green');
        
        // Remove the old status classes
        $wrapper.removeClass('drop-success drop-danger');
        
        // Add the appropriate color class based on the selected value
        if (selectedVal == 1) {
            $wrapper.addClass('select-red').removeClass('drop-success').addClass('drop-danger');
        } else if (selectedVal == 2) {
            $wrapper.addClass('select-green').removeClass('drop-danger').addClass('drop-success');
        }
    }

    // Set the initial class based on the current selection
    $('.status-deposite-dropdown').each(function() {
        updateDropdownClass(this);
    });

    // Update class on selection change
    $(document).on('change', '.status-deposite-dropdown', function() {
        updateDropdownClass(this);
    });
});




    $(document).on('change', '.status-deposite-dropdown', function() {
    var selectedOption = $(this).find('option:selected');
    var selectedValue = selectedOption.val();
    var dropdown = $(this);
       console.log(selectedValue);
    // Update dropdown color based on the selected value
    if (selectedValue == 1) { // Not Arrived
        dropdown.removeClass('drop-success').addClass('drop-danger');
        dropdown.attr('style', 'background-color: red; color: white;');
    } else if (selectedValue == 2) { // Arrived
        dropdown.removeClass('drop-danger').addClass('drop-success');
        dropdown.attr('style', 'background-color: green; color: white;');
    }
});

$(document).on('click', '#update-status-deposit', function() {
    console.log('123333');
    var id = $('#status-deposit-id').val();
    var newStatus = $('#status-deposit-input').val();
console.log(newStatus,'newStatus');
    $.ajax({
        url: '{{ route('admin.update-status-deposit') }}',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            id: id,
            status_deposit: newStatus
        },
        success: function(response) {
            if (response.success) {
                $('#status-deposit-modal').modal('hide');
                var dropdown = $('.status-deposite-dropdown[data-id="' + id + '"]');
                  console.log(newStatus,'newStatus');
                // Immediately update dropdown color after status change
                if (newStatus == 1) { // Not Arrived
                console.log('123');
                    dropdown.removeClass('drop-success').addClass('drop-danger');
                    dropdown.attr('style', 'background-color: red; color: white;');
                } else if (newStatus == 2) { // Arrived
                    dropdown.removeClass('drop-danger').addClass('drop-success');
                    dropdown.attr('style', 'background-color: green; color: white;');
                }
                
                alert('Status updated successfully!');
            } else {
                alert('Failed to update status.');
            }
        },
        error: function() {
            alert('An error occurred.');
        }
    });
});
</script>



@endsection
