<!-- footer  -->
<div class="footer-container">
    <!-- footer-top -->
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="module social_block col-md-4 col-sm-12 col-xs-12">
                    <ul class="social-block ">
                        <li class="rss"><a class="_blank" href="java:void(0)"><i
                                    class="fa fa-facebook"></i></a></li>
                        <li class="twitter"><a class="_blank" href="java:void(0)"><i
                                    class="fa fa-twitter"></i></a></li>
                        <li class="youtube"><a class="_blank" href="java:void(0)"><i
                                    class="fa fa-youtube"></i></a></li>
                        <li class="instagram"><a class="_blank" href="java:void(0)"><i
                                    class="fa fa-instagram"></i></a></li>
                        <li class="google_plus"><a class="_blank" href="java:void(0)"><i
                                    class="fa  fa-google-plus"></i></a></li>
                        <li class="linkedin"><a class="_blank" href="java:void(0)"><i
                                    class="fa fa-linkedin"></i></a></li>
                    </ul>
                </div>
                <div class="module news-letter">
                    <div class="newsletter">
                        <div class="title-block">

                        </div>
                        <div class="block_content">
                            <form id="signup" action="" method="post" role="form">
                                <input type="hidden" name="_csrf"
                                    value="MGQ3TzUzVEheJngLQEptOQYychtNcAQqRTZHKQ0HFQFWVkQ9XwdgGA==">
                                <div class="form-group required send-mail">
                                    <div class="input-box">
                                        <div class="form-group field-newsletter-email required">
                                            <input type="text" id="newsletter-email" class="form-control"
                                                name="Newsletter[email]">
                                            <p class="help-block help-block-error"></p>
                                        </div>
                                    </div>
                                    <div class="subcribe">
                                        <button type="submit"
                                            class="btn btn-default btn-lg"></button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End-footer-top -->

    <!-- footer-navbar center -->
    <div class="footer-navbar ">
        <div class="container content">
            <div class="row">
                <div class="col-md-3 col-sm-6 col-xs-12 collapsed-block footer-links box-footer">
                    <div class="module clearfix">
                        <div class="modcontent">
                            <div class="content-block-footer">
                                <div class="footer-logo">
                                    <img src="{{ asset('assets/images/' . $gs->logo) }}" alt="">
                                </div>
                                <p>
                                    @php
                                        $fieldName = $lang == 'en' ? 'footer' : "footer_$lang";
                                    @endphp
                                    {!! $gs->$fieldName !!}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3 box-account box-footer recent-post-widget">
                    <div class="module clearfix">
                        <h3 class="modtitle"> {{ $langg->lang24 }}</h3>
                        <div class="modcontent">
                            <ul class="post-list">
                                @foreach (App\Models\Blog::orderBy('created_at', 'desc')->limit(3)->get()
    as $blog)
                                    <li>
                                        <div class="post">
                                            <div class="post-img">
                                                <img style="width: 73px; height: 59px;"
                                                    src="{{ asset('assets/images/blogs/' . $blog->photo) }}" alt="">
                                            </div>
                                            <div class="post-details">
                                                <a href="{{ route('front.blogshow', $blog->id) }}">
                                                    <h4 class="post-title">
                                                        @php
                                                            $blogTitle = $lang == 'en' ? $blog->title : $blog["title_$lang"];
                                                        @endphp
                                                        {{ mb_strlen($blogTitle, 'utf-8') > 45 ? mb_substr($blogTitle, 0, 45, 'utf-8') . ' ..' : $blogTitle }}
                                                    </h4>
                                                </a>
                                                <p class="date">
                                                    {{ date('M d - Y', strtotime($blog->created_at)) }}
                                                </p>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                            {{-- <ul class="menu">
                                <li><a   href="en/site/index.html"> Home</a></li>
                                <li><a  href="en/site/aboutus.html"> About Us</a></li>


                                <li><a href="en/site/pagee7a0.html?slug=Buyer-2" > Buyer</a></li>
                                <li><a href="en/site/pagecf0b.html?slug=Supplier-3" > Supplier</a></li>
                                <li><a href="en/site/page16b7.html?slug=Terms-of-Use-15" > Terms of Use</a></li>
                                <li><a href="en/site/pagea128.html?slug=Privacy-Policy-16" > Privacy Policy</a></li>
                                <li><a href="en/site/membershipsdd56.html?url=%2Fsite%2Fsignup">  Registration  </a></li>



                            </ul> --}}
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3 collapsed-block box-footer">
                    <div class="module clearfix">
                        <h3 class="modtitle"></h3>
                        <div class="modcontent">
                            <ul class="contact-address">
                                <li>
                                    <a style="
    display: block;
    margin-bottom: 10px;
