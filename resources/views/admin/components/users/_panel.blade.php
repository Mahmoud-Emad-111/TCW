<div class="offcanvas-backdrop"></div>
<div class="offcanvas-panel" id="userPanel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">New User</h5>
        <button type="button" class="close-btn"><i data-lucide="x"></i></button>
    </div>
    <div class="offcanvas-body">
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('users.store', app()->getLocale()) }}" method="POST" enctype="multipart/form-data">
            @csrf
            {{-- Image Upload --}}
            <div class="form-group text-center">
                <label for="imageUpload">User Image</label>
                <input type="file" name="image" id="imageUpload" class="d-none">
                <img src="{{ asset('public/assets/img/author-nav.jpg') }}" id="imagePreview" class="avatar-preview" onclick="document.getElementById('imageUpload').click();" style="cursor: pointer;">
            </div>
            
            {{-- **Join Date** (مضاف بناءً على التصميم) --}}
            <div class="form-group">
                <label>Join Date</label>
                <input type="date" name="join_date" class="form-control" value="{{ old('join_date', now()->toDateString()) }}" required>
            </div>

            <div class="form-group">
                <label>User Name</label>
                <input type="text" name="name" class="form-control" placeholder="Ahmed Ali" required>
            </div>
            <div class="form-group">
                <label>Email address</label>
                <input type="email" name="email" class="form-control" placeholder="ahmed@gmail.com" required>
            </div>
             <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password">
            </div>

            <div class="form-group">
                <label>The role</label>
                <select name="role" class="form-control" required>
                    <option value="student">Student</option>
                    <option value="mentor">Mentor</option>
                </select>
            </div>
            
            {{-- **Price Plan** (مطلوب في الصورة) --}}
            <div class="form-group">
                <label>Price Plan</label>
                <select name="pricing_plan_id" class="form-control">
                    <option value="">Select a plan</option>
                    {{-- يجب التأكد من تمرير PricingPlan::all() من الكنترولر --}}
                    @foreach(\App\Models\PricingPlan::all() as $plan)
                        <option value="{{ $plan->id }}">{{ $plan->name }} (${{ $plan->price }})</option>
                    @endforeach
                </select>
            </div>

            {{-- **Subscription and Renewal Dates** (مطلوب في الصورة) --}}
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Subscription Date</label>
                    <input type="date" name="subscription_date" class="form-control">
                </div>
                <div class="col-md-6 form-group">
                    <label>Renewal Date</label>
                    <input type="date" name="renewal_date" class="form-control">
                </div>
            </div>
            {{-- نهاية حقول الاشتراك --}}

            <div class="form-group">
                <label>User status</label>
                <select name="status" class="form-control" required>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div class="offcanvas-footer">
                <button type="button" class="btn btn-secondary-outline cancel-btn">Cancel</button>
                <button type="submit" class="btn btn-primary-dark">Save</button>
            </div>
        </form>
    </div>
</div>

<style>
/* تأكدي من تضمين Bootstrap grid (col-md-6) أو تحديث CSS ليناسبك */
.row {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
}
.row .col-md-6 {
    flex: 1;
}

.avatar-preview{width:100px; height:100px; border-radius:50%; object-fit:cover;}
</style>