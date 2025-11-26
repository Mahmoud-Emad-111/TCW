<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PromotionalDiscount;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class PromotionalDiscountController extends Controller
{
    public function index(Request $request){
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);
        $promotion_type = $request->query('promotion_type','coupon');

        $data = PromotionalDiscount::where('promotion_type', $promotion_type)->active()->validate()->paginate($limit, ['*'], '', $offset);
        return response()->json([
            'status'=>'success',
            'data'=>[
                'limit'=>$limit,
                'offset'=>$offset,
                'total'=>$data->total(),
                'last_page'=>$data->lastPage(),
                'data'=>$data->items()
            ]
        ]);
    }

    public function checkCouponValidity(Request $request){
        
        $data = PromotionalDiscount::where('promotion_type', 'coupon')->active()->validate()
        ->when($request->code, fn($query)=>$query->where('code',$request->code))
        ->when($request->course_id, fn($query)=>$query->where('course_id',$request->course_id))
        ->when($request->category_id, fn($query)=>$query->where('category_id',$request->category_id))
        ->when($request->min_purchase, fn($query)=>$query->where('min_purchase',$request->min_purchase))
        ->first();
        if(!$data){
            return response()->json([
                'errors'=>['code'=>'Coupon not valid!']
            ],400);
        }       
        return response()->json([
            'status'=>'success',
            'data'=>$data
        ]);
    }


    private function store($data){
        $promotion_discount = new PromotionalDiscount();
        $promotion_discount->title = $data->title ;
        $promotion_discount->code = $data->code ;
        $promotion_discount->promotion_type = $data->promotion_type;
        $promotion_discount->discount_on = $data->discount_on;
        $promotion_discount->discount_type = $data->discount_type;
        $promotion_discount->amount = $data->amount;
        $promotion_discount->min_purchase = $data->min_purchase ;
        $promotion_discount->max_discount = $data->max_discount ;
        $promotion_discount->min_purchase = $data->min_purchase ;
        $promotion_discount->limit_per_user = $data->limit_per_user ?? 0;
        $promotion_discount->start_at = $data->start_at ;
        $promotion_discount->end_at = $data->end_at ;
        $promotion_discount->category_id = $data->category_id ;
        $promotion_discount->course_id = $data->course_id ;
        return $promotion_discount->save();
    }
}
