@extends('layouts.new.layout')

@section('content')
    <link rel="stylesheet" href="{{ asset('assets/new') }}/frontend/themes/new_theme/css/YouTubePopUp.css"
        rel="stylesheet" type="text/css" />
    @include('new.home.slider')
    @include('new.home.featured')
    @include('new.home.top_products')


    <!-- map-services  -->
    <div class="map-services">
        <div class="container">
            <div class="row">
                <div class="module cus-style-supper-cate">
                    <!--map-->
                    <div class="front-map col-md-6">
                        <!--header-->
                        <div class="header">
                            <h3 class="modtitle">
                                <span class="icon-color" id="top-title">
                                    <i class="fa fa-globe"></i></span>
                                <strong class="line-color"></strong>
                            </h3>
                        </div>
                        <!--End-header-->
                        <div class="v-map-widget">


                            <div id="world_map_mahmoud" class="world_map_home_widget">

                            </div>
                        </div>
                    </div>
                    <!--End-map-->
                    <!--country-->
                    <div class="front-country col-md-6">
                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs tabs-level2" role="tablist">
                            <li role="presentation" class="active" id="top_suppliers">
                                <a href="#home" aria-controls="home" role="tab" data-toggle="tab"></a>
                            </li>
                            <li role="presentation" id="top_products">
                                <a href="#profile" aria-controls="profile" role="tab" data-toggle="tab"></a>
                            </li>
                        </ul>
                        <!-- Tab panes -->
                        <div class="tab-content">
                            <div role="tabpanel" class="tab-pane active" id="home">
                                <div class="front-country">
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a href="en/product/suppliers1746.html?country_id=228&amp;country=Egypt">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452765764_755710.png"
                                                class="country_icon" id="" alt="" title="Egypt"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Egypt
                                        </a>

                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a href="en/product/supplierscb44.html?country_id=98&amp;country=Italy">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452777672_301430.png"
                                                class="country_icon" id="" alt="" title="Italy"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Italy
                                        </a>

                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a href="en/product/suppliers1390.html?country_id=215&amp;country=United+States">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452767128_129616.png"
                                                class="country_icon" id="" alt="" title="United States"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">United
                                            States
                                        </a>

                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a href="en/product/suppliers90bd.html?country_id=69&amp;country=France">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452778789_777510.png"
                                                class="country_icon" id="" alt="" title="France"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">France
                                        </a>

                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a href="en/product/suppliersa52a.html?country_id=207&amp;country=Turkey">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452767876_987812.png"
                                                class="country_icon" id="" alt="" title="Turkey"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Turkey
                                        </a>

                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a href="en/product/suppliers6e93.html?country_id=214&amp;country=United+Kingdom">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452767571_738229.png"
                                                class="country_icon" id="" alt="" title="United Kingdom"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">United
                                            Kingdom
                                        </a>

                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a href="en/product/suppliers640d.html?country_id=187&amp;country=Spain">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452768953_381120.png"
                                                class="country_icon" id="" alt="" title="Spain"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Spain
                                        </a>

                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a href="en/product/suppliers4830.html?country_id=75&amp;country=Germany">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452778415_114330.png"
                                                class="country_icon" id="" alt="" title="Germany"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Germany
                                        </a>

                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a href="en/product/suppliers9de8.html?country_id=169&amp;country=Russia">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452769836_127173.png"
                                                class="country_icon" id="" alt="" title="Russia"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Russia
                                        </a>

                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a href="en/product/suppliers20ed.html?country_id=92&amp;country=India">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452777808_457687.png"
                                                class="country_icon" id="" alt="" title="India"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">India
                                        </a>

                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a href="en/product/suppliersa5f5.html?country_id=196&amp;country=Switzerland">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452768143_726826.png"
                                                class="country_icon" id="" alt="" title="Switzerland"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Switzerland
                                        </a>

                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a href="en/product/suppliers89f0.html?country_id=198&amp;country=Taiwan">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452768094_741378.png"
                                                class="country_icon" id="" alt="" title="Taiwan"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Taiwan
                                        </a>

                                    </div>
                                </div>
                            </div>
                            <div role="tabpanel" class="tab-pane" id="profile">
                                <!--country-->
                                <div class="front-country">
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a
                                            href="en/product/searche3cb.html?ProductSearch%5Bsearch_type%5D=Products&amp;allCountryVals=42">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1453025967_447531.png"
                                                class="country_icon" id="" alt="" title="China"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">China
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a
                                            href="en/product/search5eb5.html?ProductSearch%5Bsearch_type%5D=Products&amp;allCountryVals=228">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452765764_755710.png"
                                                class="country_icon" id="" alt="" title="Egypt"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Egypt
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a
                                            href="en/product/searche83c.html?ProductSearch%5Bsearch_type%5D=Products&amp;allCountryVals=93">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452777865_605386.png"
                                                class="country_icon" id="" alt="" title="Indonesia"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Indonesia
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a
                                            href="en/product/searchb658.html?ProductSearch%5Bsearch_type%5D=Products&amp;allCountryVals=215">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452767128_129616.png"
                                                class="country_icon" id="" alt="" title="United States"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">United
                                            States
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a
                                            href="en/product/searchc0ef.html?ProductSearch%5Bsearch_type%5D=Products&amp;allCountryVals=92">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452777808_457687.png"
                                                class="country_icon" id="" alt="" title="India"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">India
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a
                                            href="en/product/search4dfb.html?ProductSearch%5Bsearch_type%5D=Products&amp;allCountryVals=198">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452768094_741378.png"
                                                class="country_icon" id="" alt="" title="Taiwan"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Taiwan
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a
                                            href="en/product/search626f.html?ProductSearch%5Bsearch_type%5D=Products&amp;allCountryVals=207">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452767876_987812.png"
                                                class="country_icon" id="" alt="" title="Turkey"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Turkey
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a
                                            href="en/product/search8877.html?ProductSearch%5Bsearch_type%5D=Products&amp;allCountryVals=75">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452778415_114330.png"
                                                class="country_icon" id="" alt="" title="Germany"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Germany
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a
                                            href="en/product/search27a0.html?ProductSearch%5Bsearch_type%5D=Products&amp;allCountryVals=214">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452767571_738229.png"
                                                class="country_icon" id="" alt="" title="United Kingdom"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">United
                                            Kingdom
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a
                                            href="en/product/searche9bc.html?ProductSearch%5Bsearch_type%5D=Products&amp;allCountryVals=143">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452776239_989412.png"
                                                class="country_icon" id="" alt="" title="Netherlands"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Netherlands
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a
                                            href="en/product/searchffd7.html?ProductSearch%5Bsearch_type%5D=Products&amp;allCountryVals=94">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452777735_881195.png"
                                                class="country_icon" id="" alt="" title="Iran"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Iran
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-6">
                                        <a
                                            href="en/product/search7051.html?ProductSearch%5Bsearch_type%5D=Products&amp;allCountryVals=212">
                                            <script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
                                                                                        data-cf-settings="19b82cd054f24beb258b8377-|49"></script><img
                                                src="{{ asset('assets/new') }}/uploads/original_images/1452767746_902209.png"
                                                class="country_icon" id="" alt="" title="Ukraine"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/new') }}/frontend/themes/new_theme/images/defult.png';">Ukraine
                                        </a>
                                    </div>
                                </div>
                                <!--country-->
                            </div>
                        </div>
                        <!--country-->
                    </div>
                </div>
            </div>
        </div>
        @include('new.home.new_arrivals')
        <script src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/c3js/d3.v3.min.js" charset="utf-8"
                type="19b82cd054f24beb258b8377-text/javascript"></script>
        <script src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/c3js/c3.min.js"
                type="19b82cd054f24beb258b8377-text/javascript"></script>



        <script type="19b82cd054f24beb258b8377-text/javascript">
            $(document).ready(function() {
                /********* Social Share overlay Start  *********/
                'use strict';

                vectorMapWidget();
            });

            function vectorMapWidget() {
                'use strict';

                var $mapBackgroundColor = '#fff';
                var $mapRegionStyle = "#59c1ff";
                var $mapRegionStyleHover = '#58595B';
                var $mapMarkerColor = "#59c1ff";
                var $mapStrokeColor = "#59c1ff";
                $('#world_map_mahmoud').vectorMap({
                    map: 'world_mill_en',
                    normalizeFunction: 'polynomial',
                    backgroundColor: $mapBackgroundColor,
                    regionStyle: {
                        initial: {
                            fill: $mapRegionStyle
                        },
                        hover: {
                            fill: $mapRegionStyleHover
                        }
                    },
                    markerStyle: {
                        initial: {
                            fill: $mapMarkerColor,
                            //stroke: $mapStrokeColor
                        }
                    },
                    markers: [

                        ['Afghanistan', 33.93911, 67.709953, 17], {
                            latLng: [33.93911, 67.709953],
                            name: 'Afghanistan',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Albania', 41.153332, 20.168331, 102], {
                            latLng: [41.153332, 20.168331],
                            name: 'Albania',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Algeria', 28.033886, 1.659626, 159], {
                            latLng: [28.033886, 1.659626],
                            name: 'Algeria',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['American Samoa', -14.278975, -170.698255, 15], {
                            latLng: [-14.278975, -170.698255],
                            name: 'American Samoa',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Andorra', 42.506285, 1.521801, 33], {
                            latLng: [42.506285, 1.521801],
                            name: 'Andorra',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Angola', -11.202692, 17.873887, 12], {
                            latLng: [-11.202692, 17.873887],
                            name: 'Angola',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Anguilla', 18.220554, -63.068615, 2], {
                            latLng: [18.220554, -63.068615],
                            name: 'Anguilla',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Argentina', -38.416097, -63.616672, 26], {
                            latLng: [-38.416097, -63.616672],
                            name: 'Argentina',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Aruba', 12.52111, -69.968338, 16], {
                            latLng: [12.52111, -69.968338],
                            name: 'Aruba',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Australia', -25.274398, 133.775136, 295], {
                            latLng: [-25.274398, 133.775136],
                            name: 'Australia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Austria', 47.516231, 14.550072, 758], {
                            latLng: [47.516231, 14.550072],
                            name: 'Austria',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Azerbaijan', 40.143105, 47.576927, 5], {
                            latLng: [40.143105, 47.576927],
                            name: 'Azerbaijan',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Bahrain', 26.0667, 50.5577, 13], {
                            latLng: [26.0667, 50.5577],
                            name: 'Bahrain',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Bangladesh', 23.684994, 90.356331, 41], {
                            latLng: [23.684994, 90.356331],
                            name: 'Bangladesh',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Belarus', 53.709807, 27.953389, 8], {
                            latLng: [53.709807, 27.953389],
                            name: 'Belarus',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Belgium', 50.503887, 4.469936, 65], {
                            latLng: [50.503887, 4.469936],
                            name: 'Belgium',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Benin', 9.30769, 2.315834, 8], {
                            latLng: [9.30769, 2.315834],
                            name: 'Benin',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Bolivia', -16.290154, -63.588653, 3], {
                            latLng: [-16.290154, -63.588653],
                            name: 'Bolivia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Bosnia', 43.915886, 17.679076, 1], {
                            latLng: [43.915886, 17.679076],
                            name: 'Bosnia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Brazil', -14.235004, -51.92528, 94], {
                            latLng: [-14.235004, -51.92528],
                            name: 'Brazil',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['British Indian Ocean Territory', -7.312127, 72.422864, 3], {
                            latLng: [-7.312127, 72.422864],
                            name: 'British Indian Ocean Territory',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Bulgaria', 42.733883, 25.48583, 145], {
                            latLng: [42.733883, 25.48583],
                            name: 'Bulgaria',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Burkina Faso', 12.581495, -1.625668, 2], {
                            latLng: [12.581495, -1.625668],
                            name: 'Burkina Faso',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Cambodia', 12.565679, 104.990963, 1], {
                            latLng: [12.565679, 104.990963],
                            name: 'Cambodia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Cameroon', 7.369722, 12.354722, 87], {
                            latLng: [7.369722, 12.354722],
                            name: 'Cameroon',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Canada', 56.130366, -106.346771, 128], {
                            latLng: [56.130366, -106.346771],
                            name: 'Canada',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Cape Verde', 15.161064, -23.606616, 1], {
                            latLng: [15.161064, -23.606616],
                            name: 'Cape Verde',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Central African Republic', 7.297158, 20.895781, 2], {
                            latLng: [7.297158, 20.895781],
                            name: 'Central African Republic',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Chile', -35.675147, -71.542969, 2], {
                            latLng: [-35.675147, -71.542969],
                            name: 'Chile',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['China', 35.86166, 104.195397, 1968], {
                            latLng: [35.86166, 104.195397],
                            name: 'China',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Christmas Island', -10.436667, 105.688942, 2], {
                            latLng: [-10.436667, 105.688942],
                            name: 'Christmas Island',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Colombia', 4.570868, -74.297333, 4], {
                            latLng: [4.570868, -74.297333],
                            name: 'Colombia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Croatia', 45.1, 15.2, 11], {
                            latLng: [45.1, 15.2],
                            name: 'Croatia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Cyprus', 35.126413, 33.429859, 20], {
                            latLng: [35.126413, 33.429859],
                            name: 'Cyprus',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Czech Republic', 50.050907, 15.439893, 7], {
                            latLng: [50.050907, 15.439893],
                            name: 'Czech Republic',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Denmark', 56.26392, 9.501785, 29], {
                            latLng: [56.26392, 9.501785],
                            name: 'Denmark',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Dominican Republic', 18.916070, -70.188111, 2], {
                            latLng: [18.916070, -70.188111],
                            name: 'Dominican Republic',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Ecuador', -1.831239, -78.183406, 2], {
                            latLng: [-1.831239, -78.183406],
                            name: 'Ecuador',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Eritrea', 15.179384, 39.782334, 3], {
                            latLng: [15.179384, 39.782334],
                            name: 'Eritrea',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Estonia', 58.595272, 25.013607, 5], {
                            latLng: [58.595272, 25.013607],
                            name: 'Estonia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Ethiopia', 9.145, 40.489673, 11], {
                            latLng: [9.145, 40.489673],
                            name: 'Ethiopia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Finland', 61.92411, 25.748151, 9], {
                            latLng: [61.92411, 25.748151],
                            name: 'Finland',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['France', 46.227638, 2.213749, 3074], {
                            latLng: [46.227638, 2.213749],
                            name: 'France',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Georgia', 32.1656221, -82.9000751, 11], {
                            latLng: [32.1656221, -82.9000751],
                            name: 'Georgia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Germany', 51.165691, 10.451526, 2320], {
                            latLng: [51.165691, 10.451526],
                            name: 'Germany',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Ghana', 7.946527, -1.023194, 33], {
                            latLng: [7.946527, -1.023194],
                            name: 'Ghana',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Greece', 39.074208, 21.824312, 317], {
                            latLng: [39.074208, 21.824312],
                            name: 'Greece',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Guinea', 9.945587, -9.696645, 2], {
                            latLng: [9.945587, -9.696645],
                            name: 'Guinea',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Guinea-bissau', 11.803749, -15.180413, 2], {
                            latLng: [11.803749, -15.180413],
                            name: 'Guinea-bissau',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Guyana', 4.860416, -58.93018, 2], {
                            latLng: [4.860416, -58.93018],
                            name: 'Guyana',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Honduras', 15.199999, -86.241905, 3], {
                            latLng: [15.199999, -86.241905],
                            name: 'Honduras',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Hong Kong', 22.432351, 114.104480, 521], {
                            latLng: [22.432351, 114.104480],
                            name: 'Hong Kong',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Hungary', 47.162494, 19.503304, 65], {
                            latLng: [47.162494, 19.503304],
                            name: 'Hungary',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Iceland', 64.963051, -19.020835, 5], {
                            latLng: [64.963051, -19.020835],
                            name: 'Iceland',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['India', 20.593684, 78.96288, 1914], {
                            latLng: [20.593684, 78.96288],
                            name: 'India',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Indonesia', -0.789275, 113.921327, 220], {
                            latLng: [-0.789275, 113.921327],
                            name: 'Indonesia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Iran', 32.427908, 53.688046, 110], {
                            latLng: [32.427908, 53.688046],
                            name: 'Iran',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Iraq', 33.223191, 43.679291, 20], {
                            latLng: [33.223191, 43.679291],
                            name: 'Iraq',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Ireland', 53.1423672, -7.6920536, 3], {
                            latLng: [53.1423672, -7.6920536],
                            name: 'Ireland',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Israel', 31.046051, 34.851612, 42], {
                            latLng: [31.046051, 34.851612],
                            name: 'Israel',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Italy', 41.87194, 12.56738, 4126], {
                            latLng: [41.87194, 12.56738],
                            name: 'Italy',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Jamaica', 18.109581, -77.297508, 1], {
                            latLng: [18.109581, -77.297508],
                            name: 'Jamaica',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Japan', 36.204824, 138.252924, 211], {
                            latLng: [36.204824, 138.252924],
                            name: 'Japan',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Jordan', 30.585164, 36.238414, 63], {
                            latLng: [30.585164, 36.238414],
                            name: 'Jordan',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Kazakhstan', 48.019573, 66.923684, 11], {
                            latLng: [48.019573, 66.923684],
                            name: 'Kazakhstan',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Kenya', -0.023559, 37.906193, 18], {
                            latLng: [-0.023559, 37.906193],
                            name: 'Kenya',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['South Korea', 36.575915, 127.985178, 39], {
                            latLng: [36.575915, 127.985178],
                            name: 'South Korea',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Kuwait', 29.31166, 47.481766, 59], {
                            latLng: [29.31166, 47.481766],
                            name: 'Kuwait',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Kyrgyzstan', 41.20438, 74.766098, 5], {
                            latLng: [41.20438, 74.766098],
                            name: 'Kyrgyzstan',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Latvia', 56.879635, 24.603189, 10], {
                            latLng: [56.879635, 24.603189],
                            name: 'Latvia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Lebanon', 33.854721, 35.862285, 30], {
                            latLng: [33.854721, 35.862285],
                            name: 'Lebanon',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Lesotho', -29.609988, 28.233608, 1], {
                            latLng: [-29.609988, 28.233608],
                            name: 'Lesotho',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Liberia', 6.428055, -9.429499, 9], {
                            latLng: [6.428055, -9.429499],
                            name: 'Liberia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Libya', 26.3351, 17.228331, 33], {
                            latLng: [26.3351, 17.228331],
                            name: 'Libya',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Lithuania', 55.169438, 23.881275, 15], {
                            latLng: [55.169438, 23.881275],
                            name: 'Lithuania',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Luxembourg', 49.815273, 6.129583, 1], {
                            latLng: [49.815273, 6.129583],
                            name: 'Luxembourg',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Macedonia', 41.608635, 21.745275, 3], {
                            latLng: [41.608635, 21.745275],
                            name: 'Macedonia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Madagascar', -18.766947, 46.869107, 2], {
                            latLng: [-18.766947, 46.869107],
                            name: 'Madagascar',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Malawi', -13.254308, 34.301525, 2], {
                            latLng: [-13.254308, 34.301525],
                            name: 'Malawi',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Malaysia', 4.210484, 101.975766, 65], {
                            latLng: [4.210484, 101.975766],
                            name: 'Malaysia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Maldives', 1.9772276, 73.536101, 3], {
                            latLng: [1.9772276, 73.536101],
                            name: 'Maldives',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Mali', 17.570692, -3.996166, 9], {
                            latLng: [17.570692, -3.996166],
                            name: 'Mali',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Malta', 35.937496, 14.375416, 5], {
                            latLng: [35.937496, 14.375416],
                            name: 'Malta',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Mauritania', 21.00789, -10.940835, 4], {
                            latLng: [21.00789, -10.940835],
                            name: 'Mauritania',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Mexico', 23.634501, -102.552784, 15], {
                            latLng: [23.634501, -102.552784],
                            name: 'Mexico',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Moldova', 47.411631, 28.369885, 4], {
                            latLng: [47.411631, 28.369885],
                            name: 'Moldova',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Morocco', 31.791702, -7.09262, 161], {
                            latLng: [31.791702, -7.09262],
                            name: 'Morocco',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Mozambique', -18.665695, 35.529562, 1], {
                            latLng: [-18.665695, 35.529562],
                            name: 'Mozambique',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Myanmar', 21.916221, 95.955974, 1], {
                            latLng: [21.916221, 95.955974],
                            name: 'Myanmar',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Namibia', -22.95764, 18.49041, 1], {
                            latLng: [-22.95764, 18.49041],
                            name: 'Namibia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Netherlands', 52.132633, 5.291266, 86], {
                            latLng: [52.132633, 5.291266],
                            name: 'Netherlands',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['New Zealand', -41.749171, 172.491812, 6], {
                            latLng: [-41.749171, 172.491812],
                            name: 'New Zealand',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Niger', 17.607789, 8.081666, 1], {
                            latLng: [17.607789, 8.081666],
                            name: 'Niger',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Nigeria', 9.081999, 8.675277, 63], {
                            latLng: [9.081999, 8.675277],
                            name: 'Nigeria',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Norway', 60.472024, 8.468946, 5], {
                            latLng: [60.472024, 8.468946],
                            name: 'Norway',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Oman', 21.4735329, 55.975413, 28], {
                            latLng: [21.4735329, 55.975413],
                            name: 'Oman',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Pakistan', 30.375321, 69.345116, 152], {
                            latLng: [30.375321, 69.345116],
                            name: 'Pakistan',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Paraguay', -23.442503, -58.443832, 1], {
                            latLng: [-23.442503, -58.443832],
                            name: 'Paraguay',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Peru', -9.189967, -75.015152, 6], {
                            latLng: [-9.189967, -75.015152],
                            name: 'Peru',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Philippines', 12.879721, 121.774017, 15], {
                            latLng: [12.879721, 121.774017],
                            name: 'Philippines',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Poland', 51.919438, 19.145136, 219], {
                            latLng: [51.919438, 19.145136],
                            name: 'Poland',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Portugal', 39.399872, -8.224454, 78], {
                            latLng: [39.399872, -8.224454],
                            name: 'Portugal',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Qatar', 25.354826, 51.183884, 24], {
                            latLng: [25.354826, 51.183884],
                            name: 'Qatar',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Reunion', -21.115141, 55.536384, 2], {
                            latLng: [-21.115141, 55.536384],
                            name: 'Reunion',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Romania', 45.943161, 24.96676, 119], {
                            latLng: [45.943161, 24.96676],
                            name: 'Romania',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Serbia', 44.016521, 21.005859, 7], {
                            latLng: [44.016521, 21.005859],
                            name: 'Serbia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Russia', 61.52401, 105.318756, 1638], {
                            latLng: [61.52401, 105.318756],
                            name: 'Russia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Samoa', -13.759029, -172.104629, 2], {
                            latLng: [-13.759029, -172.104629],
                            name: 'Samoa',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Saudi Arabia', 25.218335, 45.122083, 390], {
                            latLng: [25.218335, 45.122083],
                            name: 'Saudi Arabia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Senegal', 14.497401, -14.452362, 8], {
                            latLng: [14.497401, -14.452362],
                            name: 'Senegal',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Seychelles', -4.679574, 55.491977, 2], {
                            latLng: [-4.679574, 55.491977],
                            name: 'Seychelles',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Sierra Leone', 8.638188, -11.788024, 4], {
                            latLng: [8.638188, -11.788024],
                            name: 'Sierra Leone',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Singapore', 1.352083, 103.819836, 308], {
                            latLng: [1.352083, 103.819836],
                            name: 'Singapore',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Slovakia', 48.669026, 19.699024, 35], {
                            latLng: [48.669026, 19.699024],
                            name: 'Slovakia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Slovenia', 46.151241, 14.995463, 13], {
                            latLng: [46.151241, 14.995463],
                            name: 'Slovenia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['South Africa', -29.413020, 22.720857, 33], {
                            latLng: [-29.413020, 22.720857],
                            name: 'South Africa',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Spain', 40.463667, -3.74922, 2295], {
                            latLng: [40.463667, -3.74922],
                            name: 'Spain',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Sri Lanka', 8.154124, 80.762114, 10], {
                            latLng: [8.154124, 80.762114],
                            name: 'Sri Lanka',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Sudan', 12.862807, 30.217636, 32], {
                            latLng: [12.862807, 30.217636],
                            name: 'Sudan',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Sweden', 60.128161, 18.643501, 426], {
                            latLng: [60.128161, 18.643501],
                            name: 'Sweden',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Switzerland', 46.818188, 8.227512, 973], {
                            latLng: [46.818188, 8.227512],
                            name: 'Switzerland',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Syrian Arab Republic', 35.091504, 38.955465, 23], {
                            latLng: [35.091504, 38.955465],
                            name: 'Syrian Arab Republic',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Taiwan', 23.69781, 120.960515, 1039], {
                            latLng: [23.69781, 120.960515],
                            name: 'Taiwan',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Tanzania', -6.369028, 34.888822, 10], {
                            latLng: [-6.369028, 34.888822],
                            name: 'Tanzania',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Thailand', 15.870032, 100.992541, 72], {
                            latLng: [15.870032, 100.992541],
                            name: 'Thailand',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Togo', 8.619543, 0.824782, 10], {
                            latLng: [8.619543, 0.824782],
                            name: 'Togo',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Trinidad and Tobago', 10.785507, -61.230992, 2], {
                            latLng: [10.785507, -61.230992],
                            name: 'Trinidad and Tobago',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Tunisia', 33.886917, 9.537499, 34], {
                            latLng: [33.886917, 9.537499],
                            name: 'Tunisia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Turkey', 38.963745, 35.243322, 3315], {
                            latLng: [38.963745, 35.243322],
                            name: 'Turkey',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Turkmenistan', 38.969719, 59.556278, 2], {
                            latLng: [38.969719, 59.556278],
                            name: 'Turkmenistan',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Turks and Caicaos Islands', 21.730918, -71.804630, 2], {
                            latLng: [21.730918, -71.804630],
                            name: 'Turks and Caicaos Islands',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Uganda', 1.373333, 32.290275, 4], {
                            latLng: [1.373333, 32.290275],
                            name: 'Uganda',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Ukraine', 48.379433, 31.16558, 328], {
                            latLng: [48.379433, 31.16558],
                            name: 'Ukraine',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['United Arab Emirates', 23.742086, 53.793212, 981], {
                            latLng: [23.742086, 53.793212],
                            name: 'United Arab Emirates',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['United Kingdom', 56.180461, -3.705217, 2982], {
                            latLng: [56.180461, -3.705217],
                            name: 'United Kingdom',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['United States', 39.262274, -96.009199, 3819], {
                            latLng: [39.262274, -96.009199],
                            name: 'United States',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Uzbekistan', 41.377491, 64.585262, 5], {
                            latLng: [41.377491, 64.585262],
                            name: 'Uzbekistan',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Vatican City State', 41.903417, 12.453327, 5], {
                            latLng: [41.903417, 12.453327],
                            name: 'Vatican City State',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Vietnam', 14.058324, 108.277199, 89], {
                            latLng: [14.058324, 108.277199],
                            name: 'Vietnam',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Virgin Islands (British)', 18.442141, -64.643810, 1], {
                            latLng: [18.442141, -64.643810],
                            name: 'Virgin Islands (British)',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Yemen', 15.552727, 48.516388, 21], {
                            latLng: [15.552727, 48.516388],
                            name: 'Yemen',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Zambia', -13.133897, 27.849332, 1], {
                            latLng: [-13.133897, 27.849332],
                            name: 'Zambia',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Zimbabwe', -19.015438, 29.154857, 1], {
                            latLng: [-19.015438, 29.154857],
                            name: 'Zimbabwe',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                        ['Egypt', 26.820553, 30.802498, 9777], {
                            latLng: [26.820553, 30.802498],
                            name: 'Egypt',
                            style: {
                                fill: '#F88E43'
                            }
                        },
                    ]
                });


            }

        </script>
    </div>
@endsection
