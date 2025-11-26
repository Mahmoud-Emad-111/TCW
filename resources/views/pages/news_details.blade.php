@extends('layout.frontend')
@section('title', $newsItem->title)

@push('styles')
<style>
    .news-details-page { background-color: #F9FAFB; padding: 2rem 0 6rem; }
    .page-hero-banner {
        background-color: #2D574E; /* Dark Green */
        color: #fff;
        padding: 4rem 0;
        border-radius: 1.5rem;
        text-align: center;
        margin-bottom: 4rem;
    }
    .page-hero-banner h1 { font-size: 3rem; font-weight: 700; }
    
    .details-layout { 
        display: grid; 
        grid-template-columns: 1fr 350px; 
        gap: 2.5rem; 
        align-items: start; 
    }
    
    /* Article Card */
    .news-article-card { 
        background-color: #fff; 
        border-radius: 1.25rem; 
        box-shadow: 0 4px 12px rgba(0,0,0,0.04); 
        overflow: hidden; 
    }
    .article-thumbnail { 
        width: 100%; 
        height: 400px; 
        object-fit: cover; 
    }
    .article-content { padding: 2.5rem; }
    .article-meta { 
        display: flex; 
        justify-content: space-between; 
        font-size: 0.875rem; 
        color: var(--text-light); 
        padding-bottom: 0.75rem; 
        margin-bottom: 1.5rem; 
        border-bottom: 1px solid #f1f5f9; 
    }
    .article-title { 
        font-size: 2rem; 
        font-weight: 700; 
        margin-bottom: 1rem; 
        color: var(--dark-color); 
    }
    .article-body { 
        line-height: 1.8; 
        color: var(--text-light); 
    }
    .article-body h4 { font-weight: 600; margin-top: 2.5rem; margin-bottom: 1rem; color: var(--dark-color); }
    .article-body ul { padding-left: 20px; }
    .article-body ul li { margin-bottom: 0.75rem; }

    /* ======================================= */
    /* ======== CORRECTED SIDEBAR STYLES ========= */
    /* ======================================= */
    .sidebar-card { 
        background-color: #f8fafc; /* Light gray background */
        border-radius: 1.25rem; 
        padding: 1.5rem; 
        border: 1px solid #eef2f6;
    }
    .sidebar-card h3 { 
        font-size: 1.25rem; 
        font-weight: 600; 
        margin-bottom: 1.5rem; 
        color: var(--dark-color);
    }
    .sidebar-course-card {
        background-color: #fff;
        border-radius: 1rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .sidebar-course-card:last-child { margin-bottom: 0; }
    .sidebar-course-card .thumbnail {
        height: 160px; /* Adjust height for sidebar cards */
        width: 100%;
        object-fit: cover;
    }
    .sidebar-course-card .content {
        padding: 1.25rem;
    }
    .sidebar-course-card .meta {
        display: flex;
        justify-content: space-between;
        font-size: 0.8rem;
        color: var(--text-light);
        padding-bottom: 0.75rem;
        margin-bottom: 0.75rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .sidebar-course-card .title {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .sidebar-course-card .excerpt {
        font-size: 0.875rem;
        line-height: 1.6;
        color: var(--text-light);
        margin-bottom: 1rem;
    }
    .btn-read-more {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background-color: var(--dark-color);
        color: #fff;
        padding: 0.6rem 1.2rem;
        border-radius: 99px;
        text-decoration: none;
        font-weight: 500;
    }
    /* =============================================== */
    /* ========  MOBILE RESPONSIVE STYLES  ======== */
    /* =============================================== */
    @media (max-width: 991px) {
        .details-layout {
            grid-template-columns: 1fr; /* Stack the columns on top of each other */
        }
        
        .sidebar {
            margin-top: 2.5rem; /* Add some space above the sidebar when it's stacked */
        }

        .page-hero-banner {
            padding: 3rem 1rem;
            margin-bottom: 2rem;
        }
        .page-hero-banner h1 {
            font-size: 2rem; /* Make title smaller on mobile */
        }
        .article-thumbnail {
            height: 250px; /* Make image smaller on mobile */
        }
        .article-content {
            padding: 1.5rem;
        }
        .article-title {
            font-size: 1.5rem; /* Make article title smaller on mobile */
        }
    }
</style>
@endpush

@section('content')
<div class="container news-details-page">
    <!-- PAGE HERO BANNER -->
    <section class="page-hero-banner">
        <h1>News details</h1>
    </section>

    <div class="details-layout">
        <!-- MAIN ARTICLE CONTENT -->
        <div class="news-article-card">
            <img src="{{ $newsItem->image_url ?? asset('public/assets/img/news-details-placeholder.jpg') }}" alt="{{ $newsItem->title }}" class="article-thumbnail">
            <div class="article-content">
                <div class="article-meta">
                    <span>{{ $newsItem->category }}</span>
                    <span>{{ $newsItem->created_at->format('F j, Y') }}</span>
                </div>
                <h1 class="article-title">{{ $newsItem->title }}</h1>
                <div class="article-body">
                    <p>{{ $newsItem->excerpt }}</p>
                    <p>{!! $newsItem->content !!}</p> {{-- Use {!! !!} to render HTML content if any --}}
                    <h4>What to Expect?</h4>
                    <ul>
                        <li>Expert-Led Courses – Learn from industry professionals with hands-on experience.</li>
                        <li>Interactive Content – Enjoy quizzes, case studies, and real-world applications.</li>
                        <li>Flexible Learning – Study at your own pace with on-demand access.</li>
                        <li>Certification – Earn official certificates upon course completion.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-card">
                <h3>Recent Courses</h3>
                @forelse($recentCourses as $course)
                <div class="sidebar-course-card">
                    <img src="{{ $course->thumb_url ?? asset('public/assets/img/placeholder.jpg') }}" alt="{{ $course->title }}" class="thumbnail">
                    <div class="content">
                         <div class="meta">
                            <span>{{ optional($course->category)->name ?? 'Learning' }}</span>
                            <span>{{ $course->created_at->format('F j, Y') }}</span>
                        </div>
                        <h4 class="title">{{ $course->title }}</h4>
                        <p class="excerpt">{{ Str::limit($course->short_description, 60) }}</p>
                        <a href="{{ route('pages.programmes.details', [app()->getLocale(), $course->id]) }}" class="btn-read-more">Read more <i data-lucide="arrow-right"></i></a>
                    </div>
                </div>
                @empty
                <p>No recent courses to show.</p>
                @endforelse
            </div>
        </aside>
    </div>
</div>
@endsection