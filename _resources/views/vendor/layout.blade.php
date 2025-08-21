<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta http-equiv="Content-type" content="text/html; charset=utf-8">
    <meta content="" name="description"/>
    <meta content="" name="author"/>
    <link rel="icon"  type="image/x-icon" href="https://allin1uae.com/assets/img/logo.png"/>

    <title>Kshkat UAE</title>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.2.1/css/flag-icon.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.1.0/css/all.css" integrity="sha512-ajhUYg8JAATDFejqbeN7KbF2zyPbbqz04dgOLyGcYEk/MJD3V+HJhJLKvJ2VVlqrr4PwHeGTTWxbI+8teA7snw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @if(app()->getLocale()=="ar")
        <link rel="stylesheet" type="text/css" href="{{ url('assets/css/rtl/52090a221.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('assets/css/rtl/style.css') }}">
        @else
        <link rel="stylesheet" type="text/css" href="{{ url('assets/css/52090a221.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('assets/css/style.css') }}">
        @endif
    <script type="text/javascript" src="{{ url('assets/js/jquery.min.js') }}"></script>
</head>
<body>

@yield('content')

@include('partials.script')

</body>
</html>