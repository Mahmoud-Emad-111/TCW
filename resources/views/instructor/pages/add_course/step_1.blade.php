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
        <div class="px-20 border checkout wizard9 global-shadow pt-sm-50 py-30 mb-30 w-100">
            <div class="row justify-content-center">
                <div class="row justify-content-between">
                    <div class="col-lg-3">
                        <div class="checkout-progress-indicator border-color radius-md">
                        <div class="checkout-progress2">
                                <h5 class="mb-15">{{ trans('course-intro') }}</h5>
                                <div class="step current" id="1">
                                    <span></span>
                                    <span>{{ trans('what-will-learn') }}</span>
                                </div>
                                <div class="step mb-50" id="2">
                                    <span></span>
                                    <a
                                        href="{{ isset($course->learning_topic) ? route('instructor.course.add_course.two', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                        {{ trans('course-requirements') }}
                                    </a>

                                </div>
                                <h5 class="mb-15">{{ trans('create-course-content') }}</h5>

                                <div class="step" id="3">
                                    <span></span>
                                    <a
                                        href="{{ isset($course->learning_topic) ? route('instructor.course.add_course.three', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                        {{ trans('course-information') }}
                                    </a>
                                </div>
                                <div class="step" id="4">
                                    <span></span>
                                    <a
                                        href="{{ isset($course->learning_topic) ? route('instructor.course.add_course.four', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                        {{ trans('course-curriculum') }}
                                    </a>
                                </div>
                                <div class="step" id="5">
                                    <span></span>
                                    <a
                                        href="{{ isset($course->learning_topic) ? route('instructor.course.add_course.five', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                        {{ trans('course-pricing') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="pt-2 pb-0 card checkout-shipping-form px-30 border-color mt-lg-0 radius-md mt-30 ">
                            <div class="px-0 pb-1 card-header border-bottom-0 align-content-start pb-sm-0">
                                <h4 class="fw-500">{{ trans('student-what-will-learn') }}</h4>
                            </div>
                            <div class="px-0 pt-0 pb-0 card-body">
                                <div class="edit-profile__body">
                                    <form action="{{ $next_page_url }}" method="POST" id="course-form">
                                        @csrf
                                        <div class="form-group">
                                            <label for="name1">{{ trans('what-student-will-learn') }}</label>
                                            <div class="u-tagsinput">
                                                <input type="text" id="name1" name="learning_topic"
                                                    placeholder="Ex: Student will learn how to code" required
                                                    value="{{ isset($course->learning_topic) ? $course->learning_topic : '' }}"
                                                    data-role="tagsinput">
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="pt-40 d-flex justify-content-md-end justify-content-center">
                            <button onclick="document.getElementById('course-form').submit();"
                                class="text-white btn btn-primary btn-default btn-squared text-capitalize">Save
                                & Next<i class="ml-10 me-0 las la-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script src="{{ asset('public/assets/js/bootstrap-tagsinput.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('input').on('beforeItemAdd', function(event) {
                console.log(event.item);
                event.item = event.item.trim().replace(/\s/g, '-');
                console.log(event.item);

                // event.item: contains the item
                // event.cancel: set to true to prevent the item getting added
            });
        });
    </script>
@endpush
