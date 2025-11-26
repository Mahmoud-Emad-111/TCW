@extends('layout.new_app')
@section('title', 'Instructor Details')

@push('styles')
<style>
    /* ======================================= */
    /* ======== General Page Styles ======== */
    /* ======================================= */
    body {
        background-color: #F8FAFC; /* Light Gray background */
    }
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
        border-radius: 1rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        display: flex; /* For icon alignment */
        flex-direction: column;
    }
    .stat-card .label-icon-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    .stat-card .label { font-size: 0.875rem; color: #64748b; }
    .stat-card .stat-icon {
        width: 40px; height: 40px;
        background-color: #F9F8F4;
        border-radius: 0.75rem;
        display: flex; justify-content: center; align-items: center;
    }
    .stat-card .stat-icon i { color: #B7924F; }
    .stat-card .value {
        font-size: 2rem;
        font-weight: 700;
        color: #1a202c;
        margin-top: auto; /* Push value to the bottom */
    }

    /* ======================================= */
    /* ========== Profile Header Card ======== */
    /* ======================================= */
    .profile-header {
        background-color: #fff;
        padding: 1.5rem;
        border-radius: 1rem;
        border: 1px solid #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .profile-info { display: flex; align-items: center; gap: 1.5rem; }
    .profile-info img { width: 64px; height: 64px; border-radius: 50%; object-fit: cover; }
    .profile-info h2 { font-size: 1.25rem; font-weight: 600; margin: 0; color: #1a202c; }
    .profile-info p { color: #64748b; margin: 0.25rem 0 0; }
    
    .profile-actions { display: flex; align-items: center; gap: 1rem; }
    .profile-contact { display: flex; align-items: center; gap: 1rem; }
    .contact-icon { width: 48px; height: 48px; background-color: #F9F8F4; color: #B7924F; display: flex; justify-content: center; align-items: center; border-radius: 50%; }
    .contact-info span { display: block; font-weight: 600; color: #1a202c; }
    .btn-new-programme {
        background: #fff;
        border: 1px solid #e2e8f0;
        color: #1a202c;
        border-radius: 99px;
        padding: 0.6rem 1.2rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* ======================================= */
    /* ====== Programmes Table Styling ======= */
    /* ======================================= */
    /* ======================================= */
/* ====== Programmes Table Styling ======= */
/* ======================================= */
.content-card {
    background-color: transparent; /* اجعل خلفية البطاقة الرئيسية شفافة */
    border: none;
    box-shadow: none;
    padding: 0; /* أزل الـ padding من البطاقة الرئيسية */
}
.table-responsive {
    border-collapse: separate;
    border-spacing: 0 0.75rem; /* الأهم: 0 لليسار/اليمين، و 0.75rem للأعلى/الأسفل */
    display: table;
    width: 100%;
}
.custom-table {
    width: 100%;
}
.custom-table thead {
    display: table-header-group;
}
.custom-table thead th {
    padding: 0 1.5rem 1rem 1.5rem; /* أضف padding للترويسة */
    border-bottom: 1px solid #e2e8f0;
    color: #64748b;
    font-weight: 500;
    font-size: 0.75rem;
    text-align: left;
    text-transform: uppercase;
}
.custom-table tbody {
    display: table-row-group;
}
.custom-table tbody tr {
    display: table-row;
    background-color: #fff;
    border-radius: 0.75rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    border: 1px solid #e2e8f0;
    transition: box-shadow 0.2s;
}
.custom-table tbody tr:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
}
.custom-table tbody td {
    padding: 1rem 1.5rem;
    vertical-align: middle;
    border: none; /* أزل أي حدود داخلية */
}

    .status-badge { padding: 0.3rem 0.8rem; border-radius: 999px; font-weight: 600; font-size: 0.75rem; }
    .status-Active { background-color: #dcfce7; color: #16a34a; }
    .status-Ongoing { background-color: #ffedd5; color: #9a3412; }
    .status-Paused { background-color: #fee2e2; color: #b91c1c; }
    
    .btn-view-more {
        background-color: transparent;
        border: 1px solid #e2e8f0;
        color: #334155;
        padding: 0.5rem 1rem;
        border-radius: 99px;
        font-size: 0.8rem;
        font-weight: 500;
        text-decoration: none;
    }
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
        <div class="label-icon-wrapper">
            <p class="label">Earnings</p>
            <div class="stat-icon"><i data-lucide="trending-up"></i></div>
        </div>
        <h3 class="value"><img src="{{ asset('public/assets/img/rial-symbol.svg') }}" class="currency-icon" alt="Currency">{{ number_format($stats['earnings'], 2) }}</h3>
    </div>
    <div class="stat-card">
        <div class="label-icon-wrapper">
            <p class="label">Programmes</p>
        </div>
        <h3 class="value">{{ $stats['programmes_count'] }}</h3>
    </div>
    <div class="stat-card">
        <div class="label-icon-wrapper">
            <p class="label">Tasks</p>
        </div>
        <h3 class="value">{{ $stats['tasks_count'] }}</h3>
    </div>
    <div class="stat-card">
        <div class="label-icon-wrapper">
            <p class="label">Students</p>
        </div>
        <h3 class="value">{{ $stats['students_count'] }}</h3>
    </div>
</div>

{{-- Profile Header --}}
<div class="profile-header">
    <div class="profile-info">
        <img src="{{ $instructor->image_url }}" alt="{{ $instructor->name }}">
        <div>
            <h2>{{ $instructor->name }}</h2>
            <p>{{ $instructor->email }}</p>
        </div>
    </div>
    <div class="profile-actions">
        <div class="profile-contact">
            <div class="contact-icon"><i data-lucide="phone"></i></div>
            <div class="contact-info">
                <span>{{ $instructor->phone ?? 'N/A' }}</span>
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
                        <th>PROGRAMME TITLE</th>
                        <th>START DATE</th>
                        <th>END DATE</th>
                        <th>STUDENTS</th>
                        <th>SESSIONS</th>
                        <th>SESSION DURATION</th>
                        <th>EARNINGS</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($programmes as $programme)
                    <tr>
                        <td>{{ $programme->title }}</td>
                        <td>{{ $programme->created_at->format('j/n/Y') }}</td>
                        <td>{{-- End Date --}}</td>
                        <td>{{ $programme->enrollment_details_count }}</td>
                        <td>{{ $programme->lessons_count }}</td>
                        <td>{{-- 1 Hr/Session --}}</td>
                        <td><img src="{{ asset('public/assets/img/rial-symbol.svg') }}" class="currency-icon" alt="Currency">{{-- Earnings for this course --}}</td>
                        <td>
                             @php
                                $statusText = $programme->status ? 'Active' : 'Paused';
                                // Add your logic for 'Ongoing' status if available
                            @endphp
                            <span class="status-badge status-{{ $statusText }}">{{ $statusText }}</span>
                        </td>
                        <td class="action-cell">
                            <a href="{{ route('programme.show', [app()->getLocale(), 'programme' => $programme->id]) }}" class="btn-view-more">View More</a>
                            {{-- Dropdown menu can be included here --}}
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center" style="padding: 2rem;">This instructor has no programmes yet.</td></tr>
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