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

        $superAdminRole = Role::where('name', 'Super Admin')->first();

        $superAdminRole->syncPermissions(Permission::all());

        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
            ]
        );

        $user->assignRole($superAdminRole);

        // Assign some basic permissions to Principal for testing
        $principalRole = Role::where('name', 'Principal')->first();
        if ($principalRole) {
            $principalRole->syncPermissions([
                'view_dashboard',
            ]);
        }
    }
}