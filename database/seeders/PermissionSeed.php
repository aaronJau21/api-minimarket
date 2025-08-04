<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeed extends Seeder
{
    public function run(): void
    {

        $products = [
            'product:create',
            'product:view',
            'product:update',
            'product:delete',
            'category:create',
            'category:view',
            'category:update',
            'category:delete',
        ];

        foreach ($products as $product) {
            Permission::create([
                'name' => $product,
            ]);
        }
    }
}
