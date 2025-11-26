@extends('layout.frontend')
@section('title', 'CertainWay - Home')
@push('styles')
<!DOCTYPE html>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>


        

        /* ======================================= */
        /* =========== Hero Section Styles ========= */
        /* ======================================= */
        .hero-section {
            position: relative;
            height: 600px;
            display: flex;
            align-items: center;
            color: #fff;
        }
        .hero-background {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            object-fit: cover;
            z-index: 1;
        }
        .hero-overlay {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.1) 100%);
            z-index: 2;
        }
        .hero-content {
            position: relative;
            z-index: 3;
        }
        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            max-width: 600px;
            line-height: 1.2;
            margin-bottom: 1rem;
        }
        .hero-content p {
            font-size: 1.125rem;
            max-width: 550px;
            opacity: 0.9;
            margin-bottom: 2rem;
        }
        .btn-dark { background-color: var(--dark-color); color: #fff; }

        /* ======================================= */
        /* ======== Partners Section Styles ======== */
        /* ======================================= */
        .partners-section {
            background-color: #fff;
            padding: 2rem 0;
        }
        .partners-grid {
            display: flex;
            justify-content: space-around;
            align-items: center;
            flex-wrap: wrap;
            gap: 2rem;
        }
        .partner-logo {
            height: 40px;
            filter: grayscale(100%);
            opacity: 0.6;
            transition: all 0.3s ease;
        }
        .partner-logo:hover {
            filter: grayscale(0%);
            opacity: 1;
        }
        /* ======================================= */
/* ========== About Us Section =========== */
/* ======================================= */
.about-section {
    padding: 6rem 0;
    position: relative;
    background-color: #fff;
    overflow: hidden; /* To contain the decorative circle */
}

/* Text content styling */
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
    color: #000; /* As per Figma, it's a bit darker */
    margin-top: 2rem;
    margin-bottom: 0.5rem;
}

/* Image with decorative circle */
.about-image-wrapper {
    position: relative;
    text-align: center; /* Center the image */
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
    background-color: #F9F8F4; /* Light beige */
    border-radius: 50%;
    bottom: -50px;
    left: -50px;
    z-index: 1;
}

