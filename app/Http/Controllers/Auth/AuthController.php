<?php

namespace App\Http\Controllers\Auth;

use App\Dtos\Auth\LoginDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Interface\IServices\Auth\IAuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private IAuthService $authService){}

    public function login(LoginRequest $request)
    {
        $data = $request->validated();
        $dto = LoginDto::fromRequest($data);
        return $this->authService->login($dto);
    }

}
