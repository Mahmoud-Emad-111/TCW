<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserReward extends Model
{
    use HasFactory;

    protected $casts = ['reward_data_snapshot' => 'array'];

    protected $fillable = ['user_id', 'reward_id', 'points_spent', 'redeemed_at', 'used_at', 'reward_data_snapshot'];
    
    public function reward()
    {
        return $this->belongsTo(Reward::class);
    }
}