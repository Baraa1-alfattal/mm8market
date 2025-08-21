@extends('layouts.front')

@section('content')
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('home') }}" rel="nofollow">{{trans('front.F009')}}</a>
                    <span></span> {{trans('front.F068')}}
                    <span></span> {{trans('front.F011')}}
                </div>
            </div>
        </div>
        @if (session('success'))
        <div class="alert alert-info">{{ session('success') }}</div>
    @endif
    @if (session('errors'))
        <div class="alert alert-danger">{{ session('errors') }}</div>
    @endif
        <section class="hero-2 bg-green">
            <div class="hero-content">
                <div class="container">
                    <div class="text-center">
                        <h4 class="text-brand mb-20">Get in touch</h4>
                        <h1 class="mb-20 wow fadeIn animated font-xxl fw-900">
                            Let's Talk
                        </h1>
                        <p class="w-50 m-auto mb-50 wow fadeIn animated">{{$ps->contact_title}}</p>
                        <p class="wow fadeIn animated">
                            <a class="btn btn-brand btn-lg font-weight-bold text-white border-radius-5 btn-shadow-brand hover-up"
                                href="{{route('front.about')}}">About Us</a>

                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section-border pt-50 pb-50">
            <div class="container text-center">
                <div id='map-panes' class="leaflet-map mb-50"></div>
                <div class="row">

                    <div class="col-md-12">
                        <h4 class="mb-15 text-brand">{{trans('front.F053')}}</h4>{{$ps->street}}<br>
                        <abbr title="Phone"> {{trans('front.F038')}} </abbr> {{$ps->phone}}<br>

                    </div>
                </div>
            </div>
        </section>
        <section class="pt-50 pb-50">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-10 m-auto">
                        <div class="contact-from-area padding-20-row-col wow FadeInUp">
                            <h3 class="mb-10 text-center">Drop Us a Line</h3>
                            <p class="text-muted mb-30 text-center font-sm">Lorem ipsum dolor sit amet consectetur.</p>
                            <form class="contact-form-style text-center" id="contact-form" action="{{route('front.contact.submit')}}" method="post">
                                {{ csrf_field() }}

                                <div class="row">
                                    <div class="col-lg-6 col-md-6">
                                        <div class="input-style mb-20">
                                            <input name="name" placeholder="{{trans('front.F056')}}" type="text">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="input-style mb-20">
                                            <input name="email" placeholder="{{trans('front.F047')}}" type="email">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="input-style mb-20">
                                            <input name="phone" placeholder="{{trans('front.F048')}}" type="tel">
                                        </div>
                                    </div>
                                    {{-- <div class="col-lg-6 col-md-6">
                                        <div class="input-style mb-20">
                                            <input name="subject" placeholder="{{trans('front.F123')}}" type="text">
                                        </div>
                                    </div> --}}
                                    <div class="col-lg-12 col-md-12">
                                        <div class="textarea-style mb-30">
                                            <textarea name="text" placeholder="{{trans('front.F125')}}"></textarea>
                                        </div>
                                        <button class="submit submit-auto-width" type="submit">{{trans('front.F124')}}</button>
                                    </div>
                                </div>
                            </form>
                            <p class="form-messege"></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
