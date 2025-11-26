
@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">

                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('page-setup') }}</h4>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 card p-2">
                <form action="{{ route('admin.page_settings', ['language' => app()->getLocale(), 'page' => $page]) }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-20 form-group">
                        <label class="form-label" for="editor">{{ trans($page) }}</label>
                        <textarea name="config_value" class="form-control" id="editor" cols="30" rows="10">{!! isset($data) ? $data->config_value : '' !!}</textarea>
                    </div>

                    <div class="button-group d-flex pt-25">
                        <button type="submit"
                            class="btn btn-primary btn-default btn-squared text-capitalize">{{ trans('submit') }}
                        </button>
                    </div>
                </form>
            </div><!-- End: .col -->
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ asset('public/assets/ckeditor/ckeditor/ckeditor.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Replace the textarea with CKEditor
            CKEDITOR.replace('editor', {
                // Configuration options (if needed)
            });
        })
    </script>
@endpush
