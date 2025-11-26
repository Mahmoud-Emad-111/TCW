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
                                <div class="step completed" id="1">
                                    <span class="las la-check"></span>
                                    <a
                                        href="{{ isset($course->price) ? route('instructor.course.add_course', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                        {{ trans('what-will-learn') }}
                                    </a>
                                </div>
                                <div class="step completed mb-50" id="2">
                                    <span class="las la-check"></span>
                                    <a
                                        href="{{ isset($course->price) ? route('instructor.course.add_course.two', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                        {{ trans('course-requirements') }}
                                    </a>
                                </div>
                                <h5 class="mb-15">{{ trans('create-course-content') }}</h5>

                                <div class="step completed" id="3">
                                    <span class="las la-check"></span>
                                    <a
                                        href="{{ isset($course->price) ? route('instructor.course.add_course.three', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                        {{ trans('course-information') }}
                                    </a>
                                </div>
                                <div class="step completed" id="4">
                                    <span class="las la-check"></span>
                                    <a
                                        href="{{ isset($course->price) ? route('instructor.course.add_course.four', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                        {{ trans('course-curriculum') }}
                                    </a>
                                </div>
                                <div class="step current" id="5">
                                    <span></span>
                                    <span>
                                        {{ trans('course-pricing') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="pt-2 pb-0 card checkout-shipping-form px-30 border-color mt-lg-0 radius-md mt-30 ">
                            <div class="px-0 pb-1 card-header border-bottom-0 align-content-start pb-sm-0">
                                <h4 class="fw-500">{{ trans('course-pricing') }}</h4>
                            </div>
                            <div class="px-0 pt-0 pb-0 card-body">
                                <div class="edit-profile__body">
                                    <form action="{{ $next_page_url }}" method="POST" id="course-form">
                                        @csrf
                                        <div class="mb-20 row form-group">
                                            {{-- <div class="col-lg-4">
                                                <label for="category-member">{{ trans('select-currency') }}</label>
                                                <div>
                                                    <select class="js-example-basic-single js-states form-control"
                                                        id="category-member">
                                                        <option value="JAN">USD</option>
                                                        <option value="FBR">BDT</option>
                                                    </select>
                                                </div>
                                            </div> --}}

                                            <div class="col-lg-4">
                                                <label for="price">{{ trans('course-pricing') }}</label>
                                                <div class="category-member">
                                                    <input type="number"
                                                        class="js-example-basic-single js-states form-control"
                                                        name="price" id="price" min="0" step=".001"
                                                        value="{{ $course->price }}">
                                                </div>
                                            </div>
                                        </div>



                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="flex-wrap pt-40 button-group d-flex justify-content-end">
                        <a href="{{ $prev_page_url }}"
                                class="m-1 btn btn-primary opacity-75 btn-default btn-squared fw-400 text-capitalize"><i
                                    class="las la-arrow-left me-10"></i>Previous</a>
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
