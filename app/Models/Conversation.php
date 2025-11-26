<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = ["user_one", "user_two"];

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function lastMessage()
    {
        return $this->hasOne(Message::class)->latest();
    }

    public function userOne()
    {
        return $this->belongsTo(User::class, 'user_one', 'id');
    }

    public function userTwo()
    {
        return $this->belongsTo(User::class, 'user_two', 'id');
    }

    public function scopeWhereUser($query, $user_id)
    {
        $query->where(function ($q) use ($user_id) {
            $q->where('user_one', $user_id)->orWhere('user_two', $user_id);
        });
    }

    public function scopeWhereConversation($query, $sender_id, $receiver_id)
    {
        $query->where(function ($q) use ($sender_id, $receiver_id) {
            $q->where('user_one', $sender_id)->where('user_two', $receiver_id);
        })->orWhere(function ($q) use ($sender_id, $receiver_id) {
            $q->where('user_one', $receiver_id)->where('user_two', $sender_id);
        });
    }
}
