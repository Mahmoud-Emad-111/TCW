<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopProductReview extends Model
{
    use HasFactory;

    protected $table = 'shop_product_reviews';

    protected $fillable = [
        'shop_product_id',
        'user_name',
        'user_email',
        'rating',
        'review',
        'is_approved',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'rating' => 'integer',
        'created_at' => 'datetime',
    ];

    /**
     * Relationship to the product it belongs to.
     */
    public function product()
    {
        return $this->belongsTo(ShopProduct::class, 'shop_product_id');
    }
}