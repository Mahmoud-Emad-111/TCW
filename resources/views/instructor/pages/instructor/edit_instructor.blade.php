@section('title', $title)
@section('description', $description)
@extends('layout.instructor')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">

                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('edit-instructor') }}</h4>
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
                            <h6 class="fw-500">Instructor Information</h6>
                        </div>

                        <div class="add-product__body px-sm-40 px-20">
                            <div class="account-profile d-flex align-items-center mb-4 ">
                                <div class="ap-img pro_img_wrapper">
                                    <input id="file-upload" type="file" name="image" class="d-none">
                                    <!-- Profile picture image-->
                                    <label for="file-upload">
                                        <img class="ap-img__main rounded-circle wh-120 bg-lighter d-flex"
                                            id="profile-priviewer" src="{{ Storage::url($instructor->logo) }}"
                                            {{-- src="http://127.0.0.1:8000/assets/img/author/profile.png" --}} alt="profile">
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
                                    <p class="fs-15 ms-20 fw-500 text-capitalize">Profile Logo</p>

                                </div>
                            </div>
                            <form>
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input id="name" class="form-control" name="name"
                                        placeholder="Enter Company / Individual Name" value="{{ $instructor->name }}" />
                                </div>
                                <div class="form-group">
                                    <label for="phone">Phone</label>
                                    <input type="tel" id="phone" class="form-control" name="phone"
                                        placeholder="Enter Phone" value="{{ $instructor->phone }}" />
                                </div>

                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <textarea id="address" class="form-control" name="address" placeholder="Enter Address">{{ $instructor->address }}</textarea>
                                </div>



                                <div class="form-group">
                                    <div class="countryOption">
                                        <label for="countryOption">
                                            Identity Type
                                        </label>
                                        <select name="identity_type"
                                            class="js-example-basic-single js-states form-control select2-hidden-accessible mb-1"
                                            id="countryOption" data-select2-id="countryOption" tabindex="-1"
                                            aria-hidden="true">
                                            <option value="nid"
                                                {{ $instructor->contact_person->identity_type == 'nid' ? 'selected' : '' }}>
                                                NID
                                            </option>
                                            <option value="passport"
                                                {{ $instructor->contact_person->identity_type == 'passport' ? 'selected' : '' }}>
                                                Passport</option>
                                        </select>
                                        <input type="text" class="form-control" name="identity_number"
                                            placeholder="Enter Identity Number"
                                            value="{{ $instructor->contact_person->identity_number }}" />
                                    </div>
                                </div>

                                <div>
                                    <h6 class="fw-500 mb-20">Identity Image</h6>
                                </div>

                                <label for="upload" class="file-upload__label">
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
                                        <span class="pera">Upload File</span>

                                    </span>
                                </label>

                                <div class="form-group">
                                    <label for="facebook_url">Facebook</label>
                                    <input type="url" id="facebook_url" class="form-control"
                                        name="social_links[facebook_url]" placeholder="Enter facebook url"
                                        value="{{ isset($instructor->social_links['social_links']) ? $instructor->social_links['social_links'] : '' }}" />
                                </div>
                                <div class="form-group">
                                    <label for="twitter_url">Twitter</label>
                                    <input type="url" id="twitter_url" class="form-control"
                                        name="social_links[twitter_url]" placeholder="Enter twitter url"
                                        value="{{ isset($instructor->social_links['twitter_url']) ? $instructor->social_links['twitter_url'] : '' }}" />
                                </div>
                                <div class="form-group">
                                    <label for="linkedin_url">LinkedIn</label>
                                    <input type="url" id="linkedin_url" class="form-control"
                                        name="social_links[linkedin_url]" placeholder="Enter linkedin url"
                                        value="{{ isset($instructor->social_links['linkedin_url']) ? $instructor->social_links['linkedin_url'] : '' }}" />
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
                            <h6 class="fw-500">Contact Person</h6>
                        </div>
                        <div class="add-product__body px-sm-40 px-20">
                            <form>
                                <div class="form-group">
                                    <label for="name1">Name</label>
                                    <input type="text" name="user_name" class="form-control" id="name1"
                                        placeholder="red chair" value="{{ $instructor->contact_person->name }}">
                                </div>
                                <div class="form-group">
                                    <label for="phoneNumber5">phone number</label>
                                    <input type="tel" class="form-control" id="phoneNumber5"
                                        placeholder="+440 2546 5236" name="user_phone"
                                        value="{{ $instructor->contact_person->phone }}">
                                </div>
                                <div class="col-xxl-6 form-group mb-25">
                                    <label for="name2">Email</label>
                                    <input type="email" class="form-control" id="name2"
                                        placeholder="sample@email.com" name="email" value="{{ $instructor->email }}">
                                </div>


                            </form>
                        </div>

                        <div class="card-header">
                            <h6 class="fw-500">Account Information</h6>
                        </div>
                        <div class="add-product__body px-sm-40 px-20">
                            <form>

                                <div class=" form-group mb-25">
                                    <label for="name2">Email</label>
                                    <input type="email" class="form-control" id="name2" name="user_email"
                                        placeholder="sample@email.com" value="{{ $instructor->contact_person->email }}">
                                </div>

                                <div class="form-group mb-15">
                                    <label for="password-field">password</label>
                                    <div class="position-relative">
                                        <input id="password-field" type="text" class="form-control" name="password"
                                            placeholder="Password" aria-autocomplete="list">
                                        <span toggle="#password-field"
                                            class="uil uil-eye-slash text-lighten fs-15 field-icon toggle-password2 uil-eye"></span>
                                    </div>
                                </div>

                                <div class="form-group mb-15">
                                    <label for="password-field">Confirm Password</label>
                                    <div class="position-relative">
                                        <input id="confirm-password-field" type="text" class="form-control"
                                            name="confirm_password" placeholder="Confirm Password"
                                            aria-autocomplete="list">
                                        <span toggle="#password-field"
                                            class="uil uil-eye-slash text-lighten fs-15 field-icon toggle-password2 uil-eye"></span>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div
                            class="button-group add-product-btn d-flex justify-content-sm-end justify-content-center mt-40">
                            <button class="btn btn-light btn-default btn-squared fw-400 text-capitalize">cancel
                            </button>
                            <button class="btn btn-primary btn-default btn-squared text-capitalize" type="button"
                                onclick="register()">submit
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
                url: "{{ route('instructor.update_instructor', ['language' => app()->getLocale(), 'instructor' => $instructor->id]) }}",
                method: "post",
                processData: false,
                contentType: false,
                data: data,
                success: function(data) {
                    //success
                    toastr.success('Instructor added successfully');
                    setTimeout(function() {
                        location.href =
                            '{{ \Request::server('HTTP_REFERER') ?? route('instructor.instructor_list', ['language' => app()->getLocale()]) }}';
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
