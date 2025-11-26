@extends('layout.new_app')
@section('title', 'Programme Details')

@push('styles')
<style>
    /* ======================================= */
    /* ======== General Page Styles ======== */
    /* ======================================= */
    .page-search-bar { display: none; } /* Hide the default search bar on this page */
    .page-header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        padding: 1.5rem 2rem; /* Add padding */
        background-color: var(--card-bg); /* Use card background color */
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }

    /* ======================================= */
    /* ======== Header Section Styling ======= */
    /* ======================================= */
    .header-info h1 {
        font-size: 1.5rem; /* Slightly smaller title */
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .header-info p {
        color: #718096;
        margin-top: 0.5rem;
        font-size: 0.9rem;
        font-weight: 500;
    }
    .header-info p span { margin: 0 0.5rem; }
    .header-info p a {
        color: var(--active-text);
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .header-actions { display: flex; gap: 0.75rem; }
    
    .btn-secondary-outline, .btn-primary-dark {
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: 1.5px solid;
    }
    .btn-secondary-outline { border-color: #e2e8f0; color: #1a202c; background-color: transparent; }
    .btn-secondary-outline:hover { background-color: #f8fafc; }
    .btn-primary-dark { border-color: #1a202c; background-color: #1a202c; color: #fff; }

    .status-badge.status-active { background-color: #dcfce7; color: #16a34a; } /* Green for Active */
    .status-badge.status-paused, .status-badge.status-0 { background-color: #ffedd5; color: #9a3412; } /* Orange for Paused */

    /* ======================================= */
    /* ======= Lap/Section Accordion ========= */
    /* ======================================= */
    .lap-accordion .lap-item {
        background-color: transparent; /* Remove white background */
        border: none;
        margin-bottom: 1rem;
    }
    .lap-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 0;
        cursor: pointer;
    }
    .lap-header h3 {
        font-size: 1.25rem;
        font-weight: 600;
        margin: 0;
    }
    .lap-meta {
        color: #718096;
        display: flex;
        align-items: center;
        gap: 1.5rem; /* Increase gap */
        font-size: 0.9rem;
    }
    .lap-meta span { display: flex; align-items: center; gap: 0.5rem; }
    .lap-toggle i { transition: transform 0.3s; }
    .lap-item.open .lap-toggle i { transform: rotate(180deg); }

    .lap-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.5s ease-in-out;
        padding-bottom: 1.5rem;
    }
    .lap-item.open .lap-content {
        max-height: 2000px; /* Increased max-height for more content */
    }

    /* ======================================= */
    /* ========= Lessons Grid & Cards ======== */
    /* ======================================= */
    .lessons-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }
    .lesson-card {
        border-radius: 12px;
        overflow: hidden;
        background-color: var(--card-bg);
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        border: 1px solid var(--border-color);
    }
    .lesson-thumbnail { position: relative; }
    .lesson-thumbnail img { width: 100%; height: 160px; object-fit: cover; }
    .lesson-thumbnail .icon-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background-color: rgba(255,255,255,0.8);
        backdrop-filter: blur(5px);
        color: #1a202c;
        padding: 0.4rem;
        border-radius: 50%;
        line-height: 0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .lesson-info { padding: 1rem; }
    .lesson-info .lesson-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.8rem;
        color: #718096;
        margin-bottom: 0.75rem;
    }
    .lesson-meta .lesson-number-badge {
        background-color: #f1f5f9;
        color: #475569;
        padding: 0.2rem 0.6rem;
        border-radius: 6px;
        font-weight: 500;
    }
    .lesson-info .lesson-meta span { display: flex; align-items: center; gap: 0.3rem; }
    .lesson-info h4 {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 1rem; /* Increased margin */
    }
    .progress-bar { height: 6px; background-color: #e2e8f0; border-radius: 99px; overflow: hidden; }
    .progress-bar div { height: 100%; background-color: #b7924f; width: 60%; }
    
/* ======================================= */
/* ====== Off-Canvas Panel Styling ====== */
/* ======================================= */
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


</style>
@endpush

@section('content')
{{-- Header Section --}}
<div class="page-header">
    <div class="header-info">
        <h1>
            {{ $programme->title }} 
            <span class="status-badge status-{{ $programme->status ? 'active' : 'paused' }}">{{ $programme->status ? 'Active' : 'Paused' }}</span>
        </h1>
        <p>
            {{ optional($programme->instructor)->name }}
            <span>•</span>
            {{ $programme->created_at->format('D, j M Y') }}
            <span>•</span>
            <a href="#">
                <i data-lucide="users"></i> {{ $programme->enrollment_details_count }} Students
            </a>
        </p>
    </div>
    <div class="header-actions">
   <form action="{{ route('programme.toggle_status', ['language' => app()->getLocale(), 'programme' => $programme->id]) }}" method="POST">
        @csrf
        
        {{-- تغيير نص الزر بناءً على الحالة الحالية --}}
        @if($programme->status) {{-- إذا كان active --}}
            <button type="submit" class="btn-secondary-outline">Pause</button>
        @else {{-- إذا كان paused --}}
            <button type="submit" class="btn-secondary-outline" style="border-color: #16a34a; color: #16a34a;">Activate</button>
        @endif
    </form>
    <button class="btn-primary-dark" id="newLapButton"><i data-lucide="plus"></i> New Lap</button>
    </div>
</div>

{{-- Laps/Sections Accordion --}}
<div class="lap-accordion">
    @forelse($programme->sections as $index => $section)
    <div class="lap-item {{ $index === 0 ? 'open' : '' }}"> {{-- First lap is open by default --}}
        <div class="lap-header">
            <div class="lap-title">
                <h3>Lap {{ $index + 1 }}</h3>
                <div class="lap-meta">
                    <span><i data-lucide="book-open"></i> {{ $section->lessons->count() }} lessons</span>
                    <span><i data-lucide="clock"></i> {{ floor($section->duration_minutes / 60) }}h : {{ $section->duration_minutes % 60 }}m</span>
                </div>
            </div>
            <div class="lap-toggle">
                <i data-lucide="chevron-down"></i>
            </div>
        </div>
        <div class="lap-content">
            <div class="lessons-grid">
                @forelse($section->lessons as $lesson)
                <div class="lesson-card">
                    <div class="lesson-thumbnail">
            
            {{-- ======== التعديل هنا ======== --}}
            {{-- استدعاء الـ Accessor الجديد من موديل Lesson --}}
            <img src="{{ $lesson->thumb_url }}" alt="{{ $lesson->lecture_title }}">
            {{-- ============================ --}}

            <div class="icon-badge"><i data-lucide="heart"></i></div>
        </div>
                    <div class="lesson-info">
                        <div class="lesson-meta">
                            <span class="lesson-number-badge">Lesson {{ $loop->iteration }}</span>
                            {{-- Add lesson duration if you have it --}}
            <span><i data-lucide="clock"></i> {{ floor($lesson->duration_minutes / 60) }}h : {{ $lesson->duration_minutes % 60 }}m</span> 

                        </div>
                        <h4>{{ $lesson->lecture_title }}</h4>
                        <div class="progress-bar">
                            <div></div> {{-- Example progress --}}
                        </div>
                    </div>
                </div>
                @empty
                <p>No lessons in this lap yet.</p>
                @endforelse
            </div>
        </div>
    </div>
    @empty
    <div class="card content-card text-center" style="padding: 2rem;">
        <p>No laps (sections) have been added to this programme yet.</p>
    </div>
    @endforelse
</div>

{{-- =============================================== --}}
{{-- ============= Off-Canvas Panel HTML =========== --}}
{{-- =============================================== --}}
<div class="offcanvas-backdrop" id="lapPanelBackdrop"></div>
<div class="offcanvas-panel" id="lapPanel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">New Lap</h5>
        <button type="button" class="close-btn" id="closeLapPanelBtn"><i data-lucide="x"></i></button>
    </div>
    <div class="offcanvas-body">
        <form id="newLapForm" action="{{ route('programme.laps.store', ['language' => app()->getLocale(), 'programme' => $programme->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            {{-- Section Details --}}
            <div class="form-group">
                <label for="lap_name">Lap name (Arabic)</label>
                <input type="text" id="lap_name" name="topic" class="form-control" required>
            </div>
             <div class="form-group">
                <label for="lap_name_en">Lap name (English)</label>
                <input type="text" id="lap_name_en" name="topic_en" class="form-control">
            </div>
            <div class="form-group">
                <label for="lap_duration">Lap duration (minutes)</label>
                <input type="number" id="lap_duration" name="duration_minutes" class="form-control" required>
            </div>

            <hr style="margin: 2rem 0;">

            {{-- Lessons Section --}}
            <div class="form-group">
                <label for="lessons_count">Number of Lessons</label>
                <input type="number" id="lessons_count" class="form-control" min="1" value="1">
            </div>

            <div id="lessons-container">
                {{-- Lesson fields will be dynamically generated here --}}
            </div>

            <div class="offcanvas-footer">
                <button type="button" class="btn btn-secondary-outline" id="cancelLapBtn">Cancel</button>
                <button type="submit" class="btn btn-primary-dark">Add Content</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const accordionItems = document.querySelectorAll('.lap-item');

    accordionItems.forEach(item => {
        const header = item.querySelector('.lap-header');
        if (header) {
            header.addEventListener('click', () => {
                const wasOpen = item.classList.contains('open');
                
                // Close all items
                accordionItems.forEach(otherItem => {
                    otherItem.classList.remove('open');
                });
                
                // If it wasn't already open, open it
                if (!wasOpen) {
                    item.classList.add('open');
                }
            });
        }
    }); // ======== New Lap Panel Logic ========
    const openLapPanelBtn = document.getElementById('newLapButton'); // <-- التعديل هنا
    const lapPanel = document.getElementById('lapPanel');
    const closeLapPanelBtn = document.getElementById('closeLapPanelBtn');
    const cancelLapBtn = document.getElementById('cancelLapBtn');
    const lapPanelBackdrop = document.getElementById('lapPanelBackdrop');
    const lessonsCountInput = document.getElementById('lessons_count');
    const lessonsContainer = document.getElementById('lessons-container');

    function openLapPanel() { 
        document.body.classList.add('panel-open'); 
        // استهداف اللوحة الصحيحة
        lapPanel.style.transform = 'translateX(0)'; 
        lapPanelBackdrop.style.opacity = '1';
        lapPanelBackdrop.style.visibility = 'visible';
    }
    
    function closeLapPanel() { 
        document.body.classList.remove('panel-open'); 
        lapPanel.style.transform = 'translateX(100%)';
        lapPanelBackdrop.style.opacity = '0';
        lapPanelBackdrop.style.visibility = 'hidden';
    }

    // تأكد من أن الزر موجود قبل إضافة event listener
    if (openLapPanelBtn) {
        openLapPanelBtn.addEventListener('click', (e) => {
            e.preventDefault();
            
            // لا حاجة لتغيير الـ action لأنه الآن صحيح وثابت في الـ HTML
            // const lapForm = document.getElementById('newLapForm');
            // lapForm.action = ...
            
            generateLessonFields(parseInt(lessonsCountInput.value, 10));
            openLapPanel();
        });
    }
    // --- Dynamic Lesson Fields Generation ---
    function generateLessonFields(count) {
    lessonsContainer.innerHTML = ''; // Clear existing fields
    for (let i = 1; i <= count; i++) {
        // ======== قم بتعريف lessonIndex هنا ========
        const lessonIndex = i - 1;
        // ===========================================

        const lessonHtml = `
            <div class="lesson-form-group" style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
                <h6 style="font-weight: 600; margin-bottom: 1rem;">Lesson ${i}</h6>
                
                <div class="form-group">
                    <label>Lesson ${i} Thumbnail</label>
                    {{-- الآن lessonIndex معرف بشكل صحيح --}}
                    <input type="file" name="lessons[${lessonIndex}][thumb]" class="form-control">
                </div>
                <div class="form-group">
                    <label>Lesson ${i} Title (AR)</label>
                    <input type="text" name="lessons[${lessonIndex}][lecture_title]" class="form-control" required>
                </div>
                 <div class="form-group">
                    <label>Lesson ${i} Title (EN)</label>
                    <input type="text" name="lessons[${lessonIndex}][lecture_title_en]" class="form-control">
                </div>
                <div class="form-group">
                    <label>Lesson ${i} Duration (minutes)</label>
                    <input type="number" name="lessons[${lessonIndex}][duration_minutes]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Upload Video</label>
                    <input type="file" name="lessons[${lessonIndex}][video]" class="form-control">
                </div>
                <div class="form-group">
                    <label>Upload Files (Resources)</label>
                    <input type="file" name="lessons[${lessonIndex}][files][]" class="form-control" multiple>
                </div>
            </div>
        `;
        lessonsContainer.insertAdjacentHTML('beforeend', lessonHtml);
    }
    // لا تنسَ إعادة تهيئة أيقونات lucide إذا كنت تستخدمها في الكود الديناميكي
    // lucide.createIcons();
}

    // Regenerate fields when the count changes
    lessonsCountInput.addEventListener('change', (e) => {
        const count = parseInt(e.target.value, 10);
        if (count > 0) {
            generateLessonFields(count);
        }
    });

    // Initial generation
    generateLessonFields(1);
});
</script>
@endpush