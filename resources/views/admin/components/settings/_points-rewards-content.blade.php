<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
       /* ================================== */
    /* ===    Main Layout & Sections    === */
    /* ================================== */
    .settings-card { background-color: #fff; border-radius: 1.25rem; border: none; padding: 1.5rem; }
    @media (min-width: 768px) {
        .settings-card { padding: 2.5rem; }
    }

    .section-header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 2rem; }
    .section-title { font-size: 1.25rem; font-weight: 600; color: #1a202c; }
    @media (min-width: 768px) {
        .section-title { font-size: 1.5rem; }
    }
    .section-title span { color: #94a3b8; font-weight: 500; }
    .slider-nav { display: flex; align-items: center; gap: 1rem; }
    .btn-new-action { background-color: #fff; border: 1px solid #e2e8f0; padding: 0.6rem 1.2rem; border-radius: 99px; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; }
    .hr-styled { border: 0; height: 1px; background-color: #f1f5f9; margin: 3rem 0; }
    
    /* ================================== */
   /* ================================== */
/* ===       Swiper & Cards       === */
/* ================================== */

/* 1. الحاوية الرئيسية للكاروسيل */
.swiper-container-wrapper {
    position: relative;
    width: 100%;
    /* النقطة الأهم: هذا يمنع الحاوية من التمدد بشكل غير محدود داخل Flexbox/Grid */
    min-width: 0;
}

/* 2. عنصر Swiper نفسه */
.swiper {
    width: 100%;
    height: auto;
    padding-bottom: 1rem;
}

/* 3. الشرائح (Slides) */
.swiper-slide {
    height: auto; /* السماح للارتفاع بأن يكون ديناميكيًا */
    /* نعطيها عرضًا افتراضيًا للشاشات الكبيرة، وسنتحكم به في JS */
}

/* 4. البطاقات داخل الشرائح */
.point-card, .reward-card {
    background-color: #fff;
    border: 1px solid #f1f5f9;
    border-radius: 1rem;
    padding: 1.5rem;
    position: relative;
    box-shadow: 0 4px 12px rgba(0,0,0,0.02);
    /* جعل البطاقة تملأ الشريحة بالكامل وتكون متساوية الارتفاع */
    height: 100%;
    display: flex;
    flex-direction: column;
}

.card-icon { width: 48px; height: 48px; border-radius: 0.75rem; background-color: #F9F8F4; display: flex; justify-content: center; align-items: center; margin-bottom: 1rem; flex-shrink: 0; }
.card-icon i { color: #B7924F; }
.card-title { font-weight: 600; font-size: 1rem; color: #1a202c; }
.card-details { color: #B7924F; font-weight: 500; margin-top: 0.25rem; }
.card-menu { position: absolute; top: 1rem; right: 1rem; }

    /* --- Dropdown Menu --- */
    .action-dropdown { position: relative; }
    .action-btn { background: none; border: none; cursor: pointer; padding: 0.25rem; color: #94a3b8; }
    .dropdown-menu { display: none; position: absolute; right: 0; top: 100%; margin-top: 0.5rem; background: #fff; border-radius: 0.75rem; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); z-index: 100; width: 140px; overflow: hidden; border: 1px solid #f1f5f9; }
    .action-dropdown.open .dropdown-menu { display: block; }
    .dropdown-menu a, .dropdown-menu button { display: block; width: 100%; padding: 0.75rem 1rem; text-align: left; background: none; border: none; cursor: pointer; font-size: 0.875rem; color: #334155; text-decoration: none; }
    .dropdown-menu a:hover, .dropdown-menu button:hover { background-color: #f8fafc; }
    .dropdown-menu .delete-btn { color: #dc2626; }

    /* --- Swiper Navigation --- */
    .nav-arrows { display: flex; gap: 0.5rem; }
    .points-swiper-prev, .points-swiper-next, .rewards-swiper-prev, .rewards-swiper-next { width: 36px; height: 36px; border-radius: 50%; border: 1px solid #e2e8f0; background-color: #fff; cursor: pointer; display: flex; justify-content: center; align-items: center; color: #1a202c; }
    .swiper-button-disabled { opacity: 0.5; cursor: not-allowed; background-color: #f8fafc !important; }

    /* ================================== */
    /* ===    Transaction History     === */
    /* ================================== */
.transaction-history-table { width: 100%; border-collapse: separate; border-spacing: 0; }
/* Hide headers on mobile by default */
.transaction-history-table thead { display: none; }
.transaction-history-table tbody tr {
    display: block;
    margin-bottom: 1rem;
    border: 1px solid #f1f5f9;
    border-radius: 0.75rem;
    background-color: #fff;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    overflow: hidden;
}
.transaction-history-table tbody td {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.8rem 1rem;
    text-align: right;
    border-bottom: 1px solid #f8fafc;
}
.transaction-history-table tbody td:last-child { border-bottom: none; }
/* The "data-label" trick for mobile */
.transaction-history-table td::before {
    content: attr(data-label);
    font-weight: 500;
    margin-right: auto;
    text-align: left;
    color: #64748b;
}

.points-added { color: #16a34a; font-weight: 500; }
    .points-deducted { color: #dc2626; font-weight: 500; }
    .user-cell { display: flex; align-items: center; gap: 0.75rem; }
    .user-cell img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
    .user-cell .user-name { font-weight: 500; }
    .user-cell .user-email { font-size: 0.8rem; color: #64748b; }
/* ======== هذا هو الجزء الأهم للتصحيح ======== */
/* Desktop table styles */
@media (min-width: 992px) {
    .transaction-history-table {
        border-collapse: collapse; /* إعادة دمج الحدود */
    }
    .transaction-history-table thead {
        display: table-header-group; /* إظهار الترويسة */
    }
    .transaction-history-table thead th {
        padding: 1rem;
        font-size: 0.8rem;
        font-weight: 500;
        color: #A0AEC0;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #E2E8F0;
        background-color: #f8fafc;
    }
    .transaction-history-table tbody tr {
        display: table-row; /* إعادة الصفوف إلى وضعها الطبيعي */
        border: none;
        margin-bottom: 0;
        box-shadow: none;
        background-color: transparent;
    }
    .transaction-history-table tbody td {
        display: table-cell; /* إعادة الخلايا إلى وضعها الطبيعي */
        text-align: left;
        padding: 1.25rem 1rem;
        border-bottom: 1px solid #f1f5f9; /* إضافة خط سفلي لكل صف */
    }
    .transaction-history-table tbody tr:last-child td {
        border-bottom: none; /* إزالة الخط من آخر صف */
    }
    /* إخفاء الليبل على الديسكتوب */
    .transaction-history-table td::before {
        display: none;
    }
}
    /* ======================================= */
    /* ====== Off-Canvas Panel Styling ====== */
    /* ======================================= */
    .offcanvas-backdrop { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.4); z-index: 1040; opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease; }
    .offcanvas-panel { position: fixed; top: 0; right: 0; width: 100%; max-width: 450px; height: 100%; background-color: #fff; z-index: 1050; box-shadow: -5px 0 15px rgba(0,0,0,0.1); transform: translateX(100%); transition: transform 0.3s ease-in-out; display: flex; flex-direction: column; }
    body.panel-open .offcanvas-backdrop { opacity: 1; visibility: visible; }
    body.panel-open .offcanvas-panel { transform: translateX(0); }
    .offcanvas-header { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem; border-bottom: 1px solid #f1f5f9; }
    .offcanvas-title { font-size: 1.5rem; font-weight: 600; }
    .close-btn { background: none; border: none; cursor: pointer; padding: 0.5rem; line-height: 1; }
    .offcanvas-body { padding: 1.5rem; overflow-y: auto; flex-grow: 1; }
    .form-group { margin-bottom: 1.25rem; }
    .form-group label { display: block; font-weight: 500; margin-bottom: 0.5rem; }
    .form-control { width: 100%; padding: 0.8rem 1rem; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 1rem; }
    .offcanvas-footer { padding: 1.5rem; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 1rem; }
    .btn-secondary-outline { background-color: transparent; border: 1px solid #ccc; color: #333; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; cursor: pointer; }
    .btn-primary-dark { background-color: #1A202C; color: #fff; border: 1px solid #1A202C; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; cursor: pointer; }
</style>
<div class="card settings-card">
    {{-- Points Section --}}
    <div class="section-header">
        <h3 class="section-title">Points <span>({{ $pointRules->count() }})</span></h3>
        <div class="slider-nav">
            <button class="btn-new-action" id="newPointRuleBtn">
                <i data-lucide="plus"></i> New Action
            </button>
            <div class="nav-arrows">
                <button class="points-swiper-prev"><i data-lucide="chevron-left"></i></button>
                <button class="points-swiper-next"><i data-lucide="chevron-right"></i></button>
            </div>
        </div>
    </div>
    <div class="swiper points-swiper">
        <div class="swiper-wrapper">
            @foreach($pointRules as $rule)
            <div class="swiper-slide">
                <div class="point-card">
                    <div class="card-icon"><i data-lucide="radio-tower"></i></div>
                    <h4 class="card-title">{{ $rule->display_text }}</h4>
                    <p class="card-details">+{{ $rule->points }} Points</p>
                    <div class="card-menu action-dropdown">
                        <button class="action-btn"><i data-lucide="more-horizontal"></i></button>
                        <div class="dropdown-menu">
                            <a href="#" class="edit-rule-btn" data-id="{{ $rule->id }}">Edit</a>
                            <form action="{{ route('points_rewards.rules.destroy', [app()->getLocale(), $rule]) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <hr class="my-5 hr-styled">

    {{-- Rewards Section --}}
    <div class="section-header">
        <h3 class="section-title">Rewards <span>({{ $rewards->count() }})</span></h3>
        <div class="slider-nav">
             <button class="btn-new-action" id="newRewardBtn">
                <i data-lucide="plus"></i> New Reward
            </button>
             <div class="nav-arrows">
                <button class="rewards-swiper-prev"><i data-lucide="chevron-left"></i></button>
                <button class="rewards-swiper-next"><i data-lucide="chevron-right"></i></button>
            </div>
        </div>
    </div>
    <div class="swiper rewards-swiper">
        <div class="swiper-wrapper">
            @foreach($rewards as $reward)
            <div class="swiper-slide">
                <div class="reward-card">
                    <div class="card-icon"><i data-lucide="gift"></i></div>
                    <h4 class="card-title">{{ $reward->title }}</h4>
                    <p class="card-details">{{ $reward->points_cost }} POINTS</p>
                    <div class="card-menu action-dropdown">
                        <button class="action-btn"><i data-lucide="more-horizontal"></i></button>
                        <div class="dropdown-menu">
                            <a href="#" class="edit-reward-btn" data-id="{{ $reward->id }}">Edit</a>
                            <form action="{{ route('points_rewards.rewards.destroy', [app()->getLocale(), $reward]) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <hr class="my-5 hr-styled">
    
    {{-- Transaction History Section --}}
    <div>
        <h3 class="section-title">Transaction History</h3>
        <table class="transaction-history-table">
    <thead>
        <tr>
            <th>DATE</th>
            <th>USER NAME</th>
            <th>POINTS ADDED/DEDUCTED</th>
            <th>TRANSACTION REASON</th>
            <th>ACTIONS</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transactions as $transaction)
        <tr>
            <td data-label="DATE">{{ $transaction->created_at->format('d/m/Y') }}</td>
            <td data-label="USER NAME">
                <div class="user-cell">
                    <img src="{{ optional($transaction->user)->image_url ?? asset('public/assets/img/author-nav.jpg') }}" alt="">
                    <div>
                        <span class="user-name">{{ optional($transaction->user)->name }}</span>
                        <span class="user-email">{{ optional($transaction->user)->email }}</span>
                    </div>
                </div>
            </td>
            <td data-label="POINTS">
                <span class="{{ $transaction->points > 0 ? 'points-added' : 'points-deducted' }}">
                    {{ $transaction->points > 0 ? '+' : '' }}{{ $transaction->points }}
                </span>
            </td>
            <td data-label="REASON">{{ $transaction->description }}</td>
            <td data-label="ACTIONS">
                 <div class="action-dropdown">
                    <button class="action-btn"><i data-lucide="more-horizontal"></i></button>
                    <div class="dropdown-menu">
                        {{-- Actions for transactions can be added here --}}
                    </div>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center p-4">No transactions yet.</td></tr>
        @endforelse
    </tbody>
</table>
        {{ $transactions->links() }}
    </div>
</div>

<!--{{-- Include Modals --}}-->
<!--@include('admin.components.settings._points-rule-form')-->
<!--@include('admin.components.settings._reward-form')-->



{{-- =============================================== --}}
{{-- ========= Off-Canvas Panels ========== --}}
{{-- =============================================== --}}

<!-- Point Rule Panel -->
<div class="offcanvas-backdrop"></div>
<div class="offcanvas-panel" id="pointRulePanel">
    <form id="pointRuleForm" action="" method="POST">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="pointRulePanelTitle">New Point Rule</h5>
            <button type="button" class="close-btn"><i data-lucide="x"></i></button>
        </div>
        <div class="offcanvas-body">
            <div class="form-group">
                <label>Display Text</label>
                <input type="text" name="display_text" class="form-control" placeholder="e.g., Live session attendance" required>
            </div>
            <div class="form-group">
                <label>Action Type (Unique Key)</label>
                <input type="text" name="action_type" class="form-control" placeholder="e.g., live_session_attendance" required>
            </div>
            <div class="form-group">
                <label>Points</label>
                <input type="number" name="points" class="form-control" placeholder="10" required>
            </div>
        </div>
        <div class="offcanvas-footer">
            <button type="button" class="btn btn-secondary-outline cancel-btn">Cancel</button>
            <button type="submit" class="btn btn-primary-dark">Save</button>
        </div>
    </form>
</div>

<!-- Reward Panel -->
<div class="offcanvas-panel" id="rewardPanel">
    <form id="rewardForm" action="" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="rewardPanelTitle">New Reward</h5>
            <button type="button" class="close-btn"><i data-lucide="x"></i></button>
        </div>
        <div class="offcanvas-body">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control" placeholder="e.g., 10% Discount" required>
            </div>
             <div class="form-group">
                <label>Points Cost</label>
                <input type="number" name="points_cost" class="form-control" placeholder="100" required>
            </div>
            <div class="form-group">
                <label>Image (Optional)</label>
                <input type="file" name="image" class="form-control">
            </div>
        </div>
        <div class="offcanvas-footer">
            <button type="button" class="btn btn-secondary-outline cancel-btn">Cancel</button>
            <button type="submit" class="btn btn-primary-dark">Save</button>
        </div>
    </form>
</div>


<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ===============================================
    // ========= Initialize Swipers (FINAL FIX) ======
    // ===============================================
    const swiperOptions = {
        // لا نستخدم slidesPerView: 'auto' هنا
        spaceBetween: 20,
        navigation: {}, // سيتم تعيينها لكل instance
        // Breakpoints هي الطريقة المضمونة للتحكم في العرض
        breakpoints: {
            // شاشات الجوال: عرض بطاقة ونصف تقريبًا
            320: {
                slidesPerView: 1.2,
                spaceBetween: 15
            },
            // شاشات الجوال الأكبر
            480: {
                slidesPerView: 1.5,
                spaceBetween: 15
            },
            // شاشات التابلت
            768: {
                slidesPerView: 2.2,
                spaceBetween: 20
            },
            // شاشات الديسكتوب الصغيرة
            1024: {
                slidesPerView: 3,
                spaceBetween: 20
            },
            // شاشات الديسكتوب الكبيرة
            1400: {
                slidesPerView: 4,
                spaceBetween: 20
            }
        }
    };

    const pointsSwiper = new Swiper('.points-swiper', {
        ...swiperOptions,
        navigation: {
            nextEl: '.points-swiper-next',
            prevEl: '.points-swiper-prev',
        }
    });

    const rewardsSwiper = new Swiper('.rewards-swiper', {
        ...swiperOptions,
        navigation: {
            nextEl: '.rewards-swiper-next',
            prevEl: '.rewards-swiper-prev',
        }
    });
    // ===============================================
    // ========= Generic Panel Control Logic =========
    // ===============================================
    function initializePanel(panelId, openBtnId, formId, titleId, createUrl) {
        const panel = document.getElementById(panelId);
        if (!panel) return;

        const openBtn = document.getElementById(openBtnId);
        const form = document.getElementById(formId);
        const title = document.getElementById(titleId);
        const closeBtns = panel.querySelectorAll('.close-btn, .cancel-btn');
        const backdrop = document.querySelector('.offcanvas-backdrop');

        const openPanel = () => {
            // Ensure only one panel is open at a time
            document.querySelectorAll('.offcanvas-panel').forEach(p => {
                if(p.id !== panelId) p.closest('body').classList.remove('panel-open');
            });
            document.body.classList.add('panel-open');
        };
        const closePanel = () => document.body.classList.remove('panel-open');

        // Open for CREATE
        if (openBtn) {
            openBtn.addEventListener('click', () => {
                title.textContent = `New ${panelId.includes('Rule') ? 'Point Rule' : 'Reward'}`;
                form.action = createUrl;
                form.querySelector('[name="_method"]').value = 'POST';
                form.reset();
                // Reset image preview if it exists
                const preview = form.querySelector('img.preview');
                if (preview) preview.style.display = 'none';
                openPanel();
            });
        }

        // Close listeners
        closeBtns.forEach(btn => btn.addEventListener('click', closePanel));
        if(backdrop) backdrop.addEventListener('click', closePanel);

        return { form, openPanel };
    }

    // --- Initialize Panels ---
    const { form: pointRuleForm, openPanel: openPointRulePanel } = initializePanel(
        'pointRulePanel',
        'newPointRuleBtn',
        'pointRuleForm',
        'pointRulePanelTitle',
        `{{ route('points_rewards.rules.store', app()->getLocale()) }}`
    );

    const { form: rewardForm, openPanel: openRewardPanel } = initializePanel(
        'rewardPanel',
        'newRewardBtn',
        'rewardForm',
        'rewardPanelTitle',
        `{{ route('points_rewards.rewards.store', app()->getLocale()) }}`
    );

    // ===============================================
    // ========= Edit & Dropdown Logic ===============
    // ===============================================
    document.querySelector('.settings-card').addEventListener('click', async function(e) {
        const actionBtn = e.target.closest('.action-btn');
        const editRuleBtn = e.target.closest('.edit-rule-btn');
        const editRewardBtn = e.target.closest('.edit-reward-btn');

        // --- Handle Dropdown Toggle ---
        if (actionBtn) {
            e.stopPropagation();
            const currentDropdown = actionBtn.closest('.action-dropdown');
            document.querySelectorAll('.action-dropdown.open').forEach(dropdown => {
                if (dropdown !== currentDropdown) dropdown.classList.remove('open');
            });
            currentDropdown.classList.toggle('open');
        }

        // --- Handle Edit Rule Button ---
        if (editRuleBtn) {
            e.preventDefault();
            const ruleId = editRuleBtn.dataset.id;
            const response = await fetch(`/{{ app()->getLocale() }}/admin/settings/points-rewards/rules/${ruleId}/edit`);
            const data = await response.json();
            
            pointRuleForm.action = `/{{ app()->getLocale() }}/admin/settings/points-rewards/rules/${ruleId}`;
            pointRuleForm.querySelector('[name="_method"]').value = 'PUT';
            pointRuleForm.querySelector('[name="display_text"]').value = data.display_text;
            pointRuleForm.querySelector('[name="action_type"]').value = data.action_type;
            pointRuleForm.querySelector('[name="points"]').value = data.points;
            
            document.getElementById('pointRulePanelTitle').textContent = 'Edit Point Rule';
            openPointRulePanel();
        }

        // --- Handle Edit Reward Button ---
        if (editRewardBtn) {
            e.preventDefault();
            const rewardId = editRewardBtn.dataset.id;
            const response = await fetch(`/{{ app()->getLocale() }}/admin/settings/points-rewards/rewards/${rewardId}/edit`);
            const data = await response.json();
            
            rewardForm.action = `/{{ app()->getLocale() }}/admin/settings/points-rewards/rewards/${rewardId}`;
            rewardForm.querySelector('[name="_method"]').value = 'POST';
            rewardForm.querySelector('[name="title"]').value = data.title;
            rewardForm.querySelector('[name="points_cost"]').value = data.points_cost;

            document.getElementById('rewardPanelTitle').textContent = 'Edit Reward';
            openRewardPanel();
        }
    });

    // --- Global click listener to close dropdowns ---
    window.addEventListener('click', (e) => {
        if (!e.target.closest('.action-dropdown')) {
            document.querySelectorAll('.action-dropdown.open').forEach(d => d.classList.remove('open'));
        }
    });
});
</script>
@endpush