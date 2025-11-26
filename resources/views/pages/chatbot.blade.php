@extends('layout.frontend')
@section('title', 'TCW Bot')

@push('styles')
<style>
    .chatbot-page { display: grid; grid-template-columns: 300px 1fr; height: 100vh; background-color: #1a2e29; /* Darker Green */ color: #fff; overflow: hidden; }
    
    /* History Sidebar */
    .history-sidebar { padding: 2rem; border-right: 1px solid rgba(255,255,255,0.1); display:flex; flex-direction:column; background-color: #244039; }
    .history-group { margin-bottom: 2rem; }
    .history-title { font-size: 0.8rem; font-weight: 500; color: #9ca3af; text-transform: uppercase; margin-bottom: 1rem; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 0.75rem; }
    .history-list { list-style: none; padding: 0; margin: 0; }
    .history-list li { margin-bottom: 0.75rem; }
    .history-list a { color: #d1d5db; text-decoration: none; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; display:block; }

    /* Main Chat Window */
    .chat-window { display: flex; flex-direction: column; height: 100%; position: relative; }
    .chat-messages { flex-grow: 1; overflow-y: auto; padding: 2rem; display: flex; flex-direction: column; }
    .welcome-message { text-align: center; margin: auto; }
    .welcome-icon { width: 80px; height: 80px; background: linear-gradient(135deg, #429E85, #36886A); border-radius: 50%; display: flex; justify-content: center; align-items: center; margin: 0 auto 1.5rem; }
    .welcome-message h1 { font-size: 2rem; font-weight: 700; }
    .welcome-message p { color: #9ca3af; }
    
    .message-bubble { max-width: 80%; padding: 1rem 1.5rem; border-radius: 1rem; margin-bottom: 1rem; line-height:1.6; }
    .message-bubble.user { background-color: rgba(255,255,255,0.1); align-self: flex-end; border-bottom-right-radius: 0.25rem; }
    .message-bubble.bot { background-color: transparent; align-self: flex-start; }
    .message-bubble.loading { display:flex; align-items:center; gap:0.5rem; }

    /* Chat Input Area */
    .chat-input-wrapper { padding: 2rem; }
    .chat-input-area { background-color: rgba(0,0,0,0.2); border-radius: 1.5rem; padding: 1rem 1.5rem; }
    .chat-input-area textarea { width: 100%; background: transparent; border: none; outline: none; color: #fff; font-size: 1rem; resize: none; }
    .chat-input-area textarea::placeholder { color: #9ca3af; }
    .input-actions { display: flex; justify-content: space-between; align-items: center; margin-top: 1rem; }
    .action-buttons { display: flex; align-items: center; gap: 0.5rem; }
    .action-buttons button { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: #fff; padding: 0.5rem 1rem; border-radius: 99px; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem; }
    .send-btn { background: #fff; color: #1a2e29; border-radius: 50%; width:40px; height:40px; display:flex; justify-content:center; align-items:center; border:none; cursor: pointer; }

    @media (max-width: 768px) {
        .chatbot-page { grid-template-columns: 1fr; }
        .history-sidebar { display: none; }
    }
</style>
@endpush

@section('content')
<div class="chatbot-page">
    <aside class="history-sidebar">
        <div class="history-group">
            <h4 class="history-title">Previous 10 Days</h4>
            <ul class="history-list"><li><a href="#">TCW Platform Subscriptions</a></li></ul>
        </div>
        <div class="history-group">
            <h4 class="history-title">Previous 30 Days</h4>
            <ul class="history-list">
                <li><a href="#">What programs are available?</a></li>
                <li><a href="#">How to make a reel?</a></li>
                <li><a href="#">Introduction to UI/UX</a></li>
                <li><a href="#">Payment method</a></li>
            </ul>
        </div>
    </aside>

    <main class="chat-window">
        <div class="chat-messages" id="chat-messages">
            <div class="welcome-message" id="welcome-message">
                <div class="welcome-icon"><i data-lucide="bot"></i></div>
                <h1>WELCOME TO TCW Bot</h1>
                <p>How can I help you today?</p>
            </div>
        </div>

        <div class="chat-input-wrapper">
            <div class="chat-input-area">
                <form id="chatbot-form">
                    <textarea name="prompt" placeholder="What do you want to know?" rows="1"></textarea>
                    <div class="input-actions">
                         <div class="action-buttons">
                            <button type="button"><i data-lucide="plus"></i></button>
                            <button type="button"><i data-lucide="search"></i> Search</button>
                            <button type="button"><i data-lucide="brain-circuit"></i> Think</button>
                        </div>
                        <button type="submit" class="send-btn"><i data-lucide="arrow-up"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('chatbot-form');
    const input = form.querySelector('textarea');
    const messagesContainer = document.getElementById('chat-messages');
    const welcomeMessage = document.getElementById('welcome-message');

    // Auto-resize textarea
    input.addEventListener('input', () => {
        input.style.height = 'auto';
        input.style.height = (input.scrollHeight) + 'px';
    });

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const prompt = input.value.trim();
        if (!prompt) return;

        // Hide welcome message if it's visible
        if (welcomeMessage) welcomeMessage.style.display = 'none';

        // Display user's question immediately
        appendMessage(prompt, 'user');
        input.value = '';
        input.style.height = 'auto';

        // =========================================================
        // ==================  تم التصحيح هنا  ==================
        // =========================================================
        // Show loading indicator with two separate classes
        const loadingBubble = appendMessage('...', 'bot', 'loading');

        try {
            const response = await fetch("{{ route('pages.chatbot.ask', app()->getLocale()) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ prompt: prompt })
            });
            
            const result = await response.json();
            
            if (!response.ok || !result.success) {
                throw new Error(result.error || 'An unknown error occurred.');
            }
            
            // Update the loading bubble with the real response
            loadingBubble.textContent = result.response;
            loadingBubble.classList.remove('loading');
            messagesContainer.scrollTop = messagesContainer.scrollHeight;

        } catch(error) {
            console.error('Chatbot error:', error);
            loadingBubble.textContent = 'Sorry, I encountered an error. Please try again.';
            loadingBubble.classList.remove('loading');
            loadingBubble.style.backgroundColor = '#fee2e2';
            loadingBubble.style.color = '#991b1b';
        }
    });

    // =========================================================
    // ===============  وتم التصحيح هنا أيضًا  =================
    // =========================================================
    function appendMessage(content, ...classes) {
        const bubble = document.createElement('div');
        // Add 'message-bubble' and any other provided classes
        bubble.classList.add('message-bubble', ...classes);
        bubble.textContent = content;
        messagesContainer.appendChild(bubble);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
        return bubble;
    }
});
</script>
@endpush