<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;
protected $fillable = [
    'complaint_id', 
    'user_id', 
    'title',       // <-- موجود
    'type',        // <-- موجود
    'details',     // <-- موجود
    'status'
];
    // دالة تلقائية لإنشاء ID فريد عند إنشاء شكوى جديدة
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->complaint_id)) {
                $model->complaint_id = 'TCW-' . mt_rand(100000, 999999);
            }
        });
    }
    
    public function user() { return $this->belongsTo(User::class); }
    public function replies() { return $this->hasMany(ComplaintReply::class)->latest(); }
    public function attachments() { return $this->hasMany(ComplaintAttachment::class); }
}