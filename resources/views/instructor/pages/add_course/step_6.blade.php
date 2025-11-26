@section('title', $title)
@section('description', $description)
@extends('layout.instructor')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">
                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('add-new-course') }}</h4>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="px-20 border checkout wizard9 global-shadow px-sm-50 pt-sm-50 py-30 mb-30 w-100">
            <div class="row justify-content-center">
                <div class="row justify-content-between">
                    <div class="col-lg-3">
                        <div class="checkout-progress-indicator border-color radius-md">
                        <div class="checkout-progress2">
                                <h5 class="mb-15">{{ trans('course-intro') }}</h5>
                                <div class="step completed" id="1">
                                    <span class="las la-check"></span>
                                    <a
                                        href="{{ route('instructor.course.add_course', ['language' => app()->getLocale(), 'course' => $course_id]) }}">
                                        {{ trans('what-will-learn') }}
                                    </a>
                                </div>
                                <div class="step completed mb-50" id="2">
                                    <span class="las la-check"></span>
                                    <a
                                        href="{{ route('instructor.course.add_course.two', ['language' => app()->getLocale(), 'course' => $course_id]) }}">
                                        {{ trans('course-requirements') }}
                                    </a>
                                </div>
                                <h5 class="mb-15">{{ trans('create-course-content') }}</h5>

                                <div class="step completed" id="3">
                                    <span class="las la-check"></span>
                                    <a
                                        href="{{ route('instructor.course.add_course.three', ['language' => app()->getLocale(), 'course' => $course_id]) }}">
                                        {{ trans('course-information') }}
                                    </a>
                                </div>
                                <div class="step completed" id="4">
                                    <span class="las la-check"></span>
                                    <a
                                        href="{{ route('instructor.course.add_course.four', ['language' => app()->getLocale(), 'course' => $course_id]) }}">
                                        {{ trans('course-curriculum') }}
                                    </a>
                                </div>
                                <div class="step completed" id="5">
                                <span class="las la-check"></span>
                                    <a
                                        href="{{ route('instructor.course.add_course.five', ['language' => app()->getLocale(), 'course' => $course_id]) }}">
                                        {{ trans('course-pricing') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="pb-20 mt-0 shadow-none card checkout-shipping-form px-30 pt-15 border-color">
                            <div class="px-0 pb-1 card-header border-bottom-0 pb-sm-0">
                                <h5 class="fw-500">{{ trans('course-messages') }}</h5>
                            </div>
                            <div class="p-0 card-body">
                                <div class="edit-profile__body">
                                    <form action="{{ $next_page_url }}" method="POST" id="course-form">
                                        @csrf
                                        <div class="form-group">
                                            <label for="name1">{{ trans('welcome-message') }}</label>
                                            <input type="text" class="mb-20 form-control" id="name1" name="greetings"
                                                placeholder="Enter Your Welcome Message" value="{{ $course->greetings }}">


                                            <label for="name1">{{ trans('congratulations-message') }}</label>
                                            <input type="text" class="mb-20 form-control" id="name1"
                                                name="congratulation_message"
                                                placeholder="Enter Your Congratulations Message"
                                                value="{{ $course->congratulation_message }}">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div><!-- ends: .card -->
                        <div class="flex-wrap pt-40 button-group d-flex justify-content-end">
                            <a href="{{ $prev_page_url }}"
                                class="m-1 btn btn-primary opacity-75 btn-default btn-squared fw-400 text-capitalize"><i
                                    class="las la-arrow-left me-10"></i>Previous</a>
                            <button onclick="document.getElementById('course-form').submit();"
                                class="m-1 text-white btn btn-primary btn-default btn-squared text-capitalize">Submit</i></button>
                        </div>
                    </div><!-- ends: col -->
                </div>
            </div>
        </div>
    </div>
@endsection
