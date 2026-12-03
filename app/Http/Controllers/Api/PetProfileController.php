<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePetProfileRequest;
use App\Services\PetProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetProfileController extends Controller
{
    public function __construct(private PetProfileService $petProfileService) {}

    public function index(): JsonResponse
    {
        $pets = $this->petProfileService->getUserPetProfiles();

        return response()->json([
            'pets' => $pets,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $pet = $this->petProfileService->getUserPetProfile($id);

        if (! $pet) {
            return response()->json([
                'message' => 'Pet profile not found.',
            ], 404);
        }

        return response()->json([
            'pet' => $pet,
        ]);
    }

    public function store(StorePetProfileRequest $request): JsonResponse
    {
        $pet = $this->petProfileService->createPetProfile($request->validated());

        return response()->json([
            'message' => 'Pet profile created successfully.',
            'pet' => $pet,
        ], 201);
    }

    public function selectPet(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pet_id' => ['required', 'integer'],
        ]);

        $pet = $this->petProfileService->selectPetProfile((int) $validated['pet_id']);

        if (! $pet) {
            return response()->json([
                'message' => 'Pet profile not found.',
            ], 404);
        }

        return response()->json([
            'message' => 'Selected Pet Successfully Changed.',
            'pet' => $pet,
        ], 200);
    }

    public function palSuggestions(): JsonResponse
    {
        $pals = $this->petProfileService->palSuggestions();
        // dd($pals);
        return response()->json([
            'pals' => $pals,
        ]);
    }

    public function showPal(int $id): JsonResponse
    {
        $pet = $this->petProfileService->getPalProfile($id);

        if (! $pet) {
            return response()->json([
                'message' => 'Pal profile not found.',
            ], 404);
        }

        return response()->json([
            'pet' => $pet,
        ]);
    }
}
