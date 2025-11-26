<?php

namespace App\Http\Controllers\Api;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    // ... في Api/CourseController.php

           public function index(Request $request)
    {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);
        $search = $request->input('search');
    $lang = $request->header('Accept-Language', 'ar');

        $subscribedCourseIds = [];
        $wishlistedCourseIds = []; // <-- متغير جديد
        if (auth('sanctum')->check()) { // التحقق من وجود مستخدم مسجل
            $user = auth('sanctum')->user();
            // جلب IDs الكورسات التي اشترك فيها المستخدم مرة واحدة فقط
            $subscribedCourseIds = $user->enrollments()
                ->with('details')
                ->get()
                ->pluck('details.*.course_id')
                ->flatten()
                ->unique()
                ->toArray();
            $wishlistedCourseIds = $user->wishlistItems()->pluck('course_id')->toArray();
        }

  $data = Course::with([
            // ======== التعديل هنا ========
            // تحميل الحقول اللازمة لـ Accessor الخاص بالصورة
            'instructor:id,name,email,logo', 
            // ============================
            'seat',
            'sections',
            'discount' // تأكد من تحميل الخصم أيضًا
        ])
 ->when($search, function ($query, $search) use ($lang) { // <-- تمرير اللغة للبحث
        return $query->where(function ($q) use ($search, $lang) {
            // البحث في الحقل الأصلي والمترجم
            $q->where('title', 'like', '%' . $search . '%')
              ->orWhere('title_en', 'like', '%' . $search . '%') // <-- بحث في الترجمة
              ->orWhere('sub_title', 'like', '%' . $search . '%')
              ->orWhere('sub_title_en', 'like', '%' . $search . '%'); // <-- بحث في الترجمة

            $q->orWhereHas('instructor', fn ($iq) => $iq->where('name', 'like', '%' . $search . '%'));
            
            // البحث في الأقسام والدروس مع الترجمة
            $q->orWhereHas('sections', function ($sq) use ($search, $lang) {
                $sq->where('topic', 'like', '%' . $search . '%')->orWhere('topic_en', 'like', '%' . $search . '%');
            });
            $q->orWhereHas('lessons', function ($lq) use ($search, $lang) {
                $lq->where('lecture_title', 'like', '%' . $search . '%')->orWhere('lecture_title_en', 'like', '%' . $search . '%');
            });
        });
    })
    ->when($request->latest && $request->latest == 1, fn($q) => $q->latest())
            ->when($request->instructor_id, fn($q) => $q->where('instructor_id', $request->instructor_id))
            ->when($request->category_id, fn($q) => $q->where('category_id', $request->category_id))
            ->when($request->sub_category_id, fn($q) => $q->where('sub_category_id', $request->sub_category_id))
            ->when($request->featured && $request->featured == 1, fn($q) => $q->where('is_featured', 1))
            // أضفنا WithCount لجلب عدد الأقسام بكفاءة
            ->withCount(['lessons', 'enrollment_details', 'sections'])
            ->paginate($limit, ['*'], '', $offset);

        // تعديل البيانات قبل إرسالها
           $data->getCollection()->transform(function ($course) use ($subscribedCourseIds, $wishlistedCourseIds, $lang) { // <-- تمرير اللغة
        $totalDuration = $course->sections->sum('duration_minutes');


            return [
                'id' => $course->id,
                 'title' => $lang === 'en' && $course->title_en ? $course->title_en : $course->title,
            'sub_title' => $lang === 'en' && $course->sub_title_en ? $course->sub_title_en : $course->sub_title,
            
                'thumb_url' => $course->thumb_url,
                'price' => $course->price,

                // ======== التعديل هنا ========
                // إنشاء كائن للمدرب بدلاً من مجرد الاسم
                'instructor' => [
                    'id' => optional($course->instructor)->id,
                    'name' => optional($course->instructor)->name ?? 'N/A',
                    'image_url' => optional($course->instructor)->image_url, // <-- سيتم استدعاء الـ Accessor تلقائيًا
                ],
                // ============================

                'sections_count' => $course->sections_count,
                'total_duration_minutes' => $totalDuration,
                'available_seats' => optional($course->seat)->available_seats ?? 0,
                'lessons_count' => $course->lessons_count,
                'enrolled_students' => $course->enrollment_details_count,
                'is_featured' => (bool)$course->is_featured,
                
                // تعديل بسيط لعرض الخصم بشكل أفضل
                'discount' => $course->discount ? [
                    'type' => $course->discount->discount_type,
                    'amount' => $course->discount->amount
                ] : null,

                'is_subscribed' => in_array($course->id, $subscribedCourseIds),
                'is_wishlisted' => in_array($course->id, $wishlistedCourseIds),
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => (int)$limit,
                'offset' => (int)$offset,
                'total' => $data->total(),
                'last_page' => $data->lastPage(),
                'data' => $data->items()
            ]
        ]);
    }

      public function details(Request $request, Course $course)
    {
            $lang = $request->header('Accept-Language', 'ar');

         $lessonSearch = $request->input('search_lesson');
        // 1. تحميل جميع العلاقات المطلوبة في استعلام واحد (Eager Loading)
        $course->load([
            'instructor:id,name',
            'seat',
            
            'sections' => function ($query) {
                // تحميل مدة كل قسم
                $query->select('id', 'course_id', 'topic', 'description', 'duration_minutes');
            },
            'sections.lessons' => function ($query) {
                // تحميل الدروس مع علاقاتها
                $query->select('id', 'course_id', 'section_id', 'lecture_title');
            },
            'sections.lessons.video_resource',
            'intro'
        ]);

        // 2. التحقق مما إذا كان المستخدم الحالي مشتركًا
        $isSubscribed = false;
        if (auth('sanctum')->check()) {
            // استخدام دالة exists() لتحسين الأداء
            $isSubscribed = auth('sanctum')->user()
                                ->enrollments()
                                ->whereHas('details', fn($q) => $q->where('course_id', $course->id))
                                ->exists();
        }

        // 3. معالجة البيانات وإعداد الرد النهائي
        $data = [
            'id' => $course->id,
        'title' => $lang === 'en' && $course->title_en ? $course->title_en : $course->title,
        'sub_title' => $lang === 'en' && $course->sub_title_en ? $course->sub_title_en : $course->sub_title,
        'description' => $lang === 'en' && $course->description_en ? $course->description_en : $course->description,
        'requirements' => $lang === 'en' && $course->requirements_en ? $course->requirements_en : $course->requirements,
 'learning_topics' => $course->when($course->learning_topic, function () use ($course, $lang) {
            $topic = $lang === 'en' && $course->learning_topic_en ? $course->learning_topic_en : $course->learning_topic;
            return explode(",", $topic);
        }),
        'price' => $course->price,
                'thumb_url' => $course->thumb_url,
            'instructor' => $course->instructor,
            'is_subscribed' => $isSubscribed, // <-- تمت الإضافة هنا
            'available_seats' => $course->seat->available_seats ?? 0,
            'sections_count' => $course->sections->count(),
            'total_duration_minutes' => $course->sections->sum('duration_minutes'),
            'intro_video' => [
                'url' => optional($course->intro)->path ? url('storage/app/public/' . $course->intro->path) : null,
                'source_type' => optional($course->intro)->video_source_type,
                'link_path' => optional($course->intro)->video_link_path,
            ],
            // معالجة الأقسام والدروس
            'sections' => $course->sections->map(function ($section) use ($lang) {
                return [
                    'id' => $section->id,
                'topic' => $lang === 'en' && $section->topic_en ? $section->topic_en : $section->topic,
                'description' => $lang === 'en' && $section->description_en ? $section->description_en : $section->description,
                    'duration_minutes' => $section->duration_minutes,
'lessons' => $section->lessons->map(function ($lesson, $key) use ($lang) {
                        // تعديل بسيط هنا أيضًا لتوحيد الطريقة
                        $videoUrl = optional($lesson->video_resource)->path 
                                    ? url('storage/app/public/' . $lesson->video_resource->path) 
                                    : null;

                        if ($key === 0) { // معاينة الدرس الأول
                            return [
                                'id' => $lesson->id,
                                'title' => $lesson->lecture_title,
                                'video' => [
                                    'url' => $videoUrl,
                                    'source_type' => optional($lesson->video_resource)->video_source_type,
                                    'link_path' => optional($lesson->video_resource)->video_link_path,
                                ]
                            ];
                        }
                        // باقي الدروس تظهر بدون رابط الفيديو (كمعاينة)
                        return [
                            'id' => $lesson->id,
                        'title' => $lang === 'en' && $lesson->lecture_title_en ? $lesson->lecture_title_en : $lesson->lecture_title,
                            'video' => null
                        ];
                    })
                ];
            }),
            'more_courses' => CourseResource::collection(
                Course::with('instructor:id,name')
                    ->where('instructor_id', $course->instructor_id)
                    ->where('id', '!=', $course->id) // استبعاد الكورس الحالي
                    ->limit(5)
                    ->get()
            ),
        ];

        return response()->json([
            'status' => 'success',
                    'message' => 'Simple details function is working.',

            'data' => $data
        ]);
    }
}
