@extends('layouts.front')

@section('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.11/css/intlTelInput.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        .password-wrapper {
            position: relative;
        }

        .eye-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .eye-icon i {
            font-size: 18px;
            color: #aaa;
        }

        input[type="password"] {
            padding-right: 35px;
            /* Give space for the icon */
        }

        @media only screen and (max-width: 480px) {

            .sticky-bar {
                background-color: #f4ece5 !important;
            }
        }

        .d-row {
            display: block !important;
        }

        .google-btn {
            width: 100%;
            height: 48px;
            background-color: #4285f4;
            border-radius: 6px;
            box-shadow: 0 3px 4px 0 rgba(0, 0, 0, 0.25);
        }

        .google-icon-wrapper {
            position: absolute;
            margin-top: 1px;
            margin-left: 1px;
            width: 42px;
            height: 46px;
            border-radius: 5px 0px 0px 5px;
            background-color: #fff;
        }

        .google-icon {
            position: absolute;
            margin-top: 11px;
            margin-left: 11px;
            width: 22px;
            height: 24px;
        }

        .btn-text {
            text-align: center;
            padding-top: 10px;
            margin: 11px 11px 0 0;
            color: #fff;
            font-size: 15px;
            letter-spacing: 0.2px;
            /* font-family: "Roboto"; */
            font-weight: 500px;

        }

        .google-btn:hover {
            box-shadow: 0 0 6px #4285f4;
            cursor: pointer;
            -webkit-transform: translateY(-5px);
            transform: translateY(-5px);
            -webkit-transition: all 0.25s cubic-bezier(0.02, 0.01, 0.47, 1);
            transition: all 0.25s cubic-bezier(0.02, 0.01, 0.47, 1);
        }

        .google-btn:active {
            background: #1669f2;
        }
    </style>
@endsection

