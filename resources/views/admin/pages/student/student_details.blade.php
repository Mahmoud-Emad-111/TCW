@section('title', $title)
@section('description', $description)
@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">

                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('student-details') }}</h4>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">


                <div class="tab-wrapper ">

                    <div class="dm-tab tab-horizontal">
                        <ul class="nav nav-pills vertical-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="tab-v-1-tab" data-bs-toggle="tab" href="#tab-v-1"
                                    role="tab" aria-selected="true">{{ trans('overview') }}</a>
                            </li>
                        </ul>


                        <div class="tab-content mt-20">
                            <div class="tab-pane fade show active" id="tab-v-1" role="tabpanel"
                                aria-labelledby="tab-v-1-tab">

                                <div class="row mb-50">
                                    <div class="col-12 d-flex flex-wrap gap-3 ">
                                        <div
                                            class="ap-po-details ap-po-details--2 p-35 radius-xl d-flex justify-content-between card-width">

                                            <div class="overview-content w-100">
                                                <div
                                                    class=" ap-po-details-content d-flex flex-wrap justify-content-between">
                                                    <div class="ap-po-details__titlebar">
                                                        <h1 class="mb-10">{{ $totalEnrollment }}</h1>
                                                        <h5>{{ trans('total-enrollment') }}</h5>
                                                    </div>

                                                </div>

                                            </div>

                                        </div>
                                        <div
                                            class="ap-po-details ap-po-details--2 p-35 radius-xl d-flex justify-content-between card-width">

                                            <div class="overview-content w-100">
                                                <div
                                                    class=" ap-po-details-content d-flex flex-wrap justify-content-between">
                                                    <div class="ap-po-details__titlebar">
                                                        <h1 class="mb-10">$ {{ $totalAmount }}</h1>
                                                        <h5>{{ trans('total-enrollment-amount') }}</h5>
                                                    </div>

                                                </div>

                                            </div>

                                        </div>
                                        <div
                                            class="ap-po-details ap-po-details--2 p-35 radius-xl d-flex justify-content-between card-width">

                                            <div class="overview-content w-100">
                                                <div
                                                    class=" ap-po-details-content d-flex flex-wrap justify-content-between">
                                                    <div class="ap-po-details__titlebar">
                                                        <h1 class="mb-10">{{ $totalCompletedEnrollment }}</h1>
                                                        <h5>Purchase Completed</h5>
                                                    </div>

                                                </div>

                                            </div>

                                        </div>
                                        <div
                                            class="ap-po-details ap-po-details--2 p-35 radius-xl d-flex justify-content-between card-width">

                                            <div class="overview-content w-100">
                                                <div
                                                    class=" ap-po-details-content d-flex flex-wrap justify-content-between">
                                                    <div class="ap-po-details__titlebar">
                                                        <h1 class="mb-10">{{ $totalCancelledEnrollment }}</h1>
                                                        <h5>Purchase Canceled</h5>
                                                    </div>

                                                </div>

                                            </div>

                                        </div>
                                    </div>

                                    {{-- @include('components.student.total_sales') --}}
                                </div>

                                <h4 class="text-capitalize breadcrumb-title mb-3">Student Information</h4>
                                <div class="d-flex align-items-center gap-5 justify-content-between w-100  ">
                                    <div>
                                        <img class="ap-img__main mb-20 bg-opacity-primary radius instructor-image"
                                            src="/storage/{{ $student->image }}" alt="profile">
                                    </div>
                                    <div class="card col-xxl-12 d-flex flex-column w-100 p-20 gap-20">
                                        <div class=" mt-20 card flex-column flex-sm-row border-0 ">
                                            <div class="d-flex flex-column gap-2 ">
                                                <h4 class="text-capitalize instructor-title">Student Information</h4>
                                                <div class="d-flex flex-column gap-4 ">
                                                    <h3 class="information-details-box__title">
                                                        {{ $student->name ?: $student->f_name . ' ' . $student->l_name }}
                                                    </h3>
                                                    <ul class="contact-list">
                                                        <li class="d-flex align-items-center gap-1 color-gray">
                                                            <span class="material-symbols-outlined">phone_iphone</span>

                                                            <a href="tel:{{ $student->phone }}"
                                                                class="color-gray">{{ $student->phone }}</a>
                                                        </li>
                                                        <li class="d-flex align-items-center gap-1 color-gray">
                                                            <span class="material-symbols-outlined">mail</span>
                                                            <a href="mailto:{{ $student->email }}"
                                                                class="color-gray">{{ $student->email }}</a>
                                                        </li>
                                                        <li class="color-gray">
                                                            <span class="material-symbols-outlined ">map</span>
                                                            {{ $student->address }}
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- <div class="card col-xxl-12">
                                    <div class="d-flex flex-row  p-20 gap-20 mt-20 ">
                                        <img class="ap-img__main mb-20 bg-opacity-primary wh-150 radius"
                                            src="https://demandium-admin.6amtech.com/storage/app/public/provider/logo/2022-10-07-633ec95e476a7.png"
                                            alt="profile">
                                        <div>
                                            <h2 class="information-details-box__title">
                                                {{ $student->name ?: $student->f_name . ' ' . $student->l_name }}</h2>
                                            <ul class="contact-list">
                                                <li>
                                                    <span class="material-symbols-outlined">phone_iphone</span>
                                                    <a href="tel:{{ $student->phone }}">{{ $student->phone }}</a>
                                                </li>
                                                <li>
                                                    <span class="material-symbols-outlined">mail</span>
                                                    <a href="mailto:{{ $student->email }}">{{ $student->email }}</a>
                                                </li>
                                                <li>
                                                    <span class="material-symbols-outlined">map</span>
                                                    {{ $student->address }}
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                </div> --}}
                            </div>





                            <div class="tab-pane fade" id="tab-v-2" role="tabpanel" aria-labelledby="tab-v-2-tab">
                                @include('admin.components.student.enrol_list')
                            </div>
                            <div class="tab-pane fade" id="tab-v-3" role="tabpanel" aria-labelledby="tab-v-3-tab">
                                @include('admin.components.student.reviews')

                            </div>

                        </div>
                    </div>

                </div>


            </div><!-- End: .col -->
        </div>
    </div>
@endsection
