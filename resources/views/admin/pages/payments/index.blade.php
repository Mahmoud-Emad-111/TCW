@extends('layout.new_app')
@section('title', 'Payments')

@push('styles')
<style>
   .payments-page { 
        background-color: #fff; 
        padding: 2rem; /* يمكنك تعديل هذا حسب الحاجة */
    }

    /* تغيير: جعل شريط البحث يمتد ويأخذ تصميم الصورة */
    .page-search-bar { 
        display: flex; 
        align-items: center; 
        background-color: #fff; 
        border: none; /* إزالة الحدود */
        border-bottom: 1px solid #eef2f6; /* إضافة خط سفلي فقط */
        border-radius: 0; /* إزالة الحواف الدائرية */
        padding: 1rem 0; /* تعديل الـ padding */
        margin-bottom: 2rem; 
    }
    .page-search-bar input { 
        border: none; 
        outline: none; 
        width: 100%; 
        margin-left: 0.75rem; 
        font-size: 1rem; 
        background-color: transparent;
    }
    
    /* ================================== */
    /* ===    Statistics Card Styles  === */
    /* ================================== */
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem; }
    /* تغيير: جعل البطاقات بدون ظل وبحدود سفلية فقط */
    .stats-card { 
        background-color: #fff; 
        padding: 1.5rem; 
        border-radius: 1rem; /* الحفاظ على الحواف الدائرية */
        border: 1px solid #f1f5f9; /* إضافة حد خفيف */
        box-shadow: none; /* إزالة الظل */
    }
    .stats-card .title { color: #64748b; font-size: 0.875rem; margin: 0; }
    .stats-card .value { font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-top: 0.5rem; display: flex; align-items: center; gap: 0.5rem; }
    .stats-card .currency-icon { width: 24px; height: 24px; }
    
    /* ================================== */
    /* ===     Transactions Section   === */
    /* ================================== */
    .transactions-section { background-color: #fff; border-radius: 1rem; padding: 0; } /* إزالة الـ padding ليتناسب مع الجدول */
    .transactions-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding: 0 1rem; }
    .transactions-header .header-left { display: flex; align-items: center; gap: 1.5rem; }
    .transactions-header h2 { font-size: 1.25rem; font-weight: 600; margin: 0; }

    /* تغيير: تصميم أزرار الفلترة ليطابق الصورة */
    .transactions-filters { 
        display: flex; 
        background-color: #f1f5f9; /* لون الخلفية الرمادي */
        padding: 4px; 
        border-radius: 0.6rem; 
    }
    .filter-btn { 
        padding: 0.5rem 1.25rem; 
        border: none; 
        background: transparent; 
        border-radius: 0.5rem; 
        font-weight: 500; 
        cursor: pointer; 
        color: #64748b; 
    }
    .filter-btn.active { 
        background-color: #fff; 
        color: #1e293b; 
        box-shadow: 0 1px 3px rgba(0,0,0,0.05); 
    }

    /* تغيير: تصميم زر "New Transaction" */
    .btn-new-transaction { 
        background-color: #fff; 
        color: #1a202c; 
        border: 1px solid #e2e8f0; /* تغيير لون الحد */
        padding: 0.6rem 1.2rem; 
        border-radius: 99px; 
        font-weight: 500; 
        display: inline-flex; 
        align-items: center; 
        gap: 0.5rem; 
        cursor: pointer; 
        transition: background-color 0.2s;
    }
    .btn-new-transaction:hover {
        background-color: #f8fafc;
    }
    
    /* Table Styles */
    table { width: 100%; border-collapse: collapse; }
    th { color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid #f1f5f9; padding: 1rem; text-align: left; }
    td { padding: 1rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    tbody tr:last-child td { border-bottom: none; } /* إزالة الخط السفلي لآخر عنصر */
    .user-cell { display: flex; align-items: center; gap: 0.75rem; }
    .user-cell img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
    .user-cell .user-name { font-weight: 500; }
    .user-cell .user-email { font-size: 0.8rem; color: #64748b; }

    /* تغيير: تصميم حالات الدفع ليطابق الصورة */
    .status-badge { padding: 0.25rem 0.75rem; border-radius: 99px; font-size: 0.75rem; font-weight: 600; text-align: center; }
    .status-paid, .status-success { background-color: #e0f2f1; color: #00796b; } /* Paid: أخضر فاتح */
    .status-pending { background-color: #fff8e1; color: #f9a825; } /* Pending: أصفر فاتح */
    .status-canceled, .status-failed { background-color: #ffebee; color: #c62828; } /* Canceled: أحمر فاتح */

    /* Action Dropdown Styles */
    .action-dropdown { position: relative; }
    .action-btn { background: none; border: none; cursor: pointer; padding: 0.25rem; }
    .dropdown-menu { display: none; position: absolute; right: 0; top: 100%; margin-top: 0.5rem; background: #fff; border-radius: 0.75rem; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); z-index: 10; width: 140px; overflow: hidden; border: 1px solid #f1f5f9; }
    .action-dropdown.open .dropdown-menu { display: block; }
    .dropdown-menu a, .dropdown-menu button { display: block; width: 100%; padding: 0.75rem 1rem; text-align: left; background: none; border: none; cursor: pointer; font-size: 0.875rem; color: #334155; text-decoration: none; }
    .dropdown-menu a:hover, .dropdown-menu button:hover { background-color: #f8fafc; }
    .dropdown-menu .delete-btn { color: #dc2626; }
    
    /* === Pagination Styles === */
    .pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        border-top: 1px solid #f1f5f9;
        font-size: 0.875rem;
        color: #64748b;
    }
    .pagination-controls { display: flex; align-items: center; gap: 1rem; }
    .pagination-controls .page-info { font-weight: 500; }
    .pagination-controls .nav-btn { background: none; border: none; cursor: pointer; padding: 0.25rem; color: #64748b; }
    .pagination-controls .nav-btn:disabled { color: #cbd5e1; cursor: not-allowed; }


    /* ================================== */
    /* ===    Slide-in Panel Styles   === */
    /* ================================== */
    .slide-in-panel { position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 1050; visibility: hidden; }
    .slide-in-panel.is-open { visibility: visible; }
    .panel-overlay { position: absolute; width: 100%; height: 100%; background: rgba(0,0,0,0.5); opacity: 0; transition: opacity 0.3s ease; }
    .slide-in-panel.is-open .panel-overlay { opacity: 1; }
    .panel-content { position: absolute; top: 0; right: 0; width: 100%; max-width: 450px; height: 100%; background: #fff; transform: translateX(100%); transition: transform 0.3s ease; display: flex; flex-direction: column; }
    .slide-in-panel.is-open .panel-content { transform: translateX(0); }
    .panel-header { padding: 1.5rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eef2f6; }
    .panel-header h2 { font-size: 1.25rem; font-weight: 600; }
    .panel-body { flex-grow: 1; padding: 1.5rem; overflow-y: auto; background-color: #f8fafc; }
    .form-group { margin-bottom: 1.5rem; }
    .form-group label { font-weight: 500; color: #4a5568; display: block; margin-bottom: 0.5rem; }
    .form-control { width: 100%; border-radius: 0.75rem; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; background-color: #fff; }
    .panel-footer { padding: 1.5rem; border-top: 1px solid #e2e8f0; display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; background-color: #fff; }
    .footer-btn { padding: 0.8rem; border-radius: 99px; font-weight: 600; text-align: center; cursor: pointer; }
    .btn-cancel { background: #fff; border: 1.5px solid #e2e8f0; color: #4a5568; }
    .btn-save { background: #1a202c; border: 1.5px solid #1a202c; color: #fff; }
     /* ================================== */
    /* === CORRECTED DROPDOWN STYLES  === */
    /* ================================== */
    .action-dropdown { position: relative; }
    .action-btn { background: none; border: none; cursor: pointer; padding: 0.25rem; }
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
        width: 140px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
    }
    .action-dropdown.open .dropdown-menu { display: block; }
    .dropdown-menu a, .dropdown-menu button {
        display: block;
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
    .dropdown-menu a:hover, .dropdown-menu button:hover { background-color: #f8fafc; }
    .dropdown-menu .delete-btn { color: #dc2626; }
    
</style>
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>
<div class="payments-page">
    <div class="stats-grid">
        <div class="stats-card">
            <p class="title">Completed payments</p>
            <h3 class="value">
                <img src="{{ asset('public/assets/img/rial-symbol.svg') }}" class="currency-icon" alt="Currency">
                {{ number_format($stats['completed_payments'], 0) }}
            </h3>
        </div>
        <div class="stats-card">
            <p class="title">Pending payments</p>
            <h3 class="value">
                <img src="{{ asset('public/assets/img/rial-symbol.svg') }}" class="currency-icon" alt="Currency">
                {{ number_format($stats['pending_payments'], 0) }}
            </h3>
        </div>
        <div class="stats-card">
            <p class="title">Students</p>
            <h3 class="value">{{ number_format($stats['students'], 0) }}</h3>
        </div>
        <div class="stats-card">
            <p class="title">Mentors</p>
            <h3 class="value">{{ number_format($stats['mentors'], 0) }}</h3>
        </div>
    </div>


    <div class="transactions-section">
        <div class="transactions-header">
            <div class="header-left">
                <h2>Transaction History</h2>
                <div class="transactions-filters">
                    <a href="{{ route('payments.list', [app()->getLocale(), 'tab' => 'students']) }}" 
                       class="filter-btn {{ $tab == 'students' ? 'active' : '' }}">Students</a>
                    <a href="{{ route('payments.list', [app()->getLocale(), 'tab' => 'mentors']) }}" 
                       class="filter-btn {{ $tab == 'mentors' ? 'active' : '' }}">Mentors</a>
                </div>
            </div>
<button id="newTransactionBtn" class="btn-new-transaction">
    <i data-lucide="plus"></i> New Transaction
</button>
</div>
        
        <table>
            <thead>
                <tr>
                    <th>DATE & TIME</th>
                    <th>USER NAME</th>
                    <th>PROGRAMME TITLE</th>
                    {{-- Conditionally show Price or Earnings --}}
                    @if($tab == 'mentors')
                        <th>EARNINGS</th>
                    @else
                        <th>PRICE</th>
                    @endif
                    <th>METHOD</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                 @forelse($transactions as $transaction)
                <tr data-transaction='@json($transaction)'>
<td>
    @if($transaction->created_at)
        {{ $transaction->created_at->format('d M, h:i A') }}
    @else
        N/A
    @endif
</td>
<td>
                        <div class="user-cell">
                            @if($tab == 'mentors')
                                <img src="{{ optional(optional($transaction->instructor)->user)->image_url ?? asset('public/assets/img/author-nav.jpg') }}" alt="">
                                <div>
                                    <span class="user-name">{{optional(optional($transaction->instructor)->user)->name }}</span>
                                    <span class="user-email">{{ optional(optional($transaction->instructor)->user)->email }}</span>
                                </div>
                            @else
                                <img src="{{ optional($transaction->student)->image_url ?? asset('public/assets/img/author-nav.jpg') }}" alt="">
                                <div>
                                    <span class="user-name">{{ optional($transaction->student)->name }}</span>
                                    <span class="user-email">{{ optional($transaction->student)->email }}</span>
                                </div>
                            @endif
                        </div>
                    </td>
                    <td>{{ optional($transaction->course)->title }}</td>
                    <td>
                        @if($tab == 'mentors')
                            ${{ number_format($transaction->instructor_commission - $transaction->instructor_expense, 2) }}
                        @else
                                            <img src="{{ asset('public/assets/img/rial-symbol.svg') }}" class="currency-icon" alt="Currency">
{{ number_format($transaction->amount, 2) }}
                        @endif
                    </td>
                    <td>{{ optional($transaction->enrollment)->payment_method ?? 'Manual' }}</td>
                    <td><span class="status-badge status-{{ strtolower($transaction->status) }}">{{ ucfirst($transaction->status) }}</span></td>
                    <td>
                        <div class="action-dropdown">
                            <button class="action-btn"><i data-lucide="more-vertical"></i></button>
                            <div class="dropdown-menu">
                                <a href="#" class="edit-btn" data-id="{{ $transaction->id }}">Edit</a>
                                <form action="{{ route('payments.destroy', [app()->getLocale(), $transaction->id]) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center p-4">No transactions found for this tab.</td></tr>
                @endforelse
            </tbody>
        </table>
@if ($transactions->hasPages())
<div class="pagination-container">
    <div class="page-summary">
        {{ $transactions->firstItem() }}-{{ $transactions->lastItem() }} of {{ $transactions->total() }} items
    </div>
    <div class="pagination-controls">
        <span class="page-info">
            {{ $transactions->currentPage() }} of {{ $transactions->lastPage() }} pages
        </span>
        <div class="nav-buttons">
            <a href="{{ $transactions->previousPageUrl() }}" class="nav-btn" {{ $transactions->onFirstPage() ? 'disabled' : '' }}>
                <i data-lucide="chevron-left"></i>
            </a>
            <a href="{{ $transactions->nextPageUrl() }}" class="nav-btn" {{ !$transactions->hasMorePages() ? 'disabled' : '' }}>
                <i data-lucide="chevron-right"></i>
            </a>
        </div>
    </div>
</div>
@endif

    </div>
</div>

<!-- Slide-in Panel for New/Edit Transaction -->
<div id="transactionPanel" class="slide-in-panel">
    <div class="panel-overlay"></div>
    <div class="panel-content">
        <form id="transactionForm" action="" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <div class="panel-header">
                <h2 id="panelTitle">New Transaction</h2>
                <button type="button" class="close-panel-btn"><i data-lucide="x"></i></button>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <label>Date</label>
                    <input type="text" class="form-control" value="{{ now()->format('D, j M Y') }}" readonly>
                </div>
                <div class="form-group">
                    <label for="user_id">User Name</label>
                    <select name="user_id" id="user_id" class="form-control" required>
                         @foreach($users as $user) <option value="{{ $user->id }}">{{ $user->name }}</option> @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="course_id">Programme title</label>
                     <select name="course_id" id="course_id" class="form-control" required>
                         @foreach($courses as $course) <option value="{{ $course->id }}">{{ $course->title }}</option> @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="amount">Price</label>
                    <input type="number" step="0.01" id="amount" name="amount" class="form-control" placeholder="99" required>
                </div>
                <div class="form-group">
                    <label for="payment_method">Method</label>
                    <input type="text" id="payment_method" name="payment_method" class="form-control" placeholder="Credit Card" required>
                </div>
                <div class="form-group">
                    <label for="payment_status">Status</label>
                    <select name="payment_status" id="payment_status" class="form-control" required>
                        <option value="success">Paid</option>
                        <option value="pending">Pending</option>
                        <option value="failed">Canceled</option>
                    </select>
                </div>
            </div>
            <div class="panel-footer">
                <button type="button" class="footer-btn btn-cancel">Cancel</button>
                <button type="submit" class="footer-btn btn-save">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Panel Control Logic ---
    const panel = document.getElementById('transactionPanel');
    const newBtn = document.getElementById('newTransactionBtn');
    
    if (panel && newBtn) {
        const form = panel.querySelector('#transactionForm');
        const title = panel.querySelector('#panelTitle');
        const methodInput = panel.querySelector('#formMethod');
        const closeBtns = panel.querySelectorAll('.close-panel-btn, .btn-cancel, .panel-overlay');

        const openPanel = (mode = 'create', data = null) => {
            if (mode === 'edit' && data) {
                title.textContent = 'Edit Transaction';
                form.action = `/{{ app()->getLocale() }}/admin/payments/${data.id}`;
                methodInput.value = 'PUT';

                // Populate form fields from data object
                form.querySelector('#user_id').value = data.user_id;
                form.querySelector('#course_id').value = data.course_id;
                form.querySelector('#amount').value = data.amount;
                form.querySelector('#payment_method').value = data.enrollment?.payment_method || 'Manual';
                form.querySelector('#payment_status').value = data.status.toLowerCase();
            } else {
                title.textContent = 'New Transaction';
                form.action = `{{ route('payments.store', app()->getLocale()) }}`;
                methodInput.value = 'POST';
                form.reset();
            }
            panel.classList.add('is-open');
        };

        const closePanel = () => panel.classList.remove('is-open');

        newBtn.addEventListener('click', () => openPanel('create'));
        closeBtns.forEach(btn => btn.addEventListener('click', closePanel));

        // --- Edit Button Logic ---
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const row = this.closest('tr');
                if (row && row.dataset.transaction) {
                    const data = JSON.parse(row.dataset.transaction);
                    openPanel('edit', data);
                }
            });
        });
    }

    // --- Dropdown Logic ---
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