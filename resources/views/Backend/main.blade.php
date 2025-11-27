<!DOCTYPE html>
<html lang="en">

<head>
    {{-- header link and script  --}}
    @include('Backend.header')
    <meta name="csrf-token" content="{{ csrf_token() }}">

</head>

<body class="no-skin">

    <style>
        .font {
            font-family: 'Tiro Bangla', serif;
        }
    </style>

    {{-- navbar  --}}
    @include('Backend.navbar')

    <div class="main-container ace-save-state" id="main-container">
        <script type="text/javascript">
            try {
                ace.settings.loadState('main-container')
            } catch (e) {}
        </script>

        {{-- side navbar  --}}
        @include('Backend.sidenavbar')



        <div class="main-content">

            <div class="main-content-inner">

                @yield('content')

            </div>

        </div><!-- /.main-content -->

        {{-- footer  --}}
        @include('Backend.footer')


    </div><!-- /.main-container -->

    <!-- basic scripts -->
    @include('Backend.script')

</body>

</html>
