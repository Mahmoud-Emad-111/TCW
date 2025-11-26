@push('styles')
<style>
    .chat-main { display: flex; flex-direction: column; }
    .chat-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; }
    .chat-group-title { display: flex; align-items: center; gap: 0.5rem; }
    .chat-group-title .tag { /* same as .group-tag */ }
    .chat-group-title h4 { font-weight: 600; font-size: 1rem; }
    .chat-group-title p { color: #718096; font-size: 0.875rem; }
    .chat-search-icon { width: 40px; height: 40px; background-color: #F9F8F4; border-radius: 50%; display: flex; justify-content: center; align-items: center; cursor: pointer; }
    .chat-body { flex-grow: 1; padding: 1.5rem; overflow-y: auto; display: flex; flex-direction: column-reverse; gap: 1rem; }
    .message { display: flex; align-items: flex-end; gap: 0.75rem; max-width: 65%; }
    .message .avatar { width: 32px; height: 32px; border-radius: 50%; }
    .message-content { padding: 0.75rem 1.25rem; border-radius: 1rem; }
    .message-content p { margin: 0; line-height: 1.6; }
    .message-time { font-size: 0.75rem; color: #a0aec0; margin-top: 0.5rem; text-align: right; }
    .message.received { align-self: flex-start; }
    .message.received .message-content { background-color: #f7fafc; }
    .message.received .message-time { text-align: left; }
    .message.sent { align-self: flex-end; flex-direction: row-reverse; }
    .message.sent .message-content { background-color: #F9F8F4; }
    .chat-footer { padding: 1rem 1.5rem; }
    .chat-locked-footer { text-align: center; background-color: #F9F8F4; color: #B7924F; font-weight: 500; font-size: 0.875rem; padding: 1.25rem; border-radius: 0.75rem; }
</style>
@endpush

<div class="chat-header">
    <div class="chat-group-title">
        <div>
            <span class="group-tag">Vip community</span>
            <h4>{{ $group->title }}</h4>
            <p>{{ optional($group->admin)->name }} • Coach</p>
        </div>
    </div>
    <div class="chat-search-icon"> <i data-lucide="search"></i> </div>
</div>
<div class="chat-body" id="chat-body">
    {{-- We loop normally as flex-direction: column-reverse will show the latest at the bottom --}}
    @forelse($group->messages as $message)
    <div class="message {{ $message->user_id == auth()->id() ? 'sent' : 'received' }}">
        @if($message->user_id != auth()->id())
        <img src="{{ optional($message->user)->image_url ?? asset('public/assets/img/author-nav.jpg') }}" class="avatar">
        @endif
        <div>
            <div class="message-content">
                <p>{{ $message->content }}</p>
            </div>
            <div class="message-time">{{ $message->created_at->format('h:i A') }}</div>
        </div>
        @if($message->user_id == auth()->id())
        <img src="{{ optional($message->user)->image_url ?? asset('public/assets/img/author-nav.jpg') }}" class="avatar">
        @endif
    </div>
    @empty
    <p>No messages yet.</p>
    @endforelse
</div>
<div class="chat-footer">
    @if($group->chat_mode == 'all_members')
        {{-- Show input form if all members can chat --}}
    @else
        <div class="chat-locked-footer">
            <p>Only admins can send messages</p>
        </div>
    @endif
</div>