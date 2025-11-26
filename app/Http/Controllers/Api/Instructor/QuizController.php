<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Resources\Instructor\QuizDetailsResource;
use App\Http\Resources\Instructor\QuizListResource;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\Section;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);
        $quizes = Quiz::whereHas('course', fn ($q) => $q->where('instructor_id', auth()->user()->instructor?->id))
            ->with('course')->withCount('students')
            ->paginate($limit, ['*'], '', $offset);
        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => $limit,
                'offset' => $offset,
                'total' => $quizes->total(),
                'last_page' => $quizes->lastPage(),
                'data' => QuizListResource::collection($quizes)
            ]
        ]);
    }
    public function store(Request $request, Course $course, Section $section)
    {
        $request->validate([
            'quiz_title' => 'required',
            'quiz_description' => 'required'
        ]);
        $quiz = new Quiz();
        $quiz->quiz_title = $request->quiz_title;
        $quiz->quiz_description = $request->quiz_description;
        $quiz->course_id = $course->id;
        $quiz->section_id = $section->id;
        $quiz->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Data inserted successfully!'
        ]);
    }
    public function show($id)
    {
        $quiz = Quiz::whereHas('course', fn ($q) => $q->where('instructor_id', auth()->user()->instructor?->id))
            ->with(['section', 'course'])->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => new QuizDetailsResource($quiz)
        ]);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'quiz_title' => 'required',
            'quiz_description' => 'required'
        ]);
        $quiz = Quiz::find($id);
        if (!$quiz) {
            return response()->json([
                'status' => 'fail',
                'message' => 'No data found!'
            ]);
        }
        $quiz->quiz_title = $request->quiz_title;
        $quiz->quiz_description = $request->quiz_description;
        $quiz->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Data updated successfully!'
        ]);
    }

    public function destroy($id)
    {
        $quiz = Quiz::find($id);
        if (!$quiz) {
            return response()->json([
                'status' => 'fail',
                'message' => 'No data found!'
            ]);
        }
        $quiz->delete();
        $quiz->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Data deleted successfully!'
        ]);
    }
}
