<?php

namespace App\Http\Resources\Instructor;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "first_name" => $this->first_name,
            "last_name" => $this->last_name,
            "email" => $this->email,
            "phone" => $this->phone,
            "image" => asset('storage/' . $this->image),
            "email_verified_at" => $this->email_verified_at,
            "address" => $this->address,
            "type" => $this->type,
            "status" => $this->status,
            "created_at" => $this->created_at->format('F d, Y'),
        ];
    }
}
