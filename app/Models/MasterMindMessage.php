<?php
// In app/Models/MasterMindMessage.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterMindMessage extends Model
{
    use HasFactory;
    protected $fillable = ['group_id', 'user_id', 'content', 'file_path', 'file_type'];

    protected $appends = ['file_url'];

 public function getFileUrlAttribute()
    {
        if ($this->file_path) {
            // استخدام الطريقة التي تعمل معك بدون symbolic link
            return url('storage/app/public/' . $this->file_path);
        }
        return null;
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}