<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'parent_id'=>$this->parent_id,
            'name'=>$this->category_name,
            'image'=>Storage::url($this->thumb),
            'position'=>$this->position,
            'description'=>$this->description,
            'is_active'=>$this->status,
            'created_at'=>$this->created_at->format('Y-m-d H:i:s'),
            'updated_at'=>$this->updated_at->format('Y-m-d H:i:s'),
            'course'=>$this->whenLoaded('course'),
            'course_count'=>$this->position == 1 ? $this->courses_count : $this->course_list_count
        ];
    }
}
