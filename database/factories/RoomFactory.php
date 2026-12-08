<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Room '.fake()->unique()->word(),
            'description' => fake()->sentence(),
            'created_by' => User::factory(),
        ];
    }
}
