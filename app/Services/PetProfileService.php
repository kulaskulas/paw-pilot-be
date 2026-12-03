<?php

namespace App\Services;

use App\Models\PetProfile;
use Illuminate\Database\Eloquent\Collection;

class PetProfileService
{
    public function getUserPetProfiles(): Collection
    {
        return PetProfile::where('user_id', auth()->id())
            ->latest()
            ->get();
    }

    public function getUserPetProfile(int $petId): ?PetProfile
    {
        return PetProfile::where('user_id', auth()->id())
            ->find($petId);
    }

    public function getPalProfile(int $petId): ?PetProfile
    {
        return PetProfile::with('user:id,name')
            ->find($petId);
    }

    public function createPetProfile(array $data): PetProfile
    {
        // add DB::transaction here if needed
        $user = auth()->user();
        $data['user_id'] = $user->id;

        PetProfile::where('user_id', $user->id)
            ->update(['is_selected' => false]);

        return PetProfile::create($data);
    }

    public function selectPetProfile(int $petId): ?PetProfile
    {
        $user = auth()->user();
        $petProfile = PetProfile::where('user_id', $user->id)
            ->find($petId);

        if ($petProfile) {
            // Deselect all pet profiles for the user
            PetProfile::where('user_id', $user->id)
                ->update(['is_selected' => false]);

            // Select the specified pet profile
            $petProfile->is_selected = true;
            $petProfile->save();
        }

        return $petProfile;
    }

    public function palSuggestions(): Collection
    {
        $user = auth()->user();

        $selectedPet = PetProfile::where('user_id', $user->id)
            ->where('is_selected', true)
            ->first();
        // $userPets = $user->userPets;

        if (! $selectedPet) {
            return new Collection(); // Return an empty collection if no selected pet
        }

       return PetProfile::whereNot('user_id', $user->id)
            ->inRandomOrder()
            ->where('species', $selectedPet->species)
            ->limit(10)->get();
    }
}
