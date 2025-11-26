@extends('layout.student')
@section('title', $course->title)

@push('styles')
<style>
    .view-more-page { background-color: #F9FAFB; padding: 2rem; }
    
    /* Header & Search */
    .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem; }
    .search-bar { display: flex; align-items: center; background-color: #fff; border: 1px solid #eef2f6; border-radius: 0.75rem; padding: 0.75rem 1rem; flex-grow: 1; }
    .search-bar input { border: none; outline: none; width: 100%; margin-left: 0.75rem; font-size: 1rem; }
    .filter-btn { margin-left: 1rem; padding: 0.75rem; border: 1px solid #eef2f6; background-color: #fff; border-radius: 0.75rem; cursor: pointer; }
    
    /* Main Content Container */
    .page-container { background-color: #fff; border-radius: 1.5rem; padding: 2rem; box-shadow: 0 4px 12px rgba(0,0,0,0.04); }
    
    /* Course Info Header */
    .course-info-header { border-bottom: 1px solid #f1f5f9; padding-bottom: 1.5rem; margin-bottom: 2rem; }
    .course-info-header h1 { font-size: 1.75rem; font-weight: 700; color: #1a202c; margin-bottom: 0.5rem; }
    .course-info-header .meta { display: flex; align-items: center; gap: 1rem; color: #64748b; font-size: 0.875rem; }
    
    /* Rounds (Accordion) Section */
    .rounds-section .round { margin-bottom: 1.5rem; }
    .round-header { display: flex; justify-content: space-between; align-items: center; background-color: #f8fafc; padding: 1rem 1.5rem; border-radius: 0.75rem; cursor: pointer; border: 1px solid #f1f5f9; }
    .round-header h3 { font-size: 1.125rem; font-weight: 600; margin:0; }
    .round-meta { color: #64748b; font-size: 0.875rem; display: flex; align-items: center; gap: 1rem; }
    .meta-item { display: flex; align-items: center; gap: 0.4rem; }
    .round-header .toggle-icon { transition: transform 0.3s ease; }
    .round-header.open .toggle-icon { transform: rotate(180deg); }
    
    .lessons-grid { display: none; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; margin-top: 1.5rem; }
    .lessons-grid.open { display: grid; }
    .lesson-card { background-color: #fff; border: 1px solid #f1f5f9; border-radius: 1rem; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .lesson-thumbnail-wrapper { position: relative; height: 160px; }
    .lesson-thumbnail { width:100%; height:100%; object-fit: cover; }
    .fav-icon { position: absolute; top: 10px; right: 10px; background: rgba(255,255,255,0.8); backdrop-filter: blur(4px); border-radius: 50%; width: 32px; height: 32px; display: flex; justify-content: center; align-items: center; cursor: pointer; }
    .lesson-info { padding: 1rem; }
    .lesson-meta { display: flex; justify-content: space-between; align-items: center; }
    .lesson-tag { background-color: #F9F8F4; color: #B7924F; font-size: 0.75rem; font-weight: 600; padding: 2px 8px; border-radius: 6px; }
    .lesson-duration { color: #64748b; font-size: 0.875rem; display: flex; align-items: center; gap: 0.25rem; }
    .lesson-title { font-weight: 600; margin: 0.75rem 0; color: #1e293b; }
    .progress-bar-wrapper { margin-bottom: 1rem; }
    .progress-bar { width: 100%; height: 6px; background-color: #eef2f6; border-radius: 99px; }
    .progress-bar .progress { height: 100%; background-color: #B7924F; border-radius: 99px; }
    
    .task-status { display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 1rem; margin-top: 1rem; font-weight: 500; }
    .task-status.completed { color: #16a34a; }
    .task-status.pending { color: #ca8a04; }
</style>
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<div class="view-more-page">
 

    <div class="page-container">
        <header class="course-info-header">
            <h1>{{ $course->title }}</h1>
            <div class="meta">
                <span>{{ optional($course->instructor->user)->name }}</span>
                <span>•</span>
                <span>{{ $course->created_at->format('D, j M Y') }}</span>
            </div>
        </header>

        <section class="rounds-section">
            @forelse($course->sections as $index => $section)
            <div class="round">
                <div class="round-header {{ $index == 0 ? 'open' : '' }}">
                    <h3>{{ $section->topic }}</h3>
                    <div class="round-meta">
                        <div class="meta-item"><i data-lucide="book-copy"></i><span>{{ $section->lessons->count() }} lessons</span></div>
                        <div class="meta-item"><i data-lucide="clock"></i><span>{{-- Dummy duration --}} 16 h : 30 m</span></div>
                        <div class="meta-item"><i data-lucide="users"></i><span>{{ $course->users_count }} students</span></div>
                    </div>
                    <i data-lucide="chevron-down" class="toggle-icon"></i>
                </div>
                <div class="lessons-grid {{ $index == 0 ? 'open' : '' }}">
                    @foreach($section->lessons as $lesson)
                    <div class="lesson-card">
                        <div class="lesson-thumbnail-wrapper">
                            <img src="{{ $course->thumb_url }}" class="lesson-thumbnail" alt="">
                            <div class="fav-icon"><i data-lucide="heart"></i></div>
                        </div>
                        <div class="lesson-info">
                            <div class="lesson-meta">
                                <span class="lesson-tag">Lesson {{ $loop->iteration }}</span>
                                <span class="lesson-duration"><i data-lucide="clock"></i>{{ $lesson->duration ?? '2h : 30m' }}</span>
                            </div>
                            <h4 class="lesson-title">{{ $lesson->lecture_title }}</h4>
                            <div class="progress-bar-wrapper">
                                <div class="progress-bar"><div class="progress" style="width: 50%;"></div></div>
                            </div>
                            {{-- Add logic here to check if the task for this lesson is completed --}}
                            @php $isTaskCompleted = $loop->iteration != 1; @endphp
                            <div class="task-status {{ $isTaskCompleted ? 'completed' : 'pending' }}">
                                <i data-lucide="{{ $isTaskCompleted ? 'book-check' : 'clipboard-list' }}"></i>
                                <span>Task {{ $isTaskCompleted ? 'Completed' : 'Pending' }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
            <p>No rounds (sections) found for this programme.</p>
            @endforelse
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Accordion logic for Rounds
    document.querySelectorAll('.round-header').forEach(header => {
        header.addEventListener('click', function() {
            // Toggle classes for visual feedback
            this.classList.toggle('open');
            const lessonsGrid = this.nextElementSibling;
            lessonsGrid.classList.toggle('open');

            // Animate the opening/closing
            if (lessonsGrid.style.maxHeight) {
                lessonsGrid.style.maxHeight = null;
            } else {
                lessonsGrid.style.maxHeight = lessonsGrid.scrollHeight + "px";
            } 
        });
    });
    
    // Auto-open the first round on page load and set its max-height for animation
    const firstRoundHeader = document.querySelector('.round-header.open');
    if (firstRoundHeader) {
        const firstLessonsGrid = firstRoundHeader.nextElementSibling;
        if (firstLessonsGrid) {
            // Add a slight delay to ensure the browser has calculated the height
            setTimeout(() => {
                firstLessonsGrid.style.maxHeight = firstLessonsGrid.scrollHeight + "px";
            }, 10);
        }
    }
    
    // Add transition to the lessons-grid for the animation to work
    document.querySelectorAll('.lessons-grid').forEach(grid => {
        grid.style.transition = 'max-height 0.4s ease-in-out';
        grid.style.overflow = 'hidden';
    });
});
</script>
@endpush