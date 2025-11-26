@extends('layout.frontend')
@section('title', 'Checkout')

@push('styles')
<style>
    .checkout-page { background-color: #F9FAFB; padding: 2rem 0 6rem; }
    .checkout-layout { display: grid; grid-template-columns: 1fr 400px; gap: 2.5rem; align-items: start; }
    .checkout-form, .summary-card { background-color: #fff; border-radius: 1.25rem; padding: 2rem; }
    
    /* Left Side: Form */
    .section-title { font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem; }
    .items-preview { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 2rem; }
    .item-img { width: 50px; height: 50px; object-fit: cover; border-radius: 0.5rem; }
    .discount-form { display: flex; border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 0.5rem; }
    .discount-form input { flex-grow: 1; border: none; outline: none; padding: 0 0.75rem; }
    .discount-form button { background: #f1f5f9; border:none; border-radius:0.5rem; padding:0.5rem 1rem; font-weight:500; }
    .payment-methods { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
    .payment-method { border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1rem; text-align: center; cursor: pointer; }
    .payment-method.active { border-color: var(--primary-color); box-shadow: 0 0 0 1px var(--primary-color); }
    .form-control { width: 100%; padding: 0.75rem 1rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; }
    
    /* Right Side: Summary */
    .summary-row { display: flex; justify-content: space-between; padding: 1rem 0; }
    .total-row { font-weight: 700; font-size: 1.25rem; border-top: 2px solid #f1f5f9; }
    .btn-pay-now { background-color: #1a202c; color: #fff; width: 100%; text-align: center; padding: 1rem; border-radius: 99px; text-decoration: none; font-weight: 600; margin-top: 1.5rem; display: block; border: none; }
    .note { font-size: 0.8rem; color: #64748b; margin-top: 1rem; text-align: center; }

    /* Success Modal */
.payment-method {
        border: 2px solid #e2e8f0; /* Thicker border */
        border-radius: 0.75rem;
        padding: 1rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .payment-method.active {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px var(--primary-color);
    }
    .payment-method img {
        height: 24px; margin-right: 0.5rem;
    }

    /* Styles for hiding/showing the card form */
    #card-details-form {
        display: none; /* Hidden by default */
    }
    #card-details-form.active {
        display: block; /* Show when 'Card' is selected */
    }

    /* ======================================= */
    /* ======== SUCCESS MODAL STYLES ========= */
    /* ======================================= */
    .success-modal-backdrop {
        position: fixed; top: 0; left: 0;
        width: 100%; height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        z-index: 1100;
        display: flex; justify-content: center; align-items: center;
    }
    .success-modal {
        background-color: #fff;
        border-radius: 1.25rem;
        padding: 3rem;
        text-align: center;
        max-width: 450px;
        animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    .success-modal .icon-wrapper {
        width: 80px; height: 80px;
        background-color: #16a34a; /* Green */
        color: #fff;
        border-radius: 50%;
        display: flex; justify-content: center; align-items: center;
        margin: 0 auto 1.5rem;
    }
    .success-modal .icon-wrapper svg { width: 40px; height: 40px; }
    .success-modal h3 { font-size: 1.5rem; font-weight: 600; margin-bottom: 1.5rem; }
    .btn-download {
        background-color: var(--dark-color);
        color: #fff;
        padding: 0.8rem 2.5rem;
        border-radius: 99px;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
    }</style>
@endpush

@section('content')
<div class="container checkout-page">
    <section class="page-hero-banner"><h1>Check out</h1></section>

<form class="checkout-layout" action="{{ route('pages.checkout.process', app()->getLocale()) }}" method="POST">
            @csrf
        <!-- LEFT COLUMN: FORM -->
        <div class="checkout-form">
            <h3 class="section-title">Your items ({{ $items->count() }})</h3>
            <div class="items-preview">
                @foreach($items as $item)
<img src="{{ $item->product->image_url ?? $item->product->thumb_url ?? asset('public/assets/img/placeholder.jpg') }}" class="item-img" alt="{{ $item->product->name }}">
@endforeach
            </div>
            
            <h3 class="section-title">Discount code</h3>
            <div class="discount-form">
                <input type="text" placeholder="UISkills30" value="UISkills30" readonly>
                <button type="button">APPLIED</button>
            </div>

            <h3 class="section-title mt-4">Select a payment method</h3>
            <div class="payment-methods">
                <div class="payment-method active" data-method="card">
                    <i data-lucide="credit-card"></i>
                    <span>Card</span>
                </div>
                
            </div>
            
            {{-- Hidden input to store the selected payment method --}}
            <input type="hidden" name="payment_method" id="paymentMethodInput" value="card">

            <div id="card-details-form" class="card-details-form mt-4 active">
                <div class="form-group mb-3">
                    <label>Card Number</label>
                    <input type="text" class="form-control" value="1234 1234 1234 1234" placeholder=".... .... .... ....">
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Expiration</label>
                        <input type="text" class="form-control" placeholder="MM / YY">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>CVC</label>
                        <input type="text" class="form-control" placeholder="CVC">
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: SUMMARY -->
        <div class="summary-card">
            <h3 class="section-title">Summary</h3>
            <div class="summary-row">
                <span>
                    @if($checkoutType === 'shop') Cart Items
                    @elseif($checkoutType === 'programme') Programme Price
                    @elseif($checkoutType === 'subscription') Plan Price
                    @endif
                </span>
                <span>        <img src="{{ asset('public/assets/img/Group 1984077694.svg') }}" alt="currency" style="height: 0.8em; margin-left: 0.25rem;">
{{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="summary-row">
                <span>Discount</span>
                <span>-${{ number_format($discount, 2) }}</span>
            </div>
            <div class="summary-row total">
                <span>Today's Total</span>
                <span>        <img src="{{ asset('public/assets/img/Group 1984077694.svg') }}" alt="currency" style="height: 0.8em; margin-left: 0.25rem;">
{{ number_format($total, 2) }}</span>
            </div>
            
            <button type="submit" class="btn-pay-now">Pay now</button>
            
            @if($checkoutType === 'shop')
                <p class="note">This purchase includes digital products only. You will receive the books in PDF format immediately after completing the payment. No physical delivery is required.</p>
            @endif
        </div>
    </form>
</div>

@if(session('payment_success'))
<!-- Success Modal -->
<div class="success-modal-backdrop">
    <div class="success-modal">
        <div class="icon-wrapper"><i data-lucide="check"></i></div>
        <h3>Your Payment Has Been Processed Successfully</h3>
        <a href="#" class="btn-download">Download all books</a>
    </div>
</div>
@endif
@endsection

@push('scripts')
{{-- The JavaScript code you provided is correct and doesn't need changes --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Payment Method Selection Logic ---
    const paymentMethods = document.querySelectorAll('.payment-method');
    const cardDetailsForm = document.getElementById('card-details-form');
    const paymentMethodInput = document.getElementById('paymentMethodInput');

    paymentMethods.forEach(method => {
        method.addEventListener('click', function() {
            paymentMethods.forEach(m => m.classList.remove('active'));
            this.classList.add('active');
            
            const selectedMethod = this.dataset.method;
            paymentMethodInput.value = selectedMethod;
            
            if (selectedMethod === 'card') {
                cardDetailsForm.classList.add('active');
            } else {
                cardDetailsForm.classList.remove('active');
            }
        });
    });

    // --- Form Submission Logic ---
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            // This event listener is correct. The form submission
            // triggers the controller, which redirects back with the session flash.
        });
    }

    // --- Optional: Close success modal on click outside ---
    const successModal = document.querySelector('.success-modal-backdrop');
    if(successModal) {
        successModal.addEventListener('click', function(e) {
            if(e.target === this) {
                this.style.display = 'none';
            }
        });
    }
});
</script>
@endpush

