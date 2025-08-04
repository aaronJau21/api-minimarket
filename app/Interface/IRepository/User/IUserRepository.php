<?php

namespace App\Interface\IRepository\User;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;

interface IUserRepository
{
    public function findByUsername(string $userName): User | null;
}
