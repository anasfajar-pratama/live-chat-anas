<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_a_user(): void
    {
        $response = $this->postJson('/api/users', [
            'name' => 'Anas',
            'email' => 'anas@example.com',
            'password' => 'secret123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Anas')
            ->assertJsonPath('data.email', 'anas@example.com')
            ->assertJsonMissingPath('data.password');

        $this->assertDatabaseHas('users', ['email' => 'anas@example.com']);
        $this->assertNotNull(User::where('email', 'anas@example.com')->first()->password);
    }

    public function test_cannot_create_user_with_duplicate_email(): void
    {
        User::factory()->create(['email' => 'anas@example.com']);

        $this->postJson('/api/users', [
            'name' => 'Anas',
            'email' => 'anas@example.com',
            'password' => 'secret123',
        ])->assertStatus(422)->assertJsonValidationErrors('email');
    }

    public function test_can_list_users(): void
    {
        User::factory()->count(3)->create();

        $this->getJson('/api/users')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }
}
