@extends('layout.student')
@section('title', 'Events')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.3.3/dist/css/datepicker.min.css">
<style>
    .events-page { background-color: #F9FAFB; padding: 2rem; }
    .page-layout { display: grid; grid-template-columns: 1fr 350px; gap: 2rem; align-items: start; }
    .main-column, .sidebar-column { display: flex; flex-direction: column; gap: 2.5rem; }
    .card { background-color: #fff; border-radius: 1.25rem; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.04); }

    /* Live Event Banner */
    .live-event-banner { position: relative; border-radius: 1.25rem; overflow: hidden; color: #fff; padding: 2rem; min-height: 250px; display: flex; flex-direction: column; justify-content: center; }
    .live-event-banner .banner-bg { position: absolute; top:0; left:0; width:100%; height:100%; object-fit: cover; z-index: 1; }
    .live-event-banner .banner-overlay { position: absolute; top:0; left:0; width:100%; height:100%; background: linear-gradient(90deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.1) 100%); z-index: 2; }
    .banner-content { position: relative; z-index: 3; }
    .banner-content .meta { display: flex; align-items: center; gap: 1rem; font-size: 0.875rem; opacity: 0.9; }
    .banner-content h2 { font-size: 2rem; font-weight: 700; margin: 1rem 0; max-width: 70%; line-height: 1.3; }
    .btn-join-now { background: #fff; color: #1a202c; padding: 0.75rem 1.5rem; border-radius: 99px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; }
    
    /* Upcoming Events Section */
    .upcoming-events-section h2 { font-size: 1.5rem; font-weight: 700; color: #1a202c; margin-bottom: 1.5rem; }
    .events-list { display: flex; flex-direction: column; gap: 1rem; }
    .event-card { display: flex; align-items: center; gap: 1.5rem; background-color: #fff; padding: 1.5rem; border-radius: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .event-date { text-align: center; flex-shrink: 0; background-color: #f8fafc; padding: 0.75rem; border-radius: 0.75rem; }
    .event-date .day { font-size: 1.25rem; font-weight: 600; color: #1a202c; }
    .event-date .month { font-size: 0.875rem; color: #64748b; }
    .event-details { flex-grow: 1; }
    .event-details .meta { display: flex; align-items: center; gap: 0.5rem; color: #94a3b8; font-size: 0.8rem; margin-bottom: 0.5rem; }
    .event-details h4 { font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem; }
    .event-details p { color: #475569; margin-bottom: 1rem; line-height: 1.6; }
    .instructor-info { display: flex; align-items: center; gap: 0.5rem; }
    .instructor-info img { width: 24px; height: 24px; border-radius: 50%; }
    .instructor-info span { font-size: 0.875rem; font-weight: 500; }
    .event-action { flex-shrink: 0; }
    .btn-alert { background-color: #fff; color: #B7924F; border: 1px solid #F9F8F4; padding: 0.6rem 1.2rem; border-radius: 99px; font-weight: 500; cursor: pointer; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    .btn-alert.cancel { background-color: #F9F8F4; color: #B7924F; }

    /* Sidebar Styles */
    /* ... (Calendar styles from previous answer) ... */
    .past-events-list { display: flex; flex-direction: column; gap: 1.5rem; }
    .past-events-list .event-item .tag { display: inline-block; background-color: #dcfce7; color: #16a34a; font-size: 0.7rem; padding: 2px 8px; border-radius: 4px; font-weight: 600; margin-bottom: 0.5rem; }
    .past-events-list .event-item h4 { font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem; }
    .past-events-list .event-item .meta { display: flex; align-items: center; gap: 1rem; font-size: 0.75rem; color: #94a3b8; }
</style>
@endpush

@section('content')
<div class="events-page">
    <div class="page-layout">
        <div class="main-column">
            @if($featuredEvent)
            <div class="live-event-banner">
                <img src="{{ optional($featuredEvent->course)->image_url ?? asset('public/assets/img/placeholder.jpg') }}" class="banner-bg" alt="">
                <div class="banner-overlay"></div>
                <div class="banner-content">
                    <div class="meta">
                        <span><i data-lucide="calendar"></i> {{ $featuredEvent->scheduled_at->format('l, j M Y') }}</span>
                        <span><i data-lucide="clock"></i> {{ \Carbon\Carbon::parse($featuredEvent->starts_at)->format('h:i') }} - {{ \Carbon\Carbon::parse($featuredEvent->ends_at)->format('h:i A') }}</span>
                    </div>
                    <h2>{{ $featuredEvent->title }}</h2>
                    <a href="{{ $featuredEvent->meeting_link }}" target="_blank" class="btn-join-now">Join now <i data-lucide="play-circle"></i></a>
                </div>
            </div>
            @endif

            <div class="upcoming-events-section">
                <h2>Upcoming Events</h2>
                <div class="events-list">
                    @forelse($upcomingEvents as $event)
                    <div class="event-card">
                        <div class="event-date">
                            <div class="day">{{ $event->scheduled_at->format('d') }}</div>
                            <div class="month">{{ $event->scheduled_at->format('M') }}</div>
                        </div>
                        <div class="event-details">
                            <h4>{{ $event->title }}</h4>
                            <p>{{ Str::limit($event->description, 100) }}</p>
                             <div class="meta"><i data-lucide="video"></i> Zoom</div>
                            <div class="instructor-info">
                                <img src="{{ optional($event->instructor)->image_url ?? asset('public/assets/img/author-nav.jpg') }}">
                                <span>{{ optional($event->instructor)->name }}</span>
                            </div>
                        </div>
                        <div class="event-action">
                             {{-- Add logic here to check if user has set an alert --}}
                            @if($loop->first)
                                <button class="btn-alert cancel"><i data-lucide="bell-off"></i> Cancel Alert</button>
                            @else
                                <button class="btn-alert"><i data-lucide="bell-plus"></i> Get Alert</button>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="card"><p>No other upcoming events.</p></div>
                    @endforelse
                </div>
            </div>
        </div>

        <aside class="sidebar-column">
            <div class="card">
                <div id="calendar-container"></div>
            </div>
            <div class="card">
                <h3>Past Events</h3>
                <div class="past-events-list">
                    @forelse($pastEvents as $event)
                    <div class="event-item">
                        <span class="tag">Live recorded</span>
                        <h4>{{ $event->title }}</h4>
                        <p>{{ Str::limit($event->description, 80) }}</p>
                        <div class="meta">
                            <span><i data-lucide="calendar"></i> {{ $event->scheduled_at->format('l, j M Y') }}</span>
                            <span><i data-lucide="user"></i> {{ optional($event->instructor)->name }}</span>
                        </div>
                    </div>
                    @empty
                    <p>No past events found.</p>
                    @endforelse
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.3.3/dist/js/datepicker.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Calendar
    const calendarEl = document.getElementById('calendar-container');
    if (calendarEl) {
        new Datepicker(calendarEl, { /* ... options from previous answer ... */ });
    }
});
</script>
@endpush