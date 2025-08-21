<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>MM8 Market</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="">
    <meta property="og:type" content="">
    <meta property="og:url" content="">
    <meta property="og:image" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicon -->
</head>

<body>
    <button id="btn-nft-enable" class="btn btn-danger btn-xs btn-flat">Allow for Notification</button>

    <button id="btn-send" class="btn btn-danger btn-xs btn-flat">Send Notification</button>
    <script src="{{ asset('assets/front/js/vendor/jquery-3.6.0.min.js') }}"></script>

    <script type="module">
        import {
            initializeApp
        } from "https://www.gstatic.com/firebasejs/10.1.0/firebase-app.js";
        import {
            getAnalytics
        } from "https://www.gstatic.com/firebasejs/10.1.0/firebase-analytics.js";
        import {
            getMessaging,
            onMessage,
            getToken
        } from "https://www.gstatic.com/firebasejs/10.1.0/firebase-messaging.js";

        const firebaseConfig = {
            apiKey: "AIzaSyApvzb_1Qf14VMe7h0S6L09ARynoM9ACbY",
            authDomain: "marhabauae-3102f.firebaseapp.com",
            projectId: "marhabauae-3102f",
            storageBucket: "marhabauae-3102f.appspot.com",
            messagingSenderId: "445780512728",
            appId: "1:445780512728:web:851baa61e877988a412cad",
            measurementId: "G-8FDZ4NPP94"
        };
        var path = "{{ route('save-token') }}";

        var pathSend = "{{ route('send-test') }}";

        // Initialize Firebase
        const app = initializeApp(firebaseConfig);
        const analytics = getAnalytics(app);
        const messaging = getMessaging(app);

        console.log(messaging);

        var link = document.getElementById('btn-nft-enable');
        link.addEventListener('click', initFirebaseMessagingRegistration);

        var send = document.getElementById('btn-send');
        send.addEventListener('click', sendNotification);

        document.addEventListener('DOMContentLoaded', function() {
            const loginButton = document.getElementById('btn-nft-enable');
            loginButton.addEventListener('click', function(event) {
                // Prevent the form submission to keep control of the process
                event.preventDefault();

                // Call the function to initialize Firebase and get the FCM token
                initFirebaseMessagingRegistration();

                // Optionally, you can submit the form programmatically after retrieving the token
                // For example:
                // const registrationForm = document.getElementById('registrationForm');
                // registrationForm.submit();
            });
        });

        function sendNotification() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: pathSend,
                method: 'POST',
                data: {

                },
                async: false,
                success: function(response) {
                    alert('Send successfully.');
                },
                error: function(err) {
                    console.log('Error here catche' + err);
                },
            });
        }

        function initFirebaseMessagingRegistration() {
            Notification
                .requestPermission()
                .then(function() {
                    console.log(getToken({
                        vapidKey: "BL8ZRJRU_6TqKFzPLg4DWssjyQycP2gkf_gt1yXAMpMMMYExD4-lyK5OemVlKi7zrkXWOAxLhSglLOm7cFRT3ns"
                    }));
                    return getToken(messaging, {
                        vapidKey: "BL8ZRJRU_6TqKFzPLg4DWssjyQycP2gkf_gt1yXAMpMMMYExD4-lyK5OemVlKi7zrkXWOAxLhSglLOm7cFRT3ns"
                    });
                })
                .then(function(token) {
                    console.log(token);

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        url: pathSend,
                        method: 'POST',
                        data: {
                            token: token
                        },
                        async: false,
                        success: function(response) {
                            alert('Token saved successfully.');
                        },
                        error: function(err) {
                            console.log('User Chat Token Error01' + err);
                        },
                    });


                }).catch(function(err) {
                    console.log('User Chat Token Error' + err);
                });
        }

        onMessage(messaging, (payload) => {
            console.log('test from here');
            const noteTitle = payload.notification.title;
            const noteOptions = {
                body: payload.notification.body,
                icon: payload.notification.icon,
            };
            new Notification(noteTitle, noteOptions);
        });
        new Notification(noteTitle, noteOptions);
    </script>
</body>

</html>
