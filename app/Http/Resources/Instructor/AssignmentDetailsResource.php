<?php

namespace App\Http\Resources\Instructor;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class AssignmentDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "name" => $this->name,
            "first_name" => $this->first_name,
            "last_name" => $this->last_name,
            "email" => $this->email,
            "phone" => $this->phone,
            "image" => asset('storage/' . $this->image),
            'submitted_at' => $this->created_at->format('F d, Y'),
            'download_file' => Storage::exists($this->pivot->submission_file) ? Storage::url($this->pivot->submission_file) : '',
            'status' => $this->pivot->status,
        ];
    }
}
