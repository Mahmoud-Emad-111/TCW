@extends('layout.student')
@section('title', 'Dashboard')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.3.3/dist/css/datepicker.min.css">
@push('styles')
<style>
    .dashboard-layout { display: grid; grid-template-columns: 1fr 350px; gap: 2rem; align-items: start; }
    .main-column, .profile-sidebar { display: flex; flex-direction: column; gap: 2rem; }
    .card { background-color: #fff; border-radius: 1.25rem; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.04); }
    
    /* Live Event Banner */
    .live-event-banner { position: relative; border-radius: 1.25rem; overflow: hidden; color: #fff; padding: 2rem; min-height: 250px; display: flex; flex-direction: column; justify-content: center; }
    .live-event-banner .banner-bg { position: absolute; top:0; left:0; width:100%; height:100%; object-fit: cover; z-index: 1; }
    .live-event-banner .banner-overlay { position: absolute; top:0; left:0; width:100%; height:100%; background: linear-gradient(90deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.1) 100%); z-index: 2; }
    .banner-content { position: relative; z-index: 3; }
    .banner-content .meta { display: flex; align-items: center; gap: 1rem; font-size: 0.875rem; opacity: 0.9; }
    .banner-content h2 { font-size: 2rem; font-weight: 700; margin: 1rem 0; max-width: 60%; line-height: 1.3; }
    .btn-join-now { background: #fff; color: #1a202c; padding: 0.75rem 1.5rem; border-radius: 99px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; }
    
    /* Section Headers */
    .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
    .section-header h3 { font-size: 1.25rem; font-weight: 600; }
    .see-all-link { color: #B7924F; text-decoration: none; font-weight: 500; }
    .carousel-controls { display:flex; gap: 0.5rem; }
    .carousel-controls button { background-color: #fff; border: 1px solid #eef2f6; border-radius: 50%; width: 32px; height: 32px; cursor: pointer; display:flex; justify-content:center; align-items:center; }
    
    /* Continue Watching Cards */
    .continue-watching-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
    .lesson-card { border: 1px solid #f1f5f9; border-radius: 1rem; overflow: hidden; background-color: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .lesson-card .thumbnail { height: 150px; background-size: cover; background-position: center; position:relative; }
    .lesson-card .info { padding: 1rem; }
    .lesson-card .info .tag { background-color: #F9F8F4; color: #B7924F; font-size: 0.75rem; padding: 2px 8px; border-radius: 6px; display: inline-block; margin-bottom: 0.75rem; }
    .lesson-card .info h4 { font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem; }
    .lesson-card .info .duration { font-size: 0.875rem; color: #94a3b8; }
    .lesson-card .instructor { display: flex; align-items: center; gap: 0.5rem; padding: 1rem; border-top: 1px solid #f1f5f9; }
    .lesson-card .instructor img { width: 24px; height: 24px; border-radius: 50%; }
    .lesson-card .instructor span { font-size: 0.875rem; font-weight: 500; }


    /* Profile Sidebar */
    .profile-card { text-align: center; }
    .profile-header { display:flex; justify-content:flex-end; gap:0.5rem; margin-bottom:1rem; }
    .profile-header button { background:none; border:none; color: #94a3b8; cursor:pointer; }
    .profile-avatar-wrapper { position: relative; width: 100px; height: 100px; margin: 0 auto 1rem; }
    .profile-avatar { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 4px solid #fff; box-shadow: 0 0 0 4px #B7924F; }
    .profile-card h4 { font-size: 1.25rem; font-weight: 600; }
    .profile-card p { color: #64748b; margin-bottom: 1.5rem; font-size: 0.875rem; }
    .profile-stats { display: flex; justify-content: space-around; text-align: center; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; padding: 1rem 0; margin-bottom: 1.5rem; }
    .stat-item .value { font-size: 1.25rem; font-weight: 700; }
    .stat-item .title { font-size: 0.75rem; color: #94a3b8; }
    .profile-chart-container { height: 150px; }
    
    .mentor-section .section-header { margin-bottom: 1.5rem; }
    .mentor-card { display: flex; justify-content: space-between; align-items: center; }
    .mentor-info { display: flex; align-items: center; gap: 0.75rem; }
    .mentor-info img { width: 40px; height: 40px; border-radius: 50%; }
    .mentor-info .name { font-weight: 600; }
    .mentor-info .role { font-size: 0.8rem; color: #64748b; }
    .btn-contact { background-color: #1a202c; color: #fff; border: none; padding: 0.5rem 1rem; border-radius: 99px; font-size: 0.8rem; font-weight: 500; }  /* =============================================== */
    /* ===      NEW NOTIFICATION DROPDOWN STYLES   === */
    /* =============================================== */
    .profile-header { position: relative; } /* Make header a positioning context */
    .notifications-dropdown {
        position: absolute;
        top: 100%; /* Position below the header */
        right: 0;
        width: 380px;
        background-color: #fff;
        border-radius: 1rem;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
        border: 1px solid #f1f5f9;
        z-index: 100;
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: all 0.2s ease-in-out;
    }
    .notifications-dropdown.is-open {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    .dropdown-header { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem; border-bottom: 1px solid #f1f5f9; }
    .dropdown-header h3 { font-size: 1.25rem; font-weight: 600; margin:0; }
    .dropdown-body { max-height: 400px; overflow-y: auto; }
    .notification-group-title {
        padding: 0.5rem 1.5rem;
        font-size: 0.8rem;
        font-weight: 600;
        color: #94a3b8;
        background-color: #f8fafc;
    }
    .notification-item { display: flex; align-items: flex-start; gap: 1rem; padding: 1.5rem; border-bottom: 1px solid #f1f5f9; }
    .notification-item:last-child { border-bottom: none; }
    .notification-icon { width: 40px; height: 40px; border-radius: 50%; background-color: #f8fafc; display: flex; justify-content: center; align-items: center; flex-shrink:0; }
    .notification-content { flex-grow: 1; }
    .notification-content p { margin: 0; font-weight: 500; }
    .notification-content .meta { font-size: 0.8rem; color: #94a3b8; }
    .notification-time { font-size: 0.8rem; color: #94a3b8; flex-shrink:0; }
    
     /* =============================================== */
    /* ===      NEW CALENDAR DROPDOWN STYLES       === */
    /* =============================================== */
    .calendar-dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        width: 320px; /* A good width for a calendar */
        background-color: #fff;
        border-radius: 1rem;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
        border: 1px solid #f1f5f9;
        z-index: 100;
        padding: 1rem;
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: all 0.2s ease-in-out;
    }
    .calendar-dropdown.is-open {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    /* Custom styles for the datepicker inside the dropdown */
    .datepicker-header .datepicker-title { font-size: 1.1rem; font-weight: 600; }
    .datepicker-cell.selected { background-color: var(--primary-color) !important; }
    .datepicker-cell.today { background-color: #f0f0f0 !important; }
    
    
     /* ======================================= */
    /* ======== CORRECTED PROGRAMMES TABLE STYLES ======== */
    /* ======================================= */
    .programmes-table table {
        width: 100%;
        border-collapse: separate; /* Use separate to allow spacing */
        border-spacing: 0 1rem; /* Vertical spacing between rows */
    }
    .programmes-table th {
        color: #94a3b8;
        font-size: 0.75rem;
        text-transform: uppercase;
        padding-bottom: 0.5rem;
        text-align: left;
        font-weight: 500;
    }
    .programmes-table td {
        padding: 1rem 0;
        vertical-align: middle;
    }
    /* Remove the default border and add one only for all but the last row */
    .programmes-table tbody tr:not(:last-child) td {
        border-bottom: 1px solid #f1f5f9;
    }

    .instructor-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .instructor-info img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
    }
    .instructor-info strong {
        font-weight: 600;
    }
    .instructor-info small {
        color: #64748b;
        font-size: 0.8rem;
    }

    .btn-show-lessons {
        background-color: #F9F8F4;
        color: #B792F4;
        padding: 0.6rem 1.25rem;
        border-radius: 99px;
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 600;
        text-align: center;
    }
    
    
</style>
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<div class="dashboard-layout">
    <div class="main-column">
        {{-- Live Event Banner --}}
@if($featuredEvent)
    <div class="live-event-banner">
        {{-- Use the course image for the banner background --}}
        <img src="{{ optional($featuredEvent->course)->image_url ?? asset('public/assets/img/placeholder.jpg') }}" class="banner-bg" alt="">
        <div class="banner-overlay"></div>
        <div class="banner-content">
            <div class="meta">
                <span><i data-lucide="calendar"></i> {{ $featuredEvent->scheduled_at->format('l, j M Y') }}</span>
                <span><i data-lucide="clock"></i> {{ \Carbon\Carbon::parse($featuredEvent->starts_at)->format('h:i') }} - {{ \Carbon\Carbon::parse($featuredEvent->ends_at)->format('h:i A') }}</span>
            </div>
            <h2>{{ $featuredEvent->title }}</h2>
            
            {{-- The button links to the meeting link from the database --}}
            <a href="{{ $featuredEvent->meeting_link }}" target="_blank" class="btn-join-now">
                {{-- Change button text based on event status --}}
                {{ $featuredEvent->status == 'upcoming' ? 'Join now' : 'Watch Recording' }}
                <i data-lucide="play-circle"></i>
            </a>
        </div>
    </div>
@endif

        {{-- Continue Watching --}}
        <div class="continue-watching-section">
            <div class="section-header">
                <h3>Continue Watching</h3>
                <div class="carousel-controls">
                    <button><i data-lucide="chevron-left"></i></button>
                    <button><i data-lucide="chevron-right"></i></button>
                </div>
            </div>
            <div class="continue-watching-grid">
                @forelse($continueWatchingLessons as $lesson)
                <div class="lesson-card">
                    <div class="thumbnail" style="background-image: url('{{ asset('public/assets/img/placeholder.jpg') }}')"></div>
                    <div class="info">
                        <span class="tag">Lesson {{ $loop->iteration }}</span>
                        <h4>{{ $lesson->lecture_title }}</h4>
                        <span class="duration">{{ $lesson->duration ?? '2h : 30m' }}</span>
                    </div>
                    <div class="instructor">
                        <img src="{{ optional($lesson->course->instructor->user)->image_url }}">
                        <span>{{ optional($lesson->course->instructor->user)->name }}</span>
                    </div>
                </div>
                @empty
                <p>Start watching lessons to see them here.</p>
                @endforelse
            </div>
        </div>

        {{-- My Programmes --}}
         <div class="programmes-section card">
        <div class="section-header">
            <h3>My Programme's</h3>
            <a href="{{ route('student.programmes.index', app()->getLocale()) }}" class="see-all-link">See All</a>
        </div>
        <div class="table-responsive">
            <table class="programmes-table">
                <thead>
                    <tr>
                         <th style="width: 45%;">PROGRAMME NAME</th>
                    <th style="width: 15%;">DETAILS</th>
                    <th style="width: 20%;">PROCESS</th>
                    <th style="width: 20%;" class="text-end">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myProgrammes as $course)
                    <tr>
                        <td>
                             <div class="instructor-info">
                                <img src="{{ optional($course->instructor->user)->image_url ?? asset('public/assets/img/author-nav.jpg') }}">
                                <div>
                                    <strong>{{ $course->title }}</strong><br>
                                    <small>{{ optional($course->instructor->user)->name }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{-- Add your logic for watched lessons here --}}1/{{ $course->lessons_count }} Watched</td>
                        <td>{{ $course->slug }}</td>
                        <td class="text-end">
                            <a href="{{ route('student.programmes.show', [app()->getLocale(), $course->id]) }}" class="btn-show-lessons">SHOW LESSONS</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">You are not enrolled in any programmes yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    </div>

    <aside class="profile-sidebar">
        <div class="card profile-card">
            <div class="profile-header">
                <button id="calendarBtn"><i data-lucide="calendar"></i></button>
                <button id="notificationBtn"><i data-lucide="bell"></i></button>
                
                <!-- =============================================== -->
                <!-- ===        NOTIFICATIONS DROPDOWN HTML      === -->
                <!-- =============================================== -->
                <div id="notificationDropdown" class="notifications-dropdown">
                    <div class="dropdown-header">
                        <h3>Notification</h3>
                        <button><i data-lucide="bell"></i></button>
                    </div>
                    <div class="dropdown-body">
                        @php
                            // Manually create groups for display logic
                            $groupedNotifications = [];
                            $today = \Carbon\Carbon::now()->format('l');
                            $yesterday = \Carbon\Carbon::now()->subDay()->format('l');

                            foreach($notifications as $day => $items) {
                                if($day === $today) $groupedNotifications['Today'] = $items;
                                elseif($day === $yesterday) $groupedNotifications['Yesterday'] = $items;
                                else $groupedNotifications['Last week'][] = $items;
                            }
                            if(isset($groupedNotifications['Last week'])) {
                                $groupedNotifications['Last week'] = collect($groupedNotifications['Last week'])->flatten();
                            }
                        @endphp
                        @forelse($groupedNotifications as $groupName => $items)
                        <div class="notification-group">
                            <h4 class="notification-group-title">{{ $groupName }}</h4>
                            @foreach($items as $notification)
                            <div class="notification-item">
                                <div class="notification-icon"><i data-lucide="file-text"></i></div>
                                <div class="notification-content">
                                    <p>{{ $notification->title }}</p>
                                    <span class="meta">{{ Str::limit($notification->description, 30) }}</span>
                                </div>
                                <div class="notification-time">{{ $notification->created_at->format('h:i A') }}</div>
                            </div>
                            @endforeach
                        </div>
                        @empty
                        <p class="p-4 text-center">You have no notifications.</p>
                        @endforelse
                    </div>
                </div>
                
                 <div id="calendarDropdown" class="calendar-dropdown">
                    <div id="calendar-container"></div>
                </div>
                
            </div>
            
            <div class="profile-avatar-wrapper">
                <img src="{{ $student->image_url }}" alt="{{ $student->name }}" class="profile-avatar">
            </div>
            <h4>Good Morning, {{ explode(' ', $student->name)[0] }}</h4>
            <p>Continue Your Journey And Achieve Your Target</p>
            
            <div class="profile-stats">
                <div class="stat-item"><div class="value">{{ $profileData['notifications_count'] }}</div><div class="title">Notification</div></div>
                <div class="stat-item"><div class="value">{{ $profileData['points'] }}</div><div class="title">Points</div></div>
                <div class="stat-item"><div class="value">{{ $profileData['rewards'] }}</div><div class="title">Rewards</div></div>
            </div>
            <div class="profile-chart-container">
                <canvas id="profileWeeklyChart"></canvas>
            </div>
        </div>
        
     @if($primaryMentor)
        <div class="card mentor-section">
            <div class="section-header">
                <h3>Your Mentor</h3>
                <button><i data-lucide="plus"></i></button>
            </div>
            <div class="mentor-card">
                <div class="mentor-info">
                    <img src="{{ optional($primaryMentor->user)->image_url }}">
                    <div>
                        <p class="name">{{ optional($primaryMentor->user)->name }}</p>
                        <span class="role">Mentor</span>
                    </div>
                </div>
                <button class="btn-contact">Contact Now</button>
            </div>
        </div>
        @endif
    </aside>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.3.3/dist/js/datepicker.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // JS for the weekly progress chart in the profile sidebar
        const ctx = document.getElementById('profileWeeklyChart');
        if (ctx) {
            const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 150);
            gradient.addColorStop(0, 'rgba(183, 146, 79, 0.2)');
            gradient.addColorStop(1, 'rgba(183, 146, 79, 0)');
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Hours',
                        data: [10, 20, 23, 18, 22, 15, 12], // Dummy data
                        fill: true,
                        backgroundColor: gradient,
                        borderColor: '#B7924F',
                        tension: 0.4,
                        pointRadius: 0,
                        pointHoverRadius: 8,
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: '#B7924F',
                        pointHoverBorderWidth: 2,
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { display: false }, x: { grid: { display: false } } }
                }
            });
        }
         const notificationBtn = document.getElementById('notificationBtn');
    const dropdown = document.getElementById('notificationDropdown');

    if (notificationBtn && dropdown) {
        notificationBtn.addEventListener('click', function(event) {
            event.stopPropagation(); // Prevent the window click from closing it immediately
            dropdown.classList.toggle('is-open');
        });

        // Close dropdown if clicking anywhere else on the page
        window.addEventListener('click', function(event) {
            if (!dropdown.contains(event.target) && !notificationBtn.contains(event.target)) {
                dropdown.classList.remove('is-open');
            }
        });
    }
    
     // ===============================================
    // ===      NEW CALENDAR DROPDOWN LOGIC        ===
    // ===============================================
    const calendarBtn = document.getElementById('calendarBtn');
    const calendarDropdown = document.getElementById('calendarDropdown');
    const calendarContainer = document.getElementById('calendar-container');

    if (calendarBtn && calendarDropdown && calendarContainer) {
        // Initialize the datepicker inside the container
        const datepicker = new Datepicker(calendarContainer, {
            autohide: false,
            todayHighlight: true,
        });

        // Toggle visibility on button click
        calendarBtn.addEventListener('click', function(event) {
            event.stopPropagation();
            // Close notification dropdown if it's open
            if (notificationDropdown) notificationDropdown.classList.remove('is-open');
            calendarDropdown.classList.toggle('is-open');
        });
    }

    // --- Global click listener to close both dropdowns ---
    window.addEventListener('click', function(event) {
        // Close Notification Dropdown
        if (notificationDropdown && !notificationDropdown.contains(event.target) && !notificationBtn.contains(event.target)) {
            notificationDropdown.classList.remove('is-open');
        }
        // Close Calendar Dropdown
        if (calendarDropdown && !calendarDropdown.contains(event.target) && !calendarBtn.contains(event.target)) {
            calendarDropdown.classList.remove('is-open');
        }
    });
    
    });
</script>
@endpush