<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationSetting; // <-- استيراد الموديل
use Illuminate\Http\Request;

class NotificationSettingController extends Controller
{
    /**
     * عرض صفحة إعدادات الإشعارات (التبويب).
     * هذه الدالة ستحل محل دالة index في PushNotificationController لعرض التبويب.
     */
    public function index()
    {
        // جلب جميع إعدادات الإشعارات من قاعدة البيانات
        // وتجميعها حسب الفئة (category)
        $notificationSettings = NotificationSetting::all()->groupBy('category');

        // إرجاع الـ view الخاص بتبويب الإشعارات مع تمرير البيانات إليه
        return view('admin.components.settings._notification-settings', compact('notificationSettings'));
    }

    /**
     * تحديث حالة إعداد إشعار معين عبر طلب AJAX.
     */
    public function update(Request $request)
    {
        $request->validate([
            'key' => 'required|string|exists:notification_settings,key',
            'is_active' => 'required|boolean',
        ]);

        try {
            $setting = NotificationSetting::where('key', $request->key)->firstOrFail();
            $setting->is_active = $request->is_active;
            $setting->save();

            return response()->json(['success' => true, 'message' => 'Setting updated successfully.']);

        } catch (\Exception $e) {
            \Log::error('Notification setting update failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to update setting.'], 500);
        }
    }
}