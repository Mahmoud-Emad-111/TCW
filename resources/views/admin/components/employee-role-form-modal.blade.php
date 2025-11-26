<form
    action="{{ isset($data) ? route('role.update', [app()->getLocale(), $data->id]) : route('role.store', app()->getLocale()) }}"
    method="POST">
    @if (isset($data))
        @method('PUT')
    @endif
    @csrf
    <div class="mb-20 form-group">
        <label for="name">{{ trans('role-name') }}</label>
        <input type="text" class="form-control" name="name" placeholder="{{ trans('enter_role_name') }}"
            value="{{ isset($data) ? $data->name : '' }}">
    </div>


    <div class="checkbox-list">
        <div class="checkbox-list__single">
            <div class="checkbox-group d-flex">
                <div class="checkbox-theme-default custom-checkbox checkbox-group__single">
                    <input class="checkbox" type="checkbox" name="permissions[]" id="check-grp-10" value="dashboard"
                        {{ isset($data) && $data->hasPermissionTo('dashboard') ? 'checked' : '' }}>
                    <label for="check-grp-10">
                        <span class="checkbox-text">{{ trans('dashboard') }}</span>
                    </label>
                </div>
                <div class="checkbox-theme-default custom-checkbox checkbox-group__single">
                    <input class="checkbox" type="checkbox" name="permissions[]" id="check-grp-11"
                        value="manage system_settings"
                        {{ isset($data) && $data->hasPermissionTo('manage system_settings') ? 'checked' : '' }}>
                    <label for="check-grp-11">
                        <span class="checkbox-text">{{ trans('manage system_settings') }}</span>
                    </label>
                </div>
                <div class="checkbox-theme-default custom-checkbox checkbox-group__single">
                    <input class="checkbox" type="checkbox" name="permissions[]" id="check-grp-12"
                        value="manage student"
                        {{ isset($data) && $data->hasPermissionTo('manage student') ? 'checked' : '' }}>
                    <label for="check-grp-12">
                        <span class="checkbox-text">{{ trans('manage student') }}</span>
                    </label>
                </div>
            </div>
        </div>
        <div class="mb-3 checkbox-list__single">
            <div class="checkbox-group d-flex">
                <div class="checkbox-theme-default custom-checkbox checkbox-group__single">
                    <input class="checkbox" type="checkbox" name="permissions[]" id="check-grp-4"
                        value="manage enrollments"
                        {{ isset($data) && $data->hasPermissionTo('manage enrollments') ? 'checked' : '' }}>
                    <label for="check-grp-4">
                        <span class="checkbox-text">{{ trans('manage enrollments') }}</span>
                    </label>
                </div>
                <div class="checkbox-theme-default custom-checkbox checkbox-group__single">
                    <input class="checkbox" type="checkbox" name="permissions[]" id="check-grp-5"
                        value="manage instructor"
                        {{ isset($data) && $data->hasPermissionTo('manage instructor') ? 'checked' : '' }}>
                    <label for="check-grp-5">
                        <span class="checkbox-text">{{ trans('manage instructor') }}</span>
                    </label>
                </div>
                <div class="checkbox-theme-default custom-checkbox checkbox-group__single">
                    <input class="checkbox" type="checkbox" name="permissions[]" id="check-grp-6"
                        value="manage promotional_discount"
                        {{ isset($data) && $data->hasPermissionTo('manage promotional_discount') ? 'checked' : '' }}>
                    <label for="check-grp-6">
                        <span class="checkbox-text">{{ trans('manage promotional_discount') }}</span>
                    </label>
                </div>
            </div>
        </div>
        <div class="mb-3 checkbox-list__single">
            <div class="checkbox-group d-flex">
                <div class="checkbox-theme-default custom-checkbox checkbox-group__single">
                    <input class="checkbox" type="checkbox" name="permissions[]" id="check-grp-7"
                        value="manage promotional_banner">
                    <label for="check-grp-7"
                        {{ isset($data) && $data->hasPermissionTo('manage promotional_banner') ? 'checked' : '' }}>
                        <span class="checkbox-text">{{ trans('manage promotional_banner') }}</span>
                    </label>
                </div>
                <div class="checkbox-theme-default custom-checkbox checkbox-group__single">
                    <input class="checkbox" type="checkbox" name="permissions[]" id="check-grp-8" value="manage report"
                        {{ isset($data) && $data->hasPermissionTo('manage report') ? 'checked' : '' }}>
                    <label for="check-grp-8">
                        <span class="checkbox-text">{{ trans('manage report') }}</span>
                    </label>
                </div>
                <div class="checkbox-theme-default custom-checkbox checkbox-group__single">
                    <input class="checkbox" type="checkbox" name="permissions[]" id="check-grp-9" value="manage course"
                        {{ isset($data) && $data->hasPermissionTo('manage course') ? 'checked' : '' }}>
                    <label for="check-grp-9">
                        <span class="checkbox-text">{{ trans('manage course') }}</span>
                    </label>
                </div>
            </div>
        </div>
        <div class="mb-3 checkbox-list__single">
            <div class="checkbox-group d-flex">
                <div class="checkbox-theme-default custom-checkbox checkbox-group__single">
                    <input class="checkbox" type="checkbox" name="permissions[]" id="check-grp-70"
                        value="manage category"
                        {{ isset($data) && $data->hasPermissionTo('manage category') ? 'checked' : '' }}>
                    <label for="check-grp-70">
                        <span class="checkbox-text">{{ trans('manage category') }}</span>
                    </label>
                </div>
                <div class="checkbox-theme-default custom-checkbox checkbox-group__single">
                    <input class="checkbox" type="checkbox" name="permissions[]" id="check-grp-80"
                        value="manage employee"
                        {{ isset($data) && $data->hasPermissionTo('manage employee') ? 'checked' : '' }}>
                    <label for="check-grp-80">
                        <span class="checkbox-text">{{ trans('manage employee') }}</span>
                    </label>
                </div>

                <div class="checkbox-theme-default custom-checkbox checkbox-group__single">
                    <input class="checkbox" type="checkbox" name="permissions[]" id="check-grp-800"
                        value="manage role"
                        {{ isset($data) && $data->hasPermissionTo('manage role') ? 'checked' : '' }}>
                    <label for="check-grp-800">
                        <span class="checkbox-text">{{ trans('manage role') }}</span>
                    </label>
                </div>
            </div>
        </div>

    </div>

    <div class="button-group d-flex pt-25">


        <button class="btn btn-primary btn-default btn-squared text-capitalize">{{ trans('submit') }}
        </button>

        <button type="button"
            class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light"
            data-bs-dismiss="modal">{{ trans('cancel') }}</button>
    </div>
</form>
