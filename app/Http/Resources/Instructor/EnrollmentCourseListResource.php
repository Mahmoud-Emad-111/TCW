<?php

namespace App\Http\Resources\Instructor;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentCourseListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'course_title' => $this->course?->title,
            'amount' => $this->course?->price,
            'status' => $this->course?->price,
            'date' => $this->created_at?->format('F d, Y')
        ];
    }
}
