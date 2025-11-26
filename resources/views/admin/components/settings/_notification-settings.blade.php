
<style>
    .settings-card { background-color: #fff; border-radius: 1rem; border: 1px solid #f1f5f9; padding: 2rem; }
.settings-card .card-header h3 { font-size: 1.5rem; font-weight: 600; margin: 0; }
.notification-category { margin-top: 2rem; }
.notification-category:first-child { margin-top: 0; }
.notification-category h4 { font-size: 1.1rem; font-weight: 600; color: #334155; margin-bottom: 1rem; }
.setting-item { display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; border-bottom: 1px solid #f1f5f9; }
.setting-item:last-child { border-bottom: none; }
.setting-label { color: #475569; }

/* The switch - the box around the slider */
.switch { position: relative; display: inline-block; width: 44px; height: 24px; }
.switch input { opacity: 0; width: 0; height: 0; }
.slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; }
.slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; transition: .4s; }
input:checked + .slider { background-color: #B7924F; } /* Gold Color */
input:focus + .slider { box-shadow: 0 0 1px #B7924F; }
input:checked + .slider:before { transform: translateX(20px); }
.slider.round { border-radius: 24px; }
.slider.round:before { border-radius: 50%; }

</style>


{{-- resources/views/admin/pages/settings/_notification-settings.blade.php --}}
<div class="card settings-card" id="notificationSettingsContainer">
    <div class="card-header">
        <h3>Notification</h3>
    </div>
    <div class="card-body">
        @foreach($notificationSettings as $category => $settings)
            <div class="notification-category">
                <h4>{{ $category }}</h4>
                <div class="settings-list">
                    @foreach($settings as $setting)
                        <div class="setting-item">
                            <span class="setting-label">{{ $setting->label }}</span>
                            <label class="switch">
                                <input type="checkbox" class="notification-toggle" data-key="{{ $setting->key }}" {{ $setting->is_active ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
    // --- Notification Settings Toggle Logic ---
const container = document.getElementById('notificationSettingsContainer');
if (container) {
    container.addEventListener('change', async function(e) {
        if (e.target.classList.contains('notification-toggle')) {
            const toggle = e.target;
            const key = toggle.dataset.key;
            const isActive = toggle.checked;

            try {
                const response = await fetch(`{{ route('settings.notification.update', app()->getLocale()) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        key: key,
                        is_active: isActive
                    })
                });

                if (!response.ok) {
                    throw new Error('Server responded with an error.');
                }
                
                const result = await response.json();
                
                if (!result.success) {
                    throw new Error(result.message || 'Failed to update.');
                }
                
                // Optional: Show a success toast/message here
                console.log('Setting updated:', key, isActive);

            } catch (error) {
                console.error('Update failed:', error);
                // Revert the toggle back to its original state on failure
                toggle.checked = !isActive;
                alert('Failed to update setting. Please try again.');
            }
        }
    });
}
</script>