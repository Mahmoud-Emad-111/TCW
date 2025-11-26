<form
    action="{{ isset($cat) ? route('course.edit-category', [app()->getLocale(), $cat->id]) : route('course.course_category', app()->getLocale()) }}"
    method="POST" enctype="multipart/form-data">
    @csrf
    @if (isset($cat))
        @method('PUT')
    @endif

    <label for="category-member">{{ trans('select-category') }}</label>
    <div class="mb-20 form-group">
        <div class="category-member">
            <select class="js-example-basic-single js-states form-control" id="category-member" name="parent_id">
            <option value="">{{ trans('select-category') }}</option>
            @foreach ($categories as $item)
                <option value="{{ $item->id }}" {{ isset($cat) && $cat->parent_id == $item->id ? 'selected' : '' }}>
                    {{ $item->category_name }}</option>
            @endforeach
            </select>
        </div>
    </div>

    <div class="form-group mb-20">
        <label for="name47">{{ trans('sub-category-name') }}</label>
        <input type="text" name="category_name" class="form-control" id="name47"
            placeholder="{{ trans('enter_sub_category_name') }}" value="{{ isset($cat) ? $cat->category_name : '' }}">
    </div>


    <div>
        <h6 class="fw-500 mb-20">{{ trans('sub_category_thumbnail') }}</h6>
    </div>
    <div class="mb-4 account-profile d-flex align-items-center ">
        <div class="ap-img pro_img_wrapper">
            <input id="file-upload" type="file" name="image" class="d-none"
                accept="image/x-png,image/gif,image/jpeg" onchange="uploadFile(this, 'profile-priviewer')">
            <!-- Profile picture image-->
            <label for="file-upload">
                <img class="ap-img__main rounded wh-120 bg-lighter d-flex"
                    src="{{ isset($cat) ? Storage::url($cat->thumb) : asset('public/assets/img/upload-file-140.png') }}"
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
