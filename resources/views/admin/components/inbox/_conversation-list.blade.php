<div class="panel-header">
    <h3>Messages</h3>
</div>
<div class="panel-body">
    <div class="members-section">
        <label>Members</label>
        <div class="member-avatars">
            @foreach($members as $member)
            <div class="avatar-wrapper">
                <img src="{{ $member->image_url }}" alt="{{ $member->name }}" title="{{ $member->name }}">
                
                {{-- ======================================================= --}}
                {{-- ==================  تمت الإضافة هنا  ================== --}}
                {{-- ======================================================= --}}
                @if($member->isOnline())
                    <div class="online-indicator"></div>
                @endif

            </div>
        @endforeach
        </div>
    </div>
    
    <div class="messages-section">
        <div class="messages-header">
            <label>Messages</label>
            <span class="message-count">{{ $conversations->count() }}</span>
        </div>
        <div class="conversation-list">
            @foreach($conversations as $conversation)
                @php
                    // Determine the other user in the conversation
                    $otherUser = $conversation->user_one == $adminId ? $conversation->userTwo : $conversation->userOne;
                @endphp
                <a href="{{ route('inbox.show', ['language' => app()->getLocale(), 'conversation' => $conversation->id]) }}" 
                   class="conversation-item-link {{ ($activeConversation && $activeConversation->id == $conversation->id) ? 'active' : '' }}">
                    <div class="conversation-item">
                        <div class="user-info">
                            <img src="{{ asset('public/assets/img/author-nav.jpg') }}" alt="avatar" class="avatar">
                            <div>
                                <span class="user-name">{{ optional($otherUser)->name ?? 'User Not Found' }}</span>
                                <small class="user-email">{{ optional($otherUser)->email }}</small>
                            </div>
                        </div>
                        <span class="message-time">{{ optional($conversation->lastMessage)->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="last-message">{{ Str::limit(optional($conversation->lastMessage)->content, 40) }}</p>
                </a>
            @endforeach
        </div>
    </div>
</div>