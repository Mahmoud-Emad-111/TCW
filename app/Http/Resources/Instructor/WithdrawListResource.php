<?php

namespace App\Http\Resources\Instructor;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WithdrawListResource extends JsonResource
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
            'requested_at' => $this->created_at->format('F d, Y'),
            'requested_amount' => $this->amount,
            'withdraw_method' => $this->withdraw_method?->method_title,
            'withdraw_info' =>  $this->data,
            'status' => $this->id,
        ];
    }
}
