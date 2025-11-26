@extends('layout.frontend')
@section('title', 'FAQ')

@push('styles')
<style>
    .faq-page-container { padding: 0 2rem 6rem; }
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
    
    /* FAQ Section Styles */
    .faq-section {
        max-width: 1100px;
        margin: 0 auto;
    }
    .faq-section-header {
        margin-bottom: 2.5rem;
    }
    .faq-section-header h2 {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark-color);
    }
    
    /* ======================================= */
    /* ======== Custom Accordion Styles ======== */
    /* ======================================= */
    .accordion-item {
        background-color: #fff;
        border: 1px solid #f1f5f9;
        border-radius: 0.75rem;
        margin-bottom: 1rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    }
    .accordion-header .accordion-button {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.25rem 1.5rem;
        font-weight: 600;
        font-size: 1rem;
        color: var(--dark-color);
        background-color: #fff;
        border: none;
        border-radius: 0.75rem;
        text-align: left;
        cursor: pointer;
    }
    /* When the item is active/open */
    .accordion-item.active .accordion-button {
        color: var(--primary-color);
    }
    .accordion-button .accordion-icon {
        transition: transform 0.3s ease;
        flex-shrink: 0;
    }
    .accordion-item.active .accordion-icon {
        transform: rotate(180deg);
    }

    .accordion-content {
        max-height: 0; /* Hidden by default */
        overflow: hidden;
        transition: max-height 0.4s ease-out, padding 0.4s ease-out; /* Smooth animation */
    }
    .accordion-body {
        padding: 0 1.5rem;
        line-height: 1.8;
        color: var(--text-light);
    }
    /* Add padding back when content is shown */
    .accordion-item.active .accordion-content {
        padding-bottom: 1.5rem;
    }
</style>
@endpush

@section('content')
<div class="container faq-page-container">
    
    <!-- PAGE HERO BANNER -->
    <section class="page-hero-banner">
        <h1>FAQ Page</h1>
    </section>

    <!-- FAQ SECTION -->
    <section class="faq-section">
        <div class="faq-section-header">
            <h2>FAQ</h2>
        </div>
        
        <div class="row">
            <div class="col-lg-6">
                <div class="custom-accordion" id="faqAccordionLeft">
                    @foreach($faqs->take(ceil($faqs->count() / 2)) as $faq)
                    <div class="accordion-item">
                        <div class="accordion-header">
                            <button class="accordion-button">
                                <span>{{ $faq->question }}</span>
                                <i class="accordion-icon" data-lucide="chevron-down"></i>
                            </button>
                        </div>
                        <div class="accordion-content">
                            <div class="accordion-body">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6">
                 <div class="custom-accordion" id="faqAccordionRight">
                    @foreach($faqs->skip(ceil($faqs->count() / 2)) as $faq)
                    <div class="accordion-item">
                         <div class="accordion-header">
                            <button class="accordion-button">
                                <span>{{ $faq->question }}</span>
                                <i class="accordion-icon" data-lucide="chevron-down"></i>
                            </button>
                        </div>
                        <div class="accordion-content">
                            <div class="accordion-body">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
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