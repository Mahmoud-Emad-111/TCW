<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'news';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'category',
        'image',
        'excerpt',
        'content',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['image_url'];

    // =======================================================
    // ==================  هذا هو الجزء المطلوب  ==================
    // =======================================================
    /**
     * Get the full URL for the news item's image.
     *
     * @return string
     */
    public function getImageUrlAttribute()
    {
        // Check if the 'image' attribute has a value
        if ($this->image) {
            // Build the full public URL using the asset helper
            // This assumes your symbolic link (public/storage -> storage/app/public) is set up.
            return asset('public/storage/' . $this->image);
        }

        // If no image is set, return a default placeholder image
        return asset('public/assets/img/placeholder.png');
    }
}