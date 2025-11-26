<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnrollmentTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        "enrollment_id", "instructor_id", "user_id", "enrollment_details_id", "course_id", "admin_expense", "instructor_expense", "admin_commission", "instructor_commission", "vat_tax", "amount", // <-- تمت إضافته
        "status" 
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }
}
