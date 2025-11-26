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
                                        <a href="#" class="mobilelist-link">Contact Us</a>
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
                                <a href="#" class="desktoplist-link">Contact Us</a>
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
                <div class="bg-white">
                    <div class="contact-us-layout px-4">
                        <div class="row text-center">
                            <h1 class="contact-us-heading">Let’s Communicate With Us</h1>
                            <p class="contact-us-sub-heading">Make an appointment. Let’s have a meeting.
                            </p>
                        </div>
                        <div class="d-flex align-items-center justify-content-center gap-4 flex-wrap flex-md-nowrap">
                            <div class="col-6 ">
                                <div class="d-flex flex-column gap-4 align-items-start">
                                    <div class="d-flex align-items-center gap-4">
                                        <img src="{{ asset('/public/assets/landing/images/contact-us/email.png') }}"
                                            alt="">
                                    

                                        <p class="contact-us-info">{{  isset($config['platform_email']) ? $config['platform_email'] : null }}</p>
                                    </div>
                                    <div class="d-flex align-items-center gap-4">
                                        <img src="{{ asset('/public/assets/landing/images/contact-us/phone.png') }}"
                                            alt="">
                                        <p class="contact-us-info">{{  isset($config['business_phone']) ? $config['business_phone'] : null  }}</p>
                                    </div>
                                    <div class="d-flex align-items-center gap-4">
                                        <img src="{{ asset('/public/assets/landing/images/contact-us/location.png') }}"
                                            alt="">
                                        <p class="contact-us-info">{{ isset($config['business_address']) ? $config['business_address'] : null}}</p>
                                    </div>
                                </div>

                                <div class="col-6 d-flex gap-4 align-items-start mt-150">
                                    <img src="{{ asset('/public/assets/landing/images/contact-us/facebook.png') }}"
                                        alt="">
                                    <img src="{{ asset('/public/assets/landing/images/contact-us/twitter.png') }}"
                                        alt="">
                                    <img src="{{ asset('/public/assets/landing/images/contact-us/instragram.png') }}"
                                        alt="">
                                </div>

                            </div>
                            <form action="{{ route('contact-us-mail', ['language' => app()->getLocale()]) }}"
                                class="col-sm-12 col-md-6 d-flex flex-column gap-4" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input name="name" type="text" class="form-control input-field mt-2"
                                        id="name" placeholder="Enter your name">
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input name="email" type="email" class="form-control input-field mt-2"
                                        id="email" placeholder="name@example.com">
                                </div>
                                <div class="form-group">
                                    <label for="topic">Topic</label>
                                    <select name="topic" class="form-control input-field mt-2" id="topic">
                                        <option disabled>Select one</option>
                                        <option>Opinion</option>
                                        <option>Complain</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="message">Message</label>
                                    <textarea name="message" class="form-control input-field mt-2" id="message" rows="6"></textarea>
                                </div>
                                <button class="align-self-end contact-submit-btn" type="submit">Send</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- SHOWCASE-END -->

    </main>
    <!-- MAIN-SECTION-END -->

    <footer class="footer-wrapper">
        @include('footer')
    </footer>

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
