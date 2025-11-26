<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'section_id' => $this->section_id,
            'title' => $this->quiz_title,
            'description' => $this->quiz_description,
            'questions' => QuizQuestionResource::collection($this->whenLoaded('questions')),
            'students' => $this->whenLoaded('students'),
            'marks' => $this->whenLoaded('students') && count($this->students) > 0 ? $this->students[0]->pivot->marks : 0,
            'course' => $this->whenLoaded('course')
        ];
    }
}
