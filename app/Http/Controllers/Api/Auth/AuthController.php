<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\PermissionRegistrar;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = User::where('email', $data['email'])->first();

        if ($user === null || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Identifiants invalides.'],
            ]);
        }

        if (! $user->actif) {
            throw ValidationException::withMessages([
                'email' => ['Ce compte est désactivé.'],
            ]);
        }

        app(PermissionRegistrar::class)->setPermissionsTeamId($user->entreprise_id);

        $user->forceFill(['derniere_connexion_at' => now()])->save();

        $token = $user->createToken($data['device_name'])->plainTextToken;

        $user->load(['entreprise', 'employe', 'roles']);

        return response()->json([
            'token' => $token,
            'user' => new UserResource($user),
        ]);
    }

    public function me(Request $request): UserResource
    {
        $user = $request->user();
        $user->load(['entreprise', 'employe', 'roles']);

        return new UserResource($user);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Déconnecté.']);
    }

    public function mettreAJourPreferencesNotifications(Request $request): UserResource
    {
        $data = $request->validate([
            'notifications_email_actives' => ['required', 'boolean'],
            'notifications_sms_actives' => ['required', 'boolean'],
        ]);

        $user = $request->user();
        $user->update($data);

        return new UserResource($user->load(['entreprise', 'employe', 'roles']));
    }
}
