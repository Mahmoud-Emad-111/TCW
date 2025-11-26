<?php

namespace App\Http\Resources\Instructor\Report;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DiscountReportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    //    $q->where('promotional_discount' > 0)
    //         ->orWhere('coupon_discount' > 0);
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'enrollment_id' => $this->enrollment_id,
            'discount' => $this->enrollment?->promotional_discount,
            'coupon_discount' => $this->enrollment?->coupon_discount,
            'total_expenses' => $this->enrollment?->promotional_discount + $this->enrollment?->coupon_discount,
        ];
    }
}
