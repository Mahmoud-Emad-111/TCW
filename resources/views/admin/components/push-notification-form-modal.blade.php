<form
    action="{{ isset($data) ? route('push-notification.update', [app()->getLocale(), $data->id]) : route('push-notification.store', app()->getLocale()) }}"
    method="POST" enctype="multipart/form-data">
    @csrf
    @if (isset($data))
        @method('PUT')
    @endif

    <div class="mb-20 form-group status-radio add-product-status-radio">
        <label class="mb-15">{{ trans('receiver_type') }}</label>
        <div class="d-flex">
            <div class="flex-wrap radio-horizontal-list d-flex">
                <div class="radio-theme-default custom-radio ">
                    <input class="radio" type="radio" name="receiver_type" value="students"
                        {{ isset($data) ? ($data->receiver_type == 'students' ? 'checked' : '') : 'checked' }}
                        id="radio-hl1" required checked="checked">
                    <label for="radio-hl1">
                        <span class="radio-text">{{ trans('student') }}</span>
                    </label>
                </div>
                <div class="radio-theme-default custom-radio ">
                    <input class="radio" type="radio" name="receiver_type" value="instructors"
                        {{ isset($data) && $data->receiver_type == 'instructors' ? 'checked' : '' }} id="radio-hl2"
                        required>
                    <label for="radio-hl2">
                        <span class="radio-text">{{ trans('instructor') }}</span>
                    </label>
                </div>

            </div>
        </div>
    </div>

    <div class="mb-20 form-group">
        <label for="name47">{{ trans('notification-title') }}</label>
        <input type="text" name="notification_title" value="{{ isset($data) ? $data->title : '' }}"
            class="form-control" id="name47" placeholder="{{ trans('enter_notification_title') }}">
    </div>

    <div class="mb-20 form-group">
        <label for="notification_description">{{ trans('notification-description') }}</label>
        <textarea name="notification_description" class="form-control" id="notification_description" cols="10"
            rows="2">{{ isset($data) ? $data->description : '' }}</textarea>
    </div>

    <div>
        <h6 class="mb-20 fw-500">{{ trans('cover_image') }}</h6>
    </div>
    <div class="mb-4 account-profile d-flex align-items-center ">
        <div class="ap-img pro_img_wrapper">
            <input id="file-upload" type="file" name="image" class="d-none"
                accept="image/x-png,image/gif,image/jpeg" onchange="uploadFile(this, 'profile-priviewer')">
            <!-- Profile picture image-->
            <label for="file-upload">
                <img class="rounded ap-img__main wh-120 bg-lighter d-flex"
                    src="{{ isset($data) ? Storage::url($data->cover_image) : asset('public/assets/img/upload-file-140.png') }}"
                    alt="profile" id="profile-priviewer">
                <span class="cross" id="remove_pro_pic">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="svg replaced-svg">
                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z">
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
    <div class="button-group d-flex pt-25">
        <button type="submit"
            class="btn btn-primary btn-default btn-squared text-capitalize">{{ trans('submit') }}
        </button>
        <button type="button" class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light"
            data-bs-dismiss="modal">{{ trans('cancel') }}</button>
    </div>
</form>
