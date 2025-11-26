<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Resources\Instructor\EnrollDetailsResource;
use App\Http\Resources\Instructor\EnrollListResource;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollController extends Controller
{
    public function enrollment_list(Request $request)
    {

        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);
        $enrollments = Enrollment::with(['student:id,name'])->leftJoin('enrollment_details', 'enrollment_details.enrollment_id', '=', 'enrollments.id')
            ->where('enrollment_details.instructor_id', auth()->user()->instructor?->id)
            ->where('enrollments.status', 'enrolled')
            ->paginate($limit, ['*'], '', $offset);

        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => $limit,
                'offset' => $offset,
                'total' => $enrollments->total(),
                'data' => EnrollListResource::collection($enrollments)
            ]
        ]);
    }
    public function enrollmenDetails($id)
    {
        $enrollment = Enrollment::find($id);
        return response()->json([
            'status' => 'success',
            'data' => [
                'assignment_details' => new EnrollDetailsResource($enrollment)

            ]
        ]);
    }
}
