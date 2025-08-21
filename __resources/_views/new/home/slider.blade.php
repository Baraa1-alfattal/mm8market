<!--slider-->
<div class="toggar-slider hidden-xs">
    <div class="container">
        <div class="row">
            <!-- toggar-slideshow -->
            @if (!empty($sliders))
                <div class="toggar-slideshow">
                    <div class="col-md-offset-3 col-md-9 col-xs-12">
                        <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
                            <!-- Indicators -->
                            <ol class="carousel-indicators">
                                @php
                                    $count = 0;
                                @endphp
                                @foreach ($sliders as $slider)
                                    <li data-target="#carousel-example-generic" data-slide-to="{{ $count }}"
                                        class="@if ($count++ == 0) active @endif"></li>
                                @endforeach
                            </ol>
                            <!-- Wrapper for slides -->
                            <div class="carousel-inner" role="listbox">
                                @php
                                    $count = 0;
                                @endphp
                                @foreach ($sliders as $slider)
                                    <div class="item @if ($count++ == 0) active @endif">
                                        <li>
                                            <a
                                                href="@if (!empty($slider->link)) {{ $slider->link }} @else javascript:void(0) @endif"><img
                                                    src="{{ asset('assets/images/sliders/' . $slider->photo) }}"
                                                    title=""
                                                    alt=""></a>
                                        </li>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif


            <!-- End-toggar-slideshow -->
            <!-- toggar-banners -->

            <div class="banner">
                <div class="col-md-offset-3 col-md-9 col-xs-12 module mt5">
                    <div class="banner-mid-1">
                        <ul>
                            <li class="col-md-4"><img class="img-responsive"
                                    src="{{ asset('assets/new') }}/frontend/themes/new_theme/images/business_size/English-Big-business.png"
                                    alt=""></li>

                            <li class="col-md-4">
                                <a class="toggarVideo" href="java:void(0)">
                                    <img class="play"
                                        src="{{ asset('assets/new') }}/frontend/themes/new_theme/images/play.png">
                                    <img class="img-responsive youtube"
                                        src="{{ asset('assets/new') }}/uploads/mqdefault.jpg" alt=""></a>
                            </li>


                            <li class="col-md-4"><img class="img-responsive"
                                    src="{{ asset('assets/new') }}/frontend/themes/new_theme/images/business_size/English-Small-business.png"
                                    alt=""></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- End-toggar-banners -->


        </div>
    </div>
</div>
<!-- End-slider -->
