<?php

namespace App\Http\Controllers\Api\Auth;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Mail\StudentPasswordResetMail; // <--- أضف هذا في الأعلى
use Illuminate\Support\Facades\Mail; 


class StudentAuthController extends Controller {
    
    /**
     * Display login of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request){
        $validator = Validator::make($request->all(),[
            'email' => 'required|email',
            'password' => 'required',
        ]);
     
        
        if($validator->fails()){
            return response()->json(['status'=>'failed','errors'=>$validator->getMessageBag()],400);
        }
        
        $user = User::where('email', $request->email)
                ->where('type', 'student') // أو 'instructor'
                ->where('status', 'active') // <-- هذا هو الشرط الجديد
                ->first();
                
                
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response([
                'status'=>'failed',
            'errors' => ['email' => ['The provided credentials are incorrect or the account is suspended.']]
            ],401);
        }

        return response()->json([
            'status'=>'success',
            'data'=>$user,
            'token'=>$user->createToken('student-token')->plainTextToken
        ]);
    }

    /**
     * Display register of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request){
        $validator = Validator::make($request->all(),[
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255', // <-- (تحسين) أضف last_name للتحقق
            'email'=>'required|email|unique:users,email',
            'phone'=>'required|unique:users,phone',
            'password'=>'required',
            'confirm_password'=>'required|same:password',
        ]);

        if($validator->fails()){
            return response()->json(['errors'=>$validator->getMessageBag()],400);
        }

        $student = new User();
        $student->first_name = $request->first_name;
         $student->last_name = $request->last_name; // <-- الإضافة الأولى
    // بناء الاسم الكامل بشكل آمن
         $student->name = trim($request->first_name . ' ' . $request->last_name); // <-- الإضافة الثانية
    
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->password = bcrypt($request->password);
        $student->type = 'student';
        $student->image = $request->hasFile('image') ? $request->file('image')->storeAs('student',now()->getTimestamp().uniqid().'.png', 'public') : null;
        $student->save();
        
        return response()->json([
            'status'=>'success',
            'data'=>$student,
            'token'=>$student->createToken('student-token')->plainTextToken
        ]);
    }

    /**
     * make the user able to logout
     *
     * @return 
     */
    public function logout(){
        auth()->user()->tokens()->delete();
        return response()->json([
            'status'=>'success',
            'message'=>'Successfully logout!'
        ]);
    }

    /**
     * Send password reset token.
     *
     * @return \Illuminate\Http\Response
     */
    // public function forgetPassword(Request $request){
    //     $validator = Validator::make($request->all(),[
    //         'email' => 'required|email|exists:users,email'
    //     ]);
     
        
    //     if($validator->fails()){
    //         return response()->json(['status'=>'failed','errors'=>$validator->getMessageBag()],400);
    //     }
        
