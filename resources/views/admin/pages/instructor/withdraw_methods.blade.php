@section('title', $title)
@section('description', $description)
@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">
                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('withdraw-methods') }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid pb-20">
        <div class="row">


            <div class="payments">
                <div class="row align-items-center g-4">
                    @foreach ($withdraw_methods as $method)
                        <div class="col-md-6 col-lg-5">
                            <div class="cardpayment">
                                <div class="cardpayment-header">
                                    <figure class="paymentlogo">
                                        <img src="{{ Storage::url($method->method_icon) }}" alt="payment-logo"
                                            class="img-fluid">
                                    </figure>
                                    <h5 class="paytype">{{ $method->method_title }}</h5>
                                </div>

                                <div class="cardpayment-body">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <h5 class="paymenttitle">{{ trans('active_status') }}</h5>
                                        <div class="form-check form-switch form-switch-secondary form-switch-sm me-0"
                                            onclick="location.href='{{ route('admin.instructor.withdraw-method.status', ['language' => app()->getLocale(), 'withdraw_method' => $method->id]) }}'">
                                            <input type="checkbox" class="form-check-input" id="switch-s1"
                                                {{ $method->status ? 'checked' : '' }}>
                                            <label class="form-check-label" for="switch-s1"></label>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between">
                                        <h5 class="paymenttitle">{{ trans('is_default') }}</h5>
                                        <div class="form-check form-switch form-switch-secondary form-switch-sm me-0"
                                            onclick="location.href='{{ route('admin.instructor.withdraw-method.default', ['language' => app()->getLocale(), 'withdraw_method' => $method->id]) }}'">
                                            <input type="checkbox" class="form-check-input" id="switch-s2"
                                                {{ $method->is_default ? 'checked' : '' }}>
                                            <label class="form-check-label" for="switch-s2"></label>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center gap-1">
                                        <h5 class="paymenttitle">{{ trans('required_fields') }}:</h5>
                                        <p class="paymenttext">{{ $method->required_fields }}</p>
                                    </div>
                                </div>

                                <div class="cardpayment-footer">
                                    <a href="#" class="paymentlink">{{ trans('read_docs') }}</a>

                                    <div class="d-flex align-items-center gap-1">
                                        <button type="button" class="btn-danger" style="border-radius: 5px"
                                            onclick="deleteData('delete-withdraw-method-form-{{ $method->id }}','{{ trans('are-you-sure') }}','{{ trans('you-want-remove-withdraw-method') }}')">Delete</button>
                                        <form
                                            action="{{ route('admin.instructor.withdraw-methods.destroy', ['language' => app()->getLocale(), 'withdraw_method' => $method->id]) }}"
                                            method="post" id="delete-withdraw-method-form-{{ $method->id }}">
                                            @csrf
                                            @method('delete')
                                        </form>
                                        <button type="button" class="btn-success" style="border-radius: 5px"
                                            onclick="editModal('{{ route('admin.instructor.withdraw-methods.show', ['language' => app()->getLocale(), 'withdraw_method' => $method->id]) }}','withdraw-method-form-modal','form-modal','{{ trans('edit-withdraw-method') }}')">Set
                                            up</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach


                    <div class="col-12">
                        <button
                            onclick="editModal('{{ route('admin.instructor.withdraw-methods.create', ['language' => app()->getLocale()]) }}','withdraw-method-form-modal','form-modal','{{ trans('add-withdraw-method') }}')"
                            href="http://localhost/get-lms-laravel/admin/en/landing-page-settings-index"
                            class="btn btn-primary">
                            <span class="uil uil-plus"></span>
                            <span>{{ trans('add-withdraw-method') }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Withdraw Method Form -->
    <div class="modal fade new-member " id="withdraw-method-form-modal" role="dialog" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content radius-xl">
                <div class="modal-header">
                    <h6 class="modal-title fw-500" id="staticBackdropLabel">{{ trans('add-withdraw-method') }}
                    </h6>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('public/assets/img/svg/x.svg') }}" alt="x" class="svg">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="new-member-modal" id="form-modal">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
@endsection
