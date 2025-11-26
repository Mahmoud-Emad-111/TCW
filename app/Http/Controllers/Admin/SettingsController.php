<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NotificationSetting; // <-- أضف هذا

class SettingsController extends Controller
{
    public function index(Request $request)
    {
       $title = "Promotional Banner";
        $description = "Promotional Banner description";
        $pushNotifications = PushNotification::query();

        $sort_type = null;
        if ($request->type != null) {
            $sort_type = $request->type;
            $pushNotifications = $pushNotifications->where('status', $sort_type);
        }
        $pushNotifications = $pushNotifications->paginate(10);
        
        // جلب إعدادات الإشعارات وتجميعها حسب الفئة
        $notificationSettings = NotificationSetting::all()->groupBy('category');

        return view('admin.pages.settings.index', compact(
            'activeTab', 
            'data', 
            'notificationSettings' // <-- تمرير البيانات الجديدة للـ view
        ));
    }

    /**
     * تحديث حالة إعداد إشعار معين.
     */
    public function updateNotificationSetting(Request $request)
    {
        $request->validate([
            'key' => 'required|string|exists:notification_settings,key',
            'is_active' => 'required|boolean',
        ]);

        try {
            $setting = NotificationSetting::where('key', $request->key)->first();
            $setting->is_active = $request->is_active;
            $setting->save();

            return response()->json(['success' => true, 'message' => 'Setting updated successfully.']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to update setting.'], 500);
        }
    }
    
    
    public function create()
    {
        return response()->json([
            'view' => view('admin.components.push-notification-form-modal')->render()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'notification_title' => 'required',
            'notification_description' => 'required',
            'receiver_type' => 'required|in:students,instructors',
            'image' => 'required|image',
        ]);

        try {
            DB::beginTransaction();
            $pushNotification = new PushNotification();
            $pushNotification->title = $request->notification_title;
            $pushNotification->description = $request->notification_description;
            $pushNotification->receiver_type = $request->receiver_type;
            $pushNotification->cover_image = $request->file('image')->storeAs('notifications', now()->getTimestamp() . uniqid() . '.png', 'public');
            $pushNotification->save();

            $result = (new FirebaseNotificationService())->sendToTopic(
                $pushNotification->receiver_type,
                $pushNotification->title,
                $pushNotification->description,
                ["image" => Storage::url($pushNotification->cover_image)]
            );
            if ($pushNotification && $result) {
                DB::commit();
                Toastr::success('Notification sent successfully');
                return back();
            }
            if (Storage::disk('public')->exists($pushNotification->cover_image)) {
                Storage::disk('public')->delete($pushNotification->cover_image);
            }
        } catch (Exception $ex) {
            info($ex->getMessage());
            DB::rollBack();
        }
        Toastr::error('Failed to sent notification!');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(PushNotification $pushNotification)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PushNotification $pushNotification)
    {
        return response()->json([
            'view' => view('admin.components.push-notification-form-modal', ['data' => $pushNotification])->render()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PushNotification $pushNotification)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
       
        $request->validate([
            'notification_title' => 'required',
            'notification_description' => 'required',
            'receiver_type' => 'required|in:students,instructors',
            'image' => 'nullable|image',
        ]);

        $pushNotification->title = $request->notification_title;
        $pushNotification->description = $request->notification_description;
        $pushNotification->receiver_type = $request->receiver_type;

        try {
            if ($request->hasFile('image')) {
                if (Storage::disk('public')->exists($pushNotification->cover_image)) {
                    Storage::disk('public')->delete($pushNotification->cover_image);
                }
                $pushNotification->cover_image = $request->file('image')->storeAs('notifications', now()->getTimestamp() . uniqid() . '.png', 'public');
            }

            $pushNotification->save();

            $result = (new FirebaseNotificationService())->sendToTopic(
                $pushNotification->receiver_type,
                $pushNotification->title,
                $pushNotification->description,
                ["image" => Storage::url($pushNotification->cover_image)]
            );

            if ($pushNotification && $result) {
                Toastr::success(trans('data-update-success', ['data' => trans('notification')]));
                return back();
            }
        } catch (Exception $ex) {
            info($ex->getMessage());
        }
        Toastr::error('Failed to update notification!');
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PushNotification $pushNotification)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
       
        if (Storage::disk('public')->exists($pushNotification->cover_image)) {
            Storage::disk('public')->delete($pushNotification->cover_image);
        }
        $pushNotification->delete();

        Toastr::success('Notification deleted successfully');
        return back();
    }
    
    
}