@extends('layout.student')
@section('title', $course->title)

@push('styles')
<style>
    .course-show-page { background-color: #F9FAFB; padding: 2rem; }
    /* Layout */
    .course-layout { display: grid; grid-template-columns: 1fr 350px; gap: 2rem; align-items: start; }
    .main-column, .library-sidebar { display: flex; flex-direction: column; gap: 2.5rem; }
    
    /* Section Headers */
    .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
    .section-header h2 { font-size: 1.5rem; font-weight: 700; color: #1a202c; }
    .see-all-link { color: #B7924F; text-decoration: none; font-weight: 500; }
    .carousel-controls { display:flex; gap: 0.5rem; }
    .carousel-controls button { background-color: #fff; border: 1px solid #eef2f6; border-radius: 50%; width: 36px; height: 36px; cursor: pointer; display:flex; justify-content:center; align-items:center; }
    
    /* Premium Programme Card */
    .premium-card { background-color: #fff; border-radius: 1.25rem; box-shadow: 0 4px 12px rgba(0,0,0,0.04); overflow: hidden; }
    .premium-thumbnail-wrapper { position: relative; height: 350px; }
    .premium-thumbnail { width: 100%; height: 100%; object-fit: cover; }
    .premium-fav-icon { position: absolute; top: 1rem; right: 1rem; background: rgba(255,255,255,0.8); backdrop-filter:blur(4px); border-radius: 50%; width: 36px; height: 36px; display:flex; justify-content:center; align-items:center; cursor:pointer;}
    .premium-info { padding: 1.5rem 2rem; }
    .premium-info .title-price { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom: 1rem; }
    .premium-info h3 { font-size: 1.5rem; font-weight: 700; }
    .premium-info .price { font-size: 1.25rem; font-weight: 600; color: #B7924F; }
    .premium-meta { display: flex; align-items: center; gap: 1.5rem; color: #64748b; margin-bottom: 1.5rem; font-size: 0.875rem; }
    .meta-item { display: flex; align-items: center; gap: 0.5rem; }
    .premium-footer { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 1.5rem; margin-top: 1.5rem; }
    .instructor-info { display: flex; align-items: center; gap: 0.75rem; }
    .instructor-info img { width: 40px; height: 40px; border-radius: 50%; }
    .instructor-info .name { font-weight: 600; }
    .instructor-info .role { font-size: 0.8rem; color: #94a3b8; }
    .btn-view-more { background-color: #1a202c; color: #fff; border: none; padding: 0.75rem 1.5rem; border-radius: 99px; font-weight: 500; cursor: pointer; }

    /* Support Programmes Grid */
    .support-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.5rem; }
    .support-card { background:#fff; border-radius:1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow:hidden; }
    .support-card .thumbnail { height: 120px; width: 100%; object-fit: cover; }
    .support-card .info { padding: 1rem; }
    .support-card h4 { font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; }
    .support-card .meta { display:flex; align-items:center; gap:1rem; color:#94a3b8; font-size:0.75rem; margin-bottom: 0.75rem; }

    /* Library Sidebar */
    .library-sidebar .card { background-color: #fff; border-radius: 1.25rem; padding: 1.5rem; }
    .library-list { display: flex; flex-direction: column; gap: 1rem; }
    .library-item { display: flex; align-items: center; gap: 1rem; }
    .library-item .thumbnail-wrapper { position:relative; width: 100px; height: 60px; flex-shrink:0; }
    .library-item .thumbnail { width: 100%; height: 100%; object-fit: cover; border-radius: 0.5rem; }
    .library-item-info .tag { background-color: #F9F8F4; color: #B7924F; font-size: 0.7rem; padding: 2px 6px; border-radius: 4px; display: inline-block; margin-bottom: 0.25rem; }
    .library-item-info h4 { font-size: 0.875rem; font-weight: 600; margin-bottom: 0.25rem; }
    .library-item-info .instructor { font-size: 0.75rem; color: #64748b; }
    .library-item .progress-bar { width:100%; height:4px; background:#eef2f6; border-radius:99px; margin-top:0.5rem; }
</style>
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<div class="course-show-page">
    <div class="course-layout">
        <div class="main-column">
            {{-- Premium Programmes Section --}}
            <section class="premium-programmes">
                <div class="section-header">
                    <h2>Premium Programmes</h2>
                    <div class="carousel-controls">
                        <button><i data-lucide="chevron-left"></i></button>
                        <button><i data-lucide="chevron-right"></i></button>
                    </div>
                </div>
                <div class="premium-card">
                    <div class="premium-thumbnail-wrapper">
                        <img src="{{ $course->thumb_url }}" class="premium-thumbnail" alt="{{ $course->title }}">
                        <div class="premium-fav-icon"><i data-lucide="heart"></i></div>
                    </div>
                    <div class="premium-info">
                        <div class="title-price">
                            <h3>{{ $course->title }}</h3>
                            <span class="price">
                                <img src="{{ asset('public/assets/img/rial-symbol.svg') }}" height="20" alt="currency">
                                {{ number_format($course->price) }}
                            </span>
                        </div>
                        <div class="premium-meta">
                            <div class="meta-item"><i data-lucide="book-copy"></i><span>{{ $course->lessons_count }} lessons</span></div>
                            <div class="meta-item"><i data-lucide="clock"></i><span>{{ $course->duration ?? '14 h : 30 m' }}</span></div>
                            <div class="meta-item"><i data-lucide="users"></i><span>{{ $course->users_count }} members</span></div>
                        </div>
                        <div class="premium-footer">
                            <div class="instructor-info">
                                <img src="{{ optional($course->instructor->user)->image_url }}">
                                <div>
                                    <strong class="name">{{ optional($course->instructor->user)->name }}</strong><br>
                                    <small class="role">Coach</small>
                                </div>
                            </div>
<a href="{{ route('student.programmes.viewMore', [app()->getLocale(), $course->id]) }}" class="btn-view-more">View More</a>
</div>
                    </div>
                </div>
            </section>

            {{-- Support Programmes Section --}}
            <section class="support-programmes">
                <div class="section-header">
                    <h2>Support Programmes</h2>
                    <div class="carousel-controls">
                        <button><i data-lucide="chevron-left"></i></button>
                        <button><i data-lucide="chevron-right"></i></button>
                    </div>
                </div>
                <div class="support-grid">
                    @forelse($supportProgrammes as $supportCourse)
                    <div class="support-card">
                        <img src="{{ $supportCourse->thumb_url ?? asset('public/assets/img/placeholder.png') }}" class="thumbnail" alt="{{ $supportCourse->title }}">
                        <div class="info">
                            <h4>{{ $supportCourse->title }}</h4>
                            <div class="meta">
                                <div class="meta-item"><i data-lucide="book-copy"></i><span>{{ $supportCourse->lessons_count }}</span></div>
                                <div class="meta-item"><i data-lucide="clock"></i><span>{{ $supportCourse->duration ?? '14h 30m' }}</span></div>
                            </div>
                            <div class="instructor-info">
                                <img src="{{ optional($supportCourse->instructor->user)->image_url }}">
                                <div class="details">
                                    <strong class="name">{{ optional($supportCourse->instructor->user)->name }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p>No other programmes available.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <aside class="library-sidebar">
            <div class="card">
                <div class="section-header">
                    <h3>My Library</h3>
                    <a href="{{ route('student.programmes.index', app()->getLocale()) }}" class="see-all-link">See All</a>
                </div>
                <div class="library-list">
                    @forelse($myLibraryLessons as $lesson)
                    <div class="library-item">
                        <div class="thumbnail-wrapper">
                            <img src="{{ $course->thumb_url }}" class="thumbnail">
                        </div>
                        <div class="library-item-info">
                            <span class="tag">Lesson {{-- lesson number needed --}}</span>
                            <h4>{{ $lesson->lecture_title }}</h4>
                            <span class="instructor">{{ optional($lesson->course->instructor->user)->name }}</span>
                            <div class="progress-bar"><div style="width: 50%;"></div></div>
                        </div>
                    </div>
                    @empty
                    <p>Your library is empty.</p>
                    @endforelse
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection