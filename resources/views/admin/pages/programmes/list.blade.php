@extends('layout.new_app')

@section('title', 'Programmes')

@section('content')
<style>
    /* ======================================= */
/* ====== Off-Canvas Panel Styling ====== */
/* ======================================= */
.offcanvas-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.4);
    z-index: 1040;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, visibility 0.3s ease;
}

.offcanvas-panel {
    position: fixed;
    top: 0;
    right: 0;
    width: 100%;
    max-width: 450px; /* Adjust width as needed */
    height: 100%;
    background-color: #fff;
    z-index: 1050;
    box-shadow: -5px 0 15px rgba(0,0,0,0.1);
    transform: translateX(100%);
    transition: transform 0.3s ease-in-out;
    display: flex;
    flex-direction: column;
}

body.panel-open .offcanvas-backdrop {
    opacity: 1;
    visibility: visible;
}
body.panel-open .offcanvas-panel {
    transform: translateX(0);
}

.offcanvas-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 1px solid var(--border-color);
}
.offcanvas-title { font-size: 1.5rem; font-weight: 600; }
.close-btn { background: none; border: none; cursor: pointer; padding: 0.5rem; line-height: 1; }
.offcanvas-body { padding: 1.5rem; overflow-y: auto; flex-grow: 1; }
.form-group { margin-bottom: 1.25rem; }
.form-group label { display: block; font-weight: 500; margin-bottom: 0.5rem; }
.form-control {
    width: 100%;
    padding: 0.8rem 1rem;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    font-family: var(--font-family);
    font-size: 1rem;
}
.form-control:focus {
    outline: none;
    border-color: var(--active-text);
    box-shadow: 0 0 0 2px rgba(183, 146, 79, 0.2);
}

.offcanvas-footer {
    padding: 1.5rem;
    border-top: 1px solid var(--border-color);
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
}
.btn-secondary-outline {
    background-color: transparent;
    border: 1px solid #ccc;
    color: #333;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
}
.btn-primary-dark {
    background-color: #1A202C;
    color: #fff;
    border: 1px solid #1A202C;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
}


</style>

<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
{{-- 1. Header with Title and "New Programme" Button --}}
<div class="page-header">
    <h1 class="page-title">Programmes</h1>
    <a href="#" class="btn btn-primary-outline" id="openProgrammePanelBtn">
        <i data-lucide="plus"></i>
        New programme
    </a>
</div>

{{-- 2. Filter Tabs --}}
<div class="page-controls">
    <div class="filter-tabs">
        <a href="{{ route('course.course_list', app()->getLocale()) }}" class="{{ !request('status') ? 'active' : '' }}">All</a>
        <a href="{{ route('course.course_list', ['language' => app()->getLocale(), 'status' => 'active']) }}" class="{{ request('status') == 'active' ? 'active' : '' }}">Active</a>
 <a href="{{ route('course.course_list', ['language' => app()->getLocale(), 'status' => 'ongoing']) }}" class="{{ request('status') == 'ongoing' ? 'active' : '' }}">Ongoing</a>
 <a href="{{ route('course.course_list', ['language' => app()->getLocale(), 'status' => 'paused']) }}" class="{{ request('status') == 'paused' ? 'active' : '' }}">Paused</a>
    </div>
</div>


{{-- 3. The Main Content Card housing the table --}}
<div class="card content-card">
    <div class="card-body">
        @include('admin.components.programmes._table', ['programmes' => $programmes])
    </div>
    <div class="card-footer">
        <div>
            Showing {{ $programmes->firstItem() }}-{{ $programmes->lastItem() }} of {{ $programmes->total() }} items
        </div>
        <div>
             {{ $programmes->links('pagination.custom_simple') }}
        </div>
    </div>
</div>

{{-- =============================================== --}}
{{-- ========= Off-Canvas Panel HTML ========== --}}
{{-- =============================================== --}}
<div class="offcanvas-backdrop"></div>
<div class="offcanvas-panel" id="newProgrammePanel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">New Programme</h5>
        <button type="button" class="close-btn" id="closePanelBtn">
            <i data-lucide="x"></i>
        </button>
    </div>
    <div class="offcanvas-body">
        <!-- داخل form في list.blade.php -->
