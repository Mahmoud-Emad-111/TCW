{{-- resources/views/admin/components/dashboard/_transaction-panel.blade.php --}}

<div class="offcanvas-backdrop"></div>
<div class="offcanvas-panel" id="transactionPanel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Edit Transaction</h5>
        <button type="button" class="close-btn"><i data-lucide="x"></i></button>
    </div>
    <div class="offcanvas-body">
        {{-- سنستخدم هذا الفورم للتحديث --}}
        <form action="" method="POST" id="transactionForm">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>User Name</label>
                <input type="text" class="form-control" name="user_name" readonly>
            </div>
            <div class="form-group">
                <label>Programme Title</label>
                <input type="text" class="form-control" name="course_title" readonly>
            </div>
            <div class="form-group">
                <label>Amount</label>
                <input type="number" step="0.01" class="form-control" name="amount" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="pending">Pending</option>
                    <option value="completed">Completed</option>
                    <option value="canceled">Canceled</option>
                    {{-- يمكنك إضافة حالات أخرى هنا --}}
                </select>
            </div>

            <div class="offcanvas-footer">
                <button type="button" class="btn btn-secondary-outline cancel-btn">Cancel</button>
                <button type="submit" class="btn btn-primary-dark">Save Changes</button>
            </div>
        </form>
    </div>
</div>