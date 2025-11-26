<div class="message-bubble {{ $message->sender_id == $adminId ? 'sent' : 'received' }}">
    @if($message->sender_id != $adminId)
        <img src="{{ asset('public/assets/img/author-nav.jpg') }}" alt="avatar" class="avatar">
    @endif
    <div class="message-content">
        <p>{{ $message->content }}</p>
        <span class="message-time">{{ $message->created_at->format('h:i A') }}</span>
    </div>
</div>