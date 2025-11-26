@extends('layout.frontend')
@section('title', $product->name)

@push('styles')
<style>
    .details-page-container { padding: 2rem 0 6rem; }
    
    /* Hero Banner */
    .page-hero-banner {
        background-color: #2D574E; /* Dark Green */
        color: #fff;
        padding: 4rem 0;
        border-radius: 1.5rem;
        text-align: center;
        margin-bottom: 4rem;
    }
    .page-hero-banner h1 { font-size: 3rem; font-weight: 700; }
    
    /* ======================================= */
    /* ======== Product Details Section ======== */
    /* ======================================= */
    .product-details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: start;
    }
    .product-image-gallery img {
        width: 100%;
        border-radius: 1.25rem;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .product-main-info h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--dark-color);
    }
    .rating-reviews {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin: 1rem 0;
        color: #64748b;
    }
    .stars { color: #f59e0b; }
    .product-main-info .price {
        font-size: 2rem;
        font-weight: 600;
        color: var(--dark-color);
    }
    .description {
        margin: 1.5rem 0;
        line-height: 1.8;
        color: var(--text-light);
    }
    .add-to-cart-form {
        display: flex;
        gap: 1rem;
        align-items: center;
        margin-top: 2rem;
    }
    .quantity-input {
        display: flex;
        flex-direction: column;
        align-items: center;
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        overflow: hidden;
    }
    .quantity-input button {
        background-color: #f8fafc;
        border: none;
        width: 100%;
        padding: 0.25rem 0.75rem;
        cursor: pointer;
        font-size: 1rem;
        line-height: 1;
    }
    .quantity-input input {
        width: 40px;
        border: none;
        text-align: center;
        font-weight: 600;
        font-size: 1.1rem;
        background: transparent;
        padding: 0.5rem 0;
    }
    .btn-add-to-cart {
        background-color: var(--dark-color);
        color: #fff;
        padding: 0.8rem 2rem;
        border-radius: 99px;
        border: none;
        font-weight: 600;
        cursor: pointer;
    }
    .product-meta {
        margin-top: 2.5rem;
        font-size: 0.875rem;
        color: var(--text-light);
    }
    .product-meta p { margin-bottom: 0.5rem; }
    .product-meta strong { color: var(--dark-color); }
    .share-links { display: flex; align-items: center; gap: 1rem; margin-top: 1rem; }
    .share-links a { color: var(--text-light); text-decoration: none; }
    
    /* ======================================= */
    /* ======== Reviews & Form Section ========= */
    /* ======================================= */
    .reviews-and-form-section {
        margin-top: 6rem;
        padding-top: 4rem;
        border-top: 1px solid #eef2f6;
    }
    .section-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 2.5rem;
    }
    .reviews-list {
        margin-bottom: 4rem;
    }
    .review-item {
        display: flex;
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }
    .review-avatar img {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;
    }
    .review-content .review-author {
        font-size: 1rem;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
    }
    .review-content .review-author strong { font-weight: 600; }
    .review-content .review-stars { margin-bottom: 0.75rem; }
    .review-content .review-text {
        line-height: 1.8;
        color: var(--text-light);
    }
    .review-form .form-control {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        font-size: 1rem;
        margin-bottom: 1.5rem;
    }
    .review-form .form-control::placeholder { color: #94a3b8; }
    .review-form .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px rgba(183, 146, 79, 0.2);
    }
    .btn-send-review {
        background-color: var(--primary-color);
        color: #fff;
        border: none;
        padding: 0.8rem 2.5rem;
        border-radius: 99px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .btn-send-review:hover { background-color: #a58245; }
</style>
@endpush

@section('content')
<div class="container details-page-container">
    
    <!-- PAGE HERO BANNER -->
    <section class="page-hero-banner">
        <h1>Shop Details</h1>
    </section>

    <div class="product-details-grid">
        <!-- LEFT: PRODUCT IMAGE -->
        <div class="product-image-gallery">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
        </div>

        <!-- RIGHT: PRODUCT INFO -->
        <div class="product-main-info">
            <h1>{{ $product->name }}</h1>
            <div class="rating-reviews">
                <div class="stars">
                    @for ($i = 1; $i <= 5; $i++)
                        <i data-lucide="star" style="{{ $i <= $product->rating_avg ? 'fill:#f59e0b; color:#f59e0b;' : 'color:#e2e8f0;' }}"></i>
                    @endfor
                </div>
                <span>({{ $product->review_count }} Customer reviews)</span>
            </div>
            <div class="price">        <img src="{{ asset('public/assets/img/Group 1984077694.svg') }}" alt="currency" style="height: 0.8em; margin-left: 0.25rem;">
{{ number_format($product->price, 2) }}</div>
            <p class="description">{{ $product->description }}</p>
            
<form action="{{ route('pages.cart.add', ['language' => app()->getLocale(), 'product' => $product]) }}" method="POST" class="add-to-cart-form">
        @csrf
    <label for="quantity" class="me-3"><strong>Quantity</strong></label>
    <div class="quantity-input">
        <button type="button" class="qty-btn" data-action="minus">-</button>
        {{-- The name="quantity" attribute is important for the controller --}}
        <input type="text" name="quantity" value="1" id="quantity" readonly>
        <button type="button" class="qty-btn" data-action="plus">+</button>
    </div>
    <button type="submit" class="btn-add-to-cart">Add to cart</button>
</form>

            <div class="product-meta">
                <p><strong>SKU:</strong> {{ $product->sku ?? 'N/A' }}</p>
                <p><strong>Category:</strong> {{ $product->category ?? 'Uncategorized' }}</p>
                <p><strong>Tag:</strong> {{ $product->tags ?? 'General' }}</p>
                <div class="share-links">
                    <strong>Share:</strong>
                    <a href="#"><i data-lucide="facebook"></i></a>
                    <a href="#"><i data-lucide="instagram"></i></a>
                    <a href="#"><i data-lucide="twitter"></i></a>
                    <a href="#"><i data-lucide="pinterest"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- REVIEWS & FORM SECTION -->
    <div class="reviews-and-form-section">
        <div class="customer-reviews">
            <h2 class="section-title">Customer Reviews</h2>
            <div class="reviews-list">
                @forelse($product->reviews as $review)
                <div class="review-item">
                    <div class="review-avatar">
                        <img src="{{ asset('public/assets/img/author-nav.jpg') }}" alt="{{ $review->user_name }}">
                    </div>
                    <div class="review-content">
                        <p class="review-author">by <strong>{{ $review->user_name }}</strong> / {{ $review->created_at->format('F d, Y') }}</p>
                        <div class="review-stars stars">
                            @for ($i = 1; $i <= 5; $i++)
                                <i data-lucide="star" style="{{ $i <= $review->rating ? 'fill:#f59e0b; color:#f59e0b;' : 'color:#e2e8f0;' }}"></i>
                            @endfor
                        </div>
                        <p class="review-text">{{ $review->review }}</p>
                    </div>
                </div>
                @empty
                <p>No reviews for this product yet. Be the first to leave a review!</p>
                @endforelse
            </div>
        </div>

        <div class="add-your-review">
            <h2 class="section-title">Add Your Review</h2>
<form class="review-form" action="{{ route('pages.shop.storeReview', [app()->getLocale(), $product]) }}" method="POST">
                    @csrf
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="user_name" class="form-control" placeholder="Your Name*" required>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="user_email" class="form-control" placeholder="Email Address*" required>
                    </div>
                </div>
                <div class="form-group">
                    <textarea name="review" class="form-control" rows="6" placeholder="Your Message" required></textarea>
                </div>
                
                <div class="form-group row align-items-center">
                    <div class="col-md-3"><label for="rating" class="col-form-label"><strong>Your Rating:</strong></label></div>
                    <div class="col-md-9">
                        <select name="rating" id="rating" class="form-control" required>
                            <option value="5">5 Stars (Excellent)</option>
                            <option value="4">4 Stars (Good)</option>
                            <option value="3" selected>3 Stars (Average)</option>
                            <option value="2">2 Stars (Poor)</option>
                            <option value="1">1 Star (Very Poor)</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn-send-review">Send Message</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Simple quantity selector script
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.quantity-input').forEach(wrapper => {
            const input = wrapper.querySelector('input');
            const minusBtn = wrapper.querySelector('[data-action="minus"]');
            const plusBtn = wrapper.querySelector('[data-action="plus"]');
            
            if (minusBtn) {
                minusBtn.addEventListener('click', () => {
                    let value = parseInt(input.value);
                    if (value > 1) input.value = value - 1;
                });
            }
            
            if (plusBtn) {
                plusBtn.addEventListener('click', () => {
                    let value = parseInt(input.value);
                    input.value = value + 1;
                });
            }
        });
    });
</script>
@endpush