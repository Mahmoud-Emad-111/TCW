<style>
.stat-cards-container {
    display: flex;
    gap: 20px; 
    margin-bottom: 30px;
    flex-wrap: wrap; 
}

.stat-card {
    flex: 1; 
    min-width: 220px; 
    background-color: #ffffff; 
    border-radius: 12px; 
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); 
    display: flex;
    align-items: center;
    gap: 15px;
    border: 1px solid #f0f0f0;
}

.stat-card-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%; 
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0; 
}

.stat-card-info {
    display: flex;
    flex-direction: column;
}

.stat-card-title {
    font-size: 14px;
    color: #6b7280; 
    margin-bottom: 4px;
    font-weight: 500;
}

.stat-card-value {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 24px;
    font-weight: 700;
    color: #1f2937;
}

/* 5. تنسيق رمز العملة (Riyal Symbol) */
.currency-symbol-img {
    height: 1.2em;
    width: auto;
}

/* تخصيص لون الأرباح */
.stat-card-info.earnings .stat-card-value {
    color: #D4A35B; /* لون الأرباح ليتناسب مع أيقونة الـ Earnings */
}
</style>

{{-- ابدأ هنا لتجميع البطاقات في صف واحد --}}
<div class="stat-cards-container">

    {{-- Card 1: Earnings --}}
    <div class="stat-card">
        <div class="stat-card-icon" style="background-color: #FDF6E8;">
            <i data-lucide="bar-chart-big" style="color: #D4A35B;"></i>
        </div>
        <div class="stat-card-info earnings"> {{-- أضفنا كلاس 'earnings' لتخصيص اللون --}}
            <span class="stat-card-title">Earnings</span>
            <span class="stat-card-value">
                <img src="{{ asset('public/assets/img/rial-symbol.svg') }}" alt="Riyal" class="currency-symbol-img">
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
            <span class="stat-card-title">Subscription</span>
            <span class="stat-card-value">
                <img src="{{ asset('public/assets/img/rial-symbol.svg') }}" alt="Riyal" class="currency-symbol-img">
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
            <span class="stat-card-value">{{ number_format($data['stats']['mentors']) }}</span>
        </div>
    </div>
    
</div>