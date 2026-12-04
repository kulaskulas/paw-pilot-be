<?php

namespace App\Services;

use App\Models\PetProfile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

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

    public function palSuggestions(int $limit = 10): Collection
    {
        $user = auth()->user();

        $selectedPet = PetProfile::where('user_id', $user->id)
            ->where('is_selected', true)
            ->first();

        if (! $selectedPet) {
            return new Collection();
        }

        $bounds = PetProfile::where('species', $selectedPet->species)
            ->selectRaw('MIN(id) as min_id, MAX(id) as max_id')
            ->first();

        if (! $bounds || $bounds->min_id === null || $bounds->max_id === null) {
            return new Collection();
        }

        $randomStartId = random_int((int) $bounds->min_id, (int) $bounds->max_id);

        $baseQuery = fn (): Builder => PetProfile::query()
            ->where('species', $selectedPet->species)
            ->where('user_id', '!=', $user->id)
            ->whereNotExists(function ($query) use ($selectedPet) {
                $query->select(DB::raw(1))
                    ->from('pals')
                    ->where('pals.pet_profile_id', $selectedPet->id)
                    ->whereColumn('pals.pal_pet_profile_id', 'pet_profiles.id')
                    ->whereIn('pals.status', ['pending', 'accepted'])
                    ->whereNull('pals.deleted_at');
            })
            ->whereNotExists(function ($query) use ($selectedPet) {
                $query->select(DB::raw(1))
                    ->from('pals')
                    ->where('pals.pal_pet_profile_id', $selectedPet->id)
                    ->whereColumn('pals.pet_profile_id', 'pet_profiles.id')
                    ->whereIn('pals.status', ['pending', 'accepted'])
                    ->whereNull('pals.deleted_at');
            });

        $results = $baseQuery()
            ->where('id', '>=', $randomStartId)
            ->orderBy('id')
            ->limit($limit)
            ->get();

        $remaining = $limit - $results->count();

        if ($remaining > 0) {
            $wrapAround = $baseQuery()
                ->where('id', '<', $randomStartId)
                ->orderBy('id')
                ->limit($remaining)
                ->get();

            $results = $results->concat($wrapAround);
        }

        return $results;
    }
}
