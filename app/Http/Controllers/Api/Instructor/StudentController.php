<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Resources\Instructor\StudentDetailsResource;
use App\Http\Resources\Instructor\StudentListResource;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);
        $students = User::where('type', 'student')->paginate($limit, ['*'], '', $offset);

        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => $limit,
                'offset' => $offset,
                'total ' => $students->total(),
                'last_page' => $students->lastPage(),
                'data ' => StudentListResource::collection($students)
            ]
        ]);
    }
    public function show($id)
    {
        $students = User::find($id);
        return response()->json([
            'status' => 'success',
            'data' => new StudentDetailsResource($students)
        ]);
    }
}
