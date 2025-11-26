<?php
namespace App\Services;

use App\Models\User;
use App\Models\PointEarningRule;
use App\Models\PointTransaction;

class PointService
{
    public function addPoints(User $user, string $actionType, $relatedModel = null)
    {
        $rule = PointEarningRule::where('action_type', $actionType)->where('is_active', true)->first();

        if (!$rule) {
            return; // لا توجد قاعدة لهذا الإجراء
        }

        // 1. تحديث رصيد المستخدم
        $user->increment('points_balance', $rule->points);
        $user->increment('total_points_earned', $rule->points);

        // 2. إنشاء سجل في المعاملات
        PointTransaction::create([
            'user_id' => $user->id,
            'points' => $rule->points,
            'type' => $rule->action_type,
            'description' => $rule->display_text,
            'related_id' => $relatedModel?->id,
            'related_type' => $relatedModel ? get_class($relatedModel) : null,
        ]);
    }
}