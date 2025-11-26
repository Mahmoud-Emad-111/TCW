<?php

namespace App\Http\Resources\Instructor;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'student_name' => $this->student?->name,
            'student_email' => $this->student?->email,
            'student_phone' => $this->student?->phone,
            'student_image' => asset('storage/' . $this->student?->image),
            'course_list' => EnrollmentCourseListResource::collection($this->details()->with(['course'])->get()),
            'sub_total' => $this->amount + $this->coupon_discount + $this->promotional_discount - $this->tax - $this->other_charges,
            'discount' => $this->coupon_discount + $this->promotional_discount,
            'other_charges' => $this->other_charges,
            'tax' => $this->tax,
            'total' => $this->amount,
        ];
    }
}
