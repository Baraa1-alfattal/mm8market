<!DOCTYPE html>
<html lang="en">
<head>


    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta http-equiv="Content-type" content="text/html; charset=utf-8">
    <meta content="" name="description"/>
    <meta content="" name="author"/>
    <link rel="icon"  type="image/x-icon" href="https://sub.tas-jeel.com/assets/logo.png"/>
    <title>Kshkat UAE</title>
    @if(app()->getLocale()=="en")
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous">
    @else
        <style>
            #formVendorRegister,.d-right{
                direction: rtl;
            }
            .d-left{
                direction: ltr;
            }
            .input-group>.input-group-prepend>.input-group-text{
                border-top-right-radius: 0;
                border-bottom-right-radius: 0;
                border-top-left-radius: .25rem !important;
                border-bottom-left-radius: .25rem !important;
            }
        </style>
        <link rel="stylesheet" href="https://cdn.rtlcss.com/bootstrap/v4.5.3/css/bootstrap.min.css" integrity="sha384-JvExCACAZcHNJEc7156QaHXTnQL3hQBixvj5RV5buE7vgnNEzzskDtx9NQ4p6BJe" crossorigin="anonymous" />
    @endif
<!-- toastr -->
    <link rel="stylesheet" type="text/css" href="https://sub.tas-jeel.com/assets/plugins/toastr/toastr.min.css">
    <link rel="stylesheet" type="text/css" href="https://sub.tas-jeel.com/assets/css/auth/style.css">
    @stack('styles')
</head>
<body>
<div class="content-logo">
    <a href="{{ url(app()->getLocale()) }}">
        <img src="https://sub.tas-jeel.com/assets/logo.png" style="width: 200px !important">
    </a>
</div>
<div class="main-content">
    <div class="box">
        @yield('content')
    </div>
</div>
<div class="page-footer">
    <div class="content">
        <div class="d-flex links font-12">
            <div>
                <a href="https://kshkat.com/en/term" target="_blank">
                    {{ __('s.Term & Conditions') }}</a>
            </div>
            <div>
                <a href="https://kshkat.com/en/policy" target="_blank">{{ __('s.Privacy policy') }}</a>
            </div>
            <div>
                <a href="https://kshkat.com/en/term" target="_blank">{{ __('s.ReturnAndRefund') }}</a>
            </div>
        </div>
        <div class="text-center font-12 copyright">
            Copyright © 2024 - Techno Code LLC<br> && Kshkat UAE All Rights Reserved.
        </div>
    </div>
</div>

<script src="https://sub.tas-jeel.com/assets/js/jquery.min.js" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- bootstrap -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Piv4xVNRyMGpqkS2by6br4gNJ7DXjqk09RmUpJ8jgGtD7zP9yug3goQfGII0yAns"
        crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js" integrity="sha512-37T7leoNS06R80c8Ulq7cdCDU5MNQBwlYoy1TX/WUsLFC2eYNqtKlV0QjH7r8JpG/S0GUMZwebnVFLPd6SU5yg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- toastr -->
<script src="https://sub.tas-jeel.com/assets/plugins/toastr/toastr.min.js" type="text/javascript"></script>


<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
<script type="text/javascript">
        $(document).ready(function () {
            $(document).on("click",".show-password",function (e) {
                var self = $(this);
                e.preventDefault();
                var input = self.parent().find(".form-control");
                var attr = input.attr("type");
                if(attr=="text"){
                    input.attr("type","password");
                    self.find("i").removeClass("fa-eye-slash").addClass("fa-eye");
                }else{
                    input.attr("type","text");
                    self.find("i").removeClass("fa-eye").addClass("fa-eye-slash");
                }
            });
        });
    </script>

@include('front.script')

@stack('scripts')
</body>
</html>