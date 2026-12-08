<?php

namespace Tests\Feature;

use App\Events\MessageSent;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class MessageApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_sending_a_message_persists_and_broadcasts(): void
    {
        Event::fake([MessageSent::class]);

        $user = User::factory()->create();
        $room = Room::factory()->create();

        $this->postJson('/api/messages', [
            'room_id' => $room->id,
            'user_id' => $user->id,
            'body' => 'Hello world',
        ])->assertCreated()
            ->assertJsonPath('data.body', 'Hello world')
            ->assertJsonPath('data.user.name', $user->name);

        $this->assertDatabaseHas('messages', [
            'room_id' => $room->id,
            'user_id' => $user->id,
            'body' => 'Hello world',
        ]);

        Event::assertDispatched(MessageSent::class, function (MessageSent $event) use ($room) {
            return $event->message->room_id === $room->id
                && $event->broadcastOn()[0]->name === 'chat.'.$room->id;
        });
    }

    public function test_message_requires_valid_payload(): void
    {
        $this->postJson('/api/messages', [
            'room_id' => 9999,
            'user_id' => 9999,
            'body' => '',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['room_id', 'user_id', 'body']);
    }

    public function test_can_retrieve_room_messages_in_order(): void
    {
        $room = Room::factory()->create();
        $user = User::factory()->create();

        $room->messages()->create(['user_id' => $user->id, 'body' => 'first']);
        $room->messages()->create(['user_id' => $user->id, 'body' => 'second']);

        $this->getJson("/api/rooms/{$room->id}/messages")
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.body', 'first')
            ->assertJsonPath('data.1.body', 'second');
    }
}
