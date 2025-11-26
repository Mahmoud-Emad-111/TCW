@extends('layout.instructor')
@section('title', 'Master Mind')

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
<h1 class="page-title">Master Mind</h1>

<div class="chat-page">
    <div class="groups-sidebar">
        <div class="sidebar-header">
            <h3>Groups <span>{{ $allGroups->count() }}</span></h3>
        </div>
        <div class="groups-list">
            @foreach($allGroups as $item)
                {{-- الآن المقارنة صحيحة لأن $group موجود --}}
                <a href="{{ route('instructor.master-mind.show', [app()->getLocale(), $item->id]) }}" class="group-item {{ $group && $item->id == $group->id ? 'active' : '' }}">
                    <div class="group-info">
                        <h4>{{ $item->title }}</h4>
                        <div class="group-meta">
                            {{-- استخدم آخر رسالة لتحديد الوقت --}}
                            <span class="time">{{ $item->messages->first()?->created_at?->diffForHumans() }}</span>
                        </div>
                    </div>
                    <p>{{ optional($item->admin)->name }} • Coach</p>
                    <div class="group-desc">
                         <p>{{ Str::limit(optional($item->messages->first())->content, 40) }}</p>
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
        @if($group)
            @include('instructor.pages.master_mind._chat_window', ['group' => $group])
        @else
            <div class="no-conversation-selected">
                <p>You are not a part of any group yet.</p>
            </div>
        @endif
    </div>
</div>
@endsection