@section('title', $title)
@section('description', $description)
@extends('instructor.pages.instructor.instructor_details')
@section('section_details')
    <div class="card">
        <div class="form-group status-radio add-product-status-radio mb-20 p-20">
            <h5 class="mb-35">Commission Settings</h5>
            <div class="d-flex">
                <div class="radio-horizontal-list d-flex flex-wrap">
                    <div class="radio-theme-default custom-radio ">
                        <input class="radio" type="radio" name="radio-optional" value="0" id="radio-hl1">
                        <label for="radio-hl1">
                            <span class="radio-text">Use Default</span>
                        </label>
                    </div>
                    <div class="radio-theme-default custom-radio ">
                        <input class="radio" type="radio" name="radio-optional" value="0" id="radio-hl2">
                        <label for="radio-hl2">
                            <span class="radio-text">Set Custom Commission</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
