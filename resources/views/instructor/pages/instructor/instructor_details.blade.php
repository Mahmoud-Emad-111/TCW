@extends('layout.instructor')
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
                                    href="{{ route('instructor.instructor_details', ['language' => app()->getLocale()]) }}"
                                    role="tab" aria-selected="true">Overview</a>
                            </li>

                            {{-- <li class="nav-item">
                                <a class="nav-link {{ $tab == 'commission_info' ? 'active' : '' }}"
                                    href="{{ route('instructor.instructor_details', ['language' => app()->getLocale(), 'tab' => 'commission_info']) }}"
                                    role="tab" aria-selected="false">Commission Info</a>
                            </li> --}}
                            {{-- 
                            <li class="nav-item">
                                <a class="nav-link {{ $tab == 'reviews' ? 'active' : '' }}"
                                    href="{{ route('instructor.instructor_details', ['language' => app()->getLocale(), 'tab' => 'reviews']) }}"
                                    role="tab" aria-selected="false">Reviews</a>
                            </li> --}}
                        </ul>

                        <div class="tab-content mt-20">
                            <div class="tab-pane fade show active" id="tab-overview" role="tabpanel"
                                aria-labelledby="tab-overview-tab">
                                @yield('section_details')
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- End: .col -->
        </div>
    </div>
@endsection
