@extends('layout.app')
@section('content')


    <div id="app">

        @if (count($languages))
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="shop-breadcrumb">

                            <div class="breadcrumb-main">
                                <h4 class="text-capitalize breadcrumb-title"> {{ trans('languages') }}
                                </h4>

                                <div class="flex-wrap breadcrumb-action justify-content-center">
                                    <a href="{{ route('languages.create') }}" class="btn btn-sm btn-primary me-0 radius-md">
                                        {{ trans('add') }}</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="px-20 userDatatable orderDatatable global-shadow py-30 px-sm-30 radius-xl w-100 mb-30">

                            <div class="tab-content" id="ap-tabContent">
                                <div class="tab-pane fade show active" id="ap-overview" role="tabpanel"
                                    aria-labelledby="ap-overview-tab">
                                    <!-- Start Table Responsive -->
                                    <div class="table-responsive">
                                        <table class="table mb-0 border-0 table-hover table-borderless">
                                            <thead style="background-color: rgba(116, 85, 247, .15)">
                                                <tr class="userDatatable-header">
                                                    <th>
                                                        <span class="userDatatable-title">{{ trans('sl') }}</span>
                                                    </th>
                                                    <th>
                                                        <span
                                                            class="userDatatable-title">{{ __('translation::translation.language_name') }}</span>
                                                    </th>
                                                    <th>
                                                        <span
                                                            class="userDatatable-title">{{ __('translation::translation.locale') }}</span>
                                                    </th>
                                                    <th class="text-center">
                                                        <span class="userDatatable-title">{{ trans('action') }}</span>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($languages as $language => $name)
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">

                                                                <div class="orderDatatable-title">
                                                                    <p class="mb-0 d-block">
                                                                        {{ $loop->iteration }}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="orderDatatable-title">
                                                                {{ $name }}
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="orderDatatable-status d-inline-block">
                                                                {{ $language }}
                                                            </div>
                                                        </td>
                                                        <td class="text-center">

                                                            <a class=" material-icons language-material-icons"
                                                                href="{{ route('languages.translations.index', $language) }}">
                                                                visibility
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- Table Responsive End -->
                                </div>

                            </div>

                            <div class="d-flex justify-content-md-end justify-content-center mt-15 pt-25 border-top">

                            </div>
                        </div><!-- End: .userDatatable -->
                    </div><!-- End: .col -->
                </div>

            </div>
        @endif

    </div>


@endsection
