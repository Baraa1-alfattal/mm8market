<script type="text/javascript">
    /* map */
    var map;
    var markersArray = [];
    var polyline = null;
    function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
            center: {lat: 23.9364788, lng: 53.1179954},
            zoom: 7
        });
        // Create the search box and link it to the UI element.
        var searchBox = new google.maps.places.SearchBox(document.getElementById('pac-input'));
        //for search
        google.maps.event.addListener(searchBox, 'places_changed', function (e) {
            searchBox.set('map', null);
            var places = searchBox.getPlaces();
            var bounds = new google.maps.LatLngBounds();
            var i, place;
            var event = e;
            for (i = 0; place = places[i]; i++) {
                (function (place, event) {
                    //console.log(place.geometry.location.lat());
                    addMarker(
                        {
                            lat: parseFloat(place.geometry.location.lat()),
                            lng: parseFloat(place.geometry.location.lng())
                        });
                    var marker = new google.maps.Marker({
                        position: place.geometry.location
                    });
                    marker.bindTo('map', searchBox, 'map');
                    google.maps.event.addListener(marker, 'map_changed', function () {
                        if (!this.getMap()) {
                            this.unbindAll();
                        }
                    });
                    bounds.extend(place.geometry.location);
                }(place));

            }
            map.fitBounds(bounds);
            //searchBox.set('map', map);
            map.setZoom(Math.min(map.getZoom(), 7));

        });
        //end for search


        // map onclick listener
        map.addListener('click', function (e) {
            addMarker(e.latLng);
        });
    }
    function handleEvent(event) {
        $("#latitude").val(event.latLng.lat());
        $("#latitudeText").text(event.latLng.lat());
        $("#longitude").val(event.latLng.lng());
        $("#longitudeText").text(event.latLng.lng());
    }
    // define function to add marker at given lat & lng
    function addMarker(latLng) {
        var marker = new google.maps.Marker({
            map: map,
            position: latLng,
            draggable: true
        });
        for (var i = 0; i < markersArray.length; i++) {
            markersArray[i].setMap(null);
        }
        markersArray.push(marker);
        marker.addListener('drag', handleEvent);
        marker.addListener('dragend', handleEvent);
        $("#latitude").val(marker.position.lat());
        $("#latitudeText").text(marker.position.lat());
        $("#longitude").val(marker.position.lng());
        $("#longitudeText").text(marker.position.lng());
        GetAddress(marker.position.lat(), marker.position.lng())
    }
    function GetAddress(lat, lng) {
        var latlng = new google.maps.LatLng(lat, lng);
        var geocoder = geocoder = new google.maps.Geocoder();
        geocoder.geocode({'latLng': latlng}, function (results, status) {
            if (status == google.maps.GeocoderStatus.OK) {
                if (results[1]) {
                    document.getElementById("pac-input").value = results[1].formatted_address;
                }
            }
        });
    }

    /* end map */
</script>
<script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCo2dsqNHg_PEt6e4EcszeVnGdXpV2RPYQ&callback=initMap&libraries=places">
</script>


