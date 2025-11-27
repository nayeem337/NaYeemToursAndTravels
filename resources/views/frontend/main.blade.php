<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="images/fv-icon.png" type="image/gif">

    {{-- <link href="https://fonts.googleapis.com/css?family=Quicksand:400,600,700&amp;display=swap" rel="stylesheet"> --}}

    <link rel="stylesheet" href="{{ asset('/') }}Frontend/assets/css/fonts.googleapis.css">

    <title>Tour & Travel | @yield('title')</title>

    @include('frontend.includes.style')

</head>

<body>

    <!-- Preloader -->
    <div id="preloader"></div>
    <!-- Start-Header-Section -->

    @include('frontend.includes.header')
    @yield('content')
    @include('frontend.includes.footer')
    @include('frontend.includes.script')

</body>

</html>
