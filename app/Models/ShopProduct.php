<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopProduct extends Model
{
    use HasFactory;

    protected $table = 'shop_products';

    protected $fillable = [
        'name', 'slug', 'image', 'description', 'price', 'old_price',
        'sku', 'category', 'tags', 'is_new', 'is_active',    'discounted_price','type', 

    ];

    protected $casts = [
        'is_new' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'float',
        'old_price' => 'float',
    ];

    protected $appends = ['image_url', 'rating_avg', 'review_count'];

    /**
     * Get the route key for the model.
     * Allows using the slug in URLs instead of the ID for SEO.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Relationship to product reviews.
     */
    public function reviews()
    {
        return $this->hasMany(ShopProductReview::class);
    }

    /**
     * Accessor for the full public URL for the product's image.
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('public/storage/' . $this->image);
        }
        return asset('public/assets/img/placeholder.jpg');
    }

    /**
     * Accessor for the average rating from approved reviews.
     */
    public function getRatingAvgAttribute()
    {
        return round($this->reviews()->where('is_approved', true)->avg('rating'), 1);
    }

    /**
     * Accessor for the total count of approved reviews.
     */
    public function getReviewCountAttribute()
    {
        return $this->reviews()->where('is_approved', true)->count();
    }
}