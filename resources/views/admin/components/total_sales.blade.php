<div class="col-xxl-4 mb-25">
    <div class="device-chart-box">
        <div class="card border-0">
            <div class="card-header">
                <h6>{{ trans('sales_overview') }}</h6>
                <div class="card-extra">
                    <ul class="card-tab-links nav-tabs nav" role="tablist">
                        <li>
                            <a class="active" href="#se_device-today" data-bs-toggle="tab" id="se_device-today-tab"
                                role="tab" aria-selected="true">{{ trans('today') }}</a>
                        </li>
                        <li>
                            <a href="#se_device-week" data-bs-toggle="tab" id="se_device-week-tab" role="tab"
                                aria-selected="false">{{ trans('week') }}</a>
                        </li>
                        <li>
                            <a href="#se_device-month" data-bs-toggle="tab" id="se_device-month-tab" role="tab"
                                aria-selected="false">{{ trans('month') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- ends: .card-header -->
            <div class="card-body pt-20 pb-30 px-25">
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="se_device-today" role="tabpanel"
                        aria-labelledby="se_device-today-tab">
                        <div class="device-pieChart-wrap position-relative">

                            <div class="">
                                <div class="salesDonutToday"></div>
                            </div>

                        </div>
                        <div class="session-wrap session-wrap--top--4">
                            <div class="session-single">
                                <div class="chart-label">
                                    <span class="label-dot dot-primary"></span>
                                    {{ $data['enrollmet_graph']['today'][0] }}%
                                </div>
                            </div>
                            <div class="session-single">
                                <div class="chart-label">
                                    <span class="label-dot dot-info"></span>
                                    {{ $data['enrollmet_graph']['today'][1] }}%
                                </div>
                            </div>
                            <div class="session-single">
                                <div class="chart-label">
                                    <span class="label-dot dot-warning"></span>
                                    {{ $data['enrollmet_graph']['today'][2] }}%
                                </div>
                            </div>
                        </div>
                        <div class="session-wrap session-wrap--2">
                            <div class="session-single">
                                <strong>{{ $data['enrollmet_graph']['today'][0] }}</strong>
                                <div class="chart-label">
                                    {{ trans('pending') }}
                                </div>
                            </div>
                            <div class="session-single">
                                <strong>{{ $data['enrollmet_graph']['today'][1] }}</strong>
                                <div class="chart-label">
                                    {{ trans('enrolled') }}
                                </div>
                            </div>
                            <div class="session-single">
                                <strong>{{ $data['enrollmet_graph']['today'][2] }}</strong>
                                <div class="chart-label">
                                    {{ trans('completed') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="se_device-week" role="tabpanel" aria-labelledby="se_device-week-tab">
                        <div class="device-pieChart-wrap position-relative">

                            <div class="">
                                <div class="salesDonutWeek"></div>
                            </div>

                        </div>
                        <div class="session-wrap session-wrap--top--4">
                            <div class="session-single">
                                <div class="chart-label">
                                    <span class="label-dot dot-primary"></span>
                                    {{ $data['enrollmet_graph']['week'][0] }}%
                                </div>
                            </div>
                            <div class="session-single">
                                <div class="chart-label">
                                    <span class="label-dot dot-info"></span>
                                    {{ $data['enrollmet_graph']['week'][1] }}%
                                </div>
                            </div>
                            <div class="session-single">
                                <div class="chart-label">
                                    <span class="label-dot dot-warning"></span>
                                    {{ $data['enrollmet_graph']['week'][2] }}%
                                </div>
                            </div>
                        </div>
                        <div class="session-wrap session-wrap--2">
                            <div class="session-single">
                                <strong>{{ $data['enrollmet_graph']['week'][0] }}</strong>
                                <div class="chart-label">
                                    {{ trans('pending') }}
                                </div>
                            </div>
                            <div class="session-single">
                                <strong>{{ $data['enrollmet_graph']['week'][1] }}</strong>
                                <div class="chart-label">
                                    {{ trans('enrolled') }}
                                </div>
                            </div>
                            <div class="session-single">
                                <strong>{{ $data['enrollmet_graph']['week'][2] }}</strong>
                                <div class="chart-label">
                                    {{ trans('completed') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade " id="se_device-month" role="tabpanel"
                        aria-labelledby="se_device-month-tab">
                        <div class="device-pieChart-wrap position-relative">

                            <div class="">
                                <div class="salesDonutMonth"></div>
                            </div>

                        </div>
                        <div class="session-wrap session-wrap--top--4">
                            <div class="session-single">
                                <div class="chart-label">
                                    <span class="label-dot dot-primary"></span>
                                    {{ $data['enrollmet_graph']['month'][0] }}%
                                </div>
                            </div>
                            <div class="session-single">
                                <div class="chart-label">
                                    <span class="label-dot dot-info"></span>
                                    {{ $data['enrollmet_graph']['month'][1] }}%
                                </div>
                            </div>
                            <div class="session-single">
                                <div class="chart-label">
                                    <span class="label-dot dot-warning"></span>
                                    {{ $data['enrollmet_graph']['month'][2] }}%
                                </div>
                            </div>
                        </div>
                        <div class="session-wrap session-wrap--2">
                            <div class="session-single">
                                <strong>{{ $data['enrollmet_graph']['month'][0] }}</strong>
                                <div class="chart-label">
                                    {{ trans('pending') }}
                                </div>
                            </div>
                            <div class="session-single">
                                <strong>{{ $data['enrollmet_graph']['month'][1] }}</strong>
                                <div class="chart-label">
                                    {{ trans('enrolled') }}
                                </div>
                            </div>
                            <div class="session-single">
                                <strong>{{ $data['enrollmet_graph']['month'][2] }}</strong>
                                <div class="chart-label">
                                    {{ trans('completed') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ends: .session-wrap -->
            </div>
            <!-- ends: .card-body -->
        </div>
    </div>
</div>
