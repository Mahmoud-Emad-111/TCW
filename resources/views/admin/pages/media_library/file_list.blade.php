@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">
                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ $current }}</h4>
                        <div class="breadcrumb-action justify-content-center flex-wrap">
                            <nav aria-label="breadcrumb">
                                <div class="m-0 button-group mt-xl-0 mt-sm-10 float-end">
                                    <!-- Button trigger modal -->
                                    <a href="{{ route('media_library', ['language' => app()->getLocale(), 'directory' => $parent]) }}"
                                        class="btn btn-primary">
                                        <i class="la la-arrow-circle-left"></i> {{ trans('back')}}
                                    </a>

                                    {{-- <button type="button" class="btn btn-sm btn-primary me-0 radius-md"
                                        data-bs-toggle="modal" data-bs-target="#add-new-assets">
                                        <i class="la la-plus">New Assets</i>
                                    </button> --}}
                                </div>

                            </nav>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <div class="container-fluid">
        <div class="card p-4">

            <!-- search file section -->
            {{-- <div class="search-file-section">
                <form id="media_filtering" action="">

                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <p class="fs-14 color-gray text-capitalize mb-10 mb-md-0  me-10">Media Type</p>
                            <select class="form-select" aria-label="Default select example" name="filter_option"
                                onchange="media_filtering()">
                                <option selected>Select Menu</option>
                                <option value="asc" @if ($filter_option == 'asc') selected="" @endif>New To Old
                                </option>
                                <option value="desc" @if ($filter_option == 'desc') selected="" @endif>Old To New
                                </option>
                            </select>

                        </div>
                        <div class="col-md-9 col-sm-6">
                            <p class="fs-14 color-gray text-capitalize mb-10 mb-md-0  me-10">Search By File Name</p>
                            <div class="row">
                                <div class="col-md-10 col-sm-10">
                                    <div class="mb-3 input-group input-group-lg">
                                        <input type="text" class="form-control" id="exampleInputEmail1"
                                            aria-describedby="emailHelp" name="search_query">
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-2">
                                    <button type="submit" class="btn btn-primary btn-sm"> search</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>

            </div> --}}
            <!-- Files display sectiob -->
            <div class="file-display-section">
                <div class="row">

                    @foreach ($media_files as $media)
                        <div class="col-lg-1 col-md-2 col-sm-4 col-6">
                            @if ($media['type'] == 'file')
                                @if (in_array($media['ext'], ['svg', 'jpg', 'png', 'jpeg', 'gif', 'bmp', 'tif', 'tiff']))
                                    <a
                                        href="{{ route('media_library.download', ['language' => app()->getLocale(), 'filePath' => base64_encode($media['path'])]) }}">
                                        <img src="{{ Storage::url($media['path']) }}" alt="{{ $media['name'] }}"
                                            width="100%">
                                    </a>
                                @elseif ($media['ext'] == 'pdf')
                                    <a
                                        href="{{ route('media_library.download', ['language' => app()->getLocale(), 'filePath' => base64_encode($media['path'])]) }}">
                                        <img src="{{ asset('public/assets/img/pdf.png') }}" alt="{{ $media['name'] }}"
                                            width="100%">
                                    </a>
                                @elseif ($media['ext'] == 'zip')
                                    <a
                                        href="{{ route('media_library.download', ['language' => app()->getLocale(), 'filePath' => base64_encode($media['path'])]) }}">
                                        <img src="{{ asset('public/assets/img/zip.png') }}" alt="{{ $media['name'] }}"
                                            width="100%">
                                    </a>
                                @else
                                    <a
                                        href="{{ route('media_library.download', ['language' => app()->getLocale(), 'filePath' => base64_encode($media['path'])]) }}">
                                        <img src="{{ asset('public/assets/img/svg/file.svg') }}"
                                            alt="{{ $media['name'] }}" width="100%">
                                    </a>
                                @endif
                            @else
                                <a
                                    href="{{ route('media_library', ['language' => app()->getLocale(), 'directory' => base64_encode($media['path'])]) }}">
                                    <img src="{{ asset('public/assets/img/svg/file.svg') }}" alt="{{ $media['name'] }}"
                                        width="100%">
                                </a>
                            @endif
                            <p>{{ $media['name'] }}</p>
                        </div>
                    @endforeach

                </div>
                {{-- <div class="row">
                    <div class="col-8">
                    </div>
                    <div class="col-4">
                        <div class="file-preview">
                            <img id="file-preview" src="{{ asset('public/assets/img/rectangle 1521.png') }}" alt="file preview"
                                height="280" width="90%">
                            <p class="mt-2">File Name.jpg</p>
                            <div class="download-delete mt-4">
                                <a id="download-media" href="{{ asset('public/assets/img/rectangle 1521.png') }}" target="_blank"
                                    download class="float-start border border-none">
                                    <i class="la la-download mr-2"></i>
                                    <span>{{ 'Download' }}</span>
                                </a>
                                <button class="float-start border border-none">
                                    <i class="la la-arrow-down">Download</i>

                                </button>
                                <button data-bs-toggle="modal" data-bs-target="#delete-assets"
                                    class="float-end border border-none"><i class="la la-trash text-red"></i></button>
                            </div>
                        </div>

                    </div>
                </div> --}}
            </div>
        </div>
    </div>


    <!--===================================== -->
    <!-- Add New Assets -->
    {{-- <div class="modal fade new-member " id="add-new-assets" role="dialog" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content radius-xl">
                <div class="modal-header">
                    <h6 class="modal-title fw-500" id="staticBackdropLabel">Add New Asset</h6>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('public/assets/img/svg/x.svg') }}" alt="x" class="svg">
                    </button>
                </div>
                <div class="modal-body">
                    <div id="img-preview"></div>
                    <div class="file-upload">
                        <form action="{{ route('media_library.store', ['language' => app()->getLocale()]) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <p class="mb-2">Please select your file <span style="color: red">*</span></p>
                            <input type="file" id="choose-file" name="media_file" />
                            <button type="submit" class="btn btn-primary btn-sm mt-2">Upload </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- Modal -->

    <!-- Add New Assets -->
    {{-- <div class="modal fade new-member " id="delete-assets" role="dialog" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content radius-xl">
                <div class="modal-header">
                    <h6 class="modal-title fw-500" id="staticBackdropLabel">Add New Asset</h6>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('public/assets/img/svg/x.svg') }}" alt="x" class="svg">
                    </button>
                </div>
                <div class="modal-body">
                    <div id="img-preview"></div>
                    <div class="file-upload">
                        <form action="{{ route('media_library.store', ['language' => app()->getLocale()]) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <p class="mb-2">Please select your file <span style="color: red">*</span></p>
                            <input type="file" id="choose-file" name="media_file" />
                            <button type="submit" class="btn btn-primary btn-sm mt-2">Upload </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- Modal -->
    <!--===================================== -->
