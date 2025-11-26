<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithdrawRequest extends Model
{
    use HasFactory;

    protected $fillable = ['amount', 'status', 'withdraw_method_id', 'data', 'requested_by', 'served_by', 'comments', 'trx_id'];

    protected $casts = [
        'data' => 'array',
        'created_at' => 'date',
        'updated_at' => 'date'
    ];
    public function requested_user()
    {
        return $this->belongsTo(User::class, 'requested_by', 'id');
    }

    public function withdraw_method()
    {
        return $this->belongsTo(WithdrawMethod::class);
    }
}
