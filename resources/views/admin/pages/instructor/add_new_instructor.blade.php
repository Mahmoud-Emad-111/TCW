@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">

                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('add-new-instructor') }}</h4>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row gx-2 mt-2 mb-50">
            <div class=" col-md-6">
                <div class="overview-content w-100">
                    <div class="card-body p-25 ">
                        <div class="card-header">
                            <h6 class="fw-500">{{ trans('instructor-information') }}</h6>
                        </div>

                        <div class="add-product__body px-sm-40 px-20">
                            <div class="account-profile d-flex align-items-center mb-4 ">
                                <div class="ap-img pro_img_wrapper">
                                    <input id="file-upload" type="file" name="image" class="d-none">
                                    <!-- Profile picture image-->
                                    <label for="file-upload">
                                        <img class="ap-img__main rounded-circle wh-120 bg-lighter d-flex"
                                            id="profile-priviewer" src="http://127.0.0.1:8000/assets/img/author/profile.png"
                                            alt="profile">
                                        <span class="cross" id="remove_pro_pic">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" class="svg replaced-svg">
                                                <path
                                                    d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z">
                                                </path>
                                                <circle cx="12" cy="13" r="4"></circle>
                                            </svg>
                                        </span>
                                    </label>
                                </div>
                                <div class="account-profile__title">
                                    <p class="fs-15 ms-20 fw-500 text-capitalize">{{ trans('profile_logo') }}</p>

                                </div>
                            </div>
                            <form>
                                <div class="form-group">
                                    <label for="name">{{ trans('name') }}</label>
                                    <input id="name" class="form-control" name="name"
                                        placeholder="{{ trans('enter_company_individual_name') }}" />
                                </div>
                                <div class="form-group">
                                    <label for="phone">{{ trans('phone') }}</label>
                                    <input type="tel" id="phone" class="form-control" name="phone"
                                        placeholder="{{ trans('enter_phone') }}" />
                                </div>

                                <div class="form-group">
                                    <label for="address">{{ trans('address') }}</label>
                                    <textarea id="address" class="form-control" name="address" placeholder="{{ trans('enter_address') }}"></textarea>
                                </div>



                                <div class="form-group">
                                    <div class="countryOption">
                                        <label for="identity_type">
                                        {{ trans('identity_type') }}
                                        </label>
                                        <select name="identity_type" class="form-select"
                                            aria-label="Default select example">
                                            <option selected="">{{ trans('nid') }}</option>
                                            <option value="1">{{ trans('passport') }}</option>
                                        </select>
                                        {{-- <select name="identity_type"
                                            class="js-example-basic-single js-states form-control select2-hidden-accessible mb-1"
                                            id="countryOption" data-select2-id="countryOption" tabindex="-1"
                                            aria-hidden="true">
                                            <option value="JAN" data-select2-id="2">NID</option>
                                            <option value="FBR">Passport</option>
                                        </select> --}}
                                        <input type="text" class="form-control" name="identity_number"
                                            placeholder="{{ trans('enter_identity_number') }}" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <h6 class="fw-500 mb-20">{{ trans('identity_image') }}</h6>
                                        <div class="mb-4 account-profile">
                                            <div class="ap-img pro_img_wrapper">
                                                <input id="identity_cover_image" type="file" name="identity_image"
                                                    class="d-none" accept="image/x-png,image/gif,image/jpeg"
                                                    onchange="uploadFile(this, 'cover-previewer')">
                                                <!-- Profile picture image-->
                                                <label for="cover-previewer" style="position: relative">
                                                    <img class="rounded ap-img__main wh-300 bg-lighter d-flex"
                                                        src="{{ asset('public/assets/img/topsection.jpeg') }}"
                                                        alt="cover" id="cover-previewer">
                                                    <span class="cross remove_pro_pic"
                                                        onclick="triggerFileInputClick('identity_cover_image')">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" class="svg replaced-svg">
                                                            <path
                                                                d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z">
                                                            </path>
                                                            <circle cx="12" cy="13" r="4">
                                                            </circle>
                                                        </svg>
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- <label for="upload" class="file-upload__label">
                                    <span class="upload-product-img px-10 d-block">
                                        <span class="file-upload">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" class="svg replaced-svg">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                <polyline points="17 8 12 3 7 8"></polyline>
                                                <line x1="12" y1="3" x2="12" y2="15">
                                                </line>
                                            </svg>
                                            <input id="upload" class="file-upload__input" type="file"
                                                name="identity_image">
                                        </span>
                                        <span class="pera">{{ trans('upload_file') }}</span>

                                    </span>
                                </label> --}}
                                upload
                                <div class="form-group">
                                    <label for="facebook_url">{{ trans('facebook') }}</label>
                                    <input type="url" id="facebook_url" class="form-control"
                                        name="social_links[facebook_url]" placeholder="{{ trans('enter_facebook_url') }}" />
                                </div>
                                <div class="form-group">
                                    <label for="twitter_url">{{ trans('twitter') }}</label>
                                    <input type="url" id="twitter_url" class="form-control"
                                        name="social_links[twitter_url]" placeholder="{{ trans('enter_twitter_url') }}" />
                                </div>
                                <div class="form-group">
                                    <label for="linkedin_url">{{ trans('linkedin') }}</label>
                                    <input type="url" id="linkedin_url" class="form-control"
                                        name="social_links[linkedin_url]" placeholder="{{ trans('enter_linkedin_url') }}" />
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class=" col-md-6">
                <div class="overview-content w-100">
                    <div class="card-body p-25 ">
                        <div class="card-header">
                            <h6 class="fw-500">{{ trans('contact_person') }}</h6>
                        </div>
                        <div class="add-product__body px-sm-40 px-20">
                            <form>
                                <div class="form-group">
                                    <label for="name1">{{ trans('name') }}</label>
                                    <input type="text" name="user_name" class="form-control" id="name1"
                                        placeholder="{{ trans('enter_name') }}">
                                </div>
                                <div class="form-group">
                                    <label for="phoneNumber5">{{ trans('phone') }}</label>
                                    <input type="tel" class="form-control" id="phoneNumber5"
                                        placeholder="{{ trans('enter_phone') }}" name="user_phone">
                                </div>
                                <div class="col-xxl-6 form-group mb-25">
                                    <label for="name2">{{ trans('email') }}</label>
                                    <input type="email" class="form-control" id="name2"
                                        placeholder="{{ trans('enter_email') }}" name="email">
                                </div>


                            </form>
                        </div>

                        <div class="card-header">
                            <h6 class="fw-500">{{ trans('account_information') }}</h6>
                        </div>
                        <div class="add-product__body px-sm-40 px-20">
                            <form>

                                <div class=" form-group mb-25">
                                    <label for="name2">{{ trans('email') }}</label>
                                    <input type="email" class="form-control" id="name2" name="user_email"
                                        placeholder="{{ trans('enter_email') }}">
                                </div>

                                <div class="form-group mb-15">
                                    <label for="password-field">{{ trans('password') }}</label>
                                    <div class="position-relative">
                                        <input id="password-field" type="text" class="form-control" name="password"
                                            placeholder="{{ trans('password') }}" aria-autocomplete="list">
                                        <span toggle="#password-field"
                                            class="uil uil-eye-slash text-lighten fs-15 field-icon toggle-password2 uil-eye"></span>
                                    </div>
                                </div>

                                <div class="form-group mb-15">
                                    <label for="password-field">{{ trans('confirm_password') }}</label>
                                    <div class="position-relative">
                                        <input id="confirm-password-field" type="text" class="form-control"
                                            name="confirm_password" placeholder="{{ trans('confirm_password') }}"
                                            aria-autocomplete="list">
                                        <span toggle="#password-field"
                                            class="uil uil-eye-slash text-lighten fs-15 field-icon toggle-password2 uil-eye"></span>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div
                            class="button-group add-product-btn d-flex justify-content-sm-end justify-content-center mt-40">
                            <button class="btn btn-light btn-default btn-squared fw-400 text-capitalize">{{ trans('cancel') }}
                            </button>
                            <button class="btn btn-primary btn-default btn-squared text-capitalize" type="button"
                                onclick="register()">{{ trans('submit') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('script')
    <script>
        document.querySelector("#file-upload").addEventListener("change", function(e) {
            ! function(t) {
                if (t.files && t.files[0]) {
                    let s = new FileReader;
                    s.onload = function(t) {
                        document.getElementById("profile-priviewer").src = t.target.result;
                    }, s.readAsDataURL(t.files[0])
                }
            }(this)
        });

        document
            .querySelector("#provide-information")
            .addEventListener("click", function(e) {
                e.preventDefault();
                document.querySelectorAll(".apply_box").forEach((item) => {
                    item.style.display = "none";
                });
                document.getElementById("contact-box").style.display = "block";
            });
        document.querySelector("#contact-back").addEventListener("click", function(e) {
            e.preventDefault();
            document.querySelectorAll(".apply_box").forEach((item) => {
                item.style.display = "none";
            });
            document.getElementById("information-box").style.display = "block";
        });
        document.querySelector("#contact-next").addEventListener("click", function(e) {
            e.preventDefault();
            document.querySelectorAll(".apply_box").forEach((item) => {
                item.style.display = "none";
            });
            document.getElementById("account-box").style.display = "block";
        });
        document.querySelector("#account-back").addEventListener("click", function(e) {
            e.preventDefault();
            document.querySelectorAll(".apply_box").forEach((item) => {
                item.style.display = "none";
            });
            document.getElementById("contact-box").style.display = "block";
        });

        function register() {

            var data = new FormData();

            //Form data
            var forms = $('form');
            $.each(forms, function(key, form) {
                let form_data = $(form).serializeArray();
                $.each(form_data, function(key, input) {
                    data.append(input.name, input.value);
                });
            })

            //File data
            data.append('image', $('input[name="image"]')[0].files[0]);
            data.append('identity_image', $('input[name="identity_image"]')[0].files[0]);
            // var file_data = $('input[name="identity_images"]')[0].files;
            // for (var i = 0; i < file_data.length; i++) {
            //     data.append("identity_images[]", file_data[i]);
            // }

            // //Custom data
            // data.append('key', 'value');

            $.ajax({
                url: "{{ route('admin.instructor.store-admin', ['language' => app()->getLocale()]) }}",
                method: "post",
                processData: false,
                contentType: false,
                data: data,
                success: function(data) {
                    //success
                    toastr.success('Instructor added successfully');
                    setTimeout(function() {
                        location.href =
                            '{{ \Request::server('HTTP_REFERER') ?? route('admin.instructor.instructor_list', ['language' => app()->getLocale()]) }}';
                    }, 2000);
                },
                error: function(e) {
                    //error
                    console.log(e.responseJSON.errors);
                    $.each(e.responseJSON.errors, function(key, value) {
                        toastr.error(value[0], Error, {
                            CloseButton: true,
                            ProgressBar: true
                        });
                    })
                }
            });
        }
    </script>
@endpush
