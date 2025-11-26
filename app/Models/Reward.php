<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Reward extends Model
{
    use HasFactory;
    
    protected $casts = ['data' => 'array'];
    
    protected $fillable = ['title', 'description', 'image', 'points_cost', 'type', 'data', 'is_active'];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        return $this->image ? Storage::url($this->image) : null;
    }
}