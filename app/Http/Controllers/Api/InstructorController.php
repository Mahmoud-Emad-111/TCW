<?php

namespace App\Http\Controllers\Api;

use App\Models\Instructor;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\InstructorResource;

class InstructorController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);

        $data = Instructor::with('contact_person')->withCount(['enrollment_details as students_count'])->paginate($limit, ['*'], '', $offset);
        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => $limit,
                'offset' => $offset,
                'total' => $data->total(),
                'last_page' => $data->lastPage(),
                'data' => InstructorResource::collection($data)
            ]
        ]);
    }

    public function show(Instructor $instructor)
    {
        $instructor->contact_person;
        return response()->json([
            'status' => 'success',
            'data' => new InstructorResource($instructor)
        ]);
    }
}
