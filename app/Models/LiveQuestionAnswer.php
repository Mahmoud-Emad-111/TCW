<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiveQuestionAnswer extends Model
{
    use HasFactory;
   protected $fillable = ['live_question_id', 'user_id', 'answer_text'];
public function user() { return $this->belongsTo(User::class); }
}