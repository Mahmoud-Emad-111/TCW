<?php

namespace App\Http\Controllers\Api;

use App\Models\Message;
use App\Models\Conversation;
use Illuminate\Http\Request;
use App\Services\ChatService;
use App\Http\Controllers\Controller;
use App\Http\Resources\MessageResource;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ConversationResource;

class ConversationController extends Controller
{
    public function __construct(private ChatService $chatService)
    {
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);

        $data = Conversation::with(['userOne' => fn ($q) => $q->where('id', '<>', auth()->id()), 'userTwo' => fn ($q) => $q->where('id', '<>', auth()->id()), 'lastMessage'])->whereUser(auth()->id())->latest()->paginate($limit, ['*'], '', $offset);

        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => $limit,
                'offset' => $offset,
                'total' => $data->total(),
                'last_page' => $data->lastPage(),
                'data' => ConversationResource::collection($data)
            ]
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'receiver_id' => 'required',
            'content' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 400);
        }

        if ($this->chatService->sendMessage(receiverId: $request->receiver_id, message: $request->content)) {
            return response()->json([
                'status' => 'success',
            ]);
        }
        return response()->json([
            'status' => 'failed',
        ], 500);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Conversation $conversation)
    {
        if ($conversation->user_one == auth()->id() || $conversation->user_two == auth()->id()) {
            $limit = $request->query('limit', 10);
            $offset = $request->query('offset', 1);

            $data = Message::where('conversation_id', $conversation->id)->latest()->paginate($limit, ['*'], '', $offset);

            return response()->json([
                'status' => 'success',
                'data' => [
                    'limit' => $limit,
                    'offset' => $offset,
                    'total' => $data->total(),
                    'data' => MessageResource::collection($data)
                ]
            ]);
        }
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
