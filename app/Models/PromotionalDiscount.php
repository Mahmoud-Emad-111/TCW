<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromotionalDiscount extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_id',
        'coupon_code',
        'coupon_discount'
    ];

    public function scopeActive($query)
    {
        return $query->where(fn ($q) => $q->where('status', 1));
    }

    public function scopeWhereCoupon($query)
    {
        return $query->where('promotion_type', 'coupon');
    }

    public function scopeWhereDiscount($query)
    {
        return $query->where('promotion_type', '<>', 'coupon');
    }

    public function scopeWhereData($query, $category_id = null, $course_id = null)
    {
        return $query->where(fn ($query) => $query->where('category_id', $category_id)->orWhere('course_id', $course_id));
    }

    public function scopeValidate($query)
    {
        return $query->where(fn ($q) => $q->whereDate('start_at', '<=', now()->format('Y-m-d'))->whereDate('end_at', '>=', now()->format('Y-m-d')));
    }

    public function enrollmentDetails()
    {
        return $this->hasMany(EnrollmentDetails::class, 'coupon_code', 'code');
    }

    public function couponUsesCountValidate($user_id)
    {
        if ($this->promotion_type != 'coupon') return true;
        return $this->limit_per_user < $this->enrollmentDetails()->where('user_id', $user_id)->count();
    }

    public function calculateDiscount($amount)
    {
        $discount_amount = 0;

        //Check min purchase
        if ($this->min_purchase && $amount < $this->min_purchase) return 0;

        //Calculate discount
        if ($this->discount_type == 'amount') {
            $discount_amount = $amount >= $this->amount ? $this->amount : $amount;
        } else {
            $discount_amount = $amount * $this->amount / 100;
        }
        //Check max discount
        $discount_amount = $this->max_discount && $discount_amount > $this->max_discount ? $this->max_discount : $discount_amount;

        return $discount_amount;
    }
}
