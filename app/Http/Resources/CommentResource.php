<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'body' => $this->body,
            'created_at' => $this->created_at->diffForHumans(),
            'author' => [
                'id' => $this->whenLoaded('user', $this->user->id),
                'name' => $this->whenLoaded('user', $this->user->name),
            ]
        ];
    }
}