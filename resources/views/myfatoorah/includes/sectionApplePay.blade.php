<script src="{{ $jsDomain }}/applepay/v3/applepay.js"></script>
<script>
    var mfApConfig = {
        sessionId: "{{ $mfSession->SessionId }}", // Here you add the "SessionId" you receive from the InitiateSession endpoint.
        countryCode: "{{ $mfSession->CountryCode }}", // Here, add your country code.
        amount: "{{ $paymentMethods['ap']->GatewayData['GatewayTotalAmount'] }}", // Add the invoice amount.
        currencyCode: "{{ $paymentMethods['ap']->GatewayData['GatewayCurrency'] }}", // Here, add your currency code.
        cardViewId: "mf-ap-element",
        callback: apMFCallback
    };

    myFatoorahAP.init(mfApConfig);

    function submit() {
        myFatoorah.submit()
            // On success
            .then(function (response) {
                console.log('sectionapplepay 18');
                apMFCallback(response);
            })
            // In case of errors
            .catch(function (error) {
                alert(error);
            });
    }
</script>
