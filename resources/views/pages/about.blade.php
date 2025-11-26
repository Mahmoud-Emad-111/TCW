@extends('layout.frontend')
@section('title', 'About Us')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

<style>
    /* Hero Banner for About Page */
    .page-hero-banner {
        background-color: var(--dark-green);
        color: #fff;
        padding: 4rem 0;
        border-radius: 1.5rem;
        text-align: center;
        margin-bottom: 6rem;
    }
    .page-hero-banner h1 {
        font-size: 3rem;
        font-weight: 700;
    }
    
    /* About Section */
    .about-section {
        margin-bottom: 6rem;
    }
    .about-content .tag {
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .about-content h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 1.5rem;
    }
    .about-content .lead {
        color: var(--text-light);
        line-height: 1.8;
    }
    .about-content .vision-mission h5 {
        font-weight: 700;
        color: var(--dark-green);
        margin-top: 2rem;
        margin-bottom: 0.5rem;
    }
    .about-image-wrapper {
        position: relative;
        text-align: center;
    }
    .about-image {
        border-radius: 1.25rem;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        position: relative;
        z-index: 2;
        max-width: 100%;
    }
    .decorative-circle {
        position: absolute;
        width: 200px;
        height: 200px;
        background-color: #F9F8F4;
        border-radius: 50%;
        bottom: -50px;
        left: -50px;
        z-index: 1;
    }
    
    /* Stats Bar Section */
    .stats-bar {
    position: relative;
    z-index: 5;
    margin-top: -80px; /* Overlap with the section above */
}
.stats-container {
    background: linear-gradient(90deg, #1E3A8A, #3B82F6); /* Example gradient, adjust colors */
    border-radius: 999px; /* Pill shape */
    padding: 2rem;
    color: #fff;
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
}
.stat-item {
    display: flex;
    align-items: center;
    gap: 1rem;
}
.stat-icon {
    width: 60px;
    height: 60px;
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
}
.stat-info .value {
    font-size: 1.75rem;
    font-weight: 700;
}
.stat-info .label {
    font-size: 0.875rem;
    opacity: 0.8;
}


/* ======================================= */
/* ====== General Section Styling ======== */
/* ======================================= */
.section-padding-bg {
    padding: 6rem 0;
    background-color: var(--bg-light-gray);
}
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

/* ======================================= */
/* ====== "Our Programmes" Section ======= */
/* ======================================= */
 /* ======================================= */
    /* ======== CORRECTED PROGRAMME STYLES ======== */
    /* ======================================= */
    .our-programmes-section {
        background-color: #F9FAFB; /* Light gray background for the whole section */
        padding: 6rem 0;
    }
    .programme-card {
        background-color: #fff;
        border-radius: 1.25rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border: 1px solid #f1f5f9;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .programme-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.07);
    }

    .programme-thumbnail {
        position: relative;
        height: 180px;
    }
    .programme-thumbnail img {
        width: 100%; height: 100%; object-fit: cover;
    }
    .fav-icon {
        position: absolute; top: 1rem; right: 1rem;
        background: rgba(255,255,255,0.8);
        backdrop-filter: blur(4px);
        border-radius: 50%;
        width: 32px; height: 32px;
        display: flex; justify-content: center; align-items: center;
        cursor: pointer;
    }

    .programme-info {
        padding: 1.25rem;
    }

    .programme-title-price {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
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
        margin-bottom: 1.25rem;
    }
    .meta-item { display: flex; align-items: center; gap: 0.4rem; }

    .programme-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #f1f5f9;
        padding-top: 1rem;
    }
    .instructor-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .instructor-info img {
        width: 32px; height: 32px;
        border-radius: 50%;
    }
    .instructor-info .details {
        display: flex;
        flex-direction: column;
    }
    .instructor-info .name {
        font-weight: 500;
        font-size: 0.875rem;
    }
    .instructor-info .role {
        font-size: 0.75rem;
        color: #94a3b8;
    }

    .btn-view-more {
        background-color: var(--dark-color);
        color: #fff;
        font-size: 0.8rem;
        padding: 0.5rem 1rem;
        border-radius: 99px;
        text-decoration: none;
    }

