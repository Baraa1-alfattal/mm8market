@extends('layouts.front')

@section('content')
    <main class="main">

        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('home') }}" rel="nofollow">{{ trans('front.F009') }}</a>
                    <span></span> <a href="{{ route('front.blog') }}" rel="nofollow">{{ trans('front.F157') }}</a> 
                     @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                        <span></span> {{ $blog->title_ar }}
                    @else
                        <span></span> {{$blog->title}}
                    @endif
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
                    <div class="col-lg-10 m-auto">
                        <div class="single-page pl-30">
                            <div class="single-header style-2">
                                <h1 class="mb-30">
                                    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                    {{ $blog->title_ar }}
                                    @else
                                    {{ $blog->title }}

                                    @endif
                                </h1>
                                <div class="single-header-meta">
                                    <div class="entry-meta meta-1 font-xs mt-15 mb-15">
                                        <span class="post-by">By <a href="#">{{$blog->source}}</a></span>
                                        <span class="post-on has-dot">{{ \Carbon\Carbon::parse($blog->created_at)->toDateString() }}</span>
                                    </div>

                                </div>
                            </div>
                            <figure class="single-thumbnail">
                                <img src="{{ asset('assets/images/blogs/' . $blog->photo) }}" alt="">
                            </figure>
                            <div class="single-content text-center">
                                 <p >
                                    @if (LaravelLocalization::getCurrentLocaleName() == 'Arabic')
                                    {{ $blog->details_ar }}
                                    @else
                                    {{ $blog->details }}

                                    @endif
                                </p>
                            </div>
                            <div class="entry-bottom mt-50 mb-30 wow fadeIn  animated" style="visibility: visible; animation-name: fadeIn;">
                                <div class="tags w-50 w-sm-100">
                                    <a  rel="tag" class="hover-up btn btn-sm btn-rounded mr-10">{{ $blog->tags }}</a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
