<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CommentResource;

class MeetingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
                $lang = $request->header('Accept-Language', 'ar');

        return [
            'id' => $this->id,
            'title' => $lang === 'en' && $this->title_en ? $this->title_en : $this->title,
                        'description' => $lang === 'en' && $this->description_en ? $this->description_en : $this->description,

            'meeting_link' => $this->meeting_link,
                        'lab_number' => $this->lab_number, // <-- هذا هو السطر الذي تمت إضافته

            'thumb_url' => $this->thumb_url, // <-- استخدام الـ Accessor
            'scheduled_at' => $this->scheduled_at->format('Y-m-d H:i'),
            'status' => $this->status,
                        'is_subscribed' => $this->when(isset($this->is_subscribed), (bool)$this->is_subscribed, false),
            'instructor' => [
                'id' => $this->whenLoaded('creator', $this->creator->id),
                'name' => $this->whenLoaded('creator', $this->creator->name),
                'image_url' => $this->whenLoaded('creator', optional($this->creator)->image_url), // <-- صورة المدرب
            ],
            'course' => [
                'id' => $this->whenLoaded('course', $this->course->id),
                'title' => $this->whenLoaded('course', $this->course->title),
                // إظهار التقدم فقط في صفحة التفاصيل (show)
                'student_progress_percentage' => $this->when(isset($this->course_progress_percentage), $this->course_progress_percentage),
            ],
            // إظهار عدد الطلاب والتعليقات فقط في صفحة التفاصيل (show)
            'enrolled_students_count' => $this->when(isset($this->enrolled_students_count), $this->enrolled_students_count),
            
            // ======== الجزء الجديد ========
    'live_questions' => $this->whenLoaded('liveQuestions', function () {
        return $this->liveQuestions->map(function ($q) {
            return [
                'id' => $q->id,
                'question_text' => $q->question_text,
                'is_open' => $q->is_open,
                // يمكنك إظهار الإجابات هنا إذا أردت
            ];
        });
    }),
    'poll_questions' => $this->whenLoaded('pollQuestions', function () {
        return $this->pollQuestions->map(function ($p) {
            return [
                'id' => $p->id,
                'question_text' => $p->question_text,
                'is_open' => $p->is_open,
                'options' => $p->options->map(function ($o) {
                    return [
                        'id' => $o->id,
                        'option_text' => $o->option_text,
                        'votes_count' => $o->votes_count,
                        'is_voted_by_user' => $o->is_voted_by_user,
                        // يمكنك إظهار صور المصوتين هنا إذا أردت
                        'voters' => $o->votes->map(fn($vote) => ['image_url' => $vote->user->image_url])->take(3)
                    ];
                })
            ];
        });
    }),
    // ============================
    
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
        ];
    }
}