@extends('layout.frontend')
@section('title', 'Stories')

@push('styles')
<style>
    .stories-page-container {
        padding: 0 2rem 6rem;
    }

    /* Hero Banner for Stories Page */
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

    /* Reels Grid Styles */
    .reels-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 1.5rem;
    }
    .reel-card {
        position: relative;
        padding-top: 125%; /* 4:5 Aspect Ratio for vertical video */
        background-color: #f0f0f0;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        cursor: pointer;
        transition: transform 0.2s ease;
    }
    .reel-card:hover {
        transform: translateY(-5px);
    }
    .reel-video {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .reel-card .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to top, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0) 50%);
        pointer-events: none; /* Allows mouse events to pass through to the video */
    }
    .reel-card .views-count {
        position: absolute;
        bottom: 1rem;
        left: 1rem;
        background-color: rgba(0,0,0,0.6);
        color: #fff;
        padding: 0.25rem 0.6rem;
        border-radius: 99px;
        font-size: 0.75rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        pointer-events: none;
    }

    /* Loading Spinner for Infinite Scroll */
    .loading-spinner {
        display: none; /* Hidden by default */
        text-align: center;
        padding: 2rem;
    }
    .loading-spinner i {
        width: 32px;
        height: 32px;
        color: var(--primary-color);
    }

    /* Keyframes for spin animation */
    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }
    .animate-spin {
      animation: spin 1s linear infinite;
    }


</style>
@endpush

@section('content')
<div class="container stories-page-container">
    <!-- PAGE HERO BANNER -->
    <section class="page-hero-banner">
        <h1>Stories</h1>
    </section>

    <!-- REELS GRID -->
    <div class="reels-grid" id="reels-grid">
        @include('partials._reel_card', ['reels' => $reels])
    </div>

    {{-- This element is a trigger for the infinite scroll --}}
    <div id="load-more" style="display: none;">
        <a href="{{ $reels->nextPageUrl() }}"></a>
    </div>

    <div id="loading-spinner" class="loading-spinner">
        <i data-lucide="loader-2" class="animate-spin"></i>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hover-play for existing cards
    document.querySelectorAll('.reel-card').forEach(card => {
        const video = card.querySelector('.reel-video');
        if (video) {
            card.addEventListener('mouseenter', () => video.play().catch(e => {}));
            card.addEventListener('mouseleave', () => { video.pause(); video.currentTime = 0; });
        }
    });

    // --- INFINITE SCROLL LOGIC ---
    const grid = document.getElementById('reels-grid');
    const loadMoreTrigger = document.getElementById('load-more');
    const loadingSpinner = document.getElementById('loading-spinner');
    let isLoading = false;

    const loadMoreReels = () => {
        const nextUrl = loadMoreTrigger.querySelector('a')?.href;
        if (!nextUrl || isLoading) {
            return;
        }

        isLoading = true;
        loadingSpinner.style.display = 'block';

        fetch(nextUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(response => response.text())
            .then(html => {
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = html;

                // Append new cards
                const newCards = tempDiv.querySelectorAll('.reel-card');
                if (newCards.length > 0) {
                    newCards.forEach(card => {
                        grid.appendChild(card);
                         // Add hover-play to new cards
                        const video = card.querySelector('.reel-video');
                        if (video) {
                            card.addEventListener('mouseenter', () => video.play().catch(e => {}));
                            card.addEventListener('mouseleave', () => { video.pause(); video.currentTime = 0; });
                        }
                    });
                    // Update the 'next page' URL
                    const nextLink = tempDiv.querySelector('#load-more a');
                    if(nextLink) {
                        loadMoreTrigger.querySelector('a').href = nextLink.href;
                    } else {
                       loadMoreTrigger.innerHTML = ''; // No more pages
                    }
                } else {
                    loadMoreTrigger.innerHTML = ''; // No more pages
                }
            })
            .catch(error => console.error('Error loading more reels:', error))
            .finally(() => {
                isLoading = false;
                loadingSpinner.style.display = 'none';
            });
    };

    // Use Intersection Observer to detect when the user scrolls to the bottom
    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            loadMoreReels();
        }
    }, { threshold: 1.0 });

    if (loadMoreTrigger.querySelector('a')) {
         observer.observe(loadMoreTrigger);
    }
});
</script>
@endpush