<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PromotionalBannerResource extends JsonResource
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
            'banner_title'=>$this->title,
            'resource_type'=>$this->banner_type,
            'redirect_link'=>$this->redirect_link,
            'banner_image'=>Storage::url($this->cover_image),
            'is_active'=>$this->status,
            'created_at'=>$this->created_at->format('Y-m-d H:i:s'),
            'updated_at'=>$this->updated_at->format('Y-m-d H:i:s'),
            'course'=>$this->whenLoaded('course'),
            'category'=>$this->whenLoaded('category')
        ];
    }
}