@endsection

@push('script')
    <script>
        const chooseFile = document.getElementById("choose-file");
        const imgPreview = document.getElementById("img-preview");
        chooseFile.addEventListener("change", function() {
            getImgData();
        });

        function getImgData() {
            const files = chooseFile.files[0];
            if (files) {
                const fileReader = new FileReader();
                fileReader.readAsDataURL(files);
                fileReader.addEventListener("load", function() {
                    imgPreview.style.display = "block";
                    imgPreview.innerHTML = '<img  src="' + this.result + '" />';
                });
            }
        }

        function selectedFile() {
            var imageField = document.getElementById('single-file').dataset;
            var filePreview = document.getElementById('file-preview');
            var imageField = document.getElementById('single-file').dataset;
            document.getElementById('file-preview').src = imageField.filepath;
            console.log(imageField);

        }
        // 

        document.getElementById("single-file").addEventListener("click", function() {
            console.log('2nd');
            var imageField = document.getElementById('single-file').dataset;
            var filePreview = document.getElementById('file-preview');
            var downloadMedia = document.getElementById('download-media');
            var imageField = document.getElementById('single-file').dataset;
            document.getElementById('file-preview').src = imageField.filepath;
            downloadMedia.href = imageField.filepath;
            console.log(imageField);
        });
        // filtering
        function media_filtering(el) {
            $('#media_filtering').submit();
        }
    </script>
@endpush


<style>
    #img-preview {
        display: none;
        width: 155px;
        border: 2px dashed #333;
        margin-bottom: 20px;
    }

    #img-preview img {
        width: 100%;
        height: auto;
        display: block;
    }
</style>
