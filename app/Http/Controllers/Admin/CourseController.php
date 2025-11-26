<?php

namespace App\Http\Controllers\Admin;

ini_set("upload_max_filesize", "255M");
ini_set("post_max_size", "256M");

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Section;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;
use App\Models\Instructor;
use Illuminate\Support\Facades\DB; // <-- تأكد من إضافة هذا

use Illuminate\Support\Facades\Log; // <-- تأكد من إضافة هذا
use App\Models\CourseResource; 

class CourseController extends Controller
{
    public function create(Request $request, Course $course = null)
    {
        $title = "Create Course";
        $description = "Some description for the page";

        $course_id = $course?->id ?? '';
        $next_page_url = route('course.add_course', ['language' => app()->getLocale(), 'course' => $course_id]);
        $data = compact(
            'title',
            'description',
            'next_page_url',
            'course',
            'course_id'
        );
        return view('admin.pages.add_course.step_1', $data);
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
        return to_route('course.add_course.two', ['language' => app()->getLocale(), 'course' => $course->id]);
    }

    public function create_step_two(Request $request, Course $course)
    {
        $title = "Create Course";
        $description = "Some description for the page";
        $course_id = $course?->id ?? '';

        $next_page_url = route('course.add_course.two', ['language' => app()->getLocale(), 'course' => $course_id]);
        $prev_page_url = route('course.add_course', ['language' => app()->getLocale(), 'course' => $course_id]);

        $course_data = session()->get('course');

        $data = compact(
            'title',
            'description',
            'next_page_url',
            'prev_page_url',
            'course',
            'course_id'
        );
        return view("admin.pages.add_course.step_2", $data);
    }

    public function submit_step_two(Request $request, Course $course)
    {
        if (!isset($course->learning_topic)) {
            Toastr::error('Please enter what student will learn');
            return redirect()->route('course.add_course', ['language' => app()->getLocale(), 'course' => $course->id]);
        }
        // dd($request->hasFile('intro'));
        $request->validate([
            'requirements' => 'required'
        ]);
        $course->requirements = $request->requirements;
        if ($request->hasFile('image')) {
            if ($course->thumb && Storage::disk('public')->exists($course->thumb)) {
                Storage::disk('public')->delete($course->thumb);
            }
            $course->thumb = $request->file('image')->storeAs('course', now()->getTimestamp() . uniqid() . '.png', 'public');
        }
        $course->save();

        return to_route('course.add_course.three', ['language' => app()->getLocale(), 'course' => $course->id]);
    }

    public function create_step_three(Request $request, Course $course)
    {
        $title = "Create Course";
        $description = "Some description for the page";
        $course_id = $course?->id ?? '';
        $next_page_url = route('course.add_course.three', ['language' => app()->getLocale(), 'course' => $course_id]);
        $prev_page_url = route('course.add_course.two', ['language' => app()->getLocale(), 'course' => $course_id]);

        $data = compact(
            'title',
            'description',
            'next_page_url',
            'prev_page_url',
            'course',
            'course_id'
        );

        return view("admin.pages.add_course.step_3", $data);
    }

