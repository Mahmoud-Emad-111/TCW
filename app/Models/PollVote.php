<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PollVote extends Model
{
    use HasFactory;
    
    // احتفظ بهذا السطر فقط
    protected $fillable = ['poll_option_id', 'user_id', 'poll_question_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}