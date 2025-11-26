<?php

namespace App\Http\Controllers\Instructor;

use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EnrollController extends Controller
{
    public function index(Request $request)
    {
        $search_text = $request->search_text;
        $status = $request->status;
        $enrollments = Enrollment::with(['student:id,name'])
            ->when($search_text, fn ($q) => $q->where('id', $search_text))
            ->when($status, fn ($q) => $q->where('status', $status))->paginate(25);
        return view('instructor.pages.enroll.enroll_list', compact('enrollments'));
    }

    public function details(Enrollment $enrollment)
    {
        return view('instructor.pages.enroll.enroll_details', compact('enrollment'));
    }
}
