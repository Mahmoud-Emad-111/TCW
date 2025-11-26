<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "content" => $this->content,
            "sender_id" => $this->sender_id,
            "receiver_id" => $this->receiver_id,
            "conversation_id" => $this->conversation_id,
            "created_at" => $this->created_at ? date('Y-m-d H:i', strtotime($this->created_at)) : null,
            "is_received" => (auth()->id() == $this->receiver_id)
        ];
    }
}
