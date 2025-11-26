@extends('layout.new_app')
@section('title', 'Master Mind')

@push('styles')
<style>
/* CSS for MasterMind index page */
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
.table-filters { display: flex; gap: 0.5rem; margin-bottom: 1.5rem; }
.filter-btn { padding: 0.5rem 1rem; border: 1px solid #e2e8f0; border-radius: 99px; color: #4a5568; text-decoration: none; }
.filter-btn.active { background-color: #f7fafc; border-color: #cbd5e0; }
.table-container table { width: 100%; border-collapse: collapse; }
.table-container th, .table-container td { padding: 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
.table-container th { color: #a0aec0; font-size: 0.75rem; text-transform: uppercase; }
.user-cell { display: flex; align-items: center; gap: 0.75rem; }
.user-cell img { width: 32px; height: 32px; border-radius: 50%; }
.user-cell .user-name { display: block; font-weight: 500; }
.user-cell .user-email { display: block; font-size: 0.8rem; color: #718096; }
.status-badge { padding: 0.25rem 0.75rem; border-radius: 99px; font-size: 0.75rem; font-weight: 600; }
.status-active { background-color: #c6f6d5; color: #2f855a; }
.status-closed { background-color: #fed7d7; color: #c53030; }
.action-dropdown { position: relative; }
.action-btn { background: none; border: none; cursor: pointer; }
.dropdown-menu { display: none; position: absolute; right: 0; background: #fff; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); z-index: 10; width: 120px; }
.action-dropdown.open .dropdown-menu { display: block; }
.dropdown-menu a, .dropdown-menu button { display: block; width: 100%; padding: 0.5rem 1rem; text-align: left; background: none; border: none; cursor: pointer; }
.dropdown-menu a:hover, .dropdown-menu button:hover { background-color: #f7fafc; }
.delete-btn { color: #e53e3e; }

    /* ======== 1. CORRECTED "NEW GROUP" BUTTON STYLES ======== */
    .btn-new-group {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background-color: #fff; border: 1.5px solid #1a202c; color: #1a202c;
        padding: 0.6rem 1.2rem; border-radius: 999px;
        font-weight: 500; text-decoration: none; cursor: pointer;
        transition: all 0.2s ease-in-out;
    }
    .btn-new-group:hover { background-color: #f7fafc; }
    
    /* ======== 2. FULLY REDESIGNED SLIDE-IN PANEL STYLES ======== */
    .slide-in-panel { visibility: hidden; /* ... (code from previous answers) ... */ }
    .panel-content { max-width: 480px; /* ... (code from previous answers) ... */ }
    .panel-header {
        padding: 1.5rem; border-bottom: 1px solid #f1f5f9;
        display: flex; justify-content: space-between; align-items: center;
    }
    .panel-header h2 { font-size: 1.25rem; font-weight: 600; color: #1a202c; }
    .panel-header .header-link { font-size: 0.875rem; color: #B7924F; text-decoration: none; }
    .panel-body { flex-grow: 1; padding: 1.5rem; overflow-y: auto; background-color: #f8fafc; }
    .form-group { margin-bottom: 1.5rem; }
    .form-group label { font-weight: 500; color: #4a5568; display: block; margin-bottom: 0.5rem; }
    .form-control, .select-wrapper select {
        width: 100%; border-radius: 0.75rem; padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0; background-color: #fff;
    }
    .admin-select-wrapper { position: relative; }
    .admin-select-wrapper img { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 24px; height: 24px; border-radius: 50%; }
    #admin_id { padding-left: 45px !important; }
    
    .members-list-container { background-color: #fff; border: 1px solid #e2e8f0; border-radius: 0.75rem; }
    .members-list { max-height: 250px; overflow-y: auto; padding: 0.5rem; }
    .member-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; }
    .member-item input[type="checkbox"] { width: 18px; height: 18px; }
    .member-item img { width: 32px; height: 32px; border-radius: 50%; }
    .member-item .member-details { display: flex; flex-direction: column; }
    .member-item .member-name { font-weight: 500; }
    .member-item .member-email { font-size: 0.8rem; color: #64748b; }
    .select-all-container { padding: 0.75rem 1.25rem; border-bottom: 1px solid #f1f5f9; }
    
    .panel-footer {
        padding: 1.5rem; border-top: 1px solid #e2e8f0;
        display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;
        background-color: #fff;
    }
    .btn-action { padding: 0.8rem; border-radius: 999px; font-weight: 600; text-align: center; }
    .btn-cancel { background: #fff; border: 1.5px solid #e2e8f0; color: #4a5568; }
    .btn-save { background: #1a202c; border: 1.5px solid #1a202c; color: #fff; }
    
    
    .master-mind-page { background-color: #fff; padding: 2rem; border-radius: 1.5rem; }
    
    /* Pagination Styles */
    .pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1.5rem;
        margin-top: 1.5rem;
        border-top: 1px solid #f1f5f9;
        font-size: 0.875rem;
        color: #64748b;
    }
    .pagination-nav nav {
        display: inline-block;
    }
    .pagination-nav .pagination {
        display: flex;
        gap: 0.25rem;
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .pagination-nav .page-item .page-link {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 36px;
        height: 36px;
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        text-decoration: none;
        color: #64748b;
        font-weight: 500;
    }
    .pagination-nav .page-item.active .page-link {
        background-color: #f1f5f9;
        border-color: #e2e8f0;
        color: #1a202c;
    }
    .pagination-nav .page-item.disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    /* ======== CRITICAL FIX FOR SLIDE-IN PANEL ======== */
    .slide-in-panel {
        position: fixed;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        z-index: 1050;
        visibility: hidden; /* Start hidden */
        transition: visibility 0s linear 0.3s; /* Delay hiding until transition ends */
    }
    .slide-in-panel.is-open {
        visibility: visible; /* Make visible when open */
        transition-delay: 0s;
    }
    .panel-overlay {
        position: absolute;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        opacity: 0;
        transition: opacity 0.3s ease-in-out;
    }
    .slide-in-panel.is-open .panel-overlay {
        opacity: 1;
    }
    .panel-content {
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        max-width: 480px; /* As per your design */
        height: 100%;
        background: #fff;
        box-shadow: -5px 0 15px rgba(0,0,0,0.1);
        transform: translateX(100%); /* Start off-screen */
        transition: transform 0.3s ease-in-out;
        display: flex;
        flex-direction: column;
    }
    .slide-in-panel.is-open .panel-content {
        transform: translateX(0); /* Slide in */
    }

    /* ... (Rest of your panel design styles) ... */
     .panel-header {
        padding: 1.5rem; border-bottom: 1px solid #f1f5f9;
        display: flex; justify-content: space-between; align-items: center;
    }
    .panel-header h2 { font-size: 1.25rem; font-weight: 600; }
    .panel-body { flex-grow: 1; padding: 1.5rem; overflow-y: auto; background-color: #f8fafc; }
    .panel-footer {
        padding: 1.5rem; border-top: 1px solid #e2e8f0;
        display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;
        background-color: #fff;
    }
    .footer-btn { padding: 0.8rem; border-radius: 999px; font-weight: 600; text-align: center; }
</style>
@endpush
@section('content')

<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<div class="master-mind-page">
    <div class="page-header">
        <h1>Master Mind</h1>
        <button id="newGroupBtn" class="btn-new-group"><i data-lucide="plus"></i> New Group</button>
    </div>

    <div class="table-filters">
        <a href="{{ route('master-mind.list', app()->getLocale()) }}" class="filter-btn {{ !request('status') ? 'active' : '' }}">All</a>
        <a href="{{ route('master-mind.list', [app()->getLocale(), 'status' => 'active']) }}" class="filter-btn {{ request('status') == 'active' ? 'active' : '' }}">Active</a>
        <a href="{{ route('master-mind.list', [app()->getLocale(), 'status' => 'closed']) }}" class="filter-btn {{ request('status') == 'closed' ? 'active' : '' }}">Closed</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>CREATION DATE</th>
                    <th>GROUP NAME</th>
                    <th>INSTRUCTOR NAME</th>
                    <th>NUMBER OF MEMBERS</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($groups as $group)
                <tr>
                    <td>{{ $group->created_at->format('d/m/Y') }}</td>
                    <td>{{ $group->title }}</td>
                    <td>
                        <div class="user-cell">
                            <img src="{{ $group->admin->image_url ?? asset('public/assets/img/author-nav.jpg') }}" alt="">
  <div>
    @if($group->admin)
        <span class="user-name">{{ $group->admin->name }}</span>
        <span class="user-email">{{ $group->admin->email }}</span>
    @else
        <span class="user-name text-danger">Admin Not Found</span>
        <span class="user-email text-muted">(ID: {{ $group->admin_id }})</span>
    @endif
</div>
                        </div>
                    </td>
                    <td>{{ $group->members->count() }}</td>
                    <td><span class="status-badge status-{{ $group->status }}">{{ ucfirst($group->status) }}</span></td>
                    <td>
                        <div class="action-dropdown">
                            <button class="action-btn"><i data-lucide="more-vertical"></i></button>
                            <div class="dropdown-menu">
                                <a href="{{ route('master-mind.show', [app()->getLocale(), $group->id]) }}">Details</a>
                                <a href="#" class="edit-btn" data-group-id="{{ $group->id }}">Edit</a>
                                <form action="{{ route('master-mind.destroy', [app()->getLocale(), $group->id]) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6">No groups found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

 <div class="pagination-container">
        <div class="pagination-info">
            Showing {{ $groups->firstItem() }} to {{ $groups->lastItem() }} of {{ $groups->total() }} items
        </div>
        <div class="pagination-nav">
            {{ $groups->links() }}
        </div>
    </div>
</div>

<div id="groupPanel" class="slide-in-panel">
    <div id="panelOverlay" class="panel-overlay"></div>
    <div class="panel-content">
        <div class="panel-header">
            <h2 id="panelTitle">New Group</h2>
            <button id="closePanelBtn" class="close-btn"><i data-lucide="x"></i></button>
        </div>
        <div class="panel-body">
            <form id="groupForm" action="{{ route('master-mind.store', app()->getLocale()) }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">

                <div class="form-group">
                    <label>Creation Date</label>
                    <input type="text" class="form-control" value="Wed, 1 Feb 2025" readonly>
                </div>

                <div class="form-group">
                    <label for="title">Group Title</label>
                    <input type="text" id="title" name="title" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="admin_id">Admin</label>
                    <div class="admin-select-wrapper">
                        <img id="admin_preview_image" src="{{ $admins->first()->image_url ?? '' }}" alt="">
                        <select name="admin_id" id="admin_id" class="form-control" required>
                            @foreach($admins as $admin)
                            <option value="{{ $admin->id }}" data-image="{{ $admin->image_url }}">{{ $admin->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Members from Programme</label>
                    <div class="members-list-container">
                        <div class="select-all-container">
                             <input type="checkbox" id="selectAllMembers">
                             <label for="selectAllMembers">Select all</label>
                        </div>
                        <div class="members-list">
                             @foreach($members as $member)
                            <div class="member-item">
                                <input type="checkbox" name="members[]" value="{{ $member->id }}" class="member-checkbox" id="member_{{ $member->id }}">
                                <img src="{{ $member->image_url ?? asset('public/assets/img/author-nav.jpg') }}" alt="">
                                <div class="member-details">
                                    <label for="member_{{ $member->id }}" class="member-name">{{ $member->name }}</label>
                                    <span class="member-email">{{ $member->email }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                 <div class="panel-footer">
                    <button type="button" class="footer-btn btn-cancel" id="cancelBtn">Cancel</button>
                    <button type="submit" class="footer-btn btn-save">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // -------------------------------------------------------------------
    // --- 1. Panel Control (for New/Edit Group)
    // -------------------------------------------------------------------
    const newGroupBtn = document.getElementById('newGroupBtn');
    const panel = document.getElementById('groupPanel');
    const closePanelBtn = document.getElementById('closePanelBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const panelOverlay = document.getElementById('panelOverlay'); // Use ID for reliability
    const panelTitle = document.getElementById('panelTitle');
    const groupForm = document.getElementById('groupForm');
    const formMethodInput = document.getElementById('formMethod');

    const openPanel = (mode = 'create', groupData = {}) => {
        if (mode === 'edit') {
            panelTitle.textContent = 'Edit Group';
            groupForm.action = `/{{ app()->getLocale() }}/admin/master-mind/${groupData.id}`;
            formMethodInput.value = 'PUT';

            // Populate form fields
            document.getElementById('title').value = groupData.title || '';
            document.getElementById('admin_id').value = groupData.admin_id || '';
            
            // Trigger change to update admin image
            document.getElementById('admin_id').dispatchEvent(new Event('change'));

            // Reset and check member checkboxes
            document.querySelectorAll('.member-checkbox').forEach(cb => cb.checked = false);
            if (groupData.members && Array.isArray(groupData.members)) {
                groupData.members.forEach(member => {
                    const checkbox = document.querySelector(`.member-checkbox[value="${member.id}"]`);
                    if (checkbox) checkbox.checked = true;
                });
            }
        } else {
            panelTitle.textContent = 'New Group';
            groupForm.action = `{{ route('master-mind.store', app()->getLocale()) }}`;
            formMethodInput.value = 'POST';
            groupForm.reset();
            // Trigger change to reset admin image to the first option
            document.getElementById('admin_id').dispatchEvent(new Event('change'));
        }
        panel.classList.add('is-open');
    };

    const closePanel = () => {
        panel.classList.remove('is-open');
    };

    // Event Listeners for Panel
    if (newGroupBtn) newGroupBtn.addEventListener('click', () => openPanel('create'));
    if (closePanelBtn) closePanelBtn.addEventListener('click', closePanel);
    if (cancelBtn) cancelBtn.addEventListener('click', closePanel);
    if (panelOverlay) panelOverlay.addEventListener('click', closePanel);

    // Event Listeners for Edit Buttons in the table
    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const groupId = this.dataset.groupId;
            
            fetch(`/{{ app()->getLocale() }}/admin/master-mind/${groupId}/edit`)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    if (data.group) {
                        openPanel('edit', data.group);
                    }
                })
                .catch(error => console.error('Error fetching group data:', error));
        });
    });

    // -------------------------------------------------------------------
    // --- 2. Dropdown Actions (for the three dots)
    // -------------------------------------------------------------------
    // Use a more specific selector to avoid conflicts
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
    window.addEventListener('click', (e) => {
        if (!e.target.closest('.action-dropdown')) {
            document.querySelectorAll('.action-dropdown.open').forEach(dropdown => {
                dropdown.classList.remove('open');
            });
        }
    });

    // -------------------------------------------------------------------
    // --- 3. Panel Form Helper Functions
    // -------------------------------------------------------------------
    const adminSelect = document.getElementById('admin_id');
    if (adminSelect) {
        adminSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const adminImage = document.getElementById('admin_preview_image');
            if (adminImage && selectedOption && selectedOption.dataset.image) {
                adminImage.src = selectedOption.dataset.image;
            }
        });
    }

    const selectAll = document.getElementById('selectAllMembers');
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            document.querySelectorAll('.member-checkbox').forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    }
});
</script>
@endpush