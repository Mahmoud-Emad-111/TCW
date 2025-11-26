<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PushNotificationResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'receiver_type' => $this->receiver_type,
            'cover_image_url' => $this->image_url, 
            'status' => $this->status,
               // ======== الجزء الجديد: تنسيق التاريخ ========
            'created_at_formatted' => $this->created_at->format('d M, Y h:i A'), // مثال: 08 Oct, 2025 12:00 PM
            'created_ago' => $this->created_at->diffForHumans(), // مثال: "1 hour ago", "2 days ago"
            // ===========================================
        ];
    }
}
