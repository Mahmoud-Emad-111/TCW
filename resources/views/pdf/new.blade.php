<html>

<head>
    <link rel="stylesheet" href="{{ asset('public/assets/css/style' . Helper::rlt_ext() . '.min.css') }}">
    <style>
        .draggable {
            border: 2px dashed #8d8d8d;
            padding: 0px 5px;
            cursor: move;
            background-color: #15b57e33;
            top: 0;
            max-width: 500px;
            text-align: center;
        }



        .preview .preview-body {
            width: 937px;
            height: 670px;
            position: relative;
            font-family: Marck Script;
            font-size: 30px;
            /* background-image: url("img/anayat/template.jpg"); */
        }
    </style>
</head>

<body>
    <section class="preview">
        <div id="section-to-print" class="preview-body">
            <img style="width: 100%;" src="{{ asset('public/assets/img/template.jpg') }}" />
            <div class="draggable qrCode"
                style="position: absolute; width: 150px; height: 50px; text-align: center; top: 201px; left: 97.924px;">
                <p style="text-align: center; padding: 4px 0px;">Qr code</p>
            </div>
            <div class="draggable course_language"
                style="position: absolute; width: 170px; height: 51px; top: 470px; left: 680px;">{Instructor}</div>
            <div class="draggable course_completion_date"
                style="position: absolute; width: 150px; height: 50px; top: 201px; left: 680px;">{date}</div>
            <div class="draggable student_name" style="position: absolute;  font-size: 30px; top: 480px; left: 90px;">
                {student}</div>
            <div class="draggable course_placceHolderText" style="position: absolute;  top:300px; left: 212px;">This is
                to certify that Mr. / Ms, {student}
                successfully completed the course with on certificate
                for {course}</div>
        </div>
    </section>
</body>

</html>
