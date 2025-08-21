<!DOCTYPE html>
<html>

<head>
    <title>New Offer Notification</title>
    <style>
        body {

            text-align: center;
            font-family: sans-serif;

        }

        img {
            width: 70%;
            height: 500px;
            align-items: center;
        }

        .continer {
            margin: 0;
            padding: 0;
            align-items: center;
        }

        h1 {
            color: #3b5998;
            font-weight: 600px;
        }

        button {
            display: inline-block;
            padding: 15px 50px;
            font-size: 24px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            outline: none;
            color: #fff;
            background-color: #3b5998;
            border: none;
            border-radius: 15px;
            /* box-shadow: 0 4px #999; */
            margin-top: 10px;
        }

        p {
            font-size: 18px;
            font-weight: 500px;

        }

        .card {
            background-color: gainsboro;
            width: 50%;

        }
    </style>
    @php
        $contentType = 'text/html';
    @endphp
</head>

<body>
    <div class="continer">

        <h1>New Offer Notification : {{ $offer->title }}</h1>
        <img src="{{ asset('assets/images/offer/' . $offer->img) }}" alt="Image">
        <br>
        <div class="">

            <p>Offer Details: {{ $offer->description }}</p>
            <p>Offer Start At: {{ $offer->start_at }}</p>
            <p>Offer End At: {{ $offer->end_at }}</p>
            <p>You will get sale {{ $offer->percent }} %</p>
            <p>Thank you for using our website!</p>
            <p>Check out our latest offer!</p>
        </div>
        <button>View Offer </button>
    </div>
</body>

</html>