<form action="{{ route('programme.quick_store', app()->getLocale()) }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    {{-- Main Details --}}
    <div class="form-group">
        <label for="title">Programme title</label>
        <input type="text" id="title" name="title" class="form-control" placeholder="Understanding Concept Of React" required>
    </div>
    <div class="form-group">
        <label for="sub_title">Subtitle</label>
        <input type="text" id="sub_title" name="sub_title" class="form-control" placeholder="Learn React from scratch">
    </div>
    <div class="form-group">
        <label for="instructor_id">Instructor</label>
        <select id="instructor_id" name="instructor_id" class="form-control" required>
            <option value="" disabled selected>Select an instructor</option>
            @foreach($instructors as $instructor)
                <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
            @endforeach
        </select>
    </div>
    


    {{-- Content Details --}}
    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" class="form-control" rows="4"></textarea>
    </div>
    <div class="form-group">
        <label for="learning_topic">What will students learn?</label>
        <textarea id="learning_topic" name="learning_topic" class="form-control" rows="3" placeholder="Topic 1, Topic 2, Topic 3"></textarea>
    </div>
    <div class="form-group">
        <label for="requirements">Requirements</label>
        <textarea id="requirements" name="requirements" class="form-control" rows="3"></textarea>
    </div>
    
    {{-- Pricing and Seats --}}
    <div class="form-group">
        <label for="price">Price</label>
        <input type="number" id="price" name="price" step="0.01" class="form-control" placeholder="0.00">
    </div>
    <div class="form-group">
        <label for="max_seats">Max Seats</label>
        <input type="number" id="max_seats" name="max_seats" class="form-control" placeholder="25" required>
    </div>

    {{-- Media --}}
    <div class="form-group">
        <label for="thumb">Thumbnail Image</label>
        <input type="file" id="thumb" name="thumb" class="form-control">
        <img id="thumb_preview" src="" alt="Thumbnail Preview" style="max-width: 100px; margin-top: 10px; display: none;">
    </div>
    
    {{-- Messages --}}
    <div class="form-group">
        <label for="greetings">Greetings Message</label>
        <input type="text" id="greetings" name="greetings" class="form-control">
    </div>
    <div class="form-group">
        <label for="congratulation_message">Congratulation Message</label>
        <input type="text" id="congratulation_message" name="congratulation_message" class="form-control">
    </div>

    {{-- Status and Flags --}}
    <div class="form-group">
        <label for="status">Programme status</label>
        <select id="status" name="status" class="form-control" required>
            <option value="1">Active</option>
            <option value="0">Paused</option>
        </select>
    </div>
    <div class="form-group">
        <label>Flags</label>
        <div>
            <input type="checkbox" id="is_featured" name="is_featured" value="1">
            <label for="is_featured">Featured</label>
        </div>
        <div>
            <input type="checkbox" id="is_event" name="is_event" value="1">
            <label for="is_event">Is Event</label>
        </div>
    </div>
    
    <div class="offcanvas-footer">
        <button type="button" class="btn btn-secondary-outline" id="cancelBtn">Cancel</button>
        <button type="submit" class="btn btn-primary-dark">Save Changes</button>
    </div>
