<form
    action="{{ isset($data) ? route('employee.update', [app()->getLocale(), $data->id]) : route('employee.store', app()->getLocale()) }}"
    method="POST" enctype="multipart/form-data">
    @csrf
    @if (isset($data))
        @method('PUT')
    @endif


    <div class="mb-4 account-profile d-flex align-items-center ">
        <div class="ap-img pro_img_wrapper">
            <input id="file-upload" type="file" name="image" class="d-none"
                onchange="uploadFile(this, 'profile-previewer')">
            <!-- Profile picture image-->
            <label for="file-upload">
                <img class="ap-img__main rounded-circle wh-120 bg-lighter d-flex"
                    src="{{ isset($data) ? Storage::url($data->image) : 'http://127.0.0.1:8000/assets/img/author/profile.png' }}"
                    alt="profile" id="profile-previewer">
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
            <p class="fs-15 ms-20 fw-500 text-capitalize">Profile Logo</p>

        </div>
    </div>

    <div class="form-group">
        <label for="first-name">First Name</label>
        <input type="text" name="first_name" value="{{ isset($data) ? $data->first_name : '' }}" class="form-control"
            id="first-name" placeholder="Mr. First">
    </div>
    <div class="form-group">
        <label for="name1">Last Name</label>
        <input type="text" name="last_name" value="{{ isset($data) ? $data->last_name : '' }}" class="form-control"
            id="name1" placeholder="Name">
    </div>
    <div class="form-group">
        <label for="emai">Email</label>
        <input type="email" name="email" value="{{ isset($data) ? $data->email : '' }}" class="form-control"
            id="email" placeholder="sample@email.com">
    </div>
    <div class="form-group">
        <label for="phoneNumber">phone number</label>
        <input type="tel" name="phone" value="{{ isset($data) ? $data->phone : '' }}" class="form-control"
            id="phoneNumber" placeholder="+440 2546 5236">
    </div>

    <div class="form-group">
        <label for="phoneNumber">Role</label>
        <select class="js-example-basic-single js-states form-control" name="role">
            <option value="">Select Role</option>
            @foreach (Spatie\Permission\Models\Role::get(['id', 'name']) as $role)
                <option value="{{ $role->name }}">
                    {{-- {{ isset($data->roles) && $course->category_id == $role->id ? 'selected' : '' }}> --}}
                    {{ $role->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="password-field">password</label>
        <div class="position-relative">
            <input id="password-field" type="text" class="form-control" name="password" placeholder="Password"
                aria-autocomplete="list">
            <span toggle="#password-field"
                class="uil uil-eye-slash text-lighten fs-15 field-icon toggle-password2 uil-eye"></span>
        </div>
    </div>

    <div class="form-group mb-15">
        <label for="password-field">Confirm Password</label>
        <div class="position-relative">
            <input id="confirm-password-field" type="text" class="form-control" name="confirm_password"
                placeholder="Confirm Password" aria-autocomplete="list">
            <span toggle="#password-field"
                class="uil uil-eye-slash text-lighten fs-15 field-icon toggle-password2 uil-eye"></span>
        </div>
    </div>

    <div class="button-group d-flex pt-25">
        <button class="btn btn-primary btn-default btn-squared text-capitalize">Submit
        </button>
        <button type="button" class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light"
            data-bs-dismiss="modal">cancel</button>
    </div>
</form>
