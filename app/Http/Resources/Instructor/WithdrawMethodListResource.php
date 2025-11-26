<?php

namespace App\Http\Resources\Instructor;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WithdrawMethodListResource extends JsonResource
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
            'method_name' => $this->method_title,
            'is_default' => $this->is_default,
            'method_fields' => array_map(fn ($x) => ["input_name" => $x], explode(",", $this->required_fields))
            // 'required_fields' => WithdrawMethodDetailsResource::collection(explode(",", $this->required_fields))
        ];
    }
}
