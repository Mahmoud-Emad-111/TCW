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
                                <a href="{{ isset($course->title) ? route('instructor.course.add_course', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                    {{ trans('what-will-learn') }}
                                </a>
                            </div>
                            <div class="step completed mb-50" id="2">
                                <span class="las la-check"></span>
                                <a href="{{ isset($course->title) ? route('instructor.course.add_course.two', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                    {{ trans('course-requirements') }}
                                </a>
                            </div>
                            <h5 class="mb-15">{{ trans('create-course-content') }}</h5>

                            <div class="step current" id="3">
                                <span></span>
                                <span>{{ trans('course-information') }}</span>
                            </div>
                            <div class="step" id="4">
                                <span></span>
                                <a href="{{ isset($course->title) ? route('instructor.course.add_course.four', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                    {{ trans('course-curriculum') }}
                                </a>
                            </div>
                            <div class="step" id="5">
                                <span></span>
                                <a href="{{ isset($course->title) ? route('instructor.course.add_course.five', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                    {{ trans('course-pricing') }}
                                </a>
                            </div>
                        </div>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="pb-20 mt-0 shadow-none card checkout-shipping-form px-30 pt-15 border-color">
                            <div class="px-0 pb-1 card-header border-bottom-0 pb-sm-0">
                                <h5 class="fw-500">{{ trans('course-information') }}</h5>
                            </div>
                            <div class="p-0 card-body">
                                <div class="edit-profile__body">
                                    <form action="{{ $next_page_url }}" method="POST" id="course-form">
                                        @csrf
                                        <div class="form-group">
                                            <label for="name1">{{ trans('course-title') }}</label>
                                            <input type="text" class="mb-20 form-control" id="name1" name="title"
                                                value="{{ isset($course->title) ? $course->title : '' }}"
                                                placeholder="Enter Course Title">

                                            <label for="sub-title">{{ trans('course-sub-title') }}</label>
                                            <input type="text" class="mb-20 form-control" id="sub-title" name="sub_title"
                                                value="{{ isset($course->sub_title) ? $course->sub_title : '' }}"
                                                placeholder="Enter Course Subtitle">

                                            <label for="category-member">{{ trans('select-category') }}</label>
                                            <div class="mb-20 form-group">
                                                <div class="category-member">
                                                    <select class="js-example-basic-single js-states form-control"
                                                        id="category-member" name="category_id"
                                                        onchange="getSubCategories('{{ url('/') . '/' . app()->getLocale() . '/instructor' . '/course/get-sub-categories/' }}'+this.value,'sub-category-member', '{{ $course->sub_category_id }}')">
                                                        <option value="" {{ !$course->category_id ? 'selected' : ''  }}>Select Category</option>
                                                        
                                                        @foreach (\App\Models\Category::where('position', '1')->get(['id', 'category_name']) as $category)
                                                            <option value="{{ $category->id }}"
                                                                {{ isset($course->category_id) && $course->category_id == $category->id ? 'selected' : '' }}>
                                                                {{ $category->category_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <label
                                                for="sub-category-member">{{ trans('select-sub-category') }}</label>
                                            <div class="mb-20 form-group">
                                                <div class="category-member" id="sub-category-parent">
                                                    <select class="js-example-basic-single js-states form-control"
                                                        id="sub-category-member" name="sub_category_id">
                                                        {{-- @if (isset($course->category_id))
                                                            @foreach (\App\Models\Category::where('position', '2')->where('parent_id', $course->category_id)->get(['id', 'category_name']) as $category)
                                                                <option value="{{ $category->id }}"
                                                                    {{ $course->sub_category_id == $category->id ? 'selected' : '' }}>
                                                                    {{ $category->category_name }}</option>
                                                            @endforeach                                                            
                                                        @endif --}}
                                                    </select>
                                                </div>
                                            </div>

                                            <label for="name1">{{ trans('select-instructor') }}</label>
                                            <div class="mb-20 form-group">
                                                <div class="category-member">
                                                    <select class="js-example-basic-single js-states form-control"
                                                        id="category-member" name="instructor_id">
                                                        @foreach (\App\Models\Instructor::active()->get(['id', 'name']) as $instructor)
                                                            <option value="{{ $instructor->id }}"
                                                                {{ isset($course->instructor_id) && $course->instructor_id == $instructor->id ? 'selected' : '' }}>
                                                                {{ $instructor->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <label for="description">{{ trans('course-description') }}</label>
                                            <input type="text" class="form-control" id="description" name="description"
                                                value="{{ isset($course->description) ? $course->description : '' }}"
                                                placeholder="Enter Course Description">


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
                                class="m-1 text-white btn btn-primary btn-default btn-squared text-capitalize">Save
                                & Next<i class="ms-10 me-0 las la-arrow-right"></i></button>
                        </div>
                    </div><!-- ends: col -->
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    $(document).ready(function() {
        // Check if a category is initially selected
        var selectedCategoryId = $("#category-member").val();
        var selectedSubCategoryId = "{{ $course->sub_category_id ?? '' }}"; // Include the $course->sub_category_id here
        if (selectedCategoryId) {
            // Fetch and display the associated sub-categories
            getSubCategories('{{ url('/') . '/' . app()->getLocale() . '/instructor/course/get-sub-categories/' }}' + selectedCategoryId, 'sub-category-member', selectedSubCategoryId); // Pass initialSubCategoryId as the third parameter
        }
    });
</script>
@endpush
