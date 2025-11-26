<style>
    /* Left Sidebar: Profile & Tabs */
    .settings-sidebar .card { background-color: #fff; border-radius: 1.25rem; border: 1px solid #f1f5f9; box-shadow: 0 4px 12px rgba(0,0,0,0.04); }
    .profile-card { padding: 2rem; text-align: center; }
    .profile-avatar-wrapper { position: relative; width: 100px; height: 100px; margin: 0 auto 1rem; }
    .profile-avatar { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
    .upload-icon { position: absolute; bottom: 0; right: 0; width: 32px; height: 32px; background-color: #fff; border: 1px solid #f1f5f9; color: #4a5568; border-radius: 50%; display: flex; justify-content: center; align-items: center; cursor: pointer; }
    .profile-card h4 { font-size: 1.25rem; font-weight: 600; }
    .profile-card p { color: #94a3b8; font-size: 0.875rem; margin-top: 0.5rem; }
    .tabs-card { padding: 1rem; margin-top: 1.5rem; }
    .settings-tabs { list-style: none; padding: 0; margin: 0; }
    .settings-tabs a { display: flex; align-items: center; gap: 0.75rem; padding: 0.8rem 1rem; border-radius: 0.5rem; text-decoration: none; color: #4a5568; font-weight: 500; }
    .settings-tabs a:hover { background-color: #f8fafc; }
    .settings-tabs a.active { background-color: #F9F8F4; color: #B7924F; }
    .settings-tabs a.active i { color: #B7924F; }

</style>

<aside class="settings-sidebar">
    <div class="card profile-card">
        {{-- ======================================================= --}}
        {{-- ==================  تم التصحيح هنا  ================== --}}
        {{-- ======================================================= --}}
  @php
            $favIconConfig = \App\Models\Configuration::where('config_key', 'fav_icon')->first();
            $favIconPath = $data['fav_icon'] ?? null;
            $favIconUrl = $favIconPath 
                ? asset('public/storage/' . $favIconPath) 
                : asset('public/assets/img/placeholder.png');
        @endphp
        
        {{-- We add an extra check for created_at --}}
        <p>Created since {{ ($favIconConfig && $favIconConfig->created_at) ? $favIconConfig->created_at->format('j M Y') : 'N/A' }}</p>
        <div class="profile-avatar-wrapper">
            <img src="{{ $favIconUrl }}" class="profile-avatar" id="favIconPreview">
            <label for="favIconInput" class="upload-icon"><i data-lucide="camera"></i></label>
        </div>
        
        <h4>{{ $data['business_name'] ?? 'TCW Platform' }}</h4>

        {{-- The form itself is now only for the submit button --}}
        <form id="favIconForm" action="{{ route('settings.file.update', app()->getLocale()) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <button type="submit" id="saveFavIconButton" class="btn-save mt-3" style="display: none;">Save Image</button>
        </form>
    </div>

    <div class="card tabs-card">
        <ul class="settings-tabs">
            <li><a href="{{ route('settings.index', [app()->getLocale(), 'tab' => 'tcw_data']) }}" class="{{ $activeTab == 'tcW_data' ? 'active' : '' }}"><i data-lucide="database"></i> Tcw Data</a></li>
            <li><a href="{{ route('settings.index', [app()->getLocale(), 'tab' => 'notification']) }}" class="{{ $activeTab == 'notification' ? 'active' : '' }}"><i data-lucide="bell"></i> Notification</a></li>
            <li><a href="{{ route('settings.index', [app()->getLocale(), 'tab' => 'tcw_spaces']) }}" class="{{ $activeTab == 'tcw_spaces' ? 'active' : '' }}"><i data-lucide="box"></i> TCW Spaces</a></li>
            <li><a href="{{ route('settings.index', [app()->getLocale(), 'tab' => 'points_rewards']) }}" class="{{ $activeTab == 'points_rewards' ? 'active' : '' }}"><i data-lucide="award"></i> Points & Rewards</a></li>
                <li><a href="{{ route('settings.index', [app()->getLocale(), 'tab' => 'shop']) }}" class="{{ $activeTab == 'shop' ? 'active' : '' }}"><i data-lucide="shopping-cart"></i> Shop</a></li>
                  <li><a href="{{ route('settings.index', [app()->getLocale(), 'tab' => 'faq']) }}" class="{{ $activeTab == 'faq' ? 'active' : '' }}"><i data-lucide="help-circle"></i> FAQ</a></li>
                  <li><a href="{{ route('settings.index', [app()->getLocale(), 'tab' => 'privacy_plans']) }}" class="{{ $activeTab == 'privacy_plans' ? 'active' : '' }}"><i data-lucide="shield"></i> Privacy Plans</a></li>
            <li><a href="{{ route('settings.index', [app()->getLocale(), 'tab' => 'blogs']) }}" class="{{ $activeTab == 'blogs' ? 'active' : '' }}"><i data-lucide="file-text"></i> Blogs</a></li>
            <li><a href="{{ route('settings.index', [app()->getLocale(), 'tab' => 'support']) }}" class="{{ $activeTab == 'support' ? 'active' : '' }}"><i data-lucide="life-buoy"></i> Support & Complaints</a></li>
            <li><a href="{{ route('settings.index', [app()->getLocale(), 'tab' => 'comments']) }}" class="{{ $activeTab == 'comments' ? 'active' : '' }}"><i data-lucide="message-square"></i> Comments Management</a></li>
     <li><a href="{{ route('settings.index', [app()->getLocale(), 'tab' => 'chat_bot']) }}" class="{{ $activeTab == 'chat_bot' ? 'active' : '' }}"><i data-lucide="bot"></i> Chat Bot</a></li>
     </ul>
    </div>
</aside>
<input type="file" name="datafiles[business_settings][fav_icon]" id="favIconInput" accept="image/*" style="display: none;">

{{-- We place the form and input outside to prevent design issues, but inside the main page --}}
<form id="favIconForm" action="{{ route('settings.file.update', app()->getLocale()) }}" method="POST" enctype="multipart/form-data" style="display: none;">
    @csrf
    <input type="file" name="datafiles[business_settings][fav_icon]" id="favIconInput" accept="image/*">
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ... (Your other scripts)

    // --- AJAX Favicon Upload Logic ---
    const favIconInput = document.getElementById('favIconInput');
    const favIconPreview = document.getElementById('favIconPreview');
    const favIconForm = document.getElementById('favIconForm');
    const saveButton = document.getElementById('saveFavIconButton');

    if (favIconInput && favIconPreview && favIconForm && saveButton) {
        
        favIconInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (!file) return;
            favIconPreview.src = URL.createObjectURL(file);
            saveButton.style.display = 'inline-block';
        });

        favIconForm.addEventListener('submit', async function(event) {
            event.preventDefault();
            
            // Check if a file was actually selected
            const file = favIconInput.files[0];
            if (!file) {
                alert('Please select an image first.');
                return;
            }
            
            // =======================================================
            // ==================  تم التصحيح هنا  ==================
            // =======================================================
            // 1. Create a NEW FormData object manually
            const formData = new FormData();
            
            // 2. Append the file and the CSRF token
            // The key must match what the controller expects: datafiles[business_settings][fav_icon]
            formData.append('datafiles[business_settings][fav_icon]', file, file.name); 
            formData.append('_token', '{{ csrf_token() }}');
            // =======================================================

            saveButton.textContent = 'Saving...';
            saveButton.disabled = true;

            try {
                const response = await fetch(this.action, {
                    method: 'POST',
                    body: formData, // Send the manually created FormData
                    headers: { 'Accept': 'application/json' },
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    favIconPreview.src = result.new_url;
                    alert(result.message);
                    saveButton.style.display = 'none';
                } else {
                    throw new Error(result.message || 'Upload failed');
                }
            } catch (error) {
                console.error('Error uploading file:', error);
                favIconPreview.src = "{{ $favIconUrl }}"; // Revert to original
                alert('Error: ' + error.message);
            } finally {
                saveButton.textContent = 'Save Image';
                saveButton.disabled = false;
            }
        });
    }
});
</script>
@endpush