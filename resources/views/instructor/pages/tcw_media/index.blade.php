@extends(auth()->user()->type == 'admin' ? 'layout.new_app' : 'layout.instructor')
@section('title', 'TCW Reels')

@push('styles')
<style>
    .reels-page { background-color: #F9FAFB; padding: 2rem; }
    
    /* Header Styles */
    .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem; }
    .search-bar { display: flex; align-items: center; background-color: #fff; border: 1px solid #eef2f6; border-radius: 0.75rem; padding: 0.75rem 1rem; flex-grow: 1; }
    .search-bar input { border: none; outline: none; width: 100%; margin-left: 0.75rem; font-size: 1rem; }
    .filter-btn { margin-left: 1rem; padding: 0.75rem; border: 1px solid #eef2f6; background-color: #fff; border-radius: 0.75rem; cursor: pointer; }
    
    /* Main Content Header */
    .content-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; }
    .content-header h1 { font-size: 1.75rem; font-weight: 700; color: #1a202c; }
    .btn-create-reel {
        background-color: #fff; color: #1a202c; border: 1.5px solid #e2e8f0;
        padding: 0.6rem 1.2rem; border-radius: 99px;
        font-weight: 500; text-decoration: none; cursor: pointer;
        display: inline-flex; align-items: center; gap: 0.5rem;
        transition: all 0.2s ease-in-out;
    }
    .btn-create-reel:hover { background-color: #f7fafc; }
    
    /* Media Grid Styles */
    .media-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }
    .media-card {
        position: relative;
        padding-top: 125%; /* 4:5 aspect ratio for vertical video */
        background-color: #f0f0f0;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        cursor: pointer;
    }
    .media-card .video-preview {
        position: absolute; top: 0; left: 0;
        width: 100%; height: 100%;
        object-fit: cover;
    }
    .media-card .overlay {
        position: absolute; top: 0; left: 0;
        width: 100%; height: 100%;
        background: linear-gradient(to top, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0) 50%);
        opacity: 1;
        transition: opacity 0.3s;
    }
    .media-card:hover .overlay { opacity: 1; } /* Keep overlay visible */
    
    .views-count {
        position: absolute;
        bottom: 1rem; left: 1rem;
        background-color: rgba(0,0,0,0.6);
        color: #fff;
        padding: 0.25rem 0.6rem;
        border-radius: 99px;
        font-size: 0.75rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    /* =============================================== */
    /* ===      NEW REELS LIGHTBOX STYLES          === */
    /* =============================================== */
    .reels-lightbox {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background-color: rgba(0, 0, 0, 0.85);
        z-index: 1100;
        display: none; /* Hidden by default */
        justify-content: center;
        align-items: center;
        padding: 2rem;
    }
    .reels-lightbox.is-open { display: flex; }

    .lightbox-close-btn {
        position: absolute;
        top: 2rem; right: 2rem;
        background: rgba(0,0,0,0.3);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 50%;
        width: 40px; height: 40px;
        color: #fff;
        cursor: pointer;
        display: flex; justify-content: center; align-items: center;
    }

    .lightbox-nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(0,0,0,0.3);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 50%;
        width: 48px; height: 48px;
        color: #fff;
        cursor: pointer;
        display: flex; justify-content: center; align-items: center;
    }
    .lightbox-nav-btn.prev { left: 4rem; }
    .lightbox-nav-btn.next { right: 4rem; }

    .lightbox-content {
        position: relative;
        width: auto;
        height: 90%;
        max-width: 500px;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
    }
    .lightbox-video { width: 100%; height: 100%; object-fit: cover; }

    .lightbox-overlay {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0) 40%, rgba(0,0,0,0) 100%);
        pointer-events: none;
    }

    .lightbox-sidebar {
        position: absolute;
        right: 1rem;
        bottom: 8rem; /* Position above user info */
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1.5rem;
    }
    .sidebar-action {
        display: flex;
        flex-direction: column;
        align-items: center;
        color: #fff;
        text-decoration: none;
    }
    .sidebar-action .icon-wrapper {
        width: 48px; height: 48px;
        border-radius: 50%;
        background: rgba(0,0,0,0.3);
        display: flex; justify-content: center; align-items: center;
        margin-bottom: 0.25rem;
    }
    .sidebar-action span { font-size: 0.875rem; font-weight: 500; }

    .lightbox-user-info {
        position: absolute;
        bottom: 1.5rem;
        left: 1.5rem;
        right: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: #fff;
    }
    .lightbox-user-info img { width: 40px; height: 40px; border-radius: 50%; }
    .user-details h4 { font-size: 1rem; font-weight: 600; }
    .user-details p { font-size: 0.875rem; opacity: 0.8; }
    
     /* =============================================== */
    /* ===      NEW COMMENTS PANEL STYLES          === */
    /* =============================================== */
    .comments-panel {
        position: absolute;
        top: 0; right: 0;
        width: 100%; max-width: 400px;
        height: 100%;
        background-color: #fff;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        z-index: 1200; /* Above the lightbox */
        display: flex; flex-direction: column;
    }
    .reels-lightbox.comments-open .comments-panel { transform: translateX(0); }
    .comments-header { padding: 1.5rem; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
    .comments-header h4 { font-size: 1.125rem; font-weight: 600; margin: 0; }
    .comments-list { flex-grow: 1; overflow-y: auto; padding: 1.5rem; }
    .comment-item { display: flex; gap: 0.75rem; margin-bottom: 1.5rem; }
    .comment-item img { width: 32px; height: 32px; border-radius: 50%; }
    .comment-item strong { font-weight: 600; }
    .comment-item p { margin: 0.25rem 0; line-height: 1.5; }
    .comment-item small { color: #94a3b8; }
    .no-comments { text-align: center; color: #94a3b8; padding: 2rem 0; }
    .comment-form-wrapper { padding: 1rem 1.5rem; border-top: 1px solid #f1f5f9; }
    .comment-form { display: flex; align-items: center; background: #f8fafc; border-radius: 99px; padding: 0.25rem 0.5rem; }
    .comment-form input { flex-grow: 1; border: none; background: transparent; outline: none; padding: 0.75rem; }
    .comment-form button { background: #1a202c; color: #fff; border:none; border-radius:50%; width:36px; height:36px; display:flex; justify-content:center; align-items:center; cursor:pointer; }
</style>


    
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>

<div class="reels-page">


    <div class="content-header">
        <h1>TCW Reels</h1>
        @php
            $createRoute = auth()->user()->type == 'admin' 
                ? route('tcw-media.create', app()->getLocale()) 
                : route('instructor.tcw-media.create', app()->getLocale());
        @endphp
        <a href="{{ $createRoute }}" class="btn-create-reel">
            <i data-lucide="calendar-plus"></i>
            <span>Create a Reel</span>
        </a>
    </div>

     <div class="media-grid">
        @forelse($reels as $reel)
        {{-- Add data attributes to each card --}}
        <div class="media-card" 
             data-video-url="{{ $reel->video_url }}" 
             data-user-name="{{ optional($reel->user)->name }}" 
             data-user-image="{{ optional($reel->user)->image_url }}"
             data-caption="{{ $reel->caption }}"
             data-likes="{{ $reel->likes_count }}"
             data-comments="{{ $reel->comments_count }}">
            
            <video class="video-preview" muted loop playsinline poster="{{ $reel->thumbnail_url ?? '' }}">
                <source src="{{ $reel->video_url }}" type="video/mp4">
            </video>
            <div class="overlay"></div>
            <div class="views-count">
                <i data-lucide="play"></i>
                <span>{{ $reel->views_count }}</span>
            </div>
        </div>
        @empty
        <p>No reels found.</p>
        @endforelse
    </div>
    
    <div class="pagination-container mt-4">
        {{ $reels->links() }}
    </div>
</div>

<!-- =============================================== -->
<!-- ===         REELS LIGHTBOX STRUCTURE        === -->
<!-- =============================================== -->
<div id="reelsLightbox" class="reels-lightbox">
    <button id="lightboxClose" class="lightbox-close-btn"><i data-lucide="x"></i></button>
    <button id="lightboxPrev" class="lightbox-nav-btn prev"><i data-lucide="chevron-left"></i></button>
    <button id="lightboxNext" class="lightbox-nav-btn next"><i data-lucide="chevron-right"></i></button>
    
    <div class="lightbox-content">
        <video id="lightboxVideo" class="lightbox-video" autoplay loop></video>
        <div class="lightbox-overlay"></div>
        
        <div class="lightbox-sidebar">
            <a href="#" class="sidebar-action">
                <div class="icon-wrapper"><i data-lucide="heart"></i></div>
                <span id="lightboxLikes">40</span>
            </a>
            <a href="#" class="sidebar-action">
                <div class="icon-wrapper"><i data-lucide="message-circle"></i></div>
                <span id="lightboxComments">30</span>
            </a>
            <a href="#" class="sidebar-action">
                <div class="icon-wrapper"><i data-lucide="send"></i></div>
                <span id="lightboxShares">50</span>
            </a>
        </div>
        
        <div class="lightbox-user-info">
            <img id="lightboxUserImage" src="" alt="">
            <div class="user-details">
                <h4 id="lightboxUserName"></h4>
                <p id="lightboxCaption"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Hover-play functionality for each reel card
    document.querySelectorAll('.media-card').forEach(card => {
        const video = card.querySelector('.video-preview');
        if (video) {
            card.addEventListener('mouseenter', () => {
                video.play().catch(e => {}); // Play on hover, ignore errors if not ready
            });
            card.addEventListener('mouseleave', () => {
                video.pause();
                video.currentTime = 0; // Rewind to start
            });
        }
    });
    
      // --- Reels Lightbox Logic ---
    const lightbox = document.getElementById('reelsLightbox');
    const reelCards = document.querySelectorAll('.media-card');
    let currentIndex = 0;

    if (lightbox && reelCards.length > 0) {
        const videoEl = lightbox.querySelector('#lightboxVideo');
        const userNameEl = lightbox.querySelector('#lightboxUserName');
        const userImageEl = lightbox.querySelector('#lightboxUserImage');
        const captionEl = lightbox.querySelector('#lightboxCaption');
        const likesEl = lightbox.querySelector('#lightboxLikes');
        const commentsEl = lightbox.querySelector('#lightboxComments');
        
        const closeBtn = lightbox.querySelector('#lightboxClose');
        const prevBtn = lightbox.querySelector('#lightboxPrev');
        const nextBtn = lightbox.querySelector('#lightboxNext');

        const updateLightbox = (index) => {
            const card = reelCards[index];
            if (!card) return;

            videoEl.src = card.dataset.videoUrl;
            userNameEl.textContent = card.dataset.userName || 'Unknown User';
            userImageEl.src = card.dataset.userImage || '{{ asset('public/assets/img/author-nav.jpg') }}';
            captionEl.textContent = card.dataset.caption || '';
            likesEl.textContent = card.dataset.likes || 0;
            commentsEl.textContent = card.dataset.comments || 0;
            
            videoEl.play().catch(e => {});
        };

        reelCards.forEach((card, index) => {
            card.addEventListener('click', () => {
                currentIndex = index;
                updateLightbox(currentIndex);
                lightbox.classList.add('is-open');
            });
        });

        const closeLightbox = () => {
            lightbox.classList.remove('is-open');
            videoEl.pause();
            videoEl.src = '';
        };

        const showNext = () => {
            currentIndex = (currentIndex + 1) % reelCards.length;
            updateLightbox(currentIndex);
        };

        const showPrev = () => {
            currentIndex = (currentIndex - 1 + reelCards.length) % reelCards.length;
            updateLightbox(currentIndex);
        };
        
        closeBtn.addEventListener('click', closeLightbox);
        nextBtn.addEventListener('click', showNext);
        prevBtn.addEventListener('click', showPrev);

        // Close on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === "Escape" && lightbox.classList.contains('is-open')) {
                closeLightbox();
            }
        });
    }
    
    
});
</script>
@endpush