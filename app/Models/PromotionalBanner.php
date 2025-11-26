<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromotionalBanner extends Model
{
    use HasFactory;

    protected $casts = [
        'status'=>'int',
        'created_at'=>'datetime'
    ];

    public function course(){
        return $this->belongsTo(Course::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }
}
