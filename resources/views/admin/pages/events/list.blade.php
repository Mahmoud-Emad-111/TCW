@extends('layout.new_app')
@section('title', 'Events')
@section('content')

<style>

.offcanvas-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.4);
    z-index: 1040;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, visibility 0.3s ease;
}

.offcanvas-panel {
    position: fixed;
    top: 0;
    right: 0;
    width: 100%;
    max-width: 450px; /* Adjust width as needed */
    height: 100%;
    background-color: #fff;
    z-index: 1050;
    box-shadow: -5px 0 15px rgba(0,0,0,0.1);
    transform: translateX(100%);
    transition: transform 0.3s ease-in-out;
    display: flex;
    flex-direction: column;
}

body.panel-open .offcanvas-backdrop {
    opacity: 1;
    visibility: visible;
}
body.panel-open .offcanvas-panel {
    transform: translateX(0);
}

.offcanvas-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 1px solid var(--border-color);
}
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
    font-family: var(--font-family);
    font-size: 1rem;
}
.form-control:focus {
    outline: none;
    border-color: var(--active-text);
    box-shadow: 0 0 0 2px rgba(183, 146, 79, 0.2);
}

.offcanvas-footer {
    padding: 1.5rem;
    border-top: 1px solid var(--border-color);
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
}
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
    border: 1px solid #E2E8F0; /* Light grey border */
    color: var(--text-primary);
    
    padding: 0.6rem 1.2rem;
    border-radius: 999px; /* This creates the pill shape */
    
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    
    cursor: pointer;
    transition: all 0.2s ease-in-out;
}

.btn-primary-outline:hover {
    background-color: #F7FAFC; /* Very light grey background on hover */
    border-color: #CBD5E0; /* Slightly darker border on hover */
    color: var(--text-primary); /* Keep the text color the same */
}

.btn-primary-outline svg { 
    width: 18px; 
    height: 18px; 
    stroke-width: 2.5; /* Makes the plus icon a bit bolder */
}

.page-subheader {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}
.subheader-left {
    display: flex;
    align-items: center;
    gap: 2rem; /* Space between "Events" title and filter tabs */
}
.page-title {
    font-size: 1.75rem;
    font-weight: 600;
}


   /* --- Banner Card --- */
    .banner-card {
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2071') center/cover;
        padding: 2.5rem; border-radius: 20px; color: white; margin-bottom: 2rem; position: relative;
    }
    .banner-content .banner-info { display: flex; gap: 1.5rem; margin-bottom: 1rem; opacity: 0.9; font-size: 0.9rem; }
    .banner-content .banner-info span { display: flex; align-items: center; gap: 0.5rem; }
    .banner-content .banner-info svg { width: 18px; height: 18px; }
    .banner-content h2 { font-size: 2rem; max-width: 60%; margin-bottom: 1.5rem; line-height: 1.3; }
    .join-now-btn { background-color: white; color: black; padding: 0.7rem 1.5rem; border-radius: 999px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; }

    /* --- Page Header & Controls --- */
    .page-header { margin-bottom: 0.5rem; }
    .page-controls { margin-bottom: 2rem; }
    .filter-tabs { background-color: transparent; padding: 0; display: flex; gap: 0.5rem; }
    .filter-tabs a { color: #718096; padding: 0.5rem 1.2rem; border: 1px solid #E2E8F0; border-radius: 999px; font-weight: 500; text-decoration: none; }
    .filter-tabs a.active { background-color: var(--active-bg); color: var(--active-text); border-color: var(--active-bg); box-shadow: none; }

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
    .offcanvas-footer { padding: 1.5rem; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 1rem; }
    .time-group { display: flex; gap: 1rem;
    }
</style>

<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
{{-- Top Banner --}}
@if($featuredEvent)
    {{-- نستخدم style attribute هنا لتغيير الصورة ديناميكيًا --}}
    <div class="banner-card" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ $featuredEvent->thumb_url ?? asset('assets/img/default-banner.jpg') }}') center/cover;">
        <div class="banner-content">
            <div class="banner-info">
                {{-- عرض تاريخ ووقت الاجتماع --}}
                <span><i data-lucide="calendar"></i> {{ $featuredEvent->scheduled_at->format('l, j M Y') }}</span>
                <span><i data-lucide="clock"></i> {{ $featuredEvent->starts_at->format('h:i A') }} - {{ $featuredEvent->ends_at->format('h:i A') }}</span>
            </div>
            
            {{-- عرض عنوان الاجتماع (مع الترجمة إذا أردت) --}}
            <h2>{{ $featuredEvent->title }}</h2>

            {{-- رابط الانضمام للاجتماع --}}
            <a href="{{ $featuredEvent->meeting_link }}" target="_blank" class="join-now-btn">
                Join Now <i data-lucide="play-circle"></i>
            </a>
        </div>
    </div>
@else
    {{-- (اختياري) يمكنك عرض رسالة أو ترك الجزء فارغًا إذا لم يكن هناك اجتماعات قادمة --}}
    <div class="banner-card" style="background: #f0f0f0; color: #333; text-align: center;">
        <div class="banner-content">
            <h2>No upcoming events scheduled.</h2>
            <p>Check back later for new events!</p>
        </div>
    </div>
@endif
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
            {{-- You need to pass $courses to this view --}}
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
{{-- (JavaScript code remains the same as before) --}}
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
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

        lucide.createIcons();
    });
</script>
@endpush