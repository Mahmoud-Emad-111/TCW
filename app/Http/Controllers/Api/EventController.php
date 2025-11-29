<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Course::where('is_event', true)
            ->where('status', 1) // اعرض فقط الكورسات النشطة
            ->with('instructor:id,name')
            ->select('id', 'title', 'sub_title', 'thumb', 'instructor_id') // جلب بيانات أساسية فقط
            ->latest()
            ->paginate($request->query('limit', 10));

        $events->getCollection()->transform(function ($event) {
            $event->thumb_url = $event->thumb ? Storage::url($event->thumb) : null;
            unset($event->thumb); // إزالة الحقل الأصلي
            return $event;
        });

        return response()->json($events);
    }

    public function details(Request $request, Course $event)
    {
        if (!$event->is_event || !$event->status) {
            return response()->json(['message' => 'Event not found.'], 404);
        }

        $isSubscribed = false;
        if (auth('sanctum')->check()) {
            $isSubscribed = auth('sanctum')->user()
                ->enrollments()
                ->whereHas('details', fn($q) => $q->where('course_id', $event->id))
                ->exists();
        }

        $event->load('instructor:id,name', 'sections.lessons.video_resource');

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