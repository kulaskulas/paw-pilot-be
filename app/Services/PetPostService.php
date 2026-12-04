<?php

namespace App\Services;

use App\Models\Pal;
use App\Models\PetPost;
use App\Models\PetProfile;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class PetPostService
{
    public function __construct(private FileUploadService $fileUploadService) {}

    public function getPetPosts(?int $petProfileId = null): Collection
    {
        $user = auth()->user();
        $selectedPet = PetProfile::where('user_id', $user->id)
            ->where('is_selected', true)
            ->first();

        $targetPet = $petProfileId
            ? PetProfile::find($petProfileId)
            : $selectedPet;

        if (! $targetPet) {
            return new Collection();
        }

        if ($targetPet->user_id === $user->id) {
            $pals = $selectedPet
                ? Pal::where('status', 'accepted')
                    ->where(function ($query) use ($selectedPet) {
                        $query->where('pet_profile_id', $selectedPet->id)
                            ->orWhere('pal_pet_profile_id', $selectedPet->id);
                    })
                    ->get(['pet_profile_id', 'pal_pet_profile_id'])
                    ->flatMap(fn ($pal) => [
                        $pal->pet_profile_id,
                        $pal->pal_pet_profile_id,
                    ])
                    ->reject(fn ($id) => $id == $selectedPet->id)
                    ->unique()
                    ->values()
                    ->toArray()
                : [];

            return PetPost::with(['media', 'petProfile:id,name,species,breed'])
                ->where(function ($query) use ($targetPet, $pals) {
                    $query->where('pet_profile_id', $targetPet->id);
                    if (! empty($pals)) {
                        $query->orWhere(function ($q) use ($pals) {
                            $q->whereIn('pet_profile_id', $pals)
                                ->whereIn('visibility', ['public', 'pals']);
                        });
                    }
                })
                ->latest()
                ->get();
        }

        $isAcceptedPal = $selectedPet
            ? Pal::where('status', 'accepted')
                ->where(function ($q) use ($selectedPet, $targetPet) {
                    $q->where(function ($inner) use ($selectedPet, $targetPet) {
                        $inner->where('pet_profile_id', $selectedPet->id)
                            ->where('pal_pet_profile_id', $targetPet->id);
                    })->orWhere(function ($inner) use ($selectedPet, $targetPet) {
                        $inner->where('pet_profile_id', $targetPet->id)
                            ->where('pal_pet_profile_id', $selectedPet->id);
                    });
                })
                ->exists()
            : false;

        $allowedVisibilities = $isAcceptedPal ? ['public', 'pals'] : ['public'];

        return PetPost::with(['media', 'petProfile:id,name,species,breed'])
            ->where('pet_profile_id', $targetPet->id)
            ->whereIn('visibility', $allowedVisibilities)
            ->latest()
            ->get();
    }

    public function createPetPost(array $data): PetPost
    {
        $user = auth()->user();
        $petProfile = PetProfile::where('user_id', $user->id)
            ->where('is_selected', true)
            ->first();

        if (! $petProfile) {
            throw new UnprocessableEntityHttpException('Please select a pet profile first.');
        }

        $media = $data['media'] ?? [];
        unset($data['media']);

        $data['pet_profile_id'] = $petProfile->id;

        return DB::transaction(function () use ($data, $media) {
            $post = PetPost::create($data);

            $this->fileUploadService->uploadFile([
                'post_id' => $post->id,
                'media' => $media,
            ]);

            return $post->load(['media', 'petProfile:id,name,species,breed']);
        });
    }
}
