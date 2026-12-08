<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(): JsonResponse
    {
        $rooms = Room::query()
            ->with('creator:id,name')
            ->withCount('messages')
            ->latest()
            ->get();

        return response()->json(['data' => $rooms]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'created_by' => ['required', 'integer', 'exists:users,id'],
        ]);

        $room = Room::create($validated);

        return response()->json([
            'data' => $room->load('creator:id,name')->loadCount('messages'),
        ], 201);
    }

    public function show(Room $room): JsonResponse
    {
        return response()->json([
            'data' => $room->load('creator:id,name')->loadCount('messages'),
        ]);
    }
}
