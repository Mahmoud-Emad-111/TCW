<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage; // <-- أضف هذا السطر
use Illuminate\Support\Facades\DB; // <-- أضف هذا السطر

class Instructor extends Model
{
    use HasFactory;

   protected $fillable = [
        'name',
        'email',
        'phone',
        'user_id',
        'logo', // Assuming you have a 'logo' column for the instructor's image
        'social_links', // Assuming you have this column
        'designation', // Assuming you have this column
    ];

    protected $casts = [
        'created_at' => 'date',
        'social_links' => 'array'
    ];
    
        protected $appends = ['image_url'];
public function getImageUrlAttribute()
{
    // إذا كان لديه لوجو، قم ببناء الرابط الصحيح
    if ($this->logo) {
        return url('storage/app/public/' . $this->logo);
    }

    // إذا لم يكن لديه لوجو، أرجع رابط Gravatar الافتراضي
    return 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($this->email ?? ''))) . '?d=mp';
}
    public function contact_person()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'instructor_id', 'id');
    }

    public function enrollment_details()
    {
        return $this->hasMany(EnrollmentDetails::class, 'instructor_id', 'id');
    }


    public function reviews()
    {
        return $this->hasMany(Review::class, 'instructor_id', 'id');
    }

    public function enrollmentTransaction()
    {
        return $this->hasMany(EnrollmentTransaction::class);
    }

    public function scopeActive($query)
    {
        return $query->whereHas('contact_person', function ($query) {
            return $query->where('status', 1);
        });
    }

    public function student()
    {
        return $this->belongsToMany(User::class)->withPivot('id', 'status', 'meeting_date', 'meeting_link');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
  public function getStudentCountAttribute()
    {
        // إذا كانت العلاقة محملة بالفعل (باستخدام withCount)، أرجع قيمتها مباشرة.
        // هذا يحافظ على الأداء إذا قمنا بتحسينها لاحقًا.
        if (isset($this->attributes['enrollments_count'])) {
            return $this->attributes['enrollments_count'];
        }
        
        // إذا لم تكن محملة، قم بحسابها يدويًا.
        // هذا الاستعلام يجلب عدد المستخدمين الفريدين المسجلين في دورات هذا المدرب.
        return DB::table('enrollments')
            ->join('enrollment_details', 'enrollments.id', '=', 'enrollment_details.enrollment_id')
            ->join('courses', 'enrollment_details.course_id', '=', 'courses.id')
            ->where('courses.instructor_id', $this->id)
            ->distinct('enrollments.user_id') // <-- نستخدم distinct لعدم تكرار نفس الطالب
            ->count('enrollments.user_id');
    }

}
