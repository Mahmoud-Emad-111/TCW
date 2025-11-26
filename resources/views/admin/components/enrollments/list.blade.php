<div class="tab-content" id="ap-tabContent">
    <div class="tab-pane fade show active" id="ap-overview" role="tabpanel" aria-labelledby="ap-overview-tab">
        <!-- Start Table Responsive -->
        <div class="table-responsive">
            <table class="table mb-0 border-0 table-hover table-borderless">
                <thead>
                    <tr class="userDatatable-header">
                        <th>
                            <div class="d-flex align-items-center">

                                <div class="bd-example-indeterminate">
                                    <div class="checkbox-theme-default custom-checkbox check-all">
                                        <label for="check-23e">
                                            <span class="checkbox-text">
                                                Enroll ID

                                            </span>
                                        </label>
                                    </div>
                                </div>

                            </div>
                        </th>
                        <th>
                            <span class="userDatatable-title">Student Name</span>
                        </th>
                        <th>
                            <span class="userDatatable-title">Amount</span>
                        </th>
                        <th>
                            <span class="userDatatable-title">Payment Status</span>
                        </th>
                        <th>
                            <span class="userDatatable-title">Date</span>
                        </th>

                        <th>
                            <span class="userDatatable-title float-end">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($enrollments as $enrollment)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">

                                    <div class="orderDatatable-title">
                                        <p class="mb-0 d-block">
                                            {{ $enrollment->id }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="orderDatatable-title">
                                    {{ $enrollment->student?->name }}
                                </div>
                            </td>

                            <td>
                                <div class="orderDatatable-title">
                                    ${{ $enrollment->amount }}
                                </div>
                            </td>

                            <td>
                                <div class="orderDatatable-status d-inline-block">
                                    <span
                                        class="order-bg-opacity-success text-success rounded-pill active">{{ $enrollment->payment_status }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="orderDatatable-title float-start">
                                    {{ $enrollment->created_at->format('F d, Y') }}
                                </div>
                            </td>

                            <td>
                                <ul class="flex-wrap mb-0 orderDatatable_actions d-flex float-end">
                                    <li>
                                        <a href="{{ route('enroll.enroll_details', ['language' => app()->getLocale(), 'enrollment' => $enrollment->id]) }}"
                                            class="view">
                                            <i class="uil uil-eye"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="edit">
                                            <i class="uil uil-edit"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="remove">
                                            <i class="uil uil-trash-alt"></i>
                                        </a>
                                    </li>
                                </ul>
                            </td>
                        </tr>
                    @endforeach
                    <!-- End: tr -->
                </tbody>
            </table>
        </div>
        <!-- Table Responsive End -->
    </div>
    <div class="tab-pane fade" id="timeline" role="tabpanel" aria-labelledby="timeline-tab">
        <!-- Start Table Responsive -->
        <div class="table-responsive">
            <table class="table mb-0 border-0 table-hover table-borderless">
                <thead>
                    <tr class="userDatatable-header">
                        <th>
                            <div class="d-flex align-items-center">

                                <div class="bd-example-indeterminate">
                                    <div class="checkbox-theme-default custom-checkbox check-all">
                                        <input class="checkbox" type="checkbox" id="check-23u">
                                        <label for="check-23u">
                                            <span class="checkbox-text ms-3">
                                                order id

                                            </span>
                                        </label>
                                    </div>
                                </div>

                            </div>
                        </th>
                        <th>
                            <span class="userDatatable-title">Customers</span>
                        </th>
                        <th>
                            <span class="userDatatable-title">Status</span>
                        </th>
                        <th>
                            <span class="userDatatable-title">Amount</span>
                        </th>
                        <th>
                            <span class="userDatatable-title float-end">Date</span>
                        </th>
                        <th>
                            <span class="userDatatable-title float-end">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody>

                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3 d-flex align-items-center">
                                    <div class="checkbox-group-wrapper">
                                        <div class="checkbox-group d-flex">
                                            <div
                                                class="checkbox-theme-default custom-checkbox checkbox-group__single d-flex">
                                                <input class="checkbox" type="checkbox" id="check-grp-16">
                                                <label for="check-grp-16"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="orderDatatable-title">
                                    <p class="mb-0 d-block">
                                        1
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="orderDatatable-title">
                                Kellie Marquot
                            </div>
                        </td>
                        <td>
                            <div class="orderDatatable-status d-inline-block">
                                <span class="order-bg-opacity-success text-success rounded-pill active">shiped</span>
                            </div>
                        </td>
                        <td>
                            <div class="orderDatatable-title">
                                $424
                            </div>
                        </td>
                        <td>
                            <div class="orderDatatable-title float-end">
                                January 01, 2020
                            </div>
                        </td>

                        <td>
                            <ul class="flex-wrap mb-0 orderDatatable_actions d-flex float-end">
                                <li>
                                    <a href="#" class="view">
                                        <i class="uil uil-eye"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="edit">
                                        <i class="uil uil-edit"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="remove">
                                        <i class="uil uil-trash-alt"></i>
                                    </a>
                                </li>
                            </ul>
                        </td>
                    </tr>
                    <!-- End: tr -->



                </tbody>
            </table>
        </div>
        <!-- Table Responsive End -->
    </div>

</div>
