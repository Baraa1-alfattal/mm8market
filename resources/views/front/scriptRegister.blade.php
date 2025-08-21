<script type="text/javascript">
var isFormSubmitting = false;
    jQuery(document).ready(function () {
         jQuery("#formVendorRegister").validate();
        //name validate
        jQuery.validator.addMethod(
            'companyNameValidate',
            function (value, element, requiredValue) {
                var letter = /^[a-zA-Z0-9 ]+jQuery/;
                var inputuser = value
                //var regx = /[`~!@#jQuery%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi;
                var regx = /[`~!*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi;
                if (!letter.test(value) && regx.test(value)) {
                    return false;
                }
                return true;
            },
            'Enter only English,numbers or Arabic letters.'
        );

        var vendorForm = jQuery("#formVendorRegister");
        var vendorFormValidate = vendorForm.validate({
            rules: {
                "company_name": {
                    companyNameValidate: 'on'
                }
            }
        });
        //on submit
           jQuery(document).on("submit", "#formVendorRegister", function (e) {
        if (!isFormSubmitting) { // Check if form submission is not already in progress
            var self = jQuery(this);
            e.preventDefault();
            // Set the flag to true to indicate form submission is in progress
            isFormSubmitting = true;
            // Get form data
            var form = self[0];
            var data = new FormData(form);
            data.append("_token", "{{ csrf_token() }}");
            // Perform AJAX request
            loading(self.find(".save"));
            jQuery.ajax({
                "url": "{{ route('vendorRegister',['locale'=>app()->getLocale()]) }}",
                "type": "POST",
                "dataType": "JSON",
                data: data,
                processData: false,
                contentType: false,
                cache: false,
                "success": function (data) {
                    if (data.success) {
                        if (data.is_check) {
                            jQuery("#verificationModal").modal();
                        } else {
                            window.location = '{{ url('') }}';
                        }
                    } else {
                        toastr.error(data.errors, toastar_options);
                    }
                },
                "error": function () {
                    toastr.error('{{ __('front.An_error') }}', toastar_options);
                },
                "complete": function() {
                    // Reset the flag once the request is complete
                    isFormSubmitting = false;
                    // Remove loading indicator
                    remove_loading(self.find(".save"));
                }
            });
        }
    });

        //submit verification for vendor
        jQuery(document).on("submit", "#formSubmitVerfication", function (e) {
            var self = jQuery(this);
            e.preventDefault();
            loading(self.find("#verification-code"));
            jQuery.ajax({
                "url": "{{ route('check.vendor.phone',['locale'=>app()->getLocale()]) }}",
                "type": "POST",
                "dataType": "JSON",
                "data": {
                    "_token": "{{ csrf_token() }}",
                    "phone":jQuery("#formVendorRegister input[name=phone]").val(),
                    "code":self.find("input[name=verify]").val()
                },
                "success": function (data) {
                    if(data.success){
                        //register user
                        // Get form
                        var form = jQuery("#formVendorRegister")[0];
                        // FormData object
                        var data = new FormData(form);
                        data.append("_token","{{ csrf_token() }}");
                        data.append("insert","insert");
                        jQuery.ajax({
                            "url": "{{ url(route('vendorRegistersubmit',['locale'=>app()->getLocale()])) }}",
                            "type": "POST",
                            "dataType": "JSON",
                            data: data,
                            processData: false,
                            contentType: false,
                            cache: false,
                            "success": function (data) {
                                if(data.success){
                                    toastr.success('{{ __('front.Vendor was registered successfully.') }}',toastar_options);
                                     var userId = data.data;
                                     console.log(data.data,'data');
                                    setTimeout(function () {
                                        window.location = 'https://tas-jeel.com/en/login_vendor';
                                    },3000);
                                }else{
                                    toastr.error(data.errors,toastar_options);
                                    remove_loading(self.find("#verification-code"));
                                }
                            },
                            "error": function () {
                                toastr.error('{{ __('front.An_error') }}',toastar_options);
                                remove_loading(self.find("#verification-code"));
                            }
                        });

                    }else{
                        toastr.error(data.message, toastar_options);
                        remove_loading(self.find("#verification-code"));

                    }
                },
                "error": function () {
                    remove_loading(self.find("#verification-code"));
                }
            });

        });
    });
</script>