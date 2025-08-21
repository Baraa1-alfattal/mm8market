<script data-cfasync="false"
        src="https://ninetheme.com/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script>(function () {
        function maybePrefixUrlField() {
            if (this.value.trim() !== '' && this.value.indexOf('http') !== 0) {
                this.value = "http://" + this.value;
            }
        }

        var urlFields = document.querySelectorAll('.mc4wp-form input[type="url"]');
        if (urlFields) {
            for (var j = 0; j < urlFields.length; j++) {
                urlFields[j].addEventListener('blur', maybePrefixUrlField);
            }
        }
    })();</script>

<script type="text/javascript">(function () {
        var c = document.body.className;
        c = c.replace(/woocommerce-no-js/, 'woocommerce-js');
        document.body.className = c;
    })();</script>
<script type='text/javascript'
        id='wp-polyfill-js-after'>( 'fetch' in window ) || document.write('<script src="https://ninetheme.com/themes/blue/wp-includes/js/dist/vendor/wp-polyfill-fetch.min.js?ver=3.0.0"></scr' + 'ipt>');
    ( document.contains ) || document.write('<script src="https://ninetheme.com/themes/blue/wp-includes/js/dist/vendor/wp-polyfill-node-contains.min.js?ver=3.42.0"></scr' + 'ipt>');
    ( window.DOMRect ) || document.write('<script src="https://ninetheme.com/themes/blue/wp-includes/js/dist/vendor/wp-polyfill-dom-rect.min.js?ver=3.42.0"></scr' + 'ipt>');
    ( window.URL && window.URL.prototype && window.URLSearchParams ) || document.write('<script src="https://ninetheme.com/themes/blue/wp-includes/js/dist/vendor/wp-polyfill-url.min.js?ver=3.6.4"></scr' + 'ipt>');
    ( window.FormData && window.FormData.prototype.keys ) || document.write('<script src="https://ninetheme.com/themes/blue/wp-includes/js/dist/vendor/wp-polyfill-formdata.min.js?ver=3.0.12"></scr' + 'ipt>');
    ( Element.prototype.matches && Element.prototype.closest ) || document.write('<script src="https://ninetheme.com/themes/blue/wp-includes/js/dist/vendor/wp-polyfill-element-closest.min.js?ver=2.0.2"></scr' + 'ipt>');
    ( 'objectFit' in document.documentElement.style ) || document.write('<script src="https://ninetheme.com/themes/blue/wp-includes/js/dist/vendor/wp-polyfill-object-fit.min.js?ver=2.3.4"></scr' + 'ipt>');</script>
<script type='text/javascript'
        id='wp-i18n-js-after'>wp.i18n.setLocaleData({'text direction\u0004ltr': ['ltr']});</script>

<script type='text/javascript' id='lodash-js-after'>window.lodash = _.noConflict();</script>
<script type='text/javascript' id='wp-api-fetch-js-translations'>(function (domain, translations) {
        var localeData = translations.locale_data[domain] || translations.locale_data.messages;
        localeData[""].domain = domain;
        wp.i18n.setLocaleData(localeData, domain);
    })("default", {"locale_data": {"messages": {"": {}}}});</script>
<script type='text/javascript'
        id='wp-api-fetch-js-after'>wp.apiFetch.use(wp.apiFetch.createRootURLMiddleware("https://ninetheme.com/themes/blue/wp-json/"));
    wp.apiFetch.nonceMiddleware = wp.apiFetch.createNonceMiddleware("12e0218e43");
    wp.apiFetch.use(wp.apiFetch.nonceMiddleware);
    wp.apiFetch.use(wp.apiFetch.mediaUploadMiddleware);
    wp.apiFetch.nonceEndpoint = "https://ninetheme.com/themes/blue/wp-admin/admin-ajax.php?action=rest-nonce";</script>
<script type='text/javascript' id='contact-form-7-js-extra'>/*  */
    var wpcf7 = {"cached": "1"};
    /*  */</script>
<script type='text/javascript' id='woocommerce-js-extra'>/*  */
    var woocommerce_params = {
        "ajax_url": "\/themes\/blue\/wp-admin\/admin-ajax.php",
        "wc_ajax_url": "\/themes\/blue\/?wc-ajax=%%endpoint%%"
    };
    /*  */</script>
<script type='text/javascript' id='wc-cart-fragments-js-extra'>/*  */
    var wc_cart_fragments_params = {
        "ajax_url": "\/themes\/blue\/wp-admin\/admin-ajax.php",
        "wc_ajax_url": "\/themes\/blue\/?wc-ajax=%%endpoint%%",
        "cart_hash_key": "wc_cart_hash_03714f11f9548f6fd259d1091a84d6be",
        "fragment_name": "wc_fragments_03714f11f9548f6fd259d1091a84d6be",
        "request_timeout": "5000"
    };
    /*  */</script>



<script type="text/javascript" src="{{ url('assets/js/script.js') }}"></script>
<script type="text/javascript" src="{{ url('assets/js/index.js') }}"></script>