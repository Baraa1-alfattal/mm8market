
<style>
    #imageGalleryContainer {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        justify-content: center;
    }

    #imageGalleryContainer .col-4 {
        flex: 0 0 33.333%; /* Takes up one-third of the row */
        max-width: 33.333%; /* Ensures the width stays within one-third */
        padding: 5px; /* Optional: spacing inside each column */
    }

    #imageGalleryContainer img {
        width: 100%;
        height: 100px; /* Adjust the height as needed */
        object-fit: cover; /* Ensures the image covers the area without distortion */
        border-radius: 5px; /* Optional: for rounded corners */
    }
</style>


@extends('layouts.admin') 

@section('content')  
    <input type="hidden" id="headerdata" value="{{ __("CUSTOMER") }}">
    <div class="content-area">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __("Return Request") }}</h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">{{ __("Dashboard") }} </a>
                        </li>
                        <li>
                            <a href="#">{{ __("Return Request") }}</a>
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
                                        <th>{{ __("Phone") }}</th>
                                        <th>{{ __("Product Name") }}</th>
                                        <th>{{ __("Description") }}</th>
                                        <th>{{ __("Status") }}</th>
                                        
                                         <th>{{ __("Created At") }}</th>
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
                    <img src="{{ asset('assets/images/'.$gs->admin_loader) }}" alt="">
                </div>
                <div class="modal-header">
                    <h5 class="modal-title">{{ __("Edit Support") }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="edit-support-form">
                        {{ csrf_field() }}
                        <input type="hidden" id="support-id" name="id">
                        <div class="form-group">
                            <label for="description">{{ __("Phone") }}</label>
                            <textarea class="form-control" id="description" name="phone" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="product_name">{{ __("Product Name") }}</label>
                            <textarea class="form-control" id="description" name="product_name" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="description">{{ __("Description") }}</label>
                            <textarea class="form-control" id="description" name="description" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="created_at">{{ __("Date") }}</label>
                            <textarea class="form-control" id="created_at" name="created_at" required></textarea>
                        </div>
                 
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __("Close") }}</button>
                    <button type="button" class="btn btn-primary" id="save-support">{{ __("Save Changes") }}</button>
                </div>
            </div>
        </div>
    </div>
    {{-- ADD / EDIT MODAL ENDS --}}

<!-- Confirm Delete Modal -->
<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="confirm-delete" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header d-block text-center">
                <h4 class="modal-title d-inline-block">{{ __("Confirm Delete") }}</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="text-center">{{ __("You are about to delete this item.") }}</p>
                <p class="text-center">{{ __("Do you want to proceed?") }}</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-default" data-dismiss="modal">{{ __("Cancel") }}</button>
                <button type="button" class="btn btn-danger btn-ok">{{ __("Delete") }}</button>
            </div>
        </div>
    </div>
</div>




    
    
    
    {{-- REASON MODAL --}}
<div class="modal fade" id="reason-modal" tabindex="-1" role="dialog" aria-labelledby="reason-modal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header d-block text-center">
                <h4 class="modal-title d-inline-block">{{ __("Provide Reason") }}</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="reason-form">
                    <input type="hidden" name="id" id="reason-id">
                    <div class="form-group">
                        <label for="reason">{{ __("Reason for Acceptance") }}</label>
                        <textarea id="reason" name="reason" class="form-control" required></textarea>
                    </div>
                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-primary">{{ __("Save") }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


    {{-- MESSAGE MODAL --}}
    <div class="sub-categori">
        <div class="modal" id="vendorform" tabindex="-1" role="dialog" aria-labelledby="vendorformLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="vendorformLabel">{{ __("Send Message") }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid p-0">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="contact-form">
                                        <form id="emailreply1">
                                            {{ csrf_field() }}
                                            <ul>
                                                <li>
                                                    <input type="email" class="input-field eml-val" id="eml1" name="to" placeholder="{{ __("Email") }} *" required="">
                                                </li>
                                                <li>
                                                    <input type="text" class="input-field" id="subj1" name="subject" placeholder="{{ __("Subject") }} *" required="">
                                                </li>
                                                <li>
                                                    <textarea class="input-field textarea" name="message" id="msg1" placeholder="{{ __("Your Message") }} *" required=""></textarea>
                                                </li>
                                            </ul>
                                            <button class="submit-btn" id="emlsub1" type="submit">{{ __("Send Message") }}</button>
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
    

    
    
