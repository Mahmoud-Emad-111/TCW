@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="breadcrumb-main">
            <h4 class="text-capitalize breadcrumb-title">{{ trans('top-section') }}</h4>
            <a href="{{ url()->previous() }}" class="btn btn-primary">
            {{ trans('back') }}
            </a>
        </div>
        <div class="card p-4 my-50">
            <div class="landing-page-section mt-2">
                <div class="row">
                    <h4>{{ trans('top-section') }}</h4>
                    <form action="{{ route('landing_page_top_section.store', ['language' => app()->getLocale()]) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="top_section" value="top_section">
                        <div class="mt-2 row gx-2 mb-50">
                            <div class=" col-md-12">
                                <div class="overview-content w-100">
                                    <div class="card-body p-25 ">
                                        <div class="px-20 add-product__body px-sm-40">
                                            <div class="col-xxl-6 form-group mb-25">
                                                <label for="name2">{{ trans('title') }}</label>
                                                <input name="top_section_title" type="text" class="form-control"
                                                    id="top_section_title" placeholder="{{ trans('enter_title') }}"
                                                    value="{{ $top_section?->top_section_title }}">
                                            </div>

                                            <div class="form-group">
                                                <label for="phoneNumber5">{{ trans('sub_title') }}</label>
                                                <textarea name="top_section_sub_title" id="top_section_sub_title" class="form-control"
                                                    placeholder="{{ trans('enter_sub_title') }}">{{ $top_section?->top_section_sub_title }}</textarea>
                                            </div>


                                            <div class="col-xxl-6 form-group mb-25">
                                                <label for="name2">{{ trans('google_play') }}</label>
                                                <input name="top_section_google_play" type="text" class="form-control"
                                                    id="top_section_google_play" placeholder="{{ trans('google_play') }}"
                                                    value="{{ $top_section?->top_section_google_play }}">
                                            </div>

                                            <div class="col-xxl-6 form-group mb-25">
                                                <label for="name2">{{ trans('apple_store') }}</label>
                                                <input name="top_section_apple_store" type="text" class="form-control"
                                                    id="top_section_apple_store" placeholder="{{ trans('apple_store') }}"
                                                    value="{{ $top_section?->top_section_apple_store }}">
                                            </div>

                                            <div class="col-xxl-6 form-group mb-25">
                                                <label for="name2">{{ trans('visit_website') }}</label>
                                                <input name="top_section_visit_website" type="text" class="form-control"
                                                    id="top_section_visit_website" placeholder="{{ trans('visit_website') }}"
                                                    value="{{ $top_section?->top_section_visit_website }}">
                                            </div>

                                            <div class="col-xxl-6 form-group mb-25">
                                                <label for="name2">{{ trans('learn_with_us') }}</label>
                                                <input name="top_section_learn_with_us" type="text" class="form-control"
                                                    id="top_section_learn_with_us" placeholder="{{ trans('learn_with_us') }}"
                                                    value="{{ $top_section?->top_section_learn_with_us }}">
                                            </div>


                                            <div class="form-group row">
                                                <div class="col-md-12">
                                                    <div>{{ trans('top_section_cover_image') }}</div>
                                                    <div class="mb-4 account-profile">
                                                        <div class="ap-img pro_img_wrapper">
                                                            <input type="file" name="top_section_cover_image"
                                                                class="d-none" id="cover-image"
                                                                accept="image/x-png,image/gif,image/jpeg"
                                                                onchange="uploadFile(this, 'cover-previewer')">
                                                            <!-- Profile picture image-->
                                                            <label for="file-upload">
                                                                <img class="rounded ap-img__main wh-100 bg-lighter d-flex"
                                                                    src="{{ $top_section?->top_section_cover_image ? asset(Storage::url($top_section?->top_section_cover_image)) : asset('public/assets/img/topsection.jpeg') }}"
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
                                                            <p class="fs-15 ms-20 fw-500 text-capitalize">{{ trans('image_format_jpg_png_jpeg_gif_image_size_maximum_size_2_mb_image_ratio_1:1') }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                            <div
                                                class="mt-40 button-group add-product-btn d-flex justify-content-sm-end justify-content-center">

                                                <button
                                                    class="btn btn-primary btn-default btn-squared text-capitalize">{{ trans('submit') }}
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
        </div>
    </div>
@endsection
