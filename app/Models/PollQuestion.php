<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PollQuestion extends Model
{
    use HasFactory;
   protected $fillable = ['meeting_id', 'question_text', 'type', 'is_open'];
public function options() { return $this->hasMany(PollOption::class); }
public function votes() { return $this->hasMany(PollVote::class); }
}