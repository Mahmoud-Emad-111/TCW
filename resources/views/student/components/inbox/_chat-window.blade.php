@push('styles')
<style>
    .chat-panel { display: flex; flex-direction: column; }
 .chat-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; }
 .chat-header .user-info { display: flex; align-items: center; gap: 0.75rem; }
    .chat-header .user-info img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
    .chat-header .user-info h4 { font-weight: 600; font-size: 1rem; }
    .call-btn { background-color: #1a202c; color: #fff; border: none; padding: 0.6rem 1.2rem; border-radius: 99px; font-weight: 500; display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer; }
    
    .chat-messages { flex-grow: 1; padding: 1.5rem; overflow-y: auto; display: flex; flex-direction: column-reverse; }
    .message-bubble { display: flex; align-items: flex-end; gap: 0.75rem; max-width: 65%; }
    .message-bubble .avatar { width: 32px; height: 32px; border-radius: 50%; }
    .message-content { padding: 0.75rem 1.25rem; border-radius: 1rem; }
    .message-content p { margin: 0; line-height: 1.6; }
    .message-time { font-size: 0.75rem; color: #a0aec0; margin-top: 0.5rem; text-align: right; }
    .message-bubble.received { align-self: flex-start; }
    .message-bubble.received .message-content { background-color: #f7fafc; }
    .message-bubble.received .message-time { text-align: left; }
    .message-bubble.sent { align-self: flex-end; flex-direction: row-reverse; }
    .message-bubble.sent .message-content { background-color: #F9F8F4; }
    
     /* ======== CORRECTED INPUT AREA STYLES ======== */
    .chat-input-area-wrapper {
        padding: 1rem 1.5rem;
        border-top: 1px solid #f0f0f0;
        background-color: #fff;
    }
    .chat-input-area {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .chat-input-area input[type="text"] {
        flex-grow: 1;
        border: none;
        background: transparent;
        padding: 0.75rem 0;
        outline: none;
        font-size: 1rem;
    }
    .input-actions { display: flex; align-items: center; gap: 1rem; }
    .input-actions button { background: none; border: none; cursor: pointer; color: #64748b; }
    .send-btn {
        background-color: #1a202c;
        color: #fff;
        border-radius: 99px;
        padding: 0.7rem 1.5rem;
        border: none;
        font-weight: 500;
        cursor: pointer;
    }
    
</style>
@endpush


@php
    $otherUser = $conversation->user_one == $studentId ? $conversation->userTwo : $conversation->userOne;
@endphp
<div class="chat-header" data-conversation-id="{{ $conversation->id }}">
    
    <div class="user-info">
        <img src="{{ optional($otherUser)->image_url }}" alt="">
        <h4>{{ optional($otherUser)->name }}</h4>
    </div>
    <button class="call-btn"><i data-lucide="phone"></i> Call {{ explode(' ', optional($otherUser)->name)[0] }}</button>
</div>
<div class="chat-messages">
    @foreach($messages as $message)
        {{-- Use studentId for consistency --}}
        @include('student.components.inbox._message-bubble', ['message' => $message, 'userId' => $studentId])
    @endforeach
</div>
<div class="chat-input-area-wrapper">
    <form class="chat-input-area" action="{{ route('student.messages.storeMessage', [app()->getLocale(), $conversation->id]) }}" method="POST">
        @csrf
        <input type="text" name="content" placeholder="Type a message" autocomplete="off">
        <div class="input-actions">
            <button type="button"><i data-lucide="smile"></i></button>
            <button type="button"><i data-lucide="paperclip"></i></button>
            <button type="submit" class="send-btn">Send now</button>
        </div>
    </form>
</div>
