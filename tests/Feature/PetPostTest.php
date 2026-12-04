<?php

namespace Tests\Feature;

use App\Models\PetProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Tests\Traits\AuthenticatesUsers;

class PetPostTest extends TestCase
{
    use AuthenticatesUsers, RefreshDatabase;

    public function test_user_can_create_and_list_pet_posts_with_media(): void
    {
        Storage::fake('public');

        $auth = $this->authenticateUserWithProfile();
        $pet = PetProfile::create([
            'user_id' => $auth['user']->id,
            'name' => 'Buddy',
            'species' => 'Dog',
            'gender' => 'Male',
            'is_selected' => true,
        ]);

        $image = UploadedFile::fake()->create('buddy.jpg', 200, 'image/jpeg');

        $response = $this->post('/api/posts/store', [
            'content' => 'Morning walk at the park!',
            'visibility' => 'public',
            'tag' => 'Walk',
            'media' => [$image],
        ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Pet post created successfully.')
            ->assertJsonPath('pet_post.pet_profile_id', $pet->id)
            ->assertJsonPath('pet_post.pet_profile.name', 'Buddy')
            ->assertJsonPath('pet_post.content', 'Morning walk at the park!')
            ->assertJsonPath('pet_post.visibility', 'public')
            ->assertJsonPath('pet_post.tag', 'Walk')
            ->assertJsonCount(1, 'pet_post.media')
            ->assertJsonPath('pet_post.media.0.media_type', 'image');

        $listResponse = $this->getJson('/api/posts?pet_profile_id='.$pet->id);
        $listResponse->assertOk()
            ->assertJsonCount(1, 'posts')
            ->assertJsonPath('posts.0.content', 'Morning walk at the park!')
            ->assertJsonCount(1, 'posts.0.media');
    }

    public function test_other_user_only_sees_public_posts_when_not_pals(): void
    {
        $owner = User::factory()->create();
        $ownerPet = PetProfile::create([
            'user_id' => $owner->id,
            'name' => 'Luna',
            'species' => 'Dog',
            'gender' => 'Female',
            'is_selected' => true,
        ]);

        \App\Models\PetPost::create([
            'pet_profile_id' => $ownerPet->id,
            'content' => 'Public post',
            'visibility' => 'public',
        ]);
        \App\Models\PetPost::create([
            'pet_profile_id' => $ownerPet->id,
            'content' => 'Private post',
            'visibility' => 'private',
        ]);
        \App\Models\PetPost::create([
            'pet_profile_id' => $ownerPet->id,
            'content' => 'Pals only post',
            'visibility' => 'pals',
        ]);

        $auth = $this->authenticateUserWithProfile();
        PetProfile::create([
            'user_id' => $auth['user']->id,
            'name' => 'Buddy',
            'species' => 'Dog',
            'gender' => 'Male',
            'is_selected' => true,
        ]);

        $response = $this->getJson('/api/posts?pet_profile_id='.$ownerPet->id);

        $response->assertOk()
            ->assertJsonCount(1, 'posts')
            ->assertJsonPath('posts.0.content', 'Public post');
    }
}

