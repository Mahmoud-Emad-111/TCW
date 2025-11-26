{{-- resources/views/admin/components/settings/_chat-bot-content.blade.php --}}

@push('styles')
<style>
    /* =============================================== */
    /* ===        TABLE & GENERAL STYLES         === */
    /* =============================================== */
    .custom-table {
        width: 100%;
        border-collapse: collapse;
    }
    .custom-table th, .custom-table td {
        padding: 1rem 1.25rem; /* Increased padding */
        text-align: left;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .custom-table th {
        font-size: 0.75rem;
        font-weight: 600;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .custom-table tbody tr:last-child td {
        border-bottom: none;
    }
    .status-badge { padding: 4px 10px; border-radius: 99px; font-size: 0.75rem; font-weight: 600; }
    .status-published { background-color: #dcfce7; color: #16a34a; }
    .status-paused { background-color: #fee2e2; color: #dc2626; }

    /* =============================================== */
    /* ===     ACTION DROPDOWN (THREE DOTS) STYLES === */
    /* =============================================== */
    .action-dropdown {
        position: relative;
        display: inline-block;
    }
    .action-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: 0.25rem;
        color: #64748b;
    }
    .action-btn:hover {
        color: #1a202c;
    }
    .dropdown-menu {
        display: none; /* Hidden by default */
        position: absolute;
        right: 0;
        top: 100%;
        margin-top: 0.5rem;
        background: #fff;
        border-radius: 0.75rem;
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
        z-index: 10;
        width: 140px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        padding: 0.5rem 0;
    }
    .action-dropdown.open .dropdown-menu {
        display: block; /* Show when .open class is added */
    }
    .dropdown-menu a, .dropdown-menu button {
        display: block;
        width: 100%;
        padding: 0.75rem 1rem;
        text-align: left;
        background: none;
        border: none;
        cursor: pointer;
        font-size: 0.875rem;
        color: #334155;
        text-decoration: none;
    }
    .dropdown-menu a:hover, .dropdown-menu button:hover {
        background-color: #f8fafc;
    }
    .dropdown-menu .delete-btn {
        color: #dc2626;
    }

    /* =============================================== */
    /* ===          PAGINATION STYLES            === */
    /* =============================================== */
    .pagination-container {
        display: flex;
        justify-content: center; /* Center the pagination */
        padding: 2rem 1rem;
        border-top: 1px solid #f1f5f9;
    }
</style>
@endpush

<div class="card">
    <div class="content-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Chat Bot Questions</h2>
        {{-- You can add a button to create a new question here in the future --}}
        {{-- <a href="#" class="btn-new-shop">New Question</a> --}}
    </div>

    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>QUESTION</th>
                    <th>ANSWER</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($chatBotQuestions as $item)
                    <tr>
                        <td>{{ $item->question }}</td>
                        <td>{{ Str::limit($item->answer, 80) }}</td>
                        <td>
                            <span class="status-badge status-{{ $item->is_active ? 'published' : 'paused' }}">
                                {{ $item->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <div class="action-dropdown">
                                <button class="action-btn"><i data-lucide="more-horizontal"></i></button>
                                <div class="dropdown-menu">
                                    {{-- Future Edit and Delete buttons --}}
                                    <a href="#">Edit</a>
                                    <button class="delete-btn">Delete</button>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 2rem;">
                            No questions found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($chatBotQuestions->hasPages())
    <div class="pagination-container">
        {{ $chatBotQuestions->links('vendor.pagination.custom') }}
    </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Re-initialize Lucide icons ---
    lucide.createIcons();

    // --- Dropdown Logic for the table ---
    const tableArea = document.querySelector('.custom-table');
    if (tableArea) {
        // Event listener for opening dropdowns
        tableArea.addEventListener('click', function(e) {
            const actionBtn = e.target.closest('.action-dropdown .action-btn');
            if (actionBtn) {
                e.stopPropagation(); // Prevent the window click listener from firing immediately
                const dropdown = actionBtn.closest('.action-dropdown');
                
                // Close all other open dropdowns first
                document.querySelectorAll('.action-dropdown.open').forEach(openDropdown => {
                    if (openDropdown !== dropdown) {
                        openDropdown.classList.remove('open');
                    }
                });
                
                // Toggle the current dropdown
                dropdown.classList.toggle('open');
            }
        });

        // Global click listener to close dropdowns when clicking outside
        window.addEventListener('click', function() {
            document.querySelectorAll('.action-dropdown.open').forEach(dropdown => {
                dropdown.classList.remove('open');
            });
        });
    }
});
</script>
@endpush