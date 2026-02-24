<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'dashboard' => ['view'],

            'attendances' => ['view', 'create', 'edit', 'delete'],
            'certificates' => ['view', 'create', 'edit', 'delete'],
            // 'events' => ['view', 'create', 'edit', 'delete'],
            // 'faculty_free_slots' => ['view', 'create', 'edit', 'delete'],
            // 'homework' => ['view', 'create', 'edit', 'delete'],
            'notices' => ['view', 'create', 'edit', 'delete'],
            'projects' => ['view', 'create', 'edit', 'delete'],
            'schedules' => ['view', 'create', 'edit', 'delete'],
            'classes' => ['view', 'create', 'edit', 'delete'],
            'schools' => ['view', 'create', 'edit', 'delete'],
            // 'settings' => ['view', 'edit'],
            'student_attendances' => ['view', 'create', 'edit', 'delete'],
            'students' => ['view', 'create', 'edit', 'delete'],
            'subjects' => ['view', 'create', 'edit', 'delete'],
            'syllabus' => ['view', 'create', 'edit', 'delete'],
            'timetable_items' => ['view', 'create', 'edit', 'delete'],
            'users' => ['view', 'create', 'edit', 'delete'],
            'roles' => ['view', 'create', 'edit', 'delete'],
            // 'permissions' => ['view', 'create', 'edit', 'delete'],
            // 'volunteer_assignments' => ['view', 'create', 'edit', 'delete'],
        ];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                Permission::firstOrCreate([
                    'name' => $action . '_' . $module,
                    'guard_name' => 'web',
                ]);
            }
        }
    }
}