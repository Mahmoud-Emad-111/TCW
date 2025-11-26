@extends('layout.frontend')
@section('title', 'Pricing Plans')

@push('styles')
<style>
    .pricing-page { background-color: #F9FAFB; padding: 2rem 0 6rem; }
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
    .pricing-header { text-align: left; margin-bottom: 2rem; }
    .pricing-header h2 { font-size: 1.75rem; font-weight: 700; color: var(--dark-color); }

    .pricing-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 2rem;
        justify-content: center;
        align-items: center; /* Vertically align cards */
    }
    
    .pricing-card {
        background-color: #fff;
        border-radius: 1.5rem;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);
        overflow: hidden;
        border: 2px solid transparent;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .pricing-card.featured {
        transform: scale(1.05);
        box-shadow: 0 20px 30px -10px rgba(45, 87, 78, 0.2);
    }
    
    .plan-header {
        position: relative;
        padding: 4rem 1.5rem 2rem;
        background-color: var(--primary-color);
        background-image: url('{{-- Path to your gold pattern SVG or PNG --}}');
        background-size: cover;
    }
    .plan-header .title-tag {
        position: absolute;
        top: 0; left: 50%;
        transform: translateX(-50%);
        background-color: #fff;
        color: #64748b;
        padding: 0.6rem 2rem;
        border-radius: 0 0 0.75rem 0.75rem;
        font-weight: 600;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .pricing-card.featured .plan-header .title-tag {
        background-color: #2D574E;
        color: #fff;
    }
    
    .plan-body-wrapper {
        background-color: #fff;
        margin-top: -60px; /* Overlap effect */
        border-radius: 60px 60px 0 0 / 30px 30px 0 0; /* Creates the curve */
        position: relative;
    }
    
    .price-circle {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background-color: #fff;
        color: var(--dark-color);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        margin: -60px auto 0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border: 4px solid #fff;
    }
    .price-circle .price { font-size: 2.5rem; font-weight: 700; }
    
    .plan-body { padding: 2rem; }
    .features-list { list-style: none; padding: 0; margin: 0; }
    .features-list li { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; color: #4A5568; }
    .features-list .icon { color: var(--primary-color); }
    
    .plan-footer { padding: 0 2rem 2rem; }
    .plan-footer .btn-subscribe { width: 100%; background-color: #1a202c; color: #fff; padding: 1rem; border-radius: 99px; text-decoration: none; font-weight: 600; display: block; text-align: center; }
</style>
@endpush

@section('content')
<div class="container pricing-page">
    <section class="page-hero-banner"><h1>Pricing Plans</h1></section>

    <div class="pricing-header">
        <h2>Choose Your Plan :</h2>
    </div>

    <div class="pricing-grid">
        @forelse($plans as $plan)
        <div class="pricing-card {{ $plan->is_featured ? 'featured' : '' }}">
            <div class="plan-header">
                <div class="title-tag">{{ $plan->name }}</div>
            </div>
            <div class="plan-body-wrapper">
  <div class="price-circle">
    <div class="price">
        {{-- ======================================================= --}}
        {{-- ==================  تم التصحيح هنا  ================== --}}
        {{-- ======================================================= --}}
        <span>{{ (int)$plan->price }}</span>
        <img src="{{ asset('public/assets/img/Group 1984077694.svg') }}" alt="currency" style="height: 0.8em; margin-left: 0.25rem;">
    </div>
    <span>{{ $plan->period }}</span>
</div>
                <div class="plan-body">
                    <ul class="features-list">
                        @if($plan->features)
                            @foreach($plan->features as $feature)
                            <li><i data-lucide="check-circle-2" class="icon"></i> <span>{{ $feature }}</span></li>
                            @endforeach
                        @endif
                    </ul>
                </div>
                <div class="plan-footer">
<a href="{{ route('pages.checkout.subscribe', [app()->getLocale(), $plan->id]) }}" class="btn-subscribe">Subscribe now</a>
</div>
            </div>
        </div>
        @empty
        <p>No pricing plans available at the moment.</p>
        @endforelse
    </div>
</div>
@endsection