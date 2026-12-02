<?php

namespace App\Services;

use App\Models\PetProfile;

class PetProfileService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function createPetProfile(array $data): PetProfile
    {
        $user = auth()->user();
        $data['user_id'] = $user->id;

        return PetProfile::create($data);
    }
}
