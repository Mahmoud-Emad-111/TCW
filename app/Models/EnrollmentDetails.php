<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnrollmentDetails extends Model
{
    use HasFactory;

protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        // أضف أي casts أخرى هنا
    ];
    public function course(){
        return $this->belongsTo(Course::class);
    }

    public function enrollment(){
        return $this->belongsTo(Enrollment::class);
    }
public function student()
{
    // A detail 'belongs to' a User. The foreign key is 'user_id'.
    return $this->belongsTo(User::class, 'user_id');
}
}
