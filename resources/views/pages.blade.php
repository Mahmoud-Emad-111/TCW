<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Get Learn</title>
    <!-- FAVICON -->
    <link rel="shortcut icon" href="{{ asset('public/assets/landing/images/logo/favicon.svg') }}" type="image/svg+xml" />
    <!-- BACK-TOP-CSS -->
    <link rel="stylesheet" href="{{ asset('public/assets/landing/css/back-top/back-top.css') }}" />
    <!-- BOOTSTRAP-CSS -->
    <link rel="stylesheet" href="{{ asset('public/assets/landing/css/bootstrap/bootstrap.min.css') }}" />
    <!-- CUSTOM-CSS -->
    <link rel="stylesheet" href="{{ asset('public/assets/landing/css/style.css') }}" />
</head>

<body>
    <!-- PRELOADER-START -->
    <div class="preloader" id="preloader">
        <div class="loader">
            <div class="loader-7"></div>
        </div>
    </div>
    <!-- PRELOADER-END -->

    <!-- HEADER-SECTION-START -->
    <header class="header sticky-top">
        <div class="container">
            <nav class="header-nav">
                <div class="d-flex align-items-center justify-content-between py-2">
                    <!-- MOBILE-MENU -->
                    <div class="d-lg-none d-block">
                        <!-- HAMBURGER-BUTTON -->
                        <button class="btn-hamgurger" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#mobileMenu" aria-controls="mobileMenu">
                            <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <rect width="26" height="26" fill="url(#burger-pattern)" />
                                <defs>
                                    <pattern id="burger-pattern" patternContentUnits="objectBoundingBox" width="1"
                                        height="1">
                                        <use xlink:href="#burger-image" transform="scale(0.0078125)" />
                                    </pattern>
                                    <image id="burger-image" width="128" height="128"
                                        xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAIAAAACACAYAAADDPmHLAAAABHNCSVQICAgIfAhkiAAAAAlwSFlzAAAOxAAADsQBlSsOGwAAABl0RVh0U29mdHdhcmUAd3d3Lmlua3NjYXBlLm9yZ5vuPBoAAAL3SURBVHic7dy/i1xlFIfx7zmT3Z3dMbCkUGIhiJ1FGkVBFtGVxCKYJo6KVfAfCGRnZQuFERt/7LBFUoiQqGBQd7SRoEWCRsFKDIJaKGqsoqIoirszO8y8xyauiQpiMffgzvMp3+qBc3m59xbHdFnr8NY+s7Ii02JI1wk70XeS3hnJn1rrznwiSSZJrWbvYUkvSJpOjEN1BmFxpLM+94q1Dm/tk5cPxfAnzWAkv9XNyooY/iSarqmsuEyL2SVIs+ghzWdXIM28S/omuwJpLrpC69kVyGFS12tW70j6KjsGlfuyP13v+NNd+0XSfsk+zi5CVezCrpr2Hz9tv9ofR81m1G6wzfus2N1y35uZhzEp5dvweHf3zXNvtttWsnMAAAAAAAAAAAAAAAAAAAAAAAAAAADwH9lfD9pHot7b6F87KLYrIwjjMe0x3Pyt/v3xt23ryvPtB2D5/v6BsHhc0h2SvOpAVKJI+iBkT3a69bPS9qLIzWOSreofbgTsSBEWS531uTVbavYWTHpfDH/SFLO4003REsOfRK7wlku2kF2CHKFYcEmN7BCkabgUX2RXIIt97pJezs5ADrNy2keaPSHZhewYVM0+aszNnvC1rvWmhoMDkt7KTkI1QnFmaji4t/2i9a/6/FtqbtziYfeEfE9WHMbHVH5SLc49+1qDGx8AAAAAAAAAAAAAAAAAAAAAAAAAAOD/6G/LoZYf7N9Uymg+IwbjVUrt57U36l9fefbnosgHeo9E6DFJN1ZehipdDNMTnfXZl6TtRZH9jhTHcrtQqbDV1dfry9Zq9g9KcSa7B9Uzs4NuiqPZIcgREUc9pNuzQ5AlbnNJrIWfWDblkj7LzkCaT11hJ7MrkCNkp/yaH2dOSjqXHYNqmXR29w8zp7x93oYj1Q+Z9LykUXYYxm5koecajfqh9nkbXvUr+NGHNq4vI78rIvaa83K4k0TRUK5LNY/3nnm1cSm7BwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAADwr34HsRXKKT2xmhAAAAAASUVORK5CYII=" />
                                </defs>
                            </svg>
                        </button>

                        <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu"
                            aria-labelledby="mobileMenu">
                            <div class="offcanvas-header">
                                <a href="index.html" class="brandlogo">
                                    <img src="{{ asset('public/assets/landing/images/logo/logo.svg') }}"
                                        alt="brand-logo" />
                                </a>

                                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                        <path
                                            d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                                    </svg>
                                </button>
                            </div>

                            <div class="offcanvas-body">
                                <ul class="mobilelist">
                                    <li class="mobilelist-item">
                                        <a href="{{ route('landing-page', ['language' => app()->getLocale()]) }}"
                                            class="mobilelist-link active">Home</a>
                                    </li>



                                    <li class="mobilelist-item">
                                        <a href="{{ route('pages', ['language' => app()->getLocale(), 'page' => 'about_us']) }}"
                                            class="mobilelist-link">About Us</a>
                                    </li>

                                    <li class="mobilelist-item">
                                        <a href="{{ route('pages', ['language' => app()->getLocale(), 'page' => 'terms_and_conditions']) }}"
                                            class="mobilelist-link">Terms</a>
                                    </li>

                                    <li class="mobilelist-item">
                                        <a href="{{ route('pages', ['language' => app()->getLocale(), 'page' => 'privacy_policy']) }}"
                                            class="mobilelist-link">Privacy</a>
                                    </li>

                                    <li class="mobilelist-item">
                                        <a href="{{ route('contact-us', ['language' => app()->getLocale()]) }}" class="mobilelist-link">Contact Us</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- BRAND-LOGO -->
                    <a href="index.html" class="brandlogo">
                        <img src="{{ asset('public/assets/landing/images/logo/logo.svg') }}" alt="brand-logo" />
                    </a>

                </div>

                <!-- DESKTOP-MENU -->
                <div class="d-none d-lg-block">
                    <div class="desktopmenu">
                        <ul class="desktoplist">
                            <li class="desktoplist-item">
                                <a href="{{ route('landing-page', ['language' => app()->getLocale()]) }}"
                                    class="desktoplist-link active">Home</a>
                            </li>


                            <li class="desktoplist-item">
                                <a href="{{ route('pages', ['language' => app()->getLocale(), 'page' => 'about_us']) }}"
                                    class="desktoplist-link">About Us</a>
                            </li>

                            <li class="desktoplist-item">
                                <a href="{{ route('pages', ['language' => app()->getLocale(), 'page' => 'terms_and_conditions']) }}"
                                    class="desktoplist-link">Terms</a>
                            </li>

                            <li class="desktoplist-item">
                                <a href="{{ route('pages', ['language' => app()->getLocale(), 'page' => 'privacy_policy']) }}"
                                    class="desktoplist-link">Privacy</a>
                            </li>

                            <li class="desktoplist-item ms-auto">
                                <a href="{{ route('contact-us', ['language' => app()->getLocale()]) }}"
                                    class="desktoplist-link">Contact Us</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </header>
    <!-- HEADER-SECTION-END -->

    <!-- MAIN-SECTION-START -->
    <main class="main">
        <!-- SHOWCASE-START -->
        <section class="showcase">
            <div class="container">
                <div class="showcase-content">
                    {!! $data['page_setup'] !!}

                </div>
            </div>
        </section>
        <!-- SHOWCASE-END -->

    </main>
    <!-- MAIN-SECTION-END -->

    <!-- FOOTER-SECTION-START -->
    <footer class="footer parallax">
        <div class="container">
            <div class="footer-content">
                <div class="row g-4 w-100">
                    <div class="col-xl-4 col-lg-3 col-12">
                        <div class="leftcontent">
                            <div class="d-flex flex-column gap-1">
                                <h5 class="gettitle">Get LMS</h5>
                                <p class="text">
                                    New York, USA
                                </p>
                            </div>

                            <div class="d-flex flex-column gap-2">
                                <p class="text">
                                    Connect with our social media pages and helps us
                                    provide you the best services near you
                                </p>

                                <a href="{{ route('instructor.sign-up', ['language' => app()->getLocale()]) }}"
                                    class="footerlink">
                                    <span class="icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink">
                                            <rect width="24" height="24" fill="url(#seller-pattern)" />
                                            <defs>
                                                <pattern id="seller-pattern" patternContentUnits="objectBoundingBox"
                                                    width="1" height="1">
                                                    <use xlink:href="#seller-image" transform="scale(0.0078125)" />
                                                </pattern>
                                                <image id="seller-image" width="128" height="128"
                                                    xlink:href="data:image/png;base64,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" />
                                            </defs>
                                        </svg>
                                    </span>
                                    <span class="text">Become A Instructor</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-4 col-12">
                        <div class="centercontent">
                            <div class="topinfo">
                                <h5 class="footertitle">Download Our Apps</h5>
                                <p class="text">
                                    Download Our apps from google play store & app store.
                                </p>
                            </div>

                            <ul class="footlist">
                                <li class="footlist-item">
                                    <a href="{{ $data['top_section']?->top_section_google_play }}" class="footlist-link">
                                        <img src="{{ asset('public/assets/landing/images/footerlogo/footer-playstore.svg') }}"
                                            alt="googleplay-icon" />
                                    </a>
                                </li>

                                <li class="footlist-item">
                                    <a href="{{ $data['top_section']?->top_section_apple_store }}" class="footlist-link">
                                        <img src="{{ asset('public/assets/landing/images/footerlogo/footer-macstore.svg') }}"
                                            alt="googleplay-icon" />
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-5 col-12">
                        <div class="row g-4">
                            <div class="col-lg-6 col-12">
                                <div class="footerinfo">
                                    <h6 class="footertitle">Company</h6>

                                    <ul class="footerlist">
                                        <li class="footerlist-item">
                                            <a href="{{ route('pages', ['language' => app()->getLocale(), 'page' => 'terms_and_conditions']) }}"
                                                class="footerlist-link">Terms & Conditions</a>
                                        </li>
                                        <li class="footerlist-item">
                                            <a href="{{ route('pages', ['language' => app()->getLocale(), 'page' => 'about_us']) }}"
                                                class="footerlist-link">About Us</a>
                                        </li>
                                        <li class="footerlist-item">
                                            <a href="{{ route('pages', ['language' => app()->getLocale(), 'page' => 'privacy_policy']) }}"
                                                class="footerlist-link">Privacy</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-12">
                                <div class="footerinfo">
                                    <h6 class="footertitle">Community</h6>

                                    <ul class="footerlist">
                                        <li class="footerlist-item">
                                            <a href="#" class="footerlist-link">Facebook</a>
                                        </li>
                                        <li class="footerlist-item">
                                            <a href="#" class="footerlist-link">LinkedIn</a>
                                        </li>
                                        <li class="footerlist-item">
                                            <a href="#" class="footerlist-link">YouTube</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="copyright">
            <div class="container">
                @php
                $copywrite_text = \App\Models\Configuration::where('config_key', 'copywrite_text')->first()?->config_value;
                @endphp
                <p class="textcopyright">
                    &copy; <span class="currentyear"></span> {{ $copywrite_text }}
                </p>
            </div>
        </div>
    </footer>
    <!-- FOOTER-SECTION-END -->

    <!-- BOOTSTRAP-JS -->
    <script src="{{ asset('public/assets/landing/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <!-- PRELOADER-JS -->
    <script src="{{ asset('public/assets/landing/js/loader/loader.js') }}"></script>
    <!-- COPYRIGHT-JS -->
    <script src="{{ asset('public/assets/landing/js/copyright/copyright.js') }}"></script>
    <!-- BACK-TO-TOP-JS -->
    <script src="{{ asset('public/assets/landing/js/back-top/back-top.js') }}"></script>
    <script src="{{ asset('public/assets/landing/js/back-top/backtotop.js') }}"></script>
    <!-- PARALLAX-JS -->
    <script src="{{ asset('public/assets/landing/js/parallax/parallax.js') }}"></script>
</body>

</html>
