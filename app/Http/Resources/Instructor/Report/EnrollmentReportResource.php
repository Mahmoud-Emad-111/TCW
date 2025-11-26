<?php

namespace App\Http\Resources\Instructor\Report;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentReportResource extends JsonResource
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
            'enrollment_id' => $this->enrollment_id,
            'student_info' => $this->student?->name,
            'instructor' => $this->instructor?->name,
            'amount' => $this->amount,
            'tax' => $this->tax,
        ];
    }
}
