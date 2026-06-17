<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = [
            'attendances',
            'events',
            'event_media',
            'faculties',
            'faculty_free_slots',
            'homeworks',
            'mcq_answers',
            'mcq_attempts',
            'mcq_options',
            'mcq_questions',
            'module_criterias',
            'project_student',
            'schedules',
            'schools',
            'classes',
            'settings',
            'students',
            'student_attendances',
            'student_progress',
            'users',
            'volunteer_assignments'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'deleted_at')) {
                Schema::table($table, function (Blueprint $tableSchema) {
                    $tableSchema->softDeletes();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'attendances',
            'events',
            'event_media',
            'faculties',
            'faculty_free_slots',
            'homeworks',
            'mcq_answers',
            'mcq_attempts',
            'mcq_options',
            'mcq_questions',
            'module_criterias',
            'project_student',
            'schedules',
            'schools',
            'classes',
            'settings',
            'students',
            'student_attendances',
            'student_progress',
            'users',
            'volunteer_assignments'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'deleted_at')) {
                Schema::table($table, function (Blueprint $tableSchema) {
                    $tableSchema->dropSoftDeletes();
                });
            }
        }
    }
};
