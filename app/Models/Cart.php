<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'course_id', 'student_id', 'course_id', 'coupon_discount', 'other_discount', 'tax', 'other_charges', 'course_price', 'amount'
    ];

    protected $casts = [
        'course_id' => 'int',
        'coupon_discount' => 'float',
        'other_discount' => 'float',
        'tax' => 'float',
        'other_charges' => 'float',
        'amount' => 'float',
        'course_price' => 'float'
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id', 'id')->where('type', 'student');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
