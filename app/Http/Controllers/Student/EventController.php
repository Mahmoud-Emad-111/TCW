<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class EventController extends Controller
{
    public function index()
    {
        $student = Auth::user();
        $enrolledCourseIds = $student->courses()->pluck('courses.id');

        // =======================================================
        // ==================  تم التصحيح هنا  ==================
        // =======================================================
        // We load 'instructor' and 'course'. The 'instructor' relationship
        // on the Meeting model already returns a User object.
        $allUpcomingEvents = Meeting::whereIn('course_id', $enrolledCourseIds)
            ->where('status', 'upcoming')
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at', 'asc')
            ->with(['instructor', 'course']) // Corrected: removed '.user'
            ->get();
        // =======================================================

        $featuredEvent = $allUpcomingEvents->first();
        $upcomingEvents = $allUpcomingEvents->slice(1);

        // =======================================================
        // ==================  تم التصحيح هنا أيضًا  ================
        // =======================================================
        $pastEvents = Meeting::whereIn('course_id', $enrolledCourseIds)
            ->where(function ($query) {
                $query->where('status', 'finished')
                      ->orWhere('scheduled_at', '<', now());
            })
            ->with(['instructor', 'course']) // Corrected: removed '.user'
            ->orderBy('scheduled_at', 'desc')
            ->take(3)
            ->get();
        // =======================================================

        return view('student.pages.events.index', compact(
            'featuredEvent',
            'upcomingEvents',
            'pastEvents'
        ));
    }
}