</form>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const openBtn = document.getElementById('openProgrammePanelBtn');
    const panel = document.getElementById('newProgrammePanel');
    const panelTitle = panel.querySelector('.offcanvas-title');
    const panelForm = panel.querySelector('form');
    const panelSubmitBtn = panel.querySelector('button[type="submit"]');
    const closeBtn = document.getElementById('closePanelBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const backdrop = document.querySelector('.offcanvas-backdrop');
    const tableBody = document.querySelector('.custom-table tbody');

    // --- Panel Controls ---
    function openPanel() { document.body.classList.add('panel-open'); }
    function closePanel() { document.body.classList.remove('panel-open'); }

    // --- Form State Management ---
    function resetFormToCreateState() {
        panelTitle.textContent = 'New Programme';
            panelSubmitBtn.textContent = 'Add Programme'; // Changed button text
        panelSubmitBtn.textContent = 'Add content';
        panelForm.action = `{{ route('programme.quick_store', app()->getLocale()) }}`;
        panelForm.reset();
        
          document.getElementById('thumb_preview').style.display = 'none';
    document.getElementById('is_featured').checked = false;
    document.getElementById('is_event').checked = false;


        // Remove method spoofing if it exists
           const methodInput = panelForm.querySelector('input[name="_method"]');
    if (methodInput) {
        methodInput.remove();
    }

    }
    
    // --- Event Listeners ---
    openBtn.addEventListener('click', function(e) {
        e.preventDefault();
        resetFormToCreateState();
        openPanel();
    });

    closeBtn.addEventListener('click', closePanel);
    cancelBtn.addEventListener('click', closePanel);
    backdrop.addEventListener('click', closePanel);

    // --- Dropdown and Edit/Delete Logic (Event Delegation) ---
    tableBody.addEventListener('click', async function(e) {
        const actionButton = e.target.closest('.action-button');
        const editButton = e.target.closest('.edit-programme-btn');

        // Toggle dropdown menu
        if (actionButton) {
            const currentDropdown = actionButton.nextElementSibling;
            document.querySelectorAll('.action-dropdown.show').forEach(dropdown => {
                if (dropdown !== currentDropdown) dropdown.classList.remove('show');
            });
            currentDropdown.classList.toggle('show');
        } 
        // Handle Edit button click
        else if (editButton) {
            const programmeId = editButton.dataset.id;
            try {
                const response = await fetch(`{{ url(app()->getLocale().'/admin/programmes') }}/${programmeId}/edit`);
                if (!response.ok) throw new Error('Network response was not ok');
                const data = await response.json();
                
                // Populate and configure the form for editing
                panelTitle.textContent = 'Edit Programme';
                panelSubmitBtn.textContent = 'Save Changes';
                panelForm.action = `{{ url(app()->getLocale().'/admin/programmes') }}/${programmeId}`;
                
                // Add method spoofing for PUT request
                if (!panelForm.querySelector('input[name="_method"]')) {
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'PUT';
                    panelForm.appendChild(methodInput);
                }

               panelForm.querySelector('#title').value = data.title || '';
        panelForm.querySelector('#sub_title').value = data.sub_title || '';
        panelForm.querySelector('#instructor_id').value = data.instructor_id || '';
        panelForm.querySelector('#category_id').value = data.category_id || '';
        panelForm.querySelector('#sub_category_id').value = data.sub_category_id || '';
        panelForm.querySelector('#description').value = data.description || '';
        panelForm.querySelector('#learning_topic').value = data.learning_topic || '';
        panelForm.querySelector('#requirements').value = data.requirements || '';
        panelForm.querySelector('#price').value = data.price || '0.00';
        panelForm.querySelector('#max_seats').value = data.seat ? data.seat.total_seats : '';
        panelForm.querySelector('#greetings').value = data.greetings || '';
        panelForm.querySelector('#congratulation_message').value = data.congratulation_message || '';
        panelForm.querySelector('#status').value = data.status;
        
        // Handle checkboxes
        panelForm.querySelector('#is_featured').checked = data.is_featured == 1;
        panelForm.querySelector('#is_event').checked = data.is_event == 1;

        // Handle thumbnail preview
        const thumbPreview = panelForm.querySelector('#thumb_preview');
        if (data.thumb_url && data.thumb_url.indexOf('placeholder.jpg') === -1) {
            thumbPreview.src = data.thumb_url;
            thumbPreview.style.display = 'block';
        } else {
            thumbPreview.style.display = 'none';
        }
        
        openPanel();

    } catch (error) {
        console.error('Failed to fetch programme data:', error);
        alert('Could not load programme data. Please try again.');
    }
}

        // Close dropdown if clicking outside
        else if (!e.target.closest('.action-container')) {
             document.querySelectorAll('.action-dropdown.show').forEach(dropdown => {
                dropdown.classList.remove('show');
            });
        }
    });

    // Close dropdowns when clicking anywhere on the document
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