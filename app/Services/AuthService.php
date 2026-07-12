<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessTokenResult;

class AuthService
{
    public function register(array $data): array
    {
        $data['password'] = Hash::make($data['password']);
        $data['role'] = User::ROLE_USER;

        $user = User::create($data);
        $user = $user->fresh();

        $token = $user->createToken('auth-token');

        return [
            'user'  => $user,
            'token' => $token->plainTextToken,
        ];
    }

    public function login(array $data): array
    {
        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Your account has been deactivated.'],
            ]);
        }

        $token = $user->createToken('auth-token');

        return [
            'user'  => $user,
            'token' => $token->plainTextToken,
        ];
    }

    public function logout(User $user): void
    {
        // Revoke only the current token via HasApiTokens
        $token = $user->currentAccessToken;

        if ($token) {
            $token->delete();
        }
    }

    public function updateProfile(User $user, array $data): User
    {
        if (isset($data['avatar'])) {
            // Delete old avatar using Storage facade
            if ($user->avatar) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $data['avatar']->store('avatars', 'public');
        }

        $user->update($data);
        return $user->fresh();
    }

    public function changePassword(User $user, string $newPassword): void
    {
        $user->update([
            'password' => Hash::make($newPassword),
        ]);
    }
}
