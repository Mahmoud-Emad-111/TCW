<style>
    .stat-card-value {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .currency-symbol-img {
        height: 1em;
        width: auto;
    }
</style>

{{-- Card 1: Earnings --}}
<div class="stat-card">
    <div class="stat-card-icon" style="background-color: #FDF6E8;">
        <i data-lucide="bar-chart-big" style="color: #D4A35B;"></i>
    </div>
    <div class="stat-card-info">
        <span class="stat-card-title">Earnings</span>
        <span class="stat-card-value">
            <img src="{{ asset('public/assets/img/rial-symbol.svg') }}" alt="Riyal" class="currency-symbol-img">
            {{-- ==================  تم التصحيح هنا  ================== --}}
            <span>{{ number_format($data['stats']['earnings'], 2) }}</span>
        </span>
    </div>
</div>

{{-- Card 2: Pending Payments --}}
<div class="stat-card">
    <div class="stat-card-icon" style="background-color: #FEF9C3;">
        <i data-lucide="clock" style="color: #CA8A04;"></i>
    </div>
    <div class="stat-card-info">
        <span class="stat-card-title">Pending payments</span>
        <span class="stat-card-value">
             <img src="{{ asset('public/assets/img/rial-symbol.svg') }}" alt="Riyal" class="currency-symbol-img">
             {{-- ==================  تم التصحيح هنا  ================== --}}
            <span>{{ number_format($data['stats']['pending_payments'], 2) }}</span>
        </span>
    </div>
</div>

{{-- Card 3: Students --}}
<div class="stat-card">
    <div class="stat-card-icon" style="background-color: #E0E7FF;">
        <i data-lucide="users" style="color: #4338CA;"></i>
    </div>
    <div class="stat-card-info">
        <span class="stat-card-title">Students</span>
         {{-- ==================  تم التصحيح هنا  ================== --}}
        <span class="stat-card-value">{{ number_format($data['stats']['students']) }}</span>
    </div>
</div>

{{-- Card 4: Mentors (Instructors) --}}
<div class="stat-card">
    <div class="stat-card-icon" style="background-color: #E0F2FE;">
        <i data-lucide="user-check" style="color: #0284C7;"></i>
    </div>
    <div class="stat-card-info">
        <span class="stat-card-title">Mentors</span>
         {{-- ==================  تم التصحيح هنا  ================== --}}
        <span class="stat-card-value">{{ number_format($data['stats']['mentors']) }}</span>
    </div>
</div>