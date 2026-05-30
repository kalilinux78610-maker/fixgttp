<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submodules', function (Blueprint $table) {
            $table->unsignedTinyInteger('mcq_pass_percent')->nullable()->after('requires_proof_upload');
            $table->unsignedTinyInteger('mcq_max_attempts')->nullable()->after('mcq_pass_percent');
            $table->boolean('mcq_shuffle')->default(false)->after('mcq_max_attempts');
            $table->unsignedSmallInteger('mcq_time_limit_minutes')->nullable()->after('mcq_shuffle');
            $table->enum('mcq_show_answers', ['immediately', 'after_attempts', 'never'])
                ->default('after_attempts')
                ->after('mcq_time_limit_minutes');
        });

        Schema::table('mcq_questions', function (Blueprint $table) {
            $table->foreignId('submodule_id')->nullable()->after('module_id')->constrained()->cascadeOnDelete();
        });

        Schema::table('mcq_attempts', function (Blueprint $table) {
            $table->foreignId('submodule_id')->nullable()->after('module_id')->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('mcq_attempts', function (Blueprint $table) {
            $table->dropForeign(['submodule_id']);
            $table->dropColumn('submodule_id');
        });

        Schema::table('mcq_questions', function (Blueprint $table) {
            $table->dropForeign(['submodule_id']);
            $table->dropColumn('submodule_id');
        });

        Schema::table('submodules', function (Blueprint $table) {
            $table->dropColumn([
                'mcq_pass_percent',
                'mcq_max_attempts',
                'mcq_shuffle',
                'mcq_time_limit_minutes',
                'mcq_show_answers',
            ]);
        });
    }
};
