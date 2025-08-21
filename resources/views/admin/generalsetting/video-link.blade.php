@extends('layouts.admin')
@section('content')
    <div class="content-area">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('Shipping Countries') }}</h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">Dashboard </a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('General Settings') }}</a>
                        </li>
                        <li>
                            <a href="{{ route('admin-gs-logo') }}">{{ __('Shipping Countries') }}</a>
                        </li>
                    </ul>

                </div>
            </div>
        </div>
        <div class="add-logo-area">
            <div class="gocover"
                 style="background: url({{asset('assets/images/'.$gs->admin_loader)}}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>
            <div class="row justify-content-center">
                <div class="col-xl-12 col-md-12">
                    <div class="special-box bg-gray">
                        <div class="heading-area">
                            <h4 class="title">
                                {{ __('Enter a youtube link') }}
                            </h4>
                        </div>

                        <form class="uplogo-form" id="geniusform" action="{{ route('video-link') }}" method="POST">
                            {{csrf_field()}}

                            @include('includes.admin.form-both')
                            <div class="currrent-logo">
                                <textarea style="width: 500px; height: 100px" name="video_link"></textarea>
                            </div>
                            <div class="submit-area mb-4">
                                <button type="submit" class="submit-btn submit">{{ __('Submit') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
