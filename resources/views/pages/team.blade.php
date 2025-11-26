@extends('layout.frontend')
@section('title', 'Our Team')

@push('styles')
<style>
    .team-page-container { padding: 0 2rem 6rem; }
    
    /* Hero Banner for Team Page */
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
    
    /* ======================================= */
    /* ======== NEW Team Card Styles ========= */
    /* ======================================= */
    .team-section {
        max-width: 1200px;
        margin: 0 auto;
    }
    .team-section-header {
        margin-bottom: 2.5rem;
    }
    .team-section-header h2 {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark-color);
    }
    
    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 2rem;
    }
    .team-card {
        text-align: center;
    }
    .team-card-image {
        position: relative;
        border-radius: 1.25rem; /* Softer radius */
        overflow: hidden;
        margin-bottom: -40px; /* Overlap effect */
        z-index: 2;
    }
    .team-card-image img {
        width: 100%;
        height: 280px;
        object-fit: cover;
    }
    .team-card-info {
        background-color: #f8fafc; /* Light gray background */
        border: 1px solid #f1f5f9;
        border-radius: 1.25rem;
        padding: 3.5rem 1.5rem 1.5rem;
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
        font-size: 0.875rem;
    }

    /* Pagination (same as news page) */
    .pagination-container {
        display: flex;
        justify-content: center;
        padding-top: 3rem;
    }
</style>
@endpush

@section('content')
<div class="container team-page-container">
    
    <!-- PAGE HERO BANNER -->
    <section class="page-hero-banner">
        <h1>Our Team</h1>
    </section>

    <!-- MEET OUR TEAM SECTION -->
    <section class="team-section">
        <div class="team-section-header">
            <h2>Meet Our Team</h2>
        </div>
        
        <div class="team-grid">
            @forelse($team_members as $member)
            <div class="team-card">
                <div class="team-card-image">
                    <img src="{{ $member->image_url }}" alt="{{ $member->name }}">
                </div>
                <div class="team-card-info">
                    <h5 class="name">{{ $member->name }}</h5>
                    <p class="role">{{ $member->role }}</p>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center">
                <p>Team members will be listed here soon.</p>
            </div>
            @endforelse
        </div>
        
        <div class="pagination-container">
            {{ $team_members->links('vendor.pagination.custom') }}
        </div>
    </section>
</div>
@endsection