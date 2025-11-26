<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseLessonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->lecture_title,

            // استخدم الـ Accessor الجديد 'url' من موديل CourseResource
            'lesson_resource_url' => optional($this->lesson_resource)->url,
            
            // يمكنك إضافة نفس المنطق لـ video_resource إذا كان لديك موديل له
            'video_resource_url' => optional($this->video_resource)->url, 
        ];
    }
}