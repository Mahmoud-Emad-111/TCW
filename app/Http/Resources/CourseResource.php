<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CourseResource extends JsonResource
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
            'thumb_url' => $this->thumb_url, 
              'title' => $lang === 'en' && $this->title_en ? $this->title_en : $this->title,
            'sub_title' => $lang === 'en' && $this->sub_title_en ? $this->sub_title_en : $this->sub_title,
            
             'learning_topic' => $this->when($this->learning_topic, function () use ($lang) {
                $topic = $lang === 'en' && $this->learning_topic_en ? $this->learning_topic_en : $this->learning_topic;
                return explode(",", $topic);
            }),
            'requirements' => $lang === 'en' && $this->requirements_en ? $this->requirements_en : $this->requirements,
      'description' => $lang === 'en' && $this->description_en ? $this->description_en : $this->description,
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
            'sections' => SectionResource::collection($this->whenLoaded('sections')),
            'is_subscribed' => $this->when(isset($this->is_subscribed_for_user), (int) $this->is_subscribed_for_user, 0),
        ];
    }
}
