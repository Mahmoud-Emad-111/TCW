<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Reel extends Model
{
    use HasFactory;

   protected $fillable = [
        'user_id',
        'video_path',
        'thumbnail_path',
        'caption',
        'is_active',
        'views_count',
        'likes_count',
        'comments_count',
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = ['video_url', 'thumbnail_url'];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(ReelComment::class)->latest();
    }

    public function likes()
    {
        return $this->hasMany(ReelLike::class);
    }
    
    // Accessor to get full video URL
     public function getVideoUrlAttribute()
    {
        if ($this->video_path) {
            // بناء الرابط الكامل يدويًا ليشمل 'storage/app/public'
            return url('storage/app/public/' . $this->video_path);
        }
        return null;
    }

    // <<<< تأكد من وجود هذا الجزء بالكامل >>>>
    // Accessor to get full thumbnail URL
   public function getThumbnailUrlAttribute()
    {
        if ($this->thumbnail_path) {
            return url('storage/app/public/' . $this->thumbnail_path);
        }
        return null;
    }
}