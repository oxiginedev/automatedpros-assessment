<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\NewAccessToken;

final class AuthenticationService
{
    public function register(array $input): User
    {
        $user = DB::transaction(function () use ($input) {
            return User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => Hash::make($input['password']),
                'role' => UserRole::CUSTOMER,
            ]);
        });

        event(new Registered($user));

        return $user;
    }

    public function login(array $input): NewAccessToken
    {
        $user = User::query()->firstWhere('email', $input['email']);

        if (! $user || ! Hash::check($input['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => [trans('auth.failed')],
            ]);
        }

        $accessToken = $user->createToken($user->name);

        return $accessToken;
    }
}
