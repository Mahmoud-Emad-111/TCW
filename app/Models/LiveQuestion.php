<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiveQuestion extends Model
{
    use HasFactory;
    protected $fillable = ['meeting_id', 'question_text', 'is_open'];
    public function answers() { return $this->hasMany(LiveQuestionAnswer::class); 
}
    public function meeting()
    {
        // 'meeting_id' هو المفتاح الأجنبي في جدول 'live_questions'
        return $this->belongsTo(Meeting::class);
    }

}