<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('modules', 'type')) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                DB::statement('ALTER TABLE `modules` MODIFY `type` VARCHAR(64) NULL');
            }
        }

        if (Schema::hasTable('student_progress') && Schema::hasColumn('student_progress', 'criteria_id')) {
            $driver = Schema::getConnection()->getDriverName();

            if ($driver === 'mysql') {
                DB::statement('ALTER TABLE `student_progress` MODIFY `criteria_id` BIGINT UNSIGNED NULL');
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('modules', 'type')) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                DB::statement("ALTER TABLE `modules` MODIFY `type` ENUM(
                    'external_course','report_upload','industry_visit',
                    'test_case','video','assignment','live_session','custom'
                ) NOT NULL");
            }
        }

        if (Schema::hasTable('student_progress') && Schema::hasColumn('student_progress', 'criteria_id')) {
            $driver = Schema::getConnection()->getDriverName();

            if ($driver === 'mysql') {
                DB::statement('ALTER TABLE `student_progress` MODIFY `criteria_id` BIGINT UNSIGNED NOT NULL');
            }
        }
    }
};
