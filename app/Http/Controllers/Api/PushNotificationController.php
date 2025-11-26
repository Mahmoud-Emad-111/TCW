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
}
