@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="p-4 mt-4">
            <div class="landing-page-section mt-2">
                <div class="row">
                    <div>
                        <h4 class="float-start">{{ trans('millions_of_happy_students_and_counting')}}</h4>
                        <a href="{{ url()->previous() }}" class="btn btn-primary float-end ms-4">
                        {{ trans('back') }}
                        </a>
                        <button onclick="handleNumberOfHappyStudents()" type="button"
                            class="btn btn-primary btn-default btn-squared text-capitalize float-end">
                            + {{ trans('add_new') }}
                        </button>
                    </div>
                </div>
            </div>
            <div id="add_happy_student"></div>
            <div id="show_happy_sections"></div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        let numberOfHappyStudents = 0;

        function createHappySectionContent() {
            return ` <div id="${'happy_student_'+numberOfHappyStudents}" class="card p-4 mt-4">
        <div class="row">
            <h5 class="modal-title" id="exampleModalLabel">{{ trans('add_happy_student') }}</h5>
        </div>
        <div class="row">
            <input type="hidden" name="happy_student" value="happy_student">
            <input type="hidden" name="happy_student_section_title" type="text">
            <div class="mt-2 row gx-2 mb-50">
                <div class="col-md-12">
                    <div class="overview-content w-100">
                        <div class="card-body p-25 ">
                            <div class="px-20 add-product__body px-sm-40">

                                <div class="col-xxl-6 form-group mb-25">
                                    <label for="name2">{{ trans('name') }}</label>
                                    <input name="happy_student_name" type="text" class="form-control"
                                    id="${'happy_student_name_'+numberOfHappyStudents}" placeholder="{{ trans('enter_name') }}">
                                </div>

                                <div class="form-group">
                                    <label for="phoneNumber5">{{ trans('description') }}</label>
                                    <textarea id="${'happy_student_description_'+numberOfHappyStudents}" name="happy_student_description" class="form-control"
                                        placeholder="{{ trans('enter_description') }}"></textarea>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <div>{{ trans('happy_student_section_cover_image') }}</div>
                                        <div class="mb-4 account-profile">
                                            <div class="ap-img pro_img_wrapper">
                                                <input id="${'happy_student_cover_image_'+numberOfHappyStudents}" type="file" name="happy_student_cover_image" class="d-none" accept="image/x-png,image/gif,image/jpeg"
                                                    onchange="uploadFile(this, 'cover-previewer')">
                                                <!-- Profile picture image-->
                                                <label for="file-upload" style="position: relative">
                                                    <img class="rounded ap-img__main wh-300 bg-lighter d-flex"
                                                        src="{{ asset('public/assets/img/topsection.jpeg') }}" alt="cover"
                                                        id="cover-previewer">
                                                    <span class="cross remove_pro_pic"
                                                        onclick="triggerFileInputClick('${'happy_student_cover_image_' + numberOfHappyStudents}')">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="svg replaced-svg">
                                                            <path
                                                                d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z">
                                                            </path>
                                                            <circle cx="12" cy="13" r="4">
                                                            </circle>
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
            <button type="submit" onclick="submitForm()" class="btn btn-primary">{{ trans('save_changes') }}</button>
        </div>
    </div>`
        }


        function handleNumberOfHappyStudents() {
            numberOfHappyStudents++;
            console.log(numberOfHappyStudents);

            let injectElementOnId = document.getElementById('add_happy_student');
            injectElementOnId.innerHTML += createHappySectionContent();
        }

        function happyStudentCard(happyStudent, index) {
            return `
            <div class="card p-4 mt-4">
        <div class="row">
            <h5 class="modal-title" id="exampleModalLabel">Happy Student</h5>
        </div>
        <div class="row">
            <input type="hidden" name="happy_student" value="happy_student">
            <input type="hidden" name="happy_student_section_title" type="text">
            <div class="mt-2 row gx-2 mb-50">
                <div class="col-md-12">
                    <div class="overview-content w-100">
                        <div class="card-body p-25 ">
                            <div class="px-20 add-product__body px-sm-40">

                                <div class="col-xxl-6 form-group mb-25">
                                    <label for="name2">Name</label>
                                    <input value="${happyStudent.happy_student_name}" name="happy_student_name" type="text" class="form-control" placeholder="name">
                                </div>

                                <div class="form-group">
                                    <label for="phoneNumber5">Description</label>
                                    <textarea value="${happyStudent.happy_student_description}" name="happy_student_description" class="form-control"
                                        placeholder="Enter Sub Title Here"></textarea>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <div>Best instructor section Section image</div>
                                        <div class="mb-4 account-profile">
                                            <div class="ap-img pro_img_wrapper">
                                                <!-- Profile picture image-->
                                                <label for="file-upload">
                                                    <img class="rounded ap-img__main wh-300 bg-lighter d-flex"
                                                        src="/storage/${happyStudent.happy_student_cover_image}" alt="cover"
                                                       >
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
            <button type="submit" onclick="deleteCourseQuality('${index}')" class="btn btn-danger">Delete</button>
        </div>
    </div>`;
        }

        function submitForm() {
            var form = '#happy_student_' + numberOfHappyStudents;
            var happy_student_name = $('#happy_student_name_' + numberOfHappyStudents).val();
            var happy_student_description = $('#happy_student_description_' + numberOfHappyStudents).val();
            var happy_student_cover_image = $('#happy_student_cover_image_' + numberOfHappyStudents)[0];

            if (happy_student_cover_image.files.length > 0) {
                var happy_student_cover_image_file = happy_student_cover_image.files[0];

                var formData = new FormData();
                formData.append('happy_student_name', happy_student_name);
                formData.append('happy_student_description', happy_student_description);
                formData.append('happy_student_cover_image', happy_student_cover_image_file);

                $.ajax({
                    url: "{{ route('landing_page_happy_student_section.store', ['language' => app()->getLocale()]) }}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success === true) {
                            toastr.success('Data saved successfully!');
                            fetchAndDisplayHappyStudents();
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
                toastr.error('Please select a cover image.');
            }
        }


        function fetchAndDisplayInstructor() {
            $.ajax({
                url: "{{ route('landing_page_settings_happy_student.json', ['language' => app()->getLocale()]) }}",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (Array.isArray(data.happy_student)) {
                        data.happy_student.forEach((happyStudent, index) => {
                            let injectElementOnId = $('#show_happy_sections');
                            injectElementOnId.append(happyStudentCard(
                                happyStudent, index));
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
                    'config_key': 'happy_student'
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
