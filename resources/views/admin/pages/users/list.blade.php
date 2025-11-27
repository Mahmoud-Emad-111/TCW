@extends('layout.new_app')
@section('title', 'Users')
@section('content')

<style>

    /* ======================================= */
    /* ======== Users Page Main Layout ======= */
    /* ======================================= */

    .page-search-bar {
        background-color: #ffffff; 
        padding: 12px 18px; 
        border-radius: 8px; 
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05); 
        display: flex;
        align-items: center;
        border: 2px solid #e0e0e0; 
        margin-bottom: 25px; 
    }

/* (Lucide Icon) */
    .page-search-bar i[data-lucide="search"] {
        color: #9ca3af; 
        margin-right: 15px; 
        font-size: 18px; 
        flex-shrink: 0; 
    }

/*  (Input Field) */
    .page-search-bar input[type="text"] {
        flex-grow: 1; 
        border: none; 
        outline: none; 
        padding: 0;
        font-size: 16px;
        color: #1f2937; 
    }

/* (Placeholder) */
    .page-search-bar input::placeholder {
        color: #a1a1aa; 
    }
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
    .page-controls {
        display: flex;
        margin-bottom: 1.5rem;
    }

    /* ======================================= */
    /* ======== Universal Outline Button ===== */
    /* ======================================= */
    .btn-primary-outline {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background-color: transparent;
        border: 1px solid #E2E8F0;
        color: var(--text-primary);
        padding: 0.6rem 1.2rem;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
    }
    .btn-primary-outline:hover {
        background-color: #F7FAFC;
        border-color: #CBD5E0;
    }
    .btn-primary-outline svg { 
        width: 18px; 
        height: 18px; 
        stroke-width: 2.5;
    }

    /* ======================================= */
    /* ============ Filter Tabs ============== */
    /* ======================================= */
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
        background-color: var(--active-bg);
        color: var(--active-text);
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    /* ======================================= */
    /* ====== Content Card & Table Styling === */
    /* ======================================= */
    .content-card {
        background-color: #fff;
        border-radius: 16px;
        padding: 0.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .custom-table {
        width: 100%;
        border-collapse: collapse;
    }
    .custom-table th, .custom-table td {
        padding: 1.25rem 1rem;
        text-align: left;
        vertical-align: middle;
        white-space: nowrap;
        border-bottom: 1px solid #F1F5F9;
    }
    .custom-table thead th {
        font-size: 0.8rem;
        font-weight: 500;
        color: #A0AEC0;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #E2E8F0;
    }
    .custom-table tbody tr:last-child td {
        border-bottom: none;
    }
    .custom-table tbody td {
        color: #4A5568;
        font-weight: 500;
    }
    .user-info { display: flex; align-items: center; gap: 0.75rem; }
    .user-info .avatar { width: 36px; height: 36px; border-radius: 50%; }
    .user-info div { display: flex; flex-direction: column; }
    .user-info span { font-weight: 600; color: var(--text-primary); }
    .user-info small { color: #718096; }

    /* ======================================= */
    /* =========== Status Badges ============= */
    /* ======================================= */
    .status-badge {
        display: inline-block;
        padding: 0.3rem 0.8rem;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.8rem;
        text-align: center;
        min-width: 80px;
    }
    .status-badge.status-active { background-color: #D1FAE5; color: #065F46; } /* Green */
    .status-badge.status-inactive { background-color: #FEE2E2; color: #991B1B; } /* Red */

    /* ======================================= */
    /* ======== Action Dropdown Menu ========= */
    /* ======================================= */
    .action-cell { position: relative; text-align: right; }
    .action-container { position: relative; display: inline-block; }
    .action-dropdown { display: none; position: absolute; right: 100%; top: -10px; margin-right: 10px; background-color: white; border: 1px solid var(--border-color); border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); z-index: 100; width: 120px; overflow: hidden; padding: 0.25rem 0; }
    .action-dropdown.show { display: block; }
    .action-item { display: flex; align-items: center; gap: 0.75rem; width: 100%; padding: 0.6rem 1rem; border: none; background: none; text-align: left; cursor: pointer; font-size: 0.9rem; color: var(--text-primary); }
    .action-item:hover { background-color: #f7f7f7; }
    .action-item svg { width: 16px; height: 16px; color: #718096; stroke-width: 2; }
    .action-item.delete { color: var(--logout-text); }
    .action-item.delete svg { color: var(--logout-text); }

    /* ======================================= */
    /* ======== Off-Canvas Panel Styling ===== */
    /* ======================================= */
    .offcanvas-backdrop { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.4); z-index: 1040; opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease; }
    .offcanvas-panel { position: fixed; top: 0; right: 0; width: 100%; max-width: 450px; height: 100%; background-color: #fff; z-index: 1050; box-shadow: -5px 0 15px rgba(0,0,0,0.1); transform: translateX(100%); transition: transform 0.3s ease-in-out; display: flex; flex-direction: column; }
    body.panel-open .offcanvas-backdrop { opacity: 1; visibility: visible; }
    body.panel-open .offcanvas-panel { transform: translateX(0); }
    .offcanvas-header { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem; border-bottom: 1px solid var(--border-color); }
    .offcanvas-title { font-size: 1.5rem; font-weight: 600; }
    .close-btn { background: none; border: none; cursor: pointer; padding: 0.5rem; line-height: 1; }
    .offcanvas-body { padding: 1.5rem; overflow-y: auto; flex-grow: 1; }
    .offcanvas-footer { padding: 1.5rem; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 1rem; }
    .form-group { margin-bottom: 1.25rem; }
    .form-group label { display: block; font-weight: 500; margin-bottom: 0.5rem; }
    .form-control { width: 100%; padding: 0.8rem 1rem; border: 1px solid #E2E8F0; border-radius: 8px; font-family: var(--font-family); font-size: 1rem; }
    .form-control:focus { outline: none; border-color: var(--active-text); box-shadow: 0 0 0 2px rgba(183, 146, 79, 0.2); }
    .btn-secondary-outline { background-color: transparent; border: 1px solid #ccc; color: #333; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; cursor: pointer; }
    .btn-primary-dark { background-color: #1A202C; color: #fff; border: 1px solid #1A202C; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; cursor: pointer; }

.main-content {
    display: flex;
    flex-direction: column;
    min-height: 100vh; /* 100% of the viewport height */
}

/* 
  3. اجعل منطقة المحتوى الفعلية (التي تحتوي على الجداول) 
     تنمو لتملأ أي مساحة فارغة متبقية.
*/
.main-content .contents {
    flex-grow: 1; /* This is the key part! It makes the content area stretch. */
}

</style>

<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<div class="page-header">
    <h1 class="page-title">Users</h1>
    <a href="#" class="btn btn-primary-outline" id="openPanelBtn">
        <i data-lucide="plus"></i> New user
    </a>
</div>

<div class="page-controls">
    <div class="filter-tabs">
        <a href="{{ route('users.list', ['language' => app()->getLocale(), 'tab' => 'students']) }}" class="{{ $tab === 'students' ? 'active' : '' }}">Students</a>
        <a href="{{ route('users.list', ['language' => app()->getLocale(), 'tab' => 'mentors']) }}" class="{{ $tab === 'mentors' ? 'active' : '' }}">Mentors</a>
    </div>
</div>

<div class="card content-card">
    <div class="card-body">
        @if($tab === 'students')
            @include('admin.components.users._students-table', ['users' => $users])
        @else
            @include('admin.components.users._mentors-table', ['users' => $users])
        @endif
    </div>
    <div class="card-footer">
        <div>
            Showing {{ $users->firstItem() }}-{{ $users->lastItem() }} of {{ $users->total() }} items
        </div>
        <div>
             {{ $users->links('pagination.custom_simple') }}
        </div>
    </div>
</div>

@include('admin.components.users._panel')

@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Panel Control Elements ---
    const openBtn = document.getElementById('openPanelBtn');
    const panel = document.getElementById('userPanel');
    const panelTitle = panel.querySelector('.offcanvas-title');
    const panelForm = panel.querySelector('form');
    const closeBtns = panel.querySelectorAll('.close-btn, .cancel-btn');
    const backdrop = document.querySelector('.offcanvas-backdrop');
    const imageUpload = document.getElementById('imageUpload');
    const imagePreview = document.getElementById('imagePreview');
    
    const contentArea = document.querySelector('.content-card');

    // --- Panel Functions ---
    function openPanel() { document.body.classList.add('panel-open'); }
    function closePanel() { document.body.classList.remove('panel-open'); }

    function resetFormToCreateState() {
        panelTitle.textContent = 'New User';
        panelForm.action = `{{ route('users.store', app()->getLocale()) }}`;
        panelForm.reset(); // Resets all form fields to their default state
        
        // Ensure password is required for new users
        const passwordInput = panelForm.querySelector('[name="password"]');
        if (passwordInput) {
            passwordInput.placeholder = "Enter password";
            passwordInput.required = true;
        }

        // Reset image preview to default
        if(imagePreview) {
            imagePreview.src = `{{ asset('public/assets/img/author-nav.jpg') }}`;
        }

        const methodInput = panelForm.querySelector('input[name="_method"]');
        if (methodInput) methodInput.remove();
    }
    
    // --- Event Listeners ---
    if(openBtn) openBtn.addEventListener('click', (e) => { e.preventDefault(); resetFormToCreateState(); openPanel(); });
    closeBtns.forEach(btn => btn.addEventListener('click', closePanel));
    if(backdrop) backdrop.addEventListener('click', closePanel);

    // Image Preview Logic
    if(imageUpload && imagePreview) {
        imageUpload.addEventListener('change', function(e){
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    imagePreview.src = event.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    }

    // Dropdown and Edit Logic (Event Delegation)
    if (contentArea) {
        contentArea.addEventListener('click', async function(e) {
            const actionButton = e.target.closest('.action-button');
            const editButton = e.target.closest('.edit-user-btn');

            // Handle Toggling Dropdown
            if (actionButton) {
                const currentDropdown = actionButton.nextElementSibling;
                // Close all other open dropdowns first
                document.querySelectorAll('.action-dropdown.show').forEach(dropdown => {
                    if (dropdown !== currentDropdown) dropdown.classList.remove('show');
                });
                currentDropdown.classList.toggle('show');
            }
            // Handle Edit Button Click
            else if (editButton) {
                e.preventDefault();
                const userId = editButton.dataset.id;
                const userType = editButton.dataset.type;
                
                try {
                    const response = await fetch(`{{ url(app()->getLocale().'/admin/users') }}/${userId}/edit`);
                    if (!response.ok) throw new Error('Failed to fetch user data');
                    const data = await response.json();
                    
                    panelTitle.textContent = `Edit ${userType.charAt(0).toUpperCase() + userType.slice(1)}`;
                    panelForm.action = `{{ url(app()->getLocale().'/admin/users') }}/${userId}`;
                    
                    if (!panelForm.querySelector('input[name="_method"]')) {
                        const methodInput = document.createElement('input');
                        methodInput.type = 'hidden';
                        methodInput.name = '_method';
                        methodInput.value = 'PUT';
                        panelForm.appendChild(methodInput);
                    }
                    
                    // === POPULATE ALL FIELDS (including new ones) ===
                    panelForm.querySelector('[name="name"]').value = data.name || '';
                    panelForm.querySelector('[name="email"]').value = data.email || '';
                    
                    const passwordInput = panelForm.querySelector('[name="password"]');
                    if(passwordInput){
                        passwordInput.placeholder = "Leave blank to keep current";
                        passwordInput.required = false; // Not required on update
                    }
                    
                    if(imagePreview && data.image_url) {
                        imagePreview.src = data.image_url;
                    }
                    
                    panelForm.querySelector('[name="role"]').value = userType;
                    panelForm.querySelector('[name="status"]').value = data.status ? 'active' : 'inactive';

                    if (panelForm.querySelector('[name="pricing_plan_id"]')) {
                        panelForm.querySelector('[name="pricing_plan_id"]').value = data.pricing_plan_id || '';
                    }
                     if (panelForm.querySelector('[name="subscription_date"]')) {
                        // Format the date correctly for the input[type=date]
                        panelForm.querySelector('[name="subscription_date"]').value = data.subscription_date ? data.subscription_date.split('T')[0] : '';
                    }
                     if (panelForm.querySelector('[name="renewal_date"]')) {
                        panelForm.querySelector('[name="renewal_date"]').value = data.renewal_date ? data.renewal_date.split('T')[0] : '';
                    }
                    
                    openPanel();
                } catch (error) {
                    console.error('Edit error:', error);
                    alert('Could not load user data.');
                }
            }
        });
    }

 document.addEventListener('click', function (e) {
        if (!e.target.closest('.action-container')) {
            document.querySelectorAll('.action-dropdown.show').forEach(dropdown => {
                dropdown.classList.remove('show');
            });
        }
    });    
    lucide.createIcons();
});
</script>
@endpush