<style>
    /* In landing.blade.php <style> section */

/* ======================================= */
/* =========== Footer Section ============ */
/* ======================================= */
.main-footer {
    background-color: #fff;
    padding-top: 4rem;
}
.footer-top {
    padding-bottom: 4rem;
    border-bottom: 1px solid var(--border-color);
}
.footer-logo-section {
    max-width: 250px;
}
.footer-logo-section .logo-img {
    height: auto;
    max-width: 180px;
    margin-bottom: 1.5rem;
}
.footer-logo-section p {
    color: var(--text-light);
    line-height: 1.7;
}
.footer-links-section h5 {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--dark-color);
    margin-bottom: 1.5rem;
}
.footer-links-list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.footer-links-list li {
    margin-bottom: 1rem;
}
.footer-links-list a {
    text-decoration: none;
    color: var(--text-light);
    transition: color 0.2s;
}
.footer-links-list a:hover {
    color: var(--primary-color);
}
.contact-info p {
    margin-bottom: 1rem;
}
.social-icons {
    display: flex;
    gap: 0.75rem;
    margin-top: 1.5rem;
}
.social-icons a {
    width: 36px;
    height: 36px;
    background-color: var(--dark-color);
    color: #fff;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    text-decoration: none;
}
.copyright-section {
    padding: 1.5rem 0;
    text-align: center;
    font-size: 0.875rem;
    color: var(--text-light);
}

/* ======================================= */
/* ========= Newsletter Section ========== */
/* ======================================= */
.newsletter-section {
    background-color: #F0F5F4; /* Light teal background */
    text-align: center;
}
.newsletter-content {
    max-width: 600px;
    margin: 0 auto;
}
.newsletter-content .section-title {
    color: #0F766E; /* Dark Teal */
}
.newsletter-content p {
    margin-bottom: 2rem;
}
.newsletter-form {
    position: relative;
    max-width: 450px;
    margin: 0 auto;
}
.newsletter-form .form-control {
    width: 100%;
    padding: 1rem 1.25rem;
    border: 1px solid #fff;
    border-radius: 99px;
    padding-left: 3rem;
}
.newsletter-form .icon {
    position: absolute;
    left: 1.25rem;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
}
.newsletter-form .btn-subscribe {
    position: absolute;
    right: 6px;
    top: 6px;
    bottom: 6px;
    background-color: var(--primary-color);
    color: #fff;
    border: none;
    border-radius: 99px;
    padding: 0 1.5rem;
    font-weight: 600;
}

</style>

<!-- NEWSLETTER SECTION -->
<section class="newsletter-section section-padding">
    <div class="container">
        <div class="newsletter-content">
            <h2 class="section-title">Subscribe Our Newsletter</h2>
            <p>Join now to receive personalized recommendations from the full Coursera catalog.</p>
            <form action="#" class="newsletter-form">
                <i class="icon" data-lucide="mail"></i>
                <input type="email" class="form-control" placeholder="Enter your mail">
                <button type="submit" class="btn-subscribe">Subscribe</button>
            </form>
        </div>
    </div>
</section>

<footer class="main-footer">
    <div class="container">
        <div class="footer-top">
            <div class="row g-5">
                {{-- Column 1: Logo and Description --}}
                <div class="col-lg-3">
                    <div class="footer-logo-section">
                        <img src="{{ asset('public/assets/img/TCW White 2.png') }}" alt="CertainWay Logo" class="logo-img">
                        <p>Join now to get personalized course recommendations from TCW's exclusive learning catalog!</p>
                    </div>
                </div>

                {{-- Column 2: Contact Us --}}
                <div class="col-lg-2 col-md-4">
                    <div class="footer-links-section contact-info">
                        <h5>Contact us</h5>
                        <p>
                            +980 385 6532<br>
                            +758 6987 265
                        </p>
                        <p>info@tcw.com</p>
                        <div class="social-icons">
                            <a href="#"><i data-lucide="instagram"></i></a>
                            <a href="#"><i data-lucide="facebook"></i></a>
                            {{-- Add other icons as needed --}}
                        </div>
                    </div>
                </div>

                {{-- Column 3: Company Links --}}
                <div class="col-lg-2 col-md-4">
                    <div class="footer-links-section">
                        <h5>Company</h5>
                        <ul class="footer-links-list">
                            <li><a href="{{ route('landing-page', app()->getLocale()) }}" class="{{ Request::routeIs('landing-page') ? 'active' : '' }}">Home</a></li>
                            <li><a href="{{ route('pages.about', app()->getLocale()) }}" class="{{ Request::routeIs('pages.about') ? 'active' : '' }}">About us</a></li>
                            <li><a href="{{ route('pages.projects', app()->getLocale()) }}" class="{{ Request::routeIs('pages.projects') ? 'active' : '' }}">Projects</a></li>
                            <li><a href="{{ route('pages.services', app()->getLocale()) }}" class="{{ Request::routeIs('pages.services') ? 'active' : '' }}">Services</a></li>
                        </ul>
                    </div>
                </div>
                
                {{-- Column 4: Pages Links --}}
                <div class="col-lg-2 col-md-4">
                     <div class="footer-links-section">
                        <h5>Pages</h5>
                        <ul class="footer-links-list">
                            <li><a href="{{ route('pages.programmes', app()->getLocale()) }}" class="{{ Request::routeIs('pages.programmes') ? 'active' : '' }}">Programmes</a></li>
                            <li><a href="{{ route('pages.stories', app()->getLocale()) }}" class="{{ Request::routeIs('pages.stories') ? 'active' : '' }}">Stories</a></li>
                            <li><a href="{{ route('pages.news', app()->getLocale()) }}">News</a></li>
                            <li><a href="#">Vip community</a></li>
                        </ul>
                    </div>
                </div>
                
                {{-- Column 5: More Links --}}
                <div class="col-lg-3 col-md-4">
                     <div class="footer-links-section">
                        <h5>More</h5>
                        <ul class="footer-links-list">
                            <li><a href="{{ route('pages.team', app()->getLocale()) }}">Our Team</a></li>
                            <li><a href="{{ route('pages.faq', app()->getLocale()) }}">FAQ</a></li>
                            <li><a href="{{ route('pages.contact', app()->getLocale()) }}">Contact us</a></li>
                            <li><a href="{{ route('pages.shop.index', app()->getLocale()) }}">Shop</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright-section">
            <p>&copy; {{ date('Y') }} TCW. All rights reserved.</p>
        </div>
    </div>
</footer>