@extends('layouts.front')

@section('content')
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="index.html" rel="nofollow">{{trans('front.F009')}}</a>
                    <span></span> {{trans('front.F068')}}
                    <span></span> {{trans('front.F012')}}
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="single-page pr-30">
                            <div class="single-header style-2">
                                <h2>{{trans('front.F012')}}</h2>
                                {{-- <div class="entry-meta meta-1 font-xs mt-15 mb-15">
                                    <span class="post-by">By <a href="#">Jonh</a></span>
                                    <span class="post-on has-dot">9 April 2020</span>
                                    <span class="time-reading has-dot">8 mins read</span>
                                    <span class="hit-count has-dot">69k Views</span>
                                </div> --}}
                            </div>
                            <div class="single-content">
                                <h3>{{trans('front.F099')}}</h3>
                                @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")

                                <h4>{!! $policy->details !!}
                                </h4>
                                @else
                                <h4>{!! $policy->details_ar !!}
                                </h4>
                                @endif



                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 primary-sidebar sticky-sidebar">
                        <div class="widget-area">

                            <!--Widget categories-->

                            \
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
