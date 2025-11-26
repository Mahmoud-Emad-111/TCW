<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Quiz;
use Illuminate\Http\Request;

class TaskController extends Controller
{
 public function index()
    {
        // 1. Get all assignments with necessary relationships
        $assignments = Assignment::with('course.instructor.user', 'lesson')->get();

        // 2. Get all quizzes with necessary relationships
        $quizzes = Quiz::with('course.instructor.user', 'lesson')->get(); // Assuming Quiz also has a lesson relationship

        // 3. Combine into a single collection
        $allTasks = collect();

        foreach ($assignments as $assignment) {
            $allTasks->push([
                'type' => 'Assignment',
                'id' => $assignment->id,
                'title' => $assignment->assignment_title,
                'description' => $assignment->assignment_description,
                'course_name' => optional($assignment->course)->title,
                'lesson_name' => 'Lesson ' . optional($assignment->lesson)->id,
                
                // =======================================================
                // ==================  تم التصحيح هنا  ==================
                // =======================================================
                'creator' => optional(optional($assignment->course)->instructor)->name, // Corrected access
                
                'created_at' => $assignment->created_at,
                'deadline' => now()->addDays(rand(2,10)),
                'status' => 'pending',
            ]);
        }
        
        foreach ($quizzes as $quiz) {
            $allTasks->push([
                'type' => 'Quiz',
                'id' => $quiz->id,
                'title' => $quiz->quiz_title,
                'description' => $quiz->quiz_description,
                'course_name' => optional($quiz->course)->title,
                'lesson_name' => 'Lesson ' . optional($quiz->lesson)->id,

                // =======================================================
                // ==================  وتم التصحيح هنا أيضًا  ===============
                // =======================================================
                'creator' => optional(optional($quiz->course)->instructor)->name, // Corrected access
                
                'created_at' => $quiz->created_at,
                'deadline' => now()->addDays(rand(2,10)),
                'status' => 'completed',
            ]);
        }
        
        // 4. Sort and Paginate
        $sortedTasks = $allTasks->sortByDesc('created_at');
        $tasks = new \Illuminate\Pagination\LengthAwarePaginator(
            $sortedTasks->forPage(\Illuminate\Pagination\Paginator::resolveCurrentPage(), 10),
            $sortedTasks->count(), 10, \Illuminate\Pagination\Paginator::resolveCurrentPage(),
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
        );

        return view('admin.pages.tasks.index', compact('tasks'));
    }
}