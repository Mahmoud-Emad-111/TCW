<style>
    /* General Resets and Body Styles */
    /* General Resets and Body Styles */
    /* General Resets and Body Styles */
    :root {
        --sidebar-bg: #FFFFFF;
        --main-bg: #FFFFFF;
        ;
        /* A slightly off-white background */
        --card-bg: #FFFFFF;
        --text-primary: #1C1C1C;
        --text-secondary: #9E9E9E;
        --active-bg: #F9F8F4;
        --active-text: #B7924F;
        /* Golden color from Figma */
        --logout-text: #C94B4B;
        /* Red color from Figma */
        --border-color: #F1F1F1;
        --font-family: 'Lato', 'Poppins', sans-serif;
        /* Font from Figma */
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: var(--font-family);
        background-color: var(--main-bg);
        color: var(--text-primary);
    }

    /* Main Layout */
    .admin-layout {
        display: flex;
    }

    .sidebar {
        width: 250px;
        background-color: var(--sidebar-bg);
        border-right: 1px solid var(--border-color);
        box-shadow: 0px 14px 42px rgba(8, 15, 52, 0.06);
        height: 100vh;
        display: flex;
        flex-direction: column;
        position: fixed;
        top: 0;
        left: 0;
        padding: 0;
    }

    .main-content-wrapper {
        flex-grow: 1;
        margin-left: 250px;
        display: flex;
        flex-direction: column;
    }

    .content {
        padding: 2rem;
    }

    /* Sidebar Styling - Updated to match Figma */
    .sidebar-header {
        padding: 2rem 1.5rem 1rem 1.5rem;
        text-align: center;
        border-bottom: none;
    }

    .sidebar-header .logo {
        max-width: 130px;
        height: auto;
    }

    .sidebar-nav {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 1rem 0;
        overflow-y: auto;
        /* Add scroll if content is too long */
    }

    .nav-section {
        padding: 0 1rem;
    }

    /* ================== التعديل هنا ================== */
    .nav-section-title {
        color: var(--text-secondary);
        /* #9E9E9E */
        padding: 0 0.5rem;
        margin: 1.5rem 0 0.5rem 0;
        display: block;
        font-family: 'Lato', sans-serif;
        /* الخط المحدد */
        font-size: 14px;
        /* حجم الخط المحدد */
        font-weight: 400;
        /* وزن الخط العادي */
        text-transform: none;
        /* إلغاء خاصية الحروف الكبيرة */
    }

    /* ================================================ */

    .nav-section-title:first-child {
        margin-top: 0;
    }


    .sidebar-nav ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar-nav ul li a {
        display: flex;
        align-items: center;
        padding: 0.8rem 1rem;
        margin-bottom: 0.25rem;
        text-decoration: none;
        color: var(--text-primary);
        font-size: 16px;
        font-weight: 400;
        border-radius: 8px;
        transition: all 0.2s ease-in-out;
        gap: 12px;
    }

    .sidebar-nav ul li a:hover {
        background-color: var(--active-bg);
        color: var(--active-text);
    }

    .sidebar-nav ul li a:hover i {
        color: var(--active-text);
    }


    .sidebar-nav ul li a.active {
        background-color: var(--active-bg);
        color: var(--active-text);
        font-weight: 700;
    }

    .sidebar-nav ul li a.active i {
        color: var(--active-text);
    }

    .sidebar-nav ul li a i {
        width: 20px;
        height: 20px;
        color: #333333;
        stroke-width: 1.5;
        flex-shrink: 0;
    }

    .sidebar-nav ul li a.logout {
        color: var(--logout-text);
    }

    .sidebar-nav ul li a.logout:hover {
        color: var(--logout-text);
        background-color: rgba(201, 75, 75, 0.1);
    }

    .sidebar-nav ul li a.logout i {
        color: var(--logout-text);
    }

    /* Header Styling */
    .header {
        background-color: var(--card-bg);
        padding: 1rem 2rem;
        border-bottom: 1px solid var(--border-color);
    }

    .search-bar {
        position: relative;
        max-width: 400px;
    }

    .search-bar i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
        width: 20px;
        height: 20px;
    }

    .search-bar input {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 3rem;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-family: var(--font-family);
        font-size: 0.9rem;
        outline: none;
    }

    .search-bar input:focus {
        border-color: var(--active-text);
        box-shadow: 0 0 0 2px rgba(183, 146, 79, 0.2);
    }
</style>
<div class="sidebar-header">
    <a href="{{ route('dashboard.index', app()->getLocale()) }}">
        <img src="{{ asset('public/assets/img/TCW White 2.png') }}" alt="CertainWay Logo" class="logo">
    </a>
