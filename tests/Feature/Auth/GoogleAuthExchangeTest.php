<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class GoogleAuthExchangeTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_google_code_exchanges_for_sanctum_token_and_is_one_time(): void
    {
        $user = User::factory()->create();
        $code = 'valid-one-time-google-code';

        Cache::put('google-login:'.$code, $user->id, now()->addMinute());

        $response = $this->postJson('/api/auth/google/exchange', [
            'code' => $code,
            'device_name' => 'web-browser',
        ]);

        $response->assertOk()
            ->assertJsonPath('message', 'Login successful.')
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.email', $user->email)
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonStructure(['message', 'user', 'token', 'token_type']);

        // Reusing the same one-time code should fail with 401.
        $secondAttempt = $this->postJson('/api/auth/google/exchange', [
            'code' => $code,
        ]);

        $secondAttempt->assertUnauthorized()
            ->assertJsonPath('message', 'Invalid or expired authorization code.');
    }

    public function test_invalid_google_code_returns_unauthorized(): void
    {
        $response = $this->postJson('/api/auth/google/exchange', [
            'code' => 'non-existent-code',
        ]);

        $response->assertUnauthorized()
            ->assertJsonPath('message', 'Invalid or expired authorization code.');
    }

    public function test_missing_code_returns_validation_error(): void
    {
        $response = $this->postJson('/api/auth/google/exchange', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['code']);
    }
}

