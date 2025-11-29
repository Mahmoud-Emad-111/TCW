@section('title', $title)
@section('description', $description)
@extends('layout.new_app')

<style>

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
    .charts-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
    .card { background-color: #fff; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .card-header { display: flex; justify-content: space-between; align-items: center; border-bottom: none; background: none; padding: 0 0 1rem 0; }
    .card-title { font-size: 1.125rem; font-weight: 600; color: #64748b; }
    .card-body { padding: 0; }
    .revenue-total { font-size: 2rem; font-weight: 700; color: #1a202c; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; }
    .chart-container { height: 250px; }
    .filter-select { border-radius: 0.5rem; padding: 0.25rem 0.5rem; border: 1px solid #e2e8f0; }
    .action-cell {
        position: relative;
        text-align: right;
    }
    .action-container {
        position: relative;
        display: inline-block;
    }
    .action-dropdown {
        display: none;
        position: absolute;
        right: 100%;
        top: 50%;
        transform: translateY(-50%);
        margin-right: 10px;
        background-color: white;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        z-index: 100;
        width: 120px;
        overflow: hidden;
        padding: 0.25rem 0;
    }
    .action-dropdown.show { display: block; }
    .action-item { display: flex; align-items: center; gap: 0.75rem; width: 100%; padding: 0.6rem 1rem; border: none; background: none; text-align: left; cursor: pointer; font-size: 0.9rem; color: var(--text-primary); text-decoration: none; /* Add this for consistency */ }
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

@section('content')

<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>

{{-- 2. حاوية بطاقات الإحصائيات --}}
<div class="stats-grid">
    @include('admin.components.overview_cards', ['data' => $data])

</div>

<!-- صف الرسوم البيانية -->
<div class="charts-grid">
    @include('admin.components.dashboard.monthly_revenue_chart', ['data' => $data])

    @include('admin.components.dashboard.new_students_chart', ['data' => $data])

</div>

<!-- جدول المعاملات -->
<div class="transactions-section">
    @include('admin.components.dashboard.transaction_history', ['data' => $data])

</div>
{{-- =============================================== --}}

{{-- =============================================== --}}
{{-- ===== النموذج الجانبي لتعديل المعاملات ======== --}}
{{-- =============================================== --}}
<div class="offcanvas-backdrop"></div>
<div class="offcanvas-panel" id="transactionPanel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Edit Transaction</h5>
        <button type="button" class="close-btn"><i data-lucide="x"></i></button>
    </div>
    <div class="offcanvas-body">
        {{-- إضافة قسم عرض أخطاء التحقق (Validation Errors) --}}
        @if ($errors->any())
            <div class="alert alert-danger" style="background-color: #FEE2E2; color: #991B1B; padding: 1rem; border-radius: 8px; margin-bottom: 1.25rem;">
                <ul style="margin: 0; padding-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="" method="POST" id="transactionForm">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>User Name</label>
                <input type="text" class="form-control" name="user_name" readonly style="background-color: #f8f9fa;">
            </div>

            <div class="form-group">
                <label>Programme Title</label>
                <input type="text" class="form-control" name="course_title" readonly style="background-color: #f8f9fa;">
            </div>

            <div class="form-group">
                <label>Amount</label>
                <input type="number" step="0.01" class="form-control" name="amount" placeholder="e.g., 99.99" required>
            </div>
            
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="" disabled>Select a status</option>
                    <option value="pending">Pending</option>
                    <option value="completed">Completed</option>
                    <option value="canceled">Canceled</option>
                </select>
            </div>

            <div class="offcanvas-footer">
                <button type="button" class="btn btn-secondary-outline cancel-btn">Cancel</button>
                <button type="submit" class="btn btn-primary-dark">Save Changes</button>
            </div>
        </form>
    </div>
</div>

@endsection
   @push('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // --- Chart Colors & Common Config ---
    const goldColor = '#B7924F';
    const beigeColor = '#F5EFE1';
    const blackColor = '#1A202C';

    // ===============================================
    // 1. Monthly Revenue Chart (Stacked Bar Chart)
    // ===============================================
    const revenueCtx = document.getElementById('monthlyRevenueChart')?.getContext('2d');
    if (revenueCtx) {
        const revenueChartData = @json($data['earning']['monthly_graph']);
        
        // Find a suitable max height for the "potential" bar
        const maxRevenue = Math.max(...revenueChartData.data) * 1.5 || 3000; // Default max if data is empty
        const remainingData = revenueChartData.data.map(value => Math.max(0, maxRevenue - value));

        new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: revenueChartData.labels.slice(0, 6), // Show only first 6 months
                datasets: [
                    {
                        label: 'Revenue',
                        data: revenueChartData.data.slice(0, 6),
                        backgroundColor: goldColor,
                        borderWidth: 0,
                        borderRadius: { topLeft: 6, topRight: 6 },
                        barThickness: 15,
                    },
                    {
                        label: 'Potential',
                        data: remainingData.slice(0, 6),
                        backgroundColor: beigeColor,
                        borderWidth: 0,
                        borderRadius: { topLeft: 6, topRight: 6 },
                        barThickness: 15,
                    }
                ]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: { enabled: false }
                },
                scales: {
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        grid: { drawBorder: false, borderDash: [5, 5] },
                        ticks: { padding: 10, callback: (value) => value >= 1000 ? (value / 1000) + 'k' : value }
                    },
                    x: {
                        stacked: true,
                        grid: { display: false }
                    }
                },
                responsive: true,
            }
        });
    }

    // ===============================================
    // 2. New Enrolled Students Chart (Line Chart with AJAX)
    // ===============================================
    const studentsCtx = document.getElementById('newStudentsChart')?.getContext('2d');
    const studentChartFilter = document.getElementById('studentChartFilter');
    let newStudentsChart; 

    if (studentsCtx && studentChartFilter) {
        // --- Plugin to draw the vertical hover line ---
        const verticalLinePlugin = {
            id: 'verticalLine',
            afterDraw: (chart) => {
                if (chart.tooltip?._active?.length) {
                    const ctx = chart.ctx;
                    ctx.save();
                    const activePoint = chart.tooltip._active[0];
                    ctx.beginPath();
                    ctx.moveTo(activePoint.element.x, chart.scales.y.top);
                    ctx.lineTo(activePoint.element.x, chart.scales.y.bottom);
                    ctx.lineWidth = 1;
                    ctx.strokeStyle = goldColor;
                    ctx.setLineDash([5, 5]); // Dashed line
                    ctx.stroke();
                    ctx.restore();
                }
            }
        };

        const renderStudentChart = (labels, data) => {
            const gradient = studentsCtx.createLinearGradient(0, 0, 0, 250);
            gradient.addColorStop(0, 'rgba(183, 146, 79, 0.2)');
            gradient.addColorStop(1, 'rgba(183, 146, 79, 0)');

            const chartData = {
                labels: labels,
                datasets: [{
                    label: 'New Students',
                    data: data,
                    fill: true,
                    backgroundColor: gradient,
                    borderColor: goldColor,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: goldColor,
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 2,
                }]
            };

            const chartOptions = {
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        enabled: true, mode: 'index', intersect: false,
                        backgroundColor: blackColor, titleFont: { size: 0 },
                        bodyFont: { size: 14, weight: 'bold' }, padding: 12,
                        cornerRadius: 8, displayColors: false,
                        yAlign: 'bottom',
                        callbacks: {
                            label: (context) => context.raw.toLocaleString()
                        }
                    }
                },
                scales: {
                    y: { beginAtZero: false, grid: { color: '#f0f0f0', drawBorder: false }, ticks: { padding: 10, callback: (value) => value >= 1000 ? (value / 1000) + 'k' : value } },
                    x: { grid: { display: false } }
                }
            };

            if (newStudentsChart) {
                newStudentsChart.data = chartData;
                newStudentsChart.options = chartOptions;
                newStudentsChart.update();
            } else {
                newStudentsChart = new Chart(studentsCtx, { type: 'line', data: chartData, options: chartOptions, plugins: [verticalLinePlugin] });
            }
        };

        const updateStudentChart = async () => {
            const period = studentChartFilter.value;
            try {
                const response = await fetch(`{{ route('dashboard.student_chart_data', app()->getLocale()) }}?period=${period}`);
                if (!response.ok) throw new Error('Network response was not ok');
                const result = await response.json();
                renderStudentChart(result.labels, result.data);
            } catch (error) {
                console.error('Failed to fetch chart data:', error);
            }
        };

        studentChartFilter.addEventListener('change', updateStudentChart);
        updateStudentChart(); // Initial load
    }
    
    lucide.createIcons();
});

