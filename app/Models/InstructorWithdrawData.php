<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstructorWithdrawData extends Model
{
    use HasFactory;

    protected $casts = [
        'withdraw_method_id' => 'int',
        'data' => 'array'
    ];

    protected $fillable = [
        'user_id',
        'withdraw_method_id',
        'data'
    ];
}
