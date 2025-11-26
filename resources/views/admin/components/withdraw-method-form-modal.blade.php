<form
    action="{{ isset($data) ? route('admin.instructor.withdraw-methods.update', [app()->getLocale(), $data->id]) : route('admin.instructor.withdraw-methods.store', app()->getLocale()) }}"
    method="POST" enctype="multipart/form-data" onkeydown="return event.key != 'Enter';">
    @csrf
    @if (isset($data))
        @method('PUT')
    @endif

    <div class="mb-20 form-group">
        <label for="method_title">{{ trans('method_title') }}</label>
        <input type="text" name="method_title" value="{{ isset($data) ? $data->method_title : '' }}" class="form-control"
            id="method_title" placeholder="{{ trans('enter_method_title') }}">
    </div>

    <div class="mb-20 form-group">
        <label for="name1">{{ trans('required_fields') }}</label>
        <div class="u-tagsinput">
            <input type="text" class="form-control" id="name1" name="required_fields"
                placeholder="Ex: Account No, Bank name" required
                value="{{ isset($data->required_fields) ? $data->required_fields : '' }}" data-role="tagsinput">
        </div>
        <small id="emailHelp" class="form-text text-muted">{{ trans('enter_required_fields_name_separated_by_comma(,)') }}</small>
    </div>

    <div>
        <h6 class="mb-20 fw-500">{{ trans('icon') }}</h6>
    </div>
    <div class="mb-4 account-profile d-flex align-items-center ">
        <div class="ap-img pro_img_wrapper">
            <input id="file-upload" type="file" name="method_icon" class="d-none"
                accept="image/x-png,image/gif,image/jpeg,image/svg" onchange="uploadFile(this, 'profile-priviewer')">
            <!-- Profile picture image-->
            <label for="file-upload">
                <img class="rounded ap-img__main wh-120 bg-lighter d-flex"
                    src="{{ isset($data) ? Storage::url($data->method_icon) : asset('public/assets/img/upload-file-140.png') }}"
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
<script src="{{ asset('public/assets/js/bootstrap-tagsinput.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#name1').on('beforeItemAdd', function(event) {
            console.log(event.item);
            event.item = event.item.trim().replace(/\s/g, '-');
            console.log(event.item);

            // event.item: contains the item
            // event.cancel: set to true to prevent the item getting added
        });
    });
</script>
