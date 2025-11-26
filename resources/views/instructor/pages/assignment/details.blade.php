@section('title', $title)
@section('description', $description)
@extends('layout.instructor')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">

                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('assignment-details') }}</h4>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="px-20 card global-shadow py-30 px-sm-30 radius-xl w-100 mb-30">

                    <div class="row justify-content-between">
                        <div class="col-sm-6">
                            <div class="text-muted">
                                <p class="mb-1"><strong>{{ trans('assignment-title') }}:</strong>
                                    {{ $assignment->assignment_title }}</p>
                                <p class="mb-1"> <strong>{{ trans('course-title') }}:</strong>
                                    {{ $assignment->course?->title }}</p>
                                <p> <strong>{{ trans('section-title') }}:</strong> {{ $assignment->section?->topic }}</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-right">
                                <strong>{{ trans('created-date') }}:</strong>
                                {{ $assignment->created_at->format('d F Y') }}
                            </p>
                        </div>
                    </div>
                    <!-- end row -->
                </div>
            </div><!-- End: .col -->
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="px-20 userDatatable orderDatatable global-shadow py-30 px-sm-30 radius-xl w-100 mb-30">
                    <div class="flex-wrap project-top-wrapper d-flex justify-content-between mb-25 mt-n10">
                        <div class="flex-wrap d-flex align-items-center justify-content-center">
                            <div class="mt-10 project-search order-search global-shadow">
                                <form action="/" class="order-search__form">
                                    <img src="{{ asset('public/assets/img/svg/search.svg') }}" alt="search" class="svg">
                                    <input class="border-0 form-control me-sm-2 box-shadow-none" type="search"
                                        placeholder="Filter by keyword" aria-label="Search">
                                </form>
                            </div><!-- End: .project-search -->
                            <div class="project-category d-flex align-items-center ms-md-30 mt-xxl-10 mt-15">
                                <p class="mb-10 fs-14 color-gray text-capitalize mb-md-0 me-10">Status :</p>
                                <div class="project-tap order-project-tap global-shadow">
                                    <ul class="px-1 nav" id="ap-tab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="ap-overview-tab" data-bs-toggle="pill"
                                                href="#ap-overview" role="tab" aria-selected="true">All</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="timeline-tab" data-bs-toggle="pill" href="#timeline"
                                                role="tab" aria-selected="false">Completed</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="draft-tab" data-bs-toggle="pill" href="#draft"
                                                role="tab" aria-selected="false">Canceled</a>
                                        </li>
                                    </ul>
                                </div>
                            </div><!-- End: .project-category -->
                        </div><!-- End: .d-flex -->

                    </div><!-- End: .project-top-wrapper -->
                    <div class="tab-content" id="ap-tabContent">
                        <div class="tab-pane fade show active" id="ap-overview" role="tabpanel"
                            aria-labelledby="ap-overview-tab">
                            <!-- Start Table Responsive -->
                            <div class="table-responsive">
                                <table class="table mb-0 border-0 table-hover table-borderless">
                                    <thead>
                                        <tr class="userDatatable-header">
                                            <th>
                                                <div class="d-flex align-items-center">

                                                    <div class="bd-example-indeterminate">
                                                        <div class="checkbox-theme-default custom-checkbox check-all">
                                                            <label for="check-23e">
                                                                <span class="checkbox-text">
                                                                    {{ trans('sl') }}
                                                                </span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                </div>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('student') }}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('submitted_at') }}</span>
                                            </th>

                                            <th>
                                                <span class="userDatatable-title">{{ trans('status') }}</span>
                                            </th>

                                            <th>
                                                <span class="userDatatable-title float-end">{{ trans('actions') }}</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($students->items() as $student)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">

                                                        <div class="orderDatatable-title">
                                                            <p class="mb-0 d-block">
                                                                {{ $students->firstItem() + $loop->index }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="orderDatatable-title">
                                                        {{ $student->first_name + $student->last_name }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="orderDatatable-title float-start">
                                                        {{ $student->created_at->format('F d, Y') }}
                                                    </div>
                                                </td>

                                                <td role="button">
                                                    <div class="orderDatatable-status d-inline-block">
                                                        <select class="form-control"
                                                            onchange="location.href='{{ url('/instructor/' . app()->getLocale() . "/course/assignment/{$assignment->id}/{$student->id}") }}/'+this.value">
                                                            <option value="pending"
                                                                {{ $student->pivot->status == 'pending' ? 'selected' : '' }}>
                                                                {{ trans('pending') }}</option>
                                                            <option value="submitted"
                                                                {{ $student->pivot->status == 'submitted' ? 'selected' : '' }}>
                                                                {{ trans('submitted') }}</option>
                                                            <option value="approved"
                                                                {{ $student->pivot->status == 'approved' ? 'selected' : '' }}>
                                                                {{ trans('approved') }}</option>
                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <a href="{{ route('instructor.file-manager.download', ['path' => base64_encode($student->pivot->submission_file)]) }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer">{{ trans('download') }}</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                        <!-- End: tr -->
                                    </tbody>
                                </table>
                            </div>
                            <!-- Table Responsive End -->
                        </div>
                    </div>
                    <div class="d-flex justify-content-md-end justify-content-center mt-15 pt-25 border-top">
                        {{ $students->links() }}
                    </div>
                </div><!-- End: .userDatatable -->
            </div><!-- End: .col -->
        </div>
    </div>
@endsection
