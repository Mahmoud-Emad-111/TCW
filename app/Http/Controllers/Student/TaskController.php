<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
 public function index()
    {
        $student = Auth::user();
        
        $enrolledCourseIds = $student->courses->pluck('id');

        // =======================================================
        // ==================  تم تصحيح هذا الجزء  ==================
        // =======================================================
        
        // 1. Get all assignments and load the 'students' relationship, filtered for the current student
        $assignments = Assignment::whereIn('course_id', $enrolledCourseIds)
            ->with(['course.instructor.user', 'students' => function ($query) use ($student) {
                // We are loading the 'students' relationship but filtering it to only contain the current student
                $query->where('users.id', $student->id); 
            }])
            ->get();
            
        // =======================================================

        // 2. Get all quizzes (this part remains the same)
        $quizzes = Quiz::whereIn('course_id', $enrolledCourseIds)
            ->with(['course.instructor.user', 'students' => function ($query) use ($student) {
                $query->where('users.id', $student->id);
            }])
            ->get();

        // 3. Combine and format them into a single "tasks" collection
        $allTasks = collect();

        foreach ($assignments as $assignment) {
            // The submission data is now inside the filtered 'students' relationship
            $submission = $assignment->students->first(); 
            $allTasks->push([
                'type' => 'Assignment',
                'id' => $assignment->id,
                'title' => $assignment->assignment_title,
                'description' => $assignment->assignment_description,
                'course_name' => optional($assignment->course)->title,
                'creator' => optional($assignment->course->instructor->user)->name,
                'created_at' => $assignment->created_at,
                'deadline' => now()->addDays(3),
                'status' => $submission ? $submission->pivot->status : 'pending', // Access status via pivot
            ]);
        }

        foreach ($quizzes as $quiz) {
            $submission = $quiz->students->first();
            $allTasks->push([
                'type' => 'Quiz',
                'id' => $quiz->id,
                'title' => $quiz->quiz_title,
                'description' => $quiz->quiz_description,
                'course_name' => optional($quiz->course)->title,
                'creator' => optional($quiz->course->instructor->user)->name,
                'created_at' => $quiz->created_at,
                'deadline' => now()->addDays(5), // Example deadline
                'status' => $submission ? 'completed' : 'pending',
            ]);
        }
        
        // 5. Sort tasks by creation date
        $sortedTasks = $allTasks->sortByDesc('created_at');
        
        // 6. Partition tasks into "To Do" and "Completed"
        $tasksToDo = $sortedTasks->where('status', 'pending');
        $completedTasks = $sortedTasks->where('status', '!=', 'pending');

        return view('student.pages.tasks.index', compact('tasksToDo', 'completedTasks'));
    }
}