    //     if (! $user = User::where('email', $request->email)->where('type','student')->first()) {
    //         return response([
    //             'status'=>'failed',
    //             'errors'=>['email' => ['The provided credentials are incorrect.']]
    //         ],400);
    //     }
    //     DB::table('password_reset_tokens')->insert(['email'=>$request->email,'token'=>Str::random(8),'created_at'=>now()]);
    //     return response()->json([
    //         'status'=>'success',
    //         'message'=>'Password reset token successfully sent to your mail!',
    //     ]);
    // }
    
    
    public function forgetPassword(Request $request)
    {
        Log::info('Forget Password process started for email: ' . $request->input('email'));
    
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ]);
    
        if ($validator->fails()) {
            Log::warning('Forget Password validation failed.', ['errors' => $validator->getMessageBag()]);
            return response()->json(['status' => 'failed', 'errors' => $validator->getMessageBag()], 400);
        }
    
        Log::info('Validation passed.');
    
        try {
            $user = User::where('email', $request->email)->where('type', 'student')->first();
    
            if (!$user) {
                Log::warning('No student user found for email: ' . $request->email);
                return response([
                    'status' => 'failed',
                    'errors' => ['email' => ['The provided credentials are incorrect.']]
                ], 400);
            }
    
            Log::info('Student user found.', ['user_id' => $user->id]);
    
            $token = Str::random(8);
    
            // -- هذا هو السطر الذي تم تعديله --
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $request->email], // ابحث عن صف بهذا البريد الإلكتروني
                [
                    'token' => $token,        // قم بتحديث التوكن وتاريخ الإنشاء
                    'created_at' => now()
                ]
            );
    
 try {
                // ✅ هذا السطر هو الذي يقوم بالإرسال الفعلي
                Mail::to($user->email)->send(new StudentPasswordResetMail($token));
                Log::info('Password reset email sent successfully to: ' . $user->email);
            } catch (\Exception $mailException) {
                Log::error('Failed to send password reset email.', [
                    'error' => $mailException->getMessage()
                ]);
                // يمكنك هنا إرجاع خطأ إذا فشل إرسال البريد
                return response()->json([
                    'status' => 'error',
                    'message' => 'Could not send password reset email. Please check your mail configuration.'
                ], 500);
            }
            Log::info('Password reset token created/updated successfully.', ['email' => $request->email]);
    
            // هنا يمكنك إضافة كود إرسال الإيميل للمستخدم إذا أردت
            // Mail::to($request->email)->send(new YourPasswordResetMail($token));
    
            return response()->json([
                'status' => 'success',
                'message' => 'Password reset token successfully sent to your mail!',
                'token' => $token
            ]);
    
        } catch (\Exception $e) {
            Log::error('An exception occurred during forget password process.', [
                'error_message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
    
            return response()->json([
                'status' => 'error',
                'message' => 'An internal server error occurred. Please try again later.'
            ], 500);
        }
    }


        /**
     * Send password reset token.
     *
     * @return \Illuminate\Http\Response
     */
    public function verifyToken(Request $request){
        $validator = Validator::make($request->all(),[
            'email' => 'required',
            'token'=>'required',
        ]);
        
        if($validator->fails()){
            return response()->json(['status'=>'failed','errors'=>$validator->getMessageBag()],400);
        }
        
        if (!DB::table('password_reset_tokens')->where('email',$request->email)->where('token',$request->token)->exists()) {
            return response([
                'status'=>'failed',
                'errors'=>['email' => ['The provided credentials are not matched.']]
            ],400);
        }

        return response()->json([
            'status'=>'success',
            'message'=>'Token verified successfully!',
        ]);
    }


    /**
     * Update password.
     *
     * @return \Illuminate\Http\Response
     */
     public function updatePassord(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:password_reset_tokens,email',
    
            // -- تم تصحيح هذا السطر --
            'token' => 'required|exists:password_reset_tokens,token',
    
            'password' => 'required',
            'confirm_password' => 'required|same:password',
        ]);
     
        if ($validator->fails()) {
            return response()->json(['status' => 'failed', 'errors' => $validator->getMessageBag()], 400);
        }
    
        // -- نقطة تحسين مهمة هنا --
        // بدلًا من التحقق مرتين، يمكننا جعل التحقق أكثر دقة
        $passwordResetRecord = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();
    
        if (!$passwordResetRecord) {
            return response([
                'status' => 'failed',
                'errors' => ['email' => ['The provided credentials are incorrect.']]
            ], 400);
        }
        // ----------------------------
    
        $student = User::where('email', $request->email)->where('type', 'student')->first();
        
        // هذا التحقق الآن ليس ضروريًا لأن الـ validator قام به، ولكن لا يضر
        if (!$student) {
            return response([
                'status' => 'failed',
                'errors' => ['email' => ['The user does not exist.']]
            ], 400);
        }
        
        $student->password = bcrypt($request->password);
        $student->save();
        
        // **مهم جدًا:** احذف الرمز بعد استخدامه لمنع إعادة استخدامه
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();
    
        return response()->json([
            'status' => 'success',
            'message' => 'Password updated successfully!',
        ]);
    }
}