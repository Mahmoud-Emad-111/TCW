<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseResource extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'lesson_id', // <-- مهم جدًا
        'resourse_type',
        'path', // <-- مهم جدًا
        'video_source_type',
        'video_link_path',
    ];

    // أضف 'url' إلى مصفوفة appends
    protected $appends = ['url'];

    /**
     * Accessor لإنشاء الرابط الكامل للملف.
     */
    public function getUrlAttribute()
    {
        // تحقق من وجود مسار للملف في قاعدة البيانات
        if ($this->path) {
            // بناء الرابط الكامل يدويًا
            return url('storage/app/public/' . $this->path);
        }

        return null; // أو رابط صورة افتراضية
    }
    
    // يمكنك حذف is_video إذا لم تكن تستخدمها
    // public function getIsVideoAttribute(){ ... }
}