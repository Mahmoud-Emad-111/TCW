<!doctype html>
<html lang=""{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ Session::get('layout') == 'rtl' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="@yield('description')" />
    <title>getLMS | @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('public/assets/css/plugin' . Helper::rlt_ext() . '.min.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('public/assets/css/style' . Helper::rlt_ext() . '.min.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('public/assets/css/variables' . Helper::rlt_ext() . '.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app' . Helper::rlt_ext() . '.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/bootstrap-tagsinput.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/material-icons.css') }}">

    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('public/assets/img/favicon.png') }}">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    @stack('css')
</head>


<body class="layout-light side-menu">
    <main class="main-content">
        <div class="contents">
            @yield('content')
        </div>
    </main>
    <script>
        var env = {
            iconLoaderUrl: "{{ asset('public/assets/js/json/icons.json') }}",
            googleMarkerUrl: "{{ asset('public/assets/img/markar-icon.png') }}",
            editorIconUrl: "{{ asset('public/assets/img/ui/icons.svg') }}",
            mapClockIcon: "{{ asset('public/assets/img/svg/clock-ticket1.sv') }}g"
        }
    </script>
    <script src="{{ asset('public/assets/js/plugins.min.js') }}"></script>
    <script src="{{ asset('js/app.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/toastr.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/script.min.js') }}"></script>
    {!! Toastr::message() !!}
    @if ($errors->any())
        <script>
            @foreach ($errors->all() as $error)
                toastr.error('{{ $error }}', Error, {
                    CloseButton: true,
                    ProgressBar: true
                });
            @endforeach
        </script>
    @endif
    <script>
        @if(!Session::has('toastr::messages'))
            $('.click-if-alone')[0].click()
            $('.contents').html('<div class="text-center"><h1>Redirecting to the payment page......</h1></div>');
        @endif
    </script>
    @stack('script')
</body>

</html>
