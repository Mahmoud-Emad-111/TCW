<?php

namespace App\Http\Controllers\Api\Student;

use App\Helpers\MyApp;
use App\Models\Course;
use App\Models\Student;
use App\Models\Certificate;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{

  public function index(Request $request)
    {
        $limit = $request->query('limit', 10);
        $user = $request->user();

        // --- 1. جلب قائمة بالكورسات التي اشترك فيها الطالب (مرة واحدة) ---
        $subscribedCourseIds = $user->enrollments()
            ->whereIn('status', ['enrolled', 'completed'])
            ->with('details')
            ->get()
            ->pluck('details.*.course_id')
            ->flatten()
            ->unique(); // <-- اجعلها Collection لتسهيل الاستخدام

        // --- 2. جلب جميع الكورسات من قاعدة البيانات (بدون فلترة) ---
        $allCourses = Course::with([
            'instructor:id,name,email,logo',
            'sections',
            // تحميل تفاصيل التسجيل فقط إذا كان الطالب مشتركًا (للكفاءة)
            'current_enrollment_details' => function($query) use ($user) {
                $query->where('user_id', $user->id);
            }
        ])
        ->withCount('lessons')
        ->latest()
        ->paginate($limit);

        // --- 3. إضافة حالة الاشتراك لكل كورس قبل إرساله إلى الـ Resource ---
        $allCourses->getCollection()->each(function ($course) use ($subscribedCourseIds) {
            // أضف خاصية مؤقتة للكائن
            $course->is_subscribed_for_user = $subscribedCourseIds->contains($course->id);
        });

        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => (int)$limit,
                'offset' => $request->query('offset', 1),
                'total' => $allCourses->total(),
                'last_page' => $allCourses->lastPage(),
                'data' => CourseResource::collection($allCourses)
            ]
        ]);
    }

    public function details($course)
    {
        $course = Course::whereId($course)->whereHas('current_enrollment_details', fn ($query) => $query->where('user_id', auth('sanctum')->id()))->with('sections', fn ($q) => $q->with(['lessons' => fn ($q) => $q->with('lesson_resource', 'video_resource'), 'quizs']))->first();
        return response()->json([
            'status' => 'success',
            'data' => new CourseResource($course)
        ]);
    }

    public function downloadCertificate($course_id)
    {
        if (!$course = Course::whereId($course_id)
            ->whereHas('current_enrollment_details', fn ($query) => $query->where('user_id', auth()->id()))
            ->with([
                'instructor',
                'current_enrollment_details' => fn ($query) => $query->where('user_id', auth()->id()),
                'lessons' => function ($query) {
                    $query->with('students', fn ($q) => $q->where('id', auth()->id()));
                }
            ])
            ->first()) {
            abort(404);
        }
        if (!$this->isHalfCompleted($course)) {
            return response()->json(['errors' => ["key" => "not-completed", "message" => "Please complete lessons first!"]], 400);
        }

        if (!$certificate = Certificate::where("course_id", $course_id)->where('user_id', auth()->id())->first()) {
            $config = MyApp::getConfig('certificate_positions', true);

            $positions = [];

            foreach ($config->config_value as $item) {
                $id = $item['id'];
                unset($item['id']); // Remove the 'id' column from the values
                $positions[$id] = $item;
            }
            $certificate_template_message = MyApp::getConfig('certificate_template_message');
            $user = auth()->user();
            $student = "{$user->first_name} {$user->last_name}";
            $instructor = $course->instructor?->name;
            $date = date('Y-m-d');
            $certificate_template_message->config_value = str_replace(["{student}", "{course}"], [$student, $course->title], $certificate_template_message->config_value);
            $certificate_template_image = MyApp::getConfig('certificate_template_image');
            $certificate = new Certificate();
            $certificate->id = Str::uuid();
            $certificate->user_id = $user->id;
            $certificate->enrollment_id = $course->current_enrollment_details?->enrollment_id;
            $certificate->course_id = $course->id;
            $certificate->file = 'certificate/' . $certificate->id . '.pdf';
            $certificate->save();
            if (!Storage::disk('public')->exists("certificate/")) {
                Storage::disk('public')->makeDirectory("certificate/");
            }
            $pdf = Pdf::loadView('pdf.certificate', ['positions' => $positions, 'certificate_template_image' => $certificate_template_image, 'certificate_template_message' => $certificate_template_message, "student" => $student, "instructor" => $instructor, "date" => $date])
                ->setPaper('a4', 'landscape');
            $pdf->save(storage_path("app/public/certificate/$certificate->id.pdf"));
        }
        if (!Storage::disk('public')->exists($certificate->file)) {
            abort(404);
        }
        $certificate->file = Storage::url($certificate->file);

        return response()->json([
            'status' => 'success',
            'data' => $certificate,
        ]);
    }

    public function getLastViewed()
    {
        $lastViewdData = auth()->user()->studentDetails;
        return response()->json([
            'status' => 'success',
            'data' => $lastViewdData
        ], $lastViewdData ? 200 : 204);
    }

    public function UpdateLastViewed(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'last_viewed_course' => 'required',
            'last_viewed_section' => 'nullable',
            'last_viewed_lesson' => 'nullable',
            'last_viewed_quiz' => 'nullable',
            'last_viewed_assignment' => 'nullable'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 400);
        }
        Student::updateOrInsert(
            ['user_id' => $request->user()->id],
            [
                'last_viewed_course' => $request->last_viewed_course,
                'last_viewed_section' => $request->last_viewed_section,
                'last_viewed_lesson' => $request->last_viewed_lesson,
                'last_viewed_quiz' => $request->last_viewed_quiz,
                'last_viewed_assignment' => $request->last_viewed_assignment
            ]
        );

        return response()->json([
            'status' => 'success'
        ]);
    }

    private function isHalfCompleted($course)
    {
        $lessonCount = count($course->lessons);
        $completedLessonCount = 0;
        foreach ($course->lessons as $lesson) {
            if (isset($lesson->students[0]) && $lesson->students[0]?->pivot?->is_completed == 1) {
                $completedLessonCount += 1;
            }
        }

        return (($completedLessonCount / $lessonCount) * 100) >= 50;
    }
}
