<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GeoApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_geo_and_history_routes_require_authentication(): void
    {
        $this->getJson('/api/geo')->assertStatus(401);
        $this->getJson('/api/history')->assertStatus(401);
        $this->deleteJson('/api/history', ['ids' => [1]])->assertStatus(401);
    }

    public function test_geo_without_ip_returns_default_payload_and_does_not_create_history(): void
    {
        Http::fake([
            'https://ipinfo.io/geo' => Http::response([
                'ip' => '1.2.3.4',
                'city' => 'Manila',
                'country' => 'PH',
                'loc' => '14.5995,120.9842',
            ], 200),
        ]);

        $token = $this->loginAndGetToken();

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/geo');

        $response
            ->assertStatus(200)
            ->assertJsonPath('is_default', true)
            ->assertJsonPath('data.ip', '1.2.3.4');

        $this->assertDatabaseCount('search_histories', 0);
    }

    public function test_geo_with_valid_ip_saves_history_entry(): void
    {
        Http::fake([
            'https://ipinfo.io/8.8.8.8/geo' => Http::response([
                'ip' => '8.8.8.8',
                'city' => 'Mountain View',
                'country' => 'US',
                'loc' => '37.3860,-122.0838',
            ], 200),
        ]);

        $token = $this->loginAndGetToken();

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/geo?ip=8.8.8.8');

        $response
            ->assertStatus(200)
            ->assertJsonPath('is_default', false)
            ->assertJsonPath('data.ip', '8.8.8.8');

        $this->assertDatabaseHas('search_histories', [
            'ip' => '8.8.8.8',
        ]);
    }

    public function test_geo_with_invalid_ip_returns_422_validation_error(): void
    {
        $token = $this->loginAndGetToken();

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/geo?ip=999.999.999.999');

        $response->assertStatus(422)->assertJsonValidationErrors(['ip']);
    }

    public function test_history_returns_saved_searches_and_delete_removes_selected_items(): void
    {
        Http::fake([
            'https://ipinfo.io/8.8.8.8/geo' => Http::response([
                'ip' => '8.8.8.8',
                'city' => 'Mountain View',
                'country' => 'US',
                'loc' => '37.3860,-122.0838',
            ], 200),
            'https://ipinfo.io/1.1.1.1/geo' => Http::response([
                'ip' => '1.1.1.1',
                'city' => 'Sydney',
                'country' => 'AU',
                'loc' => '-33.8688,151.2093',
            ], 200),
        ]);

        $token = $this->loginAndGetToken();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/geo?ip=8.8.8.8')
            ->assertStatus(200);

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/geo?ip=1.1.1.1')
            ->assertStatus(200);

        $historyResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/history')
            ->assertStatus(200)
            ->assertJsonCount(2, 'history');

        $ids = collect($historyResponse->json('history'))->pluck('id')->all();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson('/api/history', ['ids' => [$ids[0], $ids[1]]])
            ->assertStatus(200)
            ->assertJsonPath('deleted', 2);

        $this->assertDatabaseCount('search_histories', 0);
    }

    private function loginAndGetToken(): string
    {
        $response = $this->postJson('/api/login', [
            'email' => 'exam.user@example.com',
            'password' => 'Password123!',
        ])->assertStatus(200);

        return $response->json('token');
    }
}
