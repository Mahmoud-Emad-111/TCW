<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PushNotificationResource;
use App\Models\PushNotification;
use Illuminate\Http\Request;

class PushNotificationController extends Controller
{
    public function getPushNotification(Request $request)
    {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);
        $receiver_type = $request->query('receiver_type');
        $data = PushNotification::when($receiver_type, fn ($q) => $q->where('receiver_type', $receiver_type))
        ->paginate($limit, ['*'], '', $offset);

        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => $limit,
                'offset' => $offset,
                'total' => $data->total(),
                'last_page' => $data->lastPage(),
                'data' => PushNotificationResource::collection($data)
            ]
        ]);
    }

    public function send(Request $request, FirebaseService $firebase)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string',
            'body' => 'required|string',
        ]);

        $user = User::find($request->user_id);

        if (!$user->firebase_token) {
            return response()->json([
                'status' => 'error',
                'message' => 'User does not have a Firebase token'
            ], 400);
        }

        $firebase->sendNotification(
            $user->firebase_token,
            $request->title,
            $request->body
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Notification sent successfully 🎉'
        ]);
    }
}
