<?php

namespace App\Http\Controllers\Api\Student;

use Exception;
use App\Models\Cart;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Models\EnrollmentDetails;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Configuration;
use App\Models\EnrollmentTransaction;
use App\Models\PointTransaction;
use App\Models\Course;

class EnrollController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);

        $data = Enrollment::with('payment_transaction')->where('user_id', $request->user()->id)->paginate($limit, ['*'], '', $offset);
        $data->transform(function ($item) {
            $item->transaction_id = $item->payment_transaction?->transaction_id;
            unset($item->payment_transaction);
            return $item;
        });
        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => $limit,
                'offset' => $offset,
                'total' => $data->total(),
                'last_page' => $data->lastPage(),
                'data' => $data->items()
            ]
        ]);
    }

    public function details(Request $request, $enrollment_id)
    {
        if (!$data = Enrollment::with(['details.course:id,title'])->where('user_id', $request->user()->id)->where('id', $enrollment_id)->first()) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Not found!'
            ], 204);
        }
        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function store(Request $request)
    {
        $carts = Cart::where('student_id', $request->user()->id)->with(['course'])->get();
        if (!count($carts)) {
            return response()->json([
                'status' => 'error',
                'message' => "Cart is empty!"
            ], 204);
        }
        try {
            DB::beginTransaction();
            $enrollment = new Enrollment();
            $enrollment->id = $this->getId();
            $enrollment->user_id = $request->user()->id;
            $enrollment->payment_method = 'Not Specified';
            $enrollment->status = 'pending';
            $enrollment->payment_status = 'pending';
            $enrollment->promotional_discount = 0;
            $enrollment->coupon_discount = 0;
            $enrollment->tax = 0;
            $enrollment->other_charges = 0;
            $enrollment->amount = 0;

            $enrollment_details = [];
            $enrollment_transactions = [];

            $discount_cost_bearer = $this->discountCostBearer();
            $default_admin_commission = Configuration::where('config_key', 'default_admin_commission')->first()?->config_value ?? 0;
            $point_after_currency = Configuration::where('config_key', 'point_after_currency')->first()?->config_value ?? 2;
            foreach ($carts as $c_item) {

                $enrollment_details[] = [
                    'enrollment_id' => $enrollment->id,
                    'user_id' => $enrollment->user_id,
                    'course_id' => $c_item->course_id,
                    'instructor_id' => $c_item->course->instructor_id,
                    'coupon_discount' => $c_item->coupon_discount ?? 0,
                    'discount' => $c_item->other_discount ?? 0,
                    'price' => $c_item->course->price,
                    'coupon_code' => $c_item->coupon_code
                ];

                $admin_commission = number_format(($c_item->course_price) * $default_admin_commission / 100, $point_after_currency);
                $instructor_commission = $c_item->course_price - $admin_commission;

                $coupon_expense = $this->calculateExpense($discount_cost_bearer['coupon_cost_bearer'], $c_item->coupon_discount);
                $discount_expense = $this->calculateExpense($discount_cost_bearer['discount_cost_bearer'], $c_item->other_discount);

                $courseSeat = $c_item->course->seat;
                if ($courseSeat && $courseSeat->available_seats > 0) {
                    // استخدم decrement لتجنب مشاكل التزامن (race conditions)
                    $courseSeat->decrement('available_seats');
                } elseif ($courseSeat && $courseSeat->available_seats <= 0) {
                    // إذا لم تكن هناك مقاعد، قم بإيقاف العملية
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => "Sorry, no more seats available for the course: " . $c_item->course->title,
                    ], 409); // 409 Conflict
                }
                $admin_expense = $coupon_expense['admin'] + $discount_expense['admin'];
                $instructor_expense = $coupon_expense['instructor'] + $discount_expense['instructor'];

                $enrollment_transactions[] = [
                    "admin_expense" => $admin_expense,
                    "instructor_expense" => $instructor_expense,
                    "admin_commission" => $admin_commission,
                    "instructor_commission" => number_format($instructor_commission, $point_after_currency),
                    "tax" => $c_item->tax,
                    "other_charges" => $c_item->other_charges,
                    'enrollment_id' => $enrollment->id,
                    'course_id' => $c_item->course_id,
                    'instructor_id' => $c_item->course->instructor_id,
                    'amount' => $c_item->amount,
                    'status' => 'pending',
                    'user_id' => $enrollment->user_id
                ];
                $enrollment->promotional_discount += $c_item->other_discount;
                $enrollment->coupon_discount += $c_item->coupon_discount;
                $enrollment->tax += $c_item->tax;
                $enrollment->other_charges += $c_item->other_charges;
                $enrollment->amount += $c_item->amount;
            }
            $enrollment->save();
            EnrollmentDetails::insert($enrollment_details);
            EnrollmentTransaction::insert($enrollment_transactions);
            Cart::where('student_id', $request->user()->id)->delete();
            DB::commit();

          try {
                $user = $request->user();
                $pointsToAdd = 100 * count($carts); // 100 نقطة لكل كورس
                
                // تحديث رصيد المستخدم
                $user->points_balance += $pointsToAdd;
                $user->total_points_earned += $pointsToAdd;
                $user->save();
                
                // إنشاء سجل للمعاملة لكل كورس
                foreach($carts as $cartItem) {
                    PointTransaction::create([
                        'user_id' => $user->id,
                        'points' => 100,
                        'type' => 'enrollment',
                        'description' => "Gained 100 points for enrolling in '{$cartItem->course->title}'",
                        'related_id' => $cartItem->course_id,
                        'related_type' => Course::class,
                    ]);
                }
            } catch (\Exception $e) {
                // يمكنك تسجيل الخطأ هنا إذا فشلت عملية إضافة النقاط
                // لكن لا توقف الرد الرئيسي
                \Log::error('Failed to add points for user ' . $user->id . ': ' . $e->getMessage());
            }
            // ======== نهاية الجزء الجديد ========
            
            
            return response()->json([
                'status' => 'success',
                'message' => 'You have successfully enrolled!',
                'data' => $enrollment
            ]);
        } catch (Exception $ex) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $ex->getMessage()
            ], 500);
        }
    }

    private function getId()
    {
        if ($enrollment = Enrollment::latest('id')->first()) {
            return $enrollment->id + 1;
        }
        return 10001;
    }

    private function discountCostBearer()
    {
        return Configuration::whereIn('config_key', ['coupon_cost_bearer', 'discount_cost_bearer'])->pluck('config_value', 'config_key');
    }

    private function calculateExpense($discount_bearer, $discount)
    {
        switch ($discount_bearer) {
            case "admin":
                return ['admin' => $discount, 'instructor' => 0];
                break;
            case "instructor":
                return ['admin' => 0, 'instructor' => $discount];
                break;
            default:
                return ['admin' => $discount / 2, 'instructor' => $discount / 2];
                break;
        }
    }
}
