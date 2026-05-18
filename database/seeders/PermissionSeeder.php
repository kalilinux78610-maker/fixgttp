<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $resourcePath = app_path('Filament/Resources');

        $files = File::allFiles($resourcePath);

        $actions = ['view', 'create', 'edit', 'delete'];
        $activePermissions = [];

        foreach ($files as $file) {

            $fileName = $file->getFilenameWithoutExtension();

            // Only Resource files
            if (!Str::endsWith($fileName, 'Resource')) {
                continue;
            }

            // Skip empty files (if user emptied it or deleted content)
            if ($file->getSize() === 0) {
                continue;
            }

            // Example:
            // StudentResource => students
            $module = Str::of($fileName)
                ->before('Resource')
                ->plural()
                ->snake()
                ->toString();

            foreach ($actions as $action) {
                $permName = "{$action}_{$module}";
                Permission::firstOrCreate([
                    'name' => $permName,
                    'guard_name' => 'web',
                ]);
                $activePermissions[] = $permName;
            }
        }

        // Seed Dashboard permission
        $dashboardPerm = 'view_dashboard';
        Permission::firstOrCreate([
            'name' => $dashboardPerm,
            'guard_name' => 'web',
        ]);
        $activePermissions[] = $dashboardPerm;

        // Delete any permissions from database that are no longer associated with an active resource/page
        Permission::whereNotIn('name', $activePermissions)->delete();

        // Clear Spatie cached permissions to ensure they register immediately
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    }
}