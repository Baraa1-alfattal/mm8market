@extends('layouts.front')
@section('content')
    <!-- Breadcrumb Area Start -->
    <div class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End -->

    <section class="fourzerofour">
        <div class="container text-center mt-5 mb-5 pt-5 pb-5">
            <div class="row mt-5 mb-5 pt-5 pb-5">
                <div class="col-lg-12">
                    <div class="content ">
                        <img src="{{ $gs->error_banner ? asset('assets/images/' . $gs->error_banner) : asset('assets/images/noimage.png') }}"
                            alt="">
                        <h4 class="heading">
                            {{ $langg->lang428 }}
                        </h4>
                        <p class="text">
                            {{ $langg->lang429 }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