/* ======================================= */
/* ========= Meet Our Team Section ========= */
/* ======================================= */
.team-section {
    background-color: #fff;
}
.team-card {
    text-align: center;
}
.team-card-image {
    position: relative;
    border-radius: 1rem;
    overflow: hidden;
    margin-bottom: -50px; /* Overlap with the info box */
    z-index: 2;
}
.team-card-image img {
    width: 100%;
    height: auto;
}
.team-card-info {
    background-color: #fff;
    border-radius: 1rem;
    padding: 4rem 1.5rem 1.5rem;
    box-shadow: 0 10px 20px rgba(0,0,0,0.07);
    position: relative;
    z-index: 1;
}
.team-card-info .name {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--dark-color);
    margin-bottom: 0.25rem;
}
.team-card-info .role {
    color: var(--text-light);
}


/* ======================================= */
/* ====== Styles for Services Section ====== */
/* ======================================= */
.services-section { padding: 6rem 0; } /* Added padding for consistency */
.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 1.5rem;
}
.service-card {
    background-color: #fff;
    border: 1px solid #f1f5f9;
    border-radius: 1.25rem;
    padding: 2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
}
.service-icon {
    width: 60px; height: 60px;
    background-color: #F9F8F4;
    border-radius: 50%;
    display: flex; justify-content: center; align-items: center;
    margin-bottom: 1.5rem;
}
.service-icon img { width: 28px; height: 28px; }
.service-card h3 { font-size: 1.25rem; font-weight: 600; margin-bottom: 0.75rem; }
.service-card p { color: var(--text-light); line-height: 1.7; margin: 0; }

/* ======================================= */
/* ====== Styles for Projects Section ====== */
/* ======================================= */
.project-section-container {
    background-color: #fff;
    padding: 3rem; /* Add padding inside the white container */
    border-radius: 1.5rem;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}

.project-card img {
    width: 100%; height: auto;
    border-radius: 1rem;
    /* Removed the shadow from individual images, it's now on the container */
    transition: transform 0.3s ease;
}
.project-card:hover img { transform: scale(1.05); }
.swiper-slide { height: auto; }

</style>
@endpush

