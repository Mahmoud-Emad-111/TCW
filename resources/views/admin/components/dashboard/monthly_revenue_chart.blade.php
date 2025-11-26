<div class="card">
    <div class="card-header">
        <h5 class="card-title">Monthly Revenue Overview</h5>
    </div>
    <div class="card-body">
        <p class="revenue-total">
            <img src="{{ asset('public/assets/img/rial-symbol.svg') }}" height="24" alt="Currency">
            <span>{{ number_format(array_sum($data['earning']['monthly_graph']['data']), 2) }}</span>
        </p>
        <div class="chart-container">
            <canvas id="monthlyRevenueChart"></canvas>
        </div>
    </div>
</div>