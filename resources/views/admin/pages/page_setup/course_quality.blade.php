@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="p-4 mt-4">
            <div class="landing-page-section mt-2">
                <div class="row">
                    <div>
                        <h4 class="float-start">Course Qualities</h4>
                        <a href="{{ url()->previous() }}" class="btn btn-primary float-end ms-4">
                        {{ trans('back') }}
                        </a>
                        <button onclick="handleNumberOfCourseQlty()" type="button"
                            class="btn btn-primary btn-default btn-squared text-capitalize float-end">
                            + {{ trans('add_new') }}
                        </button>
                    </div>
                </div>
            </div>

            <div id="add_course_quality"></div>
            <div id="show_course_quality"></div>


        </div>
    </div>
@endsection

@push('script')
    <script>
        let numberOfCourseQlty = 0;

        function generateHappySectionContent() {
            return `
        <div id="${'store-happy-student-'+ numberOfCourseQlty}" class="card p-4 mt-4">
        <div class="row">
            <h5 class="modal-title" id="exampleModalLabel">{{ trans('add_course_quality') }}</h5>
        </div>
        <div class="row">
            <input type="hidden" name="course_quality_section" value="course_quality_section">
            <input type="hidden" name="course_section" value="course_section">

            <div class="mt-2 row gx-2 mb-50">
                <div class=" col-md-12">
                    <div class="overview-content w-100">
                        <div class="card-body p-25 ">
                            <div class="px-20 add-product__body px-sm-40">
                                <div class="col-xxl-6 form-group mb-25">
                                    <label for="name2">{{ trans('course_quality_title') }}</label>
                                    <input id="${'course_quality_section_title'+ numberOfCourseQlty}" name="course_quality_section_title" type="text"
                                        class="form-control"
                                        placeholder="{{ trans('enter_course_quality_title') }}"
                                        value="">
                                </div>
                                <div class="col-xxl-6 form-group mb-25">
                                    <label for="name2">{{ trans('title') }}</label>
                                    <input id="${'course_title'+ numberOfCourseQlty}" name="course_title" type="text" class="form-control"
                                        placeholder="{{ trans('enter_title') }}">
                                </div>

                                <div class="form-group">
                                    <label for="phoneNumber5">{{ trans('sub_title') }}</label>
                                    <textarea id="${'course_sub_title'+ numberOfCourseQlty}" name="course_sub_title" class="form-control" placeholder="{{ trans('enter_sub_title') }}"></textarea>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <div>{{ trans('course_section_cover_image') }}</div>
                                        <div class="mb-4 account-profile">
                                            <div class="ap-img pro_img_wrapper">
                                                <input id="${'course-cover-image' + numberOfCourseQlty}" type="file" name="course_cover_image" class="d-none" accept="image/x-png,image/gif,image/jpeg" onchange="uploadFile(this, 'course-cover-previewer')">
                                                <!-- Profile picture image -->
                                                <label style="position: relative">
                                                    <img class="rounded ap-img__main wh-300 bg-lighter d-flex" src="{{ asset('public/assets/img/topsection.jpeg') }}" alt="cover" id="course-cover-previewer">
                                                    <span class="cross remove_pro_pic" onclick="triggerFileInputClick('${'course-cover-image' + numberOfCourseQlty}')">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="svg replaced-svg">
                                                            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                                                            <circle cx="12" cy="13" r="4"></circle>
                                                        </svg>
                                                    </span>
                                                </label>
                                            </div>
                                            <div class="account-profile__title">
                                                <p class="fs-15 ms-20 fw-500 text-capitalize">{{ trans('image_format_jpg_png_jpeg_gif_image_size_maximum_size_2_mb_image_ratio_1:1') }}</p>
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
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trans('close') }}</button>
            <button type="submit" class="btn btn-primary" onclick="submitForm()">{{ trans('save_changes') }}</button>
        </div>
    </div>`
        }


        function handleNumberOfCourseQlty() {
            numberOfCourseQlty++;

            let injectElementOnId = document.getElementById('add_course_quality');
            injectElementOnId.innerHTML += generateHappySectionContent(numberOfCourseQlty);
        }

        function generateCourseQualityContent(courseQualityData, id) {
            return `
            <div class="card p-4 mt-4">
        <div class="row">
            <h5 class="modal-title" id="exampleModalLabel">{{ trans('course_quality') }}</h5>
        </div>
        <div class="row">
            <input type="hidden" name="course_quality_section" value="course_quality_section">
            <input type="hidden" name="course_section" value="course_section">

            <div class="mt-2 row gx-2 mb-50">
                <div class=" col-md-12">
                    <div class="overview-content w-100">
                        <div class="card-body p-25 ">
                            <div class="px-20 add-product__body px-sm-40">
                                <div class="col-xxl-6 form-group mb-25">
                                    <label for="name2"{{ trans('course_quality_title') }}</label>
                                    <input type="text"
                                        class="form-control"
                                        placeholder="{{ trans('enter_course_quality_title') }}"
                                        value="${courseQualityData.course_quality_section_title}">
                                </div>
                                <div class="col-xxl-6 form-group mb-25">
                                    <label for="name2">{{ trans('title') }}</label>
                                    <input type="text" class="form-control"
                                       placeholder="{{ trans('enter_title') }}" value="${courseQualityData.course_quality_section_title}">
                                </div>
                                <div class="form-group">
                                    <label for="phoneNumber5">{{ trans('sub_title') }}</label>
                                    <textarea class="form-control" placeholder="{{ trans('enter_sub_title') }}">${courseQualityData.course_sub_title}</textarea>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <div>{{ trans('course_section_cover_image') }}</div>
                                        <div class="mb-4 account-profile">
                                            <div class="ap-img pro_img_wrapper">
                                                <!-- Profile picture image-->
                                                <label for="file-upload">
                                                    <img class="rounded ap-img__main wh-300 bg-lighter d-flex"
                                                        src="/storage/${courseQualityData . course_cover_image}"
                                                        alt="cover">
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
        </div>
        <div class="modal-footer">
            <button onclick="deleteCourseQuality('${id}')"  type="submit" class="btn btn-danger">{{ trans('delete') }}</button>
        </div>
    </div>`;
        }

        function submitForm() {
            var form = '#store-happy-student-' + numberOfCourseQlty;
            var course_quality_section_title = $('#course_quality_section_title' + numberOfCourseQlty).val();
            var course_title = $('#course_title' + numberOfCourseQlty).val();
            var course_sub_title = $('#course_sub_title' + numberOfCourseQlty).val();
            var course_cover_image_input = $('#course-cover-image' + numberOfCourseQlty)[0];

            if (course_cover_image_input.files.length > 0) {
                var course_cover_image = course_cover_image_input.files[0];

                var formData = new FormData();
                formData.append('course_quality_section_title', course_quality_section_title);
                formData.append('course_title', course_title);
                formData.append('course_sub_title', course_sub_title);
                formData.append('course_cover_image', course_cover_image);

                $.ajax({
                    url: "{{ route('landing_page_course_quality_section.store', ['language' => app()->getLocale()]) }}",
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
                            fetchAndDisplayCourseQuality();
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

        function fetchAndDisplayCourseQuality() {
            $.ajax({
                url: "{{ route('landing_page_course_quality.json', ['language' => app()->getLocale()]) }}",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (Array.isArray(data.course_quality_section)) {
                        data.course_quality_section.forEach((courseQuality, index) => {
                            let injectElementOnId = $('#show_course_quality');
                            injectElementOnId.append(generateCourseQualityContent(courseQuality,
                                index));
                        });
                    } else {
                        console.error('Data is not an array:', data);
                    }
                },
                error: function(error) {
                    console.error('Error fetching data:', error);
                }
            });
        };

        function deleteCourseQuality(id) {
            $.ajax({
                url: "{{ route('landing_page_configue_value.delete', ['language' => app()->getLocale()]) }}",
                type: 'DELETE',
                data: {
                    id: id,
                    'config_key': 'course_quality_section'
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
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
            fetchAndDisplayCourseQuality();
        });
    </script>
@endpush
