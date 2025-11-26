<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class InstructorResource extends JsonResource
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
            'user_id' => $this->user_id,
            'name' => $this->name,
            'logo' => Storage::url($this->logo),
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->whenLoaded('contact_person') ? $this->contact_person->address : '',
            'designation' => 'instructor',
            'social_links' => $this->social_links,
            'students_count' => $this->whenLoaded('students_count') ? $this->whenLoaded('students_count') : 0
        ];
    }
}
