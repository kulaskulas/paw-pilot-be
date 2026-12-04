<?php

namespace App\Http\Controllers\Api\Pet;

use App\Http\Controllers\Controller;
use App\Http\Requests\PetPostRequest;
use App\Services\PetPostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class PetPostController extends Controller
{
    public function __construct(private PetPostService $petPostService) {}

    public function index(Request $request): JsonResponse
    {
        $petProfileId = $request->query('pet_profile_id');
        $posts = $this->petPostService->getPetPosts(
            is_numeric($petProfileId) ? (int) $petProfileId : null
        );

        return response()->json([
            'posts' => $posts,
        ]);
    }

    public function store(PetPostRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $petPost = $this->petPostService->createPetPost($validated);

            return response()->json([
                'message' => 'Pet post created successfully.',
                'pet_post' => $petPost,
            ], 201);
        } catch (UnprocessableEntityHttpException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
