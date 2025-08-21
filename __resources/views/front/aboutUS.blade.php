@extends('layouts.front')

@section('content')
    <main class="main single-page">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('home') }}" rel="nofollow">{{trans('front.F009')}}</a>
                    <span></span> {{trans('front.F068')}}
                    <span></span> {{trans('front.F010')}}
                </div>
            </div>
        </div>
        <section class="section-padding">
            <div class="container pt-25">
                <div class="row">
                    <div class="col-lg-12 align-self-center mb-lg-0 mb-4">
                        <h6 class="mt-0 mb-15 text-uppercase font-sm text-brand wow fadeIn animated">{{trans('front.F101')}}</h6>
                        <h3 class="font-heading mb-40">
                            {{trans('front.F100')}}
                        </h3>
                        @if (LaravelLocalization::getCurrentLocaleName() == "Arabic")

                        <h4>{!! $about->details_ar !!}
                    </h4>
                    @else
                    <h4>{!! $about->details !!}
                            </h4>
                        @endif



                    </div>
                    <div class="col-lg-6">
                        <img src="assets/imgs/page/about-1.png" alt="">
                    </div>
                </div>
            </div>
        </section>
    </main>

@endsection


