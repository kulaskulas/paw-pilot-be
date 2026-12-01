<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

use Tests\Traits\AuthenticatesUsers;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase, AuthenticatesUsers;
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_user_can_request_password_reset(): void
    {
        $auth = $this->authenticateUser();
        $user = $auth['user'];
        Notification::fake();

        $this->postJson('/api/forgot-password', [
            'email' => $user->email,
        ]);

        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => $user->email,
        ]);

        Notification::assertSentTo(
            $user,
            ResetPassword::class
        );
    }

    public function test_user_cannot_request_password_reset_with_unregistered_email(): void
    {
        Notification::fake();

        $response = $this->postJson('/api/forgot-password', [
            'email' => 'unknown@example.com',
        ]);

        // $response->dump();

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Unable to send password reset link.',
            ]);

        Notification::assertNothingSent();
    }
}
