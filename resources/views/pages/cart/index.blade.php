    @extends('layout.frontend')
    @section('title', 'Your Cart')
    
    @push('styles')
    <style>
        .cart-page { background-color: #F9FAFB; padding: 2rem 0 6rem; }
        .page-hero-banner { background-color: #2D574E; color: #fff; padding: 4rem 0; border-radius: 1.5rem; text-align: center; margin-bottom: 4rem; }
        
        .cart-table-wrapper { background-color: #fff; border-radius: 1.25rem; padding: 2rem; }
        .cart-table-wrapper h2 { font-size: 1.5rem; font-weight: 600; margin-bottom: 1.5rem; }
        table { width: 100%; border-collapse: collapse; }
        thead th { text-align: left; padding: 1rem; color: #94a3b8; font-size: 0.8rem; text-transform: uppercase; border-bottom: 2px solid #f1f5f9; }
        tbody td { padding: 1.5rem 1rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .product-cell { display: flex; align-items: center; gap: 1rem; }
        .product-cell img { width: 60px; height: 60px; object-fit: cover; border-radius: 0.5rem; background-color: #f8fafc; }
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
        .remove-btn { background: none; border: none; cursor: pointer; }
        
        .cart-totals-section { display: flex; justify-content: flex-end; margin-top: 2rem; }
        .totals-card { background-color: #fff; border-radius: 1.25rem; padding: 2rem; width: 100%; max-width: 400px; }
        .totals-row { display: flex; justify-content: space-between; padding: 1rem 0; }
        .totals-row.total { font-weight: 700; font-size: 1.25rem; border-top: 2px solid #f1f5f9; }
        .btn-checkout { background-color: #1a202c; color: #fff; width: 100%; text-align: center; padding: 1rem; border-radius: 99px; text-decoration: none; font-weight: 600; margin-top: 1.5rem; display: block; }
    </style>
    @endpush
    
    @section('content')
    <div class="container cart-page">
        <section class="page-hero-banner"><h1>Cart</h1></section>
    
        <div class="cart-table-wrapper">
            <h2>Your Items</h2>
            <table>
                <thead>
                    <tr>
                        <th>Images</th><th>Product</th><th>Unit Price</th>
                        <th>Quantity</th><th>Total</th><th>Remove</th>
                    </tr>
                </thead>
                <tbody>
                    @php $subtotal = 0; @endphp
                    @forelse($cartItems as $item)
@if($item->product)
    @php $subtotal += $item->product->price * $item->quantity; @endphp
<tr>
                            <td>
                                <div class="product-cell">
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}">
                                </div>
                            </td>
                            <td><strong>{{ $item->product->name }}</strong></td>
                            <td>        <img src="{{ asset('public/assets/img/Group 1984077694.svg') }}" alt="currency" style="height: 0.8em; margin-left: 0.25rem;">
{{ number_format($item->product->price, 2) }}</td>
                            <td>
    {{-- Add data-item-id to this wrapper --}}
    <div class="quantity-input" data-item-id="{{ $item->id }}">
        <button type="button">-</button>
        <input type="text" value="{{ $item->quantity }}" readonly>
        <button type="button">+</button>
    </div>
</td>
                            <td><strong>        <img src="{{ asset('public/assets/img/Group 1984077694.svg') }}" alt="currency" style="height: 0.8em; margin-left: 0.25rem;">
{{ number_format($item->product->price * $item->quantity, 2) }}</strong></td>
                            <td>
<form action="{{ route('pages.cart.remove', [app()->getLocale(), $item->id]) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="remove-btn"><i data-lucide="x"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endif

                    @empty
                        <tr><td colspan="6" class="text-center">Your cart is empty.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    
        <div class="cart-totals-section">
            <div class="totals-card">
                <h2>Cart Totals</h2>
                <div class="totals-row">
                    <span>Subtotal</span>
                    <span>        <img src="{{ asset('public/assets/img/Group 1984077694.svg') }}" alt="currency" style="height: 0.8em; margin-left: 0.25rem;">
{{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="totals-row total">
                    <span>Total</span>
                    <span>        <img src="{{ asset('public/assets/img/Group 1984077694.svg') }}" alt="currency" style="height: 0.8em; margin-left: 0.25rem;">
{{ number_format($subtotal, 2) }}</span>
                </div>
<a href="{{ route('pages.checkout.index', app()->getLocale()) }}" class="btn-checkout">Proceed to checkout</a>
</div>
        </div>
    </div>
    @endsection
    
    @push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.quantity-input').forEach(wrapper => {
        const input = wrapper.querySelector('input');
        const minusBtn = wrapper.querySelector('button:first-of-type');
        const plusBtn = wrapper.querySelector('button:last-of-type');
        const cartItemId = wrapper.dataset.itemId; // We'll add this to the HTML

        const updateCart = async (quantity) => {
            const url = `{{ url(app()->getLocale()) }}/cart/update/${cartItemId}`;
            
            try {
                const response = await fetch(url, {
                    method: 'PATCH', // Or PUT, matching your route
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ quantity: quantity })
                });
                if (!response.ok) throw new Error('Update failed');
                
                // On success, you can optionally reload the page or update totals dynamically
                location.reload(); // The simplest way to see changes
                
            } catch (error) {
                console.error('Failed to update cart:', error);
                alert('Could not update the quantity.');
            }
        };

        minusBtn.addEventListener('click', () => {
            let value = parseInt(input.value);
            if (value > 1) {
                input.value = value - 1;
                updateCart(input.value);
            }
        });
        
        plusBtn.addEventListener('click', () => {
            let value = parseInt(input.value);
            input.value = value + 1;
            updateCart(input.value);
        });
    });
});
</script>
@endpush

