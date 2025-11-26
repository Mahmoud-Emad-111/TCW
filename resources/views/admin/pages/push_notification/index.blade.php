@section('title', $title)
@section('description', $description)
@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">

                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('push-notification') }}</h4>
                        <div class="flex-wrap breadcrumb-action justify-content-center">
                            <a href="javascript:editModal('{{ route('push-notification.create', ['language' => app()->getLocale()]) }}','push-notification-form-modal','form-modal','{{ trans('add-notification') }}')"
                                class="btn btn-sm btn-primary me-0 radius-md">
                                <i class="la la-plus"></i> {{ trans('add-notification') }}</a>
                        </div>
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
                                                                <span class="checkbox-text ms-3">
                                                                {{ trans('sl') }}
                                                                </span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                </div>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('title') }}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('receiver-type') }}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('created-date') }}</span>
                                            </th>
                                            <th class="text-center">
                                                <span class="userDatatable-title">{{ trans('actions') }}</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pushNotifications->items() as $notification)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">

                                                        <div class="orderDatatable-title">
                                                            <p class="mb-0 d-block">
                                                                #{{ $pushNotifications->firstItem() + $loop->index }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="orderDatatable-title">
                                                        {{ $notification->title }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="orderDatatable-status d-inline-block">
                                                        {{ trans($notification->receiver_type) }}
                                                    </div>
                                                </td>



                                                <td>
                                                    <div class="orderDatatable-title">
                                                        {{ $notification->created_at->format('d M, Y') }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <ul class="mb-0 orderDatatable_actions d-flex justify-content-center">

                                                        <li>
                                                            <a href="javascript:editModal('{{ route('push-notification.edit', ['language' => app()->getLocale(), 'push_notification' => $notification->id]) }}','push-notification-form-modal','form-modal','{{ trans('edit-banner') }}')"
                                                                class="edit" title="{{ trans('edit-banner') }}">
                                                                <i class="uil uil-edit"></i>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="javascript:deleteData('delete-banner-form-{{ $notification->id }}','{{ trans('are-you-sure') }}','{{ trans('you-want-remove-banner') }}')"
                                                                class="remove" title="{{ trans('remove-banner') }}">
                                                                <i class="uil uil-trash-alt"></i>
                                                            </a>
                                                            <form
                                                                action="{{ route('push-notification.destroy', ['language' => app()->getLocale(), 'push_notification' => $notification->id]) }}"
                                                                method="post"
                                                                id="delete-banner-form-{{ $notification->id }}">
                                                                @csrf
                                                                @method('delete')
                                                            </form>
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

                        <div class="d-flex justify-content-md-end justify-content-center mt-15 pt-25 border-top">
                            {{ $pushNotifications->links() }}
                        </div>


                    </div>
                </div><!-- End: .userDatatable -->
            </div><!-- End: .col -->
        </div>


        <!-- Push Notification Form -->
        <div class="modal fade new-member " id="push-notification-form-modal" role="dialog" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content radius-xl">
                    <div class="modal-header">
                        <h6 class="modal-title fw-500" id="staticBackdropLabel">{{ trans('add-banner') }}</h6>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <img src="{{ asset('public/assets/img/svg/x.svg') }}" alt="x" class="svg">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="new-member-modal" id="form-modal">
                            @include('admin.components.push-notification-form-modal')
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal -->
    </div>
@endsection

@push('script')
    <script>
        // sorting 
        function sort_banners(el) {
            $('#sort_banners').submit();
        }


        function changeBannerType(value) {
            if (value == 'category_wise') {
                $('#category_select').show();
                $('#course_select').hide();
                $('#redirect_link').hide();
                $('input[name="category_id"]').attr('required', 'required');
                $('input[name="course_id"]').removeAttr('required');
                $('input[name="redirect_link"]').removeAttr('required');
            } else if (value == 'course_wise') {
                $('#course_select').show();
                $('#category_select').hide();
                $('#redirect_link').hide();
                $('input[name="course_id"]').attr('required', 'required');
                $('input[name="category_id"]').removeAttr('required');
                $('input[name="redirect_link"]').removeAttr('required');
            } else {
                $('#redirect_link').show();
                $('#course_select').hide();
                $('#category_select').hide();
                $('input[name="redirect_link"]').attr('required', 'required');
                $('input[name="course_id"]').removeAttr('required');
                $('input[name="category_id"]').removeAttr('required');
            }
        }
        // $(document).ready(function() {
        //     $('input[name="banner_type"]').on('change', function(e) {
        //         if (this.value == 'category_wise') {
        //             $('#category_select').show();
        //             $('#course_select').hide();
        //             $('#redirect_link').hide();
        //             $('input[name="category_id"]').attr('required', 'required');
        //             $('input[name="course_id"]').removeAttr('required');
        //             $('input[name="redirect_link"]').removeAttr('required');
        //         } else if (this.value == 'course_wise') {
        //             $('#course_select').show();
        //             $('#category_select').hide();
        //             $('#redirect_link').hide();
        //             $('input[name="course_id"]').attr('required', 'required');
        //             $('input[name="category_id"]').removeAttr('required');
        //             $('input[name="redirect_link"]').removeAttr('required');
        //         } else {
        //             $('#redirect_link').show();
        //             $('#course_select').hide();
        //             $('#category_select').hide();
        //             $('input[name="redirect_link"]').attr('required', 'required');
        //             $('input[name="course_id"]').removeAttr('required');
        //             $('input[name="category_id"]').removeAttr('required');
        //         }
        //     })
        // });
    </script>
@endpush
