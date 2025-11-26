<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Instructor Panel') - TCW</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Main CSS File (We will use the SAME CSS file as the admin panel) -->
    <link rel="stylesheet" href="{{ asset('public/css/new_admin_style.css') }}">
    
    @stack('styles')

    <style>
        /* This style block controls the responsive sidebar behavior - Same as admin */
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 1.25rem;
            left: 1.25rem;
            z-index: 1050;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            width: 40px;
            height: 40px;
            cursor: pointer;
            justify-content: center;
            align-items: center;
        }

        @media (max-width: 991px) {
            .sidebar-toggle {
                display: flex;
            }
            .admin-layout.sidebar-closed .sidebar {
                transform: translateX(-100%);
            }
            .admin-layout.sidebar-closed .main-content-wrapper {
                margin-left: 0;
            }
            .sidebar {
                position: fixed;
                z-index: 1040;
                transition: transform 0.3s ease-in-out;
            }
            .main-content-wrapper {
                transition: margin-left 0.3s ease-in-out;
            }
        }
    </style>
</head>
<body class="layout-light side-menu">
    {{-- Default state for mobile is closed sidebar --}}
    <div class="admin-layout sidebar-closed" id="adminLayout">
        
        <aside class="sidebar" id="sidebar">
            {{-- ========================================================== --}}
            {{-- ===  THIS IS THE ONLY MAJOR DIFFERENCE FROM ADMIN LAYOUT === --}}
            {{-- ========================================================== --}}
            @include('partials_instructor._menu') 
        </aside>

        <div class="main-content-wrapper">
            <header class="header">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i data-lucide="menu"></i>
                </button>
                {{-- Instructor-specific header content can go here --}}
            </header>
            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();

        // New and improved sidebar toggle script
        document.addEventListener('DOMContentLoaded', function() {
            const layout = document.getElementById('adminLayout');
            const toggleButton = document.getElementById('sidebarToggle');

            if (toggleButton && layout) {
                toggleButton.addEventListener('click', function () {
                    layout.classList.toggle('sidebar-closed');
                });
            }
        });
    </script>
    
    {{-- This will render page-specific JavaScript --}}
    @stack('scripts')
</body>
</html>