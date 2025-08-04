<?php

namespace App\Repository\User;

use App\Interface\IRepository\User\IUserRepository;
use App\Models\User;

class UserRepository implements IUserRepository
{

    public function findByUserName(string $userName): ?\App\Models\User
    {
        return User::where('userName', $userName)->first();
    }
}
