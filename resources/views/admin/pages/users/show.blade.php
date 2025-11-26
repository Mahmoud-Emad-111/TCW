@extends('layout.new_app')
@section('title', 'Student Details')

@push('styles')
<style>
    /* ======================================= */
    /* ======== General Page Styles ======== */
    /* ======================================= */
    /* Override default app background if needed */
    body {
        background-color: #F8FAFC; /* Light Gray background */
    }
    /* Hide the default search bar if it exists from the layout */
    .page-search-bar {
        background-color: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        margin-bottom: 1.5rem;
    }

       /* ======================================= */
    /* ========== Stats Grid & Cards ========= */
    /* ======================================= */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .stat-card {
        background-color: #fff;
        padding: 1.5rem;
        border-radius: 1rem; /* حواف أكثر دائرية */
        border: 1px solid #f1f5f9; /* حدود فاتحة جدًا */
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03); /* ظل ناعم */
    }
    .stat-card .label {
        font-size: 0.875rem; /* 14px */
        color: #64748b; /* رمادي أغمق قليلاً */
        margin-bottom: 0.5rem;
        font-weight: 500;
    }
    .stat-card .value {
        font-size: 2.25rem; /* 36px, حجم كبير وواضح */
        font-weight: 700;
        color: #1e293b; /* أزرق داكن */
    }

    /* ======================================= */
    /* ========== Profile Header Card ======== */
    /* ======================================= */
    .profile-header {
        background-color: #fff;
        padding: 1.5rem;
        border-radius: 1rem;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .profile-info { display: flex; align-items: center; gap: 1rem; }
    .profile-info img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        background-color: #e2e8f0; /* خلفية رمادية للصورة الـ placeholder */
    }
    .profile-info h2 {
        font-size: 1.5rem; /* 24px */
        font-weight: 700;
        margin: 0;
        color: #1a202c;
    }
    .profile-info p { color: #64748b; margin: 0.25rem 0 0; }
    
    .profile-actions { display: flex; align-items: center; gap: 1.5rem; }
    .profile-contact { display: flex; align-items: center; gap: 1rem; }
    .contact-icon {
        width: 56px;
        height: 56px;
        background-color: #F9F8F4; /* لون البيج من التصميم */
        color: #B7924F; /* لون الأيقونة الذهبي */
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
    }
    .contact-info .label { font-size: 0.8rem; color: #64748b; }
    .contact-info .value { display: block; font-weight: 600; color: #1a202c; }

    .btn-new-programme {
        background: transparent;
        border: 1.5px solid #e2e8f0;
        color: #1a202c;
        border-radius: 99px; /* شكل الحبة */
        padding: 0.7rem 1.4rem;
        font-weight: 600;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: background-color 0.2s;
    }
    .btn-new-programme:hover {
        background-color: #f8fafc;
    }

    /* ======================================= */
/* ====== Programmes Table Styling ======= */
/* ======================================= */
.content-card {
    background-color: #fff;
    padding: 0; /* إزالة الـ padding من البطاقة الرئيسية */
    border-radius: 1rem;
    border: 1px solid #e2e8f0;
    overflow: hidden; /* لإخفاء أي زوائد من الجدول */
}
.card-body {
    padding: 0; /* إزالة الـ padding من card-body */
}

.custom-table {
    width: 100%;
    border-collapse: collapse; /* دمج الحدود لتبدو كخطوط */
    border-spacing: 0;
}
.custom-table th, .custom-table td {
    padding: 1rem 1.5rem; /* توحيد الـ padding */
    text-align: left;
    vertical-align: middle;
    white-space: nowrap;
    border-bottom: 1px solid #f1f5f9; /* خط أفقي بين كل صف */
}
.custom-table thead th {
    background-color: #f8fafc; /* خلفية رمادية فاتحة للترويسة */
    color: #64748b;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-bottom-width: 1px;
    border-color: #e2e8f0;
}
/* إزالة الخلفيات والحدود الإضافية من الصفوف */
.custom-table tbody tr:hover td {
    background-color: #f8fafc; /* تغيير لون الخلفية عند المرور بالفأرة فقط */
}
.custom-table tbody td {
    background-color: transparent;
    font-size: 0.875rem;
    color: #475569;
}
/* لا حاجة للـ border-radius على الخلايا بعد الآن */
.custom-table tbody td:first-child, .custom-table tbody td:last-child {
    border-radius: 0;
}

    /* Re-using styles from your user list for consistency */
    .user-info { display: flex; align-items: center; gap: 0.75rem; }
    .user-info .avatar { width: 32px; height: 32px; border-radius: 50%; }
    .user-info div { display: flex; flex-direction: column; }
    .user-info span { font-weight: 600; color: var(--text-primary); }
    .user-info small { color: #718096; }
    
    .status-badge { padding: 0.3rem 0.8rem; border-radius: 999px; font-weight: 600; font-size: 0.75rem; }
    .status-Active { background-color: #dcfce7; color: #16a34a; }
    .status-Ongoing { background-color: #ffedd5; color: #9a3412; }
    .status-Paused { background-color: #fee2e2; color: #b91c1c; }
</style>
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>

{{-- Stats Cards --}}
<div class="stats-grid">
    <div class="stat-card">
        <p class="label">Programmes</p>
        <h3 class="value">{{ $stats['programmes_count'] }}</h3>
    </div>
    <div class="stat-card">
        <p class="label">Tasks Finished</p>
        <h3 class="value">{{ $stats['tasks_finished'] }}</h3>
    </div>
    <div class="stat-card">
        <p class="label">Tasks not finished</p>
        <h3 class="value">{{ $stats['tasks_not_finished'] }}</h3>
    </div>
    <div class="stat-card">
        <p class="label">Mentor</p>
        <h3 class="value">{{ $stats['mentor_name'] }}</h3>
    </div>
</div>

{{-- Profile Header --}}
<div class="profile-header">
    <div class="profile-info">
        <img src="{{ $student->image_url }}" alt="{{ $student->name }}">
        <div>
            <h2>{{ $student->name }}</h2>
            <p>{{ $student->email }}</p>
        </div>
    </div>
    <div class="profile-actions">
        <div class="profile-contact">
            <div class="contact-icon"><i data-lucide="phone"></i></div>
            <div class="contact-info">
                <span>{{ $student->phone ?? 'N/A' }}</span>
            </div>
        </div>
        <a href="#" class="btn-new-programme"><i data-lucide="plus"></i> New programme</a>
    </div>
</div>

{{-- Programmes Table --}}
<div class="card content-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>CREATION DATE</th>
                        <th>PROGRAMME TITLE</th>
                        <th>INSTRUCTOR NAME & START DATE</th>
                        <th>END DATE</th>
                        <th>PLAN</th>
                        <th>SUBSCRIPTION DATE</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($programmes as $programme)
                    <tr>
                        <td>{{ $programme->created_at->format('j/n/Y') }}</td>
                        <td>{{ $programme->title }}</td>
                        <td>
                            <div class="user-info">
                                <img src="{{ optional($programme->instructor)->image_url }}" class="avatar">
                                <div>
                                    <span>{{ optional($programme->instructor)->name }}</span>
                                    {{-- Assuming start date is the creation date of the programme --}}
                                    <small>{{ $programme->created_at->format('j/n/Y') }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{-- 25/5/2025 --}}</td>
                        <td>{{ optional($student->pricingPlan)->name ?? 'VIP' }}</td>
                        <td>{{ $student->subscription_date ? \Carbon\Carbon::parse($student->subscription_date)->format('j/n/Y') : 'N/A' }}</td>
                        <td>
                            @php
                                // Logic to determine if a programme is 'Ongoing'
                                // This is an example logic, adjust as needed
                                $statusText = $programme->status ? 'Active' : 'Paused';
                                if ($programme->status && $programme->created_at->lt(now()) && true /* add end date condition here */) {
                                    $statusText = 'Ongoing';
                                }
                            @endphp
                            <span class="status-badge status-{{ $statusText }}">{{ $statusText }}</span>
                        </td>
                        <td class="action-cell">
                            <button class="action-button"><i data-lucide="more-horizontal"></i></button>
                            {{-- Dropdown menu can be included here --}}
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center" style="padding: 2rem;">This student has not enrolled in any programmes yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
        <div class="card-footer">
        {{ $programmes->links('pagination.custom_simple') }}
    </div>
</div>

@endsection