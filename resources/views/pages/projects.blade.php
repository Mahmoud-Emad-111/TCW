@extends('layout.frontend')
@section('title', 'Projects')

@push('styles')
{{-- 1. تضمين ملف CSS الخاص بـ Swiper --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

<style>
    .projects-page-container { padding: 0 2rem 6rem; }
    
    .page-hero-banner {
        background-color: #2D574E; /* Dark Green from your design */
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
    
    .project-section { margin-bottom: 4rem; }
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }
    .section-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark-color);
    }
    .carousel-controls { display: flex; gap: 0.75rem; }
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
    .carousel-btn:hover { transform: scale(1.1); }
    
    /* تم حذف .projects-grid لأن Swiper سيتولى التنسيق */
    
    .project-card img {
        width: 100%;
        height: auto;
        border-radius: 1rem;
        box-shadow: 0 10px 20px rgba(0,0,0,0.07);
        transition: transform 0.3s ease;
    }
    .project-card:hover img {
        transform: scale(1.05);
    }

    /* إضافة بسيطة لضمان عمل Swiper بشكل جيد */
    .swiper-slide {
        height: auto;
    }
</style>
@endpush

@section('content')
<div class="container projects-page-container">
    
    <!-- PAGE HERO BANNER -->
    <section class="page-hero-banner">
        <h1>Projects</h1>
    </section>

    <!-- UI PROJECTS SECTION -->
    <section class="project-section">
        <div class="section-header">
            <h2 class="section-title">UI Projects</h2>
            <div class="carousel-controls">
                {{-- 2. إضافة كلاسات فريدة للأزرار --}}
                <button class="carousel-btn ui-swiper-prev"><i data-lucide="arrow-left"></i></button>
                <button class="carousel-btn dark ui-swiper-next"><i data-lucide="arrow-right"></i></button>
            </div>
        </div>
        {{-- 3. إضافة هيكل Swiper --}}
        <div class="swiper ui-projects-carousel">
            <div class="swiper-wrapper">
                {{-- كل بطاقة الآن داخل swiper-slide --}}
                <div class="swiper-slide">
                    <div class="project-card">
                        <img src="{{ asset('public/assets/img/project-ui-1.png') }}" alt="UI Project 1">
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card">
                        <img src="{{ asset('public/assets/img/project-ui-1.png') }}" alt="UI Project 2">
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card">
                        <img src="{{ asset('public/assets/img/project-ui-1.png') }}" alt="UI Project 3">
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card">
                        <img src="{{ asset('public/assets/img/project-ui-1.png') }}" alt="UI Project 4">
                    </div>
                </div>
                 <div class="swiper-slide"> {{-- يمكنك إضافة المزيد --}}
                    <div class="project-card">
                        <img src="{{ asset('public/assets/img/project-ui-1.png') }}" alt="UI Project 5">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- GRAPHIC PROJECTS SECTION -->
    <section class="project-section">
        <div class="section-header">
            <h2 class="section-title">Graphic Projects</h2>
            <div class="carousel-controls">
                {{-- 2. إضافة كلاسات فريدة ومختلفة عن القسم الأول --}}
                <button class="carousel-btn graphic-swiper-prev"><i data-lucide="arrow-left"></i></button>
                <button class="carousel-btn dark graphic-swiper-next"><i data-lucide="arrow-right"></i></button>
            </div>
        </div>
        {{-- 3. إضافة هيكل Swiper بكلاس فريد --}}
        <div class="swiper graphic-projects-carousel">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="project-card">
                        <img src="{{ asset('public/assets/img/project-graphic-1.png') }}" alt="Graphic Project 1">
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card">
                        <img src="{{ asset('public/assets/img/project-graphic-1.png') }}" alt="Graphic Project 2">
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card">
                        <img src="{{ asset('public/assets/img/project-graphic-1.png') }}" alt="Graphic Project 3">
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card">
                        <img src="{{ asset('public/assets/img/project-graphic-1.png') }}" alt="Graphic Project 4">
                    </div>
                </div>
                 <div class="swiper-slide">
                    <div class="project-card">
                        <img src="{{ asset('public/assets/img/project-graphic-1.png') }}" alt="Graphic Project 5">
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
{{-- 4. تضمين ملف JS الخاص بـ Swiper --}}
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // تهيئة الكاروسيل الأول: UI Projects
    const uiSwiper = new Swiper('.ui-projects-carousel', {
        loop: false,
        slidesPerView: 1, // عرض صورة واحدة على الشاشات الصغيرة
        spaceBetween: 24, // المسافة بين الصور

        // ربط الأزرار الفريدة الخاصة بهذا القسم
        navigation: {
            nextEl: '.ui-swiper-next',
            prevEl: '.ui-swiper-prev',
        },

        // التحكم في عدد الصور المعروضة حسب حجم الشاشة
        breakpoints: {
            // شاشات التابلت
            768: {
                slidesPerView: 2,
            },
            // الشاشات الكبيرة
            992: {
                slidesPerView: 4, 
            }
        }
    });

    // تهيئة الكاروسيل الثاني: Graphic Projects
    const graphicSwiper = new Swiper('.graphic-projects-carousel', {
        loop: false,
        slidesPerView: 1,
        spaceBetween: 24,

        // ربط الأزرار الفريدة الخاصة بهذا القسم
        navigation: {
            nextEl: '.graphic-swiper-next',
            prevEl: '.graphic-swiper-prev',
        },

        breakpoints: {
            768: {
                slidesPerView: 2,
            },
            992: {
                slidesPerView: 4,
            }
        }
    });

});
</script>
@endpush