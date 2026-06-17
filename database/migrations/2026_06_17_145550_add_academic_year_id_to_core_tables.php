<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['students', 'courses', 'events', 'notices'];
        
        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        $tables = ['students', 'courses', 'events', 'notices'];
        
        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropForeign(['academic_year_id']);
                    $table->dropColumn('academic_year_id');
                });
            }
        }
    }
};
