<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
<meta charset="utf-8" />
<title>Tours $ Travels - @yield('title')</title>

{{-- favicon  --}}
<link rel="icon" href="{{ asset('images/temp.png') }}" type="image/x-icon" />

<meta name="description" content="overview &amp; stats" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

<!-- bootstrap & fontawesome -->
<link rel="stylesheet" href="{{ asset('Backend/assets/css/bootstrap.min.css') }}" />
<link rel="stylesheet" href="{{ asset('Backend/assets/font-awesome/4.5.0/css/font-awesome.min.css') }}" />

<!-- page specific plugin styles -->

<!-- text fonts -->
<link rel="stylesheet" href="{{ asset('Backend/assets/css/fonts.googleapis.com.css') }}" />

<!-- ace styles -->
<link rel="stylesheet" href="{{ asset('Backend/assets/css/ace.min.css') }}" class="ace-main-stylesheet"
    id="main-ace-style" />

<!--[if lte IE 9]>
   <link rel="stylesheet" href="{{ asset('Backend/assets/css/ace-part2.min.css') }}" class="ace-main-stylesheet" />
  <![endif]-->
<link rel="stylesheet" href="{{ asset('Backend/assets/css/ace-skins.min.css') }}" />
<link rel="stylesheet" href="{{ asset('Backend/assets/css/ace-rtl.min.css') }}" />

{{-- summernote --}}
<link rel="stylesheet" type="text/css"
    href="{{ asset('/') }}Backend/assets/node_modules/summernote/dist/summernote-bs4.css">


<!--[if lte IE 9]>
  <link rel="stylesheet" href="{{ asset('Backend/assets/css/ace-ie.min.css') }}" />
  <![endif]-->

<!-- inline styles related to this page -->

<!-- ace settings handler -->
<script src="{{ asset('Backend/assets/js/ace-extra.min.js') }}"></script>

{{-- bangla font  --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Tiro+Bangla&display=swap" rel="stylesheet">
