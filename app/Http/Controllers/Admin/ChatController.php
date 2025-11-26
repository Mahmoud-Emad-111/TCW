<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /**
     * Display the inbox page with conversations and the first conversation's messages.
     */
    public function index()
    {
        $adminId = auth()->id(); // Assuming the logged-in admin is the central point of contact

        // Get all conversations involving the admin
        $conversations = Conversation::with(['userOne', 'userTwo', 'lastMessage'])
            ->where(function ($query) use ($adminId) {
                $query->where('user_one', $adminId)
                      ->orWhere('user_two', $adminId);
            })
            ->latest()
            ->get();
            
        // Get the first conversation to display its messages, or null if none exist
        $activeConversation = $conversations->first();
        $messages = $activeConversation ? $activeConversation->messages()->latest()->get() : collect();
        $members = User::where('type', 'instructor')->orWhere('type', 'student')->limit(4)->get(); // For the top members section

        return view('admin.pages.inbox.inbox', compact('conversations', 'activeConversation', 'messages', 'members', 'adminId'));
    }

    /**
     * Fetch messages for a specific conversation via AJAX.
     */
    public function show(Conversation $conversation)
    {
        $adminId = auth()->id();
        
        // Security check: ensure the admin is part of this conversation
        if ($conversation->user_one != $adminId && $conversation->user_two != $adminId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $messages = $conversation->messages()->latest()->get();
        
        // Return a rendered Blade view as a JSON response
        return response()->json([
            'chat_window_html' => view('admin.components.inbox._chat-window', [
                'activeConversation' => $conversation,
                'messages' => $messages,
                'adminId' => $adminId
            ])->render()
        ]);
    }
    
   // app/Http/Controllers/Admin/ChatController.php

public function store(Request $request, Conversation $conversation)
{
    $request->validate(['content' => 'required|string']);

    $adminId = auth()->id();
    
    // Security check
    if ($conversation->user_one != $adminId && $conversation->user_two != $adminId) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }
    
    // =========================================================
    // =================== الجزء الذي تم إصلاحه ===================
    // =========================================================
    
    // 1. تحديد من هو الطرف الآخر في المحادثة
    $receiverId = ($conversation->user_one == $adminId) ? $conversation->user_two : $conversation->user_one;
    
    // 2. إنشاء الرسالة مع إضافة receiver_id
    $message = Message::create([
        'conversation_id' => $conversation->id,
        'sender_id'       => $adminId,
        'receiver_id'     => $receiverId, // <-- تم إضافة هذا السطر
        'content'         => $request->content,
    ]);
    
    // =========================================================

    // Return the new message bubble as HTML
    return response()->json([
        'message_html' => view('admin.components.inbox._message-bubble', ['message' => $message, 'adminId' => $adminId])->render()
    ]);
}
}