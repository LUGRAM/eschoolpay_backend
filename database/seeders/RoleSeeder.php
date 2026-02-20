<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'parent_model',
            'ecole',
            'admin',
            'super_admin'
        ] as $role) {
            Role::firstOrCreate(['name' => $role]);
        }
    }
}