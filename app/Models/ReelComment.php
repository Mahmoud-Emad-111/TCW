<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReelComment extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'reel_id', 'content', 'parent_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // ======== الجزء الجديد ========
    /**
     * علاقة لجلب الريل الذي ينتمي إليه هذا التعليق.
     */
    public function reel()
    {
        return $this->belongsTo(Reel::class);
    }
    // ============================
    
    public function parent()
    {
        return $this->belongsTo(ReelComment::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(ReelComment::class, 'parent_id')->with('user:id,name,image')->latest();
    }
        public function likes()
    {
        return $this->morphMany(CommentLike::class, 'likeable');
    }
}