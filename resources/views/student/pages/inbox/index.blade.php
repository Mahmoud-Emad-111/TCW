@extends('layout.student')
@section('title', 'Messages')

@push('styles')
<style>
    .messages-page { background-color: #F9FAFB; padding: 2rem; }
    .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem; }
    .search-bar { display: flex; align-items: center; background-color: #fff; border: 1px solid #eef2f6; border-radius: 0.75rem; padding: 0.75rem 1rem; flex-grow: 1; }
    .search-bar input { border: none; outline: none; width: 100%; margin-left: 0.75rem; font-size: 1rem; }
    .filter-btn { margin-left: 1rem; padding: 0.75rem; border: 1px solid #eef2f6; background-color: #fff; border-radius: 0.75rem; cursor: pointer; }
    .page-title { font-size: 2rem; font-weight: 700; color: #1a202c; margin-bottom: 1.5rem; }

 .conversations-panel { border-right: 1px solid #f0f0f0; display: flex; flex-direction: column; background-color: #fff; border-radius: 1.5rem 0 0 1.5rem; }
    .panel-body { padding: 1.5rem; overflow-y: auto; }
    .members-section label, .messages-header label { font-size: 0.875rem; font-weight: 600; color: #1a202c; margin-bottom: 0.75rem; }
    
      .messages-layout { display: grid; grid-template-columns: 380px 1fr; height: calc(100vh - 220px); background-color: #fff; border-radius: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.04); }
      
       @media (max-width: 991px) {
        .messages-layout {
            grid-template-columns: 1fr; /* Stack sidebar and chat on top of each other */
            height: auto; /* Allow content to determine height */
        }
        .conversations-panel {
            border-right: none;
            border-bottom: 1px solid #f0f0f0;
            display: block; /* Default display */
        }
        .chat-panel {
            /* On mobile, only the chat window of the active conversation is shown */
            /* We will control this with JavaScript */
        }
        /* Style for when a conversation is selected on mobile */
        .messages-layout.chat-active .conversations-panel {
            display: none;
        }
        .messages-layout.chat-active .chat-panel {
            display: flex;
        }
        .chat-header .back-btn {
            display: none; /* Hidden by default */
        }
        .messages-layout.chat-active .chat-header .back-btn {
            display: inline-flex; /* Show back button in active chat */
        }
    }
</style>
@endpush

@section('content')
<div class="messages-page">
 
 <div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
    <h1 class="page-title">Messages</h1>

    <div class="messages-layout">
        {{-- Left Sidebar with Conversations --}}
        <aside class="conversations-panel">
            @include('student.components.inbox._conversation-list')
        </aside>

        {{-- Main Chat Window --}}
        <main class="chat-panel" id="chat-panel-container">
    @if($activeConversation)
        {{-- ======================================================= --}}
        {{-- ==================  تم التصحيح هنا  ================== --}}
        {{-- ======================================================= --}}
  @include('student.components.inbox._chat-window', [
    'conversation' => $activeConversation, // <-- Use 'conversation' as the key
    'messages' => $messages,
    'studentId' => $studentId
])
    @else
        <div class="no-conversation-selected">
            <p>Select a conversation to start chatting</p>
        </div>
    @endif
</main>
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
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            // =========================================================
            // ==================  هذا هو الجزء المصحح  ==================
            // =========================================================
            const result = await response.json(); 
            
            if (result.chat_window_html) {
                chatPanelContainer.innerHTML = result.chat_window_html;
            } else {
                throw new Error('chat_window_html key not found in JSON response');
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

    // --- Send Message Logic (using event delegation for forms) ---
    chatPanelContainer.addEventListener('submit', async function(e) {
        if (!e.target.matches('.chat-input-area')) return;

        e.preventDefault();

        const form = e.target;
        const input = form.querySelector('input[name="content"]');
        const sendButton = form.querySelector('button[type="submit"]');
        const messageContent = input.value.trim();
        
        if (messageContent === '') return;

        // Disable form while sending
        input.disabled = true;
        sendButton.disabled = true;
        
        try {
            const response = await fetch(form.action, {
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
            
        } catch (error) {
            console.error('Send message error:', error);
            alert('Could not send the message.');
        } finally {
            // Re-enable form
            input.disabled = false;
            sendButton.disabled = false;
            input.focus();
        }
    });

    // --- Initial scroll for the first loaded conversation ---
    const initialChatMessages = chatPanelContainer.querySelector('.chat-messages');
    if (initialChatMessages) {
        initialChatMessages.scrollTop = initialChatMessages.scrollHeight;
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const messagesLayout = document.getElementById('messagesLayout');
    
    // --- Responsive Logic ---
    function handleResponsiveChatView() {
        if (window.innerWidth <= 991) {
            // When a conversation link is clicked, hide the list and show the chat
            document.querySelectorAll('.conversation-item-link').forEach(link => {
                link.addEventListener('click', () => {
                    messagesLayout.classList.add('chat-active');
                });
            });

            // When the back button (inside the chat window) is clicked, do the opposite
            messagesLayout.addEventListener('click', e => {
                if (e.target.closest('.back-btn')) {
                    messagesLayout.classList.remove('chat-active');
                }
            });
        }
    }

    // Run the logic on page load and on window resize
    handleResponsiveChatView();
    window.addEventListener('resize', handleResponsiveChatView);

    // ... (Your existing correct AJAX and send message logic) ...
});
</script>
@endpush