<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * @tags Authentication
 */
class TokenController extends Controller
{
    /**
     * Issue an API token.
     *
     * Send the account's email and password; the answer holds a Bearer token. Send it as
     * `Authorization: Bearer <token>` on every protected request. Tokens work for 30 days. Five tries a minute.
     *
     * @unauthenticated
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            /** A name for the token, e.g. the app or device using it. */
            'device_name' => ['required', 'string', 'max:100'],
        ]);

        // The guard's own check takes the same time whether or not the account exists, so the
        // answer's speed does not reveal who has an account.
        $guard = Auth::guard('web');

        if (! $guard->validate(['email' => mb_strtolower($data['email']), 'password' => $data['password']])) {
            AuditLog::record('login.failed', $guard->getLastAttempted(), ['via' => 'api']);

            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }

        /** @var User $user */
        $user = $guard->getLastAttempted();
        AuditLog::record('token.created', $user, userId: $user->id);

        return response()->json([
            'token' => $user->createToken($data['device_name'])->plainTextToken,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'roles' => $user->roles()->pluck('name'),
            ],
        ], 201);
    }

    /**
     * Revoke the current token.
     *
     * Sign this token out; other tokens of the account keep working.
     */
    public function destroy(Request $request): Response
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}
