<?php

namespace App\Http\Resources\Instructor\Report;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EarningReportResource extends JsonResource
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
            'enrollment_amount' => $this->amount,
            'normal_discount' => $this->enrollment->promotional_discount,
            'coupon_discount' => $this->enrollment->coupon_discount,
            'total' => $this->enrollment->amount,

        ];
    }
}
