@extends('layout.student')
@section('title', 'Master Mind')

@push('styles')
<style>
    .master-mind-page { background-color: #F9FAFB; padding: 2rem; }
    .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem; }
    .search-bar { display: flex; align-items: center; background-color: #fff; border: 1px solid #eef2f6; border-radius: 0.75rem; padding: 0.75rem 1rem; flex-grow: 1; }
    .search-bar input { border: none; outline: none; width: 100%; margin-left: 0.75rem; font-size: 1rem; }
    .filter-btn { margin-left: 1rem; padding: 0.75rem; border: 1px solid #eef2f6; background-color: #fff; border-radius: 0.75rem; cursor: pointer; }
    .page-title { font-size: 2rem; font-weight: 700; color: #1a202c; margin-bottom: 1.5rem; }

    .chat-layout-card {
        display: grid;
        grid-template-columns: 380px 1fr;
        height: calc(100vh - 220px);
        background-color: #fff;
        border-radius: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        overflow: hidden;
    }
    
    /* Floating AI Button */
    .ai-chat-btn {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        width: 60px;
        height: 60px;
        background-color: #36886A; /* Dark Green */
        border-radius: 50%;
        border: none;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        cursor: pointer;
        z-index: 1000;
    }
</style>
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<div class="master-mind-page">


    <h1 class="page-title">Master mind</h1>

    <div class="chat-layout-card">
        {{-- Left Sidebar with Groups --}}
        <aside class="groups-sidebar">
            @include('student.pages.master_mind._sidebar_groups', ['groups' => $allGroups, 'activeGroup' => $group])
        </aside>

        {{-- Main Chat Window --}}
        <main class="chat-main">
            @if($group)
                @include('student.pages.master_mind._chat_window', ['group' => $group])
            @else
                <div class="no-conversation-selected">
                    <p>You are not a member of any Master Mind group yet.</p>
                </div>
            @endif
        </main>
    </div>
    
    <button class="ai-chat-btn">
        {{-- Paste your AI Bot SVG icon here or use Lucide --}}
        <i data-lucide="bot" style="color: #fff;"></i> 
    </button>
</div>
@endsection