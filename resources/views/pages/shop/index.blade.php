@extends('layout.frontend')
@section('title', 'Shop')

@push('styles')
<style>
    .shop-page { background-color: #F9FAFB; padding: 2rem 0 6rem; }
    .page-hero-banner { background-color: #2D574E; color: #fff; padding: 4rem 0; border-radius: 1.5rem; text-align: center; margin-bottom: 4rem; }
    .page-hero-banner h1 { font-size: 3rem; font-weight: 700; }
    .shop-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; color: #64748b; font-size: 0.875rem; }
    .shop-header select { border-radius: 0.5rem; padding: 0.5rem 1rem; border: 1px solid #e2e8f0; }
    .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 2rem; }

    /* ======================================= */
    /* ======== CARD EQUAL HEIGHT FIX ======== */
    /* ======================================= */
    .product-card {
        background-color: #fff;
        border-radius: 1.25rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        overflow: hidden;
        /* Use Flexbox to make the card a flex container */
        display: flex;
        flex-direction: column;
    }
    .product-thumbnail { position: relative; background-color: #f8fafc; }
    .product-thumbnail img { width: 100%; height: 280px; object-fit: contain; padding: 1rem; }
    .product-thumbnail .badge { position: absolute; top: 1rem; left: 1rem; font-size: 0.75rem; font-weight: 500; padding: 4px 10px; border-radius: 99px; }
    .badge.discount { background-color: #fee2e2; color: #991b1b; }
    .badge.new { background-color: #dcfce7; color: #166534; }
    
    .product-info {
        padding: 1.5rem;
        /* Allow this section to grow and push the button to the bottom */
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .product-info h4 a { font-size: 1.125rem; font-weight: 600; color:var(--dark-color); text-decoration:none; margin-bottom: 0.5rem; }
    .price-rating {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        /* Pushes the button to the very bottom */
        margin-top: auto; 
    }
    .price-rating span { font-weight: 600; }
    .price-rating del { color: #94a3b8; margin-left: 0.5rem; }
    .rating { display: flex; align-items: center; gap: 0.25rem; color: #f59e0b; }
    .btn-buy-now { display: flex; justify-content: center; align-items: center; gap: 0.5rem; width: 100%; background-color: #1a202c; color: #fff; padding: 0.75rem; border-radius: 0.5rem; text-decoration: none; font-weight: 500; }

    /* Pagination Styles */
    .pagination-container {
        display: flex;
        justify-content: center;
        padding-top: 3rem;
    }
    .pagination {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .page-item .page-link {
        text-decoration: none;
        color: var(--dark-color);
        font-weight: 500;
        font-size: 1rem;
        border: none;
        background: none;
        padding: 0;
    }
    .page-item.active .page-link {
        background-color: var(--primary-color);
        color: #fff;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 600;
    }
    .page-item:first-child a[rel="prev"],
    .page-item.disabled {
        display: none;
    }
    
</style>
@endpush

@section('content')
<div class="container shop-page">
    <section class="page-hero-banner"><h1>Shop</h1></section>
    
    <div class="shop-header">
        <p>Showing {{ $products->firstItem() }}-{{ $products->lastItem() }} of {{ $products->total() }} Results</p>
        <form action="{{ route('pages.shop.index', app()->getLocale()) }}" method="GET">
            <select name="per_page" onchange="this.form.submit()">
                <option value="8" @if(request('per_page', 8) == 8) selected @endif>8 Product of Per Page</option>
                <option value="24" @if(request('per_page') == 24) selected @endif>24 Product of Per Page</option>
                <option value="36" @if(request('per_page') == 36) selected @endif>36 Product of Per Page</option>
            </select>
        </form>
    </div>

    <div class="products-grid">
        @forelse($products as $product)
        <div class="product-card">
            <div class="product-thumbnail">
                <a href="{{ route('pages.shop.details', [app()->getLocale(), $product->slug]) }}">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                </a>
                @if($product->old_price && $product->old_price > $product->price) <span class="badge discount">-{{ round((($product->old_price - $product->price) / $product->old_price) * 100) }}%</span> @endif
                @if($product->is_new) <span class="badge new">New</span> @endif
            </div>
            <div class="product-info">
                <h4><a href="{{ route('pages.shop.details', [app()->getLocale(), $product->slug]) }}">{{ $product->name }}</a></h4>
                <div class="price-rating">
                    <span>        <img src="{{ asset('public/assets/img/Group 1984077694.svg') }}" alt="currency" style="height: 0.8em; margin-left: 0.25rem;">
{{ $product->price }} @if($product->old_price)<del>        <img src="{{ asset('public/assets/img/Group 1984077694.svg') }}" alt="currency" style="height: 0.8em; margin-left: 0.25rem;">
{{ $product->old_price }}</del>@endif</span>
                    <span class="rating"><i data-lucide="star" style="fill: #f59e0b; color: #f59e0b;"></i> {{ $product->rating_avg }}</span>
                </div>
<a href="{{ route('pages.checkout.buyNow', [app()->getLocale(), $product]) }}" class="btn-buy-now">
    Buy now <i data-lucide="arrow-right"></i>
</a>
            </div>
        </div>
        @empty
        <p>No products found.</p>
        @endforelse
    </div>

    <div class="pagination-container">
        {{ $products->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection