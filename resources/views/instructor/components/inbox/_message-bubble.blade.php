 <div class="message-bubble {{ $message->sender_id == $instructorId ? 'sent' : 'received' }}">
    @if($message->sender_id != $instructorId)
        <img src="{{ optional($message->sender)->image_url }}" class="avatar">
    @endif
    <div class="message-content">
        <p>{{ $message->content }}</p>
        <span class="message-time">{{ $message->created_at->format('h:i A') }}</span>
    </div>
</div>