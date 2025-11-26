<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Carbon\Carbon;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
   protected $fillable = [
    'name',
    'first_name',
    'last_name',
    'email',
    'phone',
    'address',
    'type',
    'password',
    'status',
    'identity_type',
    'identity_number',
    'identity_proof',
    'image',
    'device_token',
    'web_fcm_token',
    'pricing_plan_id', // Add this if you added it to the DB
    'subscription_date', // Add this if you added it to the DB
    'last_seen',
    'renewal_date', // Add this if you added it to the DB
];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $appends = ['image_url'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
protected $casts = [
    'email_verified_at' => 'datetime',
    'password' => 'hashed',
    'created_at' => 'datetime',
    'last_seen' => 'datetime', // <-- هذا السطر كان مفقودًا
    'status' => 'boolean',
];

    public function wallet()
    {
        return $this->hasOne(Wallet::class, 'user_id');
    }
    
    // ... في User.php
    
 public function isOnline()
    {
        // 1. Ensure 'last_seen' has a value
        if (!$this->last_seen) {
            return false;
        }

        // =======================================================
        // ==================  تم التصحيح هنا  ==================
        // =======================================================
        // 2. Manually parse the 'last_seen' attribute into a Carbon instance
        //    before calling any Carbon methods on it.
        $lastSeen = Carbon::parse($this->last_seen);
        
        // 3. Now, compare the Carbon instance with another Carbon instance
        return $lastSeen->gt(Carbon::now()->subMinutes(5));
    }


    public function wishlistItems()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function withdraw_requests()
    {
        return $this->hasMany(WithdrawRequest::class, 'requested_by');
    }

    public function instructor()
    {
        return $this->hasOne(Instructor::class, 'user_id', 'id');
    }

    public function isAdmin()
    {
        return $this->type === 'admin';
    }

    public function lessons()
    {
        return $this->belongsToMany(Lesson::class, 'lesson_user')->withPivot('is_completed');
    }
    public function courses(): BelongsToMany
{
    // استبدل 'course_user' باسم الجدول الوسيط الفعلي لديك
    return $this->belongsToMany(Course::class, 'course_user');
}

    public function assignments()
    {
        return $this->belongsToMany(Assignment::class, 'assignment_user')->withPivot('status', 'submission_file', 'marks');
    }

    public function studentDetails()
    {
        return $this->hasOne(Student::class);
    }

    public function socialLogins()
    {
        return $this->hasMany(UserSocialLogin::class);
    }

    public function sendMessages()
    {
        return $this->hasMany(Message::class, 'sender_id', 'id');
    }

    public function receiveMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id', 'id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'user_id', 'id');
    }

    public function instructorMeeting()
    {
        return $this->belongsToMany(Instructor::class)->withPivot('id', 'status', 'meeting_date', 'meeting_link');
    }
    
    // ... In User.php
    public function reels()
    {
        return $this->hasMany(Reel::class);
    }
    
    public function likedReels()
    {
        return $this->belongsToMany(Reel::class, 'reel_likes');
    }
// In app/Models/User.php

public function getImageUrlAttribute()
{
    if ($this->image) {
        return url('storage/app/public/' . $this->image);
    }
    // صورة افتراضية
    return 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($this->email)));
}
    public function pointTransactions()
    {
        return $this->hasMany(PointTransaction::class)->latest();
    }
    public function rewards()
    {
        return $this->hasMany(UserReward::class)->latest();
    }
    
    public function shopCartItems()
{
    return $this->hasMany(ShopCartItem::class);
}

public function reelViewHistory()
{
    return $this->hasMany(ReelViewHistory::class);
}

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }
    
public function masterMindGroups()
{
    /**
     * العلاقة بين المستخدم والمجموعات التي هو عضو فيها.
     *
     * @param string App\Models\MasterMindGroup - الموديل المرتبط
     * @param string 'master_mind_group_members' - اسم الجدول الوسيط
     * @param string 'user_id' - المفتاح الأجنبي للموديل الحالي (User) في الجدول الوسيط
     * @param string 'group_id' - المفتاح الأجنبي للموديل المرتبط (MasterMindGroup) في الجدول الوسيط
     */
    return $this->belongsToMany(MasterMindGroup::class, 'master_mind_group_members', 'user_id', 'group_id');
}

public function pricingPlan()
{
    return $this->belongsTo(PricingPlan::class, 'pricing_plan_id');
}

}