<!-- Existing Image Gallery Modal -->
<div class="modal fade" id="imageGalleryModal" tabindex="-1" role="dialog" aria-labelledby="imageGalleryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageGalleryModalLabel">{{ __("Image Gallery") }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="imageGalleryContainer" class="row"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __("Close") }}</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal to Display Larger Image -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" role="dialog" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imagePreviewModalLabel">{{ __("Image Preview") }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <img id="previewImage" src="" alt="Preview" style="width: 800px; height: 500px;">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __("Close") }}</button>
            </div>
        </div>
    </div>
</div>



<div class="modal fade" id="replyModal" tabindex="-1" role="dialog" aria-labelledby="replyModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="replyModalLabel">Enter Your Reply</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="replyForm">
                    <div class="form-group">
                        <label for="replyInput">Reply:</label>
                        <textarea class="form-control" id="replyInput" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="rejectedModal" tabindex="-1" role="dialog" aria-labelledby="replyModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="replyModalLabel">Enter Your Rejected Reply</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="replyRejectedForm">
                    <div class="form-group">
                        <label for="replyRejectedInput">Reply:</label>
                        <textarea class="form-control" id="replyRejectedInput" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="extraPriceRejectedInput">Extra Price:</label>
                        <input type="number" class="form-control" id="extraPriceRejectedInput" step="0.01" min="0">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="replyUserModal" tabindex="-1" role="dialog" aria-labelledby="replyUserModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <form id="replyRejectedForm">
                    <div class="form-group">
                        <label for="replyUserRejectedInput">Reply User:</label>
                        <textarea class="form-control" id="replyUserRejectedInput" rows="3"></textarea>
                    </div>
                   
                </form>
            </div>
        </div>
    </div>
</div>

    {{-- MESSAGE MODAL ENDS --}}
@endsection    
@section('scripts')



<script type="text/javascript">
$(document).ready(function() {
    $(document).on('click', '.view-images', function() {
        var supportId = $(this).data('id');
        var imageGalleryContainer = $('#imageGalleryContainer');
        var baseUrl = 'https://mm8market.com/'; // Base URL for your images

        imageGalleryContainer.empty();

        $.ajax({
            url: '{{ url('admin/support-images') }}/' + supportId,
            method: 'GET',
            success: function(response) {
                response.forEach(function(image) {
                    // Construct the full URL
                    var fullImageUrl = baseUrl + image;

                    // Create the image element with a click event to open the preview modal
                    var imgElement = '<div class="col-4 mb-2"><img src="' + fullImageUrl + '" alt="Image" class="img-thumbnail preview-image" data-full-url="' + fullImageUrl + '"></div>';
                    imageGalleryContainer.append(imgElement);
                });

                $('#imageGalleryModal').modal('show');
            },
            error: function(xhr) {
                console.log('Failed to fetch images:', xhr);
            }
        });
    });

    $(document).on('click', '.preview-image', function() {
        var fullImageUrl = $(this).data('full-url');
        $('#previewImage').attr('src', fullImageUrl);
        $('#imagePreviewModal').modal('show');
    });
});
</script>

<script type="text/javascript">
    $(document).ready(function() {
        console.log('Document ready');
        
        try {
            var table = $('#geniustable').DataTable({
                ordering: false,
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin-user-datatables-request') }}',
                columns: [
                    { data: 'phone', name: 'phone' },
                    { data: 'product_name', name: 'product_name' },
                    { data: 'description', name: 'description' },
                    { data: 'status_text', name: 'status_text' },
                    { data: 'created_at', name: 'created_at' },
                   
                    { data: 'action', searchable: false, orderable: false }
                ],
                language: {
                    processing: '<img src="{{ asset('assets/images/'.$gs->admin_loader) }}">'
                },
                drawCallback: function(settings) {
                    $('.select').niceSelect();  
                }
            });
            console.log('DataTable initialized');
        } catch (e) {
            console.error('Error initializing DataTable:', e);
        }
    });
</script>

<script type="text/javascript">
    $(document).on('change', '.process.select.droplinks', function() {
        var url = $(this).val();
        if (url) {
            $.ajax({
                url: url,
                method: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        var table = $('#geniustable').DataTable();
                        table.ajax.reload(); // Use the correct DataTable instance
                    }
                }
            });
        }
    });
</script>

