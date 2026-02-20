<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_database_seeder_creates_exam_login_user(): void
    {
        $this->assertDatabaseHas('users', [
            'email' => 'exam.user@example.com',
        ]);
    }

    public function test_login_returns_200_with_valid_credentials(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'exam.user@example.com',
            'password' => 'Password123!',
        ]);

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'token',
                'user' => ['id', 'name', 'email'],
            ]);
    }

    public function test_login_returns_401_with_wrong_credentials(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'exam.user@example.com',
            'password' => 'WrongPassword!',
        ]);

        $response
            ->assertStatus(401)
            ->assertJson([
                'message' => 'Invalid credentials.',
            ]);
    }

    public function test_login_returns_422_for_missing_required_fields(): void
    {
        $response = $this->postJson('/api/login', []);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_login_with_malformed_json_returns_client_error_and_not_500(): void
    {
        $response = $this->call(
            'POST',
            '/api/login',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
            ],
            '{"email":"exam.user@example.com",',
        );

        $this->assertContains($response->status(), [400, 422]);
        $this->assertNotSame(500, $response->status());
    }
}
