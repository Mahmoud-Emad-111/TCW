<div class="card">
    <div class="form-group status-radio add-product-status-radio mb-20 p-20 mt-20">

        <div class="row">
            <div class="col-md-6">
                <h5 class="mb-35">Normal Discount (Discount Cost Bearer)</h5>
                <div class="d-flex">
                    <div class="radio-horizontal-list ">
                        <div class="radio-theme-default custom-radio mb-10">
                            <input class="radio" type="radio" name="normal_discont" id="normal-discount-admin"
                                onclick="updateStatus('{{ route('business_settings.toggle.update', ['language' => app()->getLocale(), 'settings_type' => 'discount_settings', 'key' => 'discount_cost_bearer', 'value' => 'admin']) }}',
                        '{{ trans('are-you-sure') }}',
                        '{{ trans('you-want-change-the-status') }}',
                        '{{ trans('yes') }}', 
                        '{{ trans('no') }}',
                        event)"
                                {{ isset($data['discount_settings']) && $data['discount_settings'] == 'admin' ? 'checked' : '' }}>
                            <label for="normal-discount-admin">
                                <span class="radio-text">Admin</span>
                            </label>
                        </div>
                        <div class="radio-theme-default custom-radio mb-10">
                            <input class="radio" type="radio" name="normal_discont" id="normal-discount-instructor"
                                onclick="updateStatus('{{ route('business_settings.toggle.update', ['language' => app()->getLocale(), 'settings_type' => 'discount_settings', 'key' => 'discount_cost_bearer', 'value' => 'instructor']) }}',
                        '{{ trans('are-you-sure') }}',
                        '{{ trans('you-want-change-the-status') }}',
                        '{{ trans('yes') }}', 
                        '{{ trans('no') }}',
                        event)"
                                {{ isset($data['discount_settings']) && $data['discount_settings'] == 'instructor' ? 'checked' : '' }}>
                            <label for="normal-discount-instructor">
                                <span class="radio-text">Instructor</span>
                            </label>
                        </div>
                        <div class="radio-theme-default custom-radio mb-10">
                            <input class="radio" type="radio" name="normal_discont" id="normal-discount-both"
                                onclick="updateStatus('{{ route('business_settings.toggle.update', ['language' => app()->getLocale(), 'settings_type' => 'discount_settings', 'key' => 'discount_cost_bearer', 'value' => 'both']) }}',
                        '{{ trans('are-you-sure') }}',
                        '{{ trans('you-want-change-the-status') }}',
                        '{{ trans('yes') }}', 
                        '{{ trans('no') }}',
                        event)"
                                {{ isset($data['discount_settings']) && $data['discount_settings'] == 'both' ? 'checked' : '' }}>
                            <label for="normal-discount-both">
                                <span class="radio-text">Both</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <h5 class="mb-35">Coupon Discount (Discount Cost Bearer)</h5>
                <div class="d-flex">
                    <div class="radio-horizontal-list ">
                        <div class="radio-theme-default custom-radio mb-10">
                            <input class="radio" type="radio" name="coupon_discont" id="coupon-discount-admin"
                                onclick="updateStatus('{{ route('business_settings.toggle.update', ['language' => app()->getLocale(), 'settings_type' => 'discount_settings', 'key' => 'coupon_cost_bearer', 'value' => 'admin']) }}',
                        '{{ trans('are-you-sure') }}',
                        '{{ trans('you-want-change-the-status') }}',
                        '{{ trans('yes') }}', 
                        '{{ trans('no') }}',
                        event)"
                                {{ isset($data['discount_settings']) && $data['discount_settings'] == 'admin' ? 'checked' : '' }}>
                            <label for="coupon-discount-admin">
                                <span class="radio-text">Admin</span>
                            </label>
                        </div>
                        <div class="radio-theme-default custom-radio mb-10">
                            <input class="radio" type="radio" name="coupon_discont" id="coupon-discount-instructor"
                                onclick="updateStatus('{{ route('business_settings.toggle.update', ['language' => app()->getLocale(), 'settings_type' => 'discount_settings', 'key' => 'coupon_cost_bearer', 'value' => 'instructor']) }}',
                        '{{ trans('are-you-sure') }}',
                        '{{ trans('you-want-change-the-status') }}',
                        '{{ trans('yes') }}', 
                        '{{ trans('no') }}',
                        event)"
                                {{ isset($data['discount_settings']) && $data['discount_settings'] == 'instructor' ? 'checked' : '' }}>
                            <label for="coupon-discount-instructor">
                                <span class="radio-text">Instructor</span>
                            </label>
                        </div>
                        <div class="radio-theme-default custom-radio mb-10">
                            <input class="radio" type="radio" name="coupon_discont" id="coupon-discount-both"
                                onclick="updateStatus('{{ route('business_settings.toggle.update', ['language' => app()->getLocale(), 'settings_type' => 'discount_settings', 'key' => 'coupon_cost_bearer', 'value' => 'both']) }}',
                        '{{ trans('are-you-sure') }}',
                        '{{ trans('you-want-change-the-status') }}',
                        '{{ trans('yes') }}', 
                        '{{ trans('no') }}',
                        event)"
                                {{ isset($data['discount_settings']) && $data['discount_settings'] == 'both' ? 'checked' : '' }}>
                            <label for="coupon-discount-both">
                                <span class="radio-text">Both</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
