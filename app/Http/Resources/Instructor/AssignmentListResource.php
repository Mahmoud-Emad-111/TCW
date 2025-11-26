<?php

namespace App\Http\Resources\Instructor;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssignmentListResource extends JsonResource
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
            'assignment_title' => $this->assignment_title,
            'course_info' => $this->course->title,
            'total_submission' => $this->students_count,
            'created_at' => $this->created_at->format('F d, Y'),
            'status' => $this->status
        ];
    }
}
