									@if(Session::has('cart'))
										<div class="dropdownmenu-wrapper">
												<div class="dropdown-cart-header">
													<span class="item-no">
														<span class="cart-quantity">
									{{ Session::has('cart') ? count(Session::get('cart')->items) : '0' }}
														</span> {{ $langg->lang4 }}
													</span>

													<a class="view-cart" href="{{ route('front.cart') }}">
													{{ $langg->lang5 }}
													</a>
												</div><!-- End .dropdown-cart-header -->
												<ul class="dropdown-cart-products">
													@foreach(Session::get('cart')->items as $product)
														@php
															$main_id = "";
                                                            $url = $product['item']['id'];
                                                            $attr = "";
                                                            if(isset($product['main_id']) && !empty($product['main_id'])){
                                                              $url = $product['item']['id'].$product['main_id'];
                                                              $attr = \App\Models\ProductAttribute::find($product['main_id']);
                                                              if(!empty($attr)){
                                                              $attr = $attr->name;
                                                              }
                                                            }

														@endphp
														<li class="product cremove{{ $url }}">
															<div class="product-details">
																<div class="content">
																	<a href="{{ route('front.product',$product['item']['slug']) }}"><h4 class="product-title">{{mb_strlen($product['item']['name'],'utf-8') > 45 ? mb_substr($product['item']['name'],0,45,'utf-8').'...' : $product['item']['name']}}</h4></a>

																	<span style="display: block" class="cart-product-info">
																		{{ str_replace('-',' ',$attr)  }}
																	</span>
																	<span class="cart-product-info">
																		<span class="cart-product-qty" id="cqt{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}">{{$product['qty']}}</span><span>{{ $product['item']['measure'] }}</span>
																		x <span id="prct{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}">{{ App\Models\Product::convertPrice($product['item_price']) }}</span>
																	</span>
																</div>
															</div><!-- End .product-details -->

															<figure class="product-image-container">
																<a href="{{ route('front.product', $product['item']['slug']) }}" class="product-image">
																	<img src="{{ $product['item']['photo'] ? filter_var($product['item']['photo'], FILTER_VALIDATE_URL) ?$product['item']['photo']:asset('assets/images/products/'.$product['item']['photo']):asset('assets/images/noimage.png') }}" alt="product">
																</a>
																<div class="cart-remove" data-class="cremove{{ $url }}" data-href="{{ route('product.cart.remove',$url) }}" title="Remove Product">
																	<i class="icofont-close"></i>
																</div>
															</figure>
														</li><!-- End .product -->
													@endforeach
												</ul><!-- End .cart-product -->

												<div class="dropdown-cart-total">
														<span>{{ $langg->lang6 }}</span>

														<span class="cart-total-price">
															<span class="cart-total">{{ Session::has('cart') ? App\Models\Product::convertPrice(Session::get('cart')->totalPrice) : '0.00' }}
															</span>
														</span>
												</div><!-- End .dropdown-cart-total -->

												<div class="dropdown-cart-action">
														<a href="{{ route('front.checkout') }}" class="mybtn1">{{ $langg->lang7 }}</a>
												</div><!-- End .dropdown-cart-total -->
										</div>
									@else 
									<p class="mt-1 pl-3 text-left">{{ $langg->lang8 }}</p>
									@endif