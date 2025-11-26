<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course; // سنستخدم موديل Course لأنه هو نفسه الحدث
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * عرض قائمة جميع الأحداث (الكورسات التي تم تفعيل is_event لها)
     * هذا الـ Endpoint عام ومتاح للجميع.
     */
    public function index(Request $request)
    {
        $events = Course::where('is_event', true)
            ->where('status', 1) // اعرض فقط الكورسات النشطة
            ->with('instructor:id,name')
            ->select('id', 'title', 'sub_title', 'thumb', 'instructor_id') // جلب بيانات أساسية فقط
            ->latest()
            ->paginate($request->query('limit', 10));

        // تحويل مسار الصورة إلى رابط كامل
        $events->getCollection()->transform(function ($event) {
            $event->thumb_url = $event->thumb ? Storage::url($event->thumb) : null;
            unset($event->thumb); // إزالة الحقل الأصلي
            return $event;
        });

        return response()->json($events);
    }

    /**
     * عرض تفاصيل حدث معين (كورس)
     * الرد يختلف بناءً على حالة اشتراك المستخدم.
     */
    public function details(Request $request, Course $event)
    {
        // التأكد من أن الكورس المطلوب هو بالفعل حدث
        if (!$event->is_event || !$event->status) {
            return response()->json(['message' => 'Event not found.'], 404);
        }

        // 1. التحقق مما إذا كان المستخدم مشتركًا في هذا الكورس
        $isSubscribed = false;
        if (auth('sanctum')->check()) {
            $isSubscribed = auth('sanctum')->user()
                ->enrollments()
                ->whereHas('details', fn($q) => $q->where('course_id', $event->id))
                ->exists();
        }

        // 2. تحميل العلاقات المطلوبة
        $event->load('instructor:id,name', 'sections.lessons.video_resource');

        // 3. بناء الرد
        $responseData = [
            'id' => $event->id,
            'title' => $event->title,
            'description' => $event->description,
            'instructor' => $event->instructor,
            'is_subscribed' => $isSubscribed,
            'sections' => $event->sections->map(function ($section) use ($isSubscribed) {
                return [
                    'id' => $section->id,
                    'topic' => $section->topic,
                    'duration_minutes' => $section->duration_minutes,
                    'lessons' => $section->lessons->map(function ($lesson) use ($isSubscribed) {
                        
                        // هنا المنطق الرئيسي:
                        // إذا كان المستخدم مشتركًا، نعرض له الفيديو.
                        // إذا لم يكن مشتركًا، لا نعرض الفيديو (null).
                        $videoData = null;
                        if ($isSubscribed && $lesson->video_resource) {
                            $videoData = [
                                'url' => Storage::url($lesson->video_resource->path),
                                'source_type' => $lesson->video_resource->video_source_type,
                                'link_path' => $lesson->video_resource->video_link_path,
                            ];
                        }

                        return [
                            'id' => $lesson->id,
                            'title' => $lesson->lecture_title,
                            'video' => $videoData,
                        ];
                    })
                ];
            })
        ];

        return response()->json(['data' => $responseData]);
    }
}