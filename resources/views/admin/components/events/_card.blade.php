<div class="event-card">
    <div class="event-card-header">
<span class="status-badge status-{{ $event->current_status }}">{{ ucfirst($event->current_status) }}</span>
<div class="action-container">
<button class="action-button"><i data-lucide="more-vertical"></i></button>   
<div class="action-dropdown">
                <button class="action-item edit-event-btn" data-id="{{ $event->id }}">
                    <i data-lucide="edit-2"></i> Edit
                </button>
                <form action="{{ route('events.destroy', ['language' => app()->getLocale(), 'event' => $event->id]) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="action-item delete">
                        <i data-lucide="trash-2"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="event-card-body">
        <div class="event-date">
            <p>{{ \Carbon\Carbon::parse($event->scheduled_at)->format('d M') }}</p>
            <span><i data-lucide="clock"></i> {{ \Carbon\Carbon::parse($event->starts_at)->format('h:i') }} - {{ \Carbon\Carbon::parse($event->ends_at)->format('h:i A') }}</span>
            <span><i data-lucide="video"></i> Zoom</span>
        </div>
        
        {{-- ===== NEW: The vertical divider line ===== --}}
        <div class="event-divider"></div>

        <div class="event-details">
            <h4>{{ $event->title }}</h4>
            <p>{{ Str::limit($event->description, 120) }}</p>
            <div class="user-info">
    <img src="{{ optional($event->instructor)->image_url }}" alt="{{ optional($event->instructor)->name }}" class="avatar">
    <div>
                    <span>{{ optional($event->instructor)->name ?? 'N/A' }}</span>
                    <small>Coach</small>
                </div>
            </div>
        </div>
    </div>
</div>