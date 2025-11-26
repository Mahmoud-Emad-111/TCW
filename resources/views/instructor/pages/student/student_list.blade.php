@extends('layout.instructor')
@section('title', 'Users')

@push('styles')
<style>
    .page-container { background-color: #F9FAFB; padding: 2rem; }
    
    /* Search and Header */
    .page-search-bar { display: flex; align-items: center; background-color: #fff; border: 1px solid #eef2f6; border-radius: 0.75rem; padding: 0.75rem 1rem; margin-bottom: 2rem; }
    .page-search-bar input { border: none; outline: none; width: 100%; margin-left: 0.75rem; font-size: 1rem; }
    .page-header h1 { font-size: 2rem; font-weight: 700; color: #1a202c; margin-bottom: 1.5rem; }

    /* Table Container Card */
    .table-card { background-color: #fff; border-radius: 1.25rem; box-shadow: 0 4px 12px rgba(0,0,0,0.04); }
    .table-container { padding: 0.5rem 1.5rem; overflow-x: auto; }
    table { width: 100%; border-collapse: separate; border-spacing: 0; }
    th { color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid #f1f5f9; padding: 1rem 0; text-align: left; white-space: nowrap; }
    td { padding: 1.25rem 0; border-bottom: 1px solid #f1f5f9; vertical-align: middle; font-weight: 500; color: #2d3748; white-space: nowrap; }
    tr:last-child td { border-bottom: none; }
    
    /* Cell Styles */
    .user-cell { display: flex; align-items: center; gap: 0.75rem; }
    .user-cell img { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
    .user-cell .user-name { font-weight: 600; color: #1a202c; }
    .user-cell .user-email { font-size: 0.8rem; color: #64748b; }
    .progress-cell { font-weight: 600; }

    /* Status Badges */
    .status-badge { padding: 4px 12px; border-radius: 99px; font-size: 0.75rem; font-weight: 600; text-align: center; }
    .status-active { background-color: #dcfce7; color: #16a34a; }
    .status-inactive { background-color: #fee2e2; color: #dc2626; }

    /* Actions */
    .actions-cell { display: flex; align-items: center; gap: 0.75rem; }
    .btn-send-message { background-color: #fff; border: 1px solid #e2e8f0; padding: 0.5rem 1rem; border-radius: 99px; text-decoration: none; color: #334155; font-weight: 500; font-size: 0.875rem; }
    .action-dropdown { position: relative; }
    .action-btn { background: none; border: none; cursor: pointer; color: #94a3b8; }
    .dropdown-menu { display: none; /* ... (styles from previous answers) ... */ }
    
    /* Footer & Pagination */
    .table-footer { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem; font-size: 0.875rem; color: #64748b; }
    /* ... (pagination nav styles from previous answers) ... */
</style>
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<div class="page-container">

    <div class="page-header">
        <h1>Users</h1>
    </div>

    <div class="table-card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>USER NAME</th>
                        <th>PROGRAMME TITLE</th>
                        <th>START DATE</th>
                        <th>END DATE</th>
                        <th>STATUS</th>
                        <th>PROGRESS PERCENTAGE</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enrollments as $enrollment)
                    <tr>
                        <td>
                            <div class="user-cell">
                                <img src="{{ optional($enrollment->student)->image_url ?? asset('public/assets/img/author-nav.jpg') }}" alt="">
                                <div>
                                    <span class="user-name">{{ optional($enrollment->student)->name }}</span>
                                    <span class="user-email">{{ optional($enrollment->student)->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td>{{ optional($enrollment->course)->title }}</td>
                        <td>{{ $enrollment->created_at?->format('d/m/Y') ?? 'N/A' }}</td>
<td>{{ $enrollment->created_at->format('d/m/Y') }}</td>

                        <td>
                            <span class="status-badge {{ optional($enrollment->student)->status ? 'status-active' : 'status-inactive' }}">
                                {{ optional($enrollment->student)->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="progress-cell">{{ $enrollment->complition_status }}%</td>
                        <td class="actions-cell">
                            <a href="#" class="btn-send-message">Send Message</a>
                            <div class="action-dropdown">
                                <button class="action-btn"><i data-lucide="more-vertical"></i></button>
                                <div class="dropdown-menu">
                                    <a href="#">View Profile</a>
                                    <a href="#" class="delete-btn">Remove</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center p-4">No students have enrolled in your programmes yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <div class="pagination-info">
                Showing {{ $enrollments->firstItem() }} - {{ $enrollments->lastItem() }} of {{ $enrollments->total() }} items
            </div>
            <div class="pagination-nav">
                {{ $enrollments->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Reusable dropdown script
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.action-dropdown .action-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
                this.closest('.action-dropdown').classList.toggle('open');
            });
        });
        window.addEventListener('click', () => {
            document.querySelectorAll('.action-dropdown.open').forEach(d => d.classList.remove('open'));
        });
    });
</script>
@endpush