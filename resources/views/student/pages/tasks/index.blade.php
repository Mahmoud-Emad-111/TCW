@extends('layout.student')
@section('title', 'My Tasks')

@push('styles')
<style>
    .tasks-page { background-color: #F9FAFB; padding: 2rem; }

    .section-header { display: flex; justify-content: space-between; align-items: center; margin: 2rem 0 1.5rem; }
    .section-header h2 { font-size: 1.75rem; font-weight: 700; color: #1a202c; }
    .btn-new-task {
        background-color: #fff; color: #B7924F; border: 1.5px solid #F9F8F4;
        padding: 0.6rem 1.2rem; border-radius: 99px;
        font-weight: 500; cursor: pointer;
        display: inline-flex; align-items: center; gap: 0.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .tasks-list { display: flex; flex-direction: column; gap: 1.5rem; }
    .task-card { background-color: #fff; border: 1px solid #f1f5f9; border-radius: 1.25rem; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.04); }
    .task-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem; }
    .task-meta { font-size: 0.8rem; color: #94a3b8; }
    .task-title-wrapper { margin-bottom: 0.5rem; }
    .task-title { font-size: 1.125rem; font-weight: 600; color: #1e293b; display: inline; }
    .task-status { display: inline-block; padding: 4px 10px; border-radius: 99px; font-size: 0.75rem; font-weight: 600; text-align: center; margin-left: 0.75rem; vertical-align: middle; }
    .status-pending { background-color: #fef9c3; color: #ca8a04; }
    .status-completed { background-color: #dcfce7; color: #16a34a; }

    .task-description { color: #475569; line-height: 1.6; margin-bottom: 1rem; }
    .task-deadline { display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; color: #C94B4B; font-weight: 500; }

    /* Dropdown */
    .action-dropdown { position: relative; }
    .action-btn { background: none; border: none; cursor: pointer; color: #94a3b8; }
    .action-dropdown .dropdown-menu {
        position: absolute; right: 0; top: 120%; background: #fff;
        border: 1px solid #f1f5f9; border-radius: .5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        display: none; flex-direction: column;
    }
    .action-dropdown.open .dropdown-menu { display: flex; }
    .action-dropdown .dropdown-menu a {
        padding: .5rem 1rem; text-decoration: none; color: #475569;
        font-size: .875rem;
    }
    .action-dropdown .dropdown-menu a:hover { background: #f8fafc; }

    /* Slide-in Panel */
     .slide-in-panel {
        position: fixed; top: 0; right: 0;
        width: 100%; max-width: 480px;
        height: 100%;
        background-color: #fff;
        box-shadow: -5px 0 15px rgba(0,0,0,0.1);
        transform: translateX(100%);
        transition: transform 0.3s ease-in-out;
        z-index: 1050;
        display: flex; flex-direction: column;
    }
    .slide-in-panel.is-open { right: 0; visibility: visible; }
        .panel-overlay {
        position: fixed; top: 0; left: 0;
        width: 100%; height: 100%;
        background-color: rgba(0, 0, 0, 0.4);
        z-index: 1040;
        opacity: 0; visibility: hidden;
        transition: opacity 0.3s ease, visibility 0.3s ease;
    }
    body.panel-is-open .slide-in-panel {
        transform: translateX(0);
    }
    body.panel-is-open .panel-overlay {
        opacity: 1;
        visibility: visible;
    }
    
    .slide-in-panel.is-open ~ .panel-overlay { display: block; }
    .panel-content { display: flex; flex-direction: column; height: 100%; }
   .panel-header {
        padding: 1.5rem; border-bottom: 1px solid #f1f5f9;
        display: flex; justify-content: space-between; align-items: center;
    }
        .panel-header h2 { font-size: 1.5rem; font-weight: 600; margin: 0; }

.panel-body {
        flex-grow: 1; padding: 1.5rem; overflow-y: auto;
        background-color: #f8fafc;
    }
    .panel-footer { padding: 1rem; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 1rem; }

    /* Details */
    .task-details-panel .detail-meta { font-size: 0.875rem; color: #94a3b8; margin-bottom: 1rem; }
    .task-details-panel .detail-title { font-size: 1.5rem; font-weight: 600; }
    .task-details-panel hr { border: 0; border-top: 1px solid #f1f5f9; margin: 1.5rem 0; }
    .task-details-panel .requirements h4 { font-size: 1rem; font-weight: 600; margin-bottom: 1rem; }
    .task-details-panel .requirements p { line-height: 1.8; color: #475569; }
    /* ===== Panel Container ===== */
.slide-in-panel {
    position: fixed;
    top: 0;
    right: -100%;
    width: 420px;
    height: 100%;
    background: #fff;
    box-shadow: -2px 0 10px rgba(0,0,0,0.15);
    transition: right 0.3s ease;
    z-index: 1050;
    display: flex;
    flex-direction: column;
}

.slide-in-panel.active {
    right: 0;
}

/* Overlay */
.panel-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.35);
    display: none;
}
.slide-in-panel.active + .panel-overlay {
    display: block;
}

/* ===== Header ===== */
.panel-header {
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.panel-header h2 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
}
.close-panel-btn {
    background: transparent;
    border: none;
    cursor: pointer;
    font-size: 20px;
}

/* ===== Body ===== */
.panel-body {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
}
.panel-body h3,
.panel-body h4 {
    margin: 0 0 10px;
}

/* ===== Form Styles ===== */
#taskForm .form-group {
    margin-bottom: 18px;
}
#taskForm label {
    display: block;
    margin-bottom: 6px;
    font-weight: 500;
    color: #333;
}
#taskForm .form-control {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color 0.2s;
}
#taskForm .form-control:focus {
    border-color: #4f46e5;
    outline: none;
    box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
}
#taskForm textarea {
    resize: vertical;
}

/* ===== Footer Buttons ===== */
.panel-footer {
    border-top: 1px solid #eee;
    padding: 12px 20px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}
.footer-btn {
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    transition: 0.2s;
    border: none;
}
.btn-cancel {
    background: #f3f4f6;
    color: #333;
}
.btn-cancel:hover {
    background: #e5e7eb;
}
.btn-save {
    background: #4f46e5;
    color: #fff;
}
.btn-save:hover {
    background: #4338ca;
}

</style>
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<div class="tasks-page">


    <!-- Tasks To Do -->
    <div class="section-header">
        <h2>Tasks To Do</h2>
        <button id="newTaskBtn" class="btn-new-task"><i data-lucide="plus"></i> New task</button>
    </div>
    <div class="tasks-list">
        @forelse($tasksToDo as $task)
        <div class="task-card" data-task='@json($task)'>
            <div class="task-header">
                <span class="task-meta">Created By {{ $task['creator'] }} • {{ $task['created_at']?->format('D, j M Y') }}</span>
                <div class="action-dropdown">
                    <button class="action-btn"><i data-lucide="more-horizontal"></i></button>
                    <div class="dropdown-menu">
                        <a href="#" class="edit-btn">Edit</a>
                        <a href="#" class="details-btn">Details</a>
                        <a href="#" class="delete-btn">Delete</a>
                    </div>
                </div>
            </div>
            <div class="task-title-wrapper">
                <h3 class="task-title">{{ $task['course_name'] }} ({{ $task['title'] }})</h3>
                <span class="task-status status-{{ strtolower($task['status']) }}">{{ ucfirst($task['status']) }}</span>
            </div>
            <p class="task-description">{{ Str::limit($task['description'], 100) }}</p>
            <div class="task-deadline">
                <i data-lucide="calendar-clock"></i>
                <span>Final Deadline : {{ $task['deadline']->format('D, j M Y') }}</span>
            </div>
        </div>
        @empty
        <div class="task-card"><p>No pending tasks. Great job!</p></div>
        @endforelse
    </div>

    <!-- Completed Tasks -->
    <div class="section-header">
        <h2>Completed Tasks</h2>
    </div>
    <div class="tasks-list">
        @forelse($completedTasks as $task)
        <div class="task-card" data-task='@json($task)'>
            <div class="task-header">
                <span class="task-meta">Created By {{ $task['creator'] }} • {{ $task['created_at']?->format('D, j M Y') }}</span>
                <div class="action-dropdown">
                    <button class="action-btn"><i data-lucide="more-horizontal"></i></button>
                    <div class="dropdown-menu">
                        <a href="#" class="details-btn">Details</a>
                        <a href="#" class="delete-btn">Delete</a>
                    </div>
                </div>
            </div>
            <div class="task-title-wrapper">
                <h3 class="task-title">{{ $task['course_name'] }} ({{ $task['title'] }})</h3>
                <span class="task-status status-{{ strtolower($task['status']) }}">{{ ucfirst($task['status']) }}</span>
            </div>
            <p class="task-description">{{ Str::limit($task['description'], 100) }}</p>
            <div class="task-deadline">
                <i data-lucide="calendar-check"></i>
                <span>Submitted On : {{ $task['deadline']->format('D, j M Y') }}</span>
            </div>
        </div>
        @empty
        <div class="task-card"><p>No completed tasks yet.</p></div>
        @endforelse
    </div>
</div>

<!-- Slide-in Panel -->
<div id="taskPanel" class="slide-in-panel">
    <div class="panel-overlay"></div>
    <div class="panel-content">
        <div class="panel-header">
            <h2 id="panelTitle">Task</h2>
            <button class="close-panel-btn"><i data-lucide="x"></i></button>
        </div>
        
        <!-- Details View -->
        <div id="detailsView" class="panel-body">
            <p class="detail-meta">Created By <strong id="detailCreator"></strong> • <span id="detailDate"></span></p>
            <div class="detail-title-wrapper">
                <h3 id="detailTitle" class="detail-title"></h3>
                <span id="detailStatus" class="task-status"></span>
            </div>
            <hr>
            <div class="requirements">
                <h4 class="section-title">Requirements</h4>
                <ul id="detailDescription" class="requirements-list">
                    {{-- Requirements will be populated here by JS --}}
                </ul>
            </div>
            <div class="panel-footer">
                <button type="button" class="footer-btn btn-cancel">Close</button>
            </div>
        </div>
        
        <!-- Form View (for Add/Edit) -->
        <div id="formView" class="panel-body" style="display: none;">
            <form id="taskForm" action="#" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                
                <div class="form-group">
                    <label for="formTitle">Task title</label>
                    <input type="text" name="title" id="formTitle" class="form-control" placeholder="Enter the task title" required>
                </div>
                
                <div class="form-group">
                    <label for="formStatus">Task status</label>
                    <select name="status" id="formStatus" class="form-control">
                        <option value="pending">Pending</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="formDeadline">Final deadline</label>
                    <input type="date" name="deadline" id="formDeadline" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="formDetails">Details</label>
                    <textarea name="details" id="formDetails" class="form-control" rows="5" placeholder="Enter the task details here..."></textarea>
                </div>
                
                <div class="panel-footer">
                    <button type="button" class="footer-btn btn-cancel">Cancel</button>
                    <button type="submit" class="footer-btn btn-save" id="formSubmitBtn">Add Task</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="panelOverlay" class="panel-overlay"></div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ================== ELEMENTS ==================
    const panel = document.getElementById('taskPanel');
    const overlay = document.getElementById('panelOverlay') || document.querySelector('.panel-overlay');
    const newTaskBtn = document.getElementById('newTaskBtn');
    const tasksPage = document.querySelector('.tasks-page');

    // ================== PANEL CONTROL ==================
    const openPanel = () => {
        document.body.classList.add('panel-is-open');
        panel.classList.add('is-open');
        if (overlay) overlay.style.display = "block";
    };

    const closePanel = () => {
        document.body.classList.remove('panel-is-open');
        panel.classList.remove('is-open');
        if (overlay) overlay.style.display = "none";
    };

    // ================== PANEL VIEWS ==================
    const getDetailsViewHTML = (data) => `
        <div class="panel-header">
            <h2 id="panelTitle">Task Details</h2>
            <button class="close-panel-btn"><i data-lucide="x"></i></button>
        </div>
        <div class="panel-body task-details-panel">
            <p class="detail-meta">Created By <strong>${data.creator}</strong> • ${data.created_at}</p>
            <span id="detailStatus" class="task-status status-${data.status.toLowerCase()}">${data.status}</span>
            <hr>
            <h4 id="detailTitle">${data.course_name} (${data.title})</h4>
            <p id="detailDescription">${data.description}</p>
        </div>
        <div class="panel-footer">
            <button type="button" class="footer-btn btn-cancel">Close</button>
        </div>
    `;

    const getFormViewHTML = (mode, data = {}) => {
        const isEdit = mode === 'edit';
        const title = isEdit ? 'Edit Task' : 'New Task';
        const action = isEdit ? `/{{ app()->getLocale() }}/admin/tasks/${data.id || ''}` : '#';
        const method = isEdit ? 'PUT' : 'POST';
        const btnText = isEdit ? 'Save Changes' : 'Add Task';

        return `
        <form action="${action}" method="POST" id="taskForm">
            @csrf
            <input type="hidden" name="_method" value="${method}">
            <div class="panel-header">
                <h2 id="panelTitle">${title}</h2>
                <button class="close-panel-btn"><i data-lucide="x"></i></button>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <label>Date</label>
                    <input type="text" class="form-control" value="${data.created_at || new Date().toDateString()}" readonly>
                </div>
                <div class="form-group">
                    <label>Task title</label>
                    <input type="text" name="title" class="form-control" value="${data.title || ''}" required>
                </div>
                <div class="form-group">
                    <label>Final deadline</label>
                    <input type="date" name="deadline" class="form-control" value="${data.deadline || ''}" required>
                </div>
                <div class="form-group">
                    <label>Details</label>
                    <textarea name="description" class="form-control" rows="5">${data.description || ''}</textarea>
                </div>
            </div>
            <div class="panel-footer">
                <button type="button" class="footer-btn btn-cancel">Cancel</button>
                <button type="submit" class="footer-btn btn-save">${btnText}</button>
            </div>
        </form>
        `;
    };

    // ================== EVENT HANDLERS ==================
    // فتح نافذة إنشاء مهمة جديدة
    if (newTaskBtn) {
        newTaskBtn.addEventListener('click', () => {
            panel.innerHTML = getFormViewHTML('create');
            openPanel();
        });
    }

    // عند الضغط على بطاقة مهمة
    if (tasksPage) {
        tasksPage.addEventListener('click', (e) => {
            const card = e.target.closest('.task-card');
            if (!card) return;
            const taskData = JSON.parse(card.dataset.task);

            if (e.target.closest('.details-btn')) {
                e.preventDefault();
                panel.innerHTML = getDetailsViewHTML(taskData);
                openPanel();
            }

            if (e.target.closest('.edit-btn')) {
                e.preventDefault();
                panel.innerHTML = getFormViewHTML('edit', taskData);
                openPanel();
            }
        });
    }

    // غلق اللوحة
    panel.addEventListener('click', (e) => {
        if (e.target.closest('.close-panel-btn') || e.target.closest('.btn-cancel')) {
            closePanel();
        }
    });
    if (overlay) overlay.addEventListener('click', closePanel);

    // ================== DROPDOWN ==================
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

