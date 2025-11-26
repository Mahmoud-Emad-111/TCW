<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PushNotification extends Model
{
    use HasFactory;


    protected $casts = [
        'status'=>'int',
        'created_at'=>'datetime'
    ];
      protected $appends = ['image_url'];

    /**
     * Accessor لإنشاء الرابط الكامل للصورة.
     * يعمل بدون الحاجة إلى symbolic link.
     */
    public function getImageUrlAttribute()
    {
        if ($this->cover_image) {
            // بناء الرابط الكامل يدويًا
            return url('storage/app/public/' . $this->cover_image);
        }
        
        // يمكنك إرجاع صورة افتراضية للإشعارات هنا إذا أردت
        return null;
    }
}
