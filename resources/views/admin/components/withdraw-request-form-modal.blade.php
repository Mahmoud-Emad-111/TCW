<form class="text-dark"
    action="{{ route('admin.instructor.withdraw_requests.approve', ['language' => app()->getLocale(), 'id' => $data->id]) }}"
    method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-20 form-group">
        <h6>{{ trans('instructor-information') }}</h6>
        <div class="bg-normal p-2">
            <p><strong>{{ $data->requested_user?->instructor?->name }}</strong></p>
            <div>
                <span class="nav-icon uil uil-phone"></span>
                <span class="menu-text">{{ $data->requested_user?->instructor?->phone }}</span>
            </div>
        </div>
    </div>

    <div class="mb-20 form-group">
        <h6>{{ trans('withdraw-methods-information') }}</h6>
        <div class="bg-normal p-2">
            <p><strong>{{ trans('withdraw-methods') }} :</strong>{{ $data->withdraw_method?->method_title }}</p>
            @foreach ($data->data as $key => $value)
                <p><strong>{{ $key }} :</strong>
                    {{ $value }}</p>
            @endforeach
        </div>
    </div>
    <div class="mb-20 form-group">
        <label for="name47">Note</label>
        <textarea class="form-control" name="comments" id="name47" cols="30" rows="3">{{ $data->comments }}</textarea>
    </div>

    <div class="button-group d-flex pt-25">
        @if (in_array($data->status, ['pending', 'approved']))
            <button type="submit"
                class="btn btn-success btn-default btn-squared text-capitalize">{{ $data->status == 'pending' ? 'Approve' : 'Complete' }}
            </button>
        @endif
        <button type="button" class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light"
            data-bs-dismiss="modal">{{ trans('button.cancel') }}</button>
    </div>
</form>
