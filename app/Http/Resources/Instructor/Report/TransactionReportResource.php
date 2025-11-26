<?php

namespace App\Http\Resources\Instructor\Report;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionReportResource extends JsonResource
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
            'transaction_id' => 'trx_id',
            'transaction_date' => $this->created_at->format('F d, Y'),
            'transaction_to' => auth()->user()->name,
            'amount' => $this->amount
        ];
    }
}
