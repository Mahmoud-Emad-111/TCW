<!-- في ملف resources/views/admin/components/users/_mentors-table.blade.php -->
<div class="table-responsive">
    <table class="custom-table">
        <thead>
            <tr>
                <th>JOIN DATE</th>
                <th>USER NAME</th>
                <th>NUMBER OF STUDENTS</th>
                <th>STATUS</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $mentor)
            <tr>
                <td>{{ $mentor->created_at->format('j/n/Y') }}</td>
                <td>
                    <div class="user-info">
                        <img src="{{ $mentor->image_url }}" class="avatar" alt="{{ $mentor->name }}">
                        <div>
                            <span>{{ $mentor->name }}</span>
                            <small>{{ $mentor->email }}</small>
                        </div>
                    </div>
                </td>
        <td>{{ $mentor->student_count }}</td> {{-- <-- هنا التغيير --}}
                <td>
                    {{-- هذا الكود صحيح ويجلب الحالة من علاقة المستخدم المرتبطة --}}
                    <span class="status-badge {{ optional($mentor->contact_person)->status ? 'status-active' : 'status-inactive' }}">
                        {{ optional($mentor->contact_person)->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="action-cell">
                     @include('admin.components.users._actions', ['user' => $mentor, 'type' => 'mentor'])
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center" style="padding: 2rem;">No Mentors Found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>