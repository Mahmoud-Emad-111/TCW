@extends('layout.instructor')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">

                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('enroll-list') }}</h4>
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
                                <div class="d-flex align-items-center gap-2">
                                    <p>Id:</p>
                                    <select class="form-select" aria-label="Default select example">
                                        <option selected>All</option>
                                        <option value="1">Latest</option>
                                        <option value="2">A-Z</option>
                                        <option value="3">Z-A</option>
                                    </select>
                                </div>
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
                                    $search_text = request()->get('search_text');
                                    // dd($status, $is_featured);
                                @endphp
                                <!-- End: .project-search -->
                                <div class="d-flex align-items-center gap-2">
                                    <p>Status:</p>
                                    <select onchange="location = this.value;" class="form-select"
                                        aria-label="Default select example">
                                        <option value="?" {{ $status == null ? 'selected' : '' }}>All
                                        </option>
                                        <option value="?status=0" {{ $status !== null && $status == 0 ? 'selected' : '' }}>
                                            Pending</option>
                                        <option value="?status=1" {{ $status !== null && $status == 1 ? 'selected' : '' }}>
                                            Approved</option>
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
                    <div class="tab-content" id="ap-tabContent">
                        <div class="tab-pane fade show active" id="ap-overview" role="tabpanel"
                            aria-labelledby="ap-overview-tab">
                            <!-- Start Table Responsive -->
                            <div class="table-responsive">
                                <table class="table mb-0 border-0 table-hover table-borderless">
                                    <thead style="background-color: rgba(116, 85, 247, .15)">
                                        <tr class="userDatatable-header">
                                            <th>
                                                <div class="d-flex align-items-center">

                                                    <div class="bd-example-indeterminate">
                                                        <div class="checkbox-theme-default custom-checkbox check-all">
                                                            <label for="check-23e">
                                                                <span class="checkbox-text">
                                                                    Enroll ID

                                                                </span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                </div>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">Student Name</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">Amount</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">Status</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">Date</span>
                                            </th>

                                            <th>
                                                <span class="userDatatable-title float-end">Actions</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($enrollments as $enrollment)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">

                                                        <div class="orderDatatable-title">
                                                            <p class="mb-0 d-block">
                                                                {{ $enrollment->id }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="orderDatatable-title">
                                                        {{ $enrollment->student?->name }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="orderDatatable-title">
                                                        ${{ $enrollment->amount }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="orderDatatable-status d-inline-block">
                                                        <span
                                                            class="order-bg-opacity-success text-success rounded-pill active">{{ $enrollment->status }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="orderDatatable-title float-start">
                                                        {{ $enrollment->created_at->format('F d, Y') }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <ul class="flex-wrap mb-0 orderDatatable_actions d-flex float-end">
                                                        <li>
                                                            <a href="{{ route('instructor.enroll.enroll_details', ['language' => app()->getLocale(), 'enrollment' => $enrollment->id]) }}"
                                                                class="view">
                                                                <i class="uil uil-eye"></i>
                                                            </a>
                                                        </li>
                                                        {{-- <li>
                                                            <a href="#" class="edit">
                                                                <i class="uil uil-edit"></i>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="#" class="remove">
                                                                <i class="uil uil-trash-alt"></i>
                                                            </a>
                                                        </li> --}}
                                                    </ul>
                                                </td>
                                            </tr>
                                        @endforeach
                                        <!-- End: tr -->
                                    </tbody>
                                </table>
                            </div>
                            <!-- Table Responsive End -->
                        </div>
                        <div class="tab-pane fade" id="timeline" role="tabpanel" aria-labelledby="timeline-tab">
                            <!-- Start Table Responsive -->
                            <div class="table-responsive">
                                <table class="table mb-0 border-0 table-hover table-borderless">
                                    <thead>
                                        <tr class="userDatatable-header">
                                            <th>
                                                <div class="d-flex align-items-center">

                                                    <div class="bd-example-indeterminate">
                                                        <div class="checkbox-theme-default custom-checkbox check-all">
                                                            <input class="checkbox" type="checkbox" id="check-23u">
                                                            <label for="check-23u">
                                                                <span class="checkbox-text ms-3">
                                                                    order id

                                                                </span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                </div>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">Customers</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">Status</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">Amount</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title float-end">Date</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title float-end">Actions</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="me-3 d-flex align-items-center">
                                                        <div class="checkbox-group-wrapper">
                                                            <div class="checkbox-group d-flex">
                                                                <div
                                                                    class="checkbox-theme-default custom-checkbox checkbox-group__single d-flex">
                                                                    <input class="checkbox" type="checkbox"
                                                                        id="check-grp-16">
                                                                    <label for="check-grp-16"></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="orderDatatable-title">
                                                        <p class="mb-0 d-block">
                                                            1
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="orderDatatable-title">
                                                    Kellie Marquot
                                                </div>
                                            </td>
                                            <td>
                                                <div class="orderDatatable-status d-inline-block">
                                                    <span
                                                        class="order-bg-opacity-success text-success rounded-pill active">shiped</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="orderDatatable-title">
                                                    $424
                                                </div>
                                            </td>
                                            <td>
                                                <div class="orderDatatable-title float-end">
                                                    January 01, 2020
                                                </div>
                                            </td>

                                            <td>
                                                <ul class="flex-wrap mb-0 orderDatatable_actions d-flex float-end">
                                                    <li>
                                                        <a href="#" class="view">
                                                            <i class="uil uil-eye"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="edit">
                                                            <i class="uil uil-edit"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="remove">
                                                            <i class="uil uil-trash-alt"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <!-- End: tr -->



                                    </tbody>
                                </table>
                            </div>
                            <!-- Table Responsive End -->
                        </div>

                    </div>
                    <div class="d-flex justify-content-md-end justify-content-center mt-15 pt-25 border-top">
                        {{ $enrollments->links() }}
                    </div>
                </div><!-- End: .userDatatable -->
            </div><!-- End: .col -->
        </div>
    </div>
@endsection
