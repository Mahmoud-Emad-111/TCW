<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * تسجيل نبضة نشاط (Heartbeat) للطالب.
     * يفترض أن يتم استدعاء هذا الـ API كل 60 ثانية من التطبيق.
     */
    public function heartbeat(Request $request)
    {
        $user = $request->user();
        
        // أضف 60 ثانية إلى إجمالي وقت النشاط
        // استخدام increment يضمن عدم حدوث مشاكل تزامن (race conditions)
        $user->increment('total_online_seconds', 60);

        return response()->json(['status' => 'success', 'message' => 'Activity recorded.']);
    }
}