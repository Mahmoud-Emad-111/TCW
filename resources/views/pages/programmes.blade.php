@extends('layout.frontend')
@section('title', 'Programmes')

@push('styles')
<style>
    .programmes-page-container { padding: 0 2rem 6rem; }
    
    /* Hero Banner for Programmes Page */
    .page-hero-banner {
        background-color: #2D574E; /* Dark Green */
        color: #fff;
        padding: 4rem 2rem;
        border-radius: 1.5rem;
        text-align: center;
        margin-bottom: 4rem;
    }
    .page-hero-banner h1 { font-size: 3rem; font-weight: 700; margin-bottom: 1rem; }
    .page-hero-banner p { font-size: 1.125rem; max-width: 600px; margin: 0 auto 2rem; opacity: 0.9; }
    .hero-search-bar {
        position: relative;
        max-width: 500px;
        margin: 0 auto;
    }
    .hero-search-bar input {
        width: 100%;
        padding: 1rem 1.25rem 1rem 3rem;
        border: none;
        border-radius: 99px;
        font-size: 1rem;
    }
    .hero-search-bar .icon { position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: #94a3b8; }
    
    /* Programmes Section Styles */
    .programmes-section { max-width: 1200px; margin: 0 auto; }
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2.5rem;
    }
    .section-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark-color);
    }
    .carousel-controls {
        display: flex;
        gap: 0.75rem;
    }
    .carousel-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #fff;
        border: 1px solid var(--border-color);
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    .carousel-btn.dark {
        background-color: var(--dark-color);
        color: #fff;
        border-color: var(--dark-color);
    }
    .carousel-btn:hover {
        transform: scale(1.1);
    }
    
    /* Programme Card Grid */
    .programmes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.5rem;
    }

    /* Individual Programme Card Styles */
    .programme-card {
        background-color: #fff;
        border: 1px solid var(--border-color);
        border-radius: 1rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .programme-thumbnail {
        position: relative;
        height: 180px;
    }
    .programme-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .fav-icon {
        position: absolute;
        top: 1rem; right: 1rem;
        background: rgba(255,255,255,0.8);
        backdrop-filter: blur(4px);
        border-radius: 50%;
        width: 32px; height: 32px;
        display: flex; justify-content: center; align-items: center;
        cursor: pointer;
    }
    .programme-info {
        padding: 1.25rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .programme-title-price {
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        margin-bottom: 0.75rem;
    }
    .programme-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--dark-color);
    }
    .programme-price {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary-color);
        display: flex;
        align-items: center;
        gap: 0.25rem;
        flex-shrink: 0;
    }
    .programme-meta {
        display: flex;
        align-items: center;
        gap: 1rem;
        font-size: 0.8rem;
        color: var(--text-light);
        margin-bottom: 1rem;
        flex-grow: 1; /* Pushes footer down */
    }
    .programme-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #f1f5f9;
        padding-top: 1rem;
        margin-top: 1rem;
    }
    .instructor-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .instructor-info img {
        width: 32px;
        height: 32px;
        border-radius: 50%;
    }
    .instructor-info .name {
        font-weight: 500;
    }
    .btn-view-more {
        background-color: var(--dark-color);
        color: #fff;
        font-size: 0.8rem;
        padding: 0.5rem 1rem;
        border-radius: 99px;
        text-decoration: none;
    }
    
    /* Pagination Styles */
    .pagination-container {
        display: flex;
        justify-content: center; /* Center pagination */
        padding-top: 2.5rem;
        margin-top: 1.5rem;
    }
    .pagination {
        display: flex;
        gap: 0.5rem;
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .page-item .page-link {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 40px;
        height: 40px;
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        text-decoration: none;
        color: #64748b;
        font-weight: 500;
    }
    .page-item.active .page-link {
        background-color: var(--dark-color);
        border-color: var(--dark-color);
        color: #fff;
    }
    .page-item.disabled { display: none; } /* Hide disabled prev/next arrows */
    /* ======================================= */
    /* ====== Support Programmes Section ===== */
    /* ======================================= */
    .support-programmes-section {
        margin-top: 4rem; /* Add space from the section above */
    }

    .support-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); /* Responsive grid for smaller cards */
        gap: 1.5rem;
    }

    .support-card {
        background-color: #fff;
        border: 1px solid var(--border-color);
        border-radius: 1.25rem; /* Softer radius */
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .support-card .thumbnail {
        position: relative;
        height: 140px; /* Smaller thumbnail */
    }
    .support-card .thumbnail img {
        width: 100%; height: 100%; object-fit: cover;
    }

    .support-card .info {
        padding: 1rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .support-card .title-price {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 0.5rem;
    }
    .support-card .title {
        font-size: 0.9rem; /* Smaller title */
        font-weight: 600;
        color: var(--dark-color);
    }
    .support-card .price {
        font-size: 0.9rem; /* Smaller price */
        font-weight: 600;
        color: var(--primary-color);
        display: flex;
        align-items: center;
        gap: 0.25rem;
        flex-shrink: 0;
    }

    .support-card .meta {
        display: flex;
        align-items: center;
        gap: 0.75rem; /* Less gap */
        font-size: 0.75rem; /* Smaller meta font */
        color: var(--text-light);
        margin-bottom: 1rem;
        flex-grow: 1;
    }

    .support-card .footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #f1f5f9;
        padding: 0.75rem 1rem;
    }
    .support-card .instructor img {
        width: 28px; height: 28px; /* Smaller avatar */
    }
    .support-card .instructor .name {
        font-size: 0.8rem;
    }
     .support-card .instructor .role {
        font-size: 0.7rem; color: #94a3b8;
    }
    .support-card .btn-view-more {
        font-size: 0.75rem; /* Smaller button text */
        padding: 0.4rem 0.8rem; /* Smaller button padding */
    }
</style>
@endpush

@section('content')
<div class="container programmes-page-container">
    
    <!-- PAGE HERO BANNER -->
    <section class="page-hero-banner">
        <h1>Programmes</h1>
        <p>At TCW, we offer interactive Programmes to help you gain new skills, advance your career, and explore new fields with expert guidance.</p>
        <form action="{{ route('pages.programmes', app()->getLocale()) }}" method="GET" class="hero-search-bar">
            <i data-lucide="search" class="icon"></i>
            <input type="text" name="search" placeholder="Search your course here..." value="{{ request('search') }}">
        </form>
    </section>

    <!-- PREMIUM PROGRAMMES SECTION -->
    <section class="programmes-section">
        <div class="section-header">
            <h2 class="section-title">Premium Programmes</h2>
            <div class="carousel-controls">
                <button class="carousel-btn"><i data-lucide="arrow-left"></i></button>
                <button class="carousel-btn dark"><i data-lucide="arrow-right"></i></button>
            </div>
        </div>
        
        <div class="programmes-grid">
            @forelse($programmes as $course)
            <div class="programme-card">
                <div class="programme-thumbnail">
                    <img src="{{ $course->thumb_url ?? asset('public/assets/img/placeholder.jpg') }}" alt="{{ $course->title }}">
                    <div class="fav-icon"><i data-lucide="heart"></i></div>
                </div>
                <div class="programme-info">
                    <div class="programme-title-price">
                        <h3 class="programme-title">{{ $course->title }}</h3>
                        <span class="programme-price">
                             <img src="{{ asset('public/assets/img/rial-symbol.svg') }}" height="16" alt="currency">
                            {{ number_format($course->price) }}
                        </span>
                    </div>
                    <div class="programme-meta">
                        <span><i data-lucide="book-copy"></i> {{ $course->lessons_count }} lessons</span>
                        <span><i data-lucide="clock"></i> {{ $course->duration ?? '14h 30m' }}</span>
                        <span><i data-lucide="users"></i> {{ $course->users_count }} members</span>
                    </div>
                    <div class="programme-footer">
                        <div class="instructor-info">
                            <img src="{{ optional(optional($course->instructor)->user)->image_url ?? asset('public/assets/img/author-nav.jpg') }}">
                            <div class="details">
                                <span class="name">{{ optional(optional($course->instructor)->user)->name }}</span>
                                <small class="role">Coach</small>
                            </div>
                        </div>
                        <a href="{{ route('pages.programmes.details', [app()->getLocale(), $course->id]) }}" class="btn-view-more">View More</a>

                    </div>
                </div>
            </div>
            @empty
            <p>No programmes found matching your search.</p>
            @endforelse
        </div>

        <div class="pagination-container mt-5">
             {{ $programmes->links() }}
        </div>
    </section>

<!-- =============================================== -->
    <!-- ===      NEW SUPPORT PROGRAMMES SECTION     === -->
    <!-- =============================================== -->
    <section class="support-programmes-section">
        <div class="section-header">
            <h2 class="section-title">Support Programmes</h2>
            <div class="carousel-controls">
                <button class="carousel-btn"><i data-lucide="arrow-left"></i></button>
                <button class="carousel-btn dark"><i data-lucide="arrow-right"></i></button>
            </div>
        </div>
        <div class="support-grid">
            @forelse($supportProgrammes as $course)
            <div class="support-card">
                <div class="thumbnail">
                    <img src="{{ $course->thumb_url ?? asset('public/assets/img/placeholder.jpg') }}" alt="{{ $course->title }}">
                    <div class="fav-icon"><i data-lucide="heart"></i></div>
                </div>
                <div class="info">
                    <div class="title-price">
                        <h3 class="title">{{ $course->title }}</h3>
                        <span class="price">
                             <img src="{{ asset('public/assets/img/rial-symbol.svg') }}" height="14" alt="currency">
                            {{ number_format($course->price) }}
                        </span>
                    </div>
                    <div class="meta">
                        <span><i data-lucide="book-copy"></i> {{ $course->lessons_count }}</span>
                        <span><i data-lucide="clock"></i> {{ $course->duration ?? '14h 30m' }}</span>
                        <span><i data-lucide="users"></i> {{ $course->users_count }}</span>
                    </div>
                </div>
                <div class="footer">
                    <div class="instructor-info instructor">
                        <img src="{{ optional(optional($course->instructor)->user)->image_url ?? asset('public/assets/img/author-nav.jpg') }}">
                        <div>
                            <span class="name">{{ optional(optional($course->instructor)->user)->name }}</span>
                            <span class="role">Coach</span>
                        </div>
                    </div>
                    <a href="{{ route('pages.programmes.details', [app()->getLocale(), $course->id]) }}" class="btn-view-more">View More</a>

                </div>
            </div>
            @empty
            <p>No support programmes available at the moment.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection