<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        "user_id", "course_id", "section_id", "title", "description", 
        "requirements", "deadline_at", "status"
    ];

    // تحديث casts
    protected $casts = [
        "status" => "bool",
        "requirements" => "array", // تحويل حقل المتطلبات إلى مصفوفة تلقائيًا
        "deadline_at" => "datetime"
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function assignment_resource()
    {
        return $this->hasOne(CourseResource::class)->where('resourse_type', 'assignment_resource');
    }

    public function assignment_solution()
    {
        return $this->hasOne(CourseResource::class)->where('resourse_type', 'assignment_solution');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'assignment_user')->withPivot('submission_file', 'status');
    }
       public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
     public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // علاقة مع تقديم الطالب للواجب
    public function submission()
    {
        // hasOne لأن كل طالب يقدم إجابة واحدة فقط لنفس الواجب
        return $this->hasOne(AssignmentUser::class)->where('user_id', auth()->id());
    }
}
