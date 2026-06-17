<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('modules', 'scheduled_from')) {
            Schema::table('modules', function (Blueprint $table) {
                $table->date('scheduled_from')->nullable()->after('deadline_date');
                $table->date('scheduled_to')->nullable()->after('scheduled_from');
                $table->string('scheduled_month', 64)->nullable()->after('scheduled_to');
                $table->longText('activity_description')->nullable()->after('overview');
                $table->json('activity_topics')->nullable()->after('activity_description');
            });
        }

        if (Schema::hasTable('submodules') && ! Schema::hasColumn('submodules', 'delivery_mode')) {
            Schema::table('submodules', function (Blueprint $table) {
                $table->string('delivery_mode')->default('in_person')->after('type');
            });
        }

        if (! Schema::hasColumn('student_progress', 'submodule_id')) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                // MySQL uses the composite unique (user_id, criteria_id) for the user_id FK.
                if (! $this->indexExists('student_progress', 'student_progress_user_id_index')) {
                    DB::statement('ALTER TABLE `student_progress` ADD INDEX `student_progress_user_id_index` (`user_id`)');
                }

                $this->dropStudentProgressCriteriaForeignKey();
                $this->dropOrphanCriteriaIdIndex();
                $this->dropStudentProgressUserCriteriaUnique();
            }

            if (Schema::getConnection()->getDriverName() === 'mysql') {
                DB::statement('ALTER TABLE `student_progress` MODIFY `criteria_id` BIGINT UNSIGNED NULL');
            }

            Schema::table('student_progress', function (Blueprint $table) {
                $table->unsignedBigInteger('submodule_id')->nullable()->after('module_id');
            });

            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                if (! $this->indexExists('student_progress', 'student_progress_criteria_id_foreign')) {
                    DB::statement('ALTER TABLE `student_progress` ADD INDEX `student_progress_criteria_id_foreign` (`criteria_id`)');
                }
            }

            Schema::table('student_progress', function (Blueprint $table) {
                if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                    $table->foreign('submodule_id')
                        ->references('id')
                        ->on('submodules')
                        ->cascadeOnDelete();
                    $table->foreign('criteria_id')
                        ->references('id')
                        ->on('module_criterias')
                        ->cascadeOnDelete();
                    $table->unique(['user_id', 'criteria_id']);
                }
                $table->unique(['user_id', 'submodule_id']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('student_progress', 'submodule_id')) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                Schema::table('student_progress', function (Blueprint $table) {
                    $table->dropForeign(['submodule_id']);
                });

                $this->dropStudentProgressCriteriaForeignKey();
                $this->dropStudentProgressUserCriteriaUnique();
                $this->dropStudentProgressUserSubmoduleUnique();
            }

            Schema::table('student_progress', function (Blueprint $table) {
                $table->dropColumn('submodule_id');
            });

            if (Schema::getConnection()->getDriverName() === 'mysql') {
                DB::statement('ALTER TABLE `student_progress` MODIFY `criteria_id` BIGINT UNSIGNED NOT NULL');
            }

            Schema::table('student_progress', function (Blueprint $table) {
                if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                    $table->foreign('criteria_id')
                        ->references('id')
                        ->on('module_criterias')
                        ->cascadeOnDelete();
                    $table->unique(['user_id', 'criteria_id']);
                }
            });
        }

        if (Schema::hasColumn('submodules', 'delivery_mode')) {
            Schema::table('submodules', function (Blueprint $table) {
                $table->dropColumn('delivery_mode');
            });
        }

        if (Schema::hasColumn('modules', 'scheduled_from')) {
            Schema::table('modules', function (Blueprint $table) {
                $table->dropColumn([
                    'scheduled_from',
                    'scheduled_to',
                    'scheduled_month',
                    'activity_description',
                    'activity_topics',
                ]);
            });
        }
    }

    protected function dropStudentProgressCriteriaForeignKey(): void
    {
        $rows = DB::select(
            "SELECT CONSTRAINT_NAME
             FROM information_schema.TABLE_CONSTRAINTS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = 'student_progress'
               AND CONSTRAINT_TYPE = 'FOREIGN KEY'
               AND CONSTRAINT_NAME IN (
                   SELECT CONSTRAINT_NAME
                   FROM information_schema.KEY_COLUMN_USAGE
                   WHERE TABLE_SCHEMA = DATABASE()
                     AND TABLE_NAME = 'student_progress'
                     AND COLUMN_NAME = 'criteria_id'
                     AND REFERENCED_TABLE_NAME IS NOT NULL
               )"
        );

        foreach ($rows as $row) {
            DB::statement("ALTER TABLE `student_progress` DROP FOREIGN KEY `{$row->CONSTRAINT_NAME}`");
        }
    }

    protected function dropStudentProgressUserCriteriaUnique(): void
    {
        if ($this->indexExists('student_progress', 'student_progress_user_id_criteria_id_unique')) {
            DB::statement('ALTER TABLE `student_progress` DROP INDEX `student_progress_user_id_criteria_id_unique`');
        }
    }

    /** Leftover index after a failed migration dropped only the criteria_id FK. */
    protected function dropOrphanCriteriaIdIndex(): void
    {
        $foreignKeys = DB::select(
            "SELECT CONSTRAINT_NAME
             FROM information_schema.TABLE_CONSTRAINTS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = 'student_progress'
               AND CONSTRAINT_TYPE = 'FOREIGN KEY'
               AND CONSTRAINT_NAME = 'student_progress_criteria_id_foreign'"
        );

        if (count($foreignKeys) === 0 && $this->indexExists('student_progress', 'student_progress_criteria_id_foreign')) {
            DB::statement('ALTER TABLE `student_progress` DROP INDEX `student_progress_criteria_id_foreign`');
        }
    }

    protected function dropStudentProgressUserSubmoduleUnique(): void
    {
        if ($this->indexExists('student_progress', 'student_progress_user_id_submodule_id_unique')) {
            DB::statement('ALTER TABLE `student_progress` DROP INDEX `student_progress_user_id_submodule_id_unique`');
        }
    }

    protected function indexExists(string $table, string $index): bool
    {
        $rows = DB::select(
            'SELECT 1
             FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = ?
               AND INDEX_NAME = ?
             LIMIT 1',
            [$table, $index]
        );

        return count($rows) > 0;
    }
};
