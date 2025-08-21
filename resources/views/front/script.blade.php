<script type="text/javascript">
    var toastar_options = toastr.options = {
        "closeButton": false,
        "debug": false,
        "newestOnTop": false,
        "progressBar": true,
        "positionClass": "toast-top-center",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "8000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };
</script>
<script type="text/javascript">
    function loading(element) {
        var text = element.text();
        element.attr("old-text", text);
        element.attr("disabled", "disabled");
        element.html("{{ __('front.please_wait') }} <i class='fas fa-spinner fa-spin'></i>");
    }
    function remove_loading(element) {
        var text = element.attr("old-text");
        element.removeAttr("disabled");
        element.html(text);
    }
</script>