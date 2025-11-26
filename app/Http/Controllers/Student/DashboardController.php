<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PushNotification;
use App\Models\Meeting;
use App\Models\Lesson;


class DashboardController extends Controller
{
    public function index()
    {
        $student = Auth::user();
        
        $enrolledCourses = $student->courses()->with(['instructor.user', 'lessons'])->get();
        $enrolledCourseIds = $enrolledCourses->pluck('id');

        // =======================================================
        // =========         المنطق الجديد هنا         =========
        // =======================================================

        // 1. Find the nearest upcoming event
        $featuredEvent = Meeting::whereIn('course_id', $enrolledCourseIds)
            ->where('status', 'upcoming')
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at', 'asc') // Get the soonest one
            ->first();

        // 2. If no upcoming event is found, find the most recent past event
        if (!$featuredEvent) {
            $featuredEvent = Meeting::whereIn('course_id', $enrolledCourseIds)
                ->where(function ($query) {
                    $query->where('status', 'finished')
                          ->orWhere('scheduled_at', '<', now());
                })
                ->orderBy('scheduled_at', 'desc') // Get the latest one that has passed
                ->first();
        }
        
        // =======================================================

        $continueWatchingLessons = Lesson::whereIn('course_id', $enrolledCourseIds)->latest()->take(3)->get();
        $myProgrammes = $enrolledCourses->take(3);
        
        $profileData = [
            'notifications_count' => PushNotification::where('receiver_type', 'students')->count(),
            'points' => 100,
            'rewards' => 2,
        ];

        $primaryMentor = $enrolledCourses->first()->instructor ?? null;

      $notifications = PushNotification::where('receiver_type', 'students')->orWhere('receiver_type', 'all')->latest()->take(7)->get()->groupBy(function($date) {
            return \Carbon\Carbon::parse($date->created_at)->format('l'); // Group by day name e.g., "Today", "Yesterday"
        });
        
        return view('student.pages.dashboard', compact(
            'student', 
            'continueWatchingLessons', 
            'myProgrammes',
            'profileData',
            'primaryMentor',
            'featuredEvent',
            'notifications'
        ));
    }

}