<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PetProfileService;
use App\Http\Requests\StorePetProfileRequest;
use Illuminate\Http\JsonResponse;

class PetProfileController extends Controller
{
    public function __construct(private PetProfileService $petProfileService)
    {}

    public function store(StorePetProfileRequest $request): JsonResponse
    {
        $this->petProfileService->createPetProfile($request->validated());

        return response()->json(
            ['message' => 'Pet profile created successfully.'],
        201);
    }
}
