<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request; // <-- أضف هذا

class MasterMindGroup extends Model
{
    use HasFactory;

    /**
     * اسم الجدول في قاعدة البيانات.
     *
     * @var string
     */
    protected $table = 'master_mind_groups';

    /**
     * الحقول المسموح بإدخالها بشكل جماعي (Mass Assignable).
     *
     * @var array
     */
    protected $fillable = [
        'title',
                'title_en', // <-- تمت الإضافة

        'image',
        'admin_id',
        'status',
    ];
    
        protected $appends = ['image_url', 'display_title'];

public function getImageUrlAttribute()
    {
        if ($this->image) {
            return url('storage/app/public/' . $this->image);
        }
        // إرجاع صورة افتراضية
        return url('assets/img/group-placeholder.jpg'); 
    }
    
    

    /**
     * علاقة "تنتمي إلى" (belongsTo) لجلب بيانات المسؤول (المدرب).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
 public function admin()
    {
        // يتأكد من أن المفتاح الأجنبي 'admin_id' في هذا الجدول
        // يرتبط بعمود 'id' (الافتراضي) في جدول 'users'
        return $this->belongsTo(User::class, 'admin_id');
    }
    /**
     * العلاقة لجلب جميع الأعضاء في المجموعة (علاقة كثير إلى كثير).
     */
// في MasterMindGroup.php

public function members()
{
    /**
     * العلاقة بين المجموعة والأعضاء المنضمين إليها.
     *
     * @param string App\Models\User - الموديل المرتبط
     * @param string 'master_mind_group_members' - اسم الجدول الوسيط
     * @param string 'group_id' - المفتاح الأجنبي للموديل الحالي (MasterMindGroup) في الجدول الوسيط
     * @param string 'user_id' - المفتاح الأجنبي للموديل المرتبط (User) في الجدول الوسيط
     */
    return $this->belongsToMany(User::class, 'master_mind_group_members', 'group_id', 'user_id');
}
    // In app/Models/MasterMindGroup.php
public function messages()
{
    return $this->hasMany(MasterMindMessage::class, 'group_id')->latest();
}



public function getDisplayTitleAttribute()
    {
        // الوصول إلى الطلب الحالي للحصول على الهيدر
        $lang = request()->header('Accept-Language', 'ar');

        if ($lang === 'en' && $this->title_en) {
            return $this->title_en;
        }

        return $this->title;
    }
    
    /**
     * علاقة "واحد إلى كثير" (hasMany) لجلب الرسائل الخاصة بالمجموعة.
     * (هذه العلاقة اختيارية، يمكنك إضافتها لاحقًا عندما تبني نظام الدردشة)
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    // public function messages()
    // {
    //     return $this->hasMany(MasterMindMessage::class, 'group_id');
    // }
}