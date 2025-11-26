@push('styles')
<style>
    .plans-content-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
    .plans-content-header h2 { font-size: 1.75rem; font-weight: 700; color: #1a202c; }
    .btn-new-plan { background-color: #fff; color: #1a202c; border: 1.5px solid #e2e8f0; padding: 0.6rem 1.2rem; border-radius: 99px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; }
    
    .plans-list { display: flex; flex-direction: column; gap: 1.5rem; }
    .plan-card {
        background-color: #fff;
        border: 1px solid #f1f5f9;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    }
    .plan-card-header { display: flex; justify-content: space-between; align-items: flex-start; }
    .plan-title { font-size: 1.25rem; font-weight: 600; color: #B7924F; }
    .plan-price { font-size: 1.5rem; font-weight: 700; color: #1a202c; }
    .plan-price small { font-size: 0.875rem; color: #64748b; font-weight: 500; }
    .plan-features { list-style: none; padding-left: 0; margin: 1.5rem 0 0; }
    .plan-features li { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem; color: #4a5568; }
    .plan-features li .icon { color: #16a34a; }
    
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

{{-- Main Content for the Privacy Plans Tab --}}
<div class="plans-content-header">
    <h2>Privacy Plans</h2>
    <button id="newPlanBtn" class="btn-new-plan"><i data-lucide="plus"></i> New Plan</button>
</div>

<div class="plans-list">
    @forelse($plans as $plan)
    <div class="plan-card" data-plan='@json($plan)'>
        <div class="plan-card-header">
            <div>
                <h3 class="plan-title">{{ $plan->name }}</h3>
                <ul class="plan-features">
                    @if($plan->features)
                        @foreach($plan->features as $feature)
                        <li><i data-lucide="check-circle" class="icon"></i> <span>{{ $feature }}</span></li>
                        @endforeach
                    @endif
                </ul>
            </div>
            <div class="text-end">
                <p class="plan-price"> <img src="{{ asset('public/assets/img/Group 1984077694.svg') }}" alt="currency" style="height: 0.8em; margin-left: 0.25rem;">{{ number_format($plan->price) }} <small>/ {{ $plan->period }}</small></p>
                <div class="action-dropdown">
                    <button class="action-btn"><i data-lucide="more-horizontal"></i></button>
                    <div class="dropdown-menu">
                        <a href="#" class="edit-btn">Edit</a>
                        <form action="{{ route('plans.destroy', [app()->getLocale(), $plan->id]) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="delete-btn">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="plan-card"><p>No pricing plans found. Click "New Plan" to add one.</p></div>
    @endforelse
</div>

<!-- Slide-in Panel for New/Edit Plan -->
<div id="planPanel" class="slide-in-panel">
    <div class="panel-overlay"></div>
    <div class="panel-content">
        <form id="planForm" action="#" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <div class="panel-header">
                <h2 id="panelTitle">New Plan</h2>
                <button type="button" class="close-panel-btn"><i data-lucide="x"></i></button>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <label for="name">Plan Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g., VIP Plan" required>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="price">Price</label>
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="60" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="period">Period</label>
                        <input type="text" name="period" class="form-control" value="Month" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="features">Features (one per line)</label>
                    <textarea name="features" class="form-control" rows="8" placeholder="Access to All Courses&#10;Direct Support&#10;..."></textarea>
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
    const panel = document.getElementById('planPanel');
    const newPlanBtn = document.getElementById('newPlanBtn');
    
    if (panel && newPlanBtn) {
        const form = panel.querySelector('#planForm');
        const title = panel.querySelector('#panelTitle');
        const methodInput = panel.querySelector('#formMethod');
        const saveBtn = panel.querySelector('#saveBtn');
        const closeBtns = panel.querySelectorAll('.close-panel-btn, .btn-cancel, .panel-overlay');

        const openPanel = (mode = 'create', data = null) => {
            if (mode === 'edit' && data) {
                title.textContent = 'Edit Plan';
                saveBtn.textContent = 'Save Changes';
                form.action = `/{{ app()->getLocale() }}/admin/plans/${data.id}`;
                methodInput.value = 'PUT';
                form.querySelector('[name="name"]').value = data.name || '';
                form.querySelector('[name="price"]').value = data.price || '';
                form.querySelector('[name="period"]').value = data.period || 'Month';
                form.querySelector('[name="features"]').value = data.features ? data.features.join('\n') : '';
            } else {
                title.textContent = 'New Plan';
                saveBtn.textContent = 'Save';
                form.action = `{{ route('plans.store', app()->getLocale()) }}`;
                methodInput.value = 'POST';
                form.reset();
            }
            panel.classList.add('is-open');
        };
        const closePanel = () => panel.classList.remove('is-open');

        newPlanBtn.addEventListener('click', () => openPanel('create'));
        closeBtns.forEach(btn => btn.addEventListener('click', closePanel));

        document.querySelector('.plans-list').addEventListener('click', function(e) {
            const editButton = e.target.closest('.edit-btn');
            if (editButton) {
                e.preventDefault();
                const card = editButton.closest('.plan-card');
                if (card && card.dataset.plan) {
                    const planData = JSON.parse(card.dataset.plan);
                    openPanel('edit', planData);
                }
            }
        });
    }
    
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