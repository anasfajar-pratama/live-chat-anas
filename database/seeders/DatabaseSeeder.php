<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $anas = User::firstOrCreate(
            ['email' => 'anas@example.com'],
            ['name' => 'Anas', 'password' => 'secret123'],
        );

        $alice = User::firstOrCreate(
            ['email' => 'alice@example.com'],
            ['name' => 'Alice', 'password' => 'secret123'],
        );

        $room = Room::firstOrCreate(
            ['name' => 'General'],
            ['description' => 'General discussion room', 'created_by' => $anas->id],
        );

        if ($room->messages()->doesntExist()) {
            Message::create([
                'room_id' => $room->id,
                'user_id' => $anas->id,
                'body' => 'Welcome to the General room!',
            ]);

            Message::create([
                'room_id' => $room->id,
                'user_id' => $alice->id,
                'body' => 'Hi everyone, happy to be here.',
            ]);
        }
    }
}
