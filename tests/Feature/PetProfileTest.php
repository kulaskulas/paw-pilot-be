<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use Tests\Traits\AuthenticatesUsers;

class PetProfileTest extends TestCase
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

    public function test_user_can_create_pet_profile(): void
    {
        $auth = $this->authenticateUser();
        $user = $auth['user'];

        $petprofile = $this->post('/api/pet-profile/store', [
            'name' => 'Choks',
            'species' => 'Cat',
            'breed' => 'Persian',
            'gender' => 'Male',
            'date_of_birth' => '2020-01-01',
        ]);

        $petprofile->assertCreated()
            ->assertExactJson([
                'message' => 'Pet profile created successfully.',
            ]);

    }
}