<script type="text/javascript">
    (function ($) {
        var regx = /^[a-zA-Z\u0600-\u06FF,-][\sa-zA-Z\u0600-\u06FF,-]*$/;
        var regx2 = /^[\+]?\d{2,}?[(]?\d{2,}[)]?[-\s\.]?\d{2,}?[-\s\.]?\d{2,}[-\s\.]?\d{0,9}$/;
        var regex3 = /^[A-Z]{2}\d{2}-(?:\d{4}-){3}\d{4}(?:-\d\d\d?)?$/;
        //var regex3 = /^[A-Z]{2}\d{2}(?:\d{4}){3}\d{4}(?:\d\d?)?$/;
        var regex4 = /^(-?\d+(\.\d+)?)$/;
        var form = $("#verifyform");
        form.validate({
            errorPlacement: function errorPlacement(error, element) {
                element.before(error);
            },
            rules: {
                "attachments[]": {
                    required: true,
                    accept: "image/jpeg, image/pjpeg,image/png"
                },
                "category_id": {
                    required: true
                },
                "package->id": {
                    required: true
                },
                "shop_name": {
                    required: true,
                    companyNameValidate: 'on'
                },
                "commercial_license": {
                    required: true,
                    accept: "application/pdf"
                },
                "owner_name": {
                    required: true,
                    pattern: regx
                },
                "owner_mobile": {
                    required: true,
                    minlength: 13,
                    maxlength: 13,
                    pattern: regx2
                },
                "land_phone": {
                    booleanRequired: 'on'
                },
                "iban": {
                    ibanFormat: 'on'
                },
                "latitude": {
                    required: true
                },
                "longitude": {
                    required: true
                },
                "owner_email": {
                    required: true,
                    email: true
                },
                "manager_name": {
                    required: true,
                    pattern: regx
                },
                "manager_mobile": {
                    required: true,
                    digits: true
                },
                "manager_email": {
                    required: true,
                    email: true
                },
                "id_nationality": {
                    required: true,
                    digits: true
                },
                "address": {
                    required: true
                },
                "text": {
                    required: true
                },
                "shop_email": {
                    email: true
                },
                "google_address": {
                    required: true
                },
                "terms_and_condition":{
                    required: true
                }
            },
            messages: {
                "terms_and_condition":{
                    required: "Please mark the checkbox if you want to procced."
                },
                "shop_name": {
                    required: "This filed is required.",
                    pattern: "Enter a valid shop name."
                },
                "owner_name": {
                    required: "This filed is required.",
                    pattern: "Enter a valid owner name."
                },
                "owner_mobile": {
                    required: "This filed is required.",
                    maxlength: "Mobile number is invalid",
                    minlength: "Mobile number is invalid"
                },
                "land_phone": {},
                "iban": {
                    pattern: "Enter a valid IBAN"
                },
                "longitude": {
                    required: "This filed is required."
                },
                "latitude": {
                    required: "This filed is required."
                },
                "owner_email": {
                    required: "This filed is required.",
                    email: "Enter a valid email."
                },
                "manager_name": {
                    required: "This filed is required.",
                    pattern: "Enter a valid manager name."
                },
                "manager_mobile": {
                    required: "This filed is required.",
                    digits: "Enter numbers only"
                },
                "manager_email": {
                    required: "This filed is required.",
                    email: "Enter a valid email."
                },
                "id_nationality": {
                    required: "This filed is required.",
                    digits: "Enter numbers only"
                },
                "address": {
                    required: "This filed is required."
                },
                "text": {
                    required: "This filed is required."
                },
                "shop_email": {
                    email: "Enter a valid email."
                },
                "google_address": {
                    required: "This filed is required."
                },
                "marketing_code": {
                    required: "This filed is required."
                }
            },
            onfocusout: function (element) {
                $(element).valid();
            },
            highlight: function (element, errorClass, validClass) {
                $(element).parent().parent().find('.form-group').addClass('form-error');
                $(element).removeClass('valid');
                $(element).addClass('error');
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).parent().parent().find('.form-group').removeClass('form-error');
                $(element).removeClass('error');
                $(element).addClass('valid');
            }
        });
        $.validator.addMethod(
            'booleanRequired',
            function (value, element, requiredValue) {
                var regx2 = /^[\+]?\d{2,}?[(]?\d{2,}[)]?[-\s\.]?\d{2,}?[-\s\.]?\d{2,}[-\s\.]?\d{0,13}$/;
                if (value.length > 4) {
                    if (value.length > 14 || value.length < 13 || !regx2.test(value)) {
                        return false;
                    }
                }
                return true;
            },
            'Please check your input.'
        );
        $.validator.addMethod(
            'companyNameValidate',
            function (value, element, requiredValue) {
                var letter = /^[a-zA-Z0-9 ]+$/;
                var inputuser = value
                var regx = /[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi;
                if (!letter.test(value) && regx.test(value)) {
                    return false;
                }
                return true;
            },
            'Enter only English,numbers or Arabic letters.'
        );
        $.validator.addMethod(
            'ibanFormat',
            function (value, element, requiredValue) {
                var regx2 = /^[A-Z]{2}\d{2}-(?:\d{4}-){3}\d{4}(?:-\d\d\d?)?$/;
                var reg30 = /^[A-Z]{2}\d{2}-\d{4}-\d{4}-\d{4}-\d{4}-\d{4}-\d{4}-\d{4}-\d{2}?$/;
                if ($.trim(value) != "") {
                    if (regx2.test(value) || reg30.test(value)) {
                        return true;
                    } else {
                        return false;
                    }
                }
                return true;
            },
            '{{ __('Enter a valid IBAN') }}'
        );
        //land_phone
        $(document).on("keydown", "input[name=land_phone]", function (event) {
            var self = $(this);
            var key = event.keyCode || event.charCode;

            if (key == 8 || key == 46 || key == 32) {
                if (self.val().length == 4) {
                    return false;
                }
            }
        });
        //owner mobiles
        $(document).on("keydown", "input[name=owner_mobile]", function (event) {
            var self = $(this);
            var key = event.keyCode || event.charCode;

            if (key == 8 || key == 46 || key == 32) {
                if (self.val().length == 4) {
                    return false;
                }
            }
        });
        $(document).on("change", "select[name=method]", function () {
            var self = $(this);
            if (self.val() == "cashOnDelivery") {
                $(".marketing_code_text").hide();
                $("input[name=marketing_code]").attr("required", "required");
                $(".ref-code").css({"display":"inline-block"});
            } else {
                $(".marketing_code_text").show();
                $("input[name=marketing_code]").removeAttr("required");
                $(".ref-code").css({"display":"none"});
            }
        });
        form.steps({
            autoFocus: true,
            headerTag: "h3",
            bodyTag: "fieldset",
            transitionEffect: "fade",
            labels: {
                previous: 'Previous',
                next: 'Next',
                finish: 'Finish',
                current: ''
            },
            titleTemplate: '<h3 class="title">#title#</h3>',
            onInit: function (event, currentIndex) {
                // Suppress (skip) "Warning" step if the user is old enough.
                if (currentIndex === 0) {
                    form.find('.actions').addClass('test');
                }
            },
            onStepChanging: function (event, currentIndex, newIndex) {

                if (newIndex < currentIndex) {
                    return true;
                }
                //get for categories
                if (currentIndex == 0) {
                    $.ajax({
                        "url": "{{ url('get_vendor_plan?category_id=') }}" + $("select[name=category_id]").val(),
                        "type": "GET",
                        "dataType": "JSON",
                        "success": function (data) {
                            $("#content-packages-details").html('');
                            if (data.length != 0) {
                                var template = "";
                                for (var i = 0; i < data.length; i++) {
                                    var active = "";
                                    var checked = "";
                                    if (i == 0) {
                                        checked = "checked=''";
                                        active = "active";
                                    }
                                    template += "<div class='col-lg-6 text-center'>";
                                    template += "<input style='visibility: hidden' " + checked + " type='radio' name='package_id' value='" + data[i].id + "'>";

                                    template += "<div class='elegant-pricing-tables style-2 text-center " + active + "'>";

                                    //for price
                                    template += "<div class='pricing-head'>";
                                    template += "<h3 style='display: block'>" + data[i].title + "</h3>";

                                    template += "<div class='price'>";
                                    template += "<sup>" + data[i].currency_code + "</sup>";
                                    template += "<span class='price-digit'>" + (data[i].price) + "</span>";
                                    template += "<span class='price-month'>" + data[i].days + " Days</span>";
                                    template += "</div>";

                                    template += "</div>";

                                    //for details
                                    template += "<div class='pricing-detail'>" + data[i].details + "</div>";
                                    template += "</div>";

                                    template += "</div>";
                                }
                                $("#content-packages-details").html(template);

                            }
                        }
                    });
                }
                form.validate().settings.ignore = ":disabled,:hidden";
                return form.valid();
            },
            onFinishing: function (event, currentIndex) {
                form.validate().settings.ignore = ":disabled";
                return form.valid();
            },
            onFinished: function (event, currentIndex) {

                if (admin_loader == 1) {
                    $('.gocover').show();
                }

                //$('button.addProductSubmit-btn').prop('disabled', true);
                $.ajax({
                    method: "POST",
                    url: $(this).prop('action'),
                    data: new FormData(this),
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function (data) {

                        if ((data.errors)) {
                            $('.alert-success').hide();
                            $('.alert-danger').show();
                            $('.alert-danger ul').html('');
                            for (var error in data.errors) {
                                $('.alert-danger ul').append('<li>' + data.errors[error] + '</li>')
                            }
                            $('#verifyform input , #verifyform select , #verifyform textarea').eq(1).focus();
                        }
                        else {
                            $('.alert-danger').hide();
                            //$('.alert-success').show();
                            //$('.alert-success p').html(data);
                            var pacakge_id = 0;
                            if ($("#content-packages-details input[name=package_id]").length > 0) {
                                pacakge_id = $("#content-packages-details input[name=package_id]:checked").val();
                            }
                            if($("#verifyform").find("select[name=method]").val()=="cashOnDelivery"){
                                window.location = '{{ url('vendor/verify') }}';
                            }else {
                                window.location = '{{ url('vendor/profile/wizard') }}';
                            }
                            $('#verifyform').html('');
                        }
                        if (admin_loader == 1) {
                            $('.gocover').hide();
                        }

                        //$('button.addProductSubmit-btn').prop('disabled', false);
                    }

                });
            },
            onStepChanged: function (event, currentIndex, priorIndex) {


            }
        });
        jQuery.extend(jQuery.validator.messages, {
            required: "",
            remote: "",
            email: "",
            url: "",
            date: "",
            dateISO: "",
            number: "",
            digits: "",
            creditcard: "",
            equalTo: ""
        });
        //change active
        $(document).on("click", ".elegant-pricing-tables", function (e) {
            var self = $(this);
            e.preventDefault();
            $("#content-packages-details .elegant-pricing-tables").removeClass("active");
            self.addClass("active");
            $("#content-packages-details input[name=package_id]").prop('checked', false);
            self.prev().prop('checked', true);
        });
        //check-code-ava
        $(document).on("click", ".check-code-ava", function (e) {
            $("input[name=marketing_code]").removeClass("erorr");
            $("input[name=marketing_code]").prev().remove();
            var self = $(this);
            self.attr("disabled","disabled");
            self.text("{{ __('Please Wait...') }}")
            e.preventDefault();
            $.ajax({
                "url": "{{ \App\Http\Controllers\API\User\PortalController::get_main_url() }}" + "marketing-company?code="+$("input[name=marketing_code]").val(),
                "type": "GET",
                "dataType": "JSON",
                "data": {},
                "success": function (data) {
                    if(data.id==0){
                        $("input[name=marketing_code]").before('<label id="marketing_code-error" class="error" for="marketing_code">{{__('lang.Reference code is invalid.')}}</label>');
                        $("input[name=marketing_code]").addClass("error");
                    }else{
                        $("input[name=marketing_code]").before('<label id="marketing_code-error" class="success" for="marketing_code">{{__('lang.Reference code is valid.')}}</label>');
                    }
                    self.removeAttr("disabled");
                    self.text("{{ __('lang.Check Availability') }}")
                }
            });
        });
        //show hide bank
        $(document).on("change","input[name=user_has_bank]",function(){
          var self = $(this);
          if(self.is(":checked")){
              $("#content-bank-name-div").show();
              $("#content-iban-div").show();

              $("#content-bank-name-div input").attr("required","required");
              $("#content-iban-div input").attr("required","required");
          }else{
              $("#content-bank-name-div").hide();
              $("#content-iban-div").hide();

              $("#content-bank-name-div input").removeAttr("required");
              $("#content-iban-div input").removeAttr("required");
          }
        });
    })(jQuery);
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function (e) {
                $('.your_picture_image')
                    .attr('src', e.target.result);
            };

            reader.readAsDataURL(input.files[0]);
        }
    }


</script>