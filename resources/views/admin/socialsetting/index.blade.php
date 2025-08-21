@extends('layouts.admin')

@section('content')

<div class="content-area">
            <div class="mr-breadcrumb">
              <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('Social Links') }}</h4>
                    <ul class="links">
                      <li>
                        <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                      </li>
                      <li>
                        <a href="javascript:;">{{ __('Social Settings') }}</a>
                      </li>
                      <li>
                        <a href="{{ route('admin-social-index') }}">{{ __('Social Links') }}</a>
                      </li>
                    </ul>
                </div>
              </div>
            </div>
            <div class="add-product-content1">
              <div class="product-description">
              <div class="body-area">
            <div class="gocover" style="background: url({{asset('assets/images/'.$gs->admin_loader)}}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>
              <form id="geniusform" class="form-horizontal" action="{{ route('admin-social-update-all') }}" method="POST">
              {{ csrf_field() }}

              @include('includes.admin.form-both')
              
               <div class="row">
                  <div class="col-lg-4">
                    <div class="left-area">
                        <h4 class="heading"> {{ __('Facebook Icon') }} *</h4>
                        <small>{{ __('(Preferred SIze: 40 X 40 Pixel)') . " " . __('(Preferred Type: .svg)') }}</small>
                    </div>
                  </div>
                  <div class="col-lg-7">
                    <div class="img-upload">
                        <div id="image-preview" class="img-preview" style="background: url({{ $data->facebook_icon ? asset('assets/images/'.$data->facebook_icon):asset('assets/front/imgs/theme/icons/icon-facebook.svg') }});">
                            <label for="facebook-image-upload" class="img-label" id="image-label"><i class="icofont-upload-alt"></i>{{ __('Upload Image') }}</label>
                            <input type="file" name="facebook_icon" class="img-upload" id="facebook-image-upload">
                         </div>
                    </div>
                  </div>
                </div>


                <div class="row">
                  <label class="control-label col-sm-3" for="facebook">{{ __('Facebook link') }} *</label>
                  <div class="col-sm-6">
                    <input class="form-control" name="facebook" id="facebook" placeholder="{{ __('http://facebook.com/') }}" required="" type="text" value="{{$data->facebook}}">
                  </div>
                  <div class="col-sm-3">
                    <label class="switch">
                      <input type="checkbox" name="f_status" value="1" {{$data->f_status==1?"checked":""}}>
                      <span class="slider round"></span>
                    </label>
                  </div>
                </div>
                
                <div class="row">
                  <div class="col-lg-4">
                    <div class="left-area">
                        <h4 class="heading"> {{ __('Instagram Icon') }} *</h4>
                        <small>{{ __('(Preferred SIze: 40 X 40 Pixel)') . " " . __('(Preferred Type: .svg)') }}</small>
                    </div>
                  </div>
                  <div class="col-lg-7">
                    <div class="img-upload">
                        <div id="image-preview" class="img-preview" style="background: url({{ $data->instagram_icon ? asset('assets/images/'.$data->instagram_icon):asset('assets/front/imgs/theme/icons/icon-instagram.svg') }});">
                            <label for="instagram-image-upload" class="img-label" id="image-label"><i class="icofont-upload-alt"></i>{{ __('Upload Image') }}</label>
                            <input type="file" name="instagram_icon" class="img-upload" id="instagram-image-upload">
                         </div>
                    </div>
                  </div>
                </div>
                
                <div class="row">
                  <label class="control-label col-sm-3" for="instagram">{{ __('Instagram') }} *</label>
                  <div class="col-sm-6">
                    <input class="form-control" name="instagram" id="instagram" placeholder="{{ __('http://instagram.com/') }}" required="" type="text" value="{{$data->instagram ?? ''}}">
                  </div>
                  <div class="col-sm-3">
                    <label class="switch">
                      <input type="checkbox" name="instagram_status" value="1" {{$data->instagram_status==1?"checked":""}}>
                      <span class="slider round"></span>
                    </label>
                  </div>
                </div>
                
                <div class="row">
                  <div class="col-lg-4">
                    <div class="left-area">
                        <h4 class="heading"> {{ __('Snapchat Icon') }} *</h4>
                        <small>{{ __('(Preferred SIze: 40 X 40 Pixel)') . " " . __('(Preferred Type: .svg)') }}</small>
                    </div>
                  </div>
                  <div class="col-lg-7">
                    <div class="img-upload">
                        <div id="image-preview" class="img-preview" style="background: url({{ $data->facebook_icon ? asset('assets/images/'.$data->snapchat_icon):asset('assets/front/imgs/theme/icons/snapchat.svg') }});">
                            <label for="snapchat-image-upload" class="img-label" id="image-label"><i class="icofont-upload-alt"></i>{{ __('Upload Image') }}</label>
                            <input type="file" name="snapchat_icon" class="img-upload" id="snapchat-image-upload">
                         </div>
                    </div>
                  </div>
                </div>
                
                <div class="row">
                  <label class="control-label col-sm-3" for="snapchat">{{ __('Snapchat') }} *</label>
                  <div class="col-sm-6">
                    <input class="form-control" name="snapchat" id="snapchat" placeholder="{{ __('http://snapchat.com/') }}" required="" type="text" value="{{$data->snapchat ?? ''}}">
                  </div>
                  <div class="col-sm-3">
                    <label class="switch">
                      <input type="checkbox" name="snapchat_status" value="1" {{$data->snapchat_status==1?"checked":""}}>
                      <span class="slider round"></span>
                    </label>
                  </div>
                </div>

                <!--<div class="row">-->
                <!--  <label class="control-label col-sm-3" for="gplus">{{ __('Google Plus') }} *</label>-->
                <!--  <div class="col-sm-6">-->
                <!--    <input class="form-control" name="gplus" id="gplus" placeholder="{{ __('http://google.com/') }}" required="" type="text" value="{{$data->gplus}}">-->
                <!--  </div>-->
                <!--  <div class="col-sm-3">-->
                <!--    <label class="switch">-->
                <!--      <input type="checkbox" name="g_status" value="1" {{$data->g_status==1?"checked":""}}>-->
                <!--      <span class="slider round"></span>-->
                <!--    </label>-->
                <!--  </div>-->
                <!--</div>-->

                <!--<div class="row">-->
                <!--  <label class="control-label col-sm-3" for="twitter">{{ __('Twitter') }} *</label>-->
                <!--  <div class="col-sm-6">-->
                <!--    <input class="form-control" name="twitter" id="twitter" placeholder="{{ __('http://twitter.com/') }}" required="" type="text" value="{{$data->twitter}}">-->
                <!--  </div>-->
                <!--  <div class="col-sm-3">-->
                <!--    <label class="switch">-->
                <!--      <input type="checkbox" name="t_status" value="1" {{$data->t_status==1?"checked":""}}>-->
                <!--      <span class="slider round"></span>-->
                <!--    </label>-->
                <!--  </div>-->
                <!--</div>-->

                <!--<div class="row">-->
                <!--  <label class="control-label col-sm-3" for="linkedin">{{ __('Linkedin') }} *</label>-->
                <!--  <div class="col-sm-6">-->
                <!--    <input class="form-control" name="linkedin" id="linkedin" placeholder="{{ __('http://linkedin.com/') }}" required="" type="text" value="{{$data->linkedin}}">-->
                <!--  </div>-->
                <!--  <div class="col-sm-3">-->
                <!--    <label class="switch">-->
                <!--      <input type="checkbox" name="l_status" value="1" {{$data->l_status==1?"checked":""}}>-->
                <!--      <span class="slider round"></span>-->
                <!--    </label>-->
                <!--  </div>-->
                <!--</div>-->


                <!--<div class="row">-->
                <!--  <label class="control-label col-sm-3" for="dribble">{{ __('Dribble') }} *</label>-->
                <!--  <div class="col-sm-6">-->
                <!--    <input class="form-control" name="dribble" id="dribble" placeholder="{{ __('https://dribbble.com/') }}" required="" type="text" value="{{$data->dribble}}">-->
                <!--  </div>-->
                <!--  <div class="col-sm-3">-->
                <!--    <label class="switch">-->
                <!--      <input type="checkbox" name="d_status" value="1" {{$data->d_status==1?"checked":""}}>-->
                <!--      <span class="slider round"></span>-->
                <!--    </label>-->
                <!--  </div>-->
                <!--</div>-->

                <div class="row justify-content-center">
                  <div class="col-lg-3">
                    <div class="left-area">

                    </div>
                  </div>
                  <div class="col-lg-6">
                    <button class="addProductSubmit-btn" type="submit">{{ __('Save') }}</button>
                  </div>
                </div>
              </form>
            </div>
              </div>
            </div>
          </div>

@endsection
