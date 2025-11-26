<div class="chat-header">
    <div class="chat-group-title">
        <h4>{{ $group->title }}</h4>
        <p>•</p>
        <p>{{ optional($group->admin)->name }}</p>
        <p>•</p>
        <p>Coach</p>
    </div>
    <div class="chat-search-icon">
        <i data-lucide="search"></i>
    </div>
</div>
<div class="chat-body" id="chat-body">
    @forelse($group->messages->reverse() as $message)
        <div class="message {{ $message->user_id == auth()->id() ? 'sent' : 'received' }}">
            @if($message->user_id != auth()->id())
                <img src="{{ optional($message->user)->image_url ?? asset('public/assets/img/author-nav.jpg') }}" class="avatar">
            @endif
            <div>
                <div class="message-content">
                    <p>{{ $message->content }}</p>
                </div>
                <span class="message-time">{{ $message->created_at->format('h:i A') }}</span>
            </div>
            @if($message->user_id == auth()->id())
                <img src="{{ optional($message->user)->image_url ?? asset('public/assets/img/author-nav.jpg') }}" class="avatar">
            @endif
        </div>
    @empty
        <p class="text-center text-gray-500">No messages yet. Start the conversation!</p>
    @endforelse
</div>

<div class="chat-footer">
    @if(
        $group->chat_mode == 'all_members' ||
        auth()->id() == $group->admin_id
    )
        <form action="{{ route('instructor.master-mind.storeMessage', [app()->getLocale(), $group->id]) }}" method="POST">
            @csrf
            <div class="chat-input-area">
                <button type="button" class="input-action-btn"><i data-lucide="smile"></i></button>
                <input type="text" name="content" placeholder="Type a message..." autocomplete="off" required>
                <button type="button" class="input-action-btn"><i data-lucide="paperclip"></i></button>
                <button type="submit" class="btn-send">
                    <i data-lucide="send" class="icon"></i>
                </button>
            </div>
        </form>
    @else
        <div class="chat-locked-footer">
            <p>Only admins can send messages</p>
        </div>
    @endif
</div>