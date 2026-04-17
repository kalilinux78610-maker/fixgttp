<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
        ]);

        $roles = Role::all();

        $allPermissions = Permission::all();

        foreach ($roles as $role) {
            $role->syncPermissions($allPermissions);
        }

        $superAdmin = User::firstOrCreate(
            ['email' => 'muffadal.bodgam.efsoulss@gmail.com'],
            [
                'name' => 'SuperAdmin',
                'password' => Hash::make('password'),
            ]
        );

        $superAdmin->assignRole('Super Admin');

    }
}