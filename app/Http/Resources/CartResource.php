<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $original_price = $this->whenLoaded('course') ? $this->course->price : 0;
        return [
            'id' => $this->id,
            'course_id' => $this->course_id,
            'category_id' => $this->whenLoaded('course') ? $this->course->category_id : null,
            'sub_category_id' => $this->whenLoaded('course') ? $this->course->sub_category_id : null,
            'course_cost' => $original_price,
            'quantity' => 1,
            "coupon_code" => $this->coupon_code,
            "coupon_discount" => $this->coupon_discount ?? 0,
            "other_discount" => $this->other_discount ?? 0,
            'tax' => $this->tax,
            'total_cost' => $this->amount,
            'course' => new CourseResource($this->whenLoaded('course'))
        ];
    }
}
