<!-- CERTIFICATE SETUP -->
<div class="p-3">
    <div class="certificate-setting">
        <div class="head">
            <img src="img/anayat/bell 1.png" />
            <span>{{ trans('certificate_settings')}}</span>
        </div>
        <div class="body">
            <h5 class="">{{ trans('certificate_preview')}}</h5>
            @php
                $config = MyApp::getConfig('certificate_positions', true);
                $certificate_template_message = MyApp::getConfig('certificate_template_message');
                $certificate_template_image = MyApp::getConfig('certificate_template_image');
                $positions = [];

                if ($config?->config_value && is_array($config->config_value)) {
                    foreach ($config->config_value as $item) {
                        $id = $item['id'];
                        unset($item['id']); // Remove the 'id' column from the values
                        $positions[$id] = $item;
                    }
                }
            @endphp
            <section class="preview">
                <div class="preview-body">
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
            <div class="mt-1" style="display: flex; justify-content: flex-end;max-width: 937px;">
                <a class="btn btn-primary" href="{{ route('certificate.edit', ['language' => app()->getLocale()]) }}">
                    {{ trans('edit_template')}}
                </a>
            </div>
            <form action="{{ route('certificate.update', ['language' => app()->getLocale()]) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <section class="preview-info-upload">
                    <h5>
                        {{ trans('certificate_template_text')}}
                    </h5>
                    <div class="input-a text-upload">
                        <label>{{ trans('certificate_template_message')}}</label>
                        <textarea placeholder="{{ trans('enter_certificate_template_message')}}" name="config[certificate-setup][certificate_template_message]">{{ isset($certificate_template_message->config_value)
                            ? $certificate_template_message->config_value
                            : 'This is to certify that Mr. / Ms, {student} successfully completed the course with on certificate for {course}' }}</textarea>
                    </div>
                    <div class=" image-upload">
                        <div class="input-a ">
                            <label>{{ trans('certificate_template')}}</label>
                            <!-- Profile picture image-->
                            <label for="file-upload" id="remove_pro_pic" role="button">
                                <img style="width: 100%; height: 150px; object-fit: contain; border-radius: 12px;"
                                    src="{{ isset($certificate_template_image->config_value) ? Storage::url($certificate_template_image->config_value) : asset('public/assets/img/template.jpg') }}"
                                    alt="profile" id="profile-priviewer">
                            </label>
                            <input id="file-upload" type="file"
                                name="datafiles[certificate-setup][certificate_template_image]" class="d-none"
                                accept="image/x-png,image/gif,image/jpeg"
                                onchange="uploadFile(this, 'profile-priviewer')">
                            <div
                                style="color: #333;
                            text-align: center;
                            font-family: Public Sans;
                            font-size: 12px;
                            font-weight: 400;
                            margin-top: 24px;
                            ">
                               {{ trans('nb_make_sure_that_template_size_is_less_than_1mb')}}</div>
                        </div>
                    </div>
                    <div class="mt-1" style="display: flex; justify-content: flex-end;max-width: 937px;">
                        <input class="btn btn-primary" type="submit" value="{{ trans('save') }}">
                    </div>
                </section>
            </form>
        </div>

    </div>
</div>
