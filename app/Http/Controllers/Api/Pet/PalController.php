<?php

namespace App\Http\Controllers\Api\Pet;

use App\Http\Controllers\Controller;
use App\Services\PalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class PalController extends Controller
{
    public function __construct(private PalService $palService) {}

    public function index(Request $request): JsonResponse
    {
        $filter = $request->query('filter');
        $myPals = $this->palService->getMyPals(is_string($filter) ? $filter : null);

        return response()->json([
            'selected_pet_id' => $this->palService->getSelectedPetId(),
            'pals' => $myPals,
        ]);
    }

    public function addPal(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pal_id' => ['required', 'integer', 'exists:pet_profiles,id'],
        ]);

        try {
            $pal = $this->palService->addPal((int) $validated['pal_id']);

            return response()->json([
                'message' => 'Pal request sent successfully.',
                'pal' => $pal,
            ], 201);
        } catch (UnprocessableEntityHttpException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (ConflictHttpException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 409);
        }
    }

    public function confirmPal(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pal_id' => ['required', 'integer', 'exists:pet_profiles,id'],
        ]);

        try {
            $pal = $this->palService->confirmPal((int) $validated['pal_id']);

            return response()->json([
                'message' => 'Pal request confirmed.',
                'pal' => $pal,
            ], 200);
        } catch (UnprocessableEntityHttpException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (NotFoundHttpException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 404);
        }
    }
}
