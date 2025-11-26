<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatBotQuestion extends Model
{
    use HasFactory;

    /**
     * الحقول المسموح بإدخالها بشكل جماعي.
     * @var array
     */
    protected $fillable = [
        'question',
        'answer',
        'is_active',
    ];

    /**
     * تحويل أنواع البيانات للحقول.
     * @var array
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];
}