<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;
    // ... in Section.php
  protected $fillable = [
        'topic',
        'topic_en',
        'description',
        'description_en',
        'duration_minutes',
        'course_id', // <-- مهم جدًا
    ];

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function quizs()
    {
        return $this->hasMany(Quiz::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }
}
