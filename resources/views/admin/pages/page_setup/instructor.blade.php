@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="p-4 mt-4">
            <div class="landing-page-section mt-2">
                <div class="row">
                    <div>
                        <h4 class="float-start">{{ trans('meet_the_worlds_best_instructor') }}</h4>
                        <a href="{{ url()->previous() }}" class="btn btn-primary float-end ms-4">
                        {{ trans('back') }}
                        </a>
                        <button onclick="handleNumberOfInstructor()" type="button"
                            class="btn btn-primary btn-default btn-squared text-capitalize float-end" data-bs-toggle="modal"
                            data-bs-target="#happyStudentModal">
                            + {{ trans('add_new') }}
                        </button>
                    </div>
                </div>
            </div>

            <div id="add_instructior"></div>
            <div id="show_instructior"></div>


        </div>
    </div>
@endsection

@push('script')
    <script>
        let numberOfInstructor = 0;

        function createInstructorSectionContent() {
            return `<div id="${'create-instructor-' + numberOfInstructor}" class="card p-4 mt-4" >
                <div class="row">
                    <h5 class="modal-title" id="exampleModalLabel">{{ trans('add_instructor') }}</h5>
                </div>
                <input type="hidden" name="instructor_section" value="instructor_section">
                <div class="mt-2 row gx-2 mb-50">
                    <div class=" col-md-12">
                        <div class="overview-content w-100">
                            <div class="card-body p-25 ">
                                <div class="px-20 add-product__body px-sm-40">
                                    <div class="col-xxl-6 form-group mb-25">
                                        <label for="name2">{{ trans('meet_the_worlds_best_instructor') }}</label>
                                        <input name="instructor_section_title" type="text" class="form-control"
                                        id="${'instructor_section_title_' + numberOfInstructor}" placeholder="{{ trans('enter_instructor_name') }}"
                                            value="">
                                    </div>

                                    <div class="form-group">
                                        <label for="phoneNumber5">{{ trans('designation') }}</label>
                                        <input name="instructor_section_sub_title" type="text" class="form-control"
                                        id="${'instructor_section_sub_title_' + numberOfInstructor}"  placeholder="{{ trans('enter_designation') }}"
                                            value="">
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <div>{{ trans('image') }}</div>
                                            <div class="mb-4 account-profile">
                                                <div class="ap-img pro_img_wrapper">
                                                <input id="${'instructor-section-cover-image-' + numberOfInstructor}" type="file" name="course_cover_image" class="d-none" accept="image/x-png,image/gif,image/jpeg" onchange="uploadFile(this, 'course-cover-previewer')">
                                                <!-- Profile picture image -->
                                                <label style="position: relative">
                                                    <img class="rounded ap-img__main wh-300 bg-lighter d-flex" src="{{ asset('public/assets/img/topsection.jpeg') }}" alt="cover" id="course-cover-previewer">
                                                    <span class="cross remove_pro_pic" onclick="triggerFileInputClick('${'instructor-section-cover-image-' + numberOfInstructor}')">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="svg replaced-svg">
                                                            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                                                            <circle cx="12" cy="13" r="4"></circle>
                                                        </svg>
                                                    </span>
                                                </label>
                                            </div>
                                                <div class="account-profile__title">
                                                    <p class="fs-15 ms-20 fw-500 text-capitalize">{{ trans('size_700x430_pixels_file_support') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="mt-40 button-group add-product-btn d-flex justify-content-sm-end justify-content-center">
                                        <button onclick="submitForm()"
                                            class="btn btn-primary btn-default btn-squared text-capitalize">{{ trans('submit') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>`
        }


        function handleNumberOfInstructor() {
            numberOfInstructor++;
            console.log(numberOfInstructor);

            let injectElementOnId = document.getElementById('add_instructior');
            injectElementOnId.innerHTML += createInstructorSectionContent();
        }

        function instructorCard(instructor, index) {
            return `
            <div id="${'create-instructor-'+ numberOfInstructor}" class="card p-4 mt-4">
                <div class="row">
                    <h5 class="modal-title" id="exampleModalLabel">{{ trans('instructor') }}</h5>
                </div>
                <input type="hidden" name="instructor_section" value="instructor_section">
                <div class="mt-2 row gx-2">
                    <div class=" col-md-12">
                        <div class="overview-content w-100">
                            <div class="card-body p-25 ">
                                <div class="px-20 add-product__body px-sm-40">
                                    <div class="col-xxl-6 form-group mb-25">
                                        <label for="name2">{{ trans('meet_the_worlds_best_instructor') }}</label>
                                        <input value="${instructor.instructor_section_title}" name="instructor_section_title" type="text" class="form-control" placeholder="{{ trans('enter_instructor_name') }}" disable>
                                    </div>
                                    <div class="form-group">
                                        <label for="phoneNumber5"{{ trans('designation') }}</label>
                                        <input value="${instructor.instructor_section_sub_title}" name="instructor_section_sub_title" type="text" class="form-control" placeholder="{{ trans('enter_designation') }}" disable>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <div>{{ trans('image') }}</div>
                                            <div class="mb-4 account-profile">
                                                <div class="ap-img pro_img_wrapper">
                                                    <label for="file-upload">
                                                        <img class="rounded ap-img__main wh-300 bg-lighter d-flex"
                                                            src="/storage/${instructor.instructor_section_cover_image}"
                                                            alt="cover" id="instructor-section-cover-previewer">
                                                    </label>
                                                </div>
                                                <div class="account-profile__title">
                                                    <p class="fs-15 ms-20 fw-500 text-capitalize">{{ trans('size_700x430_pixels_file_support') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-40 button-group add-product-btn d-flex justify-content-sm-end justify-content-center">
                                        <button onclick="deleteCourseQuality('${index}')" class="btn btn-danger btn-default btn-squared text-capitalize">
                                        {{ trans('delete') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;
        }

        function submitForm() {
            var form = '#create-instructor-' + numberOfInstructor;
            var instructor_section_title = $('#instructor_section_title_' + numberOfInstructor).val();
            var instructor_section_sub_title = $('#instructor_section_sub_title_' + numberOfInstructor).val();
            var instructor_section_cover_image = $('#instructor-section-cover-image-' + numberOfInstructor)[0];
            console.log(instructor_section_title, instructor_section_sub_title, instructor_section_cover_image)
            if (instructor_section_cover_image.files.length > 0) {
                var register_section_image = instructor_section_cover_image.files[0];

                var formData = new FormData();
                formData.append('instructor_section_title', instructor_section_title);
                formData.append('instructor_section_sub_title', instructor_section_sub_title);
                formData.append('instructor_section_cover_image', register_section_image);

                $.ajax({
                    url: "{{ route('landing_page_instructor_section.store', ['language' => app()->getLocale()]) }}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            toastr.success('Data saved successfully!');
                            fetchAndDisplayInstructor();
                            //on success remove the form
                            $(form).remove();
                        } else {
                            toastr.error('An unexpected error occurred. Please try again later.');
                        }
                    },
                    error: function(error) {
                        console.error('Error:', error);
                        toastr.error('An unexpected error occurred. Please try again later.');
                    }
                });
            } else {
                toastr.error('Please select a course cover image.');
            }
        }

        function fetchAndDisplayInstructor() {
            $.ajax({
                url: "{{ route('landing_page_instructor.json', ['language' => app()->getLocale()]) }}",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log(data);
                    if (Array.isArray(data.instructor_section)) {
                        data.instructor_section.forEach((instructor, index) => {
                            let injectElementOnId = $('#show_instructior');
                            injectElementOnId.append(instructorCard(
                                instructor, index));
                        });
                    } else {
                        console.error('Data is not an array:', data);
                    }
                },
                error: function(error) {
                    console.error('Error fetching data:', error);
                }
            });
        }

        function deleteCourseQuality(id) {
            $.ajax({
                url: "{{ route('landing_page_configue_value.delete', ['language' => app()->getLocale()]) }}",
                type: 'DELETE',
                data: {
                    id: id,
                    'config_key': 'instructor_section'
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log(response, 'response')
                    if (response.success === true) {
                        toastr.success('Data deleted successfully!');
                        window.location.reload();
                        fetchAndDisplayCourseQuality();
                    } else {
                        toastr.error('An unexpected error occurred. Please try again later.');
                    }
                },
                error: function(error) {
                    console.error('Error:', error);
                    toastr.error('An unexpected error occurred. Please try again later.');
                }
            });
        };


        $(document).ready(function() {
            fetchAndDisplayInstructor();
        });
    </script>
@endpush
