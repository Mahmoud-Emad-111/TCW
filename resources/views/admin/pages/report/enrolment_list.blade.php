@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">
                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('enrolment-report') }}</h4>
                        
                    </div>
                </div>
            </div>

            @include('admin.pages.report.enrolment_overview_cards')

        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="userDatatable orderDatatable global-shadow py-30 px-sm-30 px-20 radius-xl w-100 mb-30">
                    <div class="project-top-wrapper d-flex justify-content-between flex-wrap mb-25 mt-n10">
                        <div class="d-flex align-items-center flex-wrap justify-content-center">
                            <div class="project-search order-search  global-shadow mt-10">
                                <form method="GET" class="order-search__form">
                                    @php
                                        $search_text = request()->get('enrollment_filter');
                                    @endphp
                                    <img src="{{ asset('public/assets/img/svg/search.svg') }}" alt="search"
                                        class="svg">
                                    <input value="{{ $search_text }}" name="enrollment_filter"
                                        class="form-control me-sm-2 border-0 box-shadow-none" type="search"
                                        placeholder="Filter by enrollment id" aria-label="Search">
                                </form>
                            </div><!-- End: .project-search -->
                        </div><!-- End: .d-flex -->
                    </div><!-- End: .project-top-wrapper -->
                    <div class="tab-content" id="ap-tabContent">
                        <div class="tab-pane fade show active" id="ap-overview" role="tabpanel"
                            aria-labelledby="ap-overview-tab">
                            <!-- Start Table Responsive -->
                            <div class="table-responsive">
                                <table class="table mb-0 table-hover table-borderless border-0">
                                    <thead style="background-color: rgba(116, 85, 247, .15)">
                                        <tr class="userDatatable-header">
                                            <th>
                                                <div class="d-flex align-items-center">

                                                    <div class="bd-example-indeterminate">
                                                        <div class="checkbox-theme-default custom-checkbox  check-all">
                                                            <label for="check-23e">
                                                                <span class="checkbox-text ms-3">
                                                                    SL

                                                                </span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                </div>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('enrollment_id') }}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('course') }}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('student_info') }}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('instructor_info') }}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('order_amount') }}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title float-end">{{ trans('vat_tax') }}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title float-end">{{ trans('action') }}</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($enrollments as $enrollment)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">

                                                        <div class="orderDatatable-title">
                                                            <p class="d-block mb-0">
                                                                #{{ $loop->iteration }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="orderDatatable-title">
                                                        {{ $enrollment->enrollment_id }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="orderDatatable-status d-inline-block">
                                                        {{ $enrollment->course?->title }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="orderDatatable-status d-inline-block">
                                                        {{ $enrollment->student->name }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="orderDatatable-title">
                                                        {{ $enrollment->instructor->name }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="orderDatatable-title">
                                                        {{ formatCurrency($enrollment->amount) }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="orderDatatable-title float-end">
                                                        {{ formatCurrency($enrollment->tax) }}
                                                    </div>
                                                </td>


                                                <td>
                                                    <div class="orderDatatable-title float-end">
                                                        <a href="{{ route('enroll.enroll_details', ['language' => app()->getLocale(), 'enrollment' => $enrollment->id]) }}"
                                                            class="view">
                                                            <i class="uil uil-eye"></i>
                                                        </a>
                                                    </div>
                                                </td>

                                            </tr>
                                            <!-- End: tr -->
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- Table Responsive End -->
                        </div>
                        <div class="tab-pane fade" id="timeline" role="tabpanel" aria-labelledby="timeline-tab">
                            <!-- Start Table Responsive -->
                            <div class="table-responsive">
                                <table class="table mb-0 table-hover table-borderless border-0">
                                    <thead>
                                        <tr class="userDatatable-header">
                                            <th>
                                                <div class="d-flex align-items-center">

                                                    <div class="bd-example-indeterminate">
                                                        <div class="checkbox-theme-default custom-checkbox  check-all">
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
                                                        <p class="d-block mb-0">
                                                            #02-0001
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
                                                        class="order-bg-opacity-success  text-success rounded-pill active">shiped</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="orderDatatable-title">
                                                    $4,248.66
                                                </div>
                                            </td>
                                            <td>
                                                <div class="orderDatatable-title float-end">
                                                    January 01, 2020
                                                </div>
                                            </td>

                                            <td>
                                                <ul class="orderDatatable_actions mb-0 d-flex flex-wrap float-end">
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
    $()
    <script>
        chartjsBarChartSingle("salesGrowthToday",
            data = [{{ implode(', ', $daily_sell) }}],
            labels = ["{!! implode('", "', array_keys($daily_sell)) !!}"], 198, "Amount");
        $("#salesgrowth2-tab").on("shown.bs.tab", (function() {
            chartjsBarChartSingle("salesGrowthWeek",
                data = [{{ implode(', ', $weekly_sell) }}],
                labels = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"], 198, "Amount");
            $("#salesgrowth2-tab").off()
        }));
        $("#salesgrowth3-tab").on("shown.bs.tab", (function() {
            chartjsBarChartSingle("salesGrowthMonth",
                    data = [{{ implode(', ', $monthly_sell) }}],
                    labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov",
                        "Dec"
                    ], 198, "Amount"),
                $("#salesgrowth3-tab").off()
        }));
    </script>
@endpush
