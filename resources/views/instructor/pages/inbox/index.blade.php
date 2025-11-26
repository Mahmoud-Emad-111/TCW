@extends('layout.instructor')
@section('title', 'Messages')

@push('styles')
<style>
    /* ======================================= */
    /* =========== Inbox Page Styling ========== */
    /* ======================================= */
    .messages-layout { display: grid; grid-template-columns: 380px 1fr; height: calc(100vh - 220px); gap: 1.5rem; }
    .conversations-panel, .chat-panel { background-color: #fff; border-radius: 1rem; display: flex; flex-direction: column; box-shadow: 0 4px 12px rgba(0,0,0,0.04); }

    /* Left Panel: Conversations */
    .panel-body { padding: 1.5rem; overflow-y: auto; }
    .members-section label, .messages-header label { font-size: 0.875rem; font-weight: 600; color: #64748b; margin-bottom: 0.75rem; display: block; }
    .member-avatars { display: flex; }
    .member-avatars img { width: 36px; height: 36px; border-radius: 50%; border: 2px solid white; margin-left: -10px; }
    .member-avatars img:first-child { margin-left: 0; }
    .messages-header { display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; }
    .message-count { background-color: #f1f5f9; color: #64748b; font-size: 0.75rem; font-weight: bold; padding: 0.2rem 0.6rem; border-radius: 6px; }
    .conversation-list { margin-top: 0.5rem; }
    .conversation-item-link { display: block; padding: 1rem; border-radius: 0.75rem; text-decoration: none; margin-bottom: 0.5rem; transition: background-color 0.2s ease; }
    .conversation-item-link:hover, .conversation-item-link.active { background-color: #f8fafc; }
    
    /* ======== CORRECTED STYLES ======== */
    .conversation-header { display: flex; justify-content: space-between; align-items: flex-start; }
    .user-info { display: flex; align-items: center; gap: 0.75rem; }
    .user-info img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; } /* Ensures round images */
    .user-info h4 { font-size: 1rem; font-weight: 600; margin: 0; color: #1e293b; }
    .user-info p { font-size: 0.875rem; color: #64748b; margin: 0; }
    .message-time { font-size: 0.75rem; color: #94a3b8; flex-shrink: 0; margin-left: 1rem; }
    .last-message { font-size: 0.875rem; color: #475569; margin-top: 0.5rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    /* ================================= */

    /* Right Panel: Chat */
    .chat-header { padding: 1.5rem; border-bottom: 1px solid #eef2f6; display: flex; justify-content: space-between; align-items: center; }
    .chat-header .user-info img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
    .call-btn { background-color: #1A202C; color: white; border: none; padding: 0.6rem 1.2rem; border-radius: 999px; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; cursor: pointer; }
    .chat-messages { flex-grow: 1; padding: 1.5rem; overflow-y: auto; display: flex; flex-direction: column; gap: 1.5rem; }
    .message-bubble { display: flex; align-items: flex-end; gap: 0.75rem; max-width: 70%; }
    .message-bubble .avatar { width: 32px; height: 32px; border-radius: 50%; }
    .message-content { padding: 0.75rem 1.25rem; border-radius: 1rem; }
    .message-bubble.received .message-content { background-color: #f1f5f9; color: var(--text-primary); border-top-left-radius: 0.25rem; }
    .message-bubble.sent .message-content { background-color: #FEF3C7; color: #92400E; border-top-right-radius: 0.25rem; }
    .chat-input-area { padding: 1rem 1.5rem; border-top: 1px solid #eef2f6; }
    .chat-input-area form { display: flex; align-items: center; gap: 1rem; background-color: #f8fafc; border-radius: 99px; padding: 0.5rem; }
    .chat-input-area input { flex-grow: 1; border: none; background: transparent; padding: 0.5rem; outline: none; }
    .input-actions button { background: none; border: none; cursor: pointer; color: #64748b; }
    .send-btn { background-color: #1A202C; color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; }
</style>
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<h1 class="page-title">Messages</h1>

<div class="messages-layout">
    {{-- Left Panel: List of Conversations --}}
    <div class="conversations-panel">
        @include('instructor.components.inbox._conversation-list')
    </div>

    {{-- Right Panel: Chat Window --}}
    <div class="chat-panel" id="chat-panel-container">
        @if($activeConversation)
            @include('instructor.components.inbox._chat-window')
        @else
            <div class="no-conversation-selected">
                <p>Select a conversation to start chatting</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const conversationLinks = document.querySelectorAll('.conversation-item-link');
    const chatPanelContainer = document.getElementById('chat-panel-container');

    // --- Function to load a conversation via AJAX ---
    const loadConversation = async (url, linkElement) => {
        // 1. Highlight the clicked conversation link
        document.querySelectorAll('.conversation-item-link.active').forEach(l => l.classList.remove('active'));
        if (linkElement) {
            linkElement.classList.add('active');
        }

        // 2. Show a loading spinner
        chatPanelContainer.innerHTML = `<div class="loading-chat"><div class="spinner"></div></div>`;
        
        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest' // Important for Laravel to know it's an AJAX request
                }
            });
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            // =========================================================
            // ==================  هذا هو الجزء الأهم  ==================
            // =========================================================
            // 3. Parse the JSON response and use the 'chat_window_html' key
            const result = await response.json(); 
            
            if (result.chat_window_html) {
                chatPanelContainer.innerHTML = result.chat_window_html;
            } else {
                throw new Error('chat_window_html not found in response');
            }
            // =========================================================

            // 4. Re-initialize icons and scroll to the bottom
            lucide.createIcons(); 
            const chatMessages = chatPanelContainer.querySelector('.chat-messages');
            if (chatMessages) {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

        } catch (error) {
            console.error('Failed to load conversation:', error);
            chatPanelContainer.innerHTML = `<div class="no-conversation-selected"><p>Error: Could not load messages.</p></div>`;
        }
    };

    // --- Attach event listeners to all conversation links ---
    conversationLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            loadConversation(this.href, this);
        });
    });

    // --- Send Message Logic (using event delegation) ---
    chatPanelContainer.addEventListener('submit', async function(e) {
        // We only care about form submissions inside the chat panel
        if (!e.target.matches('.chat-input-area')) return;

        e.preventDefault();

        const form = e.target;
        const input = form.querySelector('input[type="text"]');
        const messageContent = input.value.trim();
        
        if (messageContent === '') return;

        const conversationId = chatPanelContainer.querySelector('.chat-header').dataset.conversationId;
        const formAction = `{{ url(app()->getLocale()) }}/instructor/conversations/${conversationId}/messages`;
        
        try {
            const response = await fetch(formAction, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ content: messageContent })
            });
            if (!response.ok) throw new Error('Failed to send message');
            const result = await response.json();
            
            const chatMessages = chatPanelContainer.querySelector('.chat-messages');
            chatMessages.insertAdjacentHTML('beforeend', result.message_html);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            input.value = '';
            input.focus();
            
        } catch (error) {
            console.error('Send message error:', error);
            alert('Could not send the message.');
        }
    });

    // --- Initial scroll for the first loaded conversation ---
    const initialChatMessages = chatPanelContainer.querySelector('.chat-messages');
    if (initialChatMessages) {
        initialChatMessages.scrollTop = initialChatMessages.scrollHeight;
    }
});
</script>
@endpush