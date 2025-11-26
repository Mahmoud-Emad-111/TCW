<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>
        .draggable {
            border: 2px dashed #8d8d8d;
            padding: 0px 5px;
            cursor: move;
            background-color: #15b57e33;
            top: 0;
            max-width: 500px;
        }

        .certificate-setting {
            padding: 54px 31px;
            background: var(--white);
            border-radius: .625rem;
        }

        .certificate-setting .head {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .certificate-setting .head img {
            width: 40px;
            height: 40px;
        }

        .certificate-setting .head span {
            color: #212B36;
            font-family: Public Sans;
            font-size: 22px;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
        }

        .certificate-setting .body {
            margin-top: 66px;
            margin-left: 64px;
        }

        .certificate-setting .body .preview {
            max-width: 937px;
            overflow-x: auto;
        }

        .certificate-setting .body h5 {
            color: #333;
            font-family: Public Sans;
            font-size: 20px;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
            margin: 0px !important;
            margin-bottom: 26px !important;
        }

        .certificate-setting .body .preview .preview-body {
            width: 937px;
            position: relative;
            font-family: Marck Script;
            font-size: 30px;
        }


        .certificate-setting .body .preview-info-upload {
            margin-top: 52px;
            max-width: 935px;
        }

        .certificate-setting .body .preview-info-upload h5 {
            color: #333;
            font-family: Public Sans;
            font-size: 20px;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
            margin: 0px !important;
            margin-bottom: 31px !important;
        }

        .input-a {
            display: flex;
            flex-direction: column;
        }

        .input-a label {
            color: #333;
            font-family: Public Sans;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .text-upload textarea {
            border-radius: 5px;
            border: 1px solid #E4E4E4;
            background: #FFF;
            min-height: 91px;
            color: #758590;
            font-weight: 400;
        }

        .image-upload {
            margin-top: 48px;
            display: flex;
            gap: 78px;
        }

        .course_placceHolderText {
            padding: 5px;
            height: 187px;
            width: 695px;
            text-align: center;
        }

        .qrCode p {
            margin: 0px !important;
            padding: 0px !important;
        }

        .course_completion_date {
            text-align: center;
        }

        .student_name {
            width: 142px;
            height: 50px;
            padding: 1px;
            text-align: center;
        }
    </style>
</head>

<body>
    @yield('content')
    {{-- <script src="{{ asset('public/assets/js/plugins.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/script.min.js') }}"></script> --}}
</body>

</html>
