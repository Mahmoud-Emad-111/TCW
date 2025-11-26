@php
    // Determine if the current logged-in user is the sender of this message
    $isSender = $message->sender_id == $studentId;
@endphp

<div class="message-bubble {{ $isSender ? 'sent' : 'received' }}">
    {{-- Show the avatar on the left for received messages --}}
    @if(!$isSender)
        <img src="{{ optional($message->sender)->image_url ?? asset('public/assets/img/author-nav.jpg') }}" 
             alt="{{ optional($message->sender)->name }}" 
             class="avatar">
    @endif

    <div class="message-content-wrapper">
        <div class="message-content">
            <p>{{ $message->content }}</p>
        </div>
        <span class="message-time">{{ $message->created_at->format('h:i A') }}</span>
    </div>
</div>