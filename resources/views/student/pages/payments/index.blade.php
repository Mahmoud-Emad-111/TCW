@extends('layout.student')
@section('title', 'My Payments')

@push('styles')
<style>
    .payments-page { background-color: #F9FAFB; padding: 2rem; }
    .page-search-bar { display: flex; align-items: center; background-color: #fff; border: 1px solid #eef2f6; border-radius: 0.75rem; padding: 0.75rem 1rem; margin-bottom: 2rem; }
    .page-search-bar input { border: none; outline: none; width: 100%; margin-left: 0.75rem; font-size: 1rem; }
    .filter-btn { margin-left: 1rem; padding: 0.75rem; border: 1px solid #eef2f6; background-color: #fff; border-radius: 0.75rem; cursor: pointer; }

    .page-layout { display: grid; grid-template-columns: 1fr 380px; gap: 2rem; align-items: start; }
    .main-column, .sidebar-column { display: flex; flex-direction: column; gap: 2rem; }
    
    /* Main Column: Balance & Transactions */
    .balance-card { background-color: #fff; border-radius: 1.25rem; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.04); border: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
    .balance-info .title { color: #64748b; font-size: 0.875rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; }
    .balance-info .value { font-size: 2.25rem; font-weight: 700; color: #166534; }
    .btn-recharge { background-color: #1a202c; color: #fff; border:none; padding: 0.6rem 1.2rem; border-radius: 99px; font-weight: 500; display:flex; align-items:center; gap:0.5rem; }

    .transactions-card { background-color: #fff; border-radius: 1.25rem; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.04); border: 1px solid #f1f5f9; }
    .transactions-card h2 { font-size: 1.5rem; font-weight: 700; color: #1a202c; margin-bottom: 1.5rem; }
    table { width: 100%; border-collapse: collapse; }
    th { color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid #f1f5f9; padding: 1rem; text-align: left; font-weight: 500; }
    td { padding: 1rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; font-size: 0.875rem; }
    tr:last-child td { border-bottom: none; }
    .amount-cell { display: flex; align-items: center; gap: 0.25rem; font-weight: 600; }
    .amount-cell.up { color: #16a34a; }
    .amount-cell.down { color: #dc2626; }
    .status-badge { padding: 4px 10px; border-radius: 99px; font-size: 0.75rem; font-weight: 600; }
    .status-successful { background-color: #dcfce7; color: #16a34a; }

    /* Sidebar Column: Subscriptions */
    .subscriptions-sidebar .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
    .subscriptions-sidebar h3 { font-size: 1.25rem; font-weight: 600; }
    .subscription-card { background-color: #fff; border: 1px solid #f1f5f9; border-radius: 1rem; padding: 1.5rem; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .sub-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
    .sub-status { display: flex; align-items: center; gap: 0.5rem; font-weight: 500; font-size: 0.8rem; }
    .status-dot { width: 8px; height: 8px; border-radius: 50%; }
    .status-paid { color: #16a34a; } .status-paid .status-dot { background-color: #16a34a; }
    .status-pending { color: #ca8a04; } .status-pending .status-dot { background-color: #ca8a04; }
    .status-canceled { color: #dc2626; } .status-canceled .status-dot { background-color: #dc2626; }
    .sub-title { font-size: 1.125rem; font-weight: 600; margin-bottom: 0.75rem; color: #1a202c; }
    .instructor-info { display: flex; align-items: center; gap: 0.5rem; }
    .instructor-info img { width: 28px; height: 28px; border-radius: 50%; }
    .sub-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; font-size: 0.8rem; color: #64748b; margin-top: 1.5rem; }
    .sub-meta .label { display: block; }
    .sub-meta .value { font-weight: 500; color: #1a202c; }
    .btn-view-programme { width: 100%; text-align: center; background-color: #fff; border: 1px solid #e2e8f0; padding: 0.75rem; border-radius: 99px; text-decoration: none; color: #334155; font-weight: 500; margin-top: 1.5rem; display: block; }
</style>
@endpush

@section('content')
<div class="payments-page">
    <div class="page-search-bar">
        <i data-lucide="search"></i>
        <input type="text" placeholder="Search...">
        <button class="filter-btn"><i data-lucide="filter"></i></button>
    </div>
    
    <div class="page-layout">
        <div class="main-column">
            <div class="balance-card">
                <div class="balance-info">
                    <span class="title"><i data-lucide="wallet"></i> Balance</span>
                    <h2 class="value">${{ number_format($balance, 2) }}</h2>
                </div>
                <button class="btn-recharge"><i data-lucide="plus"></i> Recharge</button>
            </div>
            
            <div class="transactions-card">
                <h2>Transaction History</h2>
                <table>
                    <thead>
                        <tr>
                            <th>DATE & TIME</th><th>METHOD</th><th>DETAILS</th>
                            <th class="text-end">AMOUNT</th><th class="text-center">STATUS</th><th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->created_at->format('d M, h:i A') }}</td>
                            <td>Visa *** *** 256</td>
                            <td>{{ optional($transaction->course)->title ?? 'Deposit' }}</td>
                            <td class="text-end">
                                <div class="amount-cell {{ $loop->first ? 'up' : 'down' }}">
                                    <span>${{ number_format($transaction->amount, 2) }}</span>
                                    <i data-lucide="{{ $loop->first ? 'arrow-up' : 'arrow-down' }}"></i>
                                </div>
                            </td>
                            <td class="text-center"><span class="status-badge status-successful">{{ ucfirst($transaction->status) }}</span></td>
                            <td class="text-end"><i data-lucide="more-vertical"></i></td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center">No transactions found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                 <div class="pagination-container mt-4">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>

        <aside class="subscriptions-sidebar">
            <div class="header">
                <h3>My Subscription</h3>
                <div class="carousel-controls"> ... </div>
            </div>
            
            @forelse($subscriptions as $sub)
                @if($sub->details->isNotEmpty())
                @php $firstDetail = $sub->details->first(); @endphp
                <div class="subscription-card">
                    <div class="sub-header">
                        <span class="sub-status status-{{ strtolower($sub->payment_status) }}">
                            <span class="status-dot"></span> {{ ucfirst($sub->payment_status) }}
                        </span>
                        <i data-lucide="more-vertical"></i>
                    </div>
                    <h4 class="sub-title">{{ optional($firstDetail->course)->title }}</h4>
                    <div class="instructor-info">
                        <img src="{{ optional(optional($firstDetail->course)->instructor->user)->image_url }}">
                        <span>{{ optional(optional($firstDetail->course)->instructor->user)->name }}</span>
                    </div>
                    <div class="sub-meta">
                        <div><span class="label">Your Plan</span><span class="value">30 Monthly</span></div>
                        <div><span class="label">Subscription Date</span><span class="value">{{ $sub->created_at->format('d/m/Y') }}</span></div>
                        <div><span class="label">Renewal Date</span><span class="value">{{ $sub->created_at->addMonth()->format('d/m/Y') }}</span></div>
                    </div>
                    <a href="#" class="btn-view-programme">View Programme</a>
                </div>
                @endif
            @empty
            <div class="card"><p>You have no active subscriptions.</p></div>
            @endforelse
        </aside>
    </div>
</div>
@endsection