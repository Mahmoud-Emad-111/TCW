<form action="{{ route('instructor.course.lesson.update', ['language' => app()->getLocale(), 'lesson' => $lesson->id]) }}"
    method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @csrf
    <div class="mb-10">
        <h6 class="inline-block custom-margin">{{ $lesson->section?->topic }}</h6>
    </div>

    <div class="mb-10 form-group">
        <label for="name47">{{ trans('lecture-title') }}</label>
        <input type="text" class="form-control" value="{{ $lesson->lecture_title }}" name="lecture_title"
            placeholder="Enter New Lecture Title">
    </div>


    <div class="mb-20 form-group">
        <label for="lectureDescription">{{ trans('lecture-description') }}</label>
        <textarea class="form-control" name="lecture_description" rows="3" placeholder="Enter Lecture Description">{{ $lesson->lecture_description }}</textarea>
    </div>

    

    <div class="mb-20 form-group">
        <label for="video-source">{{ trans('select_video_source') }}</label>
        <div class="video_source">
            <select class="js-example-basic-single js-states form-control video-source edit" id="video-source" name="video_source_type" data-select2-id="video_source" onchange="toggleVideoSource(this)">
                <option value="upload" {{ $lesson->video_resource->video_source_type == 'upload' ? 'selected' : '' }}>
                {{ trans('upload') }}
                </option>
                <!-- <option value="youtube" {{ $lesson->video_resource->video_source_type == 'youtube' ? 'selected' : '' }}>
                {{ trans('youtube') }}
                </option>
                <option value="vimeo" {{ $lesson->video_resource->video_source_type == 'vimeo' ? 'selected' : '' }}>
                {{ trans('vimeo') }}
                </option> -->
                <option value="video_mp4_url" {{ $lesson->video_resource->video_source_type == 'video_mp4_url' ? 'selected' : '' }}>
                    {{ trans('video_mp4_url') }}
                </option>
            </select>
        </div>
    </div>

    @if ($lesson->video_resource->video_source_type == "youtube")
    <div class="embed-responsive embed-responsive-16by9 w-100 ratio ratio-16x9">
        <iframe width="560" height="315" src="{{$lesson->video_resource->video_link_path}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
    </div>
    @elseif ($lesson->video_resource->video_source_type == "vimeo")
    <div class="embed-responsive embed-responsive-16by9 w-100 ratio ratio-16x9">
        <iframe src="{{$lesson->video_resource->video_link_path}}" width="640" height="360" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
    </div>
    @endif

    <div class="dm-upload upload_section" id="upload_section">
        <div class="form-group dm-upload__button">
            <label class="d-block" for="uploadVideo">{{ trans('upload-video') }}</label>
            @if ($lesson->video_resource->video_source_type == "upload")
            <img id="imagePreview" src="" style="width: 100%; height: auto; display: none" alt="img" />
            <video class="w-100" width="400" controls {!! !$lesson->video_resource ? 'style="display: none;"' : '' !!} id="videoPreview"
                src="{{ $lesson->video_resource ? Storage::url($lesson->video_resource->path) : '' }}" controls>
                {{ trans('your_browser_does_not_support_html5_video') }}
            </video>

            <div style="display: none" class="mt-3 progress" style="height: 25px">
                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: 75%; height: 100%">75%</div>
            </div>
            @elseif ($lesson->video_resource->video_source_type == "video_mp4_url")
            <img id="imagePreview" src="" style="width: 100%; height: auto; display: none" alt="img" />
            <video class="w-100" width="400" controls {!! !$lesson->video_resource ? 'style="display: none;"' : '' !!} id="videoPreview"
                src="{{ $lesson->video_resource ? $lesson->video_resource->video_link_path : '' }}" controls>
                {{ trans('your_browser_does_not_support_html5_video') }}
            </video>

            <div style="display: none" class="mt-3 progress" style="height: 25px">
                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: 75%; height: 100%">75%</div>
            </div>
            @endif
            <input type="file" accept="video/*" name="video_resource" class="form-control" {{-- onchange="videoFilePreview(this,'videoPreview')" --}}>
        </div>
        {{-- <p>{{ trans('note_all_files_should_be_720p_less_than_2GB') }}</p> --}}
    </div>

    <div class="mb-10 form-group link_section" id="link_section" style="display: none" >
        <label for="lecture_link">{{ trans('lecture_link') }}</label>
        <input type="text" class="form-control" id="lecture_link" name="video_link_path" value="{{ $lesson->video_resource->video_link_path }}" placeholder="{{ trans('enter_lecture_link') }}" disabled>
    </div>

    <div class="dm-upload">
        <div class="form-group dm-upload__button">
            <label for="upload-2">{{ trans('upload-resource-pdf') }}</label>
            <input type="file" name="upload-2" class="form-control" id="upload-2">
        </div>
    </div>

    <div class="button-group d-flex pt-25">
        <button type="submit"
            class="btn btn-primary btn-default btn-squared text-capitalize">{{ trans('update-video') }}
        </button>
        <button type="button" class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light"
            data-bs-dismiss="modal">{{ trans('cancel') }}</button>
    </div>
</form>