    public function submit_step_three(Request $request, Course $course)
    {
        if (!isset($course->requirements)) {
            Toastr::error('Please write some requirements!');
            return redirect()->route('course.add_course.two', ['language' => app()->getLocale(), 'course' => $course->id]);
        } elseif (!isset($course->learning_topic)) {
            Toastr::error('Please enter what student will learn');
            return redirect()->route('course.add_course', ['language' => app()->getLocale(), 'course' => $course->id]);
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
        return to_route('course.add_course.four', ['language' => app()->getLocale(), 'course' => $course->id]);
    }

    public function create_step_four(Request $request, Course $course)
    {
        $title = "Create Course";
        $description = "Some description for the page";
        $course_data = session()->get('course');
        $course_id = $course?->id ?? '';
        $next_page_url = route('course.add_course.five', ['language' => app()->getLocale(), 'course' => $course_id]);
        $prev_page_url = route('course.add_course.three', ['language' => app()->getLocale(), 'course' => $course_id]);

        $data = compact(
            'title',
            'description',
            'next_page_url',
            'prev_page_url',
            'course',
            'course_id'
        );

        return view("admin.pages.add_course.step_4", $data);
    }

    public function create_step_five(Request $request, Course $course)
    {
        $title = "Create Course";
        $description = "Some description for the page";
        $course_data = session()->get('course');
        $course_id = $course?->id ?? '';
        $next_page_url = route('course.add_course.five', ['language' => app()->getLocale(), 'course' => $course_id]);
        $prev_page_url = route('course.add_course.four', ['language' => app()->getLocale(), 'course' => $course_id]);

        $data = compact(
            'title',
            'description',
            'next_page_url',
            'prev_page_url',
            'course',
            'course_id'
        );

        return view("admin.pages.add_course.step_5", $data);
    }

    // ... في Admin/CourseController.php

    public function submit_step_five(Request $request, Course $course)
    {
        $request->validate([
            'price' => 'required|numeric',
            'total_seats' => 'required|integer|min:0', // <-- إضافة التحقق
        ]);

        $course->price = $request->price;
        $course->save();

        // إنشاء أو تحديث سجل المقاعد
        $course->seat()->updateOrCreate(
            ['course_id' => $course->id], // ابحث عن سجل المقاعد الخاص بهذا الكورس
            [
                'total_seats' => $request->total_seats,
                'available_seats' => $request->total_seats // في البداية، المقاعد المتاحة تساوي الإجمالي
            ]
        );

        return to_route('course.add_course.six', ['language' => app()->getLocale(), 'course' => $course->id]);
    }


    public function create_step_six(Request $request, Course $course)
    {
        $title = "Create Course";
        $description = "Some description for the page";
        $course_id = $course?->id ?? '';
        $next_page_url = route('course.add_course.six', ['language' => app()->getLocale(), 'course' => $course->id]);
        $prev_page_url = route('course.add_course.five', ['language' => app()->getLocale(), 'course' => $course->id]);

        $data = compact(
            'title',
            'description',
            'prev_page_url',
            'next_page_url',
            'course',
            'course_id'
        );

        return view("admin.pages.add_course.step_6", $data);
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
        return to_route('course.course_list', ['language' => app()->getLocale()]);
    }


    // ... في Admin/CourseController.php

    public function storeSection(Request $request, Course $course)
    {
        $request->validate([
            'topic' => 'required',
            'description' => 'required',
            'duration_minutes' => 'required|integer|min:0', // <-- إضافة التحقق
        ]);

        $section = new Section();
        $section->topic = $request->topic;
        $section->description = $request->description;
        $section->course_id = $course->id;
        $section->duration_minutes = $request->duration_minutes; // <-- حفظ المدة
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
        // Rename variable for clarity in the view
        $programmes = Course::with(['instructor', 'seat']) // Eager load relationships
            ->when($request->search_text, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->when($request->status, function ($query, $status) {
                // Map the new status names to your database values
                // You might need to adjust this based on your database
                if ($status === 'active') {
                    return $query->where('status', 1);
                }
                if ($status === 'paused') {
                    return $query->where('status', 0);
                }
                // Add logic for 'ongoing' if you have it
            })
            ->latest() // Order by the newest
            ->paginate(12); // As per Figma design (1-6 of 12 items)
    
        $instructors = Instructor::all();


        // Pass the programmes to the new view
    return view('admin.pages.programmes.list', compact('programmes', 'instructors'));
    }
    
public function quickStore(Request $request)
    {
        // توسيع التحقق ليشمل جميع الحقول
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'instructor_id' => 'required|exists:instructors,id',
            'category_id' => 'nullable|exists:categories,id',
            'sub_category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'learning_topic' => 'nullable|string',
            'requirements' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'max_seats' => 'required|integer|min:0',
            'thumb' => 'nullable|image|max:2048',
            'greetings' => 'nullable|string|max:255',
            'congratulation_message' => 'nullable|string|max:255',
            'status' => 'required|boolean',
            'is_featured' => 'nullable|boolean',
            'is_event' => 'nullable|boolean',
        ]);

        // التعامل مع رفع الصورة
        if ($request->hasFile('thumb')) {
            $validatedData['thumb'] = $request->file('thumb')->store('course', 'public');
        }

        // تحويل checkboxes إلى 0 إذا لم تكن موجودة
        $validatedData['is_featured'] = $request->has('is_featured');
        $validatedData['is_event'] = $request->has('is_event');

        // إنشاء الكورس
        $course = Course::create($validatedData);

        // إنشاء سجل المقاعد
        $course->seat()->create([
            'total_seats' => $validatedData['max_seats'],
            'available_seats' => $validatedData['max_seats'],
        ]);

        Toastr::success('Programme created successfully!');
        return redirect()->route('course.course_list', app()->getLocale());
    }
    
