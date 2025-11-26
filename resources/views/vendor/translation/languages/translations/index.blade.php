@extends('layout.app')
@section('content')


    <div id="app">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="shop-breadcrumb">

                        <div class="breadcrumb-main">
                            <h4 class="text-capitalize breadcrumb-title"> {{ trans('translations') }}
                            </h4>

                            <div class="flex-wrap breadcrumb-action justify-content-center">
                                <a href="{{ route('languages.translations.create', $language) }}"
                                    class="btn btn-sm btn-primary me-0 radius-md">
                                    {{ trans('add') }}</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <form action="{{ route('languages.translations.index', ['language' => $language]) }}" method="get">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="px-20  orderDatatable global-shadow py-30 px-sm-30 radius-xl w-100 mb-30">
                            <div class="flex-wrap project-top-wrapper d-flex justify-content-between mb-25 mt-n10">
                                <div class="flex-wrap d-flex align-items-center justify-content-center">
                                    <div
                                        class="mt-10 project-search order-search global-shadow d-flex align-items-center gap-5">
                                        <div class="d-flex align-items-center gap-2">
                                            @include('translation::forms.select', [
                                                'name' => 'language',
                                                'items' => $languages,
                                                'submit' => true,
                                                'selected' => $language,
                                            ])
                                        </div>

                                        <!-- End: .project-search -->
                                        <div class="d-flex align-items-center gap-2">
                                            @include('translation::forms.select', [
                                                'name' => 'group',
                                                'items' => $groups,
                                                'submit' => true,
                                                'selected' => Request::get('group'),
                                                'optional' => true,
                                            ])

                                        </div>
                                    </div>
                                    <!-- End: .project-category -->
                                </div><!-- End: .d-flex -->
                                <div class="content-center mt-10 d-flex align-items-center gap-4">


                                    <div class="order-search__form">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="svg replaced-svg">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                        </svg>
                                        @include('translation::forms.search', [
                                            'name' => 'filter',
                                            'value' => Request::get('filter'),
                                        ])

                                    </div>
                                </div><!-- End: .content-center -->
                            </div>
                            <div class="tab-content" id="ap-tabContent">
                                <div class="tab-pane fade show active" id="ap-overview" role="tabpanel"
                                    aria-labelledby="ap-overview-tab">
                                    <!-- Start Table Responsive -->
                                    <div class="table-responsive">
                                        @if (count($translations))
                                            <table class="table mb-0 border-0 table-hover table-borderless">
                                                <thead style="background-color: rgba(116, 85, 247, .15)">
                                                    <tr class="userDatatable-header">
                                                        <th>
                                                            <span class="userDatatable-title">SL</span>
                                                        </th>
                                                        <th>
                                                            <span
                                                                class="userDatatable-title">{{ __('translation::translation.group_single') }}</span>
                                                        </th>
                                                        <th>
                                                            <span
                                                                class="userDatatable-title">{{ __('translation::translation.key') }}</span>
                                                        </th>
                                                        <th>
                                                            <span
                                                                class="userDatatable-title">{{ config('app.locale') }}</span>
                                                        </th>
                                                        <th>
                                                            <span class="userDatatable-title">{{ $language }}</span>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($translations as $type => $items)
                                                        @foreach ($items as $group => $translations)
                                                            @foreach ($translations as $key => $value)
                                                                @if (!is_array($value[config('app.locale')]))
                                                                    <tr>
                                                                        <td>
                                                                            {{ $loop->iteration }}
                                                                        </td>
                                                                        <td>
                                                                            {{ $group }}
                                                                        </td>
                                                                        <td>
                                                                            {{ $key }}
                                                                        </td>
                                                                        <td>
                                                                            {{ $value[config('app.locale')] }}
                                                                        </td>
                                                                        <td>
                                                                            <translation-input
                                                                                initial-translation="{{ $value[$language] }}"
                                                                                language="{{ $language }}"
                                                                                group="{{ $group }}"
                                                                                translation-key="{{ $key }}"
                                                                                route="{{ config('translation.ui_url') }}">
                                                                            </translation-input>
                                                                        </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                        @endforeach
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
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
        </form>

    </div>


@endsection
