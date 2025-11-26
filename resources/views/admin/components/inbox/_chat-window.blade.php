<style>
    /* ======================================= */
/* ====== Chat Input Area Styling ======== */
/* ======================================= */

/* الحاوية الرئيسية لمنطقة الإدخال */
.chat-input-area {
    display: flex; /* لترتيب العناصر أفقيًا */
    align-items: center; /* لمحاذاة العناصر عموديًا في المنتصف */
    padding: 8px 12px; /* هوامش داخلية */
    background-color: #f7fafc; /* لون خلفية رمادي فاتح جدًا */
    border: 1px solid #e2e8f0; /* حدود رمادية فاتحة */
    border-radius: 999px; /* يجعل الحاوية مستديرة الأطراف (شكل كبسولة) */
    margin: 1rem; /* هامش خارجي لإبعاده عن حواف الصفحة */
}

/* حقل إدخال النص */
.chat-input-area .message-input {
    flex-grow: 1; /* يجعل حقل الإدخال يأخذ كل المساحة المتاحة */
    border: none; /* إزالة الحدود */
    background: transparent; /* إزالة الخلفية */
    outline: none; /* إزالة الإطار الأزرق عند التركيز (focus) */
    font-size: 1rem; /* حجم الخط */
    padding: 8px; /* هامش داخلي بسيط */
    color: #4A5568; /* لون النص */
}

/* حاوية الأزرار على اليمين */
.chat-input-area .input-actions {
    display: flex;
    align-items: center;
    gap: 8px; /* مسافة بين الأزرار */
}

/* أزرار الأيقونات (الإيموجي والمرفقات) */
.chat-input-area .icon-btn {
    background: none;
    border: none;
    cursor: pointer;
    padding: 8px;
    color: #718096; /* لون الأيقونات رمادي */
    display: flex;
    align-items: center;
    justify-content: center;
}
.chat-input-area .icon-btn:hover {
    color: #2d3748; /* تغيير لون الأيقونة عند تمرير الماوس */
}

/* ======================================= */
/* ======  Send Now Button Styling  ====== */
/* ======================================= */
.chat-input-area .send-btn {
    background-color: #1a202c; /* لون الخلفية أسود */
    color: #ffffff; /* لون النص أبيض */
    font-weight: 600; /* خط عريض */
    border: none; /* إزالة الحدود */
    border-radius: 999px; /* يجعله مستدير الأطراف (شكل كبسولة) */
    padding: 10px 20px; /* هوامش داخلية (عمودي وأفقي) */
    cursor: pointer;
    transition: background-color 0.2s ease; /* تأثير انتقال ناعم */
}

.chat-input-area .send-btn:hover {
    background-color: #2d3748; /* تغيير لون الخلفية قليلاً عند تمرير الماوس */
}
</style>

@php
    $otherUser = $activeConversation->user_one == $adminId ? $activeConversation->userTwo : $activeConversation->userOne;
@endphp
<div class="chat-header" data-conversation-id="{{ $activeConversation->id }}">
        <div class="user-info">
        <img src="{{ asset('public/assets/img/author-nav.jpg') }}" alt="avatar" class="avatar">
        <span class="user-name">{{ optional($otherUser)->name }}</span>
    </div>
</div>

<div class="chat-messages">
    @foreach($messages->reverse() as $message)
        <div class="message-bubble {{ $message->sender_id == $adminId ? 'sent' : 'received' }}">
            @if($message->sender_id != $adminId)
                <img src="{{ asset('public/assets/img/author-nav.jpg') }}" alt="avatar" class="avatar">
            @endif
            <div class="message-content">
                <p>{{ $message->content }}</p>
                <span class="message-time">{{ $message->created_at->format('h:i A') }}</span>
            </div>
        </div>
    @endforeach
</div>

<div class="chat-input-area">
    <input type="text" class="message-input" placeholder="Type a message">
    <div class="input-actions">
        <button class="icon-btn"><i data-lucide="smile"></i></button>
        <button class="send-btn">Send now</button>
    </div>
</div>