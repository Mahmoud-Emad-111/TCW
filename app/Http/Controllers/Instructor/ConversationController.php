<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
class ConversationController extends Controller
{
    public function index()
    {
        $instructorId = Auth::id();

        $conversations = Conversation::with(['userOne', 'userTwo', 'lastMessage'])
            ->where(function ($query) use ($instructorId) {
                $query->where('user_one', $instructorId)
                      ->orWhere('user_two', $instructorId);
            })
            ->latest('updated_at') // Sort by the latest activity
            ->get();
            
        $activeConversation = $conversations->first();
        $messages = $activeConversation ? $activeConversation->messages()->with('sender')->get() : collect();
        
        // Get other members for the top section (e.g., students in the same courses)
        $members = User::where('type', 'student')->limit(4)->get();

        return view('instructor.pages.inbox.index', compact('conversations', 'activeConversation', 'messages', 'members', 'instructorId'));
    }

   public function show(Conversation $conversation)
{
    $instructorId = Auth::id();
    
    if ($conversation->user_one != $instructorId && $conversation->user_two != $instructorId) {
        abort(403);
    }

    $conversation->load(['userOne', 'userTwo']);
    $messages = $conversation->messages()->with('sender')->get();
    
    return response()->json([
        'chat_window_html' => view('instructor.components.inbox._chat-window', [
            'activeConversation' => $conversation,
            'messages' => $messages,
            'instructorId' => $instructorId
        ])->render()
    ]);
}
    
    public function storeMessage(Request $request, Conversation $conversation)
    {
        $request->validate(['content' => 'required|string']);

        $instructorId = Auth::id();
        
        // Security check
        if ($conversation->user_one != $instructorId && $conversation->user_two != $instructorId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
    
        $receiverId = ($conversation->user_one == $instructorId) ? $conversation->user_two : $conversation->user_one;
        
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => $instructorId,
            'receiver_id'     => $receiverId,
            'content'         => $request->content,
        ]);
        
        // Update conversation timestamp to bring it to the top
        $conversation->touch();

        return response()->json([
            'message_html' => view('instructor.components.inbox._message-bubble', ['message' => $message, 'instructorId' => $instructorId])->render()
        ]);
    }
}