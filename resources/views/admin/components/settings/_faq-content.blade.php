@push('styles')
<style>
    /* Header & Filters */
    .faq-content-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
    .faq-content-header h2 { font-size: 1.75rem; font-weight: 700; color: #1a202c; }
    .btn-new-faq { background-color: #fff; color: #1a202c; border: 1.5px solid #e2e8f0; padding: 0.6rem 1.2rem; border-radius: 99px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; }

    /* FAQ List & Cards */
    .faq-list { display: flex; flex-direction: column; gap: 1rem; }
    .faq-card {
        background-color: #fff;
        border: 1px solid #f1f5f9;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    }
    .faq-card-header { display: flex; justify-content: space-between; align-items: flex-start; }
    .faq-question { font-size: 1.125rem; font-weight: 600; color: #2D574E; /* Dark Green */ margin-bottom: 0.75rem; }
    .faq-answer { color: #4a5568; line-height: 1.6; }
    
    .action-dropdown { position: relative; }
    .action-btn { background: none; border: none; cursor: pointer; color: #94a3b8; }
 .action-dropdown {
        position: relative;
    }
    
    /* The dropdown menu itself */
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
        width: 160px; /* Wider menu */
        overflow: hidden;
        border: 1px solid #f1f5f9;
        padding: 0.5rem 0; /* Padding top and bottom */
    }
    .action-dropdown.open .dropdown-menu {
        display: block; /* Show when .open class is added */
    }

    /* Dropdown items */
    .dropdown-menu a, .dropdown-menu button {
        display: flex;
        align-items: center;
        gap: 0.75rem;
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
        color: #dc2626; /* Red color for delete */
    }
    
     /* =============================================== */
    /* ===        CORRECTED PAGINATION STYLES      === */
    /* =============================================== */
    .pagination-container {
        display: flex;
        justify-content: center;
        padding-top: 3rem;
    }
    .pagination {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .page-item .page-link {
        text-decoration: none;
        color: var(--dark-color);
        font-weight: 500;
        font-size: 1rem;
        border: none;
        background: none;
        padding: 0;
    }
    .page-item.active .page-link {
        background-color: var(--primary-color);
        color: #fff;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 600;
    }
    /* Hide the "Prev" and "Next" text labels, and the dots */
    .page-item:first-child, .page-item:last-child, .page-item.disabled {
        display: none;
    }
    
   /* =============================================== */
    /* ===        RE-DESIGNED SLIDE-IN PANEL         === */
    /* =============================================== */
    .slide-in-panel {
        position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 1050;
        visibility: hidden; transition: visibility 0s linear 0.3s;
    }
    .slide-in-panel.is-open { visibility: visible; transition-delay: 0s; }
    
    .panel-overlay {
        position: absolute; width: 100%; height: 100%;
        background: rgba(0,0,0,0.5); opacity: 0;
        transition: opacity 0.3s ease-in-out;
    }
    .slide-in-panel.is-open .panel-overlay { opacity: 1; }

    .panel-content {
        position: absolute; top: 0; right: 0; width: 100%; max-width: 480px;
        height: 100%; background: #fff;
        box-shadow: -5px 0 15px rgba(0,0,0,0.1);
        transform: translateX(100%); transition: transform 0.3s ease-in-out;
        display: flex; flex-direction: column;
    }
    .slide-in-panel.is-open .panel-content { transform: translateX(0); }

    .panel-header {
        padding: 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .panel-header h2 {
        font-size: 1.5rem;
        font-weight: 600;
        margin: 0;
    }
    .close-panel-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: 0.5rem;
        line-height: 1;
        color: #94a3b8;
    }
    .close-panel-btn:hover {
        color: #1a202c;
    }
    
    .panel-body {
        flex-grow: 1;
        padding: 1.5rem;
        overflow-y: auto;
        background-color: #f8fafc;
    }
    .form-group { margin-bottom: 1.5rem; }
    .form-group label {
        font-weight: 600;
        color: #1a202c;
        display: block;
        margin-bottom: 0.75rem;
    }
    .form-control {
        width: 100%;
        border-radius: 0.75rem;
        padding: 0.8rem 1rem;
        border: 1px solid #e2e8f0;
        background-color: #fff;
        font-size: 0.9rem;
    }
    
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
    </style>
@endpush

{{-- Main Content for the FAQ Tab --}}
<div class="faq-content-header">
    <h2>FAQ</h2>
    <button id="newFaqBtn" class="btn-new-faq"><i data-lucide="plus"></i> New FAQ</button>
</div>

<div class="faq-list">
    @forelse($faqs as $faq)
    <div class="faq-card" data-faq='@json($faq)'>
        <div class="faq-card-header">
            <h3 class="faq-question">{{ $faq->question }}</h3>
            <div class="action-dropdown">
                <button class="action-btn"><i data-lucide="more-horizontal"></i></button>
                <div class="dropdown-menu">
                    <a href="#" class="edit-btn">Edit</a>
                    <form action="{{ route('faq.destroy', [app()->getLocale(), $faq->id]) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="delete-btn">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        <p class="faq-answer">{{ $faq->answer }}</p>
    </div>
    @empty
    <div class="faq-card"><p>No FAQs found. Click "New FAQ" to add one.</p></div>
    @endforelse
</div>

<div class="pagination-container mt-4">
    {{ $faqs->appends(request()->query())->links('vendor.pagination.custom') }}
</div>

<!-- Slide-in Panel for New/Edit FAQ -->
<div id="faqPanel" class="slide-in-panel">
    <div class="panel-overlay"></div>
    <div class="panel-content">
        <form id="faqForm" action="#" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <div class="panel-header">
                <h2 id="panelTitle">New FAQ</h2>
                <button type="button" class="close-panel-btn"><i data-lucide="x"></i></button>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <label for="question">Question</label>
                    <input type="text" name="question" id="question" class="form-control" placeholder="What is TCW?" required>
                </div>
                <div class="form-group">
                    <label for="answer">Answer</label>
                    <textarea name="answer" id="answer" class="form-control" rows="8" placeholder="TCW is a Learning Platform that provides..." required></textarea>
                </div>
            </div>
            <div class="panel-footer">
                <button type="button" class="footer-btn btn-cancel">Cancel</button>
                <button type="submit" class="footer-btn btn-save" id="saveBtn">Save</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const panel = document.getElementById('faqPanel');
    const newFaqBtn = document.getElementById('newFaqBtn');
    
    if (panel && newFaqBtn) {
        const form = panel.querySelector('#faqForm');
        const title = panel.querySelector('#panelTitle');
        const methodInput = panel.querySelector('#formMethod');
        const saveBtn = panel.querySelector('#saveBtn');
        const closeBtns = panel.querySelectorAll('.close-panel-btn, .btn-cancel, .panel-overlay');

        const openPanel = (mode = 'create', data = null) => {
            if (mode === 'edit' && data) {
                title.textContent = 'Edit FAQ';
                saveBtn.textContent = 'Save Changes';
                form.action = `/{{ app()->getLocale() }}/admin/faq/${data.id}`;
                methodInput.value = 'PUT';
                // Populate form fields
                form.querySelector('[name="question"]').value = data.question || '';
                form.querySelector('[name="answer"]').value = data.answer || '';
            } else { // Create mode
                title.textContent = 'New FAQ';
                saveBtn.textContent = 'Save';
                form.action = `{{ route('faq.store', app()->getLocale()) }}`;
                methodInput.value = 'POST';
                form.reset();
            }
            panel.classList.add('is-open');
        };
        
        const closePanel = () => panel.classList.remove('is-open');

        newFaqBtn.addEventListener('click', () => openPanel('create'));
        closeBtns.forEach(btn => btn.addEventListener('click', closePanel));

        // Event Delegation for Edit Button
        document.querySelector('.faq-list').addEventListener('click', function(e) {
            const editButton = e.target.closest('.edit-btn');
            if (editButton) {
                e.preventDefault();
                const card = editButton.closest('.faq-card');
                if (card && card.dataset.faq) {
                    const faqData = JSON.parse(card.dataset.faq);
                    openPanel('edit', faqData);
                }
            }
        });
    }

    // Dropdown Logic (reusable)
    document.addEventListener('click', function(e) {
        const actionBtn = e.target.closest('.action-dropdown .action-btn');
        if (actionBtn) {
            e.stopPropagation();
            const dropdown = actionBtn.closest('.action-dropdown');
            dropdown.classList.toggle('open');
            document.querySelectorAll('.action-dropdown.open').forEach(openDd => {
                if (openDd !== dropdown) openDd.classList.remove('open');
            });
        } else if (!e.target.closest('.action-dropdown')) {
            document.querySelectorAll('.action-dropdown.open').forEach(d => d.classList.remove('open'));
        }
    });
});
</script>
@endpush