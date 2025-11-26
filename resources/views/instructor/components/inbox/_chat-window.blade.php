@php
    $otherUser = $activeConversation->user_one == $instructorId ? $activeConversation->userTwo : $activeConversation->userOne;
@endphp
<div class="chat-header" data-conversation-id="{{ $activeConversation->id }}">
    <div class="user-info">
        <img src="{{ $otherUser->image_url }}" alt="">
        <h4>{{ $otherUser->name }}</h4>
    </div>
    <button class="call-btn"><i data-lucide="phone"></i> Call {{ $otherUser->name }}</button>
</div>
<div class="chat-messages">
    @foreach($messages->reverse() as $message)
        @include('instructor.components.inbox._message-bubble', ['message' => $message])
    @endforeach
</div>
<form class="chat-input-area">
    <input type="text" placeholder="Type a message">
    <div class="input-actions">
        <button type="button"><i data-lucide="smile"></i></button>
        <button type="button"><i data-lucide="paperclip"></i></button>
        <button type="submit" class="send-btn">Send now</button>
    </div>
</form>