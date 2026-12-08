<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_a_room(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/rooms', [
            'name' => 'General',
            'description' => 'General discussion',
            'created_by' => $user->id,
        ])->assertCreated()
            ->assertJsonPath('data.name', 'General')
            ->assertJsonPath('data.created_by', $user->id);

        $this->assertDatabaseHas('rooms', ['name' => 'General']);
    }

    public function test_room_creation_requires_existing_user(): void
    {
        $this->postJson('/api/rooms', [
            'name' => 'General',
            'created_by' => 9999,
        ])->assertStatus(422)->assertJsonValidationErrors('created_by');
    }

    public function test_can_list_rooms_with_message_count(): void
    {
        $room = Room::factory()->create();
        $room->messages()->create([
            'user_id' => User::factory()->create()->id,
            'body' => 'hello',
        ]);

        $this->getJson('/api/rooms')
            ->assertOk()
            ->assertJsonPath('data.0.messages_count', 1);
    }
}
