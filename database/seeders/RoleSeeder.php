<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Enums\Role as ERole;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder

{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roleNames = array_map(fn($role) => $role->value, ERole::cases());
        foreach ($roleNames as $roleName) {
            Role::create(["name" => $roleName]);
        }
    }
}
