<?php

namespace App\Http\Controllers\Api\Student;

use App\Models\Quiz;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\QuizResource;
use Illuminate\Support\Facades\Validator;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);

        $data = Quiz::whereHas('course.enrollment_details', fn ($q) => $q->where('user_id', $request->user()->id))
            ->when($request->course_id, fn ($q) => $q->where('course_id', $request->course_id))
            ->when($request->section_id, fn ($q) => $q->where('section_id', $request->section_id))
            ->with(['questions', 'students' => fn ($q) => $q->where('user_id', $request->user()->id)])->paginate($limit, ['*'], '', $offset);
        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => $limit,
                'offset' => $offset,
                'total' => $data->total(),
                'data' => QuizResource::collection($data)
            ]
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Quiz $quiz)
    {
        if (!$quiz->whereHas('course.enrollment_details', fn ($q) => $q->where('user_id', auth()->id()))->first()) abort(404);
        $quiz = $quiz->with(['questions', 'students' => fn ($q) => $q->where('user_id', auth()->id())])->first();
        return response()->json([
            'status' => 'success',
            'data' => new QuizResource($quiz)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quiz $quiz)
    {
        $validator = Validator::make($request->all(), [
            'marks' => 'required',
            'total_marks' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 400);
        }
        if (!$quiz->whereHas('course.enrollment_details', fn ($q) => $q->where('user_id', $request->user()->id))->first()) abort(404);

        $quiz->students()->attach($request->user()->id, ['marks' => $request->marks, 'total_marks' => $request->total_marks]);
        return response()->json([
            'status' => 'success',
            'message' => 'Quiz submited successfully!',
            'data' => $quiz
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
