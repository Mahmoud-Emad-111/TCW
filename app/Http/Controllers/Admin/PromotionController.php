<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\PromotionalDiscount;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;

class PromotionController extends Controller
{
    public function discountList(Request $request)
    {
        $title = "Ecommerce Products";
        $description = "Some description for the page";
        $status = $request->status;
        $search_text = $request->search_text;
        $discount_list = PromotionalDiscount::where('promotion_type', 'discount')->when($status, function ($query, $status) {
            return $query->where('status', $status);
        })->when($search_text, function ($query, $search_text) {
            return $query->where('title', 'like', '%' . $search_text . '%');
        })->paginate(25);

        return view('admin.pages.promotion.discount_list', compact('title', 'description', 'discount_list'));
    }

    public function addDiscount($type = 'discount')
    {
        if (!in_array($type, ['coupon', 'discount'])) abort(404);
        return response(['view' => view('admin.components.discount.discount-form', ['promotion_type' => $type])->render()]);
    }


    public function couponList(Request $request)
    {
    
        $status = $request->status;
        $search_text = $request->search_text;
        $discount_list = PromotionalDiscount::where('promotion_type', 'coupon')->when($status, function ($query, $status) {
            return $query->where('status', $status);
        })->when($search_text, function ($query, $search_text) {
            return $query->where('title', 'like', '%' . $search_text . '%');
        })->paginate(25);
        return view('admin.pages.promotion.coupon_list', compact( 'discount_list',));
    }

    public function editDiscount(PromotionalDiscount $promotionalDiscount)
    {
        return response(['view' => view('admin.components.discount.discount-form', ['data' => $promotionalDiscount])->render()]);
    }

    public function storeDiscount(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'promotion_type' => 'required|in:coupon,discount',
            'code' => 'required_if:promotion_type,coupon|unique:promotional_discounts,code',
            'discount_on' => 'required|in:category,course',
            'discount_type' => 'required|in:amount,percentage',
            'amount' => 'required|numeric',
            'min_purchase' => 'nullable|numeric',
            'max_discount' => 'nullable|numeric',
            'limit_per_user' => 'nullable|numeric',
            'start_at' => 'required|date',
            'end_at' => 'required|date',
            'category_id' => 'required_if:discount_on,category',
            'course_id' => 'required_if:discount_on,course',
        ]);
        $promotion_discount = new PromotionalDiscount();
        if ($this->store($promotion_discount, $request)) {
            Toastr::success(trans('discount_added_successfully', ['promotion_type' => trans('' . $request->promotion_type)]));
            return back();
        }
        Toastr::error('course.failed_to_insert_discount', ['promotion_type' => trans('' . $request->promotion_type)]);
        return back();
    }

    public function updateDiscount(Request $request, PromotionalDiscount $promotionalDiscount)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        $request->validate([
            'title' => 'required',
            'promotion_type' => 'required|in:coupon,discount',
            'code' => 'required_if:promotion_type,coupon|unique:promotional_discounts,code,' . $promotionalDiscount->id,
            'discount_on' => 'required|in:category,course',
            'discount_type' => 'required|in:amount,percentage',
            'amount' => 'required|numeric',
            'min_purchase' => 'nullable|numeric',
            'max_discount' => 'nullable|numeric',
            'limit_per_user' => 'nullable|numeric',
            'start_at' => 'required|date',
            'end_at' => 'required|date',
            'category_id' => 'required_if:discount_on,category',
            'course_id' => 'required_if:discount_on,course',
        ]);
        if ($this->store($promotionalDiscount, $request)) {
            Toastr::success(trans('discount_updated_successfully', ['promotion_type' => trans('' . $request->promotion_type)]));
            return back();
        }
        Toastr::error('course.failed_to_insert_discount', ['promotion_type' => trans('' . $request->promotion_type)]);
        return back();
    }

    public function updateStatus(PromotionalDiscount $promotionalDiscount)
    {
        $promotionalDiscount->status = !$promotionalDiscount->status;
        $promotionalDiscount->save();
        Toastr::success(trans('discount_status_updated_successfully', ['promotion_type' => trans('' . $promotionalDiscount->promotion_type)]));
        return back();
    }

    public function destroy(PromotionalDiscount $promotionalDiscount)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
       
        $promotionalDiscount->delete();
        Toastr::success(trans('discount_deleted_successfully', ['promotion_type' => trans('' . $promotionalDiscount->promotion_type)]));
        return back();
    }

    private function store(PromotionalDiscount $promotion_discount, $data)
    {
        $promotion_discount->title = $data->title;
        $promotion_discount->code = $data->code;
        $promotion_discount->promotion_type = $data->promotion_type;
        $promotion_discount->discount_on = $data->discount_on;
        $promotion_discount->discount_type = $data->discount_type;
        $promotion_discount->amount = $data->amount;
        $promotion_discount->min_purchase = $data->min_purchase;
        $promotion_discount->max_discount = $data->max_discount;
        $promotion_discount->min_purchase = $data->min_purchase;
        $promotion_discount->limit_per_user = $data->limit_per_user ?? 0;
        $promotion_discount->start_at = $data->start_at;
        $promotion_discount->end_at = $data->end_at;
        $promotion_discount->category_id = $data->category_id;
        $promotion_discount->course_id = $data->course_id;
        return $promotion_discount->save();
    }
}
