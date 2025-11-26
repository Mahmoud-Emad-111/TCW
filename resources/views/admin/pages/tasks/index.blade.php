@extends('layout.new_app')
@section('title', 'Tasks')

@push('styles')
<style>
    .tasks-page { background-color: #F9FAFB; padding: 2rem; }
    .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem; }
    .search-bar { display: flex; align-items: center; background-color: #fff; border: 1px solid #eef2f6; border-radius: 0.75rem; padding: 0.75rem 1rem; flex-grow: 1; }
    .search-bar input { border: none; outline: none; width: 100%; margin-left: 0.75rem; font-size: 1rem; }
    
    .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
    .section-header h2 { font-size: 1.75rem; font-weight: 700; color: #1a202c; }
    .btn-new-task {
        background-color: #fff; color: #1a202c; border: 1.5px solid #e2e8f0;
        padding: 0.6rem 1.2rem; border-radius: 99px;
        font-weight: 500; text-decoration: none; cursor: pointer;
        display: inline-flex; align-items: center; gap: 0.5rem;
    }
    
    .tasks-list { display: flex; flex-direction: column; gap: 1.5rem; }
    .task-card {
        background-color: #fff;
        border: 1px solid #f1f5f9;
        border-radius: 1rem; /* Softer radius */
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    }
    .task-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem; }
    .task-meta { font-size: 0.8rem; color: #94a3b8; }
    .task-title-wrapper { margin-bottom: 0.75rem; }
    .task-title { font-size: 1.125rem; font-weight: 600; color: #1e293b; display: block; /* Make it a block */ }
    .task-status {
        display: inline-block; padding: 4px 10px; border-radius: 99px;
        font-size: 0.75rem; font-weight: 600; text-align: center;
        margin-top: 0.5rem; /* Add space from title */
    }
    .status-pending { background-color: #fef9c3; color: #ca8a04; }
    .status-completed { background-color: #dcfce7; color: #16a34a; }
    
    .task-description { color: #475569; line-height: 1.6; margin-bottom: 1rem; }
    .task-deadline { display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; color: #C94B4B; font-weight: 500; }

    /* Corrected Action Dropdown Styles */
    .action-dropdown { position: relative; }
    .action-btn { background: none; border: none; cursor: pointer; color: #94a3b8; padding: 0.25rem; }
    .dropdown-menu { display: none; position: absolute; right: 0; top: 100%; margin-top: 0.5rem; background: #fff; border-radius: 0.75rem; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); z-index: 10; width: 140px; border: 1px solid #f1f5f9; }
    .action-dropdown.open .dropdown-menu { display: block; }
    .dropdown-menu a { display: block; width: 100%; padding: 0.75rem 1rem; text-decoration: none; color: #334155; }
    .dropdown-menu a:hover { background-color: #f8fafc; } /* =============================================== */
    /* ===    NEW SLIDE-IN PANEL & FORM STYLES     === */
    /* =============================================== */
 .panel-content { max-width: 480px; }
    .panel-header {
        padding: 1.5rem;
        border: none; /* No bottom border */
    }
    .panel-header h2 {
        font-size: 1.75rem; /* Larger title */
        font-weight: 700;
    }
    .panel-body {
        flex-grow: 1;
        padding: 0 1.5rem 1.5rem; /* No top padding */
        overflow-y: auto;
        background-color: #fff; /* White background */
    }
    .form-group { margin-bottom: 1.5rem; }
    .form-group label {
        font-weight: 600; /* Bolder label */
        color: var(--dark-color);
        display: block;
        margin-bottom: 0.75rem;
    }
    .form-control {
        width: 100%;
        border-radius: 0.75rem;
        padding: 1rem 1.25rem;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc; /* Light gray background for inputs */
        font-size: 0.9rem;
    }
    .form-control::placeholder { color: #94a3b8; }
    .form-control:focus {
        background-color: #fff;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 1px var(--primary-color);
    }
    .input-with-icon { position: relative; }
    .input-with-icon .icon { position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: #94a3b8; }
    .input-with-icon .form-control { padding-left: 3rem; }
    
    .panel-footer {
        padding: 1.5rem;
        border-top: 1px solid #f1f5f9;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        background-color: #fff;
    }
    .footer-btn { padding: 0.8rem; border-radius: 99px; font-weight: 600; text-align: center; cursor: pointer; border: 1.5px solid transparent; }
    .btn-cancel { background: #fff; border-color: #e2e8f0; color: #4a5568; }
    .btn-save { background: #1a202c; border-color: #1a202c; color: #fff; }
    
    .slide-in-panel {
    position: fixed;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    z-index: 1050;
    visibility: hidden; /* Start hidden */
    transition: visibility 0s linear 0.3s; /* Delay hiding */
}
.slide-in-panel.is-open {
    visibility: visible;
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
    max-width: 480px;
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
</style>

@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<div class="tasks-page">

    <div class="section-header">
        <h2>Tasks</h2>
        <button id="newTaskBtn" class="btn-new-task"><i data-lucide="plus"></i> New task</button>
    </div>
    
    <div class="tasks-list">
        @forelse($tasks as $task)
        <div class="task-card" data-task='@json($task)'>
            <div class="task-header">
                <span class="task-meta">Created By {{ $task['creator'] }} • {{ $task['created_at']?->format('D, j M Y') }}</span>
                <div class="action-dropdown">
                    <button class="action-btn"><i data-lucide="more-horizontal"></i></button>
                    <div class="dropdown-menu">
                        <a href="#" class="edit-btn">Edit</a>
                        <a href="#" class="details-btn">Details</a>
                        <a href="#" class="delete-btn" style="color: #dc2626;">Delete</a>
                    </div>
                </div>
            </div>
            <div class="task-title-wrapper">
                <h3 class="task-title">{{ $task['course_name'] }} ({{ $task['title'] }})</h3>
            </div>
            <span class="task-status status-{{ strtolower($task['status']) }}">{{ ucfirst($task['status']) }}</span>
            <p class="task-description">{{ $task['description'] }}</p>
            <div class="task-deadline">
                <i data-lucide="calendar-clock"></i>
                <span>Final Deadline : {{ $task['deadline']->format('D, j M Y') }}</span>
            </div>
        </div>
        @empty
        <div class="task-card"><p>No tasks found.</p></div>
        @endforelse
    </div>
    
    <div class="pagination-container mt-4">
        {{ $tasks->links() }}
    </div>
</div>
<!-- =============================================== -->
<!-- ===         SLIDE-IN PANEL STRUCTURE        === -->
<!-- =============================================== -->
<div id="taskPanel" class="slide-in-panel">
    <div class="panel-overlay"></div>
    <div class="panel-content">
        <form id="taskForm" action="#" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <div class="panel-header">
                <h2 id="panelTitle">New Task</h2>
                {{-- The close button can be added here if needed, or rely on Cancel/overlay click --}}
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <label>Date</label>
                    <div class="input-with-icon">
                        <i data-lucide="calendar" class="icon"></i>
                        <input type="text" id="formDate" class="form-control" readonly>
                    </div>
                </div>
                <div class="form-group">
                    <label for="title">Task title</label>
                    <input type="text" name="title" id="formTitle" class="form-control" placeholder="Enter the task title" required>
                </div>
                 <div class="form-group">
                    <label for="status">Task status</label>
                    <select name="status" id="formStatus" class="form-control" required>
                        <option value="pending">Pending</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="deadline">Final deadline</label>
                     <div class="input-with-icon">
                        <i data-lucide="calendar-clock" class="icon" style="color: #C94B4B;"></i>
                        <input type="date" name="deadline" id="formDeadline" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="details">Details</label>
                    <textarea name="details" id="formDetails" class="form-control" rows="5" placeholder="Enter the task details here.."></textarea>
                </div>
            </div>
            <div class="panel-footer">
                <button type="button" class="footer-btn btn-cancel">Cancel</button>
                <button type="submit" class="footer-btn btn-save" id="saveBtn">Add task</button>
            </div>
        </form>
    </div>
</div>

@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Panel Control Elements ---
    const panel = document.getElementById('taskPanel');
    const newTaskBtn = document.getElementById('newTaskBtn');
    
    // Check if the essential elements exist before adding listeners
    if (panel && newTaskBtn) {
        const form = panel.querySelector('#taskForm');
        const panelTitle = panel.querySelector('#panelTitle');
        const methodInput = panel.querySelector('#formMethod');
        const saveBtn = panel.querySelector('#saveBtn');
        const closeBtns = panel.querySelectorAll('.close-panel-btn, .btn-cancel, .panel-overlay');
        
        // --- Panel Functions ---
        const openPanel = (mode = 'create', data = null) => {
            if (mode === 'edit' && data) {
                panelTitle.textContent = 'Edit Task';
                saveBtn.textContent = 'Save changes';
                form.action = `/{{ app()->getLocale() }}/admin/tasks/${data.id}`; // Add a real update route
                methodInput.value = 'PUT';
                // Populate form fields
                form.querySelector('#formTitle').value = data.title || '';
                // ... populate other form fields from the 'data' object
            } else { // 'create' mode
                panelTitle.textContent = 'New Task';
                saveBtn.textContent = 'Add task';
                form.action = '#'; // Add a real store route
                methodInput.value = 'POST';
                form.reset();
                form.querySelector('#formDate').value = new Date().toDateString();
            }
            panel.classList.add('is-open'); // This will now trigger the CSS animation
        };
        
        const closePanel = () => {
            panel.classList.remove('is-open');
        };

        // --- Event Listeners ---
        newTaskBtn.addEventListener('click', () => openPanel('create'));
        closeBtns.forEach(btn => btn.addEventListener('click', closePanel));

        // --- Dropdown and Action Buttons Logic ---
        const tasksList = document.querySelector('.tasks-list');
        if (tasksList) {
            tasksList.addEventListener('click', function(e) {
                // Dropdown Toggle
                const actionBtn = e.target.closest('.action-btn');
                if (actionBtn) {
                    e.stopPropagation();
                    actionBtn.closest('.action-dropdown').classList.toggle('open');
                    return; // Stop further execution
                }
                
                // Card-level actions
                const card = e.target.closest('.task-card');
                if (!card) return;
                const taskData = JSON.parse(card.dataset.task);

                if (e.target.closest('.edit-btn')) {
                    e.preventDefault();
                    openPanel('edit', taskData);
                }
                
                if (e.target.closest('.delete-btn')) {
                    e.preventDefault();
                    if (confirm('Are you sure you want to delete this task?')) {
                        const deleteForm = document.createElement('form');
                        deleteForm.action = `/{{ app()->getLocale() }}/admin/tasks/${taskData.id}`; // Add a real delete route
                        deleteForm.method = 'POST';
                        deleteForm.innerHTML = `@csrf @method('DELETE')`;
                        document.body.appendChild(deleteForm);
                        deleteForm.submit();
                    }
                }
            });
        }
    }

    // Close dropdown when clicking outside
    window.addEventListener('click', () => {
        document.querySelectorAll('.action-dropdown.open').forEach(d => d.classList.remove('open'));
    });
});
</script>
@endpush