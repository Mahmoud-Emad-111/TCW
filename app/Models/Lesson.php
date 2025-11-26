<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;
    
 protected $fillable = [
        'course_id', // <-- مهم
        'section_id', // <-- مهم
        'lecture_title',
        'lecture_title_en',
        'lecture_description',
        'lecture_description_en',
        'duration_minutes',
                'thumb', // <-- تمت الإضافة

    ];

    protected $appends = ['thumb_url'];

    public function getThumbUrlAttribute()
       {
        // إذا كان هناك صورة للدرس
        if ($this->thumb) {
            return url('storage/app/public/' . $this->thumb);
        }
        
        // إذا لم يكن هناك صورة، يمكنك إرجاع صورة الكورس كبديل
        // أو صورة placeholder عامة
        return $this->course->thumb_url ?? asset('assets/img/placeholder.jpg');
    }
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function lesson_resource()
    {
        return $this->hasOne(CourseResource::class)->where('resourse_type', 'lesson_resource');
    }

    public function video_resource()
    {
        return $this->hasOne(CourseResource::class)->where('resourse_type', 'lesson_video');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'lesson_user')->withPivot('is_completed');
    }
}
