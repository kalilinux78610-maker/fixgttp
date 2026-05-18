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

        foreach ($files as $file) {

            $fileName = $file->getFilenameWithoutExtension();

            // Only Resource files
            if (!Str::endsWith($fileName, 'Resource')) {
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

                Permission::firstOrCreate([
                    'name' => "{$action}_{$module}",
                    'guard_name' => 'web',
                ]);
            }
        }
    }
}