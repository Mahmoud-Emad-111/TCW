<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $casts = [
        "coupon_discount" => 'float',
        "promotional_discount" => 'float',
        "tax" => 'float',
        "other_charges" => 'float',
        "amount" => 'float',
        'created_at' => 'date',
        'updated_at' => 'date'
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function details()
    {
        return $this->hasMany(EnrollmentDetails::class);
    }

    public function payment_transaction()
    {
        return $this->hasOne(PaymentTransaction::class);
    }
}
