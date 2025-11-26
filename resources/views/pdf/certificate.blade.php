@extends('layout.pdf')
@section('content')
    <div class="container-fluid">
        <div class="p-3">
            <div class="certificate-setting">
                <div class="body" style="margin: 0px !important;">
                    <section class="preview">
                        <div class="preview-body" id="container">
                            <?php
                            $imagePath = isset($certificate_template_image->config_value) ? Storage::url($certificate_template_image->config_value) : public_path('assets/img/template.jpg');
                            $base64Image = base64_encode(file_get_contents($imagePath));
                            $imageData = 'data:image/png;base64,' . $base64Image;
                            ?>
                            <img style="width: 100%;" src="{{ $imageData }}" />
                            {{-- <div class="draggable qrCode" data-id="qr-code"
                                style="position: absolute; width: 150px; height: 50px; text-align: center; top: {{ isset($positions['pr-code']['top']) ? $positions['pr-code']['top'] : '201' }}px; left: {{ isset($positions['qr-code']['left']) ? $positions['qr-code']['left'] : '97.924' }}px;">
                                <p style="text-align: center; padding: 4px 0px;">Qr code</p>
                            </div> --}}
                            <div class="draggable course_language" data-id="instructor"
                                style="position: absolute; width: 170px; height: 51px; top: {{ isset($positions['instructor']['top']) ? $positions['instructor']['top'] : '480' }}px; left: {{ isset($positions['instructor']['left']) ? $positions['instructor']['left'] : '694' }}px;">
                                {{ $instructor }}</div>
                            <div class="draggable course_completion_date" data-id="date"
                                style="position: absolute; width: 150px; height: 50px; top: {{ isset($positions['date']['top']) ? $positions['date']['top'] : '201' }}px; left: {{ isset($positions['date']['left']) ? $positions['date']['left'] : '680' }}px;">
                                {{ $date }}
                            </div>
                            <div class="draggable student_name" data-id="student"
                                style="position: absolute;  font-size: 30px; top: {{ isset($positions['student']['top']) ? $positions['student']['top'] : '480' }}px; left: {{ isset($positions['student']['left']) ? $positions['student']['left'] : '87' }}px;">
                                {{ $student }}</div>
                            <div class="draggable course_placceHolderText" data-id="content"
                                style="position: absolute;  top:{{ isset($positions['content']['top']) ? $positions['content']['top'] : '280' }}px; left: {{ isset($positions['content']['left']) ? $positions['content']['left'] : '212' }}px;">
                                {{ isset($certificate_template_message->config_value)
                                    ? $certificate_template_message->config_value
                                    : 'This is to certify that Mr. / Ms, {student} successfully completed the course with on certificate for {course}' }}
                            </div>
                        </div>
                    </section>
                </div>

            </div>
        </div>

    </div>
@endsection
