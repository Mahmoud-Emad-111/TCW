@section('title', $title)
@section('description', $description)
@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">

                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('promotional-banner') }}</h4>
                        <div class="flex-wrap breadcrumb-action justify-content-center">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item active" aria-current="page">
                                        {{ trans('promotional-banner') }}</li>
                                </ol>
                            </nav>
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
                                                role="tab" aria-selected="false">Approved</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="activity-tab" data-bs-toggle="pill" href="#activity"
                                                role="tab" aria-selected="false">Awaiting
                                                Approve</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="draft-tab" data-bs-toggle="pill" href="#draft"
                                                role="tab" aria-selected="false">Canceled</a>
                                        </li>
                                    </ul>
                                </div>
                            </div><!-- End: .project-category -->
                        </div><!-- End: .d-flex -->
                        <div class="content-center mt-10">
                            <div class="m-0 button-group mt-xl-0 mt-sm-10 order-button-group">
                                <a href="javascript:editModal('{{ route('promotional-banner.create', ['language' => app()->getLocale()]) }}','banner-form-modal','form-modal','{{ trans('add-banner') }}')"
                                    class="btn btn-sm btn-primary me-0 radius-md">
                                    <i class="la la-plus"></i> {{ trans('app-promotional-banner') }}</a>
                            </div>
                        </div><!-- End: .content-center -->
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
                                                                <span class="checkbox-text ms-3">
                                                                    SL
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
                                                <span class="userDatatable-title">{{ trans('banner-type') }}</span>
                                            </th>
                                            <th>
                                                <span class="userDatatable-title">{{ trans('created-date') }}</span>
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
                                        @foreach ($promotionalBanners->items() as $banner)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">

                                                        <div class="orderDatatable-title">
                                                            <p class="mb-0 d-block">
                                                                #{{ $promotionalBanners->firstItem() + $loop->index }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="orderDatatable-title">
                                                        {{ $banner->title }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="orderDatatable-status d-inline-block">
                                                        {{ trans($banner->banner_type) }}
                                                    </div>
                                                </td>



                                                <td>
                                                    <div class="orderDatatable-title">
                                                        {{ $banner->created_at->format('d M, Y') }}
                                                    </div>
                                                </td>

                                                <td role="button">
                                                    <div class="orderDatatable-status d-inline-block">
                                                        <div class="dm-switch-wrap">
                                                            <div onclick="location.href='{{ route('promotional-banner.status', ['language' => app()->getLocale(), 'promotionalBanner' => $banner->id]) }}'"
                                                                class="form-check form-switch form-switch-primary form-switch-sm">
                                                                <input type="checkbox" class="form-check-input"
                                                                    id="switch-s{{ $banner->id }}"
                                                                    {{ $banner->status ? 'checked' : '' }}>
                                                                <label class="form-check-label"
                                                                    for="switch-s{{ $banner->id }}"></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td>
                                                    <ul class="mb-0 orderDatatable_actions d-flex float-end">

                                                        <li>
                                                            <a href="javascript:editModal('{{ route('promotional-banner.edit', ['language' => app()->getLocale(), 'promotional_banner' => $banner->id]) }}','banner-form-modal','form-modal','{{ trans('edit-banner') }}')"
                                                                class="edit" title="{{ trans('edit-banner') }}">
                                                                <i class="uil uil-edit"></i>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="javascript:deleteData('delete-banner-form-{{ $banner->id }}','{{ trans('are-you-sure') }}','{{ trans('you-want-remove-banner') }}')"
                                                                class="remove" title="{{ trans('remove-banner') }}">
                                                                <i class="uil uil-trash-alt"></i>
                                                            </a>
                                                            <form
                                                                action="{{ route('promotional-banner.destroy', ['language' => app()->getLocale(), 'promotional_banner' => $banner->id]) }}"
                                                                method="post"
                                                                id="delete-banner-form-{{ $banner->id }}">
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
                            {{ $promotionalBanners->links() }}
                        </div>


                    </div>
                </div><!-- End: .userDatatable -->
            </div><!-- End: .col -->
        </div>


        <!-- Banner Form -->
        <div class="modal fade new-member " id="banner-form-modal" role="dialog" tabindex="-1"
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
                            @include('admin.components.banner-form-modal')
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
