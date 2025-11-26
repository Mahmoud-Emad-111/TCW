@extends('layout.frontend')
@section('title', $course->title)

@push('styles')
<style>
    .details-page-container { background-color: #F9FAFB; padding: 2rem 0; }
    
    /* Hero Banner */
    .hero-banner { background-color: #2D574E; color: #fff; padding: 2.5rem; border-radius: 1.25rem; display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
    .hero-info h1 { font-size: 2rem; font-weight: 700; margin-bottom: 0.75rem; }
    .hero-meta { display: flex; align-items: center; gap: 1.5rem; opacity: 0.9; flex-wrap: wrap; }
    .meta-item { display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; }
    .hero-actions { text-align: right; }
    .hero-actions .price { font-size: 1.5rem; font-weight: 600; }
    .btn-enroll { background-color: #F9F8F4; color: #B7924F; padding: 0.75rem 2rem; border-radius: 99px; text-decoration: none; font-weight: 600; display: inline-block; margin-top: 0.5rem; }
    
    /* Main Layout */
    .details-layout { display: grid; grid-template-columns: 1fr 350px; gap: 2rem; align-items: start; }
    .main-content, .sidebar { display: flex; flex-direction: column; gap: 2.5rem; }
    .card { background-color: #fff; border-radius: 1.25rem; padding: 2rem; box-shadow: 0 4px 12px rgba(0,0,0,0.04); }

    /* Programme Details Card */
    .details-card h2 { font-size: 1.5rem; font-weight: 600; margin-bottom: 1.5rem; }
    .details-card-thumbnail { width: 100%; height: auto; border-radius: 1rem; margin-bottom: 1.5rem; }
    .details-header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 1.5rem; margin-bottom: 1.5rem; }
    .details-header .price-enroll { text-align: right; }
    .details-section h4 { font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; }
    .learn-list { list-style: none; padding-left: 0; }
    .learn-list li { display: flex; align-items: flex-start; gap: 0.75rem; margin-bottom: 1rem; }
    .learn-list .icon { color: #B7924F; flex-shrink: 0; }
    
    /* Call to Action Banner */
   .cta-banner {
    position: relative;
    border-radius: 1.25rem;
    overflow: hidden;
    color: #fff;
    padding: 2.5rem; /* Increased padding */
    min-height: 220px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start; /* Align content to the left */
    margin-top: 2rem; /* Add space from the section above */
}
.cta-banner .banner-bg {
    position: absolute; top:0; left:0;
    width:100%; height:100%;
    object-fit: cover;
    z-index: 1;
}
.cta-banner .banner-overlay {
    position: absolute; top:0; left:0;
    width:100%; height:100%;
    /* Dark overlay with a gradient */
    background: linear-gradient(90deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.2) 100%);
    z-index: 2;
}
.cta-banner .banner-content {
    position: relative;
    z-index: 3;
}
.cta-banner h3 {
    font-size: 2rem;
    font-weight: 700;
    line-height: 1.3;
    margin-bottom: 0.75rem;
}
.cta-banner p {
    opacity: 0.9;
    margin-bottom: 1.5rem;
    max-width: 80%; /* Prevent text from spanning the full width */
}
.btn-enroll-white {
    background-color: #fff;
    color: #1a202c;
    padding: 0.6rem 1.5rem;
    border-radius: 99px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
}
    /* Sidebar: Recommended Courses */
    .recommended-list { display:flex; flex-direction:column; gap:1.5rem; }
    .recommended-card { display:flex; gap:1rem; align-items: center; }
    .recommended-card .thumbnail { width:120px; height:70px; object-fit:cover; border-radius:0.5rem; flex-shrink: 0; }
    .recommended-card-info h5 { font-size: 0.9rem; font-weight: 600; margin-bottom: 0.25rem; }
    .recommended-card-info .meta-item { font-size: 0.75rem; }
    
    .recommended-card-link {
    text-decoration: none; /* Remove underline */
    color: inherit; /* Inherit color from parent */
    display: block; /* Make the link a block element */
    transition: transform 0.2s ease;
}

.recommended-card-link:hover {
    transform: scale(1.03); /* Add a subtle zoom effect on hover */
}

</style>
@endpush

@section('content')
<div class="container details-page-container">
    <!-- HERO BANNER -->
    <section class="hero-banner">
        <div class="hero-info">
            <h1>{{ $course->title }}</h1>
            <div class="hero-meta">
                <div class="meta-item"><i data-lucide="user-circle"></i><span>{{ optional(optional($course->instructor)->user)->name }}</span></div>
                <div class="meta-item"><i data-lucide="calendar"></i><span>{{ $course->created_at->format('D, j M Y') }}</span></div>
                <div class="meta-item"><i data-lucide="book-copy"></i><span>{{ $course->lessons_count }} Lessons</span></div>
                <div class="meta-item"><i data-lucide="clock"></i><span>{{ $course->duration ?? '120h : 45m' }}</span></div>
            </div>
        </div>
<div class="hero-actions">
    <div class="meta-item justify-content-end"><i data-lucide="users"></i><span>{{ $course->users_count }} Member</span></div>
    <div class="price">
        <img src="{{ asset('public/assets/img/Group 1984077685 (1).png') }}" height="20" alt="currency" style="margin-right: 4px;">
        {{ number_format($course->price) }}
    </div>
<a href="{{ route('pages.checkout.enroll', [app()->getLocale(), 'course' => $course->id]) }}" class="btn-enroll">Enroll now</a>
</div>
    </section>

    <div class="details-layout">
        <!-- MAIN CONTENT -->
        <div class="main-content">
            <div class="card details-card">
                <h2>Programm Details</h2>
                <img src="{{ $course->thumb_url ?? asset('public/assets/img/placeholder.png') }}" alt="{{ $course->title }}" class="details-card-thumbnail">
                
                <div class="details-header">
                    <div class="d-flex">
                        <div class="meta-item"><i data-lucide="user-circle"></i><span>{{ optional(optional($course->instructor)->user)->name }}</span></div>
                        <div class="meta-item"><i data-lucide="calendar"></i><span>{{ $course->created_at->format('D, j M Y') }}</span></div>
                        <div class="meta-item"><i data-lucide="book-copy"></i><span>{{ $course->lessons_count }} Lessons</span></div>
                        <div class="meta-item"><i data-lucide="clock"></i><span>{{ $course->duration ?? '120h : 45m' }}</span></div>
                    </div>
                    <div class="price-enroll">
                         <div class="meta-item justify-content-end"><i data-lucide="users"></i><span>{{ $course->users_count }} Member</span></div>
                        <div class="price">${{ number_format($course->price) }}</div>
                        <a href="{{ route('pages.checkout.enroll', [app()->getLocale(), 'course' => $course->id]) }}" class="btn-enroll" style="background-color:#1a202c; color:#fff;">Enroll now</a>
                    </div>
                </div>
                
                <div class="details-section">
                    <h4>About {{ $course->title }}</h4>
                    <p>{{ $course->description }}</p>
                </div>
                
                <div class="details-section">
                    <h4>What You'll Learn</h4>
                    <ul class="learn-list">
                        {{-- This needs a real field, e.g., 'learning_outcomes' which can be stored as JSON --}}
                        <li><div class="icon"><i data-lucide="check-circle-2"></i></div><span>The key to building habits that truly make a difference</span></li>
                        <li><div class="icon"><i data-lucide="check-circle-2"></i></div><span>How to set a clear goal and stay committed to it</span></li>
                        <li><div class="icon"><i data-lucide="check-circle-2"></i></div><span>Psychological strategies to stay motivated even when it's tough</span></li>
                    </ul>
                </div>

<div class="cta-banner">
    {{-- Background Image --}}
    <img src="{{ asset('public/assets/img/placeholder-cta2.png') }}" class="banner-bg" alt="">
    {{-- Dark Overlay --}}
    <div class="banner-overlay"></div>
    {{-- Content --}}
    <div class="banner-content">
        <h3>Don't Wait For Change,<br>Create It.</h3>
        <p>Enroll now and take the first step toward your transformation.</p>
        <a href="{{ route('pages.checkout.enroll', [app()->getLocale(), 'course' => $course->id]) }}" class="btn-enroll-white">Enroll now</a>
    </div>
</div>
            </div>
        </div>

        <!-- SIDEBAR -->
        <!-- SIDEBAR -->
<aside class="sidebar">
    <div class="card">
        <h4>Recommended Courses</h4>
        <div class="recommended-list">
            @forelse($recommendedCourses as $recCourse)
                {{-- ======================================================= --}}
                {{-- ==================  تم التصحيح هنا  ================== --}}
                {{-- ======================================================= --}}

                {{-- Wrap the entire card in an anchor tag --}}
                <a href="{{ route('pages.programmes.details', [app()->getLocale(), $recCourse->id]) }}" class="recommended-card-link">
                    <div class="recommended-card">
                        <img src="{{ $recCourse->thumb_url ?? asset('public/assets/img/placeholder.png') }}" class="thumbnail" alt="{{ $recCourse->title }}">
                        <div class="recommended-card-info">
                            <h5>{{ $recCourse->title }}</h5>
                            <div class="meta-item">
                                <i data-lucide="user-circle"></i>
                                <span>{{  optional(optional($recCourse->instructor)->user)->name }}</span>
                            </div>
                        </div>
                    </div>
                </a>

            @empty
                <p>No other courses in this category.</p>
            @endforelse
        </div>
    </div>
</aside>
    </div>
</div>
@endsection