/* ======================================= */
/* ========= Stats Bar Section =========== */
/* ======================================= */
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
.section-padding {
    padding: 6rem 0;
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
/* ====== Success Stories Section ======== */
/* ======================================= */
.story-card {
    background-color: #fff;
    border: 1px solid var(--border-color);
    border-radius: 1rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    overflow: hidden;
}
.story-thumbnail {
    position: relative;
    height: 180px;
}
.story-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.story-info {
    padding: 1.25rem;
}
.story-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--dark-color);
    margin-bottom: 1rem;
}
.story-meta {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 0.8rem;
    color: var(--text-light);
    margin-bottom: 1rem;
}
.story-footer {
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


.stories-carousel .swiper-slide {
    height: auto; /* Allow slide to determine its own height */
    display: flex;
    flex-direction: column;
}

.story-card {
    width: 100%;
    height: 100%; /* Make the card fill the entire slide */
    display: flex; /* Make the card a flex container itself */
    flex-direction: column;
}

.story-info {
    display: flex;
    flex-direction: column;
    flex-grow: 1; /* This is the magic part: it makes this area stretch */
}

.story-footer {
    margin-top: auto; /* This pushes the footer to the bottom of the card */
    padding-top: 1rem;
}

/* In landing.blade.php <style> section */

/* ======================================= */
/* ============ News Section ============= */
/* ======================================= */

/* This is the new critical part */
.news-carousel .swiper-slide {
    height: auto; /* Allow the slide to determine its height */
    display: flex; /* Make the slide a flex container */
    flex-direction: column;
}

.news-card {
    background-color: #fff;
    border: 1px solid var(--border-color);
    border-radius: 1rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    overflow: hidden;
    
    /* These properties ensure the card fills the slide */
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
}
.news-thumbnail img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}
.news-content {
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    flex-grow: 1; /* This is key, it makes this area stretch */
}
.news-meta {
    display: flex;
    justify-content: space-between;
    font-size: 0.8rem;
    color: var(--text-light);
    margin-bottom: 1rem;
}
.news-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--dark-color);
    margin-bottom: 0.75rem;
    /* Optional: Limit title to 2 lines to prevent excessive height */
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;  
    overflow: hidden;
}
.news-excerpt {
    line-height: 1.7;
    margin-bottom: 1.5rem;
    flex-grow: 1; /* This pushes the "Read more" button to the bottom */
     /* Optional: Limit excerpt to 3 lines */
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;  
    overflow: hidden;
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


/* In landing.blade.php <style> section */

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
/* ============ FAQ Section ============== */
/* ======================================= */
.faq-section {
    background-color: #fff;
}
.accordion-item {
    border: 1px solid var(--border-color);
    border-radius: 0.75rem !important;
    margin-bottom: 1rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.accordion-header .accordion-button {
    font-weight: 600;
    color: var(--dark-color);
    border-radius: 0.75rem !important;
    background-color: #fff;
}
.accordion-header .accordion-button:not(.collapsed) {
    box-shadow: none;
    background-color: #f8fafc;
}
.accordion-header .accordion-button:focus {
    box-shadow: 0 0 0 2px rgba(183, 146, 79, 0.2);
    border-color: var(--primary-color);
}
.accordion-header .accordion-button::after {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%231a202c'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
}



    </style>
@endpush

@section('content')

        <!-- HERO SECTION -->
        <section class="hero-section">
            <img src="{{ asset('public/assets/img/placeholder.jpg') }}" alt="Learning background" class="hero-background">
            <div class="hero-overlay"></div>
            <div class="container">
                <div class="hero-content">
                    <h1>Limitless learning at your fingertips</h1>
                    <p>
                        Online learning and teaching marketplace with 5K+ courses & 10M students.
                        Taught by experts to help you acquire new skills.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-dark">Get started</a>
                </div>
            </div>
        </section>

        <!-- PARTNERS SECTION -->
        <section class="partners-section">
            <div class="container">
                <div class="partners-grid">
                    {{-- Replace with your actual partner logos --}}
                    <img src="{{ asset('public/assets/img/partner-al-hokair.png') }}" alt="Al Hokair Group" class="partner-logo">
                    <img src="{{ asset('public/assets/img/partner-sanabil.png') }}" alt="Sanabil Alkair" class="partner-logo">
                    <img src="{{ asset('public/assets/img/partner-arbah.png') }}" alt="Arbah Capital" class="partner-logo">
                    <img src="{{ asset('public/assets/img/partner-academy.png') }}" alt="Academy of Learning" class="partner-logo">
                    <img src="{{ asset('public/assets/img/partner-mobily.png') }}" alt="Mobily" class="partner-logo">
                </div>
            </div>
        </section>
        

<!-- ABOUT US SECTION -->
<section class="about-section">
    <div class="container">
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
                    <img src="{{ asset('public/assets/img/about-us-image.png') }}" alt="Innovative Learning" class="about-image">
                    <div class="decorative-circle"></div>
                </div>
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

<!-- SUCCESS STORIES (COURSES) SECTION -->
<section class="success-stories-section section-padding">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Success Stories</h2>
            <div class="carousel-controls">
                {{-- 1. أضفنا أسماء كلاس فريدة للأزرار --}}
                <button class="carousel-btn stories-swiper-prev"><i data-lucide="arrow-left"></i></button>
                <button class="carousel-btn dark stories-swiper-next"><i data-lucide="arrow-right"></i></button>
            </div>
        </div>
        
        {{-- 2. أضفنا حاوية Swiper --}}
        <div class="swiper stories-carousel">
            <div class="swiper-wrapper">
                @forelse($success_stories as $course)
                {{-- 3. كل بطاقة الآن هي swiper-slide --}}
                <div class="swiper-slide">
                    <div class="story-card">
                        <div class="story-thumbnail">
                            <img src="{{ $course->thumb_url ?? asset('public/assets/img/placeholder.jpg') }}" alt="{{ $course->title }}">
                        </div>
                        <div class="story-info">
                            <h3 class="story-title">{{ $course->title }}</h3>
                            <div class="story-meta">
                                <span><i data-lucide="book-copy"></i> {{ $course->lessons_count ?? 12 }} lessons</span>
                                <span><i data-lucide="clock"></i> {{ $course->duration ?? '14h 30m' }}</span>
                                <span><i data-lucide="bar-chart-2"></i> 5 available</span>
                            </div>
                            <div class="story-footer">
                                <div class="instructor-info">
                                    <img src="{{ optional(optional($course->instructor)->user)->image_url ?? asset('public/assets/img/author-nav.jpg') }}">
                                    <span class="name">{{ optional(optional($course->instructor)->user)->name }}</span>
                                </div>
                                <a  href="{{ route('pages.programmes.details', [app()->getLocale(), $course->id]) }}" class="btn-view-more">View More</a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                    {{-- يمكنك وضع رسالة هنا إذا كانت القائمة فارغة --}}
                    <div class="swiper-slide">
                        <p>No success stories to show yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>


<!-- NEWS SECTION -->
<section class="news-section section-padding">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">News</h2>
            <div class="carousel-controls">
                {{-- These buttons will now control the Swiper instance --}}
                <button class="carousel-btn news-swiper-prev"><i data-lucide="arrow-left"></i></button>
                <button class="carousel-btn dark news-swiper-next"><i data-lucide="arrow-right"></i></button>
            </div>
        </div>

        <!-- Swiper -->
        <div class="swiper news-carousel">
            <div class="swiper-wrapper">
                {{-- Loop through the news items from the controller --}}
                @foreach($news as $newsItem)
                <div class="swiper-slide">
                    <div class="news-card">
                        <div class="news-thumbnail">
                            <img src="{{ $newsItem->image_url ?? asset('public/assets/img/news-placeholder.jpg') }}" alt="{{ $newsItem->title }}">
                        </div>
                        <div class="news-content">
                            <div class="news-meta">
                                <span>{{ $newsItem->category }}</span>
                                <span>{{ $newsItem->created_at->format('F j, Y') }}</span>
                            </div>
                            <h3 class="news-title">{{ $newsItem->title }}</h3>
                            <p class="news-excerpt">{{ Str::limit($newsItem->excerpt, 80) }}</p>
                            <a href="{{ route('pages.news.details', [app()->getLocale(), $newsItem->slug]) }}" class="btn-read-more">Read more <i data-lucide="arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>


<!-- MEET OUR TEAM SECTION -->
<section class="team-section section-padding">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Meet Our Team</h2>
            <div class="carousel-controls">
                <button class="carousel-btn team-swiper-prev"><i data-lucide="arrow-left"></i></button>
                <button class="carousel-btn dark team-swiper-next"><i data-lucide="arrow-right"></i></button>
            </div>
        </div>
        
        {{-- ======================================================= --}}
        {{-- ==================  تم التصحيح هنا  ================== --}}
        {{-- ======================================================= --}}
        <!-- Swiper container is necessary -->
        <div class="swiper team-carousel">
            <div class="swiper-wrapper">
                @forelse($team_members as $member)
                <div class="swiper-slide">
                    <div class="team-card">
                        <div class="team-card-image">
                            <img src="{{ $member->image_url }}" alt="{{ $member->name }}">
                        </div>
                        <div class="team-card-info">
                            <h5 class="name">{{ $member->name }}</h5>
                            <p class="role">{{ $member->role }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="swiper-slide">
                    <p>Team members will be listed here soon.</p>
                </div>
                @endforelse
            </div>
        </div>
        {{-- ======================================================= --}}
    </div>
</section>




<!-- FAQ SECTION -->
<!-- In landing.blade.php -->

<!-- FAQ SECTION -->
<section class="faq-section section-padding">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">FAQ</h2>
        </div>
        
        @if(isset($faqs) && $faqs->count() > 0)
            {{-- ======================================================= --}}
            {{-- ==================  تم التصحيح هنا  ================== --}}
            {{-- ======================================================= --}}
            
            {{-- We create one single parent accordion container --}}
            <div class="accordion" id="faqAccordionHomepage">
                <div class="row">
                    {{-- Left Column --}}
                    <div class="col-lg-6">
                        @foreach($faqs->take(ceil($faqs->count() / 2)) as $faq)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading-home-{{ $faq->id }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-home-{{ $faq->id }}">
                                    {{ $faq->question }}
                                </button>
                            </h2>
                            {{-- All items point to the SAME data-bs-parent --}}
                            <div id="collapse-home-{{ $faq->id }}" class="accordion-collapse collapse" data-bs-parent="#faqAccordionHomepage">
                                <div class="accordion-body">
                                    {{ $faq->answer }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    {{-- Right Column --}}
                    <div class="col-lg-6">
                         @foreach($faqs->skip(ceil($faqs->count() / 2)) as $faq)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading-home-{{ $faq->id }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-home-{{ $faq->id }}">
                                    {{ $faq->question }}
                                </button>
                            </h2>
                             {{-- All items point to the SAME data-bs-parent --}}
                            <div id="collapse-home-{{ $faq->id }}" class="accordion-collapse collapse" data-bs-parent="#faqAccordionHomepage">
                                <div class="accordion-body">
                                    {{ $faq->answer }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

  @endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Swiper for the News section
    
    const storiesSwiper = new Swiper('.stories-carousel', {
        loop: false,
        slidesPerView: 1, // عرض شريحة واحدة على الشاشات الصغيرة
        spaceBetween: 30,

        // ربط الأزرار الفريدة التي أنشأناها
        navigation: {
            nextEl: '.stories-swiper-next',
            prevEl: '.stories-swiper-prev',
        },

        // نقاط التوقف للشاشات المختلفة
        breakpoints: {
            // عرض بطاقتين على الشاشات المتوسطة
            768: {
                slidesPerView: 2,
                spaceBetween: 20
            },
            // عرض 4 بطاقات على الشاشات الكبيرة (مثل التصميم الأصلي)
            992: {
                slidesPerView: 4,
                spaceBetween: 30
            }
        }
    });
    
    
    const newsSwiper = new Swiper('.news-carousel', {
        // Optional parameters
        loop: false, // Set to true if you want the slider to loop
        slidesPerView: 1,
        spaceBetween: 30, // Space between slides in pixels

        // Navigation arrows
        navigation: {
            nextEl: '.news-swiper-next',
            prevEl: '.news-swiper-prev',
        },

        // Responsive breakpoints
        breakpoints: {
            // when window width is >= 768px
            768: {
                slidesPerView: 2,
                spaceBetween: 20
            },
            // when window width is >= 992px
            992: {
                slidesPerView: 3,
                spaceBetween: 30
            }
        }
    });
    
     const teamSwiper = new Swiper('.team-carousel', {
        loop: false,
        slidesPerView: 1,
        spaceBetween: 30,

        navigation: {
            nextEl: '.team-swiper-next',
            prevEl: '.team-swiper-prev',
        },

        breakpoints: {
            768: { slidesPerView: 2 },
            992: { slidesPerView: 4 } // Show 4 on large screens
        }
    });
    
    
});

document.addEventListener('DOMContentLoaded', function() {
    // Select all accordion headers
    const accordionHeaders = document.querySelectorAll('.accordion-header');

    accordionHeaders.forEach(header => {
        header.addEventListener('click', () => {
            const item = header.parentElement;
            const content = header.nextElementSibling;

            // Optional: Close other open items in the same column
            const parentAccordion = item.parentElement;
            parentAccordion.querySelectorAll('.accordion-item.active').forEach(openItem => {
                if (openItem !== item) {
                    openItem.classList.remove('active');
                    openItem.querySelector('.accordion-content').style.maxHeight = '0px';
                }
            });
            
            // Toggle the clicked item
            item.classList.toggle('active');

            if (item.classList.contains('active')) {
                // Set max-height to the actual height of the content for expansion
                content.style.maxHeight = content.scrollHeight + 'px';
            } else {
                // Set max-height to 0 to collapse
                content.style.maxHeight = '0px';
            }
        });
    });

    // Optional: Auto-open the first FAQ item
    const firstItem = document.querySelector('#faqAccordionLeft .accordion-item');
    if (firstItem) {
        firstItem.querySelector('.accordion-header').click();
    }
});
</script>
@endpush