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
            CertificateSeeder::class,
        ]);

        $roles = Role::all();
        $allPermissions = Permission::all();

        foreach ($roles as $role) {
            $role->syncPermissions($allPermissions);
        }

        // First Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'arpitshah@efsouls.com'],
            [
                'name' => 'SuperAdmin',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $superAdmin->assignRole('Super Admin');

        // Second Super Admin
        $superAdmin2 = User::firstOrCreate(
            ['email' => 'muffadal.bodgam.efsoulss@gmail.com'],
            [
                'name' => 'SuperAdmin 2',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $superAdmin2->assignRole('Super Admin');

        // Third Super Admin
        $superAdmin3 = User::firstOrCreate(
            ['email' => 'ayushprajapati@efsouls.com'],
            [
                'name' => 'SuperAdmin 3',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $superAdmin3->assignRole('Super Admin');

        // Fourth Super Admin (Shreyansh)
        $superAdmin4 = User::firstOrCreate(
            ['email' => 'shreyanshvasava@efsouls.com'],
            [
                'name' => 'Shreyansh Vasava',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $superAdmin4->assignRole('Super Admin');

        // Fifth Super Admin (Designer)
        $superAdmin5 = User::firstOrCreate(
            ['email' => 'designer.efsouls@gmail.com'],
            [
                'name' => 'Designer',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $superAdmin5->assignRole('Super Admin');
    }
}