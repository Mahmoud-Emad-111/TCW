<div class="col-xxl-8">
    <div class="row">
        <div class="col-xxl-12 col-sm-6 mb-25">
            <!-- Card 1  -->
            <div class="ap-po-details ap-po-details--2 p-25 radius-xl d-flex justify-content-between">
                <div class="overview-content w-100">
                    <div class=" ap-po-details-content d-flex flex-wrap justify-content-between">
                        <div class="ap-po-details__titlebar">
                            <h1>{{ $commission_earnings }}+</h1>
                            <p>{{ trans('commission-earnings') }}</p>
                        </div>
                        <div class="ap-po-details__icon-area">
                            <div class="svg-icon order-bg-opacity-primary color-primary">
                                <i class="uil uil-usd-circle"></i>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
            <!-- Card 1 End  -->
        </div>
        <div class="col-xxl-6 col-sm-6 mb-25">
            <!-- Card 2 -->
            <div class="ap-po-details ap-po-details--2 p-25 radius-xl d-flex justify-content-between">
                <div class="overview-content w-100">
                    <div class=" ap-po-details-content d-flex flex-wrap justify-content-between">
                        <div class="ap-po-details__titlebar">
                            <h1>{{ $total_expense }}</h1>
                            <p>{{ trans('total-expense') }}</p>
                        </div>
                        <div class="ap-po-details__icon-area">
                            <div class="svg-icon order-bg-opacity-info color-info">
                                <i class="uil uil-usd-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- Card 2 End  -->
        </div>
        <div class="col-xxl-6 col-sm-6 mb-25">
            <!-- Card 3 -->
            <div class="ap-po-details ap-po-details--2 p-25 radius-xl d-flex justify-content-between">
                <div class="overview-content w-100">
                    <div class=" ap-po-details-content d-flex flex-wrap justify-content-between">
                        <div class="ap-po-details__titlebar">
                            <h1>{{ formatCurrency($commission_earnings - $total_expense) }}</h1>
                            <p>{{ trans('net-profits') }}</p>
                        </div>
                        <div class="ap-po-details__icon-area">
                            <div class="svg-icon order-bg-opacity-secondary color-secondary">
                                <i class="uil uil-usd-circle"></i>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
            <!-- Card 3 End  -->
        </div>
    </div>
</div>

@include('admin.components.report.earning_growth')
