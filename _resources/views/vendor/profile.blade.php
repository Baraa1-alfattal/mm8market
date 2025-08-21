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

												<!--<div class="row">-->
												<!--	<div class="col-lg-4">-->
												<!--		<div class="left-area">-->
												<!--				<h4 class="heading">{{ $langg->lang457 }}: </h4>-->
												<!--		</div>-->
												<!--	</div>-->

												<!--</div>-->

										

											
												<div class="row">
													<div class="col-lg-4">
														<div class="left-area">
															<h4 class="heading">Shop Icon *</h4>
														</div>
													</div>
													<div class="col-lg-7">
														<div class="file-upload-wrapper" data-text="{{ $langg->lang467 }}">
															<input type="file" name="shop_image" class="file-upload-field" value="">
														</div>
														@if($data->shop_image)
														<img class="shop-image" src="{{ asset('/assets/images/vendorbanner/' . $data->shop_image) }}" alt="Shop Image" width="100">
														@endif
														<img id="shop_image_preview" src="#" alt="Shop Image" width="100" style="display: none;">
														
													</div>
												</div>


											

											
											

						                        <div class="row">
						                          <div class="col-lg-4">
						                            <div class="left-area">
						                              
						                            </div>
						                          </div>
						                          <div class="col-lg-7">
						                            <button class="addProductSubmit-btn" type="submit">{{ $langg->lang464 }}</button>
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
