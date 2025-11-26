<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - TCW</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Main CSS File -->
    <link rel="stylesheet" href="{{ asset('public/css/new_admin_style.css') }}">
    
    @stack('styles')

    <style>
        /* This style block controls the responsive sidebar behavior */
        .sidebar-toggle {
            display: none; /* Hidden on large screens */
            position: fixed;
            top: 0rem;
            left: 0rem;
            z-index: 1050; /* Make sure it's above other content */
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
                display: flex; /* Show on small screens */
            }

            .admin-layout.sidebar-closed .sidebar {
                transform: translateX(-100%);
            }
            
            /* ======================================================== */
            /* ==================  هذا هو الجزء الأهم  ================= */
            /* ======================================================== */
            .admin-layout.sidebar-closed .main-content-wrapper {
                margin-left: 0; /* Make content full-width when sidebar is closed */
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
    <div class="admin-layout sidebar-closed" id="adminLayout">
        
        <aside class="sidebar" id="sidebar">
            @include('partials._menu') {{-- Assuming your menu is in this partial --}}
        </aside>

        <div class="main-content-wrapper">
            <header class="header">
                 <!-- Hamburger button for mobile, placed inside the content area -->
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i data-lucide="menu"></i>
                </button>
                {{-- You can add search bar or user profile here if you want a top header --}}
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
    
    @stack('scripts')
</body>
</html>