@section('title', $title)
@section('description', $description)
@extends('layout.instructor')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex align-items-center user-member__title mb-30 mt-30">
                    <h4 class="text-capitalize">{{ trans('profile-setup') }}</h4>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="user-info-tab w-100 bg-white global-shadow radius-xl mb-50">
                    <div class="ap-tab-wrapper border-bottom ">
                        <ul class="nav px-30 ap-tab-main text-capitalize" id="v-pills-tab" role="tablist"
                            aria-orientation="vertical">
                            <li class="nav-item">
                                <a class="nav-link active" id="v-pills-home-tab" data-bs-toggle="pill" href="#v-pills-home"
                                    role="tab" aria-selected="true">
                                    Edit Profile</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="v-pills-profile-tab" data-bs-toggle="pill" href="#v-pills-profile"
                                    role="tab" aria-selected="false">
                                    Password</a>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content" id="v-pills-tabContent">
                        <div class="tab-pane fade  show active" id="v-pills-home" role="tabpanel"
                            aria-labelledby="v-pills-home-tab">
                            <div class="row justify-content-center">
                                <div class="col-xxl-10 col-10">
                                    <form method="POST"
                                        action="{{ route('instructor.update_profile', app()->getLocale()) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="mt-sm-40 mb-sm-50 mt-20 mb-20">
                                            <div class="account-profile d-flex align-items-center mb-4 ">
                                                <div class="mb-4 account-profile d-flex align-items-center ">
                                                    <div class="ap-img pro_img_wrapper">
                                                        <input id="file-upload" type="file" name="image" class="d-none"
                                                            accept="image/x-png,image/gif,image/jpeg"
                                                            onchange="uploadFile(this, 'profile-priviewer')">
                                                        <!-- Profile picture image-->
                                                        <label for="file-upload">
                                                            <img class="ap-img__main rounded wh-120 bg-lighter d-flex"
                                                                src="{{ isset($user) ? Storage::url($user->image) : asset('public/assets/img/upload-file-140.png') }}"
                                                                alt="profile" id="profile-priviewer">
                                                            <span class="cross" id="remove_pro_pic">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="svg replaced-svg">
                                                                    <path
                                                                        d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z">
                                                                    </path>
                                                                    <circle cx="12" cy="13" r="4"></circle>
                                                                </svg>
                                                            </span>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="account-profile__title">
                                                    <h6 class="fs-15 ms-20 fw-500 text-capitalize">{{ $user->name }}</h6>
                                                    <p class="fs-15 ms-20 fw-500 text-capitalize">Admin</p>

                                                </div>
                                            </div>
                                            <div class="edit-profile__body">

                                                <div class="row">
                                                    <div class="col-xxl-6 form-group mb-25">
                                                        <label for="first_name">First Name</label>
                                                        <input type="text" name= "first_name" class="form-control"
                                                            id="first_name" placeholder="" value="{{ $user->name }}">
                                                    </div>

                                                    <div class="col-xxl-6 form-group mb-25">
                                                        <label for="name1">Last Name</label>
                                                        <input type="text" class="form-control" id="name1"
                                                            placeholder="Clayton">
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-xxl-6 form-group mb-25">
                                                        <label for="email">Email</label>
                                                        <input type="email" name="email" class="form-control"
                                                            id="email" placeholder="sample@email.com"
                                                            value="{{ $user->email }}">
                                                    </div>
                                                    <div class="col-xxl-6 form-group mb-25">
                                                        <label for="phone">phone number</label>
                                                        <input type="tel" name="phone" class="form-control"
                                                            id="phone" placeholder="+440 2546 5236"
                                                            value="{{ $user->phone }}">
                                                    </div>
                                                </div>

                                                {{-- <div class="form-group mb-25">
                                                    <div class="countryOption">
                                                        <label for="countryOption">
                                                            Select Timezone
                                                        </label>
                                                        <select class="js-example-basic-single js-states form-control select2-hidden-accessible" id="countryOption" data-select2-id="countryOption" tabindex="-1" aria-hidden="true">
                                                            <option value="JAN" data-select2-id="2">Asia/Dhaka UTC +06.00</option>
                                                        </select><span class="select2 select2-container select2-container--default" dir="ltr" data-select2-id="1" style="width: 507.656px;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-countryOption-container"><span class="select2-selection__rendered" id="select2-countryOption-container" role="textbox" aria-readonly="true" title="Asia/Dhaka UTC +06.00"><span class="select2-selection__clear" title="Remove all items" data-select2-id="3">×</span>Asia/Dhaka UTC +06.00</span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
                                                    </div>
                                                </div>
                                                 --}}
                                                <div
                                                    class="button-group d-flex pt-sm-25 justify-content-md-end justify-content-start ">
                                                    <button
                                                        class="btn btn-primary btn-default btn-squared text-capitalize radius-md shadow2 btn-sm">Save
                                                        Profile
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>


                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="v-pills-profile" role="tabpanel"
                            aria-labelledby="v-pills-profile-tab">
                            <div class="row justify-content-center">
                                <div class="col-xxl-6 col-10">
                                    <div class="mt-40 mb-50">
                                        <div class="edit-profile__body">
                                            <form method="POST"
                                                action="{{ route('instructor.profile_update_password', app()->getLocale()) }}">
                                                @csrf
                                                @method('PUT')
                                                <div class="form-group mb-15">
                                                    <label for="password-field">password</label>
                                                    <div class="position-relative">
                                                        <input id="password-field" type="text" class="form-control"
                                                            name="password" placeholder="Password"
                                                            aria-autocomplete="list">
                                                        <span toggle="#password-field"
                                                            class="uil uil-eye-slash text-lighten fs-15 field-icon toggle-password2 uil-eye"></span>
                                                    </div>
                                                </div>
                                                <div class="form-group mb-15">
                                                    <label for="password-field">Confirm Password</label>
                                                    <div class="position-relative">
                                                        <input id="password-field" type="text" class="form-control"
                                                            name="confirm_password" placeholder="Password"
                                                            aria-autocomplete="list">
                                                        <span toggle="#password-field"
                                                            class="uil uil-eye-slash text-lighten fs-15 field-icon toggle-password2 uil-eye"></span>
                                                    </div>
                                                </div>
                                                <div
                                                    class="button-group d-flex pt-20 justify-content-md-end justify-content-start">
                                                    </button>
                                                    <button
                                                        class="btn btn-primary btn-default btn-squared text-capitalize radius-md shadow2">Save
                                                        Password
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