@section('content')
<div class="container my-5"> {{-- Bootstrap margin utility --}}
    
    <!-- PAGE HERO BANNER -->
    <section class="page-hero-banner">
        <h1>About us</h1>
    </section>

    <!-- ABOUT US CONTENT SECTION -->
    <section class="about-section">
        <div class="row align-items-center g-5">
            {{-- Text Content (Left Side) --}}
            <div class="col-lg-6">
                <div class="about-content">
                    <p class="tag">About us</p>
                    <h2>TCW Platform For An Innovative Learning Experience</h2>
                    <p class="lead">
                        TCW is an interactive learning platform that provides tools for organizing study content, tracking progress, and enabling seamless interaction between students and teachers. Our goal is to empower smart and innovative learning for everyone.
                    </p>
                    <div class="vision-mission">
                        <h5>Our Vision:</h5>
                        <p>Empowering learners to access knowledge in a seamless and intelligent way.</p>
                        <h5>Our Mission:</h5>
                        <p>Providing innovative educational solutions that meet the needs of the digital age.</p>
                    </div>
                </div>
            </div>

            {{-- Image (Right Side) --}}
            <div class="col-lg-6">
                <div class="about-image-wrapper">
                    <img src="{{ asset('public/assets/img/about-us-image-2.png') }}" alt="TCW Event" class="about-image">
                    <div class="decorative-circle"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS BAR SECTION -->
   <section class="stats-bar">
    <div class="container">
        <div class="stats-container">
            <div class="row">
                {{-- Stat Item 1 --}}
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="stat-item">
                        <div class="stat-icon">
                            {{-- Replace with your SVG icon --}}
                            <img src="{{ asset('public/assets/img/Background.svg') }}" alt="Trained Icon">
                        </div>
                        <div class="stat-info">
                            <div class="value">1K+</div>
                            <div class="label">Successfully Trained</div>
                        </div>
                    </div>
                </div>

                {{-- Stat Item 2 --}}
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="stat-item">
                        <div class="stat-icon">
                           <img src="{{ asset('public/assets/img/icon-rounds.svg') }}" alt="Rounds Icon">
                        </div>
                        <div class="stat-info">
                            <div class="value">10+</div>
                            <div class="label">Completed Rounds</div>
                        </div>
                    </div>
                </div>
                
                {{-- Stat Item 3 --}}
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="stat-item">
                        <div class="stat-icon">
                           <img src="{{ asset('public/assets/img/icon-satisfaction.svg') }}" alt="Satisfaction Icon">
                        </div>
                        <div class="stat-info">
                            <div class="value">4.5+</div>
                            <div class="label">Satisfaction Rate</div>
                        </div>
                    </div>
                </div>
                
                {{-- Stat Item 4 --}}
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <img src="{{ asset('public/assets/img/icon-community.svg') }}" alt="Community Icon">
                        </div>
                        <div class="stat-info">
                            <div class="value">102K+</div>
                            <div class="label">Students Community</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- OUR PROGRAMMES SECTION -->
  <section class="our-programmes-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Programmes</h2>
                <div class="carousel-controls">
                    <button class="carousel-btn"><i data-lucide="arrow-left"></i></button>
                    <button class="carousel-btn dark"><i data-lucide="arrow-right"></i></button>
                </div>
            </div>
            
            <div class="row g-4">
                @forelse($programmes as $course)
                <div class="col-lg-3 col-md-6">
                    <div class="programme-card">
                        <div class="programme-thumbnail">
                        <img src="{{ $course->thumb_url ?? asset('public/assets/img/placeholder.jpg') }}" alt="{{ $course->title }}">
                            <div class="fav-icon"><i data-lucide="heart"></i></div>
                        </div>
                        <div class="programme-info">
                            <div class="programme-title-price">
                                <h3 class="programme-title">{{ $course->title }}</h3>
                                <span class="programme-price">
                                    <img src="{{ asset('public/assets/img/Group 1984077694.svg') }}" alt="currency" style="height: 1em;">
                                    {{ number_format($course->price) }}
                                </span>
                            </div>
                            <div class="programme-meta">
                                <span class="meta-item"><i data-lucide="book-copy"></i>{{ $course->lessons_count ?? 12 }} lessons</span>
                                <span class="meta-item"><i data-lucide="clock"></i>{{ $course->duration ?? '14h 30m' }}</span>
                                <span class="meta-item"><i data-lucide="users"></i>{{ $course->users_count ?? 100 }} members</span>
                            </div>
                            <div class="programme-footer">
                                <div class="instructor-info">
                                    <img src="{{ optional(optional($course->instructor)->user)->image_url ?? asset('public/assets/img/author-nav.jpg') }}">
                                    <div class="details">
                                        <span class="name">{{ optional(optional($course->instructor)->user)->name }}</span>
                                        <span class="role">Coach</span>
                                    </div>
                                </div>
                                <a href="{{ route('pages.programmes.details', [app()->getLocale(), $course->id]) }}" class="btn-view-more">View More</a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <p>No programmes to show yet.</p>
                @endforelse
            </div>
        </div>
    </section>

