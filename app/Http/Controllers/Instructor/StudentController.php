<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\EnrollmentDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Display a listing of students enrolled in the current instructor's courses.
     */
   // In Instructor/StudentController.php

public function index(Request $request)
{
    $title = "Users";
    $description = "List of your enrolled students.";
    
    $instructor_id = Auth::user()->instructor->id;

    // =======================================================
    // ==================  تم تصحيح هذا السطر  ==================
    // =======================================================
    // The relationship 'student' on EnrollmentDetails returns a User model directly.
    $enrollments = EnrollmentDetails::where('instructor_id', $instructor_id)
        ->with(['student', 'course']) // We load 'student', not 'student.user'
        ->latest()
        ->paginate(10);
            
    return view('instructor.pages.student.student_list', compact('title', 'description', 'enrollments'));
}
    // يمكنك إضافة دوال أخرى هنا لاحقًا مثل عرض تفاصيل الطالب أو إرسال رسالة
}