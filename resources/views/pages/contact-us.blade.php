@extends('layout.frontend')
@section('title', 'Contact Us')

@push('styles')
<style>
    .contact-page-container { padding: 0 2rem 6rem; }
    
    /* Hero Banner for Contact Page */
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
    
    /* Main Layout */
    .contact-layout {
        display: grid;
        grid-template-columns: 1fr 400px; /* 1fr for form, 400px for info card */
        gap: 2.5rem;
        align-items: start;
    }
    
    /* Contact Form Styles */
    .contact-form-section h2 {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 2rem;
    }
    .form-group { margin-bottom: 1.5rem; }
    .form-group label {
        display: flex;
        justify-content: space-between;
        font-weight: 500;
        margin-bottom: 0.5rem;
        color: var(--dark-color);
    }
    .form-group label .tag { font-size: 0.8rem; color: #64748b; }
    .form-group .tag.required { color: var(--dark-green); }

    .form-control-custom {
        width: 100%;
        background: transparent;
        border: none;
        border-bottom: 1px solid #cbd5e0;
        padding: 0.75rem 0;
        font-size: 1rem;
        transition: border-color 0.2s;
    }
    .form-control-custom:focus {
        outline: none;
        border-bottom-color: var(--primary-color);
    }
    
    .btn-send {
        background-color: var(--dark-color);
        color: #fff;
        border: none;
        padding: 1rem 3rem;
        border-radius: 99px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 1rem;
    }

    /* Info Card Styles */
    .info-card {
        background-color: #fff;
        border: 1px solid #f1f5f9;
        border-radius: 1.25rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        padding: 2rem;
    }
    .info-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.5rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .info-item:first-child { padding-top: 0; }
    .info-item:last-child { border-bottom: none; padding-bottom: 0; }
    
    .info-icon {
        color: #94a3b8;
        flex-shrink: 0;
    }
    .info-content .label {
        font-size: 0.8rem;
        color: var(--primary-color);
        margin-bottom: 0.25rem;
    }
    .info-content .value {
        font-weight: 500;
        color: var(--dark-color);
    }
    .social-icons-contact {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
    }
    .social-icons-contact a {
        width: 40px; height: 40px;
        background-color: #F9F8F4;
        border-radius: 50%;
        display: flex; justify-content: center; align-items: center;
        color: var(--primary-color);
        text-decoration: none;
    }
</style>
@endpush

@section('content')
<div class="container contact-page-container">
    
    <!-- PAGE HERO BANNER -->
    <section class="page-hero-banner">
        <h1>Contact us</h1>
    </section>

    <div class="contact-layout">
        <!-- CONTACT FORM -->
        <div class="contact-form-section">
            <h2>Contact Us</h2>
<form action="{{ route('pages.contact.send', app()->getLocale()) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name"><span>Name</span> <span class="tag required">Required</span></label>
                    <input type="text" name="name" id="name" class="form-control-custom" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email"><span>Email Address</span> <span class="tag required">Required</span></label>
                            <input type="email" name="email" id="email" class="form-control-custom" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                             <label for="phone"><span>Phone</span> <span class="tag">Optional</span></label>
                            <input type="tel" name="phone" id="phone" class="form-control-custom">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea name="message" id="message" class="form-control-custom" rows="4"></textarea>
                </div>
                
                <button type="submit" class="btn-send">Send Message</button>
            </form>
        </div>

        <!-- INFO CARD -->
        <aside class="info-card">
            <div class="info-item">
                <div class="info-icon"><i data-lucide="phone"></i></div>
                <div class="info-content">
                    <p class="label">Mobile Phone</p>
                    <p class="value">{{ $contactInfo['business_phone'] ?? '+980 385 6532' }}</p>
                </div>
            </div>
             <div class="info-item">
                <div class="info-icon"><i data-lucide="mail"></i></div>
                <div class="info-content">
                    <p class="label">Email Address</p>
                    <p class="value">{{ $contactInfo['platform_email'] ?? 'Info@Tcw.Com' }}</p>
                </div>
            </div>
             <div class="info-item">
                <div class="info-icon"><i data-lucide="map-pin"></i></div>
                <div class="info-content">
                    <p class="label">Location</p>
                    <p class="value">{{ $contactInfo['business_address'] ?? 'DAMMAM - SAUDI ARAIBA' }}</p>
                </div>
            </div>
            <div class="social-icons-contact">
                <a href="#"><i data-lucide="instagram"></i></a>
                <a href="#"><i data-lucide="facebook"></i></a>
                {{-- Add other icons --}}
            </div>
        </aside>
    </div>
</div>
@endsection