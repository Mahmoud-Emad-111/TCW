<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'role',
        'image',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];
    
    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['image_url'];


    /**
     * Get the full public URL for the team member's image.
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
        return asset('public/assets/img/team-placeholder.jpg');
    }
}