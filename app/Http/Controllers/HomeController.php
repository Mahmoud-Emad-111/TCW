<?php

namespace App\Http\Controllers;

use App\Models\Configuration;
use Illuminate\Http\Request;
use App\Models\News; // <-- 1. أضف هذا الاستدعاء لموديل News
use App\Models\Course;
use App\Models\TeamMember;
use App\Models\Faq;

class HomeController extends Controller
{
    public function index()
    {
        $data['course_section'] = json_decode(Configuration::where('config_key', 'course_section')->first()?->config_value);
        $data['top_section'] = json_decode(Configuration::where('config_key', 'top_Section')->first()?->config_value);
        $data['support_section'] = json_decode(Configuration::where('config_key', 'support_section')->first()?->config_value);
        $data['course_quality_section'] = json_decode(Configuration::where('config_key', 'course_quality_section')->first()?->config_value);
        $data['instructor_section'] = json_decode(Configuration::where('config_key', 'instructor_section')->first()?->config_value);
        $data['best_instructor_section'] = json_decode(Configuration::where('config_key', 'instructor_section')->first()?->config_value);
        $data['register_instructor_section'] = json_decode(Configuration::where('config_key', 'register_instructor_section')->first()?->config_value);
        // dd($data['best_instructor_section']);
        $data['happy_student_section'] = json_decode(Configuration::where('config_key', 'happy_student_section')->first()?->config_value);
        $data['happy_student'] = json_decode(Configuration::where('config_key', 'happy_student')->first()?->config_value);

 $data['success_stories'] = Course::where('status', true)
                                       ->with('instructor.user') // Eager load instructor data
                                       ->latest()
                                       ->take(4)
                                       ->get();
                                       
                                               $data['news'] = News::latest()->take(8)->get();
        $data['team_members'] = TeamMember::where('is_active', true)->latest()->take(8)->get();

            $data['faqs'] = Faq::where('is_active', true)
                           ->orderBy('ordering', 'asc') // Use ordering if you have it
                           ->take(6)
                           ->get();

        return view('landing', $data);
    }
}
