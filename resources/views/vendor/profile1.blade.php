@extends('layouts.vendor')
@section('content')

						<div class="content-area">
							<div class="mr-breadcrumb">
								<div class="row">
									<div class="col-lg-12">
											<h4 class="heading">{{ $langg->lang434 }}</h4>
											<ul class="links">
												<li>
													<a href="{{ route('vendor-dashboard') }}">{{ $langg->lang441 }} </a>
												</li>
												<li>
													<a href="{{ route('vendor-profile') }}">{{ $langg->lang434 }} </a>
												</li>
											</ul>
									</div>
								</div>
							</div>
							<div class="add-product-content1">
								<div class="row">
									<div class="col-lg-12">
										<div class="product-description">
											<div class="body-area">

				                        <div class="gocover" style="background: url({{asset('assets/images/'.$gs->admin_loader)}}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>
											<form id="geniusform" action="{{ route('vendor-profile-update') }}" method="POST" enctype="multipart/form-data">
												{{csrf_field()}}

                      						 @include('includes.vendor.form-both')  

												<div class="row">
													<div class="col-lg-4">
														<div class="left-area">
																<h4 class="heading">Account status: </h4>
														</div>
													</div>
<div class="col-lg-7">
    <div class="right-area">
        <h6 class="heading"> 
            @if($verification)
                @if($verification->status == 'Verified')
                    <a class="badge badge-success verify-link" href="javascript:;">{{ $langg->lang783 }}</a>
                    <p>Your Document Submitted from Admin</p>
                @elseif($verification->status == 'Declined')
                    <a class="badge badge-danger verify-link" href="javascript:;"> Declined </a>
                    <p>Your Document Declined from Admin</p> <!-- Corrected closing tag -->
                @elseif($verification->status == 'Pending')
                    <!--<span class="badge badge-warning verify-link"><a href="{{ route('vendor-verify') }}"> Pending </a></span>-->
                    <a class="badge badge-warning verify-link" href="javascript:;"> Pending </a>
                    <p>Your Document Waiting from Admin</p> <!-- Corrected closing tag -->
                @endif
            @else
                <span class="badge badge-yellow verify-link"><a href="{{ route('vendor-verify') }}">{{ $langg->lang784 }}</a></span>
            @endif
        </h6>
    </div>
</div>
												</div>

												

												
											

												

											

												

						                     

											</form>


											</div>
										</div>
									</div>
								</div>
							</div>
						</div>

@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelector('.file-upload-field').addEventListener('change', function () {
            var reader = new FileReader();
            reader.onload = function (e) {
                document.querySelector('.shop-image').setAttribute('src', e.target.result);
            };
            reader.readAsDataURL(this.files[0]);
        });
    });
</script>
