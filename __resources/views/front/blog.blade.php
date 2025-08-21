@extends('layouts.front')

@section('content')
    <main class="main">

        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('home') }}" rel="nofollow">{{ trans('front.F009') }}</a>
                    <span></span> {{ trans('front.F157') }}

                </div>
            </div>
        </div>
        @if (session('success'))
            <div class="alert alert-info">{{ session('success') }}</div>
        @endif
        @if (session('errors'))
            <div class="alert alert-danger">{{ session('errors') }}</div>
        @endif

         <section class="mt-50 mb-50">
            <div class="container custom">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="single-header mb-50 text-center">
                            <h1 class="font-xxl text-brand">{{ trans('front.F161') }}</h1>
                            <div class="entry-meta meta-1 font-xs mt-15 mb-15">
                                <span class="post-on "> {{ trans('front.F164') }} : {{count($blog)}} </span>
                                <span class="time-reading "> {{ trans('front.F163') }} : 1 </span>
                            </div>
                        </div>
                        @if(count($blog) > 0)

                        <div class="loop-grid pr-30">
                            <div class="row">
                        @foreach ($blog as $item )
                                <div class="col-lg-4">
                                    <article class="wow fadeIn animated hover-up mb-30">
                                        <div class="post-thumb img-hover-scale">
                                            <a href="{{route('front.blog.show',$item->id)}}">
                                                <img height="300px" width="100%" src="{{ asset('assets/images/blogs/' . $item->photo) }}" alt="">
                                            </a>
                                            <div class="entry-meta">
                                                <a class="entry-meta meta-2">{{ $item->tags }}</a>
                                            </div>
                                        </div>
                                        <div class="entry-content-2">
                                            @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                            <h3 class="post-title mb-15">
                                                <a href="{{route('front.blog.show',$item->id)}}">{{ $item->title_ar }}</a></h3>
                                            
                                            <p class="post-exerpt mb-30">{{ Str::limit($item->details_ar, 150) }}</p>
                                            @else
                                            <h3 class="post-title mb-15">
                                                <a href="{{route('front.blog.show',$item->id)}}">{{$item->title}}</a></h3>
                                           <p class="post-exerpt mb-30">{{ Str::limit($item->details, 150) }}</p>
                                            @endif

                                            <div class="entry-meta meta-1 font-xs color-grey mt-10 pb-10">
                                                <div>
                                                    <span class="post-on"> <i class="fi-rs-clock"></i>
                                                         {{ \Carbon\Carbon::parse($item->created_at)->toDateString() }}

                                                       </span>
                                                </div>
                                                <a href="{{route('front.blog.show',$item->id)}}" class="text-brand">{{ trans('front.F162') }} <i class="fi-rs-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                        @endforeach
                            </div>
                        </div>
                        <!--post-grid-->

                        @else
                        <section class="mt-50 mb-50">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12">

                                        <div class="container text-center">
                                            <h2 class="mb-3 mt-4">No Blogs Available Now !</h2>


                                        </div>
                                        <div class="divider center_icon mt-50 mb-50"><i class="fi-rs-fingerprint"></i></div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        @endif

                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
