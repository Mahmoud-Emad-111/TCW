@extends('layout.student')
@section('title', 'My Programmes')

@push('styles')
<style>
    /* Main Page Styles */
    .programmes-page { background-color: #F9FAFB; padding: 2rem; }
    
    /* Header: Search and Filter */
    .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem; }
    .search-bar { display: flex; align-items: center; background-color: #fff; border: 1px solid #eef2f6; border-radius: 0.75rem; padding: 0.75rem 1rem; flex-grow: 1; }
    .search-bar input { border: none; outline: none; width: 100%; margin-left: 0.75rem; font-size: 1rem; }
    .filter-btn { margin-left: 1rem; padding: 0.75rem; border: 1px solid #eef2f6; background-color: #fff; border-radius: 0.75rem; cursor: pointer; }
    
    /* Page Title */
    .page-title { font-size: 2rem; font-weight: 700; color: #1a202c; margin-bottom: 1.5rem; }

    /* Programmes Grid */
    .programmes-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; }
    
    /* Individual Programme Card */
    .programme-card {
        background-color: #fff;
        border: 1px solid #f1f5f9;
        border-radius: 1.25rem; /* Softer, larger radius */
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .programme-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.06);
    }
    
    /* Thumbnail Section */
    .thumbnail-wrapper { position: relative; height: 180px; }
    .thumbnail { width: 100%; height: 100%; object-fit: cover; }
    .fav-icon { position: absolute; top: 1rem; right: 1rem; background: rgba(255,255,255,0.8); backdrop-filter: blur(4px); border-radius: 50%; width: 32px; height: 32px; display: flex; justify-content: center; align-items: center; cursor: pointer; }
    
    /* Meta Tags (Date & Duration) */
    .meta-tags { display: flex; align-items: center; gap: 1rem; padding: 1rem 1.25rem 0.5rem; }
    .meta-tag { background-color: #F9F8F4; color: #B7924F; font-size: 0.75rem; padding: 4px 10px; border-radius: 6px; font-weight: 500; }
    .meta-tag.duration { background-color: transparent; color: #64748b; display: flex; align-items: center; gap: 0.25rem; padding: 0; }

    /* Main Info Section */
    .programme-info { padding: 0.5rem 1.25rem 1rem; flex-grow: 1; display: flex; flex-direction: column; }
    .programme-title { font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b; }
    .programme-description { font-size: 0.875rem; color: #64748b; margin-bottom: 1rem; flex-grow: 1; line-height: 1.6; }
    
    /* Progress Bar */
    .progress-bar-wrapper { margin-bottom: 1rem; }
    .progress-bar { width: 100%; height: 6px; background-color: #eef2f6; border-radius: 99px; }
    .progress-bar .progress { height: 100%; background-color: #B7924F; border-radius: 99px; }
    
    /* Footer Section */
    .programme-footer { display: flex; justify-content: space-between; align-items: center; padding: 1rem 1.25rem; border-top: 1px solid #f1f5f9; }
    .instructor-info { display: flex; align-items: center; gap: 0.5rem; }
    .instructor-info img { width: 32px; height: 32px; border-radius: 50%; }
    .instructor-info .details { display: flex; flex-direction: column; }
    .instructor-info .name { font-size: 0.875rem; font-weight: 500; }
    .instructor-info .role { font-size: 0.75rem; color: #94a3b8; }
    .btn-watch { background-color: #1a202c; color: #fff; border: none; padding: 0.6rem 1.2rem; border-radius: 99px; font-weight: 500; text-decoration: none; font-size: 0.8rem; }
</style>
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<div class="programmes-page">


    <h1 class="page-title">My Programme's</h1>

    <div class="programmes-grid">
        @forelse($programmes as $course)
        <div class="programme-card">
            <div class="thumbnail-wrapper">
<img src="{{ $course->thumb_url }}" class="thumbnail" alt="{{ $course->title }}">
                <div class="fav-icon"><i data-lucide="heart"></i></div>
            </div>
            
            <div class="programme-info">
                <div class="meta-tags">
                    <span class="meta-tag">{{ $course->created_at->diffForHumans() }}</span>
                    <span class="meta-tag duration"><i data-lucide="clock"></i> {{ $course->duration ?? '2h : 30m' }}</span>
                </div>
                <h3 class="programme-title">{{ $course->title }}</h3>
                <p class="programme-description">{{ Str::limit($course->short_description, 100) }}</p>
                <div class="progress-bar-wrapper">
                    <div class="progress-bar"><div class="progress" style="width: 75%;"></div></div>
                </div>
            </div>

            <div class="programme-footer">
                <div class="instructor-info">
                    <img src="{{ optional($course->instructor->user)->image_url ?? asset('public/assets/img/author-nav.jpg') }}">
                    <div class="details">
                        <span class="name">{{ optional($course->instructor->user)->name }}</span>
                        <span class="role">Coach</span>
                    </div>
                </div>
                {{-- Add logic here to change button text based on progress --}}
    <a href="{{ route('student.programmes.show', [app()->getLocale(), $course->id]) }}" class="btn-watch">
        Continue Watching
    </a>
    </div>
        </div>
        @empty
        <div class="col-span-full text-center">
            <p>You have not enrolled in any programmes yet.</p>
        </div>
        @endforelse
    </div>

    <div class="pagination-container mt-4">
        {{ $programmes->links() }}
    </div>
</div>
@endsection