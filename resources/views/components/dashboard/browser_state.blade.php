<div class="col-xxl-6 col-lg-6 mb-25">

    <div class="card border-0 px-25 browser-states">
        <div class="card-header px-0 border-0">
            <h6>{{ trans('new_instructor') }}</h6>
            {{-- <div class="card-extra">
                    <ul class="card-tab-links nav-tabs nav" role="tablist">
                      <li>
                        <a class="active" href="#t_selling-today2" data-bs-toggle="tab" id="t_selling-today2-tab" role="tab" aria-selected="true">Today</a>
                      </li>
                      <li>
                        <a href="#t_selling-week2" data-bs-toggle="tab" id="t_selling-week2-tab" role="tab" aria-selected="true">Week</a>
                      </li>
                      <li>
                        <a href="#t_selling-month3" data-bs-toggle="tab" id="t_selling-month3-tab" role="tab" aria-selected="true">Month</a>
                      </li>
                    </ul>
                  </div> --}}
        </div>
        <div class="card-body p-0">
            <div class="tab-content">
                <div class="tab-pane fade active show" id="t_selling-today2" role="tabpanel"
                    aria-labelledby="t_selling-today2-tab">
                    <div class="selling-table-wrap">
                        <div class="table-responsive">
                            <table class="table table--default table-borderless">
                                <thead style="background-color: rgba(116, 85, 247, .15)">
                                    <tr>
                                        <th>{{ trans('name') }}</th>
                                        <th>{{ trans('total_course') }}</th>
                                        <th>{{ trans('revenue') }}</th>
                                        <th>{{ trans('status') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data['top_five_instructor'] as $instructor)
                                        <tr>
                                            <td>
                                                <div class="selling-product-img d-flex align-items-center">
                                                    <img class="rounded-circle radius-xs img-fluid order-bg-opacity-primary"
                                                        src="{{ Storage::url($instructor->logo) }}" alt="img">
                                                    <span>{{ $instructor->name }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $instructor->course_count }}</td>
                                            <td>{{ formatCurrency($instructor->admin_commission ?? 0) }}</td>
                                            <td>
                                                <div class="orderDatatable-status d-inline-block">
                                                    @if ($instructor->status == null)
                                                        <span
                                                            class="order-bg-opacity-primary text-primary rounded-pill active">Pending</span>
                                                    @elseif ($instructor->status == 1)
                                                        <span
                                                            class="order-bg-opacity-success text-success rounded-pill active">Approved</span>
                                                    @else
                                                        <span
                                                            class="order-bg-opacity-danger text-danger rounded-pill active">Denied</span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="t_selling-week2" role="tabpanel" aria-labelledby="t_selling-week2-tab">
                    <div class="selling-table-wrap">
                        <div class="table-responsive">
                            <table class="table table--default table-borderless">
                                <thead>
                                    <tr>
                                        <th>{{ trans('customer') }}</th>
                                        <th>{{ trans('session') }}</th>
                                        <th>{{ trans('bounce_rate') }}</th>
                                        <th>{{ trans('cte') }}</th>
                                        <th>{{ trans('goal_conv_rate') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <span>Google Chrome</span>
                                            </div>
                                        </td>
                                        <td>92,345</td>
                                        <td>3.5%</td>
                                        <td>
                                            12025
                                        </td>
                                        <td>90%</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <span>Mozila Firefox</span>
                                            </div>
                                        </td>
                                        <td>92,345</td>
                                        <td>3.5%</td>
                                        <td>
                                            12025
                                        </td>
                                        <td>90%</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <span>Apple Safari</span>
                                            </div>
                                        </td>
                                        <td>92,345</td>
                                        <td>3.5%</td>
                                        <td>
                                            12025
                                        </td>
                                        <td>90%</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <span>Internet Explorer</span>
                                            </div>
                                        </td>
                                        <td>92,345</td>
                                        <td>3.5%</td>
                                        <td>
                                            12025
                                        </td>
                                        <td>90%</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <span>Opera Mini</span>
                                            </div>
                                        </td>
                                        <td>92,345</td>
                                        <td>3.5%</td>
                                        <td>
                                            12025
                                        </td>
                                        <td>90%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="t_selling-month3" role="tabpanel" aria-labelledby="t_selling-month3-tab">
                    <div class="selling-table-wrap">
                        <div class="table-responsive">
                            <table class="table table--default table-borderless">
                                <thead>
                                    <tr>
                                        <th>{{ trans('customer') }}</th>
                                        <th>{{ trans('session') }}</th>
                                        <th>{{ trans('bounce_rate') }}</th>
                                        <th>{{ trans('cte') }}</th>
                                        <th>{{ trans('goal_conv_rate') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <span>Google Chrome</span>
                                            </div>
                                        </td>
                                        <td>73,345</td>
                                        <td>3.5%</td>
                                        <td>
                                            12025
                                        </td>
                                        <td>90%</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <span>Mozila Firefox</span>
                                            </div>
                                        </td>
                                        <td>45,345</td>
                                        <td>3.5%</td>
                                        <td>
                                            12025
                                        </td>
                                        <td>90%</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <span>Apple Safari</span>
                                            </div>
                                        </td>
                                        <td>57,345</td>
                                        <td>3.5%</td>
                                        <td>
                                            12025
                                        </td>
                                        <td>90%</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <span>Internet Explorer</span>
                                            </div>
                                        </td>
                                        <td>92,345</td>
                                        <td>3.5%</td>
                                        <td>
                                            12025
                                        </td>
                                        <td>90%</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <span>Opera Mini</span>
                                            </div>
                                        </td>
                                        <td>78,345</td>
                                        <td>1.5%</td>
                                        <td>
                                            48584
                                        </td>
                                        <td>80%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
