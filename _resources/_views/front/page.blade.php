@extends('layouts.new.layout')
@section('styles')
    <style>
        .about {
            background-color: #ffffff;
        }

    </style>
@endsection

@section('content')
    <!-- Breadcrumb Area Start -->
    <div class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <ul class="pages">
                        <li>
                            <a href="{{ route('home') }}">
                                {{ $langg->lang17 }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('front.page', $page->slug) }}">
                                @php
                                    $pageTitle = $lang == 'en' ? 'title' : "title_$lang";
                                @endphp
                                {{ $page->$pageTitle }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End -->



    <section class="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="about-info">
                        <h4 class="title">
                            {{ $page->$pageTitle }}
                        </h4>
                        <p>
                            @php
                                $pageDetails = $lang == 'en' ? 'details' : "details_$lang";
                            @endphp
                            {!! $page->$pageDetails !!}
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
