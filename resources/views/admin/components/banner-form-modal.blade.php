<form action="{{ isset($data) ? route('promotional-banner.update', [app()->getLocale(), $data->id]) : route('promotional-banner.store', app()->getLocale()) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if (isset($data))
    @method('PUT')
    @endif

    <div class="mb-20 form-group status-radio add-product-status-radio">
        <label class="mb-15">{{ trans('banner_type') }}</label>
        <div class="d-flex">
            <div class="flex-wrap radio-horizontal-list d-flex">
                <div class="radio-theme-default custom-radio ">
                    <input class="radio" type="radio" name="banner_type" value="category_wise" onchange="changeBannerType(this.value)" {{ isset($data) ? ($data->banner_type == 'category_wise' ? 'checked' : '') : 'checked' }} id="radio-hl1" required checked="checked">
                    <label for="radio-hl1">
                        <span class="radio-text">{{ trans('category_wise') }}</span>
                    </label>
                </div>
                <div class="radio-theme-default custom-radio ">
                    <input class="radio" type="radio" name="banner_type" value="course_wise" onchange="changeBannerType(this.value)" {{ isset($data) && $data->banner_type == 'course_wise' ? 'checked' : '' }} id="radio-hl2" required>
                    <label for="radio-hl2">
                        <span class="radio-text">{{ trans('course_wise') }}</span>
                    </label>
                </div>
                <div class="radio-theme-default custom-radio ">
                    <input class="radio" type="radio" name="banner_type" value="redirect_link" onchange="changeBannerType(this.value)" {{ isset($data) && $data->banner_type == 'redirect_link' ? 'checked' : '' }} id="radio-hl3" required>
                    <label for="radio-hl3">
                        <span class="radio-text">{{ trans('redirect_link') }}</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-20 form-group">
        <label for="category-member">{{ trans('select-category') }}</label>
        <div class="category-member">
            <select class="js-example-basic-single js-states form-control" id="category-member" name="category_id">
                <option value="">{{ trans('select-category') }}</option>
                @foreach (\App\Models\Category::where('position', 1)->get() as $item)
                <option value="{{ $item->id }}" {{ isset($data) && $item->id == $data->category_id ? 'selected' : '' }}>
                    {{ $item->category_name }}
                </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mb-20 form-group" id="course_select" style="display: none;">
        <label for="category-member">{{ trans('select-course') }}</label>
        <div class="category-member">
            <select class="js-example-basic-single js-states form-control" id="select-course" name="course_id">
                <option value="">{{ trans('select-course') }}</option>
                @foreach (\App\Models\Course::all() as $item)
                <option value="{{ $item->id }}" {{ isset($data) && $item->id == $data->course_id ? 'selected' : '' }}>
                    {{ $item->title }}
                </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mb-20 form-group" id="redirect_link" style="display: none;">
        <label for="url">{{ trans('redirect_link') }}</label>
        <input type="url" name="redirect_link" value="{{ isset($data) ? $data->redirect_link : '' }}" class="form-control" id="url" placeholder="{{ trans('enter_redirect_link') }}">
    </div>

    <div class="mb-20 form-group">
        <label for="name47">{{ trans('banner_title') }}</label>
        <input type="text" name="banner_title" value="{{ isset($data) ? $data->title : '' }}" class="form-control" id="name47" placeholder="{{ trans('enter_banner_title') }}">
    </div>

    <div>
        <h6 class="mb-20 fw-500">{{ trans('cover_image') }}</h6>
    </div>
    <div class="mb-4 account-profile d-flex align-items-center ">
        <div class="ap-img pro_img_wrapper">
            <input id="file-upload" type="file" name="image" class="d-none" accept="image/x-png,image/gif,image/jpeg" onchange="uploadFile(this, 'profile-priviewer')">
            <!-- Profile picture image-->
            <label for="file-upload">
                <img class="rounded ap-img__main wh-120 bg-lighter d-flex" src="{{ isset($data) ? Storage::url($data->cover_image) : asset('public/assets/img/upload-file-140.png') }}" alt="profile" id="profile-priviewer">
                <span class="cross" id="remove_pro_pic">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="svg replaced-svg">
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
        <button type="submit" class="btn btn-primary btn-default btn-squared text-capitalize">{{ trans('submit') }}
        </button>
        <button type="button" class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light" data-bs-dismiss="modal">{{ trans('cancel') }}</button>
    </div>
</form>