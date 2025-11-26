<form action="{{ route('store.discount', ['language' => app()->getLocale()]) }}" method="POST">
    @csrf
    <input type="hidden" name="promotion_type" value="{{ $promotion_type }}">

    @if ($promotion_type == 'coupon')
        <div class="form-group mb-20">
            <label for="name47">{{ trans('coupon-code') }}</label>
            <input type="text" name="code" class="form-control" placeholder="Enter Coupon Code">
        </div>
    @endif
    <div class="form-group mb-20">
        <label for="name47">{{ trans('discount-title') }}</label>
        <input type="text" class="form-control" placeholder="Enter Discount Title" name="title" required>
    </div>

    <div class="form-group status-radio add-product-status-radio mb-20">
        <label class="mb-15">Discount Type</label>
        <div class="d-flex">
            <div class="radio-horizontal-list d-flex flex-wrap">
                <div class="radio-theme-default custom-radio ">
                    <input class="radio" type="radio" name="discount_on" value="category" id="radio-hl1" required
                        checked="checked">
                    <label for="radio-hl1">
                        <span class="radio-text">Category Based</span>
                    </label>
                </div>
                <div class="radio-theme-default custom-radio ">
                    <input class="radio" type="radio" name="discount_on" value="course" id="radio-hl2" required>
                    <label for="radio-hl2">
                        <span class="radio-text">Course Based</span>
                    </label>
                </div>
            </div>
        </div>
    </div>



    <div class="form-group mb-20" id="category_select">
        <label for="name47">{{ trans('select-category') }}</label>
        <select name="category_id" class="form-control" title="{{ trans('select-category') }}">
            @foreach (\App\Models\Category::where('position', 1)->get() as $item)
                <option value="{{ $item->id }}">{{ $item->category_name }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group mb-20" id="course_select" style="display: none;">
        <label for="name47">{{ trans('select-course') }}</label>
        <select name="course_id" class="form-control" title="{{ trans('select-course') }}">
            @foreach (\App\Models\Course::all() as $item)
                <option value="{{ $item->id }}">{{ $item->title }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group status-radio add-product-status-radio mb-20">
        <label class="mb-15">Discount Amount Type</label>
        <div class="d-flex">
            <div class="radio-horizontal-list d-flex flex-wrap">
                <div class="radio-theme-default custom-radio ">
                    <input class="radio" type="radio" name="discount_type" value="percentage"
                        id="discount-type-percentage" required>
                    <label for="discount-type-percentage">
                        <span class="radio-text">Percentage Based</span>
                    </label>
                </div>
                <div class="radio-theme-default custom-radio ">
                    <input class="radio" type="radio" name="discount_type" value="amount" id="discount-type-fixed"
                        required>
                    <label for="discount-type-fixed">
                        <span class="radio-text">Fixed Based</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    @if ($promotion_type == 'coupon')
        <div class="form-group mb-20">
            <div class="d-flex justify-content-between">
                <div>
                    <label for="">{{ trans('amount') }}</label>
                    <input type="number" step=".001" class="form-control" name="amount" placeholder="Enter Amount">
                </div>

                <div>
                    <label for="">{{ trans('limit-for-same-user') }}</label>
                    <input type="number" class="form-control" name="limit_per_user" placeholder="1">
                </div>
            </div>
        </div>
    @else
        <div class="form-group mb-20">
            <label for="name47">{{ trans('discount-amount') }}</label>
            <input type="number" step=".001" class="form-control" name="amount" placeholder="Enter Discount Amount"
                required>
        </div>
    @endif


    <div class="form-group mb-20">
        <div class="d-flex justify-content-between">
            <div>
                <label for="name47">{{ trans('start-date') }}</label>
                <div class="dm-date-picker">
                    <div class="form-group mb-0 form-group-calender">
                        <div class="position-relative">
                            <input type="date" class="form-control form-control-default" id="datepicker"
                                placeholder="January 20, 2018" name="start_at" required>
                            <a href="#"><img src="{{ asset('public/assets/img/svg/calendar.svg') }}" alt="calendar"
                                    class="svg"></a>
                        </div>
                    </div>
                </div>

            </div>
            <div>
                <label for="name47">{{ trans('end-date') }}</label>

                <div class="dm-date-picker">
                    <div class="form-group mb-0 form-group-calender">
                        <div class="position-relative">
                            <input type="date" class="form-control form-control-default" id="datepicker"
                                placeholder="January 20, 2018" name="end_at" required>
                            <a href="#"><img src="{{ asset('public/assets/img/svg/calendar.svg') }}" alt="calendar"
                                    class="svg"></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="form-group mb-20">
        <div class="d-flex justify-content-between">
            <div>
                <label for="name47">{{ trans('min-purchase-amount') }}</label>
                <input type="number" step=".001" name="min_purchase" class="form-control"
                    placeholder="Enter Amount">
            </div>

            <div>
                <label for="name47">{{ trans('max-discount') }}</label>
                <input type="number" step=".001" name="max_discount" class="form-control"
                    placeholder="Enter Amount">
            </div>
        </div>
    </div>

    <div class="button-group d-flex pt-25">


        <button class="btn btn-primary btn-default btn-squared text-capitalize">{{ trans('submit') }}
        </button>

        <button type="button"
            class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light"
            data-bs-dismiss="modal">cancel</button>
    </div>
</form>
