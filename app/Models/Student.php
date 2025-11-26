<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $casts = [
        'last_viewed_course' => 'int',
        'last_viewed_section' => 'int',
        'last_viewed_lesson' => 'int',
        'last_viewed_quiz' => 'int',
        'last_viewed_assignment' => 'int',
    ];

    public function enrollment_details()
    {
        return $this->hasMany(EnrollmentDetails::class, 'user_id', 'user_id');
    }
}
