<?php

namespace Tests\Traits;

use App\Models\User;

trait AuthenticatesUsers
{
    protected function authenticateUser(array $attributes = []): array
    {
        $user = User::factory()->create($attributes);

        $token = $user->createToken('testing')->plainTextToken;

        $this->withToken($token);

        // return $user;
        return [
            'user' => $user,
            'token' => $token
        ];
    }

    protected function authenticateUserWithProfile(array $userAttributes = [], array $profileAttributes = []): array
    {
        $auth = $this->authenticateUser($userAttributes);
        $user = $auth['user'];

        // Create a user profile for the authenticated user
        $user->profile()->create([
            'first_name' => 'Karl',
            'last_name' => 'Cabangon',
            'phone_number' => '09123456789',
            'address' => 'Philippines',
        ]);

        return [
            'user' => $user,
            'token' => $auth['token']
        ];
    }
}
