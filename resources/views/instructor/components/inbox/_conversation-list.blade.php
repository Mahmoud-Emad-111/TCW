<div class="panel-body">
    <div class="members-section">
        <label>Members</label>
        <div class="member-avatars">
            @foreach($members as $member)
                <img src="{{ $member->image_url }}" alt="{{ $member->name }}">
            @endforeach
        </div>
    </div>
    <div class="messages-header">
        <label>Messages</label>
        <span class="message-count">{{ $conversations->count() }}</span>
    </div>
    <div class="conversation-list">
        @foreach($conversations as $conversation)
            @php
                $otherUser = $conversation->user_one == $instructorId ? $conversation->userTwo : $conversation->userOne;
            @endphp
            <a href="{{ route('instructor.conversations.show', [app()->getLocale(), $conversation->id]) }}" class="conversation-item-link {{ $activeConversation && $activeConversation->id == $conversation->id ? 'active' : '' }}">
                {{-- This div will now wrap the top part --}}
                <div class="conversation-header">
                    <div class="user-info">
                        <img src="{{ optional($otherUser)->image_url }}" alt="{{ optional($otherUser)->name }}">
                        <div>
                            <h4>{{ optional($otherUser)->name }}</h4>
                            <p>{{ optional($otherUser)->email }}</p>
                        </div>
                    </div>
                    <span class="message-time">{{ $conversation->lastMessage?->created_at?->diffForHumans() }}</span>
                </div>
                {{-- The last message is now outside the header --}}
                <p class="last-message">{{ Str::limit(optional($conversation->lastMessage)->content, 40) }}</p>
            </a>
        @endforeach
    </div>
</div>