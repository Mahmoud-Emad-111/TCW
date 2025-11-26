<?php

namespace App\Http\Controllers;
use App\Models\Configuration;
use App\Http\Controllers\Controller;
use App\Models\Course; // أضف هذا
use App\Models\Instructor; // أضف هذا
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\News;
use App\Models\TeamMember;
use App\Models\Faq;
use Illuminate\Support\Facades\Mail; // Add this
use Brian2694\Toastr\Facades\Toastr;
use App\Models\ContactMessage;
use App\Models\PricingPlan;

class PageController extends Controller
{
    public function index($page)
    {
        $data['top_section'] = json_decode(Configuration::where('config_key', 'top_Section')->first()?->config_value);
        $data['page_setup'] = Configuration::where('config_type', 'page_setup')->where('config_key', $page)->firstOrFail()?->config_value;
        return view("pages", ['page' => $page, 'data' => $data]);
    }


      public function about()
    {
        // 1. Fetch latest 4 courses for "Our Programmes" section
        $programmes = Course::where('status', true)
                            ->with('instructor.user') // Eager load instructor data
                            ->latest()
                            ->take(4)
                            ->get();

        // 2. Fetch 4 instructors for "Meet Our Team" section
        $team_members = Instructor::with('user')
                                 ->take(4)
                                 ->get();
        
        return view('pages.about', compact('programmes', 'team_members'));
    }
    
    public function show($language, $page)
    {
        // This checks if a view file exists at the given path
        if (view()->exists("pages.{$page}")) {
            return view("pages.{$page}");
        }

        // If the view doesn't exist, show a 404 error page
        abort(404);
    }
    
     public function programmes(Request $request)
    {
        // 1. Get main programmes (non-events)
        $programmesQuery = Course::where('status', true)
                       ->with('instructor.user')
                       ->withCount('lessons', 'users');

        if ($request->filled('search')) {
            $programmesQuery->where('title', 'like', '%' . $request->search . '%');
        }

        $programmes = $programmesQuery->latest()->paginate(8);

        // =======================================================
        // =========  أضف هذا الجزء لجلب Support Programmes  =========
        // =======================================================
        // 2. Get "Support Programmes" (courses that are events)
        $supportProgrammes = Course::where('status', true)
                                   ->where('is_event', 1) // The key condition
                                   ->with('instructor.user')
                                   ->withCount('lessons', 'users')
                                   ->latest()
                                   ->take(4) // Get 4 as shown in the design
                                   ->get();

        return view('pages.programmes', compact('programmes', 'supportProgrammes'));
    }
     public function details(Course $course)
    {
        // 1. Eager load necessary relationships for the main course
        $course->load(['instructor.user', 'lessons', 'users']);
        $course->loadCount('lessons', 'users'); // Load counts for efficiency

        // 2. Get "Recommended Courses"
        $recommendedCourses = Course::where('status', true)
                                    ->where('id', '!=', $course->id)
                                    ->with('instructor.user')
                                    ->withCount('lessons')
                                    ->latest()
                                    ->take(2)
                                    ->get();

        return view('pages.programmes.details', compact('course', 'recommendedCourses'));
    }
    
     public function news()
{
    $news = News::latest()->paginate(9);
    return view('pages.news', compact('news'));
}

public function newsDetails(News $news) { // Using Route Model Binding
    $recentCourses = Course::where('status', true)->latest()->take(2)->get();
    return view('pages.news_details', ['newsItem' => $news, 'recentCourses' => $recentCourses]);
}
 public function team()
    {
        // =======================================================
        // =========  وتم تحديث هذا الجزء أيضًا  =========
        // =======================================================
        // Fetch all active team members with pagination
        $team_members = TeamMember::where('is_active', true)->latest()->paginate(12);
        
        return view('pages.team', compact('team_members'));
    }
    
       public function faq()
    {
        // Fetch all active FAQs, ordered by the 'ordering' column
        $faqs = Faq::where('is_active', true)->orderBy('ordering', 'asc')->get();
        
        return view('pages.faq', compact('faqs'));
    }
    
    
    public function contactUs()
    {
        // Fetch specific configuration values needed for the contact page
        $contactInfo = Configuration::whereIn('config_key', [
            'business_phone', 
            'platform_email', 
            'business_address',
            // Add social media keys if they are in the database
            // 'facebook_link', 'instagram_link', etc.
        ])->pluck('config_value', 'config_key');
       
        return view('pages.contact-us', ['contactInfo' => $contactInfo]);
    }
    
     public function sendContactMessage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string|max:5000',
        ]);

        // =======================================================
        // ==============  أضف هذا الكود للتخزين  ==============
        // =======================================================
        // 2. Store the message in the database
        ContactMessage::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
        ]);
        // =======================================================

        // Optional: Send an email notification to the admin
        // Mail::to('your-admin-email@example.com')->send(new ContactFormMail($request->all()));

        Toastr::success('Your message has been sent successfully!');
        return redirect()->back();
    }
    
    public function pricing()
{
    $plans = PricingPlan::where('is_active', true)->orderBy('ordering', 'asc')->get();
    return view('pages.pricing', compact('plans'));
}
}