@section('content')
    <div class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    {{-- <ul class="pages">
                    <li>
                        <a href="{{ route('home') }}">
                            {{ $langg->lang17 }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('user-forgot') }}">
                            {{ $langg->lang190 }}
                        </a>
                    </li>
                </ul> --}}
                    @if (session('success'))
                        <div class="alert alert-info">{{ session('success') }}</div>
                    @endif
                    @if (session('errors'))
                        <div class="alert alert-danger">{{ session('errors') }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <section class="login-signup forgot-password m-5 p-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="login-area">
                        <div class="header-area forgot-passwor-area">
                            <h4 class="title mb-2">{{ trans('front.F111') }} </h4>
                            <p class="text mb-2">{{ trans('front.Please Write your Phone Number') }}</p>
                        </div>
                        <div class="login-form">
                            @include('includes.admin.form-login')
                            <form>
                                <div class="input-group mb-3 iti_center"
                                    style="margin: 10px; border:1px solid #ddd; border-radius: 8px; justify-content:space-between; flex-wrap: nowrap;">
                                    <input type="tel" class="form-control iti" id="customer_phone" name="customer_phone"
                                        required placeholder="{{ trans('front.F038') }} *" aria-label="Username"
                                        aria-describedby="basic-addon1">
                                </div>
                                <button type="button" id="send-verification" class="btn btn-primary"
                                    style="margin-left: 10px;background-color: rgba(35, 92, 100, 0.2) !important; border-radius:20px; color: black">
                                    Verify
                                </button>
                            </form>

                            <div id="otp-container"
                                style="margin-top: 10px; display: none; align-items: center; justify-content:space-between">
                                <label for="otp" style="display: block; margin-bottom: 5px;">Enter OTP</label>
                                <div class="otp-inputs" style="display: flex; gap: 5px;">
                                    <input type="number" class="otp-box" min="0" max="9" id="otp-1"
                                        style="width: 40px; text-align: center; padding-left: 0 !important; border: 1px solid #ddd" />
                                    <input type="number" class="otp-box" min="0" max="9" id="otp-2"
                                        style="width: 40px; text-align: center; padding-left: 0 !important; border: 1px solid #ddd" />
                                    <input type="number" class="otp-box" min="0" max="9" id="otp-3"
                                        style="width: 40px; text-align: center; padding-left: 0 !important; border: 1px solid #ddd" />
                                    <input type="number" class="otp-box" min="0" max="9" id="otp-4"
                                        style="width: 40px; text-align: center; padding-left: 0 !important; border: 1px solid #ddd" />
                                </div>
                                <button type="button" id="validate-otp" class="btn btn-success"
                                    style="margin-top: 10px; background-color: rgba(35, 92, 100, 0.2) !important; border-radius:20px; color: black">Validate</button>
                            </div>

                            <div id="change-password" style="display: none;" class="my-4">
                                <div class="login_wrap widget-taber-content p-30 background-white border-radius-5">
                                    <div class="padding_eight_all bg-white">
                                        <form>
                                            <div class="form-group">
                                                <div class="password-wrapper">
                                                    <input required type="password" id="password" name="password"
                                                        placeholder="{{ trans('front.F043') }}">
                                                    <span class="eye-icon" id="toggle-password"
                                                        onclick="togglePasswordVisibility('password')">
                                                        <i class="fa fa-eye"></i>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <div class="password-wrapper">
                                                    <input required type="password" id="password_confirmation"
                                                        name="password_confirmation"
                                                        placeholder="{{ trans('front.F049') }}">
                                                    <span class="eye-icon" id="toggle-password_confirmation"
                                                        onclick="togglePasswordConfirmationVisibility('password_confirmation')">
                                                        <i class="fa fa-eye"></i>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <button type="button" class="btn btn-success"
                                                    style="margin-top: 10px; background-color: rgba(35, 92, 100, 0.2) !important; border-radius:20px; color: black"
                                                    onclick="handleResetPassword(event)">
                                                    {{ __('front.reset password') }}
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="to-login-page m-4 text-center">
                            <a href="{{ route('user.login') }}">
                                {{ trans('front.F042') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.11/js/intlTelInput.min.js"></script>

    <script>
        // Handle OTP input navigation
        document.addEventListener("DOMContentLoaded", () => {
            const otpInputs = document.querySelectorAll(".otp-box");

            otpInputs.forEach((input, index) => {
                input.addEventListener("input", (event) => {
                    const currentInput = event.target;
                    const nextInput = otpInputs[index + 1];
                    const previousInput = otpInputs[index - 1];

                    // If a number is entered, move to the next input
                    if (currentInput.value.length === 1 && nextInput) {
                        nextInput.focus();
                    }

                    // If backspace is pressed and input is empty, move to the previous input
                    currentInput.addEventListener("keydown", (e) => {
                        if (e.key === "Backspace" && currentInput.value === "" &&
                            previousInput) {
                            previousInput.focus();
                        }
                    });
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const phoneInput = document.getElementById('customer_phone');
            const iti = window.intlTelInput(phoneInput, {
                initialCountry: 'ae',
                separateDialCode: true
            });
        });
    </script>

    <script>
        document.getElementById('send-verification').addEventListener('click', function() {
            const phoneInputElement = document.getElementById('customer_phone');
            const phoneInputValue = phoneInputElement.value.trim();
            if (!phoneInputValue) {
                toastr.error("Please enter a valid phone number.");
                return;
            }

            const iti = window.intlTelInputGlobals.getInstance(phoneInputElement);
            const countryCode = '+' + iti.getSelectedCountryData().dialCode;
            const mobile = phoneInputValue;

            checkIfMobileExists(mobile, countryCode);
        });

        document.getElementById('validate-otp').addEventListener('click', function() {
            const phoneInputElement = document.getElementById('customer_phone');
            const phoneInputValue = phoneInputElement.value.trim();
            const otpBoxes = document.querySelectorAll('.otp-box');
            const otpCode = Array.from(otpBoxes).map(box => box.value).join('');

            if (otpCode.length !== 4) {
                $('#otp-1').val('');
                $('#otp-2').val('');
                $('#otp-3').val('');
                $('#otp-4').val('');
                toastr.error("Please enter a valid 4-digit OTP.");
                return;
            }

            const iti = window.intlTelInputGlobals.getInstance(phoneInputElement);
            const countryCode = '+' + iti.getSelectedCountryData().dialCode;
            const mobile = phoneInputValue;

            fetch("{{ url('api/user/validateMobileNumber') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        mobile: countryCode + mobile,
                        otp_code: otpCode
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        toastr.success(data.message);
                        document.getElementById("otp-container").style.display = "none";

                        const sendVerification = document.getElementById("send-verification");
                        sendVerification.innerHTML =
                            '<img width="24" src="{{ asset('assets/front/imgs/theme/icons/true.jpg') }}" alt="Validated">';
                        sendVerification.disabled = true;

                        $('#change-password').show();
                    } else {
                        toastr.error(data.message);
                    }
                    $('#otp-1').val('');
                    $('#otp-2').val('');
                    $('#otp-3').val('');
                    $('#otp-4').val('');
                })
                .catch(error => {
                    console.error("Error:", error);
                    toastr.error("An error occurred. Please try again.");
                });
        });

        function checkIfMobileExists(mobile, countryCode) {
            fetch("{{ url('api/user/existMobile') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({
                        country_code: countryCode,
                        mobile: mobile,
                    }),
                })
                .then((response) => response.json())
                .then((data) => {
                    isValid = true;
                    if (data.status === true) {
                        // Mobile number does not exist, register the user
                        toastr.error("Error checking if mobile number exists:");
                    } else {
                        sendVerificationCode(mobile, countryCode);
                    }
                })
                .catch((error) => {
                    console.error("Error checking if mobile number exists:", error);
                    toastr.error("An error occurred while checking the mobile number.");
                });
        }

        function sendVerificationCode(mobile, countryCode) {
            fetch("{{ url('api/user/sendVerificationCode') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        country_code: countryCode,
                        mobile: mobile
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        toastr.success(data.message);
                        document.getElementById("otp-container").style.display = "flex";
                    } else {
                        toastr.error(data.message);
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    toastr.error("An error occurred. Please try again.");
                });
        }

        function handleResetPassword(e) {
            e.preventDefault();

            const phoneInputElement = document.getElementById('customer_phone');
            const phoneInputValue = phoneInputElement.value.trim();

            const iti = window.intlTelInputGlobals.getInstance(phoneInputElement);
            const countryCode = '+' + iti.getSelectedCountryData().dialCode;

            const password = document.querySelector('input[name="password"]').value;
            const confirmPassword = document.querySelector('input[name="password_confirmation"]').value;
            if (!password) {
                toastr.error("Please enter a password.");
                return;
            }

            if (password !== confirmPassword) {
                toastr.error("Password and Confirm Password do not match.");
                return;
            }

            fetch("{{ url('api/user/resetPassword') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        phone: phoneInputValue,
                        country_code: countryCode,
                        password: password
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status) {
                        toastr.success(data.message);
                        window.location.href = "{{ route('user.login') }}"
                    } else {
                        toastr.error(data.message);
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    toastr.error("An error occurred. Please try again.");
                });
        }
    </script>

    <script>
        function togglePasswordVisibility(inputId) {
            const input = document.getElementById(inputId);
            const eyeIcon = document.querySelector(`#toggle-${inputId} i`);

            if (input.type === "password") {
                input.type = "text";
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        function togglePasswordConfirmationVisibility(inputId) {
            const input = document.getElementById(inputId);
            const eyeIcon = document.querySelector(`#toggle-${inputId} i`);

            if (input.type === "password") {
                input.type = "text";
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
@endsection
