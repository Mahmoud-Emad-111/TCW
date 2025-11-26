<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ReactivationController extends Controller
{
    /**
     * إعادة تفعيل حساب معلق.
     */
    public function reactivate(Request $request)
    {
        // 1. التحقق من صحة البيانات المدخلة
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. ابحث عن المستخدم بالحالة "معلق" فقط
        $user = User::where('email', $request->email)
                    ->where('status', 'suspended')
                    ->first();

        // 3. التحقق من وجود المستخدم وصحة كلمة المرور
        if (!$user || !Hash::check($request->password, $user->password)) {
            // أرسل رسالة خطأ عامة لأسباب أمنية
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials or account is not suspended.'],
            ]);
        }
        
        // 4. إذا كانت البيانات صحيحة، قم بتغيير الحالة إلى "نشط"
        $user->status = 'active';
        $user->save();
        
        // 5. إنشاء توكن جديد للمستخدم ليتمكن من تسجيل الدخول فورًا
        $token = $user->createToken('reactivation-token')->plainTextToken;

        // 6. إرجاع رسالة نجاح مع التوكن الجديد وبيانات المستخدم
        return response()->json([
            'status' => 'success',
            'message' => 'Your account has been reactivated successfully.',
            'user' => $user,
            'token' => $token
        ]);
    }
}