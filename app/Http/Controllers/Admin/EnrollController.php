<?php

namespace App\Http\Controllers\Admin;

use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EnrollController extends Controller
{
    public function index(Request $request)
    {
        $title = "Ecommerce Products";
        $description = "Some description for the page";

        $search_text = $request->search_text;
        $status = $request->status;

        $enrollments = Enrollment::with(['student:id,name'])->when(
            $search_text, function ($query, $search_text) {
                return $query->where('id', $search_text );
            }
            )->when(
                $status, function ($query, $status) {
                    return $query->where('payment_status', $status);
                }
            )->paginate(25);

        return view('admin.pages.enroll.enroll_list', compact('title', 'description', 'enrollments',));
    }

    public function details(Enrollment $enrollment)
    {
        $title = "Ecommerce Products";
        $description = "Some description for the page";
        return view('admin.pages.enroll.enroll_details', compact('title', 'description', 'enrollment'));
    }
}
