@extends('layout.blank')
@section('content')
    <div class="container-fluid">
        <div class="p-3">
            <div class="certificate-setting">
                <div class="body" style="margin: 0px !important;">
                    <section class="preview">
                        <div class="preview-body" id="container">
                            <img style="width: 100%;"
                                src="{{ isset($certificate_template_image->config_value) ? Storage::url($certificate_template_image->config_value) : asset('public/assets/img/template.jpg') }}" />
                            {{-- <div class="draggable qrCode" data-id="qr-code"
                                style="position: absolute; width: 150px; height: 50px; text-align: center; top: {{ isset($positions['pr-code']['top']) ? $positions['pr-code']['top'] : '201' }}px; left: {{ isset($positions['qr-code']['left']) ? $positions['qr-code']['left'] : '97.924' }}px;">
                                <p style="text-align: center; padding: 4px 0px;">Qr code</p>
                            </div> --}}
                            <div class="draggable course_language" data-id="instructor"
                                style="position: absolute; width: 170px; height: 51px; top: {{ isset($positions['instructor']['top']) ? $positions['instructor']['top'] : '480' }}px; left: {{ isset($positions['instructor']['left']) ? $positions['instructor']['left'] : '694' }}px;">
                                {Instructor}</div>
                            <div class="draggable course_completion_date" data-id="date"
                                style="position: absolute; width: 150px; height: 50px; top: {{ isset($positions['date']['top']) ? $positions['date']['top'] : '201' }}px; left: {{ isset($positions['date']['left']) ? $positions['date']['left'] : '680' }}px;">
                                {date}
                            </div>
                            <div class="draggable student_name" data-id="student"
                                style="position: absolute;  font-size: 30px; top: {{ isset($positions['student']['top']) ? $positions['student']['top'] : '480' }}px; left: {{ isset($positions['student']['left']) ? $positions['student']['left'] : '87' }}px;">
                                {student}</div>
                            <div class="draggable course_placceHolderText" data-id="content"
                                style="position: absolute;  top:{{ isset($positions['content']['top']) ? $positions['content']['top'] : '280' }}px; left: {{ isset($positions['content']['left']) ? $positions['content']['left'] : '212' }}px;">
                                {{ isset($certificate_template_message->config_value)
                                    ? $certificate_template_message->config_value
                                    : 'This is to certify that Mr. / Ms, {student} successfully completed the course with on certificate for {course}' }}
                            </div>
                        </div>
                    </section>

                    <div
                        style="color: #000;
                        font-size: 20px;
                        font-weight: 600;
                        margin-bottom: 31px;">
                        {{ trans('rules') }}
                    </div>
                    <ul style="margin-bottom: 40px; margin-left: 20px;">
                        <li style="list-style-type: disc;">
                            {{ trans('you_can_change_the_text_position_by_drag_and_drop') }}
                        </li>
                        <li style="list-style-type: disc;">
                            {{ trans('drag_out_of_the_certificate_layout_to_keep_an_object_hidden') }}
                        </li>
                        <li style="list-style-type: disc;">
                            {{ trans('after_changing_your_text_position_click_the_update_button') }}
                        </li>
                    </ul>
                    <div style="display: flex; justify-content: flex-end; max-width: 937px;">
                        <!-- Form to submit text box positions -->
                        <form id="positionForm"
                            action="{{ route('configuration.update', ['language' => app()->getLocale(), 'tab' => 'certificate_positions', 'certificate_setup']) }}"
                            method="post">
                            @csrf
                            <input type="hidden" name="value" id="positionsInput">
                            <div class="row">
                                <div class="col">
                                    <a href="{{ route('configuration', ['language' => app()->getLocale(), 'tab' => 'certificate-setup']) }}"
                                        class="btn btn-info">
                                        {{ trans('back') }}
                                    </a>
                                </div>
                                <div class="col">
                                    <button class="btn btn-primary" type="button" id="saveButton">{{ trans('save') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let container = document.getElementById('container');
            let textPositions = [
                // {
                //     id: 'qr-code',
                //     left: {{ isset($positions['qr-code']['left']) ? $positions['qr-code']['left'] : '97.924' }},
                //     top: {{ isset($positions['qr-code']['left']) ? $positions['qr-code']['top'] : '201' }}
                // },
                {
                    id: 'instructor',
                    left: {{ isset($positions['instructor']['left']) ? $positions['instructor']['left'] : '694' }},
                    top: {{ isset($positions['instructor']['top']) ? $positions['instructor']['top'] : '440' }}
                },
                {
                    id: 'date',
                    left: {{ isset($positions['date']['left']) ? $positions['date']['left'] : '680' }},
                    top: {{ isset($positions['date']['top']) ? $positions['date']['top'] : '201' }}
                },
                {
                    id: 'student',
                    left: {{ isset($positions['student']['left']) ? $positions['student']['left'] : '87' }},
                    top: {{ isset($positions['student']['top']) ? $positions['student']['top'] : '480' }}
                },
                {
                    id: 'content',
                    left: {{ isset($positions['content']['left']) ? $positions['content']['left'] : '212' }},
                    top: {{ isset($positions['content']['top']) ? $positions['content']['top'] : '280' }}
                },
            ];

            function makeDraggable(element) {
                let offsetX, offsetY, isDragging = false;

                element.addEventListener('mousedown', function(e) {
                    isDragging = true;
                    offsetX = e.clientX - parseInt(element.style.left);
                    offsetY = e.clientY - parseInt(element.style.top);
                });

                document.addEventListener('mousemove', function(e) {
                    if (!isDragging) return;

                    let x = e.clientX - offsetX;
                    let y = e.clientY - offsetY;

                    element.style.left = x + 'px';
                    element.style.top = y + 'px';

                    // Update the position in the array only if the element has been moved
                    updatePosition(element);
                });

                document.addEventListener('mouseup', function() {
                    isDragging = false;
                });
            }

            function updatePosition(element) {
                let index = Array.from(container.children).indexOf(element);
                let id = element.getAttribute('data-id');
                let defaultLeft = parseInt(element.style.left);
                let defaultTop = parseInt(element.style.top);

                // Check if the element has been moved from its default position
                let hasBeenMoved = defaultLeft !== 50 * (index) || defaultTop !== 50;

                // Update the position in the array only if the element has been moved
                if (hasBeenMoved) {
                    textPositions[index - 1] = {
                        id: id,
                        left: defaultLeft,
                        top: defaultTop,
                    };
                }
            }

            document.querySelectorAll('.draggable').forEach(function(textBox) {
                makeDraggable(textBox);
            });

            document.getElementById('saveButton').addEventListener('click', function() {
                // Set the value of the positions input with the JSON representation of the array
                document.getElementById('positionsInput').value = JSON.stringify(textPositions);

                // Submit the form
                document.getElementById('positionForm').submit();
            });


            // document.getElementById('saveButton').addEventListener('click', function() {
            //     // Send all text box positions to the server
            //     sendPositionsToServer(textPositions);
            // });

            // function sendPositionsToServer(positions) {
            //     console.log(positions);
            //     fetch('{{ route('configuration.update', ['language' => app()->getLocale(), 'tab' => 'certificate_positions', 'certificate_setup']) }}', {
            //             method: 'POST',
            //             headers: {
            //                 'Content-Type': 'application/json',
            //                 'X-CSRF-TOKEN': "{{ csrf_token() }}",
            //             },
            //             body: JSON.stringify({
            //                 value: positions
            //             }),
            //         })
            //         .then(response => response.json())
            //         .then(data => console.log('Text box positions sent:', data))
            //         .catch(error => console.error('Error sending text box positions:', error));
            // }
        });
    </script>
@endpush
