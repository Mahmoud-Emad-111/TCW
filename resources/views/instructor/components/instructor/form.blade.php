<form action="{{ route('instructor.course.meeting.update_meeting', ['language' => app()->getLocale(), 'id' => $data['id']]) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @php
    // dd($data['meeting'][0]['student'][$data['data_id']]['pivot']->status);
    $meetingStatus = $data['meeting'][0]['student'][$data['data_id']]['pivot']->status;
    $meetingLink = $data['meeting'][0]['student'][$data['data_id']]['pivot']->meeting_link;
    @endphp

    <div class="mb-20 form-group">
        <label for="lectureDescription">Meeting Link</label>
        <input type="text" name="meeting_link" value="{{$meetingLink}}" class="form-control">
    </div>

    <div class="mb-20 form-group">
        <label for="variants">Meeting Status</label>
        <span class="text-danger">*</span></label>
        <div class="status">
            <select class="js-example-basic-single js-states form-control" id="status" name="status">
                <option value=null {{$meetingStatus == null ? 'selected' : ''}}>Pending</option>
                <option value=1 {{$meetingStatus == 1 ? 'selected' : ''}}>Approved</option>
                <option value=0 {{$meetingStatus == 0 ? 'selected' : ''}}>Denied</option>
            </select>
        </div>
    </div>

    <div class="button-group d-flex pt-25">
        <button type="submit" class="btn btn-primary btn-default btn-squared text-capitalize">Update Meeting</button>
        <button type="button" class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light" data-bs-dismiss="modal">cancel</button>
    </div>
</form>