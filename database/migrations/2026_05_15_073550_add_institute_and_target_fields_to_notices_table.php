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
        Schema::table('notices', function (Blueprint $table) {
            $table->string('institute')->default('school')->after('id');
            $table->json('school_ids')->nullable()->after('school_id');
            $table->string('target_section')->nullable()->after('target_class');
            $table->string('target_program')->nullable()->after('target_section');
            $table->string('target_department')->nullable()->after('target_program');
            $table->string('target_semester')->nullable()->after('target_department');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notices', function (Blueprint $table) {
            $table->dropColumn([
                'institute',
                'school_ids',
                'target_section',
                'target_program',
                'target_department',
                'target_semester',
            ]);
        });
    }
};
