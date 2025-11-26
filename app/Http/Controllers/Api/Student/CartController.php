<?php

namespace App\Http\Controllers\Api\Student;

use Exception;
use App\Models\Cart;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PromotionalDiscount;
use App\Http\Controllers\Controller;
use App\Http\Resources\CartResource;
use App\Models\Configuration;
use PHPUnit\Framework\Constraint\Count;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);

        $data = Cart::where('student_id', $request->user()->id)->with(['course'])->paginate($limit, ['*'], '', $offset);
        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => $limit,
                'offset' => $offset,
                'total' => $data->total(),
                'last_page'=>$data->lastPage(),
                'data' => CartResource::collection($data)
            ]
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 400);
        }

        $other_discount = 0;
        $course = Course::with(['discount' => fn ($q) => $q->where('promotion_type', 'discount')])->find($request->course_id);

        if ($course->discount) {
            $other_discount = $course->discount->calculateDiscount($course->price);
        }
        $tax_percentage = Configuration::where('config_key', 'tax')->first()?->config_value ?? 0;
        $point_after_currency = Configuration::where('config_key', 'point_after_currency')->first()?->config_value ?? 2;
        $tax = ($course->price - $other_discount) * $tax_percentage / 100;
        $cart = Cart::create([
            'student_id' => $request->user()->id,
            'course_id' => $request->course_id,
            'other_discount' => number_format($other_discount, $point_after_currency),
            'tax' => number_format($tax, $point_after_currency),
            'amount' => number_format($course->price - $other_discount + $tax, $point_after_currency),
            'course_price' => $course->price
        ]);
        return response()->json([
            'status' => 'success',
            'message' => 'Course added to cart!',
            'data' => $cart
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {
        if ($cart->student_id != auth()->id()) abort(404);
        return response()->json([
            'status' => 'success',
            'message' => 'Course added to cart!',
            'data' => $cart
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function applyCoupon(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'coupon_code' => 'required|exists:promotional_discounts,code',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 400);
        }

        if (!$coupon_data = PromotionalDiscount::where('code', $request->coupon_code)->validate()->first()) {
            return response()->json([
                'status' => 'fail',
                'message' => 'Coupon expired!',
            ], 404);
        }

        if (!$coupon_data->couponUsesCountValidate($request->user()->id)) {
            return response()->json([
                'status' => 'fail',
                'message' => 'You have already used it!',
            ], 404);
        }
        $carts = Cart::where('student_id', $request->user()->id)->whereHas('course', function ($query) use ($coupon_data) {
            $query->when($coupon_data->discount_on == 'category', fn ($q) => $q->where('category_id', $coupon_data->category_id))
                ->when($coupon_data->discount_on == 'course', fn ($q) => $q->where('id', $coupon_data->course_id));
        })->with('course')->get();

        try {
            $tax_percentage = Configuration::where('config_key', 'tax')->first()?->config_value ?? 0;
            $point_after_currency = Configuration::where('config_key', 'point_after_currency')->first()?->config_value ?? 2;
            DB::beginTransaction();
            foreach ($carts as $item) {
                if ($item->course) {
                    $item->coupon_discount = number_format($coupon_data->calculateDiscount($item->course->price), $point_after_currency);
                    $item->tax = number_format(($item->course->price - $item->coupon_discount) * $tax_percentage / 100, $point_after_currency);
                    $item->coupon_code = $coupon_data->code;
                    $item->other_discount = 0;
                    $item->amount = number_format($item->course->price - $item->coupon_discount + $item->tax, $point_after_currency);
                }
                $item->save();
            }
            DB::commit();
        } catch (Exception $ex) {
            DB::rollback();
            return response()->json([
                'status' => 'fail',
                'message' => $ex->getMessage(),
            ], 500);
        }
        return response()->json([
            'status' => 'success',
            'message' => 'Coupon added successfully!',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($cart)
    {
        if (!$cart = Cart::where('student_id', auth()->id())->find($cart)) {
            return response()->json([
                'status' => 'fail',
                'message' => 'Cart data not found!',
            ], 204);
        }
        $cart->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Course removed from cart!',
            'data' => $cart
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroyAll()
    {
        Cart::where('student_id', auth()->id())->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Cart empty!',
            'data' => []
        ]);
    }
}
