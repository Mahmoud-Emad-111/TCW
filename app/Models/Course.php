<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'user_id',
        'mentor_ids',
        'sub_title',
        'sub_category_id',
        'category_id',
        'course_type',
        'instructor_id',
        'learning_topic',
        'requirements',
         'greetings',
        'congratulation_message',
        'language_id',
        'description',
        'is_private',
        'video_source',
        'is_event',
        'video',
        'image',
        'image_media_id',
        'duration',
        'is_downloadable',
        'is_free',
        'price',
        'is_discountable',
        'discount_type',
        'discount',
        'discount_start_at',
        'discount_end_at',
        'is_featured',
        'deleted_at',
        'tags',
        'level_id',
        'total_enrolled',
        'subject_id',
        'is_renewable',
        'renew_price',
        'renew_after',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'meta_image',
        'thumb',
        'status',
        'is_published',
        'total_rating',
        'total_lesson',
        'capacity',
        'class_ends_at',
    ];

    protected $casts    = [
        'status'         => 'bool',
        'created_at'     => 'date',
        'price'          => 'float'
    ];

  public function getThumbUrlAttribute()
    {
        if ($this->thumb && Storage::disk('public')->exists($this->thumb)) {
            // بناء الرابط الكامل يدويًا باستخدام 'url()' helper
            return url('storage/app/public/' . $this->thumb);
        }
        // إرجاع صورة افتراضية في حال عدم وجود صورة للكورس
        return url('assets/img/85b34ab648c8c745e83d4024a3383e75459c8759.jpg'); // استخدم url() هنا أيضًا للاتساق
    }

 

    public function discount()
    {
        return $this->hasOne(PromotionalDiscount::class)->active()->validate()->orderBy('amount', 'desc');
    }

    public function enrollment_details()
    {
        return $this->hasMany(EnrollmentDetails::class);
    }

    public function seat()
    {
        // علاقة one-to-one
        return $this->hasOne(CourseSeat::class);
    }

    // أضف العلاقة مع المدرب
    public function instructor()
    {
        // افترضت أن موديل المدرب هو Instructor
        return $this->belongsTo(Instructor::class);
    }

    // أضف العلاقة مع الأقسام
    public function sections()
    {
        return $this->hasMany(Section::class);
    }
    public function current_enrollment_details()
    {
        return $this->hasOne(EnrollmentDetails::class)->latest();
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_user');
    }
    
    public function meetings(): HasMany
    {
        return $this->hasMany(Meeting::class);
    }


    public function wishlistedByUsers()
    {
        return $this->hasMany(Wishlist::class);
    }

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

    public function intro()
    {
        return $this->hasOne(CourseResource::class)->where('resourse_type', 'course_intro');
    }

    public function enrollmentTransaction()
    {
        return $this->hasMany(EnrollmentTransaction::class);
    }
}
