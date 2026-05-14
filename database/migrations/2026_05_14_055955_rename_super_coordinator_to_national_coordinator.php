<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        $role = Role::where('name', 'Super Coordinator')->first();
        if ($role) {
            $role->name = 'National Coordinator';
            $role->save();
        } else {
            Role::firstOrCreate(['name' => 'National Coordinator']);
        }
    }

    public function down(): void
    {
        $role = Role::where('name', 'National Coordinator')->first();
        if ($role) {
            $role->name = 'Super Coordinator';
            $role->save();
        }
    }
};
