<form action="{{ isset($data) ? route('coupon_edit', ['language' => app()->getLocale(), 'promotionalDiscount' => $data->id]) : route('store.discount', ['language' => app()->getLocale()]) }}" method="POST">
    @if (isset($data))
    @method('put')
    @endif
    @csrf
    @php($promotion_type = isset($promotion_type) ? $promotion_type : $data->promotion_type)
    <input type="hidden" name="promotion_type" value="{{ $promotion_type }}">

    @if ($promotion_type == 'coupon')
    <div class="form-group mb-20">
        <label for="name47">{{ trans('coupon-code') }}</label>
        <input type="text" name="code" class="form-control" value="{{ isset($data) ? $data->code : '' }}" placeholder="{{ trans('enter_coupon_code') }}">
    </div>
    @endif
    <div class="form-group mb-20">
        <label for="name47">{{ trans('discount-title') }}</label>
        <input type="text" class="form-control" placeholder="{{ trans('enter_discount_title') }}" name="title" value="{{ isset($data) ? $data->title : '' }}" required>
    </div>

    <div class="form-group status-radio add-product-status-radio mb-20">
        <label class="mb-15">{{ trans('discount-type') }}</label>
        <div class="d-flex">
            <div class="radio-horizontal-list d-flex flex-wrap">
                <div class="radio-theme-default custom-radio ">
                    <input class="radio" type="radio" name="discount_on" value="category" id="radio-hl1" required {{ isset($data) ? ($data->discount_on == 'category' ? 'checked' : '') : 'checked' }}>
                    <label for="radio-hl1">
                        <span class="radio-text">{{ trans('category-based') }}</span>
                    </label>
                </div>
                <div class="radio-theme-default custom-radio ">
                    <input class="radio" type="radio" name="discount_on" value="course" id="radio-hl2" required {{ isset($data) && $data->discount_on == 'course' ? 'checked' : '' }}>
                    <label for="radio-hl2">
                        <span class="radio-text">{{ trans('course-based') }}</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-20 form-group">
        <label for="category-member">{{ trans('select-category') }}</label>
        <div class="category-member">
            <select class="js-example-basic-single js-states form-control" id="category-member" name="category_id">
                <option value="">{{ trans('select-category') }}</option>
                @foreach (\App\Models\Category::where('position', 1)->get() as $item)
                <option value="{{ $item->id }}" {{ isset($data) && $data->category_id == $item->id ? 'selected' : '' }}>{{ $item->category_name }}
                </option>
                @endforeach
            </select>
        </div>
    </div>

    
    <div class="mb-20 form-group" id="course_select" style="display: none;">
        <label for="category-member">{{ trans('select-course') }}</label>
        <div class="category-member">
            <select class="js-example-basic-single js-states form-control" id="select-course" name="course_id">
                <option value="">{{ trans('select-course') }}</option>
                @foreach (\App\Models\Course::all() as $item)
            <option value="{{ $item->id }}" {{ isset($data) && $data->course_id == $item->id ? 'selected' : '' }}>{{ $item->title }}</option>
            @endforeach
            </select>
        </div>
    </div>

    <div class="form-group status-radio add-product-status-radio mb-20">
        <label class="mb-15">{{ trans('discount-amount-type') }}</label>
        <div class="d-flex">
            <div class="radio-horizontal-list d-flex flex-wrap">
                <div class="radio-theme-default custom-radio ">
                    <input class="radio" type="radio" name="discount_type" value="percentage" {{ isset($data) && $data->discount_type == 'percentage' ? 'checked' : '' }} id="discount-type-percentage" required>
                    <label for="discount-type-percentage">
                        <span class="radio-text">{{ trans('percentage-based') }}</span>
                    </label>
                </div>
                <div class="radio-theme-default custom-radio ">
                    <input class="radio" type="radio" name="discount_type" value="amount" id="discount-type-fixed" {{ isset($data) && $data->discount_type == 'amount' ? 'checked' : '' }} required>
                    <label for="discount-type-fixed">
                        <span class="radio-text">{{ trans('fixed-based') }}</span>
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
                <input type="number" step=".001" class="form-control" name="amount" placeholder="{{ trans('enter_amount') }}" value="{{ isset($data) ? $data->amount : '' }}">
            </div>

            <div>
                <label for="">{{ trans('limit-for-same-user') }}</label>
                <input type="number" class="form-control" name="limit_per_user" placeholder="1" value="{{ isset($data) ? $data->limit_per_user : '' }}">
            </div>
        </div>
    </div>
    @else
    <div class="form-group mb-20">
        <label for="name47">{{ trans('discount-amount') }}</label>
        <input type="number" step=".001" class="form-control" name="amount" placeholder="{{ trans('enter_discount_amount') }}" value="{{ isset($data) ? $data->amount : '' }}" required>
    </div>
    @endif

    <div class="form-group mb-20">
        <div class="d-flex justify-content-between">
            <div class="">
                <label for="name47">{{ trans('start-date') }}</label>

                <input type="date" class="form-control form-control-default px-5" id="datepicker" placeholder="January 20, 2018" name="start_at" required value="{{ isset($data) ? $data->start_at : '' }}">
            </div>
            <div>
                <label for="name47">{{ trans('end-date') }}</label>

                <input type="date" class="form-control form-control-default px-5" id="datepicker" placeholder="January 20, 2018" name="end_at" value="{{ isset($data) ? $data->end_at : '' }}" required>
            </div>

        </div>
    </div>


    <div class="form-group mb-20">
        <div class="d-flex justify-content-between">
            <div>
                <label for="name47">{{ trans('min-purchase-amount') }}</label>
                <input type="number" step=".001" name="min_purchase" class="form-control" value="{{ isset($data) ? $data->min_purchase : '' }}" placeholder="{{ trans('enter_amount') }}">
            </div>

            <div>
                <label for="name47">{{ trans('max-discount') }}</label>
                <input type="number" step=".001" name="max_discount" class="form-control" value="{{ isset($data) ? $data->max_discount : '' }}" placeholder="{{ trans('enter_amount') }}">
            </div>
        </div>
    </div>

    <div class="button-group d-flex pt-25">


        <button class="btn btn-primary btn-default btn-squared text-capitalize">{{ trans('submit') }}
        </button>

        <button type="button" class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light" data-bs-dismiss="modal">{{ trans('cancel') }}</button>
    </div>
</form>