<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = ["content", "is_seen", "deleted_from_sender", "deleted_from_receiver", "sender_id", "receiver_id", "conversation_id"];

    public function scopeWhereUser($query, $user_id)
    {
        $query->where(function ($q) use ($user_id) {
            $q->where('sender_id', $user_id)->orWhere('receiver_id', $user_id);
        });
    }
    
        public function sender()
    {
        // This defines the relationship:
        // A Message 'belongs to' a User, and the link is the 'sender_id' column.
        return $this->belongsTo(User::class, 'sender_id');
    }
    
    /**
     * Get the conversation that the message belongs to.
     */
    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }
}
