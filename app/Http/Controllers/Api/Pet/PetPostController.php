<?php

namespace App\Http\Controllers\Api\Pet;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PetPostService;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\PetPostRequest;

class PetPostController extends Controller
{
    //

    public function __construct(private PetPostService $petPostService) {}

    public function store(PetPostRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $petPost = $this->petPostService->createPetPost($validated);

        return response()->json([
            'message' => 'Pet post created successfully.',
            'pet_post' => $petPost,
        ], 201);
    }
}
