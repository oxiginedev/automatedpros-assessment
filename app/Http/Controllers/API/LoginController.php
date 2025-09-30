<?php

declare(strict_types=1);

namespace App\Http\Controllers\API;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\AccessTokenResource;
use App\Services\AuthenticationService;

final class LoginController
{
    public function __construct(
        private AuthenticationService $authenticationService
    ) {}

    public function store(LoginRequest $request): AccessTokenResource
    {
        $token = $this->authenticationService->login(
            $request->validated()
        );

        return new AccessTokenResource($token);
    }
}
