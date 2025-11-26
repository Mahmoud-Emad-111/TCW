@extends('layout.instructor')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="shop-breadcrumb">

                <div class="breadcrumb-main">
                    <h4 class="text-capitalize breadcrumb-title">{{ trans('generate_ai_content') }}</h4>

                    <div class="flex-wrap breadcrumb-action justify-content-center">
                        {{--<a href="javascript:showFormModal('{{ route('instructor.ai.assistant.crate', ['language' => app()->getLocale()]) }}','category-form-modal','form-modal','{{ trans('generate_ai_content') }}')" class="btn btn-sm btn-primary me-0 radius-md">
                        <i class="la la-plus"></i> {{ trans('generate_ai_content') }}</a>--}}
                        <button class="btn btn-sm btn-primary me-0 radius-md" id="generate-content-btn">
                            <i class="las la-plus"></i>{{ trans('generate_ai_content') }}
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="tab-content" id="ap-tabContent">
                <div class="tab-pane fade show active" id="ap-overview" role="tabpanel" aria-labelledby="ap-overview-tab">
                    <div class="bg-white redious-border p-20 p-sm-30">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="editor-wrapper mb-4">
                                    <label for="description" class="form-label">{{__('generated_content') }}</label>
                                    <textarea class="template-body ai_description" name="decription"></textarea>
                                    <div class="nk-block-des text-danger">
                                        <p class="description_error error">{{ $errors->first('content') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Generate content -->

    <div class="modal fade new-member " id="generate_content_modal" role="dialog" tabindex="-1" aria-labelledby="generate_content_modal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content radius-xl">
                <div class="modal-header">
                    <h6 class="modal-title fw-500" id="generate_content_modal">{{ trans('generate_ai_content') }}</h6>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('public/assets/img/svg/x.svg') }}" alt="x" class="svg">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="new-member-modal">
                        <form action="#" method="POST">
                            @csrf

                            <label for="use_case">{{ trans('use_case') }}</label>
                            <span class="text-danger">*</span></label>
                            <div class="mb-20 form-group">
                                <div class="use_case">
                                    <select class="js-example-basic-single js-states form-control" id="use_case" name="use_case">
                                        <option value="" selected>{{ trans('select_use_case') }}</option>
                                        @foreach($use_cases as $key=> $use_case)
                                        <option value="{{ $key }}">{{ $use_case }}</option>
                                        @endforeach
                                    </select>
                                    <div class="nk-block-des text-danger">
                                        <p class="use_case_error error">{{ $errors->first('use_case') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-20">
                                <label for="primary_keyword">{{ trans('primary_keyword') }}</label>
                                <span class="text-danger">*</span></label>
                                <input type="text" id="primary_keyword" name="primary_keyword" placeholder="{{ trans('enter_primary_keyword') }}" class="form-control">
                                <div class="nk-block-des text-danger">
                                    <p class="secret_key_error error">{{ $errors->first('secret_key') }}</p>
                                </div>
                            </div>

                            <label for="variants">{{ trans('variants') }}</label>
                            <span class="text-danger">*</span></label>
                            <div class="mb-20 form-group">
                                <div class="variants">
                                    <select class="js-example-basic-single js-states form-control" id="variants" name="variants">
                                        <option value="1">1 {{ trans('variants') }}</option>
                                        <option value="2">2 {{ trans('variants') }}</option>
                                        <option value="3">3 {{ trans('variants') }}</option>
                                    </select>
                                    <div class="nk-block-des text-danger">
                                        <p class="variants_error error">{{ $errors->first('variants') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="button-group d-flex pt-25">
                                <button type="submit" data-bs-dismiss="modal" data-url="{{ route('instructor.ai.content' ,  ['language' => app()->getLocale()]) }}" class="btn btn-primary btn-default btn-squared text-capitalize w-100 generate_content_for_me">{{__('generate_content') }}</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->

</div>

@endsection

@push('script')
<script>
    $('.ai_description').summernote({
        height: 210
    });
    var demoMode = {!! isDemoMode() ? 'true' : 'false' !!};
    // Add an event listener to the button
    $('#generate-content-btn').on('click', function() {
        // Check if the user is in demo mode
        if (demoMode) {
            // Show the Toastr message
            toastr.error(`{{ trans('this_change_is_disable_in_demo_server') }}`);
        } else {
            $('#generate_content_modal').modal('show');
        }
    });
</script>
@endpush