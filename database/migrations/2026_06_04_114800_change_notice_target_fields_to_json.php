<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // First convert existing string values to valid JSON arrays so cast doesn't fail
        $fields = ['target_class', 'target_section', 'target_program', 'target_department', 'target_semester'];
        
        foreach ($fields as $field) {
            $rawSql = Schema::getConnection()->getDriverName() === 'sqlite'
                ? "('[\"' || " . $field . " || '\"]')"
                : "CONCAT('[\"', " . $field . ", '\"]')";

            DB::table('notices')->whereNotNull($field)->where($field, 'not like', '[%')->update([
                $field => DB::raw($rawSql)
            ]);
        }

        Schema::table('notices', function (Blueprint $table) {
            $table->json('target_class')->nullable()->change();
            $table->json('target_section')->nullable()->change();
            $table->json('target_program')->nullable()->change();
            $table->json('target_department')->nullable()->change();
            $table->json('target_semester')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('notices', function (Blueprint $table) {
            $table->string('target_class')->nullable()->change();
            $table->string('target_section')->nullable()->change();
            $table->string('target_program')->nullable()->change();
            $table->string('target_department')->nullable()->change();
            $table->string('target_semester')->nullable()->change();
        });
    }
};
