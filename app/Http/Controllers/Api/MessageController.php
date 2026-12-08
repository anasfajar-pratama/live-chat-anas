<?php

namespace App\Http\Controllers\Api;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $message = Message::create($validated)->load('user:id,name');

        broadcast(new MessageSent($message));

        return response()->json([
            'data' => $this->format($message),
        ], 201);
    }

    public function index(Room $room): JsonResponse
    {
        $messages = $room->messages()
            ->with('user:id,name')
            ->orderBy('created_at')
            ->limit(200)
            ->get();

        return response()->json([
            'data' => $messages->map(fn (Message $message) => $this->format($message))->values(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function format(Message $message): array
    {
        return [
            'id' => $message->id,
            'room_id' => $message->room_id,
            'user_id' => $message->user_id,
            'body' => $message->body,
            'created_at' => $message->created_at?->toIso8601String(),
            'user' => [
                'id' => $message->user?->id,
                'name' => $message->user?->name,
            ],
        ];
    }
}
