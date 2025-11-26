<div class="sidebar-header">
    <a href="{{ route('student.dashboard', app()->getLocale()) }}">
        <img src="{{ asset('public/assets/img/TCW White 2.png') }}" alt="CertainWay Logo" class="logo">
    </a>
</div>

<nav class="sidebar-nav">
    {{-- Main Navigation for Student --}}
    <div class="nav-section">
        <span class="nav-section-title">Overview</span>
        <ul>
            <li>
                <a href="{{ route('student.dashboard', app()->getLocale()) }}"
                    class="{{ Request::routeIs('student.dashboard') ? 'active' : '' }}">
                    <i data-lucide="pie-chart"></i>
                    <span>Dashboard</span>
                </a>
            </li>
<li>
    <a href="{{ route('student.events.index', app()->getLocale()) }}" 
       class="{{ Request::routeIs('student.events.index') ? 'active' : '' }}">
        <i data-lucide="calendar-days"></i> 
        <span>Events</span>
    </a>
</li>
<li>
    <a href="{{ route('student.messages.index', app()->getLocale()) }}" 
       class="{{ Request::is(app()->getLocale() . '/student/messages*') ? 'active' : '' }}">
        <i data-lucide="inbox"></i> 
        <span>Inbox</span>
    </a>
</li>
<li>
    <a href="{{ route('student.programmes.index', app()->getLocale()) }}" 
       class="{{ Request::routeIs('student.programmes.index') ? 'active' : '' }}">
        <i data-lucide="book-open-check"></i> 
        <span>Programmes</span>
    </a>
</li>
<li>
    <a href="{{ route('student.tasks.index', app()->getLocale()) }}" 
       class="{{ Request::routeIs('student.tasks.index') ? 'active' : '' }}">
        <i data-lucide="check-square"></i> 
        <span>Task</span>
    </a>
</li>
 <li>
    <a href="{{ route('student.payments.index', app()->getLocale()) }}" 
       class="{{ Request::routeIs('student.payments.index') ? 'active' : '' }}">
        <i data-lucide="dollar-sign"></i> 
        <span>Payments</span>
    </a>
</li>
  <li>
    <a href="{{ route('student.master-mind.index', app()->getLocale()) }}"
       class="{{ Request::is(app()->getLocale() . '/student/master-mind*') ? 'active' : '' }}">
        <img src="{{ asset('public/assets/img/184.png') }}" alt="Master mind icon" class="nav-icon">
        <span>Master mind</span>
    </a>
</li>
<li>
    <a href="{{ route('student.tcw-media.index', app()->getLocale()) }}"
       class="{{ Request::is(app()->getLocale() . '/student/tcw-media*') ? 'active' : '' }}">
        <img src="{{ asset('public/assets/img/Group.svg') }}" alt="TCW media icon" class="nav-icon">
        <span>TCW media</span>
    </a>
</li>
        </ul>
    </div>

    {{-- Account Section --}}
    <div class="nav-section">
        <span class="nav-section-title">Account</span>
        <ul>
            <li>
                <a href="#"> {{-- Replace '#' with student settings route --}}
                    <i data-lucide="settings"></i>
                    <span>Setting</span>
                </a>
            </li>
            <li>
                <a href="#" class="logout"
                    onclick="event.preventDefault(); document.getElementById('student-logout-form').submit();">
                    <i data-lucide="log-out"></i>
                    <span>Log out</span>
                </a>
                <form id="student-logout-form" action="{{ route('student.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
    </div>
</nav>