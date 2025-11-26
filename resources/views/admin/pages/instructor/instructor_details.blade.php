@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">

                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('instructor-details') }}</h4>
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
                                <a class="nav-link {{ $tab == 'overview' ? 'active' : '' }}"
                                    href="{{ route('admin.instructor.instructor_details', ['language' => app()->getLocale(), 'instructor' => $instructor->id]) }}"
                                    role="tab" aria-selected="true">Overview</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $tab == 'courses' ? 'active' : '' }}"
                                    href="{{ route('admin.instructor.instructor_details', ['language' => app()->getLocale(), 'instructor' => $instructor->id, 'tab' => 'courses']) }}"
                                    role="tab" aria-selected="false">Courses</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $tab == 'enrollments' ? 'active' : '' }}"
                                    href="{{ route('admin.instructor.instructor_details', ['language' => app()->getLocale(), 'instructor' => $instructor->id, 'tab' => 'enrollments']) }}"
                                    role="tab" aria-selected="false">Enrollments</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $tab == 'commission_info' ? 'active' : '' }}"
                                    href="{{ route('admin.instructor.instructor_details', ['language' => app()->getLocale(), 'instructor' => $instructor->id, 'tab' => 'commission_info']) }}"
                                    role="tab" aria-selected="false">Commission Info</a>
                            </li>
                        </ul>


                        <div class="tab-content mt-20">
                            <div class="tab-pane fade show active" id="tab-overview" role="tabpanel"
                                aria-labelledby="tab-overview-tab">
                                @yield('section_details')
                            </div>

                            {{-- <div class="tab-pane fade" id="tab-courses" role="tabpanel" aria-labelledby="tab-courses-tab">


                            </div>
                            <div class="tab-pane fade" id="tab-enrollments" role="tabpanel"
                                aria-labelledby="tab-enrollments-tab">


                            </div>

                            <div class="tab-pane fade" id="tab-v-4" role="tabpanel" aria-labelledby="tab-v-4-tab">
                                @include('admin.pages.instructor.instructor_details_commission_info')

                            </div>
                            <div class="tab-pane fade" id="tab-reviews" role="tabpanel" aria-labelledby="tab-reviews-tab">
                                @include('admin.components.instructor.reviews')

                            </div> --}}
                        </div>
                    </div>

                </div>


            </div><!-- End: .col -->
        </div>
    </div>
@endsection
