<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Resources\Instructor\AssignmentDetailsResource;
use App\Http\Resources\Instructor\AssignmentListResource;
use App\Models\Assignment;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);
        $assignments = Assignment::whereHas('course', fn ($q) => $q->where('instructor_id', auth()->user()->instructor?->id))
            ->with('course')->withCount('students')->paginate($limit, ['*'], '', $offset);
        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => $limit,
                'offset' => $offset,
                'total' => $assignments->total(),
                'last_page' => $assignments->lastPage(),
                'data' => AssignmentListResource::collection($assignments)
            ]
        ]);
    }
    public function status_change(Request $request, $id)
    {
        $assignment = Assignment::find($id);
        $assignment_submission = $assignment->students()->first()->pivot;
        $assignment_submission->status = $request->status;
        $assignment_submission->save();
        return response()->json([
            'status' => 'success',
            'message' => "Status changed successfully!"
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
    public function show(Request $request, $id)
    {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);

        $assignment = Assignment::whereHas('course', fn ($q) => $q->where('instructor_id', auth()->user()->instructor?->id))->with(['section', 'course'])->findOrFail($id);
        $students = $assignment->students()->paginate($limit, ['*'], '', $offset);
        return response()->json([
            'status' => 'success',
            'data' => [
                'assignment_details' => new AssignmentListResource($assignment),
                'students_list' => [
                    'limit' => $limit,
                    'offset' => $offset,
                    'total' => $students->total(),
                    'data' => AssignmentDetailsResource::collection($students)
                ]
            ]
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
