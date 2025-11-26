<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model {
    use HasFactory;
    protected $table = 'pricing_plans';
    protected $fillable = [
        'name', 'price', 'period', 'features', 'is_featured', 'is_active', 'ordering'
    ];
    protected $casts = [
        'features' => 'array', // Automatically cast the JSON string to an array
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'float',
    ];
}