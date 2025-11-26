<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseLessonResource;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);

        $data = Lesson::whereHas('course.enrollment_details', fn ($q) => $q->where('user_id', $request->user()->id))
            ->when($request->course_id, fn ($q) => $q->where('course_id', $request->course_id))
            ->when($request->section_id, fn ($q) => $q->where('section_id', $request->section_id))
            ->with(['lesson_resource', 'video_resource', 'students' => fn ($q) => $q->where('user_id', $request->user()->id)])->paginate($limit, ['*'], '', $offset);
        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => $limit,
                'offset' => $offset,
                'total' => $data->total(),
                'last_page' => $data->lastPage(),
                'data' => CourseLessonResource::collection($data)
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Lesson $lesson)
    {
        if (!$lesson->whereHas('course.enrollment_details', fn ($q) => $q->where('user_id', auth()->id()))->first()) abort(404);
        $lesson->with(['lesson_resource', 'video_resource', 'students' => fn ($q) => $q->where('user_id', auth()->id())])->first();
        return response()->json([
            'status' => 'success',
            'data' => new CourseLessonResource($lesson)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lesson $lesson)
    {
        if (!$lesson->whereHas('course.enrollment_details', fn ($q) => $q->where('user_id', $request->user()->id))->first()) abort(404);
        $lesson->students()->attach($request->user()->id, ['is_completed' => 1]);
        
          if (!empty($result['attached'])) {
        $pointService = new PointService();
        $pointService->addPoints($user, 'lesson_completion', $lesson);
    }


        return response()->json([
            'status' => 'success',
            'message' => trans('lesson-marked-as-completed'),
            'data' => $lesson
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
