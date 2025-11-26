<?php

namespace App\Http\Controllers\Api\Student;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\Instructor;
use Illuminate\Support\Facades\DB;
use App\Models\Course;
use App\Models\Lesson;


class UserController extends Controller
{

    /**
     * Display register of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     public function index(Request $request)
    {
        $user = $request->user();

        // --- 1. جلب قائمة المدربين (my_instructors) ---
        $enrolledCourseIdsForInstructors = DB::table('enrollment_details')
                                ->where('user_id', $user->id)
                                ->pluck('course_id');

        $instructors = Instructor::whereIn('id', function ($query) use ($enrolledCourseIdsForInstructors) {
            $query->select('instructor_id')
                  ->from('courses')
                  ->whereIn('id', $enrolledCourseIdsForInstructors)
                  ->distinct();
        })
        ->select('id', 'name', 'email', 'logo')
        ->get();

        // --- 2. تنسيق وقت النشاط (online_time) ---
        $totalSeconds = $user->total_online_seconds;
        $hours = floor($totalSeconds / 3600);
        $minutes = floor(($totalSeconds % 3600) / 60);
        
        $onlineTimeFormatted = [
            'hours' => $hours,
            'minutes' => $minutes,
            'human_readable' => sprintf('%d hours and %d minutes', $hours, $minutes)
        ];

        // --- 3. جلب بيانات "Your Programmes" ---
        $enrolledCourses = Course::whereHas('enrollment_details', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->whereHas('enrollment', fn($q) => $q->whereIn('status', ['enrolled', 'completed']));
        })
        ->with('instructor:id,name,email,logo')
        ->withCount('lessons')
        ->get();

        foreach ($enrolledCourses as $course) {
            $course->completed_lessons_count = ($course->lessons_count > 0) 
                ? DB::table('lesson_student')
                    ->where('user_id', $user->id)
                    ->whereIn('lesson_id', $course->lessons()->pluck('id'))
                    ->where('is_completed', 1)
                    ->count()
                : 0;
        }

        $yourProgrammes = $enrolledCourses->map(function ($course) {
            return [
                'id' => $course->id,
                'title' => $course->title,
                'instructor' => [
                    'name' => optional($course->instructor)->name,
                    'image_url' => optional($course->instructor)->image_url,
                ],
                'progress_text' => "{$course->completed_lessons_count}/{$course->lessons_count} Watched",
            ];
        });

        // --- 4. جلب بيانات "Continue Watching" ---
        $lastViewedLessons = Lesson::whereIn('id', function($query) use ($user) {
                $query->select('lesson_id')->from('lesson_student')
                      ->where('user_id', $user->id)
                      ->where('is_completed', 0)
                      ->latest('updated_at');
            })
            ->with(['course.instructor:id,name,email,logo', 'section'])
            ->limit(5)
            ->get();
        
        $continueWatching = $lastViewedLessons->map(function($lesson){
            return [
                 'course_id' => $lesson->course_id,
                'lesson_id' => $lesson->id,
                'lesson_title' => $lesson->lecture_title,
                'image_url' => $lesson->course->thumb_url,
                'duration_text' => "{$lesson->section->duration_minutes}m",
                'progress_percentage' => 50, // قيمة تقديرية
                'lap_text' => "Lap {$lesson->section->id}",
                'instructor' => [
                    'name' => optional($lesson->course->instructor)->name,
                    'image_url' => optional($lesson->course->instructor)->image_url,
                ],
                        'details_url' => url("api/student/course/class-room/{$lesson->course_id}"),

            ];
        });

        // --- 5. بناء الرد النهائي بالهيكل المسطح ---
        $profileData = [
            // البيانات الشخصية الأصلية
            'id' => $user->id,
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'email' => $user->email,
            'phone' => $user->phone,
            'image_url' => $user->image ? url('storage/app/public/' . $user->image) : 'https://www.gravatar.com/avatar/'.md5($user->email),
            'student_details' => $user->studentDetails,
            
            // بيانات النقاط والمكافآت والوقت
            'points' => [
                'current_balance' => $user->points_balance,
                'total_earned' => $user->total_points_earned,
            ],
            'rewards' => [
                'total_redeemed' => $user->rewards()->count(),
            ],
            'online_time' => $onlineTimeFormatted,
            
            // قائمة المدربين
            'my_instructors' => $instructors,

            // البيانات الجديدة
            'continue_watching' => $continueWatching,
            'your_programmes' => $yourProgrammes,
        ];

        return response()->json([
            'status' => 'success',
            'data' => $profileData
        ]);
    }

    /**
     * Display register of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'email' => 'required|email|unique:users,email,' . $request->user()->id,
            'phone' => 'required|unique:users,phone,' . $request->user()->id,
            'password' => 'required_with:confirm_password',
            'confirm_password' => 'nullable|same:password',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 400);
        }

        $student = $request->user();
        if ($request->hasFile('image') && $student->image && Storage::disk('public')->exists($student->image)) {
            Storage::disk('public')->delete($student->image);
        }
        $student->name = $request->first_name . ' ' . $request->last_name ?? '';
        $student->first_name = $request->first_name;
        $student->last_name = $request->last_name ?? '';
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->password = $request->password ? bcrypt($request->password) : $student->password;
        $student->image = $request->hasFile('image') ? $request->file('image')->storeAs('student', now()->getTimestamp() . uniqid() . '.png', 'public') : null;
        $student->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully!',
            'data' => $student,
        ]);
    }

    public function updateFirebaseToken(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'device_token' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 400);
        }
        $user = $request->user();
        $user->device_token = $request->device_token;
        $user->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Device token updated successfully!',
        ]);
    }
    
     public function suspendAccount(Request $request)
    {
        $user = $request->user();

        // 1. تغيير حالة المستخدم إلى 'suspended'
        $user->status = 'suspended';
        $user->save();

        // 2. تسجيل خروج المستخدم من جميع الأجهزة عن طريق حذف جميع التوكنز
        $user->tokens()->delete();

        // 3. إرجاع رسالة نجاح
        return response()->json([
            'status' => 'success',
            'message' => 'Your account has been suspended successfully.'
        ]);
    }
    

    public function destroyProfile()
    {
        // يفضل تعيين المستخدم في متغير لتحسين القراءة وتجنب تكرار الاستدعاء
        $user = auth()->user();
    
        // 1. حذف التوكنز الخاصة بالمستخدم
        $user->tokens()->delete();
    
        // 2. التحقق من وجود الصورة قبل محاولة حذفها
        //    الشرط الأول يتحقق أن الحقل ليس NULL
        //    الشرط الثاني يتحقق أن الملف موجود فعلاً
        if ($user->image && Storage::disk('public')->exists($user->image)) {
            Storage::disk('public')->delete($user->image);
        }
    
        // 3. حذف سجل المستخدم من قاعدة البيانات
        $user->delete();
    
        // 4. إرجاع رسالة نجاح
        return response()->json([
            'status' => 'success',
            'message' => 'User Deleted Successfully!'
        ]);
    }
}
