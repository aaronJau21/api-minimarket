<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeed extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Aaron Jauregui',
            'userName' => 'aaron',
            'password' => bcrypt('password'),
            'role_id' => 1,
        ]);
    }
}