<!-- MEET OUR TEAM SECTION -->
<section class="team-section section-padding">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Meet Our Team</h2>
            <div class="carousel-controls">
                <button class="carousel-btn"><i data-lucide="arrow-left"></i></button>
                <button class="carousel-btn dark"><i data-lucide="arrow-right"></i></button>
            </div>
        </div>
        
        <div class="row g-4">
            {{-- Team Member 1 --}}
            <div class="col-lg-3 col-md-6">
                <div class="team-card">
                    <div class="team-card-image">
                        <img src="{{ asset('public/assets/img/team-1.png') }}" alt="Khaled Badr">
                    </div>
                    <div class="team-card-info">
                        <h5 class="name">Khaled Badr</h5>
                        <p class="role">Motion Graphic Instructor</p>
                    </div>
                </div>
            </div>

            {{-- Team Member 2 --}}
            <div class="col-lg-3 col-md-6">
                 <div class="team-card">
                    <div class="team-card-image">
                        <img src="{{ asset('public/assets/img/team-2.png') }}" alt="Mohamed Osama">
                    </div>
                    <div class="team-card-info">
                        <h5 class="name">Mohamed Osama</h5>
                        <p class="role">React Instructor</p>
                    </div>
                </div>
            </div>

            {{-- Team Member 3 --}}
            <div class="col-lg-3 col-md-6">
                 <div class="team-card">
                    <div class="team-card-image">
                        <img src="{{ asset('public/assets/img/team-3.png') }}" alt="Mohamed Salam">
                    </div>
                    <div class="team-card-info">
                        <h5 class="name">Mohamed Salam</h5>
                        <p class="role">UI UX Instructor</p>
                    </div>
                </div>
            </div>

            {{-- Team Member 4 --}}
            <div class="col-lg-3 col-md-6">
                 <div class="team-card">
                    <div class="team-card-image">
                        <img src="{{ asset('public/assets/img/team-4.png') }}" alt="Dina Al-Sulaimani">
                    </div>
                    <div class="team-card-info">
                        <h5 class="name">Dina Al-Sulaimani</h5>
                        <p class="role">UI UX Mentor</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

   <section class="services-section section-padding"> {{-- Reusing styles --}}
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Services</h2>
                {{-- Optional: Link to the full services page --}}
                <a href="{{ route('pages.services', app()->getLocale()) }}" class="btn-view-more">View All</a>
            </div>
            
            <div class="services-grid">
                {{-- We will display a few services here, e.g., the first 6 --}}
                
                <div class="service-card">
                    <div class="service-icon"><img src="{{ asset('public/assets/img/Group 1261152907.svg') }}" alt="Icon"></div>
                    <h3>Smart Student Dashboard</h3>
                    <p>A personalized dashboard to help students track their course progress and performance.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon"><img src="{{ asset('public/assets/img/material-symbols-light_menu-book-outline-rounded.svg') }}" alt="Icon"></div>
                    <h3>Premium & Support Programmes</h3>
                    <p>Access exclusive Premium Programmes for advanced skills and career growth.</p>
                </div>

                <div class="service-card">
                    <div class="service-icon"><img src="{{ asset('public/assets/img/hugeicons_task-01.svg') }}" alt="Icon"></div>
                    <h3>Tasks & Project System</h3>
                    <p>Easily manage and submit tasks or long-term projects with clear deadlines.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon"><img src="{{ asset('public/assets/img/material-symbols-light_event-outline.svg') }}" alt="Icon"></div>
                    <h3>Learning Events & Activities</h3>
                    <p>Stay engaged with live events, challenges, and educational activities.</p>
                </div>

                <div class="service-card">
                    <div class="service-icon"><img src="{{ asset('public/assets/img/Group 1261152899.svg') }}" alt="Icon"></div>
                    <h3>AI Chatbot Assistant</h3>
                    <p>Get instant, 24/7 answers to your questions and guidance on the platform.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon"><img src="{{ asset('public/assets/img/183.svg') }}" alt="Icon"></div>
                    <h3>Master Mind & VVIP Community</h3>
                    <p>Get exclusive access to Master Mind, a premium learning circle with a VVIP community.</p>
                </div>

            </div>
        </div>
    </section>

    {{-- =============================================== --}}
    {{-- ============= OUR PROJECTS SECTION ============ --}}
    {{-- =============================================== --}}
    <section class="section-padding-bg"> {{-- This provides the gray background for the whole area --}}
    <div class="container project-section-container"> {{-- NEW: A container with a white background --}}
        <div class="section-header">
            <h2 class="section-title">Our Projects</h2>
            <div class="carousel-controls">
                <button class="carousel-btn projects-swiper-prev"><i data-lucide="arrow-left"></i></button>
                <button class="carousel-btn dark projects-swiper-next"><i data-lucide="arrow-right"></i></button>
            </div>
        </div>
        
        <div class="swiper projects-carousel">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="project-card"><img src="{{ asset('public/assets/img/project-ui-1.png') }}" alt="Project"></div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card"><img src="{{ asset('public/assets/img/project-graphic-1.png') }}" alt="Project"></div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card"><img src="{{ asset('public/assets/img/project-ui-1.png') }}" alt="Project"></div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card"><img src="{{ asset('public/assets/img/project-graphic-1.png') }}" alt="Project"></div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card"><img src="{{ asset('public/assets/img/project-ui-1.png') }}" alt="Project"></div>
                </div>
            </div>
        </div>
    </div>
</section>

    

</div>
@endsection
@push('scripts')
{{-- تضمين ملف JS الخاص بـ Swiper --}}
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // تهيئة الكاروسيل الخاص بالمشاريع
    const projectsSwiper = new Swiper('.projects-carousel', {
        loop: false,
        slidesPerView: 1,
        spaceBetween: 24,
        
        // ======== الإضافة الجديدة ========
        observer: true,
        observeParents: true,
        // ============================

        navigation: {
            nextEl: '.projects-swiper-next',
            prevEl: '.projects-swiper-prev',
        },
        breakpoints: {
            768: { slidesPerView: 2 },
            992: { slidesPerView: 4 }
        }
    });

    // ... (يمكنك إضافة نفس الخيارات لأي كاروسيل آخر لديك) ...
});
</script>
@endpush