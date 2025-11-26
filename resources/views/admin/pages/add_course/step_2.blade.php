@section('title', $title)
@section('description', $description)
@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">
                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('add-new-course') }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="px-20 border checkout wizard9 global-shadow pt-sm-50 py-30 mb-30 w-100">
            <div class="row justify-content-center">
                <div class="row justify-content-between">
                    <div class="col-lg-3">
                        <div class="checkout-progress-indicator border-color radius-md">
                            <div class="checkout-progress2">
                                <h5 class="mb-15">{{ trans('course-intro') }}</h5>
                                <div class="step completed" id="1">
                                    <span class="las la-check"></span>
                                    <a
                                        href="{{ isset($course->thumb) ? route('course.add_course', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                        {{ trans('what-will-learn') }}
                                    </a>
                                </div>
                                <div class="step current mb-50" id="2">
                                    <span></span>
                                    <span> {{ trans('course-requirements') }}</span>
                                </div>
                                <h5 class="mb-15">{{ trans('create-course-content') }}</h5>

                                <div class="step" id="3">
                                    <span></span>
                                    <a
                                        href="{{ isset($course->thumb) ? route('course.add_course.three', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                        {{ trans('course-information') }}
                                    </a>
                                </div>
                                <div class="step" id="4">
                                    <span></span>
                                    <a
                                        href="{{ isset($course->thumb) ? route('course.add_course.four', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                        {{ trans('course-curriculum') }}
                                    </a>
                                </div>
                                <div class="step" id="5">
                                    <span></span>
                                    <a
                                        href="{{ isset($course->thumb) ? route('course.add_course.five', ['language' => app()->getLocale(), 'course' => $course_id]) : '' }}">
                                        {{ trans('course-pricing') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div
                            class="pt-2 pb-0 shadow-none card checkout-shipping-form px-30 border-color mt-lg-0 mt-30 radius-md ">
                            <div class="p-0 card-body">
                                <div class="edit-profile__body">
                                    <form action="{{ $next_page_url }}" method="POST" id="course-form"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label
                                                for="exampleFormControlTextarea1">{{ trans("course_requirements") }}</label>
                                            <textarea name="requirements" class="form-control" id="exampleFormControlTextarea1" rows="3"
                                                placeholder="{{ trans('what-are-the-requirements-for-taking-this-course') }}">{{ isset($course->requirements) ? $course->requirements : '' }}</textarea>
                                        </div>

                                        <div class="mb-20 form-group">
                                            <label for="video-source">{{ trans('select_video_source') }}</label>
                                            <div class="video_source">
                                                <select class="js-example-basic-single js-states form-control create" id="video-source" name="video_source_type" data-select2-id="video_source" onchange="toggleVideoSource(this)">
                                                <option value="upload" {{ isset($course->intro) && $course->intro->video_source_type == 'upload' ? 'selected' : '' }}>
                                                {{ trans('upload') }}
                                                </option>
                                                <option value="youtube" {{ isset($course->intro) && $course->intro->video_source_type == 'youtube' ? 'selected' : '' }}>
                                                {{ trans('youtube') }}
                                                </option>
                                                <option value="vimeo" {{ isset($course->intro) && $course->intro->video_source_type == 'vimeo' ? 'selected' : '' }}>
                                                {{ trans('video_mp4_url') }}
                                                </option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="embed-responsive embed-responsive-16by9 ratio ratio-16x9" id="youtube-player" {!! isset($course->intro) && $course->intro->video_source_type == "youtube" ? 'style="width: 400px"' : 'style="display: none; width: 400px"' !!}>
                                            <iframe id="youtube-iframe" width="560" height="315" src="{{$course->intro ? $course->intro->video_link_path : ''}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                        </div>

                                        <div class="embed-responsive embed-responsive-16by9 ratio ratio-16x9" id="vimeo-player" {!! isset($course->intro) && $course->intro->video_source_type == "vimeo" ? 'style="width: 400px"' : 'style="display: none; width: 400px"' !!}>
                                            <iframe id="vimeo-iframe" src="{{$course->intro ? $course->intro->video_link_path : ''}}" width="640" height="360" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
                                        </div>
                                     
                                        <div class="dm-upload upload_section" id="upload_section"> 
                                            <div class="form-group dm-upload__button">
                                                <label class="d-block"
                                                    for="uploadVideo">{{ trans('upload-resource') }}</label>
                                                <div id="upload-player">
                                                    <img id="imagePreview" src=""
                                                        style="width: 100%; height: auto; display: none" alt="img" />
                                                    <video width="400" controls {!! isset($course->intro) && $course->intro->video_source_type == "upload" ? '' : 'style="display: none;"' !!} id="videoPreview"
                                                        src="{{ $course->intro ? Storage::url($course->intro->path) : '' }}"
                                                        controls>
                                                        {{ trans('your_browser_does_not_support_html5_video')}}
                                                    </video>
                                                    <div style="display: none" class="mt-3 progress" style="height: 25px">
                                                        <div class="progress-bar progress-bar-striped progress-bar-animated"
                                                            role="progressbar" aria-valuenow="75" aria-valuemin="0"
                                                            aria-valuemax="100" style="width: 75%; height: 100%">75%</div>
                                                    </div>
                                                </div>
                                                <input type="file" name="intro" class="form-control" id="browseFile">
                                            </div>
                                            <p>{{ trans('note_all_file_should_be_720p_and_less_than_2GB')}}</p>
                                        </div>

                                        <div class="mb-10 form-group link_section" id="link_section" style="display: none">
                                            <label for="lecture_link">{{ trans('lecture_link') }}</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control m-0" id="lecture_link" name="video_link_path" aria-describedby="link-update" placeholder="{{ trans('enter_lecture_link') }}" disabled>
                                                <button class="text-white btn btn-primary btn-default btn-squared text-capitalize" type="button" id="link-update" onclick="updateLink()">Upload</button>
                                            </div>
                                        </div>

                                        {{-- <div class="card">
                                        <div class="text-center card-header">
                                            <h5>{{ trans('upload_file')}}</h5>
                                        </div>

                                        <div class="card-body">
                                            <div id="upload-container" class="text-center">
                                                <button type="button" id="browseFile" class="btn btn-primary">{{ trans('browse_file')}}</button>
                                            </div>
                                            <div style="display: none" class="mt-3 progress" style="height: 25px">
                                                <div class="progress-bar progress-bar-striped progress-bar-animated"
                                                    role="progressbar" aria-valuenow="75" aria-valuemin="0"
                                                    aria-valuemax="100" style="width: 75%; height: 100%">75%</div>
                                            </div>
                                        </div>

                                        <div class="p-4 card-footer" style="display: none">
                                            <img id="imagePreview" src=""
                                                style="width: 100%; height: auto; display: none" alt="img" />
                                            <video id="videoPreview" src="" controls
                                                style="width: 100%; height: auto; display: none"></video>
                                        </div>
                                    </div> --}}

                                        <div>
                                            <h6 class="fw-500 mb-20">{{ trans('course_thumb') }}</h6>
                                        </div>
                                        <div class="mb-4 account-profile d-flex align-items-center ">
                                            <div class="ap-img pro_img_wrapper">
                                                <input id="file-upload" type="file" name="image" class="d-none"
                                                    accept="image/x-png,image/gif,image/jpeg"
                                                    onchange="uploadFile(this, 'profile-priviewer')">
                                                <!-- Profile picture image-->
                                                <label for="file-upload">
                                                    <img class="ap-img__main rounded wh-120 bg-lighter d-flex"
                                                        src="{{ isset($course->thumb) ? Storage::url($course->thumb) : asset('public/assets/img/upload-file-140.png') }}"
                                                        alt="profile" id="profile-priviewer">
                                                    <span class="cross" id="remove_pro_pic">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" class="svg replaced-svg">
                                                            <path
                                                                d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z">
                                                            </path>
                                                            <circle cx="12" cy="13" r="4"></circle>
                                                        </svg>
                                                    </span>
                                                </label>
                                            </div>
                                            <div class="account-profile__title">
                                                <p class="fs-15 ms-20 fw-500 text-capitalize">{{ trans('image_format_jpg_png_jpeg_gif_image_size_maximum_size_2_mb_image_ratio_1:1') }}</p>
                                            </div>
                                        </div>


                                    </form>
                                </div>
                            </div>
                        </div><!-- ends: .card -->
                        <div class="flex-wrap pt-40 button-group d-flex justify-content-end">
                            <a href="{{ $prev_page_url }}"
                                class="m-1 btn btn-primary opacity-75 btn-default btn-squared fw-400 text-capitalize"><i
                                    class="las la-arrow-left me-10"></i>{{ trans('previous') }}</a>
                            <button onclick="document.getElementById('course-form').submit();"
                                class="m-1 text-white btn btn-primary btn-default btn-squared text-capitalize">
                                {{ trans('save_next') }}<i class="ms-10 me-0 las la-arrow-right"></i></button>
                        </div>
                    </div><!-- ends: col -->
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script src="{{ asset('public/assets/js/resumable.min.js') }}"></script>
    <script type="text/javascript">
        let browseFile = $('#browseFile');
        let resumable = new Resumable({
            target: '{!! route('file-manager.upload', [
                'courseResource' => $course->intro,
                'course_id' => $course->id,
                'resourse_type' => 'course_intro',
                'language' => app()->getLocale(),
            ]) !!}',
            query: {
                _token: '{{ csrf_token() }}'
            },
            fileType: ['png', 'jpg', 'jpeg', 'mp4'],
            chunkSize: 1 * 1024 *
                1024, // default is 1*1024*1024, this should be less than your maximum limit in php.ini
            headers: {
                'Accept': 'application/json'
            },
            testChunks: false,
            throttleProgressCallbacks: 1,
        });

        resumable.assignBrowse(browseFile[0]);

        resumable.on('fileAdded', function(file) { // trigger when file picked
            showProgress();
            resumable.upload() // to actually start uploading.
        });

        resumable.on('fileProgress', function(file) { // trigger when file progress update
            updateProgress(Math.floor(file.progress() * 100));
        });

        resumable.on('fileSuccess', function(file, response) { // trigger when file upload complete
            response = JSON.parse(response)

            if (response.mime_type.includes("image")) {
                $('#imagePreview').attr('src', response.path + '/' + response.name).show();
            }

            if (response.mime_type.includes("video")) {
                $('#vimeo-player').hide();
                $('#youtube-player').hide();
                $('#upload-player').show();
                $('#videoPreview').attr('src', response.path + '/' + response.name).show();
            }

            $('.card-footer').show();
        });

        resumable.on('fileError', function(file, response) { // trigger when there is any error
            alert('file uploading error.')
        });

        let progress = $('.progress');

        function showProgress() {
            progress.find('.progress-bar').css('width', '0%');
            progress.find('.progress-bar').html('0%');
            progress.find('.progress-bar').removeClass('bg-success');
            progress.show();
        }

        function updateProgress(value) {
            progress.find('.progress-bar').css('width', `${value}%`)
            progress.find('.progress-bar').html(`${value}%`)

            if (value === 100) {
                progress.find('.progress-bar').addClass('bg-success');
            }
        }

        function hideProgress() {
            progress.hide();
        }

    function toggleVideoSource(element) {
        var $uploadSection = $('.upload_section');
        var $linkSection = $('.link_section');
        if ($(element).val() === 'upload') {
            $uploadSection.show();
            $linkSection.hide();
            $linkSection.find('input').prop('disabled', true);
            $uploadSection.find('input').prop('disabled', false);
        } else {
            $uploadSection.hide();
            $linkSection.show();
            $uploadSection.find('input').prop('disabled', true);
            $linkSection.find('input').prop('disabled', false);
        }
    }


    function updateLink() {
            var video_source = $('#video-source').val();
            var video_link = $('#lecture_link').val();
            // Make AJAX request to store the URL
            $.ajax({
                url: `{!! route('file-manager.store_link', [
                'courseResource' => $course->intro,
                'course_id' => $course->id,
                'resourse_type' => 'course_intro',
                'language' => app()->getLocale(),
            ]) !!}`,
                method: 'POST',
                data: {
                    video_link_path: video_link,
                    video_source_type: video_source,
                },
                success: function(response) {
                    // Handle success response
                    console.log(response.video_link_path);
                    if (video_source == 'youtube') {
                        $('#vimeo-player').hide();
                        $('#upload-player').hide();
                        $('#youtube-player').show();
                        $('#youtube-iframe').attr('src', response.video_link_path);
                    } else if (video_source == 'vimeo') {
                        $('#youtube-player').hide();
                        $('#upload-player').hide();
                        $('#vimeo-player').show();
                        $('#vimeo-iframe').attr('src', response.video_link_path);
                    }
                },
                error: function(xhr, status, error) {
                    // Handle error
                    console.error('Error storing URL:', error);
                }
            });
 
    };
</script>
@endpush