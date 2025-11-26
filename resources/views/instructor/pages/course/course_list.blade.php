@extends('layout.instructor')
@section('title', $title)

@push('styles')
<style>
    /* Main container and search bar */
    .programmes-page { background-color: #fff; padding: 2rem; border-radius: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.04); }
    .page-search-bar { display: flex; align-items: center; background-color: #fff; border: 1px solid #eef2f6; border-radius: 0.75rem; padding: 0.75rem 1rem; margin-bottom: 2rem; }
    .page-search-bar input { border: none; outline: none; width: 100%; margin-left: 0.75rem; font-size: 1rem; }
    
    /* Header and filters */
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
    .page-header h1 { font-size: 1.75rem; font-weight: 700; color: #1a202c; }
    .table-filters { display: flex; gap: 0.5rem; margin-bottom: 1.5rem; }
    .filter-btn { padding: 0.5rem 1.5rem; border: 1px solid #e2e8f0; border-radius: 99px; color: #4a5568; background-color: #f8fafc; text-decoration: none; font-weight: 500; font-size: 0.875rem; }
    .filter-btn.active { background-color: #F9F8F4; border-color: #F9F8F4; color: #B7924F; }

    /* Table styles */
    .table-container { overflow-x: auto; }
    table { width: 100%; border-collapse: separate; border-spacing: 0; }
    th { color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid #f1f5f9; padding: 1rem 1.5rem; text-align: left; white-space: nowrap; }
    td { padding: 1rem 1.5rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; font-weight: 500; color: #2d3748; white-space: nowrap; }
    tr:last-child td { border-bottom: none; }

    /* Specific column styles */
    .programme-title { font-weight: 600; }
    .earning-cell { font-weight: 600; color: #1a202c; }
    
    /* Status badge styles */
    .status-badge { padding: 4px 12px; border-radius: 99px; font-size: 0.75rem; font-weight: 600; text-align: center; }
    .status-active { background-color: #dcfce7; color: #16a34a; }
    .status-ongoing { background-color: #fef9c3; color: #ca8a04; }
    .status-paused { background-color: #fee2e2; color: #dc2626; }

    /* Action buttons */
    .actions-cell { display: flex; align-items: center; gap: 0.75rem; }
    .btn-view-more {
        background-color: #fff; border: 1px solid #e2e8f0;
        padding: 0.5rem 1rem; border-radius: 99px;
        text-decoration: none; color: #334155; font-weight: 500;
        transition: background-color 0.2s;
    }
    .btn-view-more:hover { background-color: #f8fafc; }
    .action-dropdown { position: relative; }
    .action-btn { background: none; border: none; cursor: pointer; color: #94a3b8; }
    .dropdown-menu { display: none; /* ... (styles from previous answer) ... */ }
    
    /* Pagination styles */
    .pagination-container { display: flex; justify-content: space-between; align-items: center; padding-top: 1.5rem; margin-top: 1.5rem; border-top: 1px solid #f1f5f9; font-size: 0.875rem; color: #64748b; }
    /* ... (pagination styles from previous answer) ... */

</style>
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<div class="programmes-page">
  

    <div class="page-header">
        <h1>Programmes</h1>
    </div>

    <div class="table-filters">
        <a href="{{ route('instructor.course.course_list', app()->getLocale()) }}" class="filter-btn {{ !request('status') ? 'active' : '' }}">All</a>
        <a href="{{ route('instructor.course.course_list', [app()->getLocale(), 'status' => 'active']) }}" class="filter-btn {{ request('status') == 'active' ? 'active' : '' }}">Active</a>
        <a href="{{ route('instructor.course.course_list', [app()->getLocale(), 'status' => 'ongoing']) }}" class="filter-btn {{ request('status') == 'ongoing' ? 'active' : '' }}">Ongoing</a>
        <a href="{{ route('instructor.course.course_list', [app()->getLocale(), 'status' => 'paused']) }}" class="filter-btn {{ request('status') == 'paused' ? 'active' : '' }}">Paused</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>PROGRAMME TITLE</th>
                    <th>START DATE</th>
                    <th>END DATE</th>
                    <th>STUDENTS</th>
                    <th>SESSIONS</th>
                    <th>SESSION DURATION</th>
                    <th>EARNINGS</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $course)
                <tr>
                    <td class="programme-title">{{ $course->title }}</td>
                    <td>{{ $course->created_at->format('d/m/Y') }}</td>
                    <td>{{ $course->class_ends_at ? \Carbon\Carbon::parse($course->class_ends_at)->format('d/m/Y') : 'N/A' }}</td>
                    <td>{{ $course->students_count }}</td>
                    <td>{{ $course->sessions_count }}</td>
                    <td>1 Hr/Session</td> {{-- Static data as per design --}}
                    <td class="earning-cell">${{ number_format($course->enrollmentTransaction()->sum('instructor_commission'), 0) }}</td>
                    <td><span class="status-badge status-{{ $course->status }}">{{ ucfirst($course->status) }}</span></td>
                    <td class="actions-cell">
                        <a href="{{ route('instructor.course.course_show', [app()->getLocale(), $course->id]) }}" class="btn-view-more">View More</a>
                        <div class="action-dropdown">
                            <button class="action-btn"><i data-lucide="more-vertical"></i></button>
                            <div class="dropdown-menu">
                                {{-- Add Edit/Delete links here if you need them --}}
                                <a href="#">Edit</a>
                                <a href="#" class="delete-btn">Delete</a>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center p-4">No programmes found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="pagination-container">
        <div class="pagination-info">
            Showing {{ $courses->firstItem() }} to {{ $courses->lastItem() }} of {{ $courses->total() }} items
        </div>
        <div class="pagination-nav">
            {{ $courses->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Dropdown Logic for the "Actions" column
    document.querySelectorAll('.action-dropdown .action-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            const dropdown = this.closest('.action-dropdown');
            
            // Close other open dropdowns first
            document.querySelectorAll('.action-dropdown.open').forEach(openDropdown => {
                if (openDropdown !== dropdown) {
                    openDropdown.classList.remove('open');
                }
            });
            
            dropdown.classList.toggle('open');
        });
    });

    // Close dropdowns if clicking anywhere else on the page
    window.addEventListener('click', () => {
        document.querySelectorAll('.action-dropdown.open').forEach(d => d.classList.remove('open'));
    });
});
</script>
@endpush