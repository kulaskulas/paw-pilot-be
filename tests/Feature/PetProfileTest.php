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
        $this->authenticateUserWithProfile();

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
                'pet' => $petprofile->json('pet') // Assuming the response includes the created pet profile
            ]);
    }

    public function test_user_cannot_create_pet_profile_with_null_data(): void
    {
        $this->authenticateUserWithProfile();

        $petprofile = $this->post('/api/pet-profile/store', [
            'name' => '',
            'species' => '',
            'breed' => '',
            'gender' => '',
            'date_of_birth' => 'invalid-date',
        ]);

        $petprofile->assertUnprocessable() // code 422
            ->assertJsonValidationErrors(['name', 'species', 'gender', 'date_of_birth']);
    }

    public function test_user_cannot_create_pet_profile_with_html_tags(): void
    {
        $this->authenticateUserWithProfile();

        $petprofile = $this->post('/api/pet-profile/store', [
            'name' => '<script>alert("XSS")</script>',
            'species' => '<b>Dog</b>',
            'breed' => '<i>Bulldog</i>',
            'gender' => '<u>Male</u>',
            'date_of_birth' => '2020-01-01',
        ]);

        $petprofile->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'species', 'breed', 'gender']);
    }

    public function test_user_cannot_create_pet_profile_with_long_data(): void
    {
        $this->authenticateUserWithProfile();

        $petprofile = $this->post('/api/pet-profile/store', [
            'name' => str_repeat('a', 51), // 51 characters
            'species' => str_repeat('b', 21), // 21 characters
            'breed' => str_repeat('c', 51), // 51 characters
            'gender' => str_repeat('d', 11), // 11 characters
            'date_of_birth' => '2020-01-01',
        ]);

        $petprofile->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'species', 'breed', 'gender']);
    }

    public function test_user_cannot_create_pet_profile_without_authentication(): void
    {
        $petprofile = $this->post('/api/pet-profile/store', [
            'name' => 'Choks',
            'species' => 'Cat',
            'breed' => 'Persian',
            'gender' => 'Male',
            'date_of_birth' => '2020-01-01',
        ]);

        $petprofile->assertUnauthorized();
    }

    public function test_user_cannot_create_pet_profile_without_profile(): void
    {
        $this->authenticateUser(); // Authenticate user without profile

        $petprofile = $this->post('/api/pet-profile/store', [
            'name' => 'Choks',
            'species' => 'Cat',
            'breed' => 'Persian',
            'gender' => 'Male',
            'date_of_birth' => '2020-01-01',
        ]);

        $petprofile->assertForbidden();
    }

    public function test_user_can_select_pet_profile(): void
    {
        $this->authenticateUserWithProfile();

        // Create a pet profile first
        $petprofile = $this->post('/api/pet-profile/store', [
            'name' => 'Choks',
            'species' => 'Cat',
            'breed' => 'Persian',
            'gender' => 'Male',
            'date_of_birth' => '2020-01-01',
        ]);

        $petprofile->assertCreated();

        $petId = $petprofile->json('pet.id');

        // Now select the created pet profile
        $selectPet = $this->post('/api/pet-profile/select', [
            'pet_id' => $petId,
        ]);

        $selectPet->assertStatus(200)
            ->assertJson([
                'message' => 'Selected Pet Successfully Changed.',
                'pet' => [
                    'id' => $petId,
                    'is_selected' => true,
                ],
            ]);
    }

    public function test_user_cannot_select_nonexistent_pet_profile(): void
    {
        $this->authenticateUserWithProfile();

        // Attempt to select a pet profile that doesn't exist
        $selectPet = $this->post('/api/pet-profile/select', [
            'pet_id' => 999, // Non-existent pet profile ID
        ]);

        $selectPet->assertStatus(404)
            ->assertJson([
                'message' => 'Pet profile not found.',
            ]);
    }

    public function test_user_pal_suggestions(): void
    {
        $this->authenticateUserWithProfile();

        // Create a pet profile first
        $petprofile = $this->post('/api/pet-profile/store', [
            'name' => 'Choks',
            'species' => 'Cat',
            'breed' => 'Persian',
            'gender' => 'Male',
            'date_of_birth' => '2020-01-01',
        ]);

        $petprofile->assertCreated();

        // Now get pal suggestions
        $palSuggestions = $this->get('/api/pet-profile/pal-suggestions');

        $palSuggestions->assertStatus(200)
            ->assertJsonStructure([
                'pals' => [
                    '*' => [
                        'id',
                        'name',
                        'species',
                        'breed',
                        'gender',
                        'date_of_birth',
                        // Add other fields as necessary
                    ]
                ]
            ]);
    }

    public function test_user_can_view_pal_profile(): void
    {
        $otherUser = \App\Models\User::factory()->create(['name' => 'Maya Santos']);
        $otherPet = \App\Models\PetProfile::create([
            'user_id' => $otherUser->id,
            'name' => 'Luna',
            'species' => 'Dog',
            'breed' => 'Siberian Husky',
            'gender' => 'Female',
            'date_of_birth' => '2021-06-22',
            'is_selected' => true,
        ]);

        $auth = $this->authenticateUserWithProfile();
        $myPet = \App\Models\PetProfile::create([
            'user_id' => $auth['user']->id,
            'name' => 'Buddy',
            'species' => 'Dog',
            'gender' => 'Male',
            'is_selected' => true,
        ]);

        \App\Models\Pal::create([
            'pet_profile_id' => $myPet->id,
            'pal_pet_profile_id' => $otherPet->id,
            'status' => 'pending',
        ]);

        $response = $this->get('/api/pet-profile/pals/'.$otherPet->id);

        $response->assertStatus(200)
            ->assertJsonPath('pet.id', $otherPet->id)
            ->assertJsonPath('pet.name', 'Luna')
            ->assertJsonPath('pet.user.name', 'Maya Santos')
            ->assertJsonPath('pet.pal_status', 'requested');
    }

    public function test_pal_suggestions_excludes_already_accepted_pals(): void
    {
        $otherUser = \App\Models\User::factory()->create();
        $acceptedPalPet = \App\Models\PetProfile::create([
            'user_id' => $otherUser->id,
            'name' => 'Luna',
            'species' => 'Dog',
            'gender' => 'Female',
            'is_selected' => true,
        ]);
        $pendingPalPet = \App\Models\PetProfile::create([
            'user_id' => $otherUser->id,
            'name' => 'Rocky',
            'species' => 'Dog',
            'gender' => 'Male',
            'is_selected' => false,
        ]);
        $suggestedPet = \App\Models\PetProfile::create([
            'user_id' => $otherUser->id,
            'name' => 'Max',
            'species' => 'Dog',
            'gender' => 'Male',
            'is_selected' => false,
        ]);

        $auth = $this->authenticateUserWithProfile();
        $myPet = \App\Models\PetProfile::create([
            'user_id' => $auth['user']->id,
            'name' => 'Buddy',
            'species' => 'Dog',
            'gender' => 'Male',
            'is_selected' => true,
        ]);

        \App\Models\Pal::create([
            'pet_profile_id' => $myPet->id,
            'pal_pet_profile_id' => $acceptedPalPet->id,
            'status' => 'accepted',
        ]);

        \App\Models\Pal::create([
            'pet_profile_id' => $pendingPalPet->id,
            'pal_pet_profile_id' => $myPet->id,
            'status' => 'pending',
        ]);

        $response = $this->getJson('/api/pet-profile/pal-suggestions');

        $response->assertOk()
            ->assertJsonCount(1, 'pals')
            ->assertJsonPath('pals.0.id', $suggestedPet->id);
    }
}
