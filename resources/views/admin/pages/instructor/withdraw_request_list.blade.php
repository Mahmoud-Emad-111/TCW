@extends('layout.app')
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
                <div class="px-20 userDatatable orderDatatable global-shadow py-30 px-sm-30 radius-xl w-100 mb-30">
                    <div class="flex-wrap project-top-wrapper d-flex justify-content-between mb-25 mt-n10">
                        <div class="flex-wrap d-flex align-items-center justify-content-center">
                            <div class="mt-10 project-search order-search global-shadow d-flex align-items-center gap-5">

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
                                        <option value="?" {{ $status == null ? 'selected' : '' }}>
                                            {{ trans('.all') }}
                                        </option>
                                        <option value="?status=0" {{ $status !== null && $status == 0 ? 'selected' : '' }}>
                                            {{ trans('.pending') }}</option>
                                        <option value="?status=1" {{ $status !== null && $status == 1 ? 'selected' : '' }}>
                                            {{ trans('.approved') }}</option>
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
                                        placeholder="Search" aria-label="Search" value="{{ $search_text }}">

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
                                                <span class="userDatatable-title">{{ trans('instructor') }}</span>
                                            </th>

                                            <th>
                                                <span class="userDatatable-title">{{ trans('instructor_note') }}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('requested_amount') }}</span>
                                            </th>

                                            <th>
                                                <span class="userDatatable-title">{{ trans('requested_at') }}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title ">{{ trans('status') }}</span>
                                            </th>

                                            <th class="text-center">
                                                <span class="userDatatable-title">{{ trans('actions') }}</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($withdraw_requests->items() as $withdraw_request)
                                            <tr>
                                                <td>
                                                    <div class="d-flex">
                                                        <div class="userDatatable__imgWrapper d-flex align-items-center">

                                                            <a href="#"
                                                                class="profile-image rounded-circle d-block m-0 wh-38"
                                                                style="background-image:url({{ Storage::url($withdraw_request->requested_user?->instructor?->logo) }}); background-size: cover;"></a>
                                                        </div>
                                                        <div class="userDatatable-inline-title">
                                                            <a href="#" class="text-dark fw-500">
                                                                <h6>{{ $withdraw_request->requested_user?->instructor?->name }}
                                                                </h6>
                                                            </a>

                                                        </div>
                                                    </div>
                                                </td>


                                                <td>
                                                    <div class="orderDatatable-title">
                                                        {{ $withdraw_request->comments }}
                                                    </div>
                                                </td>



                                                <td>
                                                    <div class="orderDatatable-title">
                                                        {{ formatCurrency($withdraw_request->amount) }}
                                                    </div>
                                                </td>




                                                <td>
                                                    <div class="userDatatable-content">
                                                        {{ $withdraw_request->created_at->format('F d, Y') }}
                                                    </div>
                                                </td>

                                                <td>
                                                    {{ $withdraw_request->status }}
                                                </td>

                                                <td>
                                                    <ul class="orderDatatable_actions mb-0 d-flex flex-wrap justify-content-center">
                                                        <li>
                                                            <a href="javascript:editModal('{{ route('admin.instructor.withdraw_requests.details', ['language' => app()->getLocale(), 'id' => $withdraw_request->id]) }}','withdraw-request-form-modal','form-modal','Approve The Request')"
                                                                class="edit" title="Approve Request">
                                                                <i class="uil uil-setting"></i>
                                                            </a>
                                                        </li>
                                                        @if ($withdraw_request->status == 'pendig')
                                                            <li>
                                                                <a href="javascript:"
                                                                    onclick="deleteData('delete-discount-form-{{ $withdraw_request->id }}','Are you sure?','You want to reject this withdraw request?','Yes','No')"
                                                                    class="remove" title="Reject Request">
                                                                    <i class="uil uil-times-circle"></i>
                                                                </a>
                                                                <form
                                                                    action="{{ route('admin.instructor.withdraw_requests.reject', ['language' => app()->getLocale(), 'id' => $withdraw_request->id]) }}"
                                                                    method="POST"
                                                                    id="delete-discount-form-{{ $withdraw_request->id }}">
                                                                    @csrf
                                                                    @method('delete')
                                                                </form>
                                                            </li>
                                                        @endif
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
                                                        class="order-bg-opacity-success  text-success rounded-pill active">shiped</span>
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
                        {{ $withdraw_requests->links() }}
                    </div>
                </div><!-- End: .userDatatable -->
            </div><!-- End: .col -->
        </div>
    </div>

    <!-- Accept Withdraw Request Form -->
    <div class="modal fade new-member " id="withdraw-request-form-modal" role="dialog" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content radius-xl">
                <div class="modal-header">
                    <h6 class="modal-title fw-500" id="staticBackdropLabel">Withdraw request</h6>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('public/assets/img/svg/x.svg') }}" alt="x" class="svg">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="new-member-modal" id="form-modal">

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
@endsection
@push('script')
    <script>
        function sort_withdraw_request(el) {
            $('#sort_withdraw_request').submit();
        }
    </script>
@endpush
