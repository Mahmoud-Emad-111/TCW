
@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">

                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title !text-red-800">{{ trans('course-list') }}</h4>
                        <a href="{{ route('course.add_course', app()->getLocale()) }}"
                            class="flex-wrap breadcrumb-action justify-content-center">
                            <button type="button" class="btn btn-sm btn-primary me-0 radius-md">
                                <i class="la la-plus"></i> {{ trans('add-new-course') }}</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="px-20 userDatatable orderDatatable global-shadow py-30 px-sm-30 radius-xl w-100 mb-30">
                    <div class="flex-wrap project-top-wrapper d-flex justify-content-between mb-25 mt-n10">
                        <div class="flex-wrap d-flex align-items-center justify-content-center">
                            <div class="mt-10 project-search order-search global-shadow d-flex align-items-center gap-5">
                                {{-- <div class="d-flex align-items-center gap-2">
                                    <p>{{ trans('id') }}:</p>
                                    <select class="form-select" aria-label="Default select example">
                                        <option selected>{{ trans('all') }}</option>
                                        <option value="1">{{ trans('latest') }}</option>
                                        <option value="2">{{ trans('a-z') }}</option>
                                        <option value="3">{{ trans('z-a') }}</option>
                                    </select>
                                </div> --}}
                                {{-- <form id="sort_courses" action="" method="GET">

                                    <div class="order-search__form">
                                        <img src="{{ asset('public/assets/img/svg/search.svg') }}" alt="search" class="svg">
                                        <input class="border-0 form-control me-sm-2 box-shadow-none" type="search"
                                            placeholder="Filter by keyword" aria-label="Search">

                                    </div>
                                    <div class="sorting m-2">
                                        <select class="form-control form-control-sm " name="type" id="type"
                                            onchange="sort_courses()">
                                            <option value="">Status</option>
                                            <option value="1" @if ($sort_type == 1) selected @endif>
                                                Featured
                                            </option>
                                            <option value="0" @if ($sort_type == '0') selected @endif>
                                                Not Featured
                                            </option>
                                        </select>
                                    </div>
                                    <form> --}}
                                @php
                                    $status = request()->get('status');
                                    $is_featured = request()->get('is_featured');
                                    $search_text = request()->get('search_text');
                                    // dd($status, $is_featured);
                                @endphp
                                <!-- End: .project-search -->
                                <div class="d-flex align-items-center gap-2">
                                    <p>{{ trans('status') }}:</p>
                                    <select onchange="location = this.value;" class="form-select"
                                        aria-label="Default select example">
                                        <option value="?"
                                            {{ $is_featured == null && $status == null ? 'selected' : '' }}>
                                            {{ trans('all') }}
                                        </option>
                                        <option value="?is_featured=1" {{ $is_featured == 1 ? 'selected' : '' }}>
                                            {{ trans('featured') }}</option>
                                        <option value="?status=0"
                                            {{ $status !== null && $status == 0 && $is_featured == null ? 'selected' : '' }}>
                                            {{ trans('pending') }}</option>
                                        <option value="?status=1"
                                            {{ $status !== null && $status == 1 && $is_featured == null ? 'selected' : '' }}>
                                            {{ trans('approved') }}</option>
                                    </select>
                                </div>
                            </div>

                        </div><!-- End: .d-flex -->
                        <div class="content-center mt-10 d-flex align-items-center gap-4">
                            <form id="sort_courses" method="GET">
                                {{-- <input type="hidden" name="is_featured" value="{{ $is_featured }}"> --}}
                                {{-- <input type="hidden" name="status" value="{{ $status }}"> --}}
                                <div class="order-search__form">
                                    <img src="{{ asset('public/assets/img/svg/search.svg') }}" alt="search"
                                        class="svg">
                                    <input value="{{ $search_text }}" name="search_text"
                                        class="border-0 form-control me-sm-2 box-shadow-none" type="search"
                                        placeholder="Search" aria-label="Search" value="{{ $search_text }}">

                                </div>
                            </form>
                        </div><!-- End: .content-center -->
                    </div><!-- End: .project-top-wrapper -->
                    @include('admin.components.course.list', ['courses' => $courses])
                </div><!-- End: .userDatatable -->
            </div><!-- End: .col -->
        </div>
    </div>
@endsection

@push('script')
    <script>
        // function sort_courses(el) {
        //     $('#sort_courses').submit();
        // }
    </script>
@endpush
