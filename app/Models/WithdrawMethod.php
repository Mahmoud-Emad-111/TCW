<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithdrawMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'is_default',
        'method_title',
        'method_icon',
        'required_fields'
    ];
    protected $casts = [
        'status' => 'boolean',
        'is_default' => 'boolean',
        // 'required_fields' => 'array'
    ];
}
