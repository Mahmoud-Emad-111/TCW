<?php

namespace App\Http\Controllers\Instructor;

ini_set("upload_max_filesize", "255M");
ini_set("post_max_size", "256M");

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Section;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;



class CourseController extends Controller
{
    public function create(Request $request, Course $course = null)
    {
        $title = "Create Course";
        $description = "Some description for the page";

        $course_id = $course?->id ?? '';

        $next_page_url = route('instructor.course.add_course', ['language' => app()->getLocale(), 'course' => $course_id]);
        $data = compact(
            'title',
            'description',
            'next_page_url',
            'course',
            'course_id'

        );
        return view('instructor.pages.add_course.step_1', $data);
    }

    public function submit_step_one(Request $request, Course $course)
    {
        $request->validate([
            'learning_topic' => 'required'
        ], [
            'learning_topic.required' => 'Please enter what student will learn.'
        ]);
        if (!$course) {
            $course = new Course();
        }
        $course->learning_topic = $request->learning_topic;
        $course->save();
        return to_route('instructor.course.add_course.two', ['language' => app()->getLocale(), 'course' => $course->id]);
    }

    public function create_step_two(Request $request, Course $course)
    {
        $title = "Create Course";
        $description = "Some description for the page";
        $course_id = $course?->id ?? '';
        $next_page_url = route('instructor.course.add_course.two', ['language' => app()->getLocale(), 'course' => $course->id]);
        $prev_page_url = route('instructor.course.add_course', ['language' => app()->getLocale(), 'course' => $course->id]);

        $course_data = session()->get('course');

        $data = compact(
            'title',
            'description',
            'next_page_url',
            'prev_page_url',
            'course',
            'course_id'
        );
        return view("instructor.pages.add_course.step_2", $data);
    }

    public function submit_step_two(Request $request, Course $course)
    {
        if (!isset($course->learning_topic)) {
            Toastr::error('Please enter what student will learn');
            return redirect()->route('instructor.course.add_course', ['language' => app()->getLocale(), 'course' => $course->id]);
        }
        // dd($request->hasFile('intro'));
        $request->validate([
            'requirements' => 'required'
        ]);
        $course->requirements = $request->requirements;

        $course->save();

        return to_route('instructor.course.add_course.three', ['language' => app()->getLocale(), 'course' => $course->id]);
    }

    public function create_step_three(Request $request, Course $course)
    {
        $title = "Create Course";
        $description = "Some description for the page";
        $course_id = $course?->id ?? '';
        $next_page_url = route('instructor.course.add_course.three', ['language' => app()->getLocale(), 'course' => $course->id]);
        $prev_page_url = route('instructor.course.add_course.two', ['language' => app()->getLocale(), 'course' => $course->id]);

        $data = compact(
            'title',
            'description',
            'next_page_url',
            'prev_page_url',
            'course',
            'course_id'
        );

        return view("instructor.pages.add_course.step_3", $data);
    }

    public function submit_step_three(Request $request, Course $course)
    {
        if (!isset($course->requirements)) {
            Toastr::error('Please write some requirements!');
            return redirect()->route('instructor.course.add_course.two', ['language' => app()->getLocale(), 'course' => $course->id]);
        } elseif (!isset($course->learning_topic)) {
            Toastr::error('Please enter what student will learn');
            return redirect()->route('instructor.course.add_course', ['language' => app()->getLocale(), 'course' => $course->id]);
        }

        $request->validate([
            'title' => 'required',
            'sub_title' => 'required',
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'description' => 'required',
            'instructor_id' => 'required'
        ]);

        $course->title = $request->title;
        $course->sub_title = $request->sub_title;
        $course->category_id = $request->category_id;
        $course->sub_category_id = $request->sub_category_id;
        $course->description = $request->description;
        $course->instructor_id = $request->instructor_id;
        $course->save();
        return to_route('instructor.course.add_course.four', ['language' => app()->getLocale(), 'course' => $course->id]);
    }

    public function create_step_four(Request $request, Course $course)
    {
        $title = "Create Course";
        $description = "Some description for the page";
        $course_id = $course?->id ?? '';
        $course_data = session()->get('course');

        $next_page_url = route('instructor.course.add_course.five', ['language' => app()->getLocale(), 'course' => $course->id]);
        $prev_page_url = route('instructor.course.add_course.three', ['language' => app()->getLocale(), 'course' => $course->id]);

        $data = compact(
            'title',
            'description',
            'next_page_url',
            'prev_page_url',
            'course',
            'course_id'
        );

        return view("instructor.pages.add_course.step_4", $data);
    }

    public function create_step_five(Request $request, Course $course)
    {
        $title = "Create Course";
        $description = "Some description for the page";
        $course_id = $course?->id ?? '';
        $course_data = session()->get('course');

        $next_page_url = route('instructor.course.add_course.five', ['language' => app()->getLocale(), 'course' => $course->id]);
        $prev_page_url = route('instructor.course.add_course.four', ['language' => app()->getLocale(), 'course' => $course->id]);

        $data = compact(
            'title',
            'description',
            'next_page_url',
            'prev_page_url',
            'course',
            'course_id'
        );

        return view("instructor.pages.add_course.step_5", $data);
    }

    public function submit_step_five(Request $request, Course $course)
    {
        $request->validate([
            'price' => 'required'
        ]);
        $course->price = $request->price;
        $course->save();
        return to_route('instructor.course.add_course.six', ['language' => app()->getLocale(), 'course' => $course->id]);
    }


