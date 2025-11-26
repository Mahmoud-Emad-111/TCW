<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\PushNotification;

class NotificationController extends Controller
{
    public function getNotifications()
    {
        $notifications = PushNotification::where('receiver_type', 'students')
            ->orWhere('receiver_type', 'all') // Assuming 'all' is an option
            ->latest()->take(10)->get();
        
        return response()->json([
            'html' => view('student.components.dashboard._notifications-panel', compact('notifications'))->render()
        ]);
    }
}