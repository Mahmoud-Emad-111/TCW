@section('title', $title)
@section('description', $description)
@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">

                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('business-setup') }}</h4>
                        <div class="breadcrumb-action justify-content-center flex-wrap">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#"><i
                                                class="las la-home"></i>{{ trans('student-menu-title') }}</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">{{ trans('student-list') }}
                                    </li>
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
                                <a class="nav-link active" id="tab-v-1-tab" data-bs-toggle="tab" href="#tab-v-1"
                                    role="tab" aria-selected="true">Business Setup</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-v-2-tab" data-bs-toggle="tab" href="#tab-v-2" role="tab"
                                    aria-selected="false">Payment Setup</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-v-3-tab" data-bs-toggle="tab" href="#tab-v-3" role="tab"
                                    aria-selected="false">Promotional Setup</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="tab-v-4-tab" data-bs-toggle="tab" href="#tab-v-4" role="tab"
                                    aria-selected="false">Instructor</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="tab-v-5-tab" data-bs-toggle="tab" href="#tab-v-5" role="tab"
                                    aria-selected="false">OTP & Login Setup</a>
                            </li>
                        </ul>


                        <div class="tab-content mt-20">
                            <div class="tab-pane fade show active" id="tab-v-1" role="tabpanel"
                                aria-labelledby="tab-v-1-tab">
                                @include('admin.pages.business_setup.business_setup_content')
                            </div>

                        </div>
                        <div class="tab-pane fade" id="tab-v-2" role="tabpanel" aria-labelledby="tab-v-2-tab">
                            <div class="card">
                                <div class="form-group status-radio add-product-status-radio mb-20 p-20">
                                    <h5 class="mb-35">Payment Settings</h5>
                                    <div class="d-flex">
                                        <div class="form-check form-switch mx-2">
                                            @php($offline_payment = isset($data['offline_payment']) ? $data['offline_payment'] : '0')
                                            <input class="form-check-input" type="checkbox" role="switch"
                                                id="flexSwitchCheckChecked1"
                                                onclick="updateStatus('{{ route('business_settings.toggle.update', ['language' => app()->getLocale(), 'settings_type' => 'payment_settings', 'key' => 'offline_payment', 'value' => (int) !$offline_payment]) }}','{{ trans('are-you-sure') }}','{{ trans('you-want-change-the-status') }}','{{ trans('yes') }}', '{{ trans('no') }}',event)"
                                                {{ $offline_payment == '1' ? 'checked' : '' }}>
                                            <label class="form-check-label"
                                                for="flexSwitchCheckChecked1">{{ trans('offline-payment') }}</label>
                                        </div>
                                        <div class="form-check form-switch mx-2">
                                            @php($digital_payment = isset($data['digital_payment']) ? $data['digital_payment'] : '0')
                                            <input class="form-check-input" type="checkbox" role="switch"
                                                id="flexSwitchCheckChecked" {{ $digital_payment == '1' ? 'checked' : '' }}
                                                onclick="updateStatus('{{ route('business_settings.toggle.update', ['language' => app()->getLocale(), 'settings_type' => 'payment_settings', 'key' => 'digital_payment', 'value' => (int) !$digital_payment]) }}','{{ trans('are-you-sure') }}','{{ trans('you-want-change-the-status') }}','{{ trans('yes') }}', '{{ trans('no') }}',event)">
                                            <label class="form-check-label"
                                                for="flexSwitchCheckChecked">{{ trans('digital-payment') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-v-3" role="tabpanel" aria-labelledby="tab-v-3-tab">
                            @include('admin.pages.business_setup.promotional_setup_content')
                        </div>
                        <div class="tab-pane fade" id="tab-v-4" role="tabpanel" aria-labelledby="tab-v-2-tab">
                            <div class="card">
                                <div class="form-group status-radio add-product-status-radio mb-20 p-20">
                                    <h5 class="mb-35">Instructor Setup</h5>
                                    <div class="d-flex">
                                        <div class="radio-horizontal-list d-flex flex-wrap">
                                            <div class="radio-theme-default custom-radio ">
                                                <input class="radio" type="radio" name="radio-optional" value="0"
                                                    id="radio-hl1">
                                                <label for="radio-hl1">
                                                    <span class="radio-text">Instructor Can Delete Course</span>
                                                </label>
                                            </div>
                                            <div class="radio-theme-default custom-radio ">
                                                <input class="radio" type="radio" name="radio-optional"
                                                    value="0" id="radio-hl2">
                                                <label for="radio-hl2">
                                                    <span class="radio-text">Instructor Can Edit Course</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>


        </div><!-- End: .col -->
    </div>
    </div>
@endsection