document.addEventListener("DOMContentLoaded", function() {
    // ===============================================
    // 1. & 2. Code for Charts (No changes needed)
    // ===============================================
    // ... (الكود الخاص بالـ Charts يبقى كما هو) ...

    // ===============================================
    // 3. Transaction Panel & Dropdown Logic (UPDATED)
    // ===============================================
    const transactionSection = document.querySelector('.transactions-section');
    const transactionPanel = document.getElementById('transactionPanel');
    const transactionForm = document.getElementById('transactionForm');
    
    if (transactionSection && transactionPanel) {
        
        // --- Panel Control Elements ---
        const closeBtns = transactionPanel.querySelectorAll('.close-btn, .cancel-btn');
        const backdrop = document.querySelector('.offcanvas-backdrop');

        // --- Panel Functions ---
        const openTransactionPanel = () => {
            transactionPanel.parentElement.classList.add('panel-open');
        }
        const closeTransactionPanel = () => {
             transactionPanel.parentElement.classList.remove('panel-open');
        }
        
        closeBtns.forEach(btn => btn.addEventListener('click', closeTransactionPanel));
        if(backdrop) backdrop.addEventListener('click', closeTransactionPanel);
        
        // --- Event Delegation for Actions ---
        transactionSection.addEventListener('click', async function(e) {
            const actionButton = e.target.closest('.action-button');
            const editButton = e.target.closest('.edit-transaction-btn');

            // Handle Toggling Dropdown
            if (actionButton) {
                const currentDropdown = actionButton.nextElementSibling;
                document.querySelectorAll('.action-dropdown.show').forEach(dropdown => {
                    if (dropdown !== currentDropdown) dropdown.classList.remove('show');
                });
                currentDropdown.classList.toggle('show');
            }

            // Handle Edit Button Click
            if (editButton) {
                e.preventDefault();
                const transactionId = editButton.dataset.id;
                
                try {
                    const url = `{{ url('/transactions') }}/${transactionId}/edit`;
                    console.log('Fetching data from:', url); // For debugging
                    const response = await fetch(url);
                    
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    
                    const data = await response.json();
                    
                    // Populate the panel form
                    transactionForm.action = `{{ url('/transactions') }}/${data.id}`;
                    transactionForm.querySelector('[name="user_name"]').value = data.user_name;
                    transactionForm.querySelector('[name="course_title"]').value = data.course_title;
                    transactionForm.querySelector('[name="amount"]').value = data.amount;
                    transactionForm.querySelector('[name="status"]').value = data.status;
                    
                    openTransactionPanel();
                    
                } catch (error) {
                    console.error('Edit Error:', error);
                    alert('Could not load transaction data. Check the console (F12) for more details.');
                }
            }
        });

        // Close dropdowns if clicking outside
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.action-container')) {
                document.querySelectorAll('.action-dropdown.show').forEach(dropdown => {
                    dropdown.classList.remove('show');
                });
            }
        });
    }

    lucide.createIcons();
});
</script>
