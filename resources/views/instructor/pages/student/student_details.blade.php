@section('title',$title)
@section('description',$description)
@extends('layout.app')
@section('content')
<div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="shop-breadcrumb">

                            <div class="breadcrumb-main">
                                <h4 class="text-capitalize breadcrumb-title">{{ trans('student-details') }}</h4>
                                <div class="breadcrumb-action justify-content-center flex-wrap">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="#"><i class="las la-home"></i>{{ trans('student-menu-title') }}</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">{{ trans('student-list') }}</li>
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


                        <div class="tab-wrapper ">

                            <div class="dm-tab tab-horizontal">
                                <ul class="nav nav-pills vertical-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="tab-v-1-tab" data-bs-toggle="tab" href="#tab-v-1" role="tab" aria-selected="true">Overview</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="tab-v-2-tab" data-bs-toggle="tab" href="#tab-v-2" role="tab" aria-selected="false">Enrollments</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="tab-v-3-tab" data-bs-toggle="tab" href="#tab-v-3" role="tab" aria-selected="false">Reviews</a>
                                    </li>
                                </ul>


                                <div class="tab-content mt-20">
                                    <div class="tab-pane fade show active" id="tab-v-1" role="tabpanel" aria-labelledby="tab-v-1-tab">
                                        
                                        <div class="row">
                                            <div class="col-xxl-6 col-sm-6 mb-30">
                                                <div class="col-xxl-12 col-sm-12 mb-40">
                                                  <!-- Card 1  -->
                                                  <div class="ap-po-details ap-po-details--2 p-35 radius-xl d-flex justify-content-between">
                                
                        
                                
                                                    <div class="overview-content w-100">
                                                      <div class="">
                                                        <div class="ap-po-details__titlebar">
                                                          <h5>Total Enrolments</h5>
                                                          <h1 class="mt-10">100</h1>
    
                                                        </div>
                                                        
                                                      </div>
                                                
                                                    </div>
                                
                                                  </div>
                                                  <!-- Card 1 End  -->
                                                </div>
                                                <div class="col-xxl-12 col-sm-12 mb-25">
                                                  <!-- Card 2 -->
                                                  <div class="ap-po-details ap-po-details--2 p-35 radius-xl d-flex justify-content-between">
                                
                                                    <div class="overview-content w-100">
                                                      <div class=" ap-po-details-content d-flex flex-wrap justify-content-between">
                                                        <div class="ap-po-details__titlebar">
                                                          <h5>Total Enrolment Amount</h5>
                                                          <h1 class="mt-10">30,825</h1>
                                                        </div>
                                                        
                                                      </div>
                                                    
                                                    </div>
                                
                                                  </div>
                                                  <!-- Card 2 End  -->
                                                </div>
                                              </div>
                                            @include('components.student.total_sales') 
                                        </div>

                                        <div class="card col-xxl-12">
                                          <div class="d-flex flex-row  p-20 gap-20 mt-20 ">
                                              <img class="ap-img__main mb-20 bg-opacity-primary wh-150 radius" src="https://demandium-admin.6amtech.com/storage/app/public/provider/logo/2022-10-07-633ec95e476a7.png" alt="profile">
                                              <div>
                                                  <h2 class="information-details-box__title">Nasser Hussain</h2>
                                                  <ul class="contact-list">
                                                  <li>
                                                  <span class="material-symbols-outlined">phone_iphone</span>
                                                  <a href="tel:+8801100396140">+8801100396140</a>
                                                  </li>
                                                  <li>
                                                  <span class="material-symbols-outlined">mail</span>
                                                  <a href="mailto:roteza@mailinator.com">roteza@mailinator.com</a>
                                                  </li>
                                                  </ul>
                                                  </div>
                                          </div>
                                        
                                      </div>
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