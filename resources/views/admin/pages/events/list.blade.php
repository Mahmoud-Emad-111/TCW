@extends('layout.new_app')
@section('title', 'Events')
@section('content')

<style>

    /* --- Variables --- */
    :root {
        --active-bg: #EAE6FF; 
        --active-text: #4F46E5; 
        --text-primary: #1f2937;
        --text-secondary: #718096;
        --card-bg: #ffffff;
        --border-color: #E2E8F0;
        --logout-text: #DC2626; 
    }

    /* --- Search Bar --- */
    .page-search-bar {
        background-color: #ffffff; 
        padding: 12px 18px; 
        border-radius: 8px; 
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05); 
        display: flex;
        align-items: center;
        border: 2px solid #e0e0e0; 
        margin-bottom: 25px; 
    }
    .page-search-bar i[data-lucide="search"] {
        color: #9ca3af; 
        margin-right: 15px; 
        font-size: 18px; 
        flex-shrink: 0; 
    }
    .page-search-bar input[type="text"] {
        flex-grow: 1; 
        border: none; 
        outline: none; 
        padding: 0;
        font-size: 16px;
        color: #1f2937; 
    }
    .page-search-bar input::placeholder {
        color: #a1a1aa; 
    }


    /* ------------------------------------------- */
    /* 1. تنسيق حاوية السلايدر (Slider Container) */
    /* ------------------------------------------- */
    .slider-wrapper {
        position: relative;
        max-width: 100%;
        margin-bottom: 25px;
        overflow: hidden; 
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    /* 2. تنسيق شريط الشرائح (Slides Track) */
    .slides-track {
        display: flex; /* مهم لعرض الشرائح جنبًا إلى جنب */
        transition: transform 0.5s ease-in-out; /* لتطبيق حركة التمرير */
    }

    /* 3. تنسيق كل شريحة (Banner Card) */
    .banner-card {
        min-width: 100%; /* يجب أن تأخذ كل العرض داخل شريط الشرائح */
        height: 300px; 
        display: flex;
        align-items: center;
        justify-content: flex-start; 
        color: white;
        padding: 30px;
        /* الخصائص المتعلقة بالصورة تم تمريرها بالـ inline style */
    }

    /* 4. تنسيق المحتوى داخل الشريحة */
    .banner-content {
        max-width: 800px;
        text-align: left;
        z-index: 5; /* لضمان ظهور المحتوى فوق طبقة التعتيم */
    }

    .banner-content h2 {
        font-size: 28px;
        font-weight: bold;
        margin: 10px 0 20px 0;
        line-height: 1.3;
    }

    .banner-info span {
        display: inline-flex;
        align-items: center;
        margin-right: 20px;
        font-size: 16px;
        font-weight: 500;
    }

    .banner-info i[data-lucide] {
        margin-right: 8px;
        font-size: 20px;
    }

    .join-now-btn {
        display: inline-flex;
        align-items: center;
        background-color: white;
        color: #333;
        padding: 10px 20px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: bold;
        transition: background-color 0.3s;
    }

    .join-now-btn:hover {
        background-color: #f0f0f0;
    }

    .join-now-btn i {
        margin-left: 8px;
    }

    /* 5. تنسيق نقاط التنقل (Paginator Dots) */
    .slider-dots {
        position: absolute;
        bottom: 15px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 8px;
        z-index: 10; 
    }

    .dot {
        width: 10px;
        height: 10px;
        background-color: rgba(255, 255, 255, 0.5);
        border-radius: 50%;
        cursor: pointer;
        transition: background-color 0.3s, transform 0.3s;
    }

    .dot.active {
        background-color: white;
        transform: scale(1.2);
    }


    /* --- Page Header & Controls --- */
    .page-subheader { 
        display: flex;
        justify-content: space-between; /* هذا يضع الزرار في أقصى اليمين */
        align-items: center; 
        margin-bottom: 2rem; 
    }
    .subheader-left { 
        display: flex;
        align-items: center;
        gap: 2rem; /* المسافة بين العنوان والفلاتر */
        flex-wrap: wrap; /* للسماح للعناصر بالنزول إذا ضاق العرض */
    }
    .page-title { margin-bottom: 0; }
    .filter-tabs { background-color: transparent; padding: 0; display: flex; gap: 0.5rem; }
    .filter-tabs a { color: #718096; padding: 0.5rem 1.2rem; border: 1px solid #E2E8F0; border-radius: 999px; font-weight: 500; text-decoration: none; }
    .filter-tabs a.active { background-color: var(--active-bg); color: var(--active-text); border-color: var(--active-bg); box-shadow: none; }
    .subheader-right { flex-shrink: 0; } /* لضمان أن الزر لا يتقلص */

    /* --- Events Grid & Cards --- */
    .events-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(450px, 1fr)); gap: 1.5rem; }
    .event-card { background-color: var(--card-bg); border-radius: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); overflow: hidden; }
    .event-card-header { display: flex; justify-content: space-between; align-items: center; padding: 1rem 1.5rem; border-bottom: 1px solid var(--border-color); }
    .event-card-body { display: flex; padding: 1.5rem; gap: 1.5rem; }
    .event-date { flex-shrink: 0; width: 110px; text-align: left; }
    .event-date p { font-size: 1.75rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem; }
    .event-date span { display: flex; align-items: center; gap: 0.5rem; color: var(--text-secondary); margin-bottom: 0.35rem; font-size: 0.85rem; }
    .event-date svg { width: 16px; height: 16px; }
    .event-divider { width: 2px; background-color: #F5EFE1; flex-shrink: 0; }
    .event-details { flex-grow: 1; }
    .event-details h4 { font-size: 1.25rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.75rem; }
    .event-details > p { color: #718096; margin-bottom: 1.25rem; line-height: 1.6; }
    .event-details .user-info { margin-top: auto; }

    /* --- Status Badges --- */
    .status-badge.status-upcoming { background-color: #FEF3C7; color: #92400E; }
    .status-badge.status-finished { background-color: #D1FAE5; color: #065F46; }
    .status-badge.status-canceled { background-color: #FEE2E2; color: #991B1B; }
     
    /* --- Action Dropdown --- */
    .action-cell { position: relative; text-align: right; }
    .action-container { position: relative; display: inline-block; }
    .action-dropdown { display: none; position: absolute; right: 100%; top: -10px; margin-right: 10px; background-color: white; border: 1px solid var(--border-color); border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); z-index: 100; width: 120px; overflow: hidden; padding: 0.25rem 0; }
    .action-dropdown.show { display: block; }
    .action-item { display: flex; align-items: center; gap: 0.75rem; width: 100%; padding: 0.6rem 1rem; border: none; background: none; text-align: left; cursor: pointer; font-size: 0.9rem; color: var(--text-primary); }
    .action-item:hover { background-color: #f7f7f7; }
    .action-item svg { width: 16px; height: 16px; color: #718096; stroke-width: 2; }
    .action-item.delete { color: var(--logout-text); }
    .action-item.delete svg { color: var(--logout-text); }
     
    /* --- Off-Canvas Panel --- */
    .offcanvas-backdrop { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.4); z-index: 1040; opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease; }
    .offcanvas-panel { position: fixed; top: 0; right: 0; width: 100%; max-width: 450px; height: 100%; background-color: #fff; z-index: 1050; box-shadow: -5px 0 15px rgba(0,0,0,0.1); transform: translateX(100%); transition: transform 0.3s ease-in-out; display: flex; flex-direction: column; }
    body.panel-open .offcanvas-backdrop { opacity: 1; visibility: visible; }
    body.panel-open .offcanvas-panel { transform: translateX(0); }
    .offcanvas-header { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem; border-bottom: 1px solid var(--border-color); }
    .offcanvas-title { font-size: 1.5rem; font-weight: 600; }
    .close-btn { background: none; border: none; cursor: pointer; padding: 0.5rem; line-height: 1; }
    .offcanvas-body { padding: 1.5rem; overflow-y: auto; flex-grow: 1; }
    .form-group { margin-bottom: 1.25rem; }
    .form-group label { display: block; font-weight: 500; margin-bottom: 0.5rem; }
    .form-control {
        width: 100%;
        padding: 0.8rem 1rem;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 1rem;
    }
    .offcanvas-footer { padding: 1.5rem; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 1rem; }
    .time-group { display: flex; gap: 1rem; }
    .btn-secondary-outline {
        background-color: transparent;
        border: 1px solid #ccc;
        color: #333;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-primary-dark {
        background-color: #1A202C;
        color: #fff;
        border: 1px solid #1A202C;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-primary-outline {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background-color: transparent;
        border: 1px solid #E2E8F0; 
        color: var(--text-primary);
        padding: 0.6rem 1.2rem;
        border-radius: 999px; 
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
    }
    .btn-primary-outline svg { 
        width: 18px; 
        height: 18px; 
        stroke-width: 2.5;
    }


</style>

<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>

{{-- =============================================== --}}
{{-- ============= السلايدر (Slider) ============= --}}
{{-- =============================================== --}}
<div class="slider-wrapper">
    <div class="slides-track" id="event-slider-track">
        @php
            // **محتوى ثابت للمعاينة**
            $dummyEvents = [
                (object)[
                    'title' => 'Advanced Laravel Livewire Workshop',
                    'scheduled_at' => now()->addDays(5),
                    'starts_at' => now()->setTime(14, 0),
                    'ends_at' => now()->setTime(16, 0),
                    'meeting_link' => '#',
                    'thumb_url' => 'https://images.unsplash.com/photo-1542831371-29b0f74f9713?q=80&w=2070&auto=format&fit=crop',
                ],
                (object)[
                    'title' => 'React Hooks & State Management Deep Dive',
                    'scheduled_at' => now()->addDays(12),
                    'starts_at' => now()->setTime(19, 0),
                    'ends_at' => now()->setTime(21, 0),
                    'meeting_link' => '#',
                    'thumb_url' => 'https://images.unsplash.com/photo-1634942500049-59837a54460f?q=80&w=2070&auto=format&fit=crop',
                ],
                (object)[
                    'title' => 'Database Optimization: Mastering SQL & Indexing',
                    'scheduled_at' => now()->addDays(20),
                    'starts_at' => now()->setTime(10, 0),
                    'ends_at' => now()->setTime(12, 0),
                    'meeting_link' => '#',
                    'thumb_url' => 'https://images.unsplash.com/photo-1631624217145-2f4019a8bc43?q=80&w=2070&auto=format&fit=crop',
                ]
            ];
            
            // استخدام الـ Featured Events إذا كانت موجودة، أو استخدام الثابتة
            $eventsForSlider = $dummyEvents;
            if (!empty($featuredEvents) && is_iterable($featuredEvents)) {
                $eventsForSlider = $featuredEvents;
            } elseif (!empty($featuredEvent)) {
                 $eventsForSlider = [$featuredEvent, ...$dummyEvents]; 
            }
        @endphp

        @forelse($eventsForSlider as $index => $event)
            <div class="banner-card" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ $event->thumb_url ?? asset('assets/img/default-banner.jpg') }}') center/cover;">
                <div class="banner-content">
                    <div class="banner-info">
                        <span><i data-lucide="calendar"></i> {{ $event->scheduled_at->format('l, j M Y') }}</span>
                        <span><i data-lucide="clock"></i> {{ $event->starts_at->format('h:i A') }} - {{ $event->ends_at->format('h:i A') }}</span>
                    </div>
                    
                    <h2>{{ $event->title }}</h2>

                    <a href="{{ $event->meeting_link }}" target="_blank" class="join-now-btn">
                        Join Now <i data-lucide="play-circle"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="banner-card" style="background: #333; height: 150px; justify-content: center;">
                <div class="banner-content" style="text-align: center;">
                    <h2>No upcoming events scheduled.</h2>
                    <p>Check back later for new events!</p>
                </div>
            </div>
        @endforelse
    </div>

    {{-- نقاط التنقل (Paginator Dots) --}}
    @if(count($eventsForSlider) > 1)
        <div class="slider-dots" id="slider-dots-container">
            @foreach($eventsForSlider as $index => $event)
                <span class="dot @if($index === 0) active @endif" data-slide-to="{{ $index }}"></span>
            @endforeach
        </div>
    @endif
</div>

<div class="page-subheader">
    <div class="subheader-left">
        <h1 class="page-title">Events</h1>
        <div class="filter-tabs">
            <a href="{{ route('events.list', app()->getLocale()) }}" class="{{ !request('status') ? 'active' : '' }}">All({{ $allCount }})</a>
            <a href="{{ route('events.list', ['language' => app()->getLocale(), 'status' => 'finished']) }}" class="{{ request('status') == 'finished' ? 'active' : '' }}">Finished({{ $finishedCount }})</a>
            <a href="{{ route('events.list', ['language' => app()->getLocale(), 'status' => 'upcoming']) }}" class="{{ request('status') == 'upcoming' ? 'active' : '' }}">Upcoming({{ $upcomingCount }})</a>
            <a href="{{ route('events.list', ['language' => app()->getLocale(), 'status' => 'canceled']) }}" class="{{ request('status') == 'canceled' ? 'active' : '' }}">Canceled({{ $canceledCount }})</a>
        </div>
    </div>
    <div class="subheader-right">
        <a href="#" class="btn btn-primary-outline" id="openPanelBtn">
            <i data-lucide="plus"></i> New Event
        </a>
    </div>
</div>


{{-- Events Grid --}}
<div class="events-grid">
    @foreach($events as $event)
        {{-- تأكدي من أن الـ Card موجود في المسار: resources/views/admin/components/events/_card.blade.php --}}
        @include('admin.components.events._card', ['event' => $event])
    @endforeach
</div>


{{-- =============================================== --}}
{{-- ============= Off-Canvas Panel HTML =========== --}}
{{-- =============================================== --}}
<div class="offcanvas-backdrop"></div>
<div class="offcanvas-panel" id="eventPanel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">New Event</h5>
        <button type="button" class="close-btn"><i data-lucide="x"></i></button>
    </div>
    <div class="offcanvas-body">
            
            @if ($errors->any())
        <div style="background-color: #FEE2E2; border: 1px solid #FCA5A5; color: #991B1B; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            <p style="font-weight: bold; margin: 0 0 0.5rem 0;">Please fix the following errors:</p>
            <ul style="margin: 0; padding-left: 1.5rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
<form action="{{ route('events.store', app()->getLocale()) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Creation Date</label>
                <input type="date" name="creation_date" class="form-control" value="{{ now()->toDateString() }}">
            </div>
            <div class="form-group">
                <label>Event title</label>
                <input type="text" name="title" class="form-control" placeholder="JSX and Rendering" required>
            </div>
                <div class="form-group">
        <label>Event title (English)</label>
        <input type="text" name="title_en" class="form-control" placeholder="JSX and Rendering">
    </div>
    
            <div class="form-group">
                <label>Assigned to</label>
                <select name="user_id" class="form-control" required>
                    <option value="" disabled selected>Select an instructor</option>
                    @foreach($instructors as $instructor)
<option value="{{ $instructor->user_id }}">{{ $instructor->name }}</option>
                    @endforeach
                </select>
            </div>
            
                <div class="form-group">
        <label>Related Programme (Course)</label>
        <select name="course_id" class="form-control" required>
            <option value="" disabled selected>Select a programme</option>
            {{-- يجب تمرير $courses إلى هذا الـ View من الكنترولر --}}
            @foreach(\App\Models\Course::all() as $course)
                <option value="{{ $course->id }}">{{ $course->title }}</option>
            @endforeach
        </select>
    </div>
    
        <div class="form-group">
        <label>Lab Number</label>
        <input type="text" name="lab_number" class="form-control" placeholder="Lab-01">
    </div>
    
            <div class="form-group">
                <label>Event Date</label>
                <input type="date" name="scheduled_at" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Meeting Link</label>
                <input type="url" name="meeting_link" class="form-control" placeholder="https://meet.google.com/xyz-abcd" required>
            </div>
            
                <div class="form-group">
        <label>Thumbnail Image</label>
        <input type="file" name="thumb" class="form-control">
    </div>
    
    
            <div class="time-group">
                <div class="form-group">
                    <label>From</label>
                    <input type="time" name="starts_at" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>To</label>
                    <input type="time" name="ends_at" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label>Programme status</label>
                <select name="status" class="form-control" required>
                    <option value="upcoming">Upcoming</option>
                    <option value="finished">Finished</option>
                    <option value="canceled">Canceled</option>
                </select>
            </div>
    <div class="form-group">
        <label>Event Overview (Arabic)</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
    </div>
    <div class="form-group">
        <label>Event Overview (English)</label>
        <textarea name="description_en" class="form-control" rows="3"></textarea>
    </div>


            <div class="offcanvas-footer">
                <button type="button" class="btn btn-secondary-outline cancel-btn">Cancel</button>
                <button type="submit" class="btn btn-primary-dark">Save</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // وظيفة تهيئة السلايدر
    function initSlider() {
        const track = document.getElementById('event-slider-track');
        if (!track) return; // الخروج إذا لم يتم العثور على الشريط

        const slides = track.querySelectorAll('.banner-card');
        const totalSlides = slides.length;
        
        if (totalSlides <= 1) return; // لا حاجة للسلايدر إذا كانت شريحة واحدة أو لا شيء

        let currentSlide = 0;
        const dotsContainer = document.getElementById('slider-dots-container');
        const dots = dotsContainer ? dotsContainer.querySelectorAll('.dot') : [];

        function goToSlide(index) {
            currentSlide = index;
            const offset = currentSlide * 100;
            track.style.transform = `translateX(-${offset}%)`;

            dots.forEach(dot => dot.classList.remove('active'));
            if(dots[currentSlide]) {
                dots[currentSlide].classList.add('active');
            }
        }

        dots.forEach(dot => {
            dot.addEventListener('click', (e) => {
                const index = parseInt(e.target.dataset.slideTo);
                goToSlide(index);
                // إعادة تشغيل المؤقت عند التمرير اليدوي
                resetInterval();
            });
        });

        function nextSlide() {
            let nextIndex = (currentSlide + 1) % totalSlides;
            goToSlide(nextIndex);
        }
        let slideInterval = setInterval(nextSlide, 5000);

        function resetInterval() {
            clearInterval(slideInterval);
            slideInterval = setInterval(nextSlide, 5000);
        }

        async function loadEvents() {
    try {
        const response = await fetch("http://127.0.0.1:8000/en/admin/events"); // ← بدليها لما تبعتي لي
        const data = await response.json();

        const container = document.getElementById("events-container");
        container.innerHTML = ""; // مسح القديم

        data.data.forEach(event => {
            container.innerHTML += `
                <div class="event-card">
                    <img src="${event.image}" class="event-img" alt="">
                    
                    <div class="event-body">
                        <div class="event-title">${event.title}</div>
                        <div class="event-info">${event.description.substring(0, 60)}...</div>

                        <div class="event-footer">
                            <span class="price">${event.price} EGP</span>
                            <a href="/events/${event.id}" class="view-btn">View</a>
                        </div>
                    </div>
                </div>
            `;
        });

    } catch (err) {
        console.error("Error fetching events:", err);
    }
}

loadEvents();

    }


    document.addEventListener('DOMContentLoaded', function() {
        // **تشغيل تهيئة السلايدر عند تحميل الصفحة**
        initSlider(); 

        // --- Panel Controls ---
        const openBtn = document.getElementById('openPanelBtn');
        const panel = document.getElementById('eventPanel');
        const panelTitle = panel.querySelector('.offcanvas-title');
        const panelForm = panel.querySelector('form');
        const panelSubmitBtn = panel.querySelector('button[type="submit"]');
        const closeBtns = panel.querySelectorAll('.close-btn, .cancel-btn');
        const backdrop = document.querySelector('.offcanvas-backdrop');
        const tableBody = document.querySelector('.events-grid');

        function openPanel() { document.body.classList.add('panel-open'); }
        function closePanel() { document.body.classList.remove('panel-open'); }

        function resetFormToCreateState() {
            panelTitle.textContent = 'New Event';
            panelSubmitBtn.textContent = 'Save';
            panelForm.action = `{{ route('events.store', app()->getLocale()) }}`;
            panelForm.reset();
            const methodInput = panelForm.querySelector('input[name="_method"]');
            if (methodInput) methodInput.remove();
        }
        
        openBtn.addEventListener('click', (e) => { e.preventDefault(); resetFormToCreateState(); openPanel(); });
        closeBtns.forEach(btn => btn.addEventListener('click', closePanel));
        backdrop.addEventListener('click', closePanel);

        // --- Dropdown and Edit/Delete Logic ---
        tableBody.addEventListener('click', async function(e) {
            const actionButton = e.target.closest('.action-button');
            const editButton = e.target.closest('.edit-event-btn');

            if (actionButton) {
                const currentDropdown = actionButton.nextElementSibling;
                document.querySelectorAll('.action-dropdown.show').forEach(d => { if (d !== currentDropdown) d.classList.remove('show'); });
                currentDropdown.classList.toggle('show');
            } else if (editButton) {
                const eventId = editButton.dataset.id;
                const response = await fetch(`{{ url(app()->getLocale().'/admin/events') }}/${eventId}/edit`);
                const data = await response.json();
                
                panelTitle.textContent = 'Edit Event';
                panelSubmitBtn.textContent = 'Save Changes';
                panelForm.action = `{{ url(app()->getLocale().'/admin/events') }}/${eventId}`;
                
                if (!panelForm.querySelector('input[name="_method"]')) {
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden'; methodInput.name = '_method'; methodInput.value = 'PUT';
                    panelForm.appendChild(methodInput);
                }

                panelForm.querySelector('[name="title"]').value = data.title;
                    panelForm.querySelector('[name="title_en"]').value = data.title_en || '';

                panelForm.querySelector('[name="user_id"]').value = data.user_id;
                    panelForm.querySelector('[name="course_id"]').value = data.course_id || '';
                panelForm.querySelector('[name="lab_number"]').value = data.lab_number || '';

                panelForm.querySelector('[name="scheduled_at"]').value = data.scheduled_at.split(' ')[0];
                panelForm.querySelector('[name="starts_at"]').value = data.starts_at;
                panelForm.querySelector('[name="ends_at"]').value = data.ends_at;
                panelForm.querySelector('[name="meeting_link"]').value = data.meeting_link;
                panelForm.querySelector('[name="status"]').value = data.status;
                panelForm.querySelector('[name="description"]').value = data.description;
                    panelForm.querySelector('[name="description_en"]').value = data.description_en || '';

                openPanel();
            }
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.action-container')) {
                document.querySelectorAll('.action-dropdown.show').forEach(d => d.classList.remove('show'));
            }
        });


        document.addEventListener('DOMContentLoaded', () => {
    const track = document.getElementById('event-slider-track');
    const slides = track.querySelectorAll('.banner-card');
    const dots = document.querySelectorAll('.dot');
    const totalSlides = slides.length;

    let current = 0;

    // العرض الصحيح
    track.style.width = `${totalSlides * 100}%`;
    slides.forEach(slide => slide.style.width = '100%');

    function goToSlide(i) {
        current = i;
        track.style.transform = `translateX(-${i * 100}%)`;

        dots.forEach(d => d.classList.remove('active'));
        dots[i].classList.add('active');
    }

    dots.forEach(dot => {
        dot.addEventListener('click', () => {
            goToSlide(parseInt(dot.dataset.slideTo));
            resetAuto();
        });
    });

    function next() {
        current = (current + 1) % totalSlides;
        goToSlide(current);
    }

    let autoSlide = setInterval(next, 5000);

    function resetAuto() {
        clearInterval(autoSlide);
        autoSlide = setInterval(next, 5000);
    }

    lucide.createIcons();
});



</script>
@endpush




