<form
    action="{{ route('instructor.course.assignment.update', ['language' => app()->getLocale(), 'assignment' => $assignment->id]) }}"
    method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-10">
        {{-- <h6 class="inline-block custom-margin">Section 1</h6> --}}
        <h6 class="inline-block">{{ $assignment->section?->topic }}</h6>
    </div>

    <div class="mb-10 form-group">
        <label for="assignmentTitle">{{ trans('assignment-title') }}</label>
        <input type="text" class="form-control" id="assignmentTitle" name="assignment_title"
            value="{{ $assignment->assignment_title }}" placeholder="Enter Assignment Title">
    </div>

    <div class="mb-20 form-group">
        <label for="lectureDescription">{{ trans('assignment-desciption') }}</label>
        <textarea class="form-control" id="lectureDescription" name="assignment_description" rows="3"
            placeholder="Enter Assignment Description">{{ $assignment->assignment_description }}</textarea>
    </div>

    <div class="mb-20 form-group">
        <label for="lectureDescription">{{ trans('assignment-resource') }}</label>
        <input type="file" name="assignment_resource" class="form-control">
    </div>

    <div class="mb-20 form-group">
        <label for="lectureDescription">{{ trans('assignment-solution') }}</label>
        <input type="file" name="assignment_solution" class="form-control">
    </div>

    <div class="button-group d-flex pt-25">
        <button type="submit"
            class="btn btn-primary btn-default btn-squared text-capitalize">{{ trans('update-assignment') }}
        </button>
        <button type="button" class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light"
            data-bs-dismiss="modal">cancel</button>
    </div>
</form>
