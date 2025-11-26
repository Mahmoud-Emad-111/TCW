<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReelViewHistory extends Model
{
    use HasFactory;
    
    protected $fillable = ['user_id', 'reel_id'];

    public function reel()
    {
        return $this->belongsTo(Reel::class);
    }
}