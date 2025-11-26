@extends('layout.new_app')
@section('title', $group->title)

@push('styles')
<style>
    /* Reverted to the cleaner, more elegant design */
    .chat-page {
        display: grid;
        grid-template-columns: 350px 1fr;
        height: calc(100vh - 150px); /* Adjust height to fit your layout */
        background-color: #fff;
        border-radius: 1rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .groups-sidebar {
        border-right: 1px solid #eef2f6;
        display: flex;
        flex-direction: column;
    }
    .sidebar-header {
        padding: 1.5rem;
        border-bottom: 1px solid #eef2f6;
    }
    .sidebar-header h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1a202c;
    }
    .sidebar-header h3 span {
        background-color: #f1f5f9;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 0.8rem;
        color: #64748b;
        margin-left: 8px;
    }
    .groups-list {
        flex-grow: 1;
        overflow-y: auto;
        padding: 1rem;
    }
    .group-item {
        display: block;
        padding: 1rem;
        border-radius: 0.75rem;
        cursor: pointer;
        margin-bottom: 0.5rem;
        text-decoration: none;
        color: inherit;
    }
    .group-item:hover { background-color: #f8fafc; }
    .group-item.active { background-color: #F9F8F4; }
    .group-item .group-info { display: flex; justify-content: space-between; align-items: baseline; }
    .group-info h4 { font-weight: 600; font-size: 1rem; margin-bottom: 0.25rem; color: #1e293b; }
    .group-info p { font-size: 0.875rem; color: #64748b; margin: 0; }
    .group-meta .time { font-size: 0.75rem; color: #94a3b8; }
    .group-desc p { font-size: 0.875rem; color: #475569; margin: 0.75rem 0; }
    .group-members-preview { display: flex; align-items: center; }
    .group-members-preview img { width: 24px; height: 24px; border-radius: 50%; border: 2px solid #fff; margin-left: -8px; }
    .group-members-preview .more-members { font-size: 0.75rem; color: #64748b; margin-left: 12px; }

    .chat-main { display: flex; flex-direction: column; }
    .chat-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #eef2f6;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .chat-group-title { display: flex; align-items: center; gap: 0.5rem; }
    .chat-group-title h4 { font-weight: 600; font-size: 1.1rem; }
    .chat-group-title p { color: #64748b; font-size: 0.875rem; }
    .chat-search-icon { width: 40px; height: 40px; background-color: #F9F8F4; border-radius: 50%; display: flex; justify-content: center; align-items: center; cursor: pointer; }
    
    .chat-body { flex-grow: 1; padding: 1.5rem; overflow-y: auto; display: flex; flex-direction: column; gap: 1.5rem; }
    .message { display: flex; gap: 0.75rem; max-width: 70%; }
    .message .avatar { width: 32px; height: 32px; border-radius: 50%; }
    .message .message-content { background-color: #f1f5f9; padding: 0.75rem 1rem; border-radius: 1rem; }
    .message .message-content p { margin: 0; line-height: 1.6; }
    .message-time { font-size: 0.75rem; color: #94a3b8; margin-top: 0.25rem; }
    .message.received { align-self: flex-start; }
    .message.sent { align-self: flex-end; flex-direction: row-reverse; }
    .message.sent .message-content { background-color: #1a202c; color: #fff; }

    .chat-footer { padding: 1rem 1.5rem; border-top: 1px solid #eef2f6; }
    .chat-locked-footer { text-align: center; background-color: #F9F8F4; color: #B7924F; font-weight: 500; font-size: 0.875rem; padding: 1.25rem; border-radius: 0.75rem; }
    .chat-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid #eef2f6;
        background-color: #fff;
    }
    .chat-input-area {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        background-color: #f8fafc;
        padding: 0.5rem;
        border: 1px solid #eef2f6;
        border-radius: 99px; /* Pill shape */
    }
    .chat-input-area:focus-within {
        border-color: #B7924F;
        box-shadow: 0 0 0 1px #B7924F;
    }
    .chat-input-area input {
        flex-grow: 1;
        background: transparent;
        border: none;
        outline: none;
        font-size: 1rem;
        padding: 0.5rem;
    }
    .chat-input-area .input-action-btn {
        background: none;
        border: none;
        cursor: pointer;
        color: #94a3b8;
        padding: 0.5rem;
    }
    .chat-input-area .btn-send {
        background-color: #1a202c;
        color: #fff;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .chat-input-area .btn-send .icon {
        width: 20px;
        height: 20px;
    }
    
</style>
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<div class="chat-page">
    <div class="groups-sidebar">
        <div class="sidebar-header">
            <h3>Groups <span>{{ $allGroups->count() + 1 }}</span></h3>
        </div>
        <div class="groups-list">
            @php $groups = $allGroups->prepend($group); @endphp
            @foreach($groups as $item)
            <a href="{{ route('master-mind.show', [app()->getLocale(), $item->id]) }}" class="group-item {{ $item->id == $group->id ? 'active' : '' }}">
                <div class="group-info">
                    <h4>{{ $item->title }}</h4>
                    <div class="group-meta">
                        <span class="time">{{ $item->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                <p>{{ optional($item->admin)->name }} • Coach</p>
                <div class="group-desc">
                    <p>Lorem ipsum dolor sit amet, consectetur non arcu...</p>
                    <div class="group-members-preview">
                        @foreach($item->members->take(3) as $member)
                            <img src="{{ $member->image_url ?? asset('public/assets/img/author-nav.jpg') }}" title="{{ $member->name }}">
                        @endforeach
                        @if($item->members->count() > 3)
                            <span class="more-members">+{{ $item->members->count() - 3 }}</span>
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>

    <div class="chat-main">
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
            {{-- Loop over REAL messages --}}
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
                auth()->id() == $group->admin_id ||
                (auth()->check() && auth()->user()->type === 'admin')
            )
                <form action="{{ route('master-mind.storeMessage', [app()->getLocale(), $group->id]) }}" method="POST">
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
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatBody = document.getElementById('chat-body');
    // Scroll to the bottom of the chat on page load
    if(chatBody) {
        chatBody.scrollTop = chatBody.scrollHeight;
    }
});
</script>
@endpush