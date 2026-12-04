<?php

namespace App\Services;

use App\Models\Pal;
use App\Models\PetProfile;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class PalService
{
    public function getSelectedPetId(): ?int
    {
        return $this->getSelectedPet()?->id;
    }

    public function getMyPals(?string $filter = null): Collection
    {
        $selectedPet = $this->getSelectedPet();

        if (! $selectedPet) {
            return new Collection();
        }

        $query = Pal::with(['petProfile', 'palPetProfile']);

        match ($filter) {
            'accepted' => $query
                ->where('status', 'accepted')
                ->where(function ($q) use ($selectedPet) {
                    $q->where('pet_profile_id', $selectedPet->id)
                        ->orWhere('pal_pet_profile_id', $selectedPet->id);
                }),
            'received' => $query
                ->where('status', 'pending')
                ->where('pal_pet_profile_id', $selectedPet->id),
            'sent' => $query
                ->where('status', 'pending')
                ->where('pet_profile_id', $selectedPet->id),
            default => $query
                ->whereIn('status', ['pending', 'accepted'])
                ->where(function ($q) use ($selectedPet) {
                    $q->where('pet_profile_id', $selectedPet->id)
                        ->orWhere('pal_pet_profile_id', $selectedPet->id);
                }),
        };

        return $query->latest()->get();
    }

    public function addPal(int $palPetProfileId): Pal
    {
        $user = auth()->user();
        $selectedPet = $this->getSelectedPet();

        if (! $selectedPet) {
            throw new UnprocessableEntityHttpException('Please select a pet profile first.');
        }

        $targetPet = PetProfile::find($palPetProfileId);

        if (! $targetPet) {
            throw new UnprocessableEntityHttpException('Target pet profile not found.');
        }

        if ($targetPet->user_id === $user->id) {
            throw new UnprocessableEntityHttpException('You cannot add your own pet as a pal.');
        }

        $existingPal = Pal::where(function ($query) use ($selectedPet, $targetPet) {
            $query->where('pet_profile_id', $selectedPet->id)
                ->where('pal_pet_profile_id', $targetPet->id);
        })->orWhere(function ($query) use ($selectedPet, $targetPet) {
            $query->where('pet_profile_id', $targetPet->id)
                ->where('pal_pet_profile_id', $selectedPet->id);
        })->first();

        if ($existingPal) {
            throw new ConflictHttpException(
                $existingPal->status === 'accepted'
                    ? 'You are already pals with this pet.'
                    : 'A pal request already exists for this pet.'
            );
        }

        $pal = Pal::create([
            'pet_profile_id' => $selectedPet->id,
            'pal_pet_profile_id' => $targetPet->id,
            'status' => 'pending',
        ]);

        return $pal->load('palPetProfile');
    }

    public function confirmPal(int $requesterPetProfileId): Pal
    {
        $selectedPet = $this->getSelectedPet();

        if (! $selectedPet) {
            throw new UnprocessableEntityHttpException('Please select a pet profile first.');
        }

        $pal = Pal::where('pet_profile_id', $requesterPetProfileId)
            ->where('pal_pet_profile_id', $selectedPet->id)
            ->where('status', 'pending')
            ->first();

        if (! $pal) {
            throw new NotFoundHttpException('Pending pal request not found.');
        }

        $pal->status = 'accepted';
        $pal->save();

        return $pal->load(['petProfile', 'palPetProfile']);
    }

    private function getSelectedPet(): ?PetProfile
    {
        return PetProfile::where('user_id', auth()->id())
            ->where('is_selected', true)
            ->first();
    }
}
