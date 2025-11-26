@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">

                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">Landing Page</h4>
                        <div class="breadcrumb-action justify-content-center flex-wrap">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#"><i class="las la-home"></i>Pages</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Landing Page</li>
                                </ol>
                            </nav>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- ===========top section=============  -->
        {{-- <div class="card p-4">
            <div class="landing-page-section mt-2">
                <div class="row">
                    <h4>Top Section</h4>
                    <form action="{{ route('landing_page_settings.store', ['language' => app()->getLocale()]) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="top_section" value="top_section">
                        <div class="mt-2 row gx-2 mb-50">
                            <div class=" col-md-12">
                                <div class="overview-content w-100">
                                    <div class="card-body p-25 ">
                                        <div class="px-20 add-product__body px-sm-40">


                                            <div class="col-xxl-6 form-group mb-25">
                                                <label for="name2">Title</label>
                                                <input name="top_section_title" type="text" class="form-control"
                                                    id="top_section_title" placeholder="title"
                                                    value="{{ $top_section?->top_section_title }}">
                                            </div>

                                            <div class="form-group">
                                                <label for="phoneNumber5">Sub Title</label>
                                                <textarea name="top_section_sub_title" id="top_section_sub_title" class="form-control"
                                                    placeholder="Enter Sub Title Here">{{ $top_section?->top_section_sub_title }}</textarea>
                                            </div>


                                            <div class="col-xxl-6 form-group mb-25">
                                                <label for="name2">Google Play</label>
                                                <input name="top_section_google_play" type="text" class="form-control"
                                                    id="top_section_google_play" placeholder="google-play"
                                                    value="{{ $top_section?->top_section_google_play }}">
                                            </div>

                                            <div class="col-xxl-6 form-group mb-25">
                                                <label for="name2">Apple Store</label>
                                                <input name="top_section_apple_store" type="text" class="form-control"
                                                    id="top_section_apple_store" placeholder="apple-store"
                                                    value="{{ $top_section?->top_section_apple_store }}">
                                            </div>

                                            <div class="col-xxl-6 form-group mb-25">
                                                <label for="name2">Visit Website</label>
                                                <input name="top_section_visit_website" type="text" class="form-control"
                                                    id="top_section_visit_website" placeholder="visit website"
                                                    value="{{ $top_section?->top_section_visit_website }}">
                                            </div>

                                            <div class="col-xxl-6 form-group mb-25">
                                                <label for="name2">Learn With Button</label>
                                                <input name="top_section_learn_with_us" type="text" class="form-control"
                                                    id="top_section_learn_with_us" placeholder="learn with us"
                                                    value="{{ $top_section?->top_section_learn_with_us }}">
                                            </div>


                                            <div class="form-group row">
                                                <div class="col-md-12">
                                                    <div>Top Section image</div>
                                                    <div class="mb-4 account-profile">
                                                        <div class="ap-img pro_img_wrapper">
                                                            <input type="file" name="top_section_cover_image"
                                                                class="d-none" id="cover-image"
                                                                accept="image/x-png,image/gif,image/jpeg"
                                                                onchange="uploadFile(this, 'cover-previewer')">
                                                            <!-- Profile picture image-->
                                                            <label for="file-upload">
                                                                <img class="rounded ap-img__main wh-100 bg-lighter d-flex"
                                                                    src="{{ $top_section?->top_section_cover_image ? asset('storage/' . $top_section?->top_section_cover_image) : asset('public/assets/img/topsection.jpeg') }}"
                                                                    alt="cover" id="cover-previewer">
                                                                <span class="cross remove_pro_pic"
                                                                    onclick="triggerFileInputClick('cover-image')">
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
                                                            <p class="fs-15 ms-20 fw-500 text-capitalize">Image
                                                                format - jpg png jpeg
                                                                gif image
                                                                size - maximum size 2 MB Image Ratio - 1:1</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                            <div
                                                class="mt-40 button-group add-product-btn d-flex justify-content-sm-end justify-content-center">

                                                <button
                                                    class="btn btn-primary btn-default btn-squared text-capitalize">submit
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </form>
                </div>
            </div>
        </div> --}}
        <!-- ===========get help & support section=============  -->
        {{-- <div class="card p-4 mt-4">
            <div class="landing-page-section mt-2">
                <div class="row">
                    <h4>Get Help And Support Section</h4>
                    <form action="{{ route('landing_page_settings.store', ['language' => app()->getLocale()]) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="support_section" value="support_section">
                        <div class="mt-2 row gx-2 mb-50">
                            <div class=" col-md-12">
                                <div class="overview-content w-100">
                                    <div class="card-body p-25 ">
                                        <div class="px-20 add-product__body px-sm-40">


                                            <div class="col-xxl-6 form-group mb-25">
                                                <label for="name2">Title</label>
                                                <input name="support_section_title" type="text" class="form-control"
                                                    id="support_section_title" placeholder="title"
                                                    value="{{ $support_section?->support_section_title }}">
                                            </div>

                                            <div class="form-group">
                                                <label for="phoneNumber5">Sub Title</label>
                                                <textarea name="support_section_sub_title" id="support_section_sub_title" class="form-control"
                                                    placeholder="Enter Sub Title Here">{{ $support_section?->support_section_sub_title }}</textarea>
                                            </div>

                                            <div class="form-group row">
                                                <div class="col-md-12">
                                                    <div>Top Section image</div>
                                                    <div class="mb-4 account-profile">
                                                        <div class="ap-img pro_img_wrapper">
                                                            <input type="file" name="support_section_cover_image"
                                                                class="d-none" id="support_section_cover_image"
                                                                accept="image/x-png,image/gif,image/jpeg"
                                                                onchange="uploadFile(this, 'support-section-cover-previewer')">
                                                            <!-- Profile picture image-->
                                                            <label for="file-upload">
                                                                <img class="rounded ap-img__main wh-300 bg-lighter d-flex"
                                                                    src="{{ $support_section?->support_section_cover_image ? asset('storage/' . $support_section?->support_section_cover_image) : asset('public/assets/img/topsection.jpeg') }}"
                                                                    alt="cover" id="support-section-cover-previewer">
                                                                <span class="cross remove_pro_pic"
                                                                    onclick="triggerFileInputClick('support_section_cover_image')">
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
                                                            <p class="fs-15 ms-20 fw-500 text-capitalize">Image
                                                                format - jpg png jpeg
                                                                gif image
                                                                size - maximum size 2 MB Image Ratio - 1:1</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                            <div
                                                class="mt-40 button-group add-product-btn d-flex justify-content-sm-end justify-content-center">

                                                <button
                                                    class="btn btn-primary btn-default btn-squared text-capitalize">submit
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </form>
                </div>
            </div>
        </div> --}}

        <!-- ===========course qualities section=============  -->
        {{-- <div class="card p-4 mt-4">
            <div class="landing-page-section mt-2">
                <div class="row">
                    <div>
                        <h4 class="float-start">Course Qualities Section</h4>

                        <button type="button" class="btn btn-primary btn-default btn-squared text-capitalize float-end"
                            data-bs-toggle="modal" data-bs-target="#exampleModal">
                            + Add New
                        </button>
                    </div>
                    <form action="{{ route('landing_page_settings.store', ['language' => app()->getLocale()]) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="course_quality_section" value="course_quality_section">
                        <div class="mt-2 row gx-2 mb-50">
                            <div class=" col-md-12">
                                <div class="overview-content w-100">
                                    <div class="card-body p-25 ">
                                        <div class="px-20 add-product__body px-sm-40">


                                            <div class="col-xxl-6 form-group mb-25">
                                                <label for="name2">Title</label>
                                                <input name="course_quality_section_title" type="text"
                                                    class="form-control" id="course_quality_section_title"
                                                    placeholder="title"
                                                    value="{{ $course_quality_section?->course_quality_section_title }}">
                                            </div>


                                            <div
                                                class="mt-40 button-group add-product-btn d-flex justify-content-sm-end justify-content-center">

                                                <button
                                                    class="btn btn-primary btn-default btn-squared text-capitalize">submit
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </form>
                </div>
            </div>

            <!-- courses display here -->
            <div class="row">
                @if ($course_section != null)
                    @foreach ($course_section as $course)
                        <div class="col-md-4">
                            <div class="card" style="width: 18rem;">
                                <div class="card-body ">
                                    <h5 class="card-title text-center">{{ $course->course_title }}</h5>
                                    <p class="card-text text-center">{{ $course->course_sub_title }}</p>
                                    <img src="{{ asset('storage/' . $course->course_cover_image) }}" class="card-img-top"
                                        alt="..." width="50%" height="50%">
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

            </div>
            <!-- courses display here -->


            <!-- Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('landing_page_settings.store', ['language' => app()->getLocale()]) }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Add Course Quality</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">

                                <input type="hidden" name="course_quality_section" value="course_quality_section">
                                <input type="hidden" name="course_section" value="course_section">

                                <div class="mt-2 row gx-2 mb-50">
                                    <div class=" col-md-12">
                                        <div class="overview-content w-100">
                                            <div class="card-body p-25 ">
                                                <div class="px-20 add-product__body px-sm-40">

                                                    <div class="col-xxl-6 form-group mb-25">
                                                        <label for="name2">Title</label>
                                                        <input name="course_title" type="text" class="form-control"
                                                            id="course_title" placeholder="title">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="phoneNumber5">Sub Title</label>
                                                        <textarea name="course_sub_title" id="course_sub_title" class="form-control" placeholder="Enter Sub Title Here"></textarea>
                                                    </div>


                                                    <div class="form-group row">
                                                        <div class="col-md-12">
                                                            <div>Course Section image</div>
                                                            <div class="mb-4 account-profile">
                                                                <div class="ap-img pro_img_wrapper">
                                                                    <input type="file" name="course_cover_image"
                                                                        class="d-none" id="course-cover-image"
                                                                        accept="image/x-png,image/gif,image/jpeg"
                                                                        onchange="uploadFile(this, 'course-cover-previewer')">
                                                                    <!-- Profile picture image-->
                                                                    <label for="file-upload">
                                                                        <img class="rounded ap-img__main wh-300 bg-lighter d-flex"
                                                                            src="asset('public/assets/img/topsection.jpeg')"
                                                                            alt="cover" id="course-cover-previewer">
                                                                        <span class="cross remove_pro_pic"
                                                                            onclick="triggerFileInputClick('course-cover-image')">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="24" height="24"
                                                                                viewBox="0 0 24 24" fill="none"
                                                                                stroke="currentColor" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                class="svg replaced-svg">
                                                                                <path
                                                                                    d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z">
                                                                                </path>
                                                                                <circle cx="12" cy="13"
                                                                                    r="4">
                                                                                </circle>
                                                                            </svg>
                                                                        </span>
                                                                    </label>
                                                                </div>
                                                                <div class="account-profile__title">
                                                                    <p class="fs-15 ms-20 fw-500 text-capitalize">Image
                                                                        format - jpg png jpeg
                                                                        gif image
                                                                        size - maximum size 2 MB Image Ratio - 1:1</p>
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
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save changes</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div> --}}

        <!-- ===========Instructors section=============  -->
        <div class="card p-4 mt-4">
            <div class="landing-page-section mt-2">
                <div class="row">
                    <div>
                        <h4 class="float-start">Instructors Section</h4>

                        <button type="button" class="btn btn-primary btn-default btn-squared text-capitalize float-end"
                            data-bs-toggle="modal" data-bs-target="#courseModal">
                            + Add New
                        </button>
                    </div>
                    <form action="{{ route('landing_page_settings.store', ['language' => app()->getLocale()]) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="instructor_section" value="instructor_section">
                        <div class="mt-2 row gx-2 mb-50">
                            <div class=" col-md-12">
                                <div class="overview-content w-100">
                                    <div class="card-body p-25 ">
                                        <div class="px-20 add-product__body px-sm-40">


                                            <div class="col-xxl-6 form-group mb-25">
                                                <label for="name2">Title</label>
                                                <input name="instructor_section_title" type="text" class="form-control"
                                                    id="instructor_section_title" placeholder="title"
                                                    value="{{ $instructor_section?->instructor_section_title }}">
                                            </div>

                                            <div class="form-group">
                                                <label for="phoneNumber5">Sub Title</label>
                                                <textarea name="instructor_section_sub_title" id="instructor_section_sub_title" class="form-control"
                                                    placeholder="Enter Sub Title Here">{{ $instructor_section?->instructor_section_sub_title }}</textarea>
                                            </div>


                                            <div
                                                class="mt-40 button-group add-product-btn d-flex justify-content-sm-end justify-content-center">

                                                <button
                                                    class="btn btn-primary btn-default btn-squared text-capitalize">submit
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </form>
                </div>
            </div>

            <!-- instructors display here -->
            <div class="row">
                @if ($best_instructor_section != null)
                    @foreach ($best_instructor_section as $instructor)
                        <div class="col-md-4">
                            <div class="card" style="width: 18rem;">
                                <div class="card-body ">
                                    <h5 class="card-title text-center">{{ $instructor->best_instructor_name }}</h5>
                                    <p class="card-text text-center">{{ $instructor->best_instructor_designation }}</p>
                                    <img src="{{ asset('storage/' . $instructor->best_instructor_section_cover_image) }}"
                                        class="card-img-top" alt="..." width="50%" height="50%">
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

            </div>
            <!-- instructors display here -->

            <!-- Modal -->
            <div class="modal fade" id="courseModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('landing_page_settings.store', ['language' => app()->getLocale()]) }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Add Best Instructor</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">

                                <input type="hidden" name="best_instructor_section" value="best_instructor_section">

                                <div class="mt-2 row gx-2 mb-50">
                                    <div class=" col-md-12">
                                        <div class="overview-content w-100">
                                            <div class="card-body p-25 ">
                                                <div class="px-20 add-product__body px-sm-40">

                                                    <div class="col-xxl-6 form-group mb-25">
                                                        <label for="name2">Name</label>
                                                        <input name="best_instructor_name" type="text"
                                                            class="form-control" id="best_instructor_name"
                                                            placeholder="name">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="phoneNumber5">Designation</label>
                                                        <textarea name="best_instructor_designation" id="best_instructor_designation" class="form-control"
                                                            placeholder="Enter Sub Title Here"></textarea>
                                                    </div>


                                                    <div class="form-group row">
                                                        <div class="col-md-12">
                                                            <div>Best instructor section Section image</div>
                                                            <div class="mb-4 account-profile">
                                                                <div class="ap-img pro_img_wrapper">
                                                                    <input type="file"
                                                                        name="best_instructor_section_cover_image"
                                                                        class="d-none"
                                                                        id="best_instructor_section-cover-image"
                                                                        accept="image/x-png,image/gif,image/jpeg"
                                                                        onchange="uploadFile(this, 'best_instructor_section-cover-previewer')">
                                                                    <!-- Profile picture image-->
                                                                    <label for="file-upload">
                                                                        <img class="rounded ap-img__main wh-300 bg-lighter d-flex"
                                                                            src="asset('public/assets/img/topsection.jpeg')"
                                                                            alt="cover"
                                                                            id="best_instructor_section-cover-previewer">
                                                                        <span class="cross remove_pro_pic"
                                                                            onclick="triggerFileInputClick('best_instructor_section-cover-image')">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="24" height="24"
                                                                                viewBox="0 0 24 24" fill="none"
                                                                                stroke="currentColor" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                class="svg replaced-svg">
                                                                                <path
                                                                                    d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z">
                                                                                </path>
                                                                                <circle cx="12" cy="13"
                                                                                    r="4">
                                                                                </circle>
                                                                            </svg>
                                                                        </span>
                                                                    </label>
                                                                </div>
                                                                <div class="account-profile__title">
                                                                    <p class="fs-15 ms-20 fw-500 text-capitalize">Image
                                                                        format - jpg png jpeg
                                                                        gif image
                                                                        size - maximum size 2 MB Image Ratio - 1:1</p>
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
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save changes</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

        <!-- ===========Register Instructors section=============  -->
        {{-- <div class="card p-4 mt-4">
            <div class="landing-page-section mt-2">
                <div class="row">
                    <h4>Register Instructors Section</h4>
                    <form action="{{ route('landing_page_settings.store', ['language' => app()->getLocale()]) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="register_instructor_section" value="register_instructor_section">
                        <div class="mt-2 row gx-2 mb-50">
                            <div class=" col-md-12">
                                <div class="overview-content w-100">
                                    <div class="card-body p-25 ">
                                        <div class="px-20 add-product__body px-sm-40">


                                            <div class="col-xxl-6 form-group mb-25">
                                                <label for="name2">Title</label>
                                                <input name="register_instructor_section_title" type="text"
                                                    class="form-control" id="register_instructor_section_title"
                                                    placeholder="title"
                                                    value="{{ $register_instructor_section?->register_instructor_section_title }}">
                                            </div>

                                            <div class="form-group">
                                                <label for="phoneNumber5">Sub Title</label>
                                                <textarea name="register_instructor_section_sub_title" id="register_instructor_section_sub_title"
                                                    class="form-control" placeholder="Enter Sub Title Here">{{ $register_instructor_section?->register_instructor_section_sub_title }}</textarea>
                                            </div>

                                            <div class="form-group">
                                                <label for="phoneNumber5">Register Instructor Button</label>
                                                <input name="register_instructor_section_button" type="text"
                                                    class="form-control" id="register_instructor_section_button"
                                                    placeholder="Register Instructor Button"
                                                    value="{{ $register_instructor_section?->register_instructor_section_button }}">
                                            </div>


                                            <div class="form-group row">
                                                <div class="col-md-12">
                                                    <div>Top Section image</div>
                                                    <div class="mb-4 account-profile">
                                                        <div class="ap-img pro_img_wrapper">
                                                            <input type="file"
                                                                name="register_instructor_section_cover_image"
                                                                class="d-none" id="regist-section-cover-image"
                                                                accept="image/x-png,image/gif,image/jpeg"
                                                                onchange="uploadFile(this, 'register-section-cover-previewer')">
                                                            <!-- Profile picture image-->
                                                            <label for="file-upload">
                                                                <img class="rounded ap-img__main wh-300 bg-lighter d-flex"
                                                                    src="{{ $register_instructor_section?->register_instructor_section_cover_image ? asset('storage/' . $register_instructor_section?->register_instructor_section_cover_image) : asset('public/assets/img/topsection.jpeg') }}"
                                                                    alt="cover" id="register-section-cover-previewer">
                                                                <span class="cross remove_pro_pic"
                                                                    onclick="triggerFileInputClick('regist-section-cover-image')">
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
                                                            <p class="fs-15 ms-20 fw-500 text-capitalize">Image
                                                                format - jpg png jpeg
                                                                gif image
                                                                size - maximum size 2 MB Image Ratio - 1:1</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                            <div
                                                class="mt-40 button-group add-product-btn d-flex justify-content-sm-end justify-content-center">

                                                <button
                                                    class="btn btn-primary btn-default btn-squared text-capitalize">submit
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </form>
                </div>
            </div>
        </div> --}}

        <!-- ===========Happy Students section=============  -->
        {{-- <div class="card p-4 mt-4">
            <div class="landing-page-section mt-2">
                <div class="row">
                    <div>
                        <h4 class="float-start">Happy student Section</h4>

                        <button type="button" class="btn btn-primary btn-default btn-squared text-capitalize float-end"
                            data-bs-toggle="modal" data-bs-target="#happyStudentModal">
                            + Add New
                        </button>
                    </div>
                    <form action="{{ route('landing_page_settings.store', ['language' => app()->getLocale()]) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="happy_student_section" value="happy_student_section">
                        <div class="mt-2 row gx-2 mb-50">
                            <div class=" col-md-12">
                                <div class="overview-content w-100">
                                    <div class="card-body p-25 ">
                                        <div class="px-20 add-product__body px-sm-40">


                                            <div class="col-xxl-6 form-group mb-25">
                                                <label for="name2">Title</label>
                                                <input name="happy_student_section_title" type="text"
                                                    class="form-control" id="happy_student_section_title"
                                                    placeholder="title"
                                                    value="{{ $happy_student_section?->happy_student_section_title }}">
                                            </div>


                                            <div
                                                class="mt-40 button-group add-product-btn d-flex justify-content-sm-end justify-content-center">

                                                <button
                                                    class="btn btn-primary btn-default btn-squared text-capitalize">submit
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </form>
                </div>
            </div>


            <!-- instructors display here -->
            <div class="row mt-0">
                @if ($happy_student != null)
                    @foreach ($happy_student as $student)
                        <div class="col-md-4">
                            <div class="card" style="width: 18rem;">
                                <div class="card-body ">
                                    <h5 class="card-title text-center">{{ $student->happy_student_name }}</h5>
                                    <p class="card-text text-center">{{ $student->happy_student_description }}</p>
                                    <img src="{{ asset('storage/' . $student->happy_student_cover_image) }}"
                                        class="card-img-top" alt="..." width="50%" height="50%">
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            <!-- instructors display here -->
            <!-- Happy students Modal -->
            <div class="modal fade" id="happyStudentModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('landing_page_settings.store', ['language' => app()->getLocale()]) }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Add Happy Student</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">

                                <input type="hidden" name="happy_student" value="happy_student">

                                <div class="mt-2 row gx-2 mb-50">
                                    <div class=" col-md-12">
                                        <div class="overview-content w-100">
                                            <div class="card-body p-25 ">
                                                <div class="px-20 add-product__body px-sm-40">

                                                    <div class="col-xxl-6 form-group mb-25">
                                                        <label for="name2">Name</label>
                                                        <input name="happy_student_name" type="text"
                                                            class="form-control" id="happy_student_name"
                                                            placeholder="name">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="phoneNumber5">Description</label>
                                                        <textarea name="happy_student_description" id="happy_student_description" class="form-control"
                                                            placeholder="Enter Sub Title Here"></textarea>
                                                    </div>


                                                    <div class="form-group row">
                                                        <div class="col-md-12">
                                                            <div>Best instructor section Section image</div>
                                                            <div class="mb-4 account-profile">
                                                                <div class="ap-img pro_img_wrapper">
                                                                    <input type="file" name="happy_student_cover_image"
                                                                        class="d-none" id="happy_student-cover-image"
                                                                        accept="image/x-png,image/gif,image/jpeg"
                                                                        onchange="uploadFile(this, 'happy_student-cover-previewer')">
                                                                    <!-- Profile picture image-->
                                                                    <label for="file-upload">
                                                                        <img class="rounded ap-img__main wh-300 bg-lighter d-flex"
                                                                            src="asset('public/assets/img/topsection.jpeg')"
                                                                            alt="cover"
                                                                            id="happy_student-cover-previewer">
                                                                        <span class="cross remove_pro_pic"
                                                                            onclick="triggerFileInputClick('happy_student-cover-image')">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="24" height="24"
                                                                                viewBox="0 0 24 24" fill="none"
                                                                                stroke="currentColor" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                class="svg replaced-svg">
                                                                                <path
                                                                                    d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z">
                                                                                </path>
                                                                                <circle cx="12" cy="13"
                                                                                    r="4">
                                                                                </circle>
                                                                            </svg>
                                                                        </span>
                                                                    </label>
                                                                </div>
                                                                <div class="account-profile__title">
                                                                    <p class="fs-15 ms-20 fw-500 text-capitalize">Image
                                                                        format - jpg png jpeg
                                                                        gif image
                                                                        size - maximum size 2 MB Image Ratio - 1:1</p>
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
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save changes</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
            <!-- End of Happy students Modal -->

        </div> --}}

    </div>
    <!-- Add New Student -->
@endsection
