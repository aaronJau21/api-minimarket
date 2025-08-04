<?php

namespace App\Dtos\Auth;

use App\Models\User;
use Illuminate\Contracts\Support\Responsable;

class LoginResponseDto implements Responsable
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private readonly User $user,
        private readonly string $token
    ) {}

    public function toResponse($request)
    {
        return response()->json([
            'user' => [
                'id' => $this->user->id,
                'username' => $this->user->userName,
            ],
            'token' => $this->token,
        ]);
    }
}
