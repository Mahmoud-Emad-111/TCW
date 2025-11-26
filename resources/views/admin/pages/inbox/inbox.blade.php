@extends('layout.new_app')

@section('title', 'Inbox')

@section('content')

<style>
    /* ======================================= */
/* =========== Inbox Page Styling ========== */
/* ======================================= */
.messages-layout { display: grid; grid-template-columns: 350px 1fr; height: calc(100vh - 150px); /* Adjust height based on your header/footer */ }
.conversations-panel, .chat-panel { background-color: var(--card-bg); border-radius: 16px; display: flex; flex-direction: column; }
.conversations-panel { border: 1px solid var(--border-color); }
.chat-panel { margin-left: 1.5rem; }

/* Left Panel: Conversations */
.panel-header { padding: 1.5rem; border-bottom: 1px solid var(--border-color); }
.panel-header h3 { font-size: 1.5rem; font-weight: 600; }
.panel-body { padding: 1.5rem; overflow-y: auto; }
.members-section label, .messages-header label { font-size: 0.9rem; font-weight: 600; color: var(--text-secondary); margin-bottom: 0.75rem; display: block; }
.member-avatars { display: flex; }
.member-avatars img { width: 36px; height: 36px; border-radius: 50%; border: 2px solid white; margin-left: -10px; }
.member-avatars img:first-child { margin-left: 0; }
.messages-header { display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; }
.message-count { background-color: #FEE2E2; color: #991B1B; font-size: 0.75rem; font-weight: bold; padding: 0.2rem 0.5rem; border-radius: 6px; }
.conversation-list { margin-top: 0.5rem; }
.conversation-item-link { display: block; padding: 1rem; border-radius: 12px; text-decoration: none; margin-bottom: 0.5rem; transition: background-color 0.2s ease; }
.conversation-item-link:hover, .conversation-item-link.active { background-color: #F7FAFC; }
.conversation-item { display: flex; justify-content: space-between; align-items: flex-start; }
.conversation-item .user-info { gap: 0.75rem; }
.message-time { font-size: 0.8rem; color: var(--text-secondary); }
.last-message { font-size: 0.9rem; color: #718096; margin-top: 0.5rem; }

/* Right Panel: Chat */
.chat-header { padding: 1.5rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; }
.chat-header .user-info { gap: 0.75rem; font-weight: 600; }
.call-btn { background-color: #1A202C; color: white; border: none; padding: 0.6rem 1.2rem; border-radius: 999px; font-weight: 600; display: flex; align-items: center; gap: 0.5rem; cursor: pointer; }
.chat-messages { flex-grow: 1; padding: 1.5rem; overflow-y: auto; display: flex; flex-direction: column; gap: 1rem; }
.message-bubble { display: flex; gap: 0.75rem; max-width: 70%; }
.message-bubble .avatar { width: 36px; height: 36px; border-radius: 50%; align-self: flex-end; }
.message-content { padding: 0.75rem 1rem; border-radius: 12px; }
.message-content p { margin: 0 0 0.25rem 0; line-height: 1.5; }
.message-bubble.received { align-self: flex-start; }
.message-bubble.received .message-content { background-color: #F1F5F9; color: var(--text-primary); }
.message-bubble.sent { align-self: flex-end; }
.message-bubble.sent .message-content { background-color: #FEF3C7; color: #92400E; }
.chat-input-area { padding: 1.5rem; border-top: 1px solid var(--border-color); display: flex; align-items: center; gap: 1rem; }
.chat-input-area input { flex-grow: 1; border: 1px solid #E2E8F0; padding: 0.8rem 1rem; border-radius: 999px; }
.input-actions button { background: none; border: none; cursor: pointer; color: var(--text-secondary); }
.send-btn { background-color: #1A202C; color: white; border-radius: 999px; padding: 0.7rem 1.5rem; }
.no-conversation-selected, .loading-chat { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: var(--text-secondary); }
.spinner { width: 48px; height: 48px; border: 5px solid #f3f3f3; border-radius: 50%; border-top: 5px solid var(--active-text); width: 48px; height: 48px; animation: spin 1s linear infinite; }
@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

.member-avatars .avatar-wrapper {
    position: relative;
    display: inline-block;
}
.member-avatars img {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 2px solid white;
    margin-left: -10px;
}
.online-indicator {
    position: absolute;
    bottom: 2px;
    right: 0;
    width: 10px;
    height: 10px;
    background-color: #16a34a; /* Green */
    border-radius: 50%;
    border: 2px solid white;
}

</style>
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<div class="messages-layout">
    {{-- Left Panel: List of Conversations --}}
    <div class="conversations-panel">
        @include('admin.components.inbox._conversation-list')
    </div>

    {{-- Right Panel: Chat Window --}}
    <div class="chat-panel" id="chat-panel-container">
        @if($activeConversation)
            @include('admin.components.inbox._chat-window')
        @else
            <div class="no-conversation-selected">
                <i data-lucide="message-square"></i>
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

    // --- Function to handle AJAX request for showing a conversation ---
    async function loadConversation(url, linkElement) {
        // Highlight the active conversation
        document.querySelectorAll('.conversation-item-link.active').forEach(l => l.classList.remove('active'));
        if(linkElement) linkElement.classList.add('active');

        // Show a loading state
        chatPanelContainer.innerHTML = `<div class="loading-chat"><div class="spinner"></div></div>`;
        
        try {
            const response = await fetch(url);
            if (!response.ok) throw new Error('Network response was not ok');
            const result = await response.json();
            
            chatPanelContainer.innerHTML = result.chat_window_html;
            lucide.createIcons(); // Re-render icons in the new content
            
            const chatMessages = chatPanelContainer.querySelector('.chat-messages');
            if (chatMessages) {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        } catch (error) {
            console.error('Failed to load conversation:', error);
            chatPanelContainer.innerHTML = `<div class="no-conversation-selected"><p>Failed to load messages.</p></div>`;
        }
    }

    // --- Attach event listeners to conversation links ---
    conversationLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            loadConversation(this.href, this);
        });
    });

    // =========================================================
    // ========= NEW: Send Message Logic (Event Delegation) ====
    // =========================================================
    chatPanelContainer.addEventListener('click', async function(e) {
        // We only care about clicks on the send button
        const sendButton = e.target.closest('.send-btn');
        if (!sendButton) return;

        e.preventDefault(); // Prevent any default form submission

        const form = sendButton.closest('.chat-input-area');
        const input = form.querySelector('input[type="text"]');
        const messageContent = input.value.trim();
        
        if (messageContent === '') return;

        // Find the conversation ID from the header
        const conversationId = chatPanelContainer.querySelector('.chat-header').dataset.conversationId;
        const formAction = `{{ url(app()->getLocale()) }}/admin/inbox/${conversationId}/messages`;
        
        try {
            const response = await fetch(formAction, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' // IMPORTANT for Laravel POST requests
                },
                body: JSON.stringify({ content: messageContent })
            });
            if (!response.ok) throw new Error('Failed to send message');
            const result = await response.json();
            
            // Append the new message bubble and scroll down
            const chatMessages = chatPanelContainer.querySelector('.chat-messages');
            chatMessages.insertAdjacentHTML('beforeend', result.message_html);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            input.value = ''; // Clear the input
            input.focus();
            
        } catch (error) {
            console.error('Send message error:', error);
            alert('Could not send the message.');
        }
    });

    // Initial load for the first conversation's messages
    const firstActiveLink = document.querySelector('.conversation-item-link.active');
    if (firstActiveLink) {
        // We don't need to load it again via AJAX on the first page load,
        // but we need to ensure the scroll is at the bottom.
        const chatMessages = chatPanelContainer.querySelector('.chat-messages');
        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    }

});
</script>
@endpush