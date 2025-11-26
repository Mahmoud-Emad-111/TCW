<div class="container-fluid">
    <form action="{{ route('business_settings.update', ['language' => app()->getLocale()]) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        <div class="mt-2 row gx-2 mb-50">
            <div class=" col-md-6">
                <div class="overview-content w-100">
                    <div class="card-body p-25 ">
                        <div class="px-20 add-product__body px-sm-40">
                            <div class="form-group">
                                <label for="business_name">{{ trans('business-name') }}</label>
                                <input type="text" name="config[business_settings][business_name]"
                                    class="form-control" id="business_name" placeholder="{{ trans('enter_business_name') }}"
                                    value="{{ isset($data['business_name']) ? $data['business_name'] : '' }}">
                            </div>
                            <div class="form-group">
                                <label for="business_phone">{{ trans('business-phone') }}</label>
                                <input name="config[business_settings][business_phone]" type="tel"
                                    class="form-control" id="business_phone" placeholder="{{ trans('enter_phone') }}"
                                    value="{{ isset($data['business_phone']) ? $data['business_phone'] : '' }}">
                            </div>

                            <div class="col-xxl-6 form-group mb-25">
                                <label for="name2">{{ trans('email') }}</label>
                                <input name="config[business_settings][platform_email]" type="platform_email"
                                    class="form-control" id="platform_email" placeholder="{{ trans('enter_email') }}"
                                    value="{{ isset($data['platform_email']) ? $data['platform_email'] : '' }}">
                            </div>

                            <div class="form-group">
                                <label for="phoneNumber5">{{ trans('address') }}</label>
                                <textarea name="config[business_settings][business_address]" id="textarea" class="form-control"
                                    placeholder="{{ trans('enter_address') }}">{{ isset($data['business_address']) ? $data['business_address'] : '' }}</textarea>
                            </div>

                            <div class="form-group">
                                <div class="countryOption">
                                    <label for="countryOption">
                                    {{ trans('country_name') }}
                                    </label>
                                    <select class="select2 select2-custom form-control" id="countryOption"
                                        tabindex="-1" aria-hidden="true"
                                        name="config[business_settings][operation_country]">
                                        @foreach (MyApp::COUNTRIES as $ccode => $cname)
                                            <option value="{{ $ccode }}"
                                                {{ isset($data['operation_country']) && $data['operation_country'] == $ccode ? 'selected' : '' }}>
                                                {{ $cname['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <div class="form-group">
                                <label for="currency_symbol_position">{{ trans('currency-symbol-position') }}</label>
                                <select class="js-example-basic-single js-states form-control"
                                    name="config[business_settings][currency_symbol_position]"
                                    id="currency-symbol-position">
                                    <option value="left"
                                        {{ isset($data['currency_symbol_position']) && $data['currency_symbol_position'] == 'left' ? 'left' : '' }}>
                                        {{ trans('left') }}</option>
                                    <option value="right"
                                        {{ isset($data['currency_symbol_position']) && $data['currency_symbol_position'] == 'right' ? 'right' : '' }}>
                                        {{ trans('right') }}</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="default-commision-admin">{{ trans('default-commision-admin') }}</label>
                                <input name="config[business_settings][default_admin_commission]" type="number"
                                    class="form-control" id="default-commision-admin" placeholder="30" step=".01"
                                    min="0" max="100"
                                    value="{{ isset($data['default_admin_commission']) ? $data['default_admin_commission'] : '' }}">
                            </div>


                            <div class="form-group">
                                <label for="minium-withdraw-amount">{{ trans('minium-withdraw-amount') }}</label>
                                <input name="config[business_settings][minimum_withdraw_amount]" type="text"
                                    class="form-control" id="minium-withdraw-amount" placeholder="30"
                                    value="{{ isset($data['minimum_withdraw_amount']) ? $data['minimum_withdraw_amount'] : '' }}">
                            </div>

                            <div class="form-group">
                                <label for="copyright-text">{{ trans('copyright-text') }}</label>
                                <input name="config[business_settings][copywrite_text]" type="text"
                                    class="form-control" id="copyright-text"
                                    placeholder="All rights reserved By @ GetLearn"
                                    value="{{ isset($data['copywrite_text']) ? $data['copywrite_text'] : '' }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class=" col-md-6">
                <div class="overview-content w-100">
                    <div class="card-body p-25 ">

                        <div class="px-20 add-product__body px-sm-40">
                            <div class="form-group">
                                <div class="currencyOption">
                                    <label for="currencyOption">
                                        {{ trans('select-currency') }}
                                    </label>
                                    <select
                                        class="js-example-basic-single js-states form-control select2-hidden-accessible"
                                        id="countryOption" data-select2-id="countryOption" tabindex="-1"
                                        aria-hidden="true" name="config[business_settings][currency_code]">
                                        @foreach (MyApp::CURRENCIES as $code => $currency)
                                            <option value="{{ $code }}"
                                                {{ isset($data['currency_code']) && $data['currency_code'] == $code ? 'selected' : '' }}>
                                                {{ $currency['country'] }} ({!! $currency['currency_symbol'] !!})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <div class="form-group">
                                <div class="countryOption">
                                    <label for="countryOption">
                                        {{ trans('tax') }}
                                    </label>
                                    <input class="form-control" type="number"
                                        value="{{ isset($data['tax']) ? $data['tax'] : '' }}"
                                        name="config[business_settings][tax]" step="0.01" max="100"
                                        min="0">
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="countryOption">
                                    <label for="countryOption">
                                        {{ trans('decimal-point-after-currency') }}
                                    </label>
                                    <select name="config[business_settings][point_after_currency]"
                                        class="js-example-basic-single js-states form-control select2-hidden-accessible"
                                        id="countryOption" data-select2-id="countryOption" tabindex="-1"
                                        aria-hidden="true">
                                        <option value="2"
                                            {{ isset($data['point_after_currency']) && $data['point_after_currency'] == '2' ? 'selected' : '' }}>
                                            2</option>
                                        <option value="3"
                                            {{ isset($data['point_after_currency']) && $data['point_after_currency'] == '3' ? 'selected' : '' }}>
                                            3</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="pagination-limit">
                                    <label for="pagination-limit">
                                        {{ trans('pagination-limit') }}
                                    </label>
                                    <select name="config[business_settings][pagination_limit]"
                                        class="js-example-basic-single js-states form-control select2-hidden-accessible"
                                        id="countryOption" data-select2-id="countryOption" tabindex="-1"
                                        aria-hidden="true">
                                        <option value="20"
                                            {{ isset($data['pagination_limit']) && $data['pagination_limit'] == '20' ? 'selected' : '' }}>
                                            20</option>
                                        <option value="30"
                                            {{ isset($data['pagination_limit']) && $data['pagination_limit'] == '30' ? 'selected' : '' }}>
                                            30</option>
                                    </select>
                                </div>
                            </div>



                            <div class="form-group">
                                <div class="forgot-pass-verification-method">
                                    <label for="forgot-pass-verification-method">
                                        {{ trans('forgot-password-verification-method') }}
                                    </label>
                                    <select name="config[business_settings][password_verification_method]"
                                        class="js-example-basic-single js-states form-control select2-hidden-accessible"
                                        id="countryOption" data-select2-id="countryOption" tabindex="-1"
                                        aria-hidden="true">
                                        <option value="email" data-select2-id="2">{{ trans('email') }}</option>
                                        <option value="phone">{{ trans('phone') }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="cookies-text">{{ trans('cookies-text') }}</label>
                                <input name="config[business_settings][cookies_text]" type="text"
                                    class="form-control" id="cookies-text"
                                    value="{{ isset($data['cookies_text']) ? $data['cookies_text'] : '' }}"
                                    placeholder="Our Website Uses cookies to Personalize your experience and collect information about how you use it. You can control the use of cookies by adjusting your browser settings">
                            </div>

                            <div class="form-group row">
                                <div class="col-md-5">
                                    <div>{{ trans('fav_icon') }}</div>
                                    <div class="mb-4 account-profile">
                                        <div class="ap-img pro_img_wrapper">
                                            <input type="file" name="datafiles[business_settings][fav_icon]"
                                                class="d-none" id="fav-icon"
                                                accept="image/x-png,image/gif,image/jpeg"
                                                onchange="uploadFile(this, 'profile-priviewer')">
                                            <!-- Profile picture image-->
                                            <label for="file-upload">
                                                <img class="rounded ap-img__main wh-120 bg-lighter d-flex"
                                                    src="{{ isset($data['fav_icon']) ? Storage::url($data['fav_icon']) : asset('public/assets/img/upload-file-140.png') }}"
                                                    alt="profile" id="profile-priviewer">
                                                <span class="cross remove_pro_pic"
                                                    onclick="triggerFileInputClick('fav-icon')">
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
                                </div>
                                <div class="col-md-6">
                                    <div>{{ trans('cover_image') }}</div>
                                    <div class="mb-4 account-profile">
                                        <div class="ap-img pro_img_wrapper">
                                            <input type="file" name="datafiles[business_settings][cover_image]"
                                                class="d-none" id="cover-image"
                                                accept="image/x-png,image/gif,image/jpeg"
                                                onchange="uploadFile(this, 'cover-previewer')">
                                            <!-- Profile picture image-->
                                            <label for="file-upload">
                                                <img class="rounded ap-img__main wh-300 bg-lighter d-flex"
                                                    src="{{ isset($data['cover_image']) ? Storage::url($data['cover_image']) : asset('public/assets/img/upload-file-140.png') }}"
                                                    alt="cover" id="cover-previewer">
                                                <span class="cross remove_pro_pic"
                                                    onclick="triggerFileInputClick('cover-image')">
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
                                </div>

                            </div>

                            <div
                                class="mt-40 button-group add-product-btn d-flex justify-content-sm-end justify-content-center">
                                <button type="submit"
                                    class="btn btn-light btn-default btn-squared fw-400 text-capitalize">{{ trans('cancel') }}
                                </button>
                                <button class="btn btn-primary btn-default btn-squared text-capitalize">{{ trans('submit') }}
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>
