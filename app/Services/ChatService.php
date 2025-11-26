<?php

namespace App\Services;

use App\Models\User;
use App\Models\Message;
use App\Models\Conversation;
use Illuminate\Support\Facades\DB;
use App\Services\FirebaseNotificationService;

class ChatService
{
    public function __construct(private Conversation $conversation, private Message $message)
    {
    }

    public function sendMessage($receiverId, $message, $senderId = null)
    {
        try {
            DB::beginTransaction();
            $senderId = $senderId ?: auth()->id();
            $conversationId = $this->saveMessage($receiverId, $message, $senderId);
            if (!$receiver = User::whereId($receiverId)->first(["device_token", "web_fcm_token"])) {
                DB::rollback();
                info("Receiver id:{$receiverId} not found.");
                return false;
            }
            $data = (new FirebaseNotificationService())->sendToDevice(
                $receiver->device_token,
                trans('new-message'),
                $message,
                ["conversation_id" => $conversationId]
            );
            info(["push", $data, $receiver]);
            if ($receiver->web_fcm_token) {
                $data = (new FirebaseNotificationService())->sendToDevice(
                    $receiver->web_fcm_token,
                    trans('new-message'),
                    $message,
                    ["conversation_id" => $conversationId]
                );
                info($data);
            }
            DB::commit();
            return $conversationId;
        } catch (\Exception $ex) {
            DB::rollback();
            info($ex->getMessage());
            return false;
        }
    }

    public function saveMessage($receiverId, $message, $senderId)
    {
        $conversationId = $this->getConversationId($senderId, $receiverId);

        Message::create([
            'conversation_id' => $conversationId,
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'content' => $message,
        ]);

        return $conversationId;
    }
    public function getConversationId($senderId, $receiverId)
    {
        if (!$conversation = Conversation::WhereConversation($senderId, $receiverId)->first('id')) {
            $conversation = Conversation::create([
                "user_one" => $senderId,
                "user_two" => $receiverId
            ]);
        }
        return $conversation->id;
    }
}
