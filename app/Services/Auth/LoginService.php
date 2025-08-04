<?php

namespace App\Services\Auth;

use App\Dtos\Auth\LoginDto;
use App\Dtos\Auth\LoginResponseDto;
use App\Exceptions\BadRequestException;
use App\Interface\IRepository\User\IUserRepository;
use App\Interface\IServices\Auth\IAuthService;
use Illuminate\Support\Facades\Auth;

class LoginService implements IAuthService
{
    public function __construct(private readonly IUserRepository $userRepository) {}

    public function login(LoginDto $loginDto)
    {
        $user = $this->userRepository->findByUsername($loginDto->username);

        if (!$user || !password_verify($loginDto->password, $user->password)) {
            throw new BadRequestException('Credenciales incorrectas');
        }
        $token = Auth::attempt([
            'userName' => $loginDto->username,
            'password' => $loginDto->password,
        ]);

        return new LoginResponseDto($user, $token);
    }
}
