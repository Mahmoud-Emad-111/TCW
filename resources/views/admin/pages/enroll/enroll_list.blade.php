@section('title', $title)
@section('description', $description)
@extends('layout.app')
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
                                {{-- <div class="d-flex align-items-center gap-2">
                                    <p>Id:</p>
                                    <select class="form-select" aria-label="Default select example">
                                        <option selected>{{ trans('all') }}</option>
                                        <option value="1">{{ trans('latest') }}</option>
                                        <option value="2">{{ trans('a-z') }}</option>
                                        <option value="3">{{ trans('z-a') }}</option>
                                    </select>
                                </div> --}}


                                @php
                                    $status = request()->get('status');
                                    $search_text = request()->get('search_text');
                                    // dd($status, $is_featured);
                                @endphp
                                <!-- End: .project-search -->
                                <div class="d-flex align-items-center gap-2">
                                    <p>{{ trans('.status') }}:</p>
                                    <select onchange="location = this.value;" class="form-select"
                                        aria-label="Default select example">
                                        <option value="?" {{ $status == null ? 'selected' : '' }}>{{ trans('all') }}
                                        </option>
                                        <option value="?status=paid"
                                            {{ $status !== null && $status == 'paid' ? 'selected' : '' }}>
                                            {{ trans('paid') }}</option>
                                        <option value="?status=unpaid"
                                            {{ $status !== null && $status == 'unpaid' ? 'selected' : '' }}>
                                            {{ trans('.unpaid') }}</option>
                                    </select>
                                </div>
                            </div>





                            <!-- End: .project-category -->
                        </div><!-- End: .d-flex -->
                        <div class="content-center mt-10 d-flex align-items-center gap-4">
                            <form id="sort_courses" action="" method="GET">

                                <div class="order-search__form">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="svg replaced-svg">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                    <input value="{{ $search_text }}" name="search_text"
                                        class="border-0 form-control me-sm-2 box-shadow-none" type="search"
                                        placeholder="Search" aria-label="Search">

                                </div>
                            </form>
                        </div><!-- End: .content-center -->
                    </div>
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
                                                                    {{ trans('enroll_id') }}

                                                                </span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                </div>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('student_name') }}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('amount') }}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('payment_status') }}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('date') }}</span>
                                            </th>

                                            <th class="text-center">
                                                <span class="userDatatable-title">{{ trans('actions') }}</span>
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
                                                            class="order-bg-opacity-success text-success rounded-pill active">{{ $enrollment->payment_status }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="orderDatatable-title float-start">
                                                        {{ $enrollment->created_at->format('F d, Y') }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <ul class="flex-wrap mb-0 orderDatatable_actions d-flex justify-content-center">
                                                        <li>
                                                            <a href="{{ route('enroll.enroll_details', ['language' => app()->getLocale(), 'enrollment' => $enrollment->id]) }}"
                                                                class="view">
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
                                        @endforeach
                                        <!-- End: tr -->
                                    </tbody>
                                </table>
                            </div>
                            <!-- Table Responsive End -->
                        </div>
                    </div>
                    <div class="d-flex justify-content-md-end justify-content-center mt-15 pt-25 border-top">

                        <nav class="dm-page ">
                            <ul class="dm-pagination d-flex">
                                <li class="dm-pagination__item">
                                    <a href="#" class="dm-pagination__link pagination-control"><span
                                            class="la la-angle-left"></span></a>
                                    <a href="#" class="dm-pagination__link"><span class="page-number">1</span></a>
                                    <a href="#" class="dm-pagination__link active"><span
                                            class="page-number">2</span></a>
                                    <a href="#" class="dm-pagination__link"><span class="page-number">3</span></a>
                                    <a href="#" class="dm-pagination__link pagination-control"><span
                                            class="page-number">...</span></a>
                                    <a href="#" class="dm-pagination__link"><span class="page-number">12</span></a>
                                    <a href="#" class="dm-pagination__link pagination-control"><span
                                            class="la la-angle-right"></span></a>
                                    <a href="#" class="dm-pagination__option">
                                    </a>
                                </li>
                                <li class="dm-pagination__item">
                                    <div class="paging-option">
                                        <select name="page-number" class="page-selection">
                                            <option value="20">20/page</option>
                                            <option value="40">40/page</option>
                                            <option value="60">60/page</option>
                                        </select>
                                    </div>
                                </li>
                            </ul>
                        </nav>


                    </div>
                </div><!-- End: .userDatatable -->
            </div><!-- End: .col -->
        </div>
    </div>
@endsection
@push('script')
    <script>
        function sort_enroll_list(el) {
            $('#sort_enroll_list').submit();
        }
    </script>
@endpush
