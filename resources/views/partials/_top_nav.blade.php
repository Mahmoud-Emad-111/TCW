<style>
    .main-header {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-left { display: flex; align-items: center; gap: 1rem; }
        .logo-img { height: 40px; }
        .ai-bot-logo { height: 48px; }
        .navbar-links { display: flex; align-items: center; gap: 2rem; list-style: none; margin: 0; padding: 0; }
        .navbar-links a { text-decoration: none; color: var(--text-light); font-weight: 500; position: relative; padding-bottom: 4px; }
        .navbar-links a.active, .navbar-links a:hover { color: var(--primary-color); }
        .navbar-links a.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: var(--primary-color);
        }
        .navbar-right { display: flex; align-items: center; gap: 1rem; }
        .btn { padding: 0.6rem 1.5rem; border-radius: 99px; text-decoration: none; font-weight: 600; border: 1.5px solid transparent; }
        .btn-primary { background-color: var(--primary-color); color: #fff; }
        .btn-outline { border-color: var(--border-color); color: var(--dark-color); }
        .language-selector { cursor: pointer; }
          /* Custom styles for the mobile offcanvas menu */
    .offcanvas-header {
        border-bottom: 1px solid var(--border-color);
    }
    .mobile-nav-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .mobile-nav-links li a {
        display: block;
        padding: 1rem 0;
        font-size: 1.1rem;
        font-weight: 600;
        text-decoration: none;
        color: var(--dark-color);
        border-bottom: 1px solid var(--border-color);
    }
    .mobile-nav-links li a.active {
        color: var(--primary-color);
    }
    .mobile-nav-buttons {
        margin-top: 2rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .mobile-nav-buttons .btn {
        width: 100%;
        text-align: center;
    }
    
       .navbar-links .nav-item.dropdown .nav-link {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
     .navbar-links .dropdown-menu {
        border-radius: 0.75rem;
        border: 1px solid var(--border-color);
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        padding: 0.5rem 0;
        margin-top: 0.5rem; /* Add a little space from the nav link */
    }
    .navbar-links .dropdown-item {
        font-weight: 500;
        padding: 0.6rem 1.2rem;
    }
    .navbar-links .dropdown-item:active {
        background-color: var(--primary-color);
        color: #fff;
    }
    .navbar-links .dropdown-item:hover,
    .navbar-links .dropdown-item:focus {
        background-color: #f8fafc;
        color: var(--primary-color);
    }
    .navbar-toggler { border: none; padding: 0; }
    .navbar-toggler:focus { box-shadow: none; }

    /* Custom styles for mobile offcanvas dropdown */
    .mobile-nav-links .dropdown-menu {
        border: none;
        box-shadow: none;
        padding-left: 1rem; /* Indent dropdown items */
    }
    .mobile-nav-links .dropdown-item {
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--border-color);
    }
    .mobile-nav-links li:last-child .dropdown-item {
        border-bottom: none;
    }
    
     /* ======================================= */
    /* === NEW STYLES FOR USER DROPDOWN ==== */
    /* ======================================= */
    .navbar-right .user-dropdown .dropdown-toggle {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        color: var(--dark-color);
        font-weight: 500;
        padding: 0;
    }
    .user-dropdown .dropdown-toggle::after {
        display: none; /* Hide default bootstrap arrow */
    }
    .user-dropdown .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }
    .user-dropdown .dropdown-menu {
        border-radius: 0.75rem;
        border: 1px solid var(--border-color);
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        margin-top: 0.75rem !important; /* Override bootstrap margin */
    }
    .dropdown-menu-end {
        right: 0;
        left: auto;
    }
     .cart-icon-wrapper {
        position: relative;
        text-decoration: none;
    }
    .cart-count {
        position: absolute;
        top: -5px;
        right: -8px;
        background-color: var(--primary-color);
        color: #fff;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 0.7rem;
        font-weight: 700;
        border: 1px solid #fff;
    }
    .navbar-right {
        gap: 1.5rem; /* Increase gap to make space for the cart */
    }
   
    
</style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<header class="main-header">
    <div class="container">
        <nav class="navbar-container">
            {{-- This part is always visible --}}
            <div class="navbar-left">
                <a href="{{ route('landing-page', app()->getLocale()) }}">
                    <img src="{{ asset('public/assets/img/TCW White 2.png') }}" alt="CertainWay Logo" class="logo-img">
                </a>
  <a href="{{ route('pages.chatbot.index', app()->getLocale()) }}">
    <img src="{{ asset('public/assets/img/Aiboot.png') }}" alt="AI Bot" class="ai-bot-logo">
</a>
            </div>
                
                <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu">
                <i data-lucide="menu"></i>
            </button>

            {{-- Desktop Menu - ONLY visible on large screens --}}
            <div class="d-none d-lg-flex align-items-center">
                 <ul class="navbar-links">
                    <li><a href="{{ route('landing-page', app()->getLocale()) }}" class="{{ Request::routeIs('landing-page') ? 'active' : '' }}">Home</a></li>
                    <li><a href="{{ route('pages.about', app()->getLocale()) }}" class="{{ Request::routeIs('pages.about') ? 'active' : '' }}">About us</a></li>
                    <li><a href="{{ route('pages.programmes', app()->getLocale()) }}" class="{{ Request::routeIs('pages.programmes') ? 'active' : '' }}">Programmes</a></li>
                    <li><a href="{{ route('pages.shop.index', app()->getLocale()) }}" class="{{ Request::routeIs('pages.shop.index') ? 'active' : '' }}">Shop</a></li>
                    <li><a href="{{ route('pages.stories', app()->getLocale()) }}" class="{{ Request::routeIs('pages.stories') ? 'active' : '' }}">Stories</a></li>
                    <li><a href="{{ route('pages.news', app()->getLocale()) }}" class="{{ Request::routeIs('pages.news') ? 'active' : '' }}">News</a></li>
                </ul>

                <div class="navbar-right ms-4">
                    {{-- ======================================================= --}}
                    {{-- ===========  المنطق الجديد للتحقق من كل الحراس  =========== --}}
                    {{-- ======================================================= --}}
                    @if (Auth::guard('admin')->check() || Auth::guard('instructor')->check() || Auth::guard('web')->check())
                        @php
                            // Get the currently authenticated user regardless of the guard
                            $currentUser = Auth::user() ?? Auth::guard('admin')->user() ?? Auth::guard('instructor')->user();
                        @endphp

                        {{-- Show this dropdown if ANY user is LOGGED IN --}}
                        <div class="nav-item dropdown user-dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ $currentUser->image_url }}" alt="{{ $currentUser->name }}" class="user-avatar">
                                <span>{{ explode(' ', $currentUser->name)[0] }}</span>
                                <i data-lucide="chevron-down" style="width: 16px;"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @php
                                    $dashboardUrl = '#';
                                    $logoutRoute = '#';
                                    if($currentUser->type === 'admin') {
                                        $dashboardUrl = route('dashboard.index', app()->getLocale());
                                        $logoutRoute = route('admin.logout');
                                    } elseif($currentUser->type === 'instructor') {
                                        $dashboardUrl = route('instructor.dashboard.index', app()->getLocale());
                                        $logoutRoute = route('instructor.logout');
                                    } elseif($currentUser->type === 'student') {
                                        $dashboardUrl = route('student.dashboard', app()->getLocale());
                                        $logoutRoute = route('student.logout');
                                    }
                                @endphp
                                <li><a class="dropdown-item" href="{{ $dashboardUrl }}">Dashboard</a></li>
                                <li><a class="dropdown-item" href="#">Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('navbar-logout-form').submit();">
                                        Logout
                                    </a>
                                </li>
                            </ul>
                        </div>
                        
                        <form id="navbar-logout-form" action="{{ $logoutRoute }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    @else
                        {{-- Show these buttons only if the user is a GUEST --}}
                        <a href="{{ route('login') }}" class="btn btn-primary">Sign in</a>
                    @endif
                        <a href="#" class="btn btn-outline">Vip community</a>

                    <a href="#" class="language-selector ms-3">
                        <img src="{{ asset('public/assets/img/Language.png') }}" alt="Language">
                    </a>
                    
                     @php
                        // Define cart URL. If guest, it goes to login. If logged in, to cart page.
                                                $isAuthenticated = Auth::guard('admin')->check() || Auth::guard('instructor')->check() || Auth::guard('web')->check();

                        $cartUrl = $isAuthenticated ? route('pages.cart.index', app()->getLocale()) : route('login');
                        // Get cart count only if a user is logged in
                        $cartCount = $isAuthenticated ? \App\Models\ShopCartItem::where('user_id', $currentUser->id)->count() : 0;
                    @endphp

                    <a href="{{ $cartUrl }}" class="cart-icon-wrapper">
                        <i data-lucide="shopping-cart" style="color: var(--dark-color);"></i>
                        @if($cartCount > 0)
                            <span class="cart-count">{{ $cartCount }}</span>
                        @endif
                    </a>
                    
                </div>
            </div>
        </nav>
    </div>
</header>
    <!-- =============================================== -->
<!-- ===         MOBILE OFFCANVAS MENU           === -->
<!-- =============================================== -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="mobileMenuLabel">
             <img src="{{ asset('public/assets/img/TCW White 2.png') }}" alt="CertainWay Logo" class="logo-img">
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        {{-- Links are copied here for the mobile menu --}}
        <ul class="mobile-nav-links">
            <li><a href="{{ route('landing-page', app()->getLocale()) }}" class="{{ Request::routeIs('landing-page') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('pages.about', app()->getLocale()) }}" class="{{ Request::routeIs('pages.about') ? 'active' : '' }}">About us</a></li>
            <li><a href="{{ route('pages.programmes', app()->getLocale()) }}" class="{{ Request::routeIs('pages.programmes') ? 'active' : '' }}">Programmes</a></li>
            <li><a href="{{ route('pages.shop.index', app()->getLocale()) }}" class="{{ Request::routeIs('pages.shop.index') ? 'active' : '' }}">Shop</a></li>
            <li><a href="{{ route('pages.stories', app()->getLocale()) }}" class="{{ Request::routeIs('pages.stories') ? 'active' : '' }}">Stories</a></li>
            <li><a href="{{ route('pages.news', app()->getLocale()) }}" class="{{ Request::routeIs('pages.news') ? 'active' : '' }}">News</a></li>
        </ul>
         <div class="mobile-nav-buttons">
             @if (Auth::guard('admin')->check() || Auth::guard('instructor')->check() || Auth::guard('web')->check())
                @php $currentUser = Auth::user() ?? Auth::guard('admin')->user() ?? Auth::guard('instructor')->user(); @endphp
                {{-- Same logic for dashboard and logout routes as above --}}
                   @php
                                    $dashboardUrl = '#';
                                    $logoutRoute = '#';
                                    if($currentUser->type === 'admin') {
                                        $dashboardUrl = route('dashboard.index', app()->getLocale());
                                        $logoutRoute = route('admin.logout');
                                    } elseif($currentUser->type === 'instructor') {
                                        $dashboardUrl = route('instructor.dashboard.index', app()->getLocale());
                                        $logoutRoute = route('instructor.logout');
                                    } elseif($currentUser->type === 'student') {
                                        $dashboardUrl = route('student.dashboard', app()->getLocale());
                                        $logoutRoute = route('student.logout');
                                    }
                                @endphp
                <a href="{{ $dashboardUrl }}" class="btn btn-primary">Go to Dashboard</a>
                <a href="#" onclick="event.preventDefault(); document.getElementById('navbar-logout-form').submit();" class="btn btn-outline">Logout</a>
             @else
                <a href="{{ route('login') }}" class="btn btn-primary">Sign in</a>
                <a href="#" class="btn btn-outline">Vip community</a>
            @endif
        </div>
        
         @php
                        // Define cart URL. If guest, it goes to login. If logged in, to cart page.
                        $cartUrl = $isAuthenticated ? route('pages.cart.index', app()->getLocale()) : route('login');
                        // Get cart count only if a user is logged in
                        $cartCount = $isAuthenticated ? \App\Models\ShopCartItem::where('user_id', $currentUser->id)->count() : 0;
                    @endphp

                    <a href="{{ $cartUrl }}" class="cart-icon-wrapper">
                        <i data-lucide="shopping-cart" style="color: var(--dark-color);"></i>
                        @if($cartCount > 0)
                            <span class="cart-count">{{ $cartCount }}</span>
                        @endif
                    </a>
                    
    </div>
</div>