" href="java:void(0)"><img style="
    width: 50%;
" src="https://moii.app/assets/images/google-play.svg"></a>
                                </li>
                                <li>
                                    <a style="
    display: block;
    margin-bottom: 10px;
" href="java:void(0)"><img style="
    width: 50%;
" src="https://moii.app/assets/images/app-store.svg"></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3 collapsed-block box-footer">
                    <div class="module clearfix">
                        <h3 class="modtitle">{{ $langg->lang20 }}</h3>
                        <div class="modcontent">
                            <ul class="contact-address">
                                {{-- <li><span class="fa fa-home"></span> Dubai Sheikh Zayed Road Financial Center Aspen Tower 2011</li> --}}
                                <li><span class="fa fa-home"></span>{{ $support->street }}</li>
                                <li><span class="fa fa-envelope"></span> {{ $langg->lang154 }}: <a
                                        href="mailto:{{ $support->street }}">{{ $support->email }}</a></li>
                                <li><span class="fa fa-phone">&nbsp;</span> {{ $langg->lang210 }}: <a
                                        href="tel:{{ $support->street }}">{{ $support->phone }}</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End-footer-navbar center -->
    </div>
    <!-- End-footer-navbar center-->

    <!-- footer-bottom -->
    <div class="footer-bottom-block ">
        <div class=" container">
            <div class="row">
                <div class="col-sm-8 copyright-text">
                    @php
                        $fieldName = $lang == 'en' ? 'copyright' : "copyright_$lang";
                    @endphp
                    {!! $gs->$fieldName !!}
                </div>
                <div class="col-sm-4"></div>
            </div>
        </div>
    </div>
    <!-- End-footer-bottom -->
</div>
<!-- End-footer -->
<div class="back-to-top"><i class="fa fa-angle-up"></i></div>



<!--Layout Script start -->
<script src="{{ asset('assets/new') }}/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script type="text/javascript"
src="{{ url('assets/new') }}/frontend/themes/new_theme/js/vectormap/jquery-1.11.mindabd.js?v=masa33642"></script>
<!--Vector map library start-->
<script
src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/vectormap/jquery-jvectormap-1.2.2.mindabd.js?v=masa33642"
type="19b82cd054f24beb258b8377-text/javascript"></script>
<script
src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/vectormap/jquery-jvectormap-world-mill-endabd.js?v=masa33642"
type="19b82cd054f24beb258b8377-text/javascript"></script>
<!--Vector map library end-->

<!-- demo Vector map script start-->
<script src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/vectormap/vectorMapdabd.js?v=masa33642"
type="19b82cd054f24beb258b8377-text/javascript"></script>
<!-- demo Vector map script start-->

