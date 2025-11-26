@push('styles')
<style>
    .chatbot-settings-card .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 1.5rem;
    }
    .chatbot-settings-card .card-body h4 {
        font-size: 1.125rem;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 1.5rem;
    }
    
    /* Custom Toggle Switch */
    .toggle-switch { position: relative; display: inline-block; width: 44px; height: 24px; }
    .toggle-switch input { opacity: 0; width: 0; height: 0; }
    .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 34px; }
    .slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
    input:checked + .slider { background-color: #B7924F; }
    input:checked + .slider:before { transform: translateX(20px); }

    /* Common Questions List */
    .common-question-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .common-question-item p { margin: 0; font-weight: 500; color: #334155; }
    
    /* Upload Area */
    .upload-form { margin-top: 2rem; }
    .upload-area {
        border: 2px dashed #e2e8f0;
        border-radius: 0.75rem;
        padding: 2rem;
        text-align: center;
        cursor: pointer;
    }
    .upload-area i { color: #94a3b8; margin-bottom: 0.5rem; }
    .upload-area p { font-weight: 500; color: #64748b; }
</style>
@endpush

<div class="card chatbot-settings-card">
    <div class="card-header">
        <h3 class="form-section-title">Chat Bot</h3>
        <label class="toggle-switch">
            <input type="checkbox" role="switch" id="chatbot-status" checked>
            <span class="slider"></span>
        </label>
    </div>
    <div class="card-body">
        <h4>Common questions</h4>
        <div class="questions-list">
            @forelse($chatBotQuestions as $question)
            <div class="common-question-item">
                <p>{{ $question->question }}</p>
                <div class="action-dropdown">
                    <button class="action-btn"><i data-lucide="more-horizontal"></i></button>
                    <div class="dropdown-menu">
                        <form action="{{ route('settings.chatbot.destroy', ['language' => app()->getLocale(), 'question' => $question->id]) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="delete-btn">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <p>No common questions added yet.</p>
            @endforelse
        </div>

        <form action="{{ route('settings.chatbot.store', app()->getLocale()) }}" method="POST" class="upload-form">
            @csrf
            <div class="upload-area">
                <i data-lucide="upload"></i>
                <p>Upload files</p>
                {{-- Add a hidden file input if you want this to be clickable --}}
                <input type="file" style="display:none;">
            </div>
            {{-- This form needs an input field for the question --}}
            <div class="input-group mt-3">
                <input type="text" name="question" class="form-control" placeholder="Add a new common question..." required>
                <button class="btn-save" type="submit">Add</button>
            </div>
        </form>
    </div>
</div>