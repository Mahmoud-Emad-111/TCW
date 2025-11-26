<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgrammeController extends Controller
{
    public function index(Request $request)
    {
        $student = Auth::user();
        
        // جلب جميع الدورات (البرامج) التي اشترك فيها الطالب الحالي
        $query = $student->courses()->with(['instructor.user', 'lessons']);

        // فلترة بناءً على البحث (إذا تم إرسال قيمة بحث)
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $programmes = $query->latest()->paginate(12); // عرض 12 برنامجًا في كل صفحة

        return view('student.pages.programmes.index', compact('programmes'));
    }
      public function show(Course $course)
    {
        $student = Auth::user();
        
        // 1. Eager load necessary relationships for the main (premium) course
        $course->loadCount('lessons', 'users');
        $course->load('instructor.user');

        // 2. Get "Support Programmes": other courses the student is enrolled in
        $supportProgrammes = $student->courses()
            ->where('courses.id', '!=', $course->id)
            ->with(['instructor.user'])
            ->withCount('lessons')
            ->take(4)
            ->get();

        // 3. Get "My Library": latest lessons from all enrolled courses
        $myLibraryLessons = \App\Models\Lesson::whereIn('course_id', $student->courses->pluck('id'))
            ->with('course.instructor.user')
            ->latest()
            ->take(3)
            ->get();

        return view('student.pages.programmes.show', compact(
            'course',
            'supportProgrammes',
            'myLibraryLessons'
        ));
    }
    public function viewMore(Course $course)
    {
        // Eager load all necessary relationships: instructor and the full curriculum.
        $course->load(['instructor.user', 'sections.lessons']);
        
        return view('student.pages.programmes.view_more', compact('course'));
    }
}