<script type="19b82cd054f24beb258b8377-text/javascript"
src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/bootstrap.mindabd.js?v=masa33642"></script>
<script type="19b82cd054f24beb258b8377-text/javascript"
src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/libsdabd.js?v=masa33642"></script>
<script type="19b82cd054f24beb258b8377-text/javascript"
src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/commondabd.js?v=masa33642"></script>
<script type="19b82cd054f24beb258b8377-text/javascript"
src="{{ asset('assets/new') }}/frontend/themes/new_theme/javascript/so_deals/js/owl.carouseldabd.js?v=masa33642">
</script>
<script type="19b82cd054f24beb258b8377-text/javascript"
src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/so.customdabd.js?v=masa33642"></script>
<script type="19b82cd054f24beb258b8377-text/javascript"
src="{{ asset('assets/new') }}/frontend/themes/new_theme/javascript/so_megamenu/so_megamenudabd.js?v=masa33642">
</script>
<script type="19b82cd054f24beb258b8377-text/javascript"
src="{{ asset('assets/new') }}/frontend/themes/new_theme/javascript/jquery/accordiondabd.js?v=masa33642"></script>
<script type="19b82cd054f24beb258b8377-text/javascript"
src="{{ asset('assets/new') }}/frontend/themes/new_theme/javascript/shortcode/shortcodesdabd.js?v=masa33642">
</script>
<script type="19b82cd054f24beb258b8377-text/javascript"
src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/summernote/summernote.mindabd.js?v=masa33642"></script>

<script type="19b82cd054f24beb258b8377-text/javascript"
src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/YouTubePopUp.jquery.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $(".dropdown").hover(
            function() {
                $('.dropdown-menu', this).not('.in .dropdown-menu').stop(true, true).slideDown("fast");
                $(this).toggleClass('open');
            },
            function() {
                $('.dropdown-menu', this).not('.in .dropdown-menu').stop(true, true).slideUp("fast");
                $(this).toggleClass('open');
            }
        );
    });
</script>
<script type="text/javascript">
    // With JQuery
    //$("#ex2").slider({});
</script>
<script type="text/javascript">
    (function() {
        'use strict';
        var $ = jQuery;
        $.fn.extend({
            filterTable: function() {
                return this.each(function() {
                    $(this).on('keyup', function(e) {
                        $('.filterTable_no_results').remove();
                        var $this = $(this),
                            search = $this.val().toLowerCase(),
                            target = $this.attr('data-filters'),
                            $target = $(target),
                            $rows = $target.find('ul li');

                        if (search == '') {
                            $rows.show();
                        } else {
                            $rows.each(function() {
                                var $this = $(this);
                                $this.text().toLowerCase().indexOf(search) === -
                                    1 ? $this.hide() : $this.show();
                            })
                            if ($target.find('ul li:visible').size() === 0) {
                                var col_count = $target.find('li').first().find('td')
                                    .size();
                                var no_results = $(
                                    '<li class="filterTable_no_results"><td colspan="' +
                                    col_count + '">No results found</td></li>')
                                $target.find('ul').append(no_results);
                            }
                        }
                    });
                });
            }
        });
        $('[data-action="filter"]').filterTable();
    })(jQuery);

    $(function() {
        // attach table filter plugin to inputs
        $('[data-action="filter"]').filterTable();

        $('.container').on('click', '.panel-heading span.filter', function(e) {
            var $this = $(this),
                $panel = $this.parents('.panel');

            $panel.find('.panel-body').slideToggle();
            if ($this.css('display') != 'none') {
                $panel.find('.panel-body input').focus();
            }
        });
        $('[data-toggle="tooltip"]').tooltip();
    })
</script>

