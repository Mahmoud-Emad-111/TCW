<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'quiz_user')->withPivot('marks', 'total_marks');
    }
    public function lesson()
{
    return $this->belongsTo(Lesson::class);
}
}
