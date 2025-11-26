<nav class="navbar navbar-light">
    <div class="navbar-left">
        <div class="logo-area">

            <a class="navbar-brand" href="{{ route('dashboard.index', app()->getLocale()) }}">
                <img class="dark" src="{{ asset('public/assets/img/logo-dark.svg') }}" alt="svg">
                <img class="light" src="{{ asset('public/assets/img/logo-white.svg') }}" alt="img">
            </a>
            <a href="#" class="sidebar-toggle">
                <img class="svg" src="{{ asset('public/assets/img/svg/align-center-alt.svg') }}" alt="img"></a>
        </div>

    </div>
    <div class="navbar-right">
        <ul class="navbar-right__menu">
            <li class="nav-search">
                <a href="#" class="search-toggle">
                    <i class="uil uil-search"></i>
                    <i class="uil uil-times"></i>
                </a>
                <form action="/" class="search-form-topMenu">
                    <span class="search-icon uil uil-search"></span>
                    <input class="form-control me-sm-2 box-shadow-none" type="search" placeholder="Search..."
                        aria-label="Search">
                </form>
            </li>
            <li class="nav-message">
                <div class="dropdown-custom">
                    <a href="{{ route('instructor.conversation.index', app()->getLocale()) }}"
                        class="nav-item-toggle icon-active">
                        <img class="svg" src="{{ asset('public/assets/img/svg/message.svg') }}" alt="img">
                    </a>

                </div>
            </li>

            <li class="nav-author">
                <div class="dropdown-custom">
                    <a href="javascript:;" class="nav-item-toggle"><img src="{{ Storage::url(Auth::user()->image) }}"
                            onerror="this.src='{{ asset('public/assets/img/author-nav.jpg') }}'"
                            alt="{{ Auth::user()->name }}" class="rounded-circle">
                        @if (Auth::check())
                            <span class="nav-item__title">{{ Auth::user()->name }}<i
                                    class="las la-angle-down nav-item__arrow"></i></span>
                        @endif
                    </a>
                    <div class="dropdown-wrapper">
                        <div class="d-flex align-items-center gap-3" style="padding: 9px 25px;">
                            <div class="author-img ">
                                <img src="{{ Storage::url(Auth::user()->image) }}"
                                    onerror="this.src='{{ asset('public/assets/img/author-nav.jpg') }}'"
                                    alt="{{ Auth::user()->name }}" class="rounded-circle">
                            </div>
                            <div>
                                @if (Auth::check())
                                    <h6 class="text-capitalize">{{ Auth::user()->name }}</h6>
                                @else
                                    <span>User Name</span>
                                @endif
                            </div>
                        </div>
                        <div class="nav-author__options">
                            <ul>
                                <li style="border-top: 1px solid #E4EBEF;">
                                    <a href="{{ route('instructor.profile_setup', app()->getLocale()) }}"
                                        class="d-flex align-items-center gap-1">
                                        <span class="nav-icon nav  material-icons">manage_accounts</span> Profile</a>
                                </li>
                                <li style="border-top: 1px solid #E4EBEF;">
                                    <a href="{{ route('instructor.profile_setup', app()->getLocale()) }}"
                                        class="d-flex align-items-center gap-1">
                                        <span class="nav-icon nav  material-icons">settings</span>
                                        Settings</a>
                                </li>
                                <li style="border-top: 1px solid #E4EBEF;"
                                    onclick="event.preventDefault();document.getElementById('logout').submit();">
                                    <a class="d-flex align-items-center gap-1">
                                        <span class="nav-icon nav  material-icons">logout</span>Sign Out</a>
                                    <form style="display:none;" id="logout"
                                        action="{{ route('instructor.logout') }}" method="POST">
                                        @csrf
                                        @method('post')
                                    </form>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
        <div class="navbar-right__mobileAction d-md-none">
            <a href="#" class="btn-search">
                <img src="{{ asset('public/assets/img/svg/search.svg') }}" alt="search" class="svg feather-search">
                <img src="{{ asset('public/assets/img/svg/x.svg') }}" alt="x" class="svg feather-x">
            </a>
            <a href="#" class="btn-author-action">
                <img src="{{ asset('public/assets/img/svg/more-vertical.svg') }}" alt="more-vertical"
                    class="svg"></a>
        </div>
    </div>
</nav>