    public function create_step_six(Request $request, Course $course)
    {
        $title = "Create Course";
        $description = "Some description for the page";
        $course_id = $course?->id ?? '';

        $next_page_url = route('instructor.course.add_course.six', ['language' => app()->getLocale(), 'course' => $course->id]);
        $prev_page_url = route('instructor.course.add_course.five', ['language' => app()->getLocale(), 'course' => $course->id]);

        $data = compact(
            'title',
            'description',
            'prev_page_url',
            'next_page_url',
            'course',
            'course_id'
        );

        return view("instructor.pages.add_course.step_6", $data);
    }

    public function submit_step_six(Request $request, Course $course)
    {
        $request->validate([
            'greetings' => 'required',
            'congratulation_message' => 'required'
        ]);
        $course->greetings = $request->greetings;
        $course->congratulation_message = $request->congratulation_message;
        $course->save();
        Toastr::success('Course created successfullt');
        return to_route('instructor.course.course_list', ['language' => app()->getLocale()]);
    }


    public function storeSection(Request $request, Course $course)
    {
        $request->validate([
            'topic' => 'required',
            'description' => 'required'
        ]);
        $section = new Section();
        $section->topic = $request->topic;
        $section->description = $request->description;
        $section->course_id = $course->id;
        $section->save();

        Toastr::success('Section added successfully');
        return back();
    }


    public function storeLecture(Request $request, Course $course, Section $section)
    {
        $request->validate([
            'lecture_title' => 'required',
            'lecture_description' => 'required'
        ]);
        $lesson = new Lesson();
        $lesson->lecture_title = $request->lecture_title;
        $lesson->lecture_description = $request->lecture_description;
        $lesson->course_id = $course->id;
        $lesson->section_id = $section->id;
        $lesson->save();

        Toastr::success('Lecture added successfully');
        return back();
    }
    /**
     * Display ecommerce products of the resource.
     *
     * @return \Illuminate\View\View
     */
     public function index(Request $request)
    {
        $title = "Programmes";
        $description = "Manage your programmes.";
        
        $instructor_id = auth()->user()->instructor->id;
        
        // بناء الاستعلام الأساسي
        $query = Course::where('instructor_id', $instructor_id)
            ->withCount('enrollment_details as students_count') // لحساب عدد الطلاب
            ->withCount('lessons as sessions_count'); // لحساب عدد الجلسات/الدروس

        // فلترة بناءً على الحالة (Status)
        if ($request->has('status') && in_array($request->status, ['active', 'ongoing', 'paused'])) {
            $query->where('status', $request->status);
        }
        
        // فلترة بالبحث
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $courses = $query->latest()->paginate(10)->withQueryString();
        
        return view('instructor.pages.course.course_list', compact('title', 'description', 'courses'));
    }
    
     public function show(Course $course) // <-- تم حذف متغير $language من هنا
    {
        $title = $course->title;
        $description = "Programme Details";

        // التأكد من أن المدرب الحالي هو مالك الكورس
        if ($course->instructor_id !== auth()->user()->instructor->id) {
            abort(403, 'Unauthorized action.');
        }

        // تحميل العلاقات المطلوبة
    $course->load(['sections.lessons', 'enrollment_details.student']); // <-- تم تعديل هنا
        
        // إذا احتجت إلى اللغة الحالية لأي سبب
        // $currentLocale = app()->getLocale();

        return view('instructor.pages.course.course_show', compact('title', 'description', 'course'));
    }

    /**
     * Get Step Navigation Meta
     *
     * @param string $template_path
     * @param int $max_step
     * @param string $step_key Default 'step'
     *
     * @return array Step Navigation Meta
     */
    public function get_step_navigation_meta($template_path, $max_step, $step_key = 'step')
    {
        $current_step = (!empty($_GET[$step_key])) ? (int) $_GET[$step_key] : 1;

        $current_step = ($current_step < 0) ? 0 : $current_step;
        $current_step = ($current_step > $max_step) ? $max_step : $current_step;
        $template = $template_path . $current_step;

        $prev_page = ($current_step <= 1) ? '' : $current_step - 1;
        $next_page = ($current_step >= $max_step) ? '' : $current_step + 1;

        $prev_page_url = (!empty($prev_page)) ? url()->current() . "?${step_key}=${prev_page}" : '';
        $next_page_url = (!empty($next_page)) ? url()->current() . "?${step_key}=${next_page}" : '';

        return [
            'current_step' => $current_step,
            'template' => $template,
            'prev_page' => $prev_page,
            'next_page' => $next_page,
            'prev_page_url' => $prev_page_url,
            'next_page_url' => $next_page_url,
        ];
    }

    public function updateCourseSettings($data, Course $course)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        if (!in_array($data, ['status', 'is_featured']))
            abort(404);
        $course->{$data} = !$course->{$data};
        $course->save();
        return redirect()->back()->with('message', 'Course updated successfully');
    }

    public function deleteCourse(Request $request)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 

        $course = Course::find($request->course);

        if (!$course) {
            Toastr::error('Course not found');
            return redirect()->back()->with('error', 'Course not found');
        }
        if (isset($course->thumb) && Storage::disk('public')->exists($course->thumb)) {
            Storage::disk('public')->delete($course->thumb);
        }
        $course->delete();

        Toastr::success('Course deleted successfully!');
        return redirect()->back()->with('message', 'Course deleted successfully');
    }
}
