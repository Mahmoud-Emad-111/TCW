<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
                $lang = $request->header('Accept-Language', 'ar');

        // بناء الروابط يدويًا
        $lessonResourceUrl = $this->lesson_resource && $this->lesson_resource->path 
                             ? url('storage/app/public/' . $this->lesson_resource->path) 
                             : null;
                             
        $videoResourceUrl = $this->video_resource && $this->video_resource->path 
                            ? url('storage/app/public/' . $this->video_resource->path) 
                            : null;

        return [
            'id' => $this->id,
         'title' => $lang === 'en' && $this->lecture_title_en ? $this->lecture_title_en : $this->lecture_title,
            'description' => $lang === 'en' && $this->lecture_description_en ? $this->lecture_description_en : $this->lecture_description,
            'lesson_resource_url' => $lessonResourceUrl,
            'video_resource_url' => $videoResourceUrl,
            'students' => $this->whenLoaded('students'),
            'is_completed' => $this->whenLoaded('students') && $this->students->count() > 0 ? $this->students[0]->pivot->is_completed : false,
            'course' => $this->whenLoaded('course'),
            
            // هذا الحقل يدمج بين الروابط الخارجية (مثل يوتيوب) والروابط الداخلية
            'video_path' => $this->video_resource ? ($this->video_resource->video_link_path ?? $videoResourceUrl) : null,
            'video_source_type' => $this->video_resource ? $this->video_resource->video_source_type : null,
        ];
    }
}