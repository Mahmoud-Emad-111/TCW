<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\MorphMany; // تأكد من وجود هذا السطر

class Comment_Meeting extends Model
{
    use HasFactory;

    protected $table = 'comments'; // <--- هذا هو السطر الأهم

    protected $fillable = ['user_id', 'body']; // 'commentable' لا يوضع هنا

    // علاقة الـ Polymorphic
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }
    // العلاقة لجلب المستخدم الذي كتب التعليق
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}