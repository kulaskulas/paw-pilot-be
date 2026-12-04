<?php

namespace Tests\Feature;

use App\Models\PetProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\AuthenticatesUsers;

class PalTest extends TestCase
{
    use AuthenticatesUsers, RefreshDatabase;

    public function test_user_can_send_add_pal_request(): void
    {
        $otherUser = User::factory()->create();
        $otherPet = PetProfile::create([
            'user_id' => $otherUser->id,
            'name' => 'Luna',
            'species' => 'Dog',
            'breed' => 'Husky',
            'gender' => 'Female',
            'is_selected' => true,
        ]);

        $auth = $this->authenticateUserWithProfile();
        $myPet = PetProfile::create([
            'user_id' => $auth['user']->id,
            'name' => 'Buddy',
            'species' => 'Dog',
            'breed' => 'Golden Retriever',
            'gender' => 'Male',
            'is_selected' => true,
        ]);

        $response = $this->postJson('/api/pals/add-pal', [
            'pal_id' => $otherPet->id,
        ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Pal request sent successfully.')
            ->assertJsonPath('pal.pet_profile_id', $myPet->id)
            ->assertJsonPath('pal.pal_pet_profile_id', $otherPet->id)
            ->assertJsonPath('pal.status', 'pending');

        $this->assertDatabaseHas('pals', [
            'pet_profile_id' => $myPet->id,
            'pal_pet_profile_id' => $otherPet->id,
            'status' => 'pending',
        ]);

        // Duplicate request returns 409 Conflict
        $duplicate = $this->postJson('/api/pals/add-pal', [
            'pal_id' => $otherPet->id,
        ]);

        $duplicate->assertStatus(409)
            ->assertJsonPath('message', 'A pal request already exists for this pet.');
    }

    public function test_user_cannot_add_own_pet_as_pal(): void
    {
        $auth = $this->authenticateUserWithProfile();
        $myPet = PetProfile::create([
            'user_id' => $auth['user']->id,
            'name' => 'Buddy',
            'species' => 'Dog',
            'gender' => 'Male',
            'is_selected' => true,
        ]);

        $response = $this->postJson('/api/pals/add-pal', [
            'pal_id' => $myPet->id,
        ]);

        $response->assertUnprocessable()
            ->assertJsonPath('message', 'You cannot add your own pet as a pal.');
    }

    public function test_user_can_list_my_pals(): void
    {
        $otherUser = User::factory()->create();
        $otherPet = PetProfile::create([
            'user_id' => $otherUser->id,
            'name' => 'Luna',
            'species' => 'Dog',
            'gender' => 'Female',
            'is_selected' => true,
        ]);

        $auth = $this->authenticateUserWithProfile();
        PetProfile::create([
            'user_id' => $auth['user']->id,
            'name' => 'Buddy',
            'species' => 'Dog',
            'gender' => 'Male',
            'is_selected' => true,
        ]);

        $this->postJson('/api/pals/add-pal', ['pal_id' => $otherPet->id])->assertCreated();

        $listResponse = $this->getJson('/api/pals');
        $listResponse->assertOk()
            ->assertJsonCount(1, 'pals')
            ->assertJsonPath('pals.0.pal_pet_profile_id', $otherPet->id)
            ->assertJsonPath('pals.0.status', 'pending');
    }

    public function test_recipient_can_confirm_incoming_pal_request(): void
    {
        $senderUser = User::factory()->create();
        $senderPet = PetProfile::create([
            'user_id' => $senderUser->id,
            'name' => 'Buddy',
            'species' => 'Dog',
            'gender' => 'Male',
            'is_selected' => true,
        ]);

        $auth = $this->authenticateUserWithProfile();
        $recipientPet = PetProfile::create([
            'user_id' => $auth['user']->id,
            'name' => 'Luna',
            'species' => 'Dog',
            'gender' => 'Female',
            'is_selected' => true,
        ]);

        \App\Models\Pal::create([
            'pet_profile_id' => $senderPet->id,
            'pal_pet_profile_id' => $recipientPet->id,
            'status' => 'pending',
        ]);

        $confirmResponse = $this->postJson('/api/pals/confirm-pal', [
            'pal_id' => $senderPet->id,
        ]);

        $confirmResponse->assertOk()
            ->assertJsonPath('message', 'Pal request confirmed.')
            ->assertJsonPath('pal.pet_profile_id', $senderPet->id)
            ->assertJsonPath('pal.pal_pet_profile_id', $recipientPet->id)
            ->assertJsonPath('pal.status', 'accepted');

        $this->assertDatabaseHas('pals', [
            'pet_profile_id' => $senderPet->id,
            'pal_pet_profile_id' => $recipientPet->id,
            'status' => 'accepted',
        ]);
    }
}
