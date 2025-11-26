<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\PointTransaction;
use App\Models\Reward;
use App\Models\UserReward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RewardController extends Controller
{
    /**
     * عرض قائمة بجميع المكافآت المتاحة.
     */
    public function index()
    {
        $rewards = Reward::where('is_active', true)->get();
        return response()->json(['data' => $rewards]);
    }

    /**
     * استبدال النقاط بمكافأة معينة (Redeem).
     */
    public function redeem(Request $request, Reward $reward)
    {
        $user = $request->user();

        // 1. التحقق من أن المكافأة نشطة
        if (!$reward->is_active) {
            return response()->json(['message' => 'This reward is not available.'], 404);
        }

        // 2. التحقق من أن الطالب يمتلك نقاطًا كافية
        if ($user->points_balance < $reward->points_cost) {
            return response()->json(['message' => 'You do not have enough points to redeem this reward.'], 400);
        }

        // 3. بدء عملية Transaction لضمان سلامة البيانات
        try {
            DB::beginTransaction();

            // خصم النقاط من رصيد المستخدم
            $user->points_balance -= $reward->points_cost;
            $user->save();

            // إنشاء سجل في جدول المكافآت الخاصة بالمستخدم
            $userReward = UserReward::create([
                'user_id' => $user->id,
                'reward_id' => $reward->id,
                'points_spent' => $reward->points_cost,
                'reward_data_snapshot' => $reward->toArray(), // حفظ نسخة من بيانات المكافأة
            ]);

            // إنشاء سجل في جدول معاملات النقاط
            PointTransaction::create([
                'user_id' => $user->id,
                'points' => -$reward->points_cost, // نقاط سالبة (إنفاق)
                'type' => 'redeem_reward',
                'description' => "Redeemed '{$reward->title}' reward",
                'related_id' => $userReward->id,
                'related_type' => UserReward::class,
            ]);

            DB::commit();

            // يمكنك هنا إضافة منطق لتفعيل المكافأة فورًا
            // مثال: إذا كانت المكافأة هي "كورس مجاني"، يمكنك تسجيل الطالب في الكورس هنا.
switch ($reward->type) {
    case 'free_course':
        // افترض أن course_id موجود في حقل data
        $courseId = $reward->data['course_id'] ?? null;
        if ($courseId) {
            // هنا يمكنك استدعاء خدمة التسجيل (EnrollmentService)
            // لتسجيل الطالب في الكورس مجانًا.
            // كمثال بسيط:
            // $enrollmentService->enrollUser($user, $courseId, 'free_with_points');
        }
        break;

    case 'discount':
        // يمكنك إنشاء كوبون خصم فريد للطالب
        // أو إضافة سجل في جدول user_discounts
        // ليتم تطبيقه تلقائيًا عند الدفع.
        break;
}
            return response()->json([
                'message' => 'Reward redeemed successfully!',
                'new_points_balance' => $user->points_balance,
                'reward' => $userReward
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred. Please try again.'], 500);
        }
    }

    /**
     * عرض قائمة بالمكافآت التي حصل عليها الطالب.
     */
    public function myRewards(Request $request)
    {
        $myRewards = $request->user()->rewards()->with('reward')->paginate(15);
        
        return response()->json($myRewards);
    }
}