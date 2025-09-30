<?php

declare(strict_types=1);

namespace App\Http\Controllers\API;

use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\AccessTokenResource;
use App\Services\AuthenticationService;

final class RegisterController
{
    public function __construct(
        private AuthenticationService $authenticationService,
    ) {}

    public function store(RegisterRequest $request): AccessTokenResource
    {
        $user = $this->authenticationService->register(
            $request->validated()
        );

        $accessToken = $user->createToken($request->ip());

        return new AccessTokenResource($accessToken);
    }
}
