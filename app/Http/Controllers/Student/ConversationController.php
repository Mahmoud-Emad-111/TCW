<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConversationController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();

        $conversations = Conversation::with(['userOne', 'userTwo', 'lastMessage'])
            ->where(function ($query) use ($studentId) {
                $query->where('user_one', $studentId)
                      ->orWhere('user_two', $studentId);
            })
            ->latest('updated_at')
            ->get();
            
        $activeConversation = $conversations->first();
        $messages = $activeConversation ? $activeConversation->messages()->with('sender')->get() : collect();
        
        // Example: Get instructors of courses the student is enrolled in
        $members = User::whereHas('instructor.courses', function ($query) use ($studentId) {
            $query->whereHas('users', function ($subQuery) use ($studentId) {
                $subQuery->where('users.id', $studentId);
            });
        })->limit(4)->get();

        return view('student.pages.inbox.index', compact('conversations', 'activeConversation', 'messages', 'members', 'studentId'));
    }

    public function show(Conversation $conversation)
    {
        $studentId = Auth::id();
        if ($conversation->user_one != $studentId && $conversation->user_two != $studentId) {
            abort(403);
        }

        $messages = $conversation->messages()->with('sender')->get();
        
        return response()->json([
            'chat_window_html' => view('student.components.inbox._chat-window', compact('conversation', 'messages', 'studentId'))->render()
        ]);
    }
    
    public function storeMessage(Request $request, Conversation $conversation)
    {
        $request->validate(['content' => 'required|string']);
        $studentId = Auth::id();

        if ($conversation->user_one != $studentId && $conversation->user_two != $studentId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
    
        $receiverId = ($conversation->user_one == $studentId) ? $conversation->user_two : $conversation->user_one;
        
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => $studentId,
            'receiver_id'     => $receiverId,
            'content'         => $request->content,
        ]);
        
        $conversation->touch();

        return response()->json([
            'message_html' => view('student.components.inbox._message-bubble', ['message' => $message, 'studentId' => $studentId])->render()
        ]);
    }
}