     public function show(Course $programme)
    {
        // 1. تحميل العلاقات اللازمة بكفاءة (Eager Loading)
        // - المدرب
        // - الأقسام (مرتبة)
        // - الدروس داخل كل قسم (مرتبة)
        // - عدد الطلاب المسجلين
        $programme->load([
            'instructor', 
            'sections' => fn($q) => $q->orderBy('created_at'),
            'sections.lessons' => fn($q) => $q->orderBy('created_at'),
        ])->loadCount('enrollment_details');

        // 2. تمرير البيانات إلى الـ view
        return view('admin.pages.programmes.show', [
            'programme' => $programme
        ]);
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
    
    public function edit(Course $programme)
    {
        // تحميل العلاقات الإضافية وإضافة thumb_url
        $programme->load('seat');
        // الـ Accessor سيقوم بإضافة thumb_url تلقائيًا
        return response()->json($programme);
    }
    /**
     * Update a programme's data from the quick edit panel.
     *
     * @param Request $request
     * @param Course $programme
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Course $programme)
    {
          $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'instructor_id' => 'required|exists:instructors,id',
            'category_id' => 'nullable|exists:categories,id',
            'sub_category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'learning_topic' => 'nullable|string',
            'requirements' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'max_seats' => 'required|integer|min:0',
            'thumb' => 'nullable|image|max:2048',
            'greetings' => 'nullable|string|max:255',
            'congratulation_message' => 'nullable|string|max:255',
            'status' => 'required|boolean',
            'is_featured' => 'nullable|boolean',
            'is_event' => 'nullable|boolean',
        ]);

        // Update the programme details
          if ($request->hasFile('thumb')) {
            // حذف الصورة القديمة
            if ($programme->thumb && Storage::disk('public')->exists($programme->thumb)) {
                Storage::disk('public')->delete($programme->thumb);
            }
            $validatedData['thumb'] = $request->file('thumb')->store('course', 'public');
        }
        
        $validatedData['is_featured'] = $request->has('is_featured');
        $validatedData['is_event'] = $request->has('is_event');

        // تحديث الكورس
        $programme->update($validatedData);

        // تحديث المقاعد
        $programme->seat()->update([
            'total_seats' => $validatedData['max_seats'],
            // ملاحظة: منطق available_seats قد يحتاج لتعديل إذا كان هناك طلاب مسجلون
        ]);

        Toastr::success('Programme updated successfully!');
        return redirect()->route('course.course_list', app()->getLocale());
    }
    
    
     public function storeLapAndLessons(Request $request, Course $programme)
    {
        // 1. التحقق من صحة بيانات القسم والدروس
        $validatedData = $request->validate([
            'topic' => 'required|string|max:255',
            'topic_en' => 'nullable|string|max:255',
            'duration_minutes' => 'required|integer|min:0',
                'lessons.*.thumb' => 'nullable|image|max:10000', // <-- تمت الإضافة

            'lessons' => 'required|array|min:1',
            'lessons.*.lecture_title' => 'required|string|max:255',
            'lessons.*.lecture_title_en' => 'nullable|string|max:255',
            'lessons.*.duration_minutes' => 'required|integer|min:0',
            'lessons.*.video' => 'nullable|file|mimes:mp4,mov,avi|max:204800', // 200MB
            'lessons.*.files' => 'nullable|array',
            'lessons.*.files.*' => 'file|max:10240', // 10MB per file
        ]);

        try {
            DB::beginTransaction();

            // 2. إنشاء القسم (Lap)
            $section = $programme->sections()->create([
                'topic' => $validatedData['topic'],
                'topic_en' => $validatedData['topic_en'],
                'duration_minutes' => $validatedData['duration_minutes'],
            ]);

            // 3. المرور على الدروس وإنشاؤها
            
            foreach ($validatedData['lessons'] as $index => $lessonData) {
                // إنشاء الدرس
                    $lessonThumbPath = null;
    if ($request->hasFile("lessons.{$index}.thumb")) {
        $lessonThumbPath = $request->file("lessons.{$index}.thumb")->store("lessons/thumbnails", 'public');
    }
                $lesson = $section->lessons()->create([
                    'course_id' => $programme->id,
                    'lecture_title' => $lessonData['lecture_title'],
                    'lecture_title_en' => $lessonData['lecture_title_en'] ?? null,
                    'duration_minutes' => $lessonData['duration_minutes'],
                            'thumb' => $lessonThumbPath, // <-- هذا هو السطر الذي تم إضافته

                ]);
                                
                // ======== الجزء الذي تم تعديله وإضافته ========

                // 4. رفع وحفظ فيديو الدرس
                if ($request->hasFile("lessons.{$index}.video")) {
                    $videoFile = $request->file("lessons.{$index}.video");
                    $videoPath = $videoFile->store("lessons/{$lesson->id}/videos", 'public');

                    // إنشاء سجل في course_resources للفيديو
                    CourseResource::create([
                        'course_id' => $programme->id,
                        'lesson_id' => $lesson->id,
                        'resourse_type' => 'lesson_video', // تطابق العلاقة في موديل Lesson
                        'path' => $videoPath,
                        'video_source_type' => 'upload', // افترض أنه رفع مباشر
                    ]);
                }
                
                // 5. رفع وحفظ ملفات الموارد
                if ($request->hasFile("lessons.{$index}.files")) {
                    foreach($request->file("lessons.{$index}.files") as $file) {
                        $filePath = $file->store("lessons/{$lesson->id}/resources", 'public');

                        // إنشاء سجل في course_resources لكل ملف
                        CourseResource::create([
                            'course_id' => $programme->id,
                            'lesson_id' => $lesson->id,
                            'resourse_type' => 'lesson_resource', // تطابق العلاقة
                            'path' => $filePath,
                        ]);
                    }
                }
                // ===========================================
            }

            DB::commit();
            Toastr::success('Lap and lessons added successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
             Log::error('Failed to store lap and lessons: ' . $e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString() // اختياري ولكن مفيد جدًا
        ]);
            Toastr::error('An error occurred: ' . $e->getMessage());
        }
        
        return redirect()->back();
    }
    
     public function toggleStatus(Course $programme)
    {
        // 1. تبديل القيمة: إذا كانت 1 (Active)، ستصبح 0 (Paused)، والعكس صحيح.
        $programme->status = !$programme->status;
        $programme->save();

        // 2. إرسال رسالة نجاح
        $newStatus = $programme->status ? 'activated' : 'paused';
        Toastr::success("Programme has been {$newStatus} successfully!");

        // 3. إعادة التوجيه إلى نفس الصفحة
        return redirect()->back();
    }
    
}
