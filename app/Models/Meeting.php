<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use App\Models\Comment_Meeting; // <--- قم بتغيير الاستدعاء هنا
use Carbon\Carbon; // <-- أضف هذا في الأعلى

class Meeting extends Model
{
    use HasFactory;

   protected $fillable = [
        'user_id',
        'course_id',
        'title',
                'title_en', // <-- أضف هذا
                        'description_en', // <-- أضف هذا
        'description',
        'meeting_link',
        'scheduled_at',
        'starts_at',
        'ends_at',
        'lab_number',
        'status',
        'thumb',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'starts_at' => 'datetime:H:i', // <--- مهم جدًا
        'ends_at' => 'datetime:H:i',   // <--- مهم جدًا
    ];
    protected $appends = ['thumb_url', 'current_status'];
 public function getThumbUrlAttribute()
    {
        if ($this->thumb) {
            // استخدم الطريقة التي تعمل معك (مع أو بدون storage:link)
            return url('storage/app/public/' . $this->thumb);
        }
        // يمكنك إرجاع صورة افتراضية هنا إذا أردت
        return null; 
    }
    

    // العلاقة لجلب منشئ الاجتماع (المعلم)
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // العلاقة لجلب الكورس الخاص بالاجتماع
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    // علاقة الـ Polymorphic لجلب التعليقات
    public function comments(): MorphMany
    {
        // يجب أن يشير إلى الموديل الصحيح هنا أيضًا
        return $this->morphMany(Comment_Meeting::class, 'commentable');
    }
       public function instructor()
    {
        // Assuming user_id in meetings table links to the id in users table
        return $this->belongsTo(User::class, 'user_id'); 
    }
    
    public function liveQuestions() { return $this->hasMany(LiveQuestion::class); }
public function pollQuestions() { return $this->hasMany(PollQuestion::class); }

 public function getCurrentStatusAttribute()
    {
        // إذا قام الأدمن بتعيين الحالة يدويًا إلى 'canceled'، فاحترم ذلك
        if ($this->attributes['status'] === 'canceled') {
            return 'canceled';
        }

        // دمج تاريخ الاجتماع مع وقت النهاية
        $endDateTime = $this->scheduled_at->copy()->setTimeFromTimeString($this->ends_at->toTimeString());

        // التحقق من الوقت الحالي
        if (Carbon::now()->gt($endDateTime)) {
            // إذا كان الوقت الحالي بعد وقت انتهاء الاجتماع
            return 'finished';
        } else {
            // وإلا، فهو لا يزال "قادمًا"
            return 'upcoming';
        }
    }
    
}