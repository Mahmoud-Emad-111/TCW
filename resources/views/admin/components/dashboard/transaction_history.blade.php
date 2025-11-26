<div class="card">
    <div class="card-header">
        <h5 class="card-title">Transaction History</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="transaction-table">
                <thead>
                    <tr>
                        <th>DATE & TIME</th>
                        <th>USER NAME</th>
                        <th>PROGRAMME TITLE</th>
                        <th>PRICE</th>
                        <th>METHOD</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['recent_transactions'] as $transaction)
                        <tr>
                            <td>{{ $transaction->created_at->format('d M, h:i A') }}</td>
                            <td>
                                <div class="user-info">
                                    <img src="{{ asset('public/assets/img/author-nav.jpg') }}" alt="avatar" class="avatar">
                                    <div>
                                        <span>{{ optional($transaction->student)->name ?? 'N/A' }}</span>
                                        <small>{{ optional($transaction->student)->email ?? 'N/A' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ optional($transaction->course)->title ?? 'N/A' }}</td>
                            <td><img src="{{ asset('public/assets/img/rial-symbol.svg') }}" class="currency-icon" alt="Currency">
{{ ($transaction->amount) }}</td>
                            <td>Credit Card</td>
                            <td>
                                {{-- سنستخدم كلاسات مختلفة بناءً على الحالة --}}
                                @php
                                    $status = optional($transaction->enrollment)->status ?? 'pending';
                                    $statusClass = 'status-pending';
                                    if ($status == 'completed') {
                                        $statusClass = 'status-paid';
                                    } elseif ($status == 'canceled') { // افترض أن هناك حالة 'canceled'
                                        $statusClass = 'status-canceled';
                                    }
                                @endphp
                                <span class="status-badge {{ $statusClass }}">{{ ucfirst($status) }}</span>
                            </td>
                     <td>
    {{-- حاوية الأزرار --}}
    <div class="action-container">
        {{-- زر الثلاث نقاط --}}
        <button class="action-button"><i data-lucide="more-horizontal"></i></button>

        {{-- القائمة المنسدلة المخفية --}}
        <div class="action-dropdown">
           
<form action="{{ route('transactions.destroy', [app()->getLocale(), $transaction->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this transaction?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="action-item delete">
        <i data-lucide="trash-2"></i> Delete
    </button>
</form>

        </div>
    </div>
</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No transactions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        <span>1-{{ count($data['recent_transactions']) }} of {{ count($data['recent_transactions']) }} items</span>
        <div class="pagination-controls">
            <span>1 of 1 pages</span>
            <button disabled><i data-lucide="chevron-left"></i></button>
            <button disabled><i data-lucide="chevron-right"></i></button>
        </div>
    </div>
</div>