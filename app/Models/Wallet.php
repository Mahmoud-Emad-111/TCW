<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'balance', 'total_withdrawn', 'pending_withdraw'];

    protected $casts = [
        'user_id' => 'int',
        'balance' => 'float',
        'total_withdrawn' => 'float',
        'pending_withdraw' => 'float'
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
