<?php

namespace App\Http\Resources\Instructor\Course;

use App\Http\Resources\SectionResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CourseListResource extends JsonResource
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
            'thumb' => $this->thumb ? Storage::url($this->thumb) : null,
            'title' => $this->title,
            'sub_title' => $this->sub_title,
            'learning_topic' => $this->learning_topic,
            'requirements' => $this->requirements,
            'description' => $this->description,
            'totalLessons' => $this->whenCounted('lessons'),
            'totalEnrolls' => $this->whenCounted('enrollment_details'),
            'completedLessons' => 0,
            'completedPercentage' => $this->whenLoaded('current_enrollment_details') ? $this->current_enrollment_details?->complition_status : 0,
            'isFree' => (int) ($this->price == 0),
            'totalRating' => $this->totalRating,
            'price' => $this->price,
            'isDiscounted' => (int) isset($this->discount),
            'discountType' => $this->whenLoaded('discount')?->discount_type,
            'discountedPrice' => $this->whenLoaded('discount')?->amount,
        ];
    }
}
