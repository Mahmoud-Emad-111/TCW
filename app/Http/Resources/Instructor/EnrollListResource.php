<?php

namespace App\Http\Resources\Instructor;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->enrollment_id,
            'student_name' => $this->student?->name,
            'amount' => $this->amount,
            'status' => $this->status,
            'date' => $this->created_at?->format('F d, Y'),

        ];
    }
}
