<div class="action-container">
    <button class="action-button"><i data-lucide="more-horizontal"></i></button>
    <div class="action-dropdown">
<a href="{{ route('users.show', ['language' => app()->getLocale(), 'user' => $type === 'mentor' ? $user->user_id : $user->id]) }}" class="action-item">
    <i data-lucide="eye"></i> Details
</a>
<button class="action-item edit-user-btn"
        data-id="{{ $type === 'mentor' ? $user->user_id : $user->id }}"
        data-type="{{ $type }}">
    <i data-lucide="edit-2"></i> Edit
</button>
        <form action="{{ route('users.destroy', ['language' => app()->getLocale(), 'id' => $user->id]) }}" method="POST" onsubmit="return confirm('Are you sure?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="action-item delete">
                <i data-lucide="trash-2"></i> Delete
            </button>
        </form>
    </div>
</div>