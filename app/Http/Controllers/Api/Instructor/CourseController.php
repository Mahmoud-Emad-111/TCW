<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Resources\Instructor\Course\CourseListResource;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function course_list(Request $request)
    {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);
        $courses = Course::where('instructor_id', auth()->user()->instructor->id)->paginate($limit, ['*'], '', $offset);
        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => $limit,
                'offset' => $offset,
                'total' => $courses->total(),
                'data' => CourseListResource::collection($courses)
            ]
        ]);
    }
}
