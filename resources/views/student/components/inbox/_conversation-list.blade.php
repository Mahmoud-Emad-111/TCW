@push('styles')
<style>
    .conversations-panel { border-right: 1px solid #f0f0f0; display: flex; flex-direction: column; background-color: #fff; }
    .panel-body { padding: 1.5rem; overflow-y: auto; }
    .members-section label, .messages-header label { font-size: 0.875rem; font-weight: 600; color: #1a202c; margin-bottom: 0.75rem; display: block; }
    .member-avatars { display: flex; }
    .member-avatars img { width: 36px; height: 36px; border-radius: 50%; border: 2px solid white; margin-left: -10px; object-fit: cover; }
    .member-avatars img:first-child { margin-left: 0; }
    .messages-header { display: flex; justify-content: space-between; align-items: center; margin-top: 2rem; }
    .message-count { background-color: #f0f0f0; color: #64748b; font-size: 0.75rem; font-weight: bold; padding: 0.2rem 0.6rem; border-radius: 6px; }
    .conversation-list { margin-top: 0.5rem; }
    .conversation-item-link { display: block; padding: 1rem; border-radius: 0.75rem; text-decoration: none; margin-bottom: 0.5rem; background-color: #f8fafc; border: 1px solid #f8fafc; transition: all 0.2s ease; }
    .conversation-item-link:hover { border-color: #e2e8f0; }
    .conversation-item-link.active { background-color: #fff; border-color: #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
    .conversation-header { display: flex; justify-content: space-between; align-items: flex-start; }
    .user-info { display: flex; align-items: center; gap: 0.75rem; }
    .user-info img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
    .user-info h4 { font-size: 1rem; font-weight: 600; margin: 0; color: #1e293b; }
    .user-info p { font-size: 0.875rem; color: #64748b; margin: 0; }
    .message-time { font-size: 0.75rem; color: #94a3b8; flex-shrink: 0; margin-left: 1rem; }
    .last-message { font-size: 0.875rem; color: #475569; margin-top: 0.75rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
</style>
@endpush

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
                $otherUser = $conversation->user_one == $studentId ? $conversation->userTwo : $conversation->userOne;
            @endphp
            <a href="{{ route('student.messages.show', [app()->getLocale(), $conversation->id]) }}" class="conversation-item-link {{ $activeConversation && $activeConversation->id == $conversation->id ? 'active' : '' }}">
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
                <p class="last-message">{{ Str::limit(optional($conversation->lastMessage)->content, 40) }}</p>
            </a>
        @endforeach
    </div>
</div>