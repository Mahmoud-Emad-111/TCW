@push('styles')
<style>
    .groups-sidebar { border-right: 1px solid #f0f0f0; display: flex; flex-direction: column; background-color: #fcfcfc; }
    .sidebar-header { padding: 1.5rem; }
    .sidebar-header h3 { font-size: 1.125rem; font-weight: 600; color: #1a202c; display: flex; align-items: center; gap: 0.5rem; }
    .sidebar-header span { background-color: #f0f0f0; padding: 0.1rem 0.6rem; border-radius: 0.5rem; font-size: 0.8rem; color: #718096; }
    .groups-list { flex-grow: 1; overflow-y: auto; padding: 0 1rem 1rem; }
    .group-item { display: block; padding: 1.25rem; border-radius: 1rem; cursor: pointer; border: 1px solid transparent; text-decoration: none; color: inherit; margin-bottom: 0.75rem; }
    .group-item:hover { background-color: #f7f7f7; }
    .group-item.active { background-color: #fff; border-color: #f0f0f0; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
    .group-tag { display: inline-block; background-color: #FEF3C7; color: #92400E; font-size: 0.7rem; font-weight: 600; padding: 2px 8px; border-radius: 4px; margin-bottom: 0.75rem; }
    .group-header { display: flex; justify-content: space-between; align-items: flex-start; }
    .group-header h4 { font-weight: 600; font-size: 1rem; margin-bottom: 0.25rem; }
    .group-meta .time { font-size: 0.75rem; color: #a0aec0; }
    .group-coach { font-size: 0.875rem; color: #718096; margin-bottom: 0.75rem; }
    .group-last-message { font-size: 0.875rem; color: #4a5568; margin-bottom: 0.75rem; }
    .group-members-preview { display: flex; align-items:center; }
    .group-members-preview img { width: 24px; height: 24px; border-radius: 50%; border: 2px solid #fff; margin-left: -8px; }
    .group-members-preview .more-members { font-size: 0.75rem; color: #64748b; margin-left: 12px; }
</style>
@endpush

<div class="sidebar-header">
    <h3>Groups <span>{{ $groups->count() }}</span></h3>
</div>
<div class="groups-list">
    @forelse($groups as $item)
    <a href="{{ route('student.master-mind.show', [app()->getLocale(), $item->id]) }}" class="group-item {{ $activeGroup && $item->id == $activeGroup->id ? 'active' : '' }}">
        <span class="group-tag">Vip community</span> {{-- This is static, you may need a 'type' column in DB --}}
        <div class="group-header">
            <h4>{{ $item->title }}</h4>
            <div class="group-meta">
                <span class="time">{{ $item->messages->first()?->created_at?->diffForHumans() }}</span>
            </div>
        </div>
        <p class="group-coach">{{ optional($item->admin)->name }} • Coach</p>
        <p class="group-last-message">{{ Str::limit(optional($item->messages->first())->content, 45) }}</p>
        <div class="group-members-preview">
            @foreach($item->members->take(4) as $member)
                <img src="{{ $member->image_url ?? asset('public/assets/img/author-nav.jpg') }}" title="{{ $member->name }}">
            @endforeach
            @if($item->members->count() > 4)
                <span class="more-members">+{{ $item->members->count() - 4 }}</span>
            @endif
        </div>
    </a>
    @empty
    <p>No groups found.</p>
    @endforelse
</div>