@extends('layout.instructor')
@section('title', $title)

@push('styles')
<style>
    /* Main container and search bar */
    .course-details-page { background-color: #fff; padding: 2rem; border-radius: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.04); }
    .page-search-bar { display: flex; align-items: center; justify-content: space-between; background-color: #fff; border: 1px solid #eef2f6; border-radius: 0.75rem; padding: 0.75rem 1rem; margin-bottom: 2rem; }
    .search-input-group { display: flex; align-items: center; flex-grow: 1; }
    .search-input-group input { border: none; outline: none; width: 100%; margin-left: 0.75rem; font-size: 1rem; }
    
    /* Course Header */
    .course-header { border-bottom: 1px solid #f1f5f9; padding-bottom: 1.5rem; margin-bottom: 2rem; }
    .course-header-top { display: flex; justify-content: space-between; align-items: flex-start; }
    .course-title-section { display: flex; align-items: center; gap: 1rem; }
    .course-title-section h1 { font-size: 1.75rem; margin:0; color: #1a202c; font-weight: 700; }
    .status-badge { padding: 4px 12px; border-radius: 99px; font-size: 0.75rem; font-weight: 600; }
    .status-active { background-color: #dcfce7; color: #16a34a; }
    .course-meta { display: flex; align-items: center; gap: 1.5rem; margin-top: 1rem; color: #64748b; font-size: 0.875rem; }
    .meta-item { display: flex; align-items: center; gap: 0.5rem; }
    .student-list-trigger { cursor: pointer; color: #B7924F; font-weight: 600; text-decoration: underline; }
    .course-pricing { text-align: right; }
    .course-pricing .price { font-size: 1.75rem; font-weight: 700; color: #1a202c; }
    .course-pricing .duration { color: #64748b; font-size: 0.875rem; }

    /* Laps Section (Accordion) */
    .laps-section .lap { margin-bottom: 1.5rem; }
    .lap-header { display: flex; justify-content: space-between; align-items: center; background-color: #f8fafc; padding: 1rem 1.5rem; border-radius: 0.75rem; cursor: pointer; }
    .lap-header h3 { font-size: 1.125rem; font-weight: 600; margin:0; }
    .lap-meta { color: #64748b; font-size: 0.875rem; display: flex; align-items: center; gap: 1rem; }
    .lap-meta .meta-item { gap: 0.4rem; }
    .lap-header .toggle-icon { transition: transform 0.3s ease; }
    .lap-header.open .toggle-icon { transform: rotate(180deg); }
    
    .lessons-grid { display: none; /* Hidden by default */ grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; margin-top: 1.5rem; }
    .lessons-grid.open { display: grid; }
    .lesson-card { background-color: #fff; border: 1px solid #f1f5f9; border-radius: 1rem; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .lesson-thumbnail-wrapper { position: relative; height: 160px; }
    .lesson-thumbnail { width:100%; height:100%; object-fit: cover; }
    .thumbnail-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.1); }
    .play-icon, .fav-icon { position: absolute; background: rgba(255,255,255,0.8); backdrop-filter: blur(4px); border-radius: 50%; width: 32px; height: 32px; display: flex; justify-content: center; align-items: center; cursor: pointer; }
    .play-icon { bottom: 10px; left: 10px; }
    .fav-icon { top: 10px; right: 10px; }
    .lesson-info { padding: 1rem; }
    .lesson-meta { display: flex; justify-content: space-between; align-items: center; color: #B7924F; font-size: 0.75rem; font-weight: 600; margin-bottom: 0.5rem; text-transform: uppercase; }
    .lesson-title { font-weight: 600; margin-bottom: 1rem; color: #1e293b; }
    .lesson-duration { display: flex; align-items: center; gap: 0.5rem; color: #64748b; font-size: 0.875rem; }


   /* =============================================== */
    /* ===    NEW AND IMPROVED STUDENTS PANEL STYLES   === */
    /* =============================================== */
    .slide-in-panel {
        position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 1050;
        visibility: hidden;
    }
    .slide-in-panel.is-open { visibility: visible; }
    .panel-overlay {
        position: absolute; width: 100%; height: 100%;
        background: rgba(0,0,0,0.5); opacity: 0;
        transition: opacity 0.3s ease;
    }
    .slide-in-panel.is-open .panel-overlay { opacity: 1; }
    .panel-content {
        position: absolute; top: 0; right: 0; width: 100%; max-width: 400px;
        height: 100%; background: #fff;
        box-shadow: -5px 0 15px rgba(0,0,0,0.1);
        transform: translateX(100%); transition: transform 0.3s ease;
        display: flex; flex-direction: column;
    }
    .slide-in-panel.is-open .panel-content { transform: translateX(0); }

    .panel-header {
        padding: 1.5rem; border-bottom: 1px solid #f1f5f9;
    }
    .panel-header h2 { font-size: 1.25rem; font-weight: 600; margin: 0; }
    
    .panel-body {
        flex-grow: 1; display: flex; flex-direction: column;
        padding: 1.5rem; overflow-y: hidden;
    }

    .student-search-bar {
        position: relative; margin-bottom: 1.5rem;
    }
    .student-search-bar i {
        position: absolute; left: 1rem; top: 50%;
        transform: translateY(-50%); color: #94a3b8;
    }
    .student-search-bar input {
        width: 100%; padding: 0.75rem 1rem 0.75rem 2.5rem;
        border-radius: 0.75rem; border: 1px solid #e2e8f0;
        outline: none; font-size: 0.9rem;
    }
    
    .student-list {
        flex-grow: 1;
        overflow-y: auto;
        margin: 0 -1.5rem; /* Extend scroll area to panel edges */
        padding: 0 1.5rem;
    }
    .student-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .student-item:last-child { border-bottom: none; }

    .student-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .student-info img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }
    .student-details .name { font-weight: 500; }
    .student-details .email { font-size: 0.8rem; color: #64748b; }

    .btn-send-message {
        background-color: #fff;
        border: 1px solid #e2e8f0;
        padding: 0.5rem 1rem;
        border-radius: 99px;
        font-size: 0.8rem;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .btn-send-message:hover { background-color: #f8fafc; }



    /* Students Slide-in Panel (You should have this from previous answers) */
</style>
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<div class="course-details-page">


     <header class="course-header">
        <div class="course-header-top">
            <div class="course-title-section">
                <h1>{{ $course->title }}</h1>
                <span class="status-badge status-{{ $course->status }}">{{ ucfirst($course->status) }}</span>
            </div>
            <div class="course-pricing">
                <div class="price">${{ number_format($course->price) }}</div>
                <div class="duration">1 Hr/Session</div>
            </div>
        </div>
        <div class="course-meta">
            <div class="meta-item"><span>{{ optional($course->instructor)->name }}</span></div>
            <div class="meta-item"><i data-lucide="calendar"></i> <span>{{ $course->created_at->format('D, j M Y') }}</span></div>
            <div class="meta-item student-list-trigger">
                <i data-lucide="users"></i> <span>{{ $course->enrollment_details->count() }} Students</span>
            </div>
        </div>
    </header>

    <section class="laps-section">
        @forelse($course->sections as $index => $section)
        <div class="lap">
            <div class="lap-header {{ $index == 0 ? 'open' : '' }}"> {{-- First lap is open by default --}}
                <h3>{{ $section->topic }}</h3>
                <div class="lap-meta">
                    <div class="meta-item"><i data-lucide="book-copy"></i><span>{{ $section->lessons->count() }} lessons</span></div>
                    <div class="meta-item"><i data-lucide="clock"></i><span>16 h : 30 m</span></div>
                </div>
                <i data-lucide="chevron-down" class="toggle-icon"></i>
            </div>
            <div class="lessons-grid {{ $index == 0 ? 'open' : '' }}">
                @foreach($section->lessons as $lesson)
                <div class="lesson-card">
                    <div class="lesson-thumbnail-wrapper">
                        <img src="{{ asset('public/assets/img/placeholder.png') }}" class="lesson-thumbnail" alt="">
                        <div class="thumbnail-overlay"></div>
                        <div class="play-icon"><i data-lucide="play"></i></div>
                        <div class="fav-icon"><i data-lucide="heart"></i></div>
                    </div>
                    <div class="lesson-info">
                        <div class="lesson-meta">
                            <span>Lesson {{ $loop->iteration }}</span>
                            <span>2 h : 30 m</span>
                        </div>
                        <h4 class="lesson-title">{{ $lesson->lecture_title }}</h4>
                        <div class="lesson-duration">
                            <i data-lucide="video"></i>
                            <span>{{ $lesson->duration }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <p>No laps (sections) found for this programme.</p>
        @endforelse
    </section>
</div>

<!-- =============================================== -->
<!-- ===         STUDENTS SLIDE-IN PANEL         === -->
<!-- =============================================== -->
<div id="studentsPanel" class="slide-in-panel">
    <div class="panel-overlay"></div>
    <div class="panel-content">
        <div class="panel-header">
            <h2>Students ({{ $course->enrollment_details->count() }})</h2>
        </div>
        <div class="panel-body">
            <div class="student-search-bar">
                <i data-lucide="search"></i>
                <input type="text" id="studentSearchInput" placeholder="Search...">
            </div>
            <div class="student-list">
                @forelse($course->enrollment_details as $enrollment)
                <div class="student-item">
                    <div class="student-info">
                        <img src="{{ optional($enrollment->student->user)->image_url ?? asset('public/assets/img/author-nav.jpg') }}" alt="">
<div class="student-details">
    <p class="name">{{ optional($enrollment->student)->name }}</p>
    <span class="email">{{ optional($enrollment->student)->email }}</span>
</div>
                    </div>
                    <button class="btn-send-message">Send Message</button>
                </div>
                @empty
                <p>No students enrolled yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ===============================================
    // --- 1. Accordion logic for Laps
    // ===============================================
    document.querySelectorAll('.lap-header').forEach(header => {
        header.addEventListener('click', function() {
            this.classList.toggle('open');
            const lessonsGrid = this.nextElementSibling;
            lessonsGrid.classList.toggle('open');
        });
    });

    // ===============================================
    // --- 2. Students Panel Logic (Unified and Corrected)
    // ===============================================
    const studentTrigger = document.querySelector('.student-list-trigger');
    const studentPanel = document.getElementById('studentsPanel');
    
    if (studentTrigger && studentPanel) {
        const overlay = studentPanel.querySelector('.panel-overlay');
        // Add a close button if you add one to the HTML
        // const closeBtn = studentPanel.querySelector('.close-btn'); 
        
        const openStudentsPanel = () => studentPanel.classList.add('is-open');
        const closeStudentsPanel = () => studentPanel.classList.remove('is-open');

        // Event Listeners
        studentTrigger.addEventListener('click', openStudentsPanel);
        if (overlay) overlay.addEventListener('click', closeStudentsPanel);
        // if (closeBtn) closeBtn.addEventListener('click', closeStudentsPanel);

        // --- Live Search Logic for Students ---
        const searchInput = document.getElementById('studentSearchInput');
        const studentListContainer = studentPanel.querySelector('.student-list');
        const allStudents = Array.from(studentListContainer.querySelectorAll('.student-item'));

        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase().trim();

                allStudents.forEach(studentNode => {
                    const name = studentNode.querySelector('.name')?.textContent.toLowerCase() || '';
                    const email = studentNode.querySelector('.email')?.textContent.toLowerCase() || '';

                    if (name.includes(searchTerm) || email.includes(searchTerm)) {
                        studentNode.style.display = 'flex';
                    } else {
                        studentNode.style.display = 'none';
                    }
                });
            });
        }
    }
});
</script>
@endpush