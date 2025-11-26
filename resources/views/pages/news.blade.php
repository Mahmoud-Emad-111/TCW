@extends('layout.frontend')
@section('title', 'News')

@push('styles')
<style>
    .news-page-container { padding: 0 2rem 6rem; }
    
    /* Hero Banner for News Page */
    .page-hero-banner {
        background-color: #2D574E; /* Dark Green */
        color: #fff;
        padding: 4rem 0;
        border-radius: 1.5rem;
        text-align: center;
        margin-bottom: 4rem;
    }
    .page-hero-banner h1 {
        font-size: 3rem;
        font-weight: 700;
    }
    
    /* ======================================= */
    /* ======== NEW News Card Styles ========= */
    /* ======================================= */
    .news-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 2rem;
    }
    .news-card {
        background-color: #fff;
        border-radius: 1.25rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
     .news-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.07);
    }

    .news-thumbnail img {
        width: 100%;
        height: 220px; /* Increased height for better look */
        object-fit: cover;
    }

    .news-content {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .news-meta {
        display: flex;
        justify-content: space-between;
        font-size: 0.8rem;
        color: var(--text-light);
        padding-bottom: 0.75rem;
        margin-bottom: 0.75rem;
        border-bottom: 1px solid #f1f5f9; /* Separator line */
    }

    .news-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.75rem;
    }

    .news-excerpt {
        line-height: 1.7;
        margin-bottom: 1.5rem;
        flex-grow: 1; /* Pushes the button to the bottom */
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
        align-self: flex-start; /* Align button to the left */
    }
    
    /* Pagination (same as previous correct answer) */
.pagination-container {
        display: flex;
        justify-content: center;
        padding-top: 3rem;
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
        min-width: 40px;
        height: 40px;
        padding: 0 0.5rem;
        border: none;
        border-radius: 0.5rem;
        text-decoration: none;
        color: var(--dark-color);
        font-weight: 500;
        background-color: #fff;
    }
    .page-item.active .page-link {
        background-color: var(--primary-color);
        color: #fff;
    }
    .page-item.disabled .page-link {
        color: #ccc;
        pointer-events: none;
    }
    /* Hide previous/next text, show only arrows if needed */
    .page-link[rel="prev"], .page-link[rel="next"] {
        /* You can style arrows here if needed */
    }
    
    .pagination-container {
    display: flex;
    justify-content: center; /* Center the pagination */
    padding-top: 3rem;
}
.pagination {
    display: flex;
    align-items: center; /* Vertically align items */
    gap: 1.5rem; /* Space between numbers and text */
    list-style: none;
    padding: 0;
    margin: 0;
}
.page-item .page-link {
    text-decoration: none;
    color: var(--dark-color);
    font-weight: 500;
    font-size: 1rem;
    border: none;
    background: none;
    padding: 0;
}
/* Style for the active page number */
.page-item.active .page-link {
    background-color: var(--primary-color); /* The tan color */
    color: #fff;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: 600;
}
/* Hide the "Prev" button if it's the first page */
.page-item:first-child a[rel="prev"] {
    display: none;
}
/* Hide dots (...) if they appear */
.page-item.disabled {
    display: none;
}

    </style>
@endpush

@section('content')
<div class="container news-page-container">
    <section class="page-hero-banner">
        <h1>News</h1>
    </section>

    <div class="news-grid">
        @forelse($news as $newsItem)
        <div class="news-card">
            <div class="news-thumbnail">
                <img src="{{ $newsItem->image_url }}" alt="{{ $newsItem->title }}">
            </div>
            <div class="news-content">
                <div class="news-meta">
                    <span>{{ $newsItem->category }}</span>
                    <span>{{ $newsItem->created_at->format('F j, Y') }}</span>
                </div>
                <h3 class="news-title">{{ $newsItem->title }}</h3>
                <p class="news-excerpt">{{ $newsItem->excerpt }}</p>
                {{-- =============================================== --}}
                {{-- ============  THIS LINK IS NOW CORRECT ============ --}}
                {{-- =============================================== --}}
                <a href="{{ route('pages.news.details', [app()->getLocale(), $newsItem->slug]) }}" class="btn-read-more">Read more <i data-lucide="arrow-right"></i></a>
            </div>
        </div>
        @empty
        <p>No news articles found.</p>
        @endforelse
    </div>

    <div class="pagination-container">
        {{ $news->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection