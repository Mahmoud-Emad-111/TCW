<div class="col-lg-12">
    <div class="userDatatable orderDatatable global-shadow py-30 px-sm-30 px-20 radius-xl w-100 mb-30">
        <div class="project-top-wrapper d-flex justify-content-between flex-wrap mb-25 mt-n10">
            <div class="d-flex align-items-center flex-wrap justify-content-center">
                <div class="project-search order-search  global-shadow mt-10">
                    <form action="/" class="order-search__form">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="svg replaced-svg"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input class="form-control me-sm-2 border-0 box-shadow-none" type="search" placeholder="Filter by keyword" aria-label="Search">
                    </form>
                </div><!-- End: .project-search -->
                <div class="project-category d-flex align-items-center ms-md-30 mt-xxl-10 mt-15">
                    <p class="fs-14 color-gray text-capitalize mb-10 mb-md-0  me-10">Status :</p>
                    <div class="project-tap order-project-tap global-shadow">
                        <ul class="nav px-1" id="ap-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="ap-overview-tab" data-bs-toggle="pill" href="#ap-overview" role="tab" aria-selected="true">All</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="timeline-tab" data-bs-toggle="pill" href="#timeline" role="tab" aria-selected="false">Completed</a>
                            </li>
                        
                            <li class="nav-item">
                                <a class="nav-link" id="draft-tab" data-bs-toggle="pill" href="#draft" role="tab" aria-selected="false">Canceled</a>
                            </li>
                        </ul>
                    </div>
                </div><!-- End: .project-category -->
            </div><!-- End: .d-flex -->
            <div class="content-center mt-10">
                <div class="button-group m-0 mt-xl-0 mt-sm-10 order-button-group">
                    <button type="button" class="order-bg-opacity-secondary text-secondary btn radius-md">Export</button>
                    <button type="button" class="btn btn-sm btn-primary me-0 radius-md">
                        <i class="la la-plus"></i> Add order</button>
                </div>
            </div><!-- End: .content-center -->
        </div><!-- End: .project-top-wrapper -->
        <div class="tab-content" id="ap-tabContent">
            <div class="tab-pane fade show active" id="ap-overview" role="tabpanel" aria-labelledby="ap-overview-tab">
                <!-- Start Table Responsive -->
                <div class="table-responsive">
                    <table class="table mb-0 table-hover table-borderless border-0">
                        <thead>
                            <tr class="userDatatable-header">
                                <th>
                                    <div class="d-flex align-items-center">

                                        <div class="bd-example-indeterminate">
                                            <div class="checkbox-theme-default custom-checkbox  check-all">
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

                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                    
                                        <div class="orderDatatable-title">
                                            <p class="d-block mb-0">
                                                1001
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
                                    <div class="orderDatatable-title">
                                        $990
                                    </div>
                                </td>

                                <td>
                                    <div class="orderDatatable-status d-inline-block">
                                        <span class="order-bg-opacity-success  text-success rounded-pill active">Approved</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="orderDatatable-title float-start">
                                        January 20, 2020
                                    </div>
                                </td>

                                <td>
                                    <ul class="orderDatatable_actions mb-0 d-flex flex-wrap float-end">
                                        <li>
                                            <a href="http://127.0.0.1:8000/admin/en/enroll/enroll-details" class="view">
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
            <div class="tab-pane fade" id="timeline" role="tabpanel" aria-labelledby="timeline-tab">
                <!-- Start Table Responsive -->
                <div class="table-responsive">
                    <table class="table mb-0 table-hover table-borderless border-0">
                        <thead>
                            <tr class="userDatatable-header">
                                <th>
                                    <div class="d-flex align-items-center">

                                        <div class="bd-example-indeterminate">
                                            <div class="checkbox-theme-default custom-checkbox  check-all">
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
                                                    <div class="checkbox-theme-default custom-checkbox checkbox-group__single d-flex">
                                                        <input class="checkbox" type="checkbox" id="check-grp-16">
                                                        <label for="check-grp-16"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="orderDatatable-title">
                                            <p class="d-block mb-0">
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
                                        <span class="order-bg-opacity-success  text-success rounded-pill active">shiped</span>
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
                                    <ul class="orderDatatable_actions mb-0 d-flex flex-wrap float-end">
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
        <div class="d-flex justify-content-md-end justify-content-center mt-15 pt-25 border-top">

            <nav class="dm-page ">
                <ul class="dm-pagination d-flex">
                    <li class="dm-pagination__item">
                        <a href="#" class="dm-pagination__link pagination-control"><span class="la la-angle-left"></span></a>
                        <a href="#" class="dm-pagination__link"><span class="page-number">1</span></a>
                        <a href="#" class="dm-pagination__link active"><span class="page-number">2</span></a>
                        <a href="#" class="dm-pagination__link"><span class="page-number">3</span></a>
                        <a href="#" class="dm-pagination__link pagination-control"><span class="page-number">...</span></a>
                        <a href="#" class="dm-pagination__link"><span class="page-number">12</span></a>
                        <a href="#" class="dm-pagination__link pagination-control"><span class="la la-angle-right"></span></a>
                        <a href="#" class="dm-pagination__option">
                        </a>
                    </li>
                    <li class="dm-pagination__item">
                        <div class="paging-option">
                            <select name="page-number" class="page-selection">
                                <option value="20">20/page</option>
                                <option value="40">40/page</option>
                                <option value="60">60/page</option>
                            </select>
                        </div>
                    </li>
                </ul>
            </nav>


        </div>
    </div><!-- End: .userDatatable -->
</div>