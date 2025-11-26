<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SectionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
                $lang = $request->header('Accept-Language', 'ar');

        return [
            'id' => $this->id,
            'title' => $lang === 'en' && $this->topic_en ? $this->topic_en : $this->topic,
            
            'description' => $lang === 'en' && $this->description_en ? $this->description_en : $this->description,
            'lessons' => LessonResource::collection($this->whenLoaded('lessons')),
            'quizs' => QuizResource::collection($this->whenLoaded('quizs')),
            
        ];
    }
}
