@extends('layout.new_app')
@section('title', 'TCW Media')

@push('styles')
<style>
    .tcw-media-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }
    .tcw-media-header .header-left h2 {
        font-size: 1.5rem;
        font-weight: 600;
        margin: 0;
        color: #1a202c;
    }
    .tcw-media-header .header-left span {
        color: #a0aec0;
        font-size: 0.875rem;
    }
    .tcw-media-header .btn-select {
        background-color: transparent;
        border: 1px solid #e2e8f0;
        color: #4a5568;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 500;
        cursor: pointer;
    }
    .media-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.5rem;
    }
    .media-card {
        background-color: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem; /* Softer corners */
        overflow: hidden;
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }
    .media-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
    }
    .media-card .video-wrapper {
        position: relative;
        padding-top: 125%; /* 4:5 aspect ratio */
        background-color: #f7fafc;
        cursor: pointer;
    }
    .media-card .video-preview {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        object-fit: cover;
    }
    .media-card .overlay {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background-color: rgba(0,0,0,0.3);
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: opacity 0.2s ease;
    }
    .media-card:hover .overlay { opacity: 1; }
    .media-card .play-icon {
        width: 48px;
        height: 48px;
        color: #fff;
    }
    .media-card .views-count {
        position: absolute;
        bottom: 0.75rem; left: 0.75rem;
        background-color: rgba(0,0,0,0.6);
        color: #fff;
        padding: 0.25rem 0.5rem;
        border-radius: 99px;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    .media-card .views-count .icon { width: 14px; height: 14px; }
    .media-card .card-content { padding: 1rem; }
    .media-card .user-info { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; }
    .media-card .user-info img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
    .media-card .user-name { margin: 0; font-weight: 600; color: #2d3748; }
    .media-card .post-date { margin: 0; font-size: 0.75rem; color: #718096; }
    .media-card .action-buttons { display: flex; gap: 0.75rem; }
    .media-card .action-form { flex: 1; }
    .media-card .btn-action {
        width: 100%;
        padding: 0.5rem;
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        background-color: #fff;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.5rem;
        font-weight: 500;
        transition: background-color 0.2s ease;
    }
    .media-card .btn-action:hover { background-color: #f7fafc; }
    .media-card .btn-action .icon { width: 16px; height: 16px; }
    .media-card .btn-publish { color: #B7924F; }
    .media-card .btn-reject { color: #e53e3e; }

    .video-lightbox { display: none; /* ... (rest of lightbox styles from previous answer) */ }
    
    .media-card .overlay {
        pointer-events: none; /* يسمح بالنقر على الفيديو مباشرة */
    }
    .media-card .play-icon {
        transform: scale(0);
        transition: transform 0.2s ease;
    }
    /* إظهار أيقونة التشغيل عندما يكون الفيديو متوقفًا */
    .media-card .video-wrapper.paused .play-icon {
        transform: scale(1);
    }
    
    /* Style for the new "Create A Real" button */
.btn-new-programme {
    display: inline-flex; /* لمحاذاة الأيقونة والنص بشكل صحيح */
    align-items: center;
    gap: 0.5rem; /* مسافة بين الأيقونة والنص */
    
    background-color: #fff; /* خلفية بيضاء */
    border: 1.5px solid #1a202c; /* حدود سوداء واضحة */
    color: #1a202c; /* لون النص أسود */
    
    padding: 0.6rem 1.2rem; /* حشوة داخلية لجعل الزر أكبر */
    border-radius: 999px; /* للحصول على شكل الكبسولة (pill shape) */
    
    font-weight: 500;
    text-decoration: none; /* إزالة الخط تحت الرابط */
    transition: all 0.2s ease-in-out; /* تأثير ناعم عند المرور */
}

.btn-new-programme:hover {
    background-color: #f7fafc; /* تغيير طفيف في الخلفية عند المرور */
    color: #000;
}

/* تعديل حجم وشكل أيقونة الـ plus */
.btn-new-programme i[data-lucide="plus"] {
    width: 20px;
    height: 20px;
    stroke-width: 2.5; /* لجعل علامة + أسمك قليلاً */
}

    
</style>
@endpush

@section('content')

<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>

<div class="tcw-media-page">
    <div class="tcw-media-header">
        <div class="header-left">
            <h2>TCW Media</h2>
            <span>{{ $reels->total() }} items</span>
        </div>
       <div class="header-right">
    <a href="{{ route('tcw-media.create', app()->getLocale()) }}" class="btn-new-programme">
        <i data-lucide="plus"></i>
        <span>Create A Real</span>
    </a>
</div>
    </div>

    <div class="media-grid">
        @forelse($reels as $reel)
        <div class="media-card">
            {{-- تم إضافة فئة 'paused' بشكل افتراضي --}}
            <div class="video-wrapper paused"> 
            <video class="video-preview" muted loop playsinline>
                <source src="{{ $reel->video_url }}" type="video/mp4">
            </video>
                <div class="overlay">
                    {{-- تم تغيير الأيقونة لتكون مناسبة للتشغيل والإيقاف --}}
                    <i data-lucide="play" class="play-icon"></i>
                </div>
                <span class="views-count">
                    <i data-lucide="play" class="icon"></i> {{ $reel->views_count }}
                </span>
            </div>
            <div class="card-content">
                <div class="user-info">
                    <img src="{{ $reel->user->image_url ?? asset('public/assets/img/author-nav.jpg') }}" alt="{{ $reel->user->name ?? 'User' }}">
                    <div>
                        <p class="user-name">{{ $reel->user->name ?? 'Admin' }}</p>
                        <p class="post-date">{{ $reel->created_at->format('j M, h:i A') }}</p>
                    </div>
                </div>
                 <div class="action-buttons">
                    @if(!$reel->is_active)
                        <form action="{{ route('tcw-media.publish', [app()->getLocale(), $reel->id]) }}" method="POST" class="action-form">
                            @csrf
                            <button type="submit" class="btn-action btn-publish"><i data-lucide="check" class="icon"></i> Publish</button>
                        </form>
                    @endif

                    <form action="{{ route('tcw-media.reject', [app()->getLocale(), $reel->id]) }}" method="POST" class="action-form">
                        @csrf
                        <button type="submit" class="btn-action btn-reject">
                            <i data-lucide="x" class="icon"></i> 
                            {{ $reel->is_active ? 'Unpublish' : 'Reject' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
            <p class="no-media-found">No media found.</p>
        @endforelse
    </div>
    
    <div class="pagination-container mt-4">
        {{ $reels->links() }}
    </div>
</div>

{{-- لم نعد بحاجة إلى هيكل الـ Lightbox، يمكنك حذفه --}}
{{-- <div id="videoLightbox" class="video-lightbox"> ... </div> --}}

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.media-card').forEach(card => {
        const videoWrapper = card.querySelector('.video-wrapper');
        const video = card.querySelector('.video-preview');

        if (!video || !videoWrapper) {
            return;
        }

        // متغير لمنع النقرات السريعة المتتالية (فترة التهدئة)
        let isClickable = true;

        // ==========================================================
        //  المنطق الوحيد والمحصّن ضد الأخطاء: النقر للتشغيل أو الإيقاف
        // ==========================================================
        videoWrapper.addEventListener('click', () => {
            // 1. تحقق أولاً إذا كانت النقرة مسموحة
            if (!isClickable) {
                return; // تجاهل هذه النقرة
            }

            // 2. إذا كانت مسموحة، قم بتعطيل النقرات مؤقتًا
            isClickable = false;

            // 3. قم بتنفيذ منطق التشغيل/الإيقاف
            if (video.paused) {
                video.muted = false;
                const playPromise = video.play();
                if (playPromise !== undefined) {
                    playPromise.catch(error => {
                        console.error("Play was prevented:", error);
                        isClickable = true; // أعد تفعيل النقرات في حالة حدوث خطأ
                    });
                }
            } else {
                video.pause();
            }

            // 4. أعد تفعيل النقرات بعد فترة تهدئة (300 مللي ثانية)
            setTimeout(() => {
                isClickable = true;
            }, 300);
        });

        // ==========================================================
        //  تحديث الواجهة المرئية دائمًا بناءً on حالة الفيديو
        // ==========================================================
        video.addEventListener('play', () => {
            videoWrapper.classList.remove('paused');
        });
        video.addEventListener('pause', () => {
            videoWrapper.classList.add('paused');
        });
        video.addEventListener('ended', () => {
             videoWrapper.classList.add('paused');
        });
    });

});
</script>
@endpush