<script type="text/javascript"
src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/bootstrap-sliderdabd.js?v=masa33642"></script>
<script type="text/javascript"
src="{{ asset('assets/new') }}/frontend/themes/new_theme/javascript/jquery/jquery.elevateZoom-3.0.8.mindabd.js?v=masa33642">
</script>
<script type="text/javascript">
    $(document).ready(function() {

        var breadcrumbsMenu = $('ul.page-menu').html();
        $('.menu-breadcrumbs').html(breadcrumbsMenu);
        $('ul.page-menu').html("");
        // $('ul.page-menu').remove();

        $('.product-options li').click(function() {
            $(this).addClass(function() {
                if ($(this).hasClass("active")) return "";
                return "active";
            });

            $(this).siblings("li").removeClass("active");
            $(this).parent().find('.selected-option').html('<span class="label label-success">' + $(
                this).find('img').data('original-title') + '</span>');
        })

        //Call JQuery lightSlider Settings
        var thumbslider = $(".thumb-vertical-outer .thumb-vertical").lightSlider({
            item: 4,
            autoWidth: false,
            vertical: true,
            slideMargin: 0,
            verticalHeight: 420,
            pager: false,
            controls: false,
            prevHtml: '<i class="fa fa-angle-up"></i>',
            nextHtml: '<i class="fa fa-angle-down"></i>',
            responsive: [{
                    breakpoint: 1199,
                    settings: {
                        verticalHeight: 312,
                        item: 3,
                    }
                },
                {
                    breakpoint: 1024,
                    settings: {
                        verticalHeight: 500,
                        item: 4,
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        verticalHeight: 360,
                        item: 3,
                    }
                },
                {
                    breakpoint: 479,
                    settings: {
                        verticalHeight: 120,
                        item: 1,
                    }
                }
            ]
        });

        //Call JQuery lightSlider - Go to previous slide
        if (6 >= 4) {
            $('#thumb-slider-prev').click(function() {
                thumbslider.goToPrevSlide();
            });
            $('#thumb-slider-next').click(function() {
                thumbslider.goToNextSlide();
            });
        } else {
            $('#thumb-slider .slider-btn').hide();
        }


        $("#thumb-slider .owl2-item").each(function() {
            $(this).find("[data-index='0']").addClass('active');
        });

        /*$('.thumb-video').magnificPopup({
			type: 'iframe',
			iframe: {
				patterns: {
					youtube: {
				  index: 'youtube.com/', // String that detects type of video (in this case YouTube). Simply via url.indexOf(index).
				  id: 'v=', // String that splits URL in a two parts, second part should be %id%
				  src: '//www.youtube.com/embed/%id%?autoplay=1' // URL that will be set as a source for iframe.
				},
			}
		}
	});*/
    });
</script>
<link href="{{ asset('assets/new') }}/frontend/themes/new_theme/js/lightslider/lightsliderdabd.css?v=masa33642"
    type="text/css" rel="stylesheet" media="screen" />
<script type="text/javascript"
src="{{ asset('assets/new') }}/frontend/themes/new_theme/js/lightslider/lightsliderdabd.js?v=masa33642"></script>
<script type="text/javascript">
    $(function() {
        $("#autosearch-input").autocomplete({
            source: function(request, response) {
                var search_key = $("#autosearch-input").val();
                var keyword = search_key.trim();
                if (keyword != '') {
                    $.ajax({
                        url: '/product/autocomplete',
                        type: 'post',
                        data: {
                            searchname: keyword,
                            search_type: $("#search_type").val(),
                            _csrf: 'MGQ3TzUzVEheJngLQEptOQYychtNcAQqRTZHKQ0HFQFWVkQ9XwdgGA=='
                        },
                        success: function(data) {
                            $('#auto_div').html(data.search);
                            $("#auto_div").show();
                        }
                    });
                }


            },
        });
    });

    $(document).click(function(e) {
        var container = $("#auto_div");

        if (!container.is(e.target) // if the target of the click isn't the container...
            &&
            container.has(e.target).length === 0) // ... nor a descendant of the container
        {
            container.hide();
        }
    });
</script>
<script type="text/javascript">
    $('.next').click(function() {

        var nextId = $(this).parents('.tab-pane').next().attr("id");
        $('[href=#' + nextId + ']').tab('show');
        return false;
    })
    $('.back').click(function() {

        var prevId = $(this).parents('.tab-pane').prev().attr("id");
        $('[href=#' + prevId + ']').tab('show');
        return false;
    })


    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {

        //update progress
        var step = $(e.target).data('step');
        var percent = (parseInt(step) / 0) * 100;
        $('.progress-bar').css({
            width: percent + '%'
        });
        $('.progress-bar').text("Step " + step + " of 0");
        //e.relatedTarget // previous tab

    })
    $('.first').click(function() {
        $('#myWizard a:first').tab('show')
    })
