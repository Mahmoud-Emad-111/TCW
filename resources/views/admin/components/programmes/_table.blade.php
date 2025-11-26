<style>
  /* ======================================= */
/* ====== Programmes Page Styling ====== */
/* ======================================= */

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.page-title {
    font-size: 1.75rem;
    font-weight: 600;
}

.btn-primary-outline {
    background-color: transparent;
    border: 1px solid #333;
    color: #333;
    border-radius: 999px; /* Pill shape */
    padding: 0.6rem 1.2rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
    transition: all 0.2s ease;
}
.btn-primary-outline:hover {
    background-color: #333;
    color: #fff;
}
.btn-primary-outline svg { width: 18px; height: 18px; }

.page-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}
.search-bar-wrapper { flex-grow: 1; max-width: 400px; }
.filter-tabs {
    display: flex;
    gap: 0.5rem;
    background-color: #F7FAFC;
    border-radius: 999px;
    padding: 0.25rem;
}
.filter-tabs a {
    text-decoration: none;
    color: var(--text-secondary);
    padding: 0.5rem 1.2rem;
    border-radius: 999px;
    font-weight: 500;
    transition: all 0.2s ease;
}
.filter-tabs a.active {
    background-color: var(--card-bg);
    color: var(--text-primary);
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.content-card {
    padding: 0.5rem; /* Internal padding for the card */
}

/* === NEW Custom Table Styling === */
.custom-table {
    width: 100%;
    border-collapse: collapse;
}

.custom-table th, .custom-table td {
    padding: 1.25rem 1rem;
    text-align: left;
    vertical-align: middle;
    white-space: nowrap;
    border-bottom: 1px solid #F1F5F9; /* Lighter border for rows */
}

.custom-table thead th {
    font-size: 0.8rem;
    font-weight: 500;
    color: #A0AEC0; /* Lighter grey for header */
    text-transform: uppercase;
    letter-spacing: 0.05em; /* Adds professional spacing */
    border-bottom: 1px solid #E2E8F0; /* Slightly darker border for header */
}

.custom-table tbody tr:last-child td {
    border-bottom: none; /* No border on the last row */
}

.custom-table tbody td {
    color: #4A5568; /* Softer text color */
    font-weight: 500;
}

.custom-table .programme-title {
    color: var(--text-primary);
    font-weight: 600;
}

.custom-table .user-info span {
    font-weight: 600;
    color: var(--text-primary);
}

.custom-table .user-info small { 
    color: #718096; /* Lighter color for the date */
    font-size: 0.8rem; 
    display: block; /* Make it appear on a new line */
}

/* === NEW Status Badges Styling === */
.status-badge {
    display: inline-block;
    padding: 0.3rem 0.8rem;
    border-radius: 999px;
    font-weight: 600;
    font-size: 0.8rem;
    text-align: center;
    min-width: 80px;
}

/* ======================================= */
/* ====== Action Dropdown Styling ====== */
/* ======================================= */
.action-cell {
    position: relative;
    text-align: right; /* Align button to the right */
}
.action-container {
    position: relative;
    display: inline-block;
}
.action-dropdown {
    display: none; /* Hidden by default */
    position: absolute;
    right: 100%;
    top: -10px; /* Adjust vertical position */
    margin-right: 10px;
    background-color: white;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    z-index: 100;
    width: 120px;
    overflow: hidden;
    padding: 0.25rem 0; /* Add some padding */
}
.action-dropdown.show {
    display: block; /* Show the dropdown */
}
.action-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    width: 100%;
    padding: 0.6rem 1rem;
    border: none;
    background: none;
    text-align: left;
    cursor: pointer;
    font-size: 0.9rem;
    color: var(--text-primary);
}
.action-item:hover {
    background-color: #f7f7f7;
}
.action-item svg { /* Target SVG for icons */
    width: 16px;
    height: 16px;
    color: #718096;
    stroke-width: 2;
}
.action-item.delete {
    color: var(--logout-text);
}
.action-item.delete svg {
    color: var(--logout-text);
}
.status-badge.status-active { background-color: #E6FFFA; color: #2F855A; }
.status-badge.status-ongoing { background-color: #FFFBEB; color: #B7791F; }
.status-badge.status-paused { background-color: #FFF5F5; color: #C53030; }

</style>
<div class="table-responsive">
    <table class="custom-table">
        <thead>
            <tr>
                <th>CREATION DATE</th>
                <th>PROGRAMME TITLE</th>
                <th>INSTRUCTOR NAME & START DATE</th>
                <th>END DATE</th>
                <th>MAX SEATS</th>
                <th>AVAILABLE SEATS</th>
                <th>STATUS</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($programmes as $programme)
                <tr>
                    <td>{{ $programme->created_at->format('j/n/Y') }}</td>
                    <td class="programme-title">{{ $programme->title }}</td>
                    <td>
                        <div class="user-info">
    {{-- ======== التعديل هنا ======== --}}
    <img src="{{ optional($programme->instructor)->image_url }}" alt="avatar" class="avatar">
    {{-- ============================ --}}
    <div>
        <span>{{ optional($programme->instructor)->name ?? 'N/A' }}</span>
        <small>{{ $programme->created_at->format('j/n/Y') }}</small>
    </div>
</div>
                    </td>
                    <td>25/5/2025</td> {{-- Placeholder --}}
                    <td>{{ optional($programme->seat)->total_seats ?? 'N/A' }}</td>
                    <td>{{ optional($programme->seat)->available_seats ?? 'N/A' }}</td>
                    <td>
                        @php
                            $status = $programme->status;
                            $statusText = 'Ongoing'; $statusClass = 'status-ongoing';
                            if ($status == 1) { $statusText = 'Active'; $statusClass = 'status-active'; } 
                            elseif ($status == 0) { $statusText = 'Paused'; $statusClass = 'status-paused'; }
                        @endphp
                        <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                    </td>
                    <td class="action-cell">
                        {{-- =============================================== --}}
                        {{-- ========= NEW: Action Dropdown HTML ========== --}}
                        {{-- =============================================== --}}
                        <div class="action-container">
                            <button class="action-button"><i data-lucide="more-horizontal"></i></button>
                            <div class="action-dropdown">
                                {{-- Edit Button --}}
                                <button class="action-item edit-programme-btn" data-id="{{ $programme->id }}">
                                    <i data-lucide="edit-2"></i> Edit
                                </button>
                                    <a href="{{ route('programme.show', ['language' => app()->getLocale(), 'programme' => $programme->id]) }}" class="action-item">
        <i data-lucide="eye"></i> Details
    </a>
                                {{-- Delete Button --}}
                                <form action="{{ route('course.remove_course', ['language' => app()->getLocale(), 'course' => $programme->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this programme?');">
                                    @csrf
                                    @method('GET') {{-- As per your route definition --}}
                                    <button type="submit" class="action-item delete">
                                        <i data-lucide="trash-2"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 2rem;">No Programmes Found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>