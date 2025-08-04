<?php

namespace App\Interface\IServices\Auth;

use App\Dtos\Auth\LoginDto;

interface IAuthService
{
    public function login(LoginDto $loginDto);
}