</script>
<div id="modal3" class="fade modal" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4>Prohibited Content</h4>
                <p>Please refrain from including any of the following in your description:<br />
                    . Watermarked images<br />
                    . Phone numbers<br />
                    . Emails<br />
                    . Faxes<br />
                    . Websites or social media links<br />
                    . Personal messaging links<br />
                    Your product will not be approved if any of these details are included in the description.</p>

            </div>
            <div id="modalContent">

                <button type="button" data-dismiss="modal" aria-hidden="true">Close</button>

            </div>

        </div>
    </div>
</div>

<script src="{{ asset('assets/new') }}/a8efdc8d/yii.validation.js" type="19b82cd054f24beb258b8377-text/javascript">
</script>
<script src="{{ asset('assets/new') }}/a8efdc8d/yii.activeForm.js" type="19b82cd054f24beb258b8377-text/javascript">
</script>
<script src="{{ asset('assets/front/jquery-ui/jquery-ui.min.js') }}" type="text/javascript"></script>
{{-- <script type="text/javascript">
    jQuery(document).ready(function () {
jQuery('#signup').yiiActiveForm([{"id":"newsletter-email","name":"email","container":".field-newsletter-email","input":"#newsletter-email","error":".help-block.help-block-error","validate":function (attribute, value, messages, deferred, $form) {yii.validation.email(value, messages, {"pattern":/^[a-zA-Z0-9!#$%&'*+\/=?^_`{|}~-]+(?:\.[a-zA-Z0-9!#$%&'*+\/=?^_`{|}~-]+)*@(?:[a-zA-Z0-9](?:[a-zA-Z0-9-]*[a-zA-Z0-9])?\.)+[a-zA-Z0-9](?:[a-zA-Z0-9-]*[a-zA-Z0-9])?$/,"fullPattern":/^[^@]*<[a-zA-Z0-9!#$%&'*+\/=?^_`{|}~-]+(?:\.[a-zA-Z0-9!#$%&'*+\/=?^_`{|}~-]+)*@(?:[a-zA-Z0-9](?:[a-zA-Z0-9-]*[a-zA-Z0-9])?\.)+[a-zA-Z0-9](?:[a-zA-Z0-9-]*[a-zA-Z0-9])?>$/,"allowName":false,"message":"Email is not a valid email address.","enableIDN":false,"skipOnEmpty":1});yii.validation.required(value, messages, {"message":"Email cannot be blank."});}}], []);
});
</script> --}}
<script src="{{ asset('assets/new') }}/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
data-cf-settings="19b82cd054f24beb258b8377-|49" defer=""></script>
<script type="text/javascript">
    (function() {
        window['__CF$cv$params'] = {
            r: '6e58fe6f3e1a3a1d',
            m: '02XsmXGRndHwr1WBGW5AffRT_KVQoD8HSIjXUKjTNKs-1646212175-0-AbH5Nvb0f6lQA3aai4rkmSL3CLgurg1XUcPNWAdfPMicR/uxgUFVjucJlt2RFpYD6FjVW2GxbnOIxfSr8NfNDWR07fkxvSFdwOoqkwHUQV/Rkm6qgzk1wxu6SSapS1mrbw==',
            s: [0x0745c78394, 0xe2de1f46c2],
            u: '/cdn-cgi/challenge-platform/h/g'
        }
    })();
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $("#cart").on("click", function() {
            $(".shopping-cart").fadeToggle("fast");
        });
        // Coupon code toggle code
        $('#coupon-link').on('click', function() {
            $("#coupon-form,#check-coupon-form").toggle();
        });

        $(document).on("click", ".comment-log-reg-tabmenu .nav-item", function(e) {
            var self = $(this);
            e.preventDefault();
            var id = self.attr("nav-log-tab");
            $("#nav-tabContent .tab-pane").addClass("fade").removeClass("show active");
            //$("#nav-tabContent #"+id).removeClass("fade").addClass("show active");
        });

        $('#category_select').on('change', function() {
            var val = $(this).val();
            $('#category_id').val(val);
            $('#searchForm').attr('action', mainurl + '/category/' + $(this).val());
        });
        $(document).on("click", "#signup", function(e) {
            var self = $(this);
            e.preventDefault();
        });

    });
</script>




@yield('footer_script')
