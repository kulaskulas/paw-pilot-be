<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Logging\Auth\AuthenticationLoggerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function __construct(
        private AuthenticationLoggerService $authLoggerService,
    ) {}

    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        $googleUser = Socialite::driver('google')->user();

        // Only accept verified Google email addresses.
        if (! ($googleUser->user['verified_email'] ?? false)) {
            abort(403, 'Google email is not verified.');
        }

        $user = User::where('google_id', $googleUser->getId())
            ->first();

        if (! $user) {
            // Link an existing account with the same verified email,
            // or create a new account.
            $user = User::firstOrNew([
                'email' => $googleUser->getEmail(),
            ]);

            if (! $user->exists) {
                $user->name = $googleUser->getName();
                $user->password = Hash::make(Str::random(40));
            }

            $user->google_id = $googleUser->getId();
            $user->save();
        }

        // Generate a temporary, one-time authorization code.
        $code = Str::random(64);

        Cache::put(
            'google-login:'.$code,
            $user->id,
            now()->addMinute()
        );

        return redirect(
            rtrim((string) config('app.frontend_url'), '/').
            '/auth/google/callback?code='.$code
        );
    }

    public function exchange(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
            'device_name' => ['sometimes', 'string', 'max:255'],
        ]);

        $userId = Cache::pull('google-login:'.$validated['code']);

        if (! $userId) {
            return response()->json([
                'message' => 'Invalid or expired authorization code.',
            ], 401);
        }

        $user = User::find($userId);

        if (! $user) {
            return response()->json([
                'message' => 'User not found.',
            ], 404);
        }

        $token = $user->createToken($validated['device_name'] ?? 'api-token')->plainTextToken;

        $this->authLoggerService->loginSuccess($user->id);

        return response()->json([
            'message' => 'Login successful.',
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }
}
