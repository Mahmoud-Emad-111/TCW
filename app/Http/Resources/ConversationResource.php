<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ConversationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
     public function toArray(Request $request): array
    {
        // تحديد المستخدم الآخر في المحادثة
        // هذا الكود يفترض أن userOne أو userTwo سيكون المستخدم الآخر
        $otherUser = $this->userOne ?: $this->userTwo;

        // بناء رابط الصورة بالطريقة الصحيحة (بدون Storage::url)
        $imageUrl = null;
        if ($otherUser) {
            // التحقق مما إذا كان المستخدم مدربًا وله شعار
            if ($otherUser->type === 'instructor' && optional($otherUser->instructor)->logo) {
                $imageUrl = url('storage/app/public/' . $otherUser->instructor->logo);
            } 
            // إذا كان مستخدمًا عاديًا وله صورة
            elseif ($otherUser->image) {
                $imageUrl = url('storage/app/public/' . $otherUser->image);
            } 
            // صورة افتراضية إذا لم يكن لديه صورة
            else {
                $imageUrl = 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($otherUser->email))) . '?d=mp';
            }
        }

        return [
            "id" => $this->id, // ID المحادثة
            "other_user" => $otherUser ? [
                "id" => $otherUser->id,
                "name" => ($otherUser->type === 'instructor' && optional($otherUser->instructor)->name) 
                          ? $otherUser->instructor->name 
                          : ($otherUser->first_name . " " . $otherUser->last_name),
                "email" => $otherUser->email, // <-- تمت إضافة الإيميل
                "image_url" => $imageUrl, // <-- تم تصحيح المسار
            ] : null,
            "last_message" => $this->whenLoaded('lastMessage', [
                'content' => $this->lastMessage->content, // <-- تمت إضافة آخر رسالة
                'sent_at' => $this->lastMessage->created_at->format('Y-m-d H:i:s'),
                'sent_ago' => $this->lastMessage->created_at->diffForHumans(),
            ]),
        ];
    }
}
