<!-- في ملف resources/views/admin/components/users/_students-table.blade.php -->
<div class="table-responsive">
    <table class="custom-table">
        <thead>
            <tr>
                <th>JOIN DATE</th>
                <th>USER NAME</th>
                <th>PROGRAMME TITLE</th> {{-- <-- سنترك هذا كما هو لأنه غير واضح من أين يأتي --}}
                <th>PLAN</th>
                <th>SUBSCRIPTION DATE</th>
                <th>RENEWAL DATE</th>
                <th>STATUS</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $user->created_at->format('j/n/Y') }}</td>
                <td>
                    <div class="user-info">
                        <img src="{{ $user->image_url }}" class="avatar" alt="{{ $user->name }}">
                        <div>
                            <span>{{ $user->name }}</span>
                            <small>{{ $user->email }}</small>
                        </div>
                    </div>
                </td>
                <td>Understanding Concept Of React</td> {{-- <-- بيانات ثابتة حاليًا --}}
                <td>
                    {{-- تحقق من وجود الخطة قبل عرض اسمها --}}
                    <span class="plan-badge">{{ optional($user->pricingPlan)->name ?? 'No Plan' }}</span>
                </td>
                <td>
                    {{-- عرض التاريخ فقط إذا كان موجودًا --}}
                    {{ $user->subscription_date ? \Carbon\Carbon::parse($user->subscription_date)->format('j/n/Y') : 'N/A' }}
                </td>
                <td>
                    {{ $user->renewal_date ? \Carbon\Carbon::parse($user->renewal_date)->format('j/n/Y') : 'N/A' }}
                </td>
                <td>
                    <span class="status-badge {{ $user->status ? 'status-active' : 'status-inactive' }}">
                        {{ $user->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="action-cell">
                    @include('admin.components.users._actions', ['user' => $user, 'type' => 'student'])
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center" style="padding: 2rem;">No Students Found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>