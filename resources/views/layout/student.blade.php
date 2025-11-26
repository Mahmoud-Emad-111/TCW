<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Dashboard') - TCW</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Main CSS File (Using the same unified style file) -->
    <link rel="stylesheet" href="{{ asset('public/css/new_admin_style.css') }}">
    
    @stack('styles')

    <style>
        /* Responsive sidebar behavior - Same as admin/instructor */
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
         /* =============================================== */
        /* ===        FLOATING CHATBOT BUTTON STYLES     === */
        /* =============================================== */
        .chatbot-float-button {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 60px;
            height: 60px;
            background-color: #36886A; /* Dark Green from the design */
            border-radius: 50%;
            border: none;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            cursor: pointer;
            z-index: 1000;
            text-decoration: none;
            transition: transform 0.2s ease;
        }
        .chatbot-float-button:hover {
            transform: scale(1.1);
        }
        .chatbot-float-button i {
            color: #fff;
        }
    </style>
</head>
<body class="layout-light side-menu">
    <div class="admin-layout sidebar-closed" id="adminLayout">
        
        <aside class="sidebar" id="sidebar">
            {{-- This is the only part that's different: it includes the STUDENT sidebar --}}
            @include('student.partials._sidebar') 
        </aside>

        <div class="main-content-wrapper">
            <header class="header">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i data-lucide="menu"></i>
                </button>
                {{-- Student-specific header content can go here --}}
            </header>
            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>

    <a href="{{ route('pages.chatbot.index', app()->getLocale()) }}" class="chatbot-float-button">
        {{-- You can use your custom SVG icon or a Lucide icon --}}
        <i data-lucide="bot"></i>
    </a>
    <!-- Scripts -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();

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