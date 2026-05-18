<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Disable foreign key checks
        Schema::disableForeignKeyConstraints();

        Schema::dropIfExists('subjects');
        Schema::dropIfExists('timetable_items');
        Schema::dropIfExists('faculty_free_slots');
        Schema::dropIfExists('volunteer_assignments');
        Schema::dropIfExists('project_student');
        Schema::dropIfExists('projects_tables');
        Schema::dropIfExists('schedules');

        // Enable foreign key checks
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        //
    }
};