<script>
    $(document).ready(function() {
        console.log('1223');
        var deleteUrl = ''; // To store the URL for deletion

        $(document).on('click', '.delete', function(e) {
             console.log('12236');
            e.preventDefault(); // Prevent default link behavior
            deleteUrl = $(this).data('href'); // Get the URL from the data attribute
             console.log('122369');
        });

       
        $('.btn-ok').click(function() {
            if (deleteUrl) {
                $.ajax({
                    url: deleteUrl,
                    type: 'GET', // Ensure DELETE method is used
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Include CSRF token
                    },
                    success: function(response) {
                        // Handle success: refresh the DataTable
                        $('#geniustable').DataTable().ajax.reload(); // Reload DataTable after deletion
                        $('#confirm-delete').modal('hide'); // Hide the modal
                    },
                    error: function(xhr) {
                        // Handle error
                        alert('An error occurred while deleting the item.');
                    }
                });
            }
        });
    });
</script>


<script type="text/javascript">
   $(document).ready(function() {
        // Show the Agree reply modal and fetch existing data
        $(document).on('click', '.btn-agree', function() {
            var id = $(this).data('id');
            $('#replyModal').data('id', id).modal('show');
            
            // Fetch existing reason data for the Agree reply
            $.ajax({
                url: '{{ url("admin/support/reason") }}/' + id + '/1', // Adjust the URL as needed
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        $('#replyInput').val(response.reason); // Populate the textarea with the reason
                    } else {
                        alert('Failed to fetch data.');
                    }
                },
                error: function() {
                    alert('An error occurred while fetching data.');
                }
            });
        });

        // Show the Rejected reply modal and fetch existing data
        $(document).on('click', '.btn-decline', function() {
            var id = $(this).data('id');
            $('#rejectedModal').data('id', id).modal('show');
            
            // Fetch existing reason data for the Rejected reply
            $.ajax({
                url: '{{ url("admin/support/reason") }}/' + id + '/2', // Adjust the URL as needed
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        $('#replyRejectedInput').val(response.reason); 
                        $('#extraPriceRejectedInput').val(response.extra_price); 
                    } else {
                        alert('Failed to fetch data.');
                    }
                },
                error: function() {
                    alert('An error occurred while fetching data.');
                }
            });
        });


        $(document).on('click', '.btn-reply', function() {
            var id = $(this).data('id');
            $('#replyUserModal').data('id', id).modal('show');
            
            // Fetch existing reason data for the Rejected reply
            $.ajax({
                url: '{{ url("admin/support/reason") }}/' + id + '/2', // Adjust the URL as needed
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        $('#replyRejectedInput').val(response.reason); 
                        $('#extraPriceRejectedInput').val(response.extra_price); 
                    } else {
                        alert('Failed to fetch data.');
                    }
                },
                error: function() {
                    alert('An error occurred while fetching data.');
                }
            });
        });

        // Handle form submission for Agree reply
        $('#replyForm').on('submit', function(e) {
            e.preventDefault();
            var id = $('#replyModal').data('id');
            var reply = $('#replyInput').val();
            $.ajax({
                url: '{{ url("admin/support/update-status") }}/' + id + '/1', // Assuming 1 is the status code for 'Agree'
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}', // Include CSRF token for security
                    reply: reply
                },
                success: function(response) {
                    $('#replyModal').modal('hide');
                    var table = $('#geniustable').DataTable();
                    table.ajax.reload(); // Refresh the DataTable
                },
                error: function(response) {
                    // Handle error
                }
            });
        });

        // Handle form submission for Rejected reply
        $('#replyRejectedForm').on('submit', function(e) {
            e.preventDefault();
            var id = $('#rejectedModal').data('id');
            var reply = $('#replyRejectedInput').val();
            var extraPrice = $('#extraPriceRejectedInput').val(); // Get the extra price value
            $.ajax({
                url: '{{ url("admin/support/update-status") }}/' + id + '/2', // Assuming 2 is the status code for 'Rejected'
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}', // Include CSRF token for security
                    reply: reply,
                    extra_price: extraPrice // Include the extra price in the request
                },
                success: function(response) {
                    $('#rejectedModal').modal('hide');
                    var table = $('#geniustable').DataTable();
                    table.ajax.reload(); // Refresh the DataTable
                },
                error: function(response) {
                    // Handle error
                }
            });
        });
    });
</script>








@endsection

