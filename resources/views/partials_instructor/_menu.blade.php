<div class="sidebar-header">
    <a href="{{ route('instructor.dashboard.index', app()->getLocale()) }}">
        <img src="{{ asset('public/assets/img/TCW White 2.png') }}" alt="CertainWay Logo" class="logo">
    </a>
</div>

<nav class="sidebar-nav">
    {{-- Main Navigation --}}
    <div class="nav-section">
        <span class="nav-section-title">Main</span>
        <ul>
            <li>
                <a href="{{ route('instructor.dashboard.index', app()->getLocale()) }}"
                    class="{{ Request::routeIs('instructor.dashboard.index') ? 'active' : '' }}">
                    <i data-lucide="pie-chart"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
    <a href="{{ route('instructor.conversations.index', app()->getLocale()) }}"
        class="{{ Request::is(app()->getLocale() . '/instructor/conversations*') ? 'active' : '' }}">
        {{-- تم تغيير الأيقونة هنا --}}
        <i data-lucide="download"></i>
        <span>Inbox</span> {{-- يمكنك تغيير النص إلى Inbox ليتطابق --}}
    </a>
</li>

<li>
    <a href="{{ route('instructor.student.student_list', app()->getLocale()) }}"
        class="{{ Request::is(app()->getLocale() . '/instructor/student*') ? 'active' : '' }}">
        <i data-lucide="users"></i>
        <span>Users</span>
    </a>
</li>

            
            @can('manage course')
<li>
    <a href="{{ route('instructor.course.course_list', app()->getLocale()) }}"
        class="{{ Request::is(app()->getLocale() . '/instructor/course*') ? 'active' : '' }}">
        <i data-lucide="book-open-check"></i>
        <span>Programmes</span> {{-- تم التغيير هنا --}}
    </a>
</li>

<li>
    <a href="{{ route('instructor.master-mind.index', app()->getLocale()) }}"
        class="{{ Request::is(app()->getLocale() . '/instructor/master-mind*') ? 'active' : '' }}">
        <img src="{{ asset('public/assets/img/183.svg') }}" alt="Master mind icon" class="nav-icon">
        <span>Master mind</span>
    </a>
</li>

<li>
    {{-- =============================================== --}}
    {{-- =============  تم تصحيح اسم المسار هنا  ============= --}}
    {{-- =============================================== --}}
    <a href="{{ route('instructor.tcw-media.index', app()->getLocale()) }}"
        class="{{ Request::is(app()->getLocale() . '/instructor/tcw-media*') ? 'active' : '' }}">
        <img src="{{ asset('public/assets/img/Group.svg') }}" alt="TCW media icon" class="nav-icon">
        <span>TCW media</span>
    </a>
</li>


            @endcan
            <!--@can('manage enrollments')-->
            <!--    <li>-->
            <!--        <a href="{{ route('instructor.enroll.enroll_list', app()->getLocale()) }}"-->
            <!--            class="{{ Request::is(app()->getLocale() . '/instructor/enroll*') ? 'active' : '' }}">-->
            <!--            <i data-lucide="user-check"></i>-->
            <!--            <span>Enrollments</span>-->
            <!--        </a>-->
            <!--    </li>-->
            <!--@endcan-->
            <!-- @can('manage student')-->
            <!--    <li>-->
            <!--        <a href="{{ route('instructor.student.student_list', app()->getLocale()) }}"-->
            <!--            class="{{ Request::is(app()->getLocale() . '/instructor/student*') ? 'active' : '' }}">-->
            <!--            <i data-lucide="users"></i>-->
            <!--            <span>Students</span>-->
            <!--        </a>-->
            <!--    </li>-->
            <!--@endcan-->
            <!-- <li>-->
            <!--    <a href="{{ route('instructor.conversation.index', app()->getLocale()) }}"-->
            <!--        class="{{ Request::is(app()->getLocale() . '/instructor/conversation*') ? 'active' : '' }}">-->
            <!--        <i data-lucide="message-square"></i>-->
            <!--        <span>Conversations</span>-->
            <!--    </a>-->
            <!--</li>-->
        </ul>
         <div class="nav-section">
        <span class="nav-section-title">Account</span>
        <ul>
            <li>
                <a href="{{ route('instructor.profile_setup', app()->getLocale()) }}">
                    <i data-lucide="settings"></i>
                    <span>Profile Settings</span>
                </a>
            </li>
            <li>
                <a href="#" class="logout"
                    onclick="event.preventDefault(); document.getElementById('instructor-logout-form').submit();">
                    <i data-lucide="log-out"></i>
                    <span>Log out</span>
                </a>
                <form id="instructor-logout-form" action="{{ route('instructor.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
    </div>
    </div>
    
    <!--{{-- Management Section --}}-->
    <!--<div class="nav-section">-->
    <!--    <span class="nav-section-title">Management</span>-->
    <!--    <ul>-->
    <!--        <li>-->
    <!--            <a href="{{ route('instructor.withdraw_requests', app()->getLocale()) }}">-->
    <!--                <i data-lucide="landmark"></i>-->
    <!--                <span>Withdraw Requests</span>-->
    <!--            </a>-->
    <!--        </li>-->
    <!--        <li>-->
    <!--            <a href="{{ route('instructor.ai.assistant', app()->getLocale()) }}">-->
    <!--                <i data-lucide="sparkles"></i>-->
    <!--                <span>AI Assistant</span>-->
    <!--            </a>-->
    <!--        </li>-->
    <!--    </ul>-->
    <!--</div>-->

    {{-- Settings Section (at the bottom) --}}
   
</nav>