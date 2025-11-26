@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">
                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans("{$type}-transaction-list") }}</h4>
                    </div>
                </div>
            </div>

            {{-- @include('admin.pages.report.report_transaction_overview_cards') --}}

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
                                    <p>{{ trans('.status') }}:</p>
                                    <select onchange="location = this.value;" class="form-select"
                                        aria-label="Default select example">
                                        <option value="?" selected="">{{ trans('.all') }}
                                        </option>
                                        <option value="?is_featured=1">
                                            {{ trans('.featured') }}</option>
                                        <option value="?status=0">
                                            {{ trans('.pending') }}</option>
                                        <option value="?status=1">
                                            {{ trans('.approved') }}</option>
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
                                                <div class="d-flex align-items-center">

                                                    <div class="bd-example-indeterminate">
                                                        <div class="checkbox-theme-default custom-checkbox  check-all">
                                                            <label for="check-23e">
                                                                <span class="checkbox-text ms-3">
                                                                    {{ trans('sl')}}
                                                                </span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                </div>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('transaction_id')}}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('transaction_to')}}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('transaction_date')}}</span>
                                            </th>
                                            {{-- <th>
                                                        <span class="userDatatable-title">{{ trans('debit')}}</span>
                                                    </th> --}}
                                            <th>
                                                <span class="userDatatable-title float-end">{{ trans('amount')}}</span>
                                            </th>
                                            {{-- <th>
                                                        <span class="userDatatable-title float-end">{{ trans('balance')}}</span>
                                                    </th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($transactions as $transaction)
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
                                                        @if ($type == 'payment')
                                                            {{ $transaction->transaction_id }}
                                                        @else
                                                            {{ $transaction->trx_id }}
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="orderDatatable-status d-inline-block">
                                                        @if ($type == 'payment')
                                                            {{ $transaction->enrollment ? ($transaction->enrollment->student ? $transaction->enrollment->student->name : '') : '' }}
                                                        @else
                                                            {{ $transaction->requested_user ? ($transaction->requested_user->instructor ? $transaction->requested_user->instructor->name : $transaction->requested_user->name) : $transaction->requested_user->name }}
                                                        @endif
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="orderDatatable-title">
                                                        {{ $transaction->created_at->format('F d, Y') }}
                                                    </div>
                                                </td>

                                                {{-- <td>
                                                    <div class="orderDatatable-title">
                                                        {{ formatCurrency($transaction->amount) }}
                                                    </div>
                                                </td> --}}

                                                <td>
                                                    <div class="orderDatatable-title float-end">
                                                        {{ formatCurrency($transaction->amount) }}
                                                    </div>
                                                </td>


                                                {{-- <td>
                                                        <div class="orderDatatable-title float-end">
                                                            $990
                                                        </div>
                                                    </td> --}}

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
                        {{ $transactions->links() }}
                    </div>
                </div><!-- End: .userDatatable -->
            </div><!-- End: .col -->
        </div>
    </div>
@endsection
