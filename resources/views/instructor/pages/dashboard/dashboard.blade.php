@extends('layout.instructor')
@section('title', $title)
@section('description', $description)

@push('styles')
{{-- CDN for the calendar library's CSS file --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.3.3/dist/css/datepicker.min.css">
<style>
    .dashboard-page { padding: 1rem; background-color: #F9FAFB; }
    /* General Styles */
    .card { background-color: #fff; border-radius: 1.25rem; box-shadow: 0 4px 12px rgba(0,0,0,0.04); padding: 1.5rem; }
    
    /* Header */
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
    .search-bar { display: flex; align-items: center; background-color: #fff; border: 1px solid #eef2f6; border-radius: 0.75rem; padding: 0.75rem 1rem; flex-grow: 1; max-width: 400px; }
    .search-bar input { border: none; outline: none; width: 100%; margin-left: 0.75rem; }

    /* Notifications */
    .notifications-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
    .notifications-header h2 { font-size: 1.5rem; font-weight: 600; }
    .notifications-header .see-all { color: #B7924F; text-decoration: none; font-weight: 500; }
    .notifications-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }
    .notification-card { background-color: #fff; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }

    /* Main Grid */
    .main-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-top: 2rem; }
    
    /* Student Chart */
    .chart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
    .chart-header h3 { font-size: 1.125rem; font-weight: 600; }
    .chart-filter { border: 1px solid #eef2f6; padding: 0.5rem 0.75rem; border-radius: 0.5rem; }
    .chart-container { height: 300px; }
    
    /* Calendar */
    .calendar-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
    .calendar-header h3 { font-size: 1.125rem; font-weight: 600; }
    .calendar-nav button { background:none; border:none; cursor:pointer; }
    .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); text-align: center; }
    .calendar-grid .day-name { color: #94a3b8; font-size: 0.8rem; margin-bottom: 1rem; }
    .calendar-grid .date-cell { padding: 0.5rem; font-weight: 500; }
    .calendar-grid .date-cell.has-event { position: relative; }
    .calendar-grid .date-cell.has-event::after { content: ''; position: absolute; bottom: 5px; left: 50%; transform: translateX(-50%); width: 4px; height: 4px; background-color: #B7924F; border-radius: 50%; }

    /* Transaction History */
    .transactions-section { grid-column: 1 / -1; margin-top: 2rem; }
    .transactions-section h2 { font-size: 1.5rem; font-weight: 600; margin-bottom: 1rem; }
    table { width: 100%; border-collapse: collapse; }
    th { color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid #f1f5f9; padding: 1rem; text-align: left; }
    td { padding: 1rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .amount-cell { font-weight: 600; }
    .amount-cell .icon { margin-left: 0.25rem; }
    .amount-cell.positive .icon { color: #16a34a; }
    .amount-cell.negative .icon { color: #dc2626; transform: rotate(180deg); }
    .status-badge { padding: 0.25rem 0.75rem; border-radius: 99px; font-size: 0.75rem; font-weight: 600; }
    .status-successful { background-color: #dcfce7; color: #16a34a; }
    
     /* Styles for the new real calendar */
    .datepicker {
        width: 100%;
        border: none;
        padding: 0;
    }
    .datepicker-header, .datepicker-controls { background-color: transparent !important; }
    .datepicker-view, .datepicker-grid { width: 100%; }
    .datepicker-cell.selected { background-color: #B7924F !important; }
    .datepicker-cell.today { background-color: #f0f0f0 !important; }

    /* Notification Card adjustments */
    .notification-card {
        display: flex; flex-direction: column; justify-content: space-between;
        min-height: 120px;
    }
    .notification-card h4 { font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem; }
    .notification-card p { font-size: 0.875rem; color: #64748b; }
     /* =============================================== */
    /* ===      CUSTOM CALENDAR STYLES TO MATCH FIGMA      === */
    /* =============================================== */
    #calendar-container .datepicker {
        width: 100%;
        font-family: 'Poppins', sans-serif; /* Use the main font */
    }

    /* Header: "Mar 2025" and arrows */
    #calendar-container .datepicker-header {
        padding: 0;
        margin-bottom: 1.5rem;
    }
    #calendar-container .datepicker-title {
        color: #1a202c;
        font-size: 1.25rem;
        font-weight: 600;
        text-align: left;
    }
    #calendar-container .datepicker-controls .prev-btn,
    #calendar-container .datepicker-controls .next-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
    }
    #calendar-container .datepicker-controls .prev-btn:hover,
    #calendar-container .datepicker-controls .next-btn:hover {
        background-color: #f8fafc;
    }

    /* Days of the week: Mon, Tue, etc. */
    #calendar-container .datepicker-main {
        padding: 0;
    }
    #calendar-container .days-of-week .dow {
        color: #a0aec0;
        font-size: 0.875rem;
        font-weight: 500;
        height: 40px;
    }

    /* Dates: 1, 2, 3, etc. */
    #calendar-container .datepicker-grid {
        gap: 0.5rem; /* Add some space between date cells */
    }
    #calendar-container .datepicker-cell {
        border-radius: 50%;
        height: 36px;
        font-weight: 500;
        font-size: 0.875rem;
        transition: background-color 0.2s;
    }
    #calendar-container .datepicker-cell.focused:not(.selected),
    #calendar-container .datepicker-cell:not(.selected):hover {
        background-color: #f1f5f9;
    }
    #calendar-container .datepicker-cell.selected {
        background-color: #B7924F !important;
        color: #fff;
    }
    #calendar-container .datepicker-cell.today:not(.selected) {
        background-color: transparent;
        border: 1.5px solid #e2e8f0;
    }
    #calendar-container .datepicker-cell.prev,
    #calendar-container .datepicker-cell.next {
        color: #cbd5e0; /* Gray out dates from other months */
    }

    /* The event dot below the date */
    .datepicker-cell.has-event {
        position: relative;
    }
    .datepicker-cell.has-event::after {
        content: '';
        position: absolute;
        bottom: 6px; /* Adjust position */
        left: 50%;
        transform: translateX(-50%);
        width: 5px;
        height: 5px;
        background-color: #B7924F;
        border-radius: 50%;
    }
    .datepicker-cell.selected.has-event::after {
        background-color: #fff; /* Dot color for selected date */
    }
    
</style>
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>

<div class="dashboard-page">


    <section class="notifications-section">
        <div class="notifications-header">
            <h2>Notifications</h2>
            <a href="#" class="see-all">See All</a>
        </div>
        <div class="notifications-grid">
            @forelse($notifications as $notification)
            <div class="notification-card">
                <div>
                    <h4>{{ $notification->title }}</h4>
                    <p>{{ Str::limit($notification->description, 80) }}</p>
                </div>
                <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
            </div>
            @empty
            <div class="notification-card"><p>No new notifications.</p></div>
            @endforelse
        </div>
    </section>

    <div class="main-grid">
        <div class="card">
            <div class="chart-header">
                <h3>New Enrolled Students</h3>
                <select id="studentChartFilter" class="chart-filter">
                    <option value="this_month" selected>This Month</option>
                </select>
            </div>
            <div class="chart-container">
                <canvas id="newStudentsChart"></canvas>
            </div>
        </div>
        <div class="card">
            <div id="calendar-container"></div>
        </div>
    </div>

    <div class="transactions-section card">
        <h2>Transaction History</h2>
        <table>
            <thead>
                <tr>
                    <th>DATE & TIME</th> <th>METHOD</th> <th>DETAILS</th> 
                    <th>AMOUNT</th> <th>STATUS</th> <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->created_at->format('d M, h:i A') }}</td>
                    <td>{{ optional($transaction->enrollment)->payment_method ?? 'Manual' }}</td>
                    <td>{{ optional($transaction->course)->title }}</td>
                    <td class="amount-cell positive">
                        {{ number_format($transaction->instructor_commission, 2) }}
                        <i data-lucide="arrow-up-right" class="icon"></i>
                    </td>
                    <td><span class="status-badge status-{{ strtolower($transaction->status) }}">{{ ucfirst($transaction->status) }}</span></td>
                    <td><i data-lucide="more-vertical"></i></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center p-4">No recent transactions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
{{-- ======================================================= --}}
{{-- ==============  تمت إضافة المكتبات هنا  ============== --}}
{{-- ======================================================= --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.3.3/dist/js/datepicker.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // ===============================================
    // 1. New Enrolled Students Chart (Real Data)
    // ===============================================
    try {
        const studentChartData = @json($studentChartData);
        const studentsCtx = document.getElementById('newStudentsChart').getContext('2d');
        if (studentChartData && studentsCtx) {
            const gradient = studentsCtx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(183, 146, 79, 0.2)');
            gradient.addColorStop(1, 'rgba(183, 146, 79, 0)');
            new Chart(studentsCtx, {
                type: 'line', 
                data: { 
                    labels: studentChartData.labels, 
                    datasets: [{ 
                        data: studentChartData.data, 
                        fill: true, 
                        backgroundColor: gradient, 
                        borderColor: '#B7924F', 
                        tension: 0.4, 
                        pointRadius: 0 
                    }] 
                },
                options: { 
                    maintainAspectRatio: false, 
                    plugins: { legend: { display: false } }, 
                    scales: { y: { display: false }, x: { grid: { display: false } } } 
                }
            });
        }
    } catch(e) {
        console.error("Error initializing student chart:", e);
    }

    // ===============================================
    // 2. Full Calendar with today's date
    // ===============================================
try {
        const calendarEl = document.getElementById('calendar-container');
        const eventDates = @json($eventDates ?? []); // Get event dates from controller
        
        if (calendarEl) {
            const datepicker = new Datepicker(calendarEl, {
                autohide: false,
                todayHighlight: true,
                // New option to add custom classes
                beforeShowDay: function (date) {
                    const formattedDate = new Date(date.getFullYear(), date.getMonth(), date.getDate()).toISOString().split('T')[0];
                    if (eventDates.includes(formattedDate)) {
                        return {
                            classes: 'has-event' // Add this class if the date is in our event list
                        };
                    }
                },
            });
        }
    } catch(e) {
        console.error("Error initializing calendar:", e);
    }

    // ===============================================
    // 3. Initialize Lucide Icons
    // ===============================================
    try {
        lucide.createIcons();
    } catch(e) {
        console.error("Error initializing Lucide icons:", e);
    }
});
</script>
@endpush