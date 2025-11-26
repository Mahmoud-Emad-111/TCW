@extends('layout.frontend')
@section('title', 'Our Services')

@push('styles')
<style>
    .services-page-container { padding: 0 2rem 6rem; }
    
    /* Hero Banner for Services Page */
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
    
    /* Services Section Styles */
    .services-section {
        max-width: 1100px;
        margin: 0 auto;
    }
    .section-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 2rem;
    }
    
    /* Service Card Styles */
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
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.06);
    }
    .service-icon {
        width: 60px;
        height: 60px;
        background-color: #F9F8F4; /* Light beige */
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 1.5rem;
    }
.service-icon img {
    width: 28px; /* Or your preferred size */
    height: 28px; /* Or your preferred size */
}
    .service-card h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.75rem;
    }
    .service-card p {
        color: var(--text-light);
        line-height: 1.7;
        margin: 0;
    }
</style>
@endpush

@section('content')
<div class="container services-page-container">
    
    <!-- PAGE HERO BANNER -->
    <section class="page-hero-banner">
        <h1>Services</h1>
    </section>

    <!-- TCW SERVICES SECTION -->
    <section class="services-section">
        <h2 class="section-title">TCW Services</h2>
        
        <div class="services-grid">
            
            {{-- Service Card 1 --}}
            <div class="service-card">
      <div class="service-icon">
            <img src="{{ asset('public/assets/img/Group 1261152907.svg') }}" alt="Dashboard Icon">
        </div>
        <h3>Smart Student Dashboard</h3>
                <p>A personalized dashboard to help students track their course progress, upcoming deadlines, and overall performance in one central place.</p>
            </div>
            
            {{-- Service Card 2 --}}
            <div class="service-card">
      <div class="service-icon">
            <img src="{{ asset('public/assets/img/material-symbols-light_menu-book-outline-rounded.svg') }}" alt="Dashboard Icon">
        </div>
        <h3>Premium & Support Programmes</h3>
                <p>Access exclusive Premium Programmes for advanced skills and career growth, and join Support Programmes for personalized guidance and academic help.</p>
            </div>
            
            {{-- Service Card 3 --}}
            <div class="service-card">
      <div class="service-icon">
            <img src="{{ asset('public/assets/img/hugeicons_task-01.svg') }}" alt="Dashboard Icon">
        </div>
        
                <h3>Tasks & Project System</h3>
                <p>Easily manage and submit tasks or long-term projects with clear deadlines, instructions, and real-time submission status.</p>
            </div>
            
            {{-- Service Card 4 --}}
            <div class="service-card">
      <div class="service-icon">
            <img src="{{ asset('public/assets/img/material-symbols-light_event-outline.svg') }}" alt="Dashboard Icon">
        </div>
        <h3>Learning Events & Activities</h3>
                <p>Stay engaged with live events, challenges, and educational activities hosted regularly for the community.</p>
            </div>

            {{-- Service Card 5 --}}
            <div class="service-card">
      <div class="service-icon">
            <img src="{{ asset('public/assets/img/Group 1261152899.svg') }}" alt="Dashboard Icon">
        </div>
        <h3>AI Chatbot Assistant</h3>
                <p>Get instant, 24/7 answers to your questions and guidance navigating the platform.</p>
            </div>

            {{-- Service Card 6 --}}
            <div class="service-card">
      <div class="service-icon">
            <img src="{{ asset('public/assets/img/183.svg') }}" alt="Dashboard Icon">
        </div>
        <h3>Master Mind & VVIP Community</h3>
                <p>Get exclusive access to Master Mind, a premium learning circle with a high-achieving VVIP community for advanced discussions and collaboration.</p>
            </div>

            {{-- Service Card 7 --}}
            <div class="service-card">
      <div class="service-icon">
            <img src="{{ asset('public/assets/img/fluent_person-star-48-regular.svg') }}" alt="Dashboard Icon">
        </div>
        <h3>Mentorship & Guidance</h3>
                <p>Connect with dedicated mentors for personalized academic and career support throughout your learning journey.</p>
            </div>

            {{-- Service Card 8 --}}
            <div class="service-card">
      <div class="service-icon">
            <img src="{{ asset('public/assets/img/173.svg') }}" alt="Dashboard Icon">
        </div>
        <h3>Points & Rewards System</h3>
                <p>Earn points for your progress, unlock badges, and get rewards that recognize your learning efforts.</p>
            </div>

            {{-- Service Card 9 --}}
            <div class="service-card">
      <div class="service-icon">
            <img src="{{ asset('public/assets/img/feedback_4950178 1.svg') }}" alt="Dashboard Icon">
        </div>
        <h3>TCW Media</h3>
                <p>Watch short, engaging educational reels to reinforce concepts, stay motivated, and discover tips in a fun, visual way.</p>
            </div>

        </div>
    </section>

</div>
@endsection