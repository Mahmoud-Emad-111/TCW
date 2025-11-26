@section('title', $title)
@section('description', $description)
@extends('layout.instructor')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">

                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('withdraw-list') }}</h4>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="userDatatable orderDatatable global-shadow py-30 px-sm-30 px-20 radius-xl w-100 mb-30">
                    <div class="flex-wrap project-top-wrapper d-flex justify-content-between mb-25 mt-n10">
                        <div class="flex-wrap d-flex align-items-center justify-content-center">
                            <div class="mt-10 project-search order-search global-shadow d-flex align-items-center gap-5">
                                <!-- End: .project-search -->
                                <div class="d-flex align-items-center gap-2">
                                    <p>Status:</p>
                                    <select onchange="location = this.value;" class="form-select"
                                        aria-label="Default select example">
                                        <option value="?" selected="">All
                                        </option>
                                        <option value="?is_featured=1">
                                            Featured</option>
                                        <option value="?status=0">
                                            Pending</option>
                                        <option value="?status=1">
                                            Approved</option>
                                    </select>
                                </div>
                            </div>

                        </div><!-- End: .d-flex -->
                        <div class="content-center mt-10 d-flex align-items-center gap-4">
                            <form id="sort_courses" method="GET">


                                <div class="order-search__form">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="svg replaced-svg">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                    <input value="" name="search_text"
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
                                <table class="table mb-0 table-hover table-borderless border-0">
                                    <thead style="background-color: rgba(116, 85, 247, .15)">
                                        <tr class="userDatatable-header">
                                            <th>
                                                <span class="userDatatable-title">Requested At</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">Requested Amount</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">Withdraw Method</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">Withdraw Info</span>
                                            </th>

                                            <th>
                                                <span class="userDatatable-title ">Status</span>
                                            </th>

                                            <th>
                                                <span class="userDatatable-title float-end">Actions</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($withdraw_requests->items() as $withdraw_request)
                                            <tr scope="row">
                                                <td>
                                                    <div class="orderDatatable-title">
                                                        {{ $withdraw_request->created_at->format('F d, Y') }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="orderDatatable-title">
                                                        {{ formatCurrency($withdraw_request->amount) }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="orderDatatable-title">
                                                        {{ $withdraw_request->withdraw_method?->method_title }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="userDatatable-content">
                                                        @foreach ($withdraw_request->data as $key => $value)
                                                            <span><strong>{{ $key }} :
                                                                </strong>{{ $value }}</span><br>
                                                        @endforeach
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="userDatatable-content">
                                                        {{ $withdraw_request->status }}
                                                    </div>
                                                </td>

                                                <td>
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
                        {{ $withdraw_requests->links() }}
                    </div>
                </div><!-- End: .userDatatable -->
            </div><!-- End: .col -->
        </div>
    </div>
@endsection
