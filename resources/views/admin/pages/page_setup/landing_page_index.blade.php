@extends('layout.app')
@section('content')
    <div class="container-fluid">

        <div class="configurations my-50">
            <div class="configuration">
                <div class="configuration-header pt-0">
                    <h1 class="configtitle">{{ trans('landing-page') }}</h1>
                </div>

                <div class="configuration-body">
                    <ul class="configurationlist">
                        <li class="configurationlist-item">
                            <a href="{{ route('landing_page_settings.topsection.idx', ['language' => app()->getLocale()]) }}"
                                class="configurationlist-link">
                                <span class="linkicon">
                                    <img src="{{ asset('public/assets/img/landingpage/top-section.png') }}" alt="bell-icon"
                                        class="img-fluid" />
                                </span>

                                <span class="linktext">{{ trans('top-section') }}</span>
                            </a>
                        </li>

                        <li class="configurationlist-item">
                            <a href="{{ route('landing_page_settings.gethelp.idx', ['language' => app()->getLocale()]) }}"
                                class="configurationlist-link">
                                <span class="linkicon">
                                    <img src="{{ asset('public/assets/img/landingpage/get-help.png') }}"
                                        alt="adaptation-icon" class="img-fluid" />
                                </span>

                                <span class="linktext">{{ trans('get-help-and-support') }}</span>
                            </a>
                        </li>

                        <li class="configurationlist-item">
                            <a href="{{ route('landing_page_settings.course_quality.idx', ['language' => app()->getLocale()]) }}"
                                class="configurationlist-link">
                                <span class="linkicon">
                                    <img src="{{ asset('public/assets/img/landingpage/course.png') }}" alt="appconfig-icon"
                                        class="img-fluid" />
                                </span>

                                <span class="linktext">{{ trans('course-quality-section') }}</span>
                            </a>
                        </li>

                        <li class="configurationlist-item">
                            <a href="{{ route('landing_page_settings.best_instructor.idx', ['language' => app()->getLocale()]) }}"
                                class="configurationlist-link">
                                <span class="linkicon">
                                    <img src="{{ asset('public/assets/img/landingpage/instructors.png') }}"
                                        alt="payment-gateway-icon" class="img-fluid" />
                                </span>

                                <span class="linktext">{{ trans('instructors-section') }}</span>
                            </a>
                        </li>

                        <li class="configurationlist-item">
                            <a href="{{ route('landing_page_settings.register.idx', ['language' => app()->getLocale()]) }}"
                                class="configurationlist-link">
                                <span class="linkicon">
                                    <img src="{{ asset('public/assets/img/landingpage/register.png') }}"
                                        alt="payment-gateway-icon" class="img-fluid" />
                                </span>

                                <span class="linktext">{{ trans('register-instructors-section') }}</span>
                            </a>
                        </li>

                        <li class="configurationlist-item">
                            <a href="{{ route('landing_page_settings.happy_student.idx', ['language' => app()->getLocale()]) }}"
                                class="configurationlist-link">
                                <span class="linkicon">
                                    <img src="{{ asset('public/assets/img/landingpage/happy.png') }}"
                                        alt="payment-gateway-icon" class="img-fluid" />
                                </span>

                                <span class="linktext">{{ trans('happy-students-section') }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
@endsection
