@extends('layouts.front')

@section('content')
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('home') }}" rel="nofollow">{{trans('front.F009')}}</a>
                    <span></span> {{trans('front.F068')}}
                    <span></span> {{trans('front.F013')}}
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="single-page pr-30 mb-lg-0 mb-sm-5">
                            <div class="single-header style-2">
                                <h2>{{trans('front.F013')}}</h2>
                            </div>
                            <figure class="single-thumbnail">
                                <img src="assets/imgs/blog/blog-10.jpg" alt="">
                            </figure>
                            <div class="single-content">

                                @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")
                                    <p>{!! $term->details !!}</p>
                                @else
                                    <p>{!! $term->details_ar !!}</p>
                                @endif

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 primary-sidebar sticky-sidebar">
                        <div class="widget-area">

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
