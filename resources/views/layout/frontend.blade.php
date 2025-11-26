<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'CertainWay')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <style>
        :root {
            --primary-color: #B7924F;
            --dark-color: #1a202c;
            --text-light: #4A5568;
            --bg-light-gray: #F9FAFB;
            --border-color: #e2e8f0;
            --dark-green: #0F766E; /* Color from the hero banner */
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light-gray);
            color: var(--text-light);   
            margin: 0;
            
        }
        html, body {
    overflow-x: hidden;
}
        .section-padding { padding: 6rem 0; }
    </style>
    
    {{-- Include the styles from your _top_nav.blade.php here --}}
    <link rel="stylesheet" href="{{-- Path to your main CSS file --}}">

    @stack('styles')
</head>
<body>
    
    @include('partials._top_nav')

    <main>
        @yield('content')
    </main>
    
    @include('partials._footer') {{-- Assuming you have a footer partial --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- jQuery and Toastr JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <!-- This script will render Toastr messages -->
    {!! Toastr::message() !!}

    <script>
        lucide.createIcons();
    </script>
    
    @stack('scripts')
</body>
</html>