</div>

<nav class="sidebar-nav">
    <div class="nav-section">
        <span class="nav-section-title">overview</span>
        <ul>
            <li>
                <a href="{{ route('dashboard.index', app()->getLocale()) }}"
                    class="{{ Request::routeIs('dashboard.index') ? 'active' : '' }}">
                    <i data-lucide="pie-chart"></i>
                    <span>{{ trans('dashboard-menu-title') }}</span>
                </a>
            </li>

            <li>
                <a href="{{ route('events.list', app()->getLocale()) }}"
                    class="{{ Request::is(app()->getLocale() . '/admin/events*') ? 'active' : '' }}">
                    <i data-lucide="calendar-days"></i>
                    <span>Events</span>
                </a>
            </li>

            <li>
                <a href="{{ route('inbox.list', app()->getLocale()) }}"
                    class="{{ Request::routeIs('inbox.*') ? 'active' : '' }}">
                    <i data-lucide="inbox"></i>
                    <span>Inbox</span>
                </a>
            </li>
            <li>
                <a href="{{ route('users.list', app()->getLocale()) }}"
                    class="{{ Request::routeIs('users.*') ? 'active' : '' }}">
                    <i data-lucide="users"></i>
                    <span>Users</span>
                </a>
            </li>

            @can('manage course')
                <li>
                    <a href="{{ route('course.course_list', app()->getLocale()) }}"
                        class="{{ Request::is(app()->getLocale() . '/admin/course/list*') || Request::is(app()->getLocale() . '/admin/course/create*') ? 'active' : '' }}">
                        <i data-lucide="book-open-check"></i>
                        <span>{{ trans('Programmes') }}</span>
                    </a>
                </li>
            @endcan

<li>
    <a href="{{ route('tasks.list', app()->getLocale()) }}" 
       class="{{ Request::is(app()->getLocale().'/admin/tasks*') ? 'active' : '' }}">
        <i data-lucide="check-square"></i> 
        <span>Task</span>
    </a>
</li>

            <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<li>
    <a href="{{ route('payments.list', app()->getLocale()) }}" 
       class="{{ Request::is(app()->getLocale().'/admin/payments*') ? 'active' : '' }}">
        <img src="{{ asset('public/assets/img/189.svg') }}" class="nav-icon" alt="Payments">
        <span>Payments</span>
    </a>
</li>
            <li>
                <a href="{{ route('master-mind.list', app()->getLocale()) }}"
                    class="figma-nav-item {{ Request::is(app()->getLocale() . '/admin/master-mind*') ? 'active' : '' }}">

                    {{-- تم استبدال span الخاص بالأيقونة بهذا السطر --}}
                    <img src="{{ asset('public/assets/img/183 (1).svg') }}" alt="Master mind icon" class="nav-icon">

                    <span class="menu-text">Master mind</span>
                </a>
            </li>

            <li>
                <a href="{{ route('tcw-media.index', app()->getLocale()) }}"
                    class="figma-nav-item {{ Request::is(app()->getLocale() . '/admin/tcw-media*') ? 'active' : '' }}">

                    {{-- The icon span has been replaced with this img tag --}}
                    <img src="{{ asset('public/assets/img/Group.svg') }}" alt="TCW media icon" class="nav-icon">

                    <span class="menu-text">TCW media</span>
                </a>
            </li>

        </ul>









        {{-- Settings Section (at the bottom) --}}
        <div class="nav-section">
            <span class="nav-section-title">Setting</span>
            <ul>
<li>
    <a href="{{ route('settings.index', app()->getLocale()) }}" 
       class="{{ Request::is(app()->getLocale().'/admin/settings*') ? 'active' : '' }}">
        <i data-lucide="settings"></i> <span>Setting</span>
    </a>
</li>
                <li>
    {{-- Now, the onclick event calls our custom JavaScript function --}}
    <a href="#" class="logout" onclick="confirmLogout(event, 'logout-form')">
        <i data-lucide="log-out"></i>
        <span>Log out</span>
    </a>
    
    {{-- The form remains the same --}}
    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</li>

            </ul>
        </div>
</nav>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function confirmLogout(event, formId) {
        event.preventDefault(); // Prevent the default link behavior

        Swal.fire({
            title: 'Are you sure?',
            text: "You will be logged out of your account.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6', // Blue
            cancelButtonColor: '#d33',    // Red
            confirmButtonText: 'Yes, log me out!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            // This code runs AFTER the user clicks a button
            if (result.isConfirmed) {
                // If the user clicked "Yes", find the form by its ID and submit it
                document.getElementById(formId).submit();
            }
        });
    }
</script>
@endpush
