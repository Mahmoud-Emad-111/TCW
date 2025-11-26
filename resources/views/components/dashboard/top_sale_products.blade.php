<div class="col-xxl-6 col-lg-6 mb-25">

    <div class="card border-0 px-25">
        <div class="card-header px-0 border-0">
            <h6>
                {{ trans('top_selling_course') }}
            </h6>
            {{-- <div class="card-extra">
        <ul class="card-tab-links nav-tabs nav" role="tablist">
          <li>
            <a class="active" href="#t_selling-today" data-bs-toggle="tab" id="t_selling-today-tab" role="tab" aria-selected="true">{{ trans('today') }}</a>
          </li>
          <li>
            <a href="#t_selling-week" data-bs-toggle="tab" id="t_selling-week-tab" role="tab" aria-selected="true">{{ trans('week') }}</a>
          </li>
          <li>
            <a href="#t_selling-month" data-bs-toggle="tab" id="t_selling-month-tab" role="tab" aria-selected="true">{{ trans('month') }}</a>
          </li>
        </ul>
      </div> --}}
        </div>
        <div class="card-body p-0">
            <div class="tab-content">
                <div class="tab-pane fade active show" id="t_selling-today" role="tabpanel"
                    aria-labelledby="t_selling-today-tab">
                    <div class="selling-table-wrap">
                        <div class="table-responsive">
                            <table class="table table--default table-borderless">
                                <thead style="background-color: rgba(116, 85, 247, .15)">
                                    <tr>
                                        <th>{{ trans('product_name') }}</th>
                                        <th>{{ trans('price') }}</th>
                                        <th>{{ trans('sold') }}</th>
                                        <th>{{ trans('revenue') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data['top_five_course'] as $course)
                                        <tr>
                                            <td>
                                                <div class="selling-product-img d-flex align-items-center">
                                                    <img class="radius-xs img-fluid order-bg-opacity-primary"
                                                        src="{{ Storage::url($course['thumb']) }}" alt="img">
                                                    <span>{{ $course['title'] }}</span>
                                                </div>
                                            </td>
                                            <td>{{ formatCurrency($course['price']) }}</td>
                                            <td>{{ $course['enrollment_count'] }}</td>
                                            <td>{{ formatCurrency(isset($course['total_earning']) ? $course['total_earning'] : 0) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="t_selling-week" role="tabpanel" aria-labelledby="t_selling-week-tab">
                    <div class="selling-table-wrap">
                        <div class="table-responsive">
                            <table class="table table--default table-borderless">
                                <thead style="background-color: rgba(116, 85, 247, .15)">
                                    <tr>
                                        <th>{{ trans('product_name') }}</th>
                                        <th>{{ trans('price') }}</th>
                                        <th>{{ trans('sold') }}</th>
                                        <th>{{ trans('revenue') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <img class="me-15 wh-34 img-fluid order-bg-opacity-primary"
                                                    src="{{ asset('public/assets/img/287.png') }}" alt="img">
                                                <span>Samsung Galaxy S8 256GB</span>
                                            </div>
                                        </td>
                                        <td>$289</td>
                                        <td>339</td>
                                        <td>$60,258</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <img class="me-15 wh-34 img-fluid"
                                                    src="{{ asset('public/assets/img/165.png') }}" alt="img">
                                                <span>Half Sleeve Shirt</span>
                                            </div>
                                        </td>
                                        <td>$29</td>
                                        <td>136</td>
                                        <td>$2,483</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <img class="me-15 wh-34 img-fluid order-bg-opacity-primary"
                                                    src="{{ asset('public/assets/img/166.png') }}" alt="img">
                                                <span>Marco Shoes</span>
                                            </div>
                                        </td>
                                        <td>$59</td>
                                        <td>448</td>
                                        <td>$19,758</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <img class="me-15 wh-34 img-fluid order-bg-opacity-primary"
                                                    src="{{ asset('public/assets/img/315.png') }}" alt="img">
                                                <span>15" Mackbook Pro</span>
                                            </div>
                                        </td>
                                        <td>$1,299</td>
                                        <td>159</td>
                                        <td>$197,458</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <img class="me-15 wh-34 img-fluid order-bg-opacity-primary"
                                                    src="{{ asset('public/assets/img/506.png') }}" alt="img">
                                                <span>Apple iPhone X</span>
                                            </div>
                                        </td>
                                        <td>$899</td>
                                        <td>146</td>
                                        <td>115,254</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="t_selling-month" role="tabpanel" aria-labelledby="t_selling-month-tab">
                    <div class="selling-table-wrap">
                        <div class="table-responsive">
                            <table class="table table--default table-borderless">
                                <thead>
                                    <tr>
                                        <th>PRDUCTS NAME</th>
                                        <th>Price</th>
                                        <th>Sold</th>
                                        <th>Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <img class="me-15 wh-34 img-fluid order-bg-opacity-primary"
                                                    src="{{ asset('public/assets/img/287.png') }}" alt="img">
                                                <span>Samsung Galaxy S8 256GB</span>
                                            </div>
                                        </td>
                                        <td>$149</td>
                                        <td>389</td>
                                        <td>$60,278</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <img class="me-15 wh-34 img-fluid"
                                                    src="{{ asset('public/assets/img/165.png') }}" alt="img">
                                                <span>Half Sleeve Shirt</span>
                                            </div>
                                        </td>
                                        <td>$59</td>
                                        <td>136</td>
                                        <td>$2,483</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <img class="me-15 wh-34 img-fluid order-bg-opacity-primary"
                                                    src="{{ asset('public/assets/img/166.png') }}" alt="img">
                                                <span>Marco Shoes</span>
                                            </div>
                                        </td>
                                        <td>$89</td>
                                        <td>448</td>
                                        <td>$19,758</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <img class="me-15 wh-34 img-fluid order-bg-opacity-primary"
                                                    src="{{ asset('public/assets/img/315.png') }}" alt="img">
                                                <span>15" Mackbook Pro</span>
                                            </div>
                                        </td>
                                        <td>$1,29</td>
                                        <td>15</td>
                                        <td>$197,8</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="selling-product-img d-flex align-items-center">
                                                <img class="me-15 wh-34 img-fluid order-bg-opacity-primary"
                                                    src="{{ asset('public/assets/img/506.png') }}" alt="img">
                                                <span>Apple iPhone X</span>
                                            </div>
                                        </td>
                                        <td>$99</td>
                                        <td>16</td>
                                        <td>1154</td>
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
