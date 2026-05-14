<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faculties', function (Blueprint $table) {
            $table->dropForeign(['class_id']);
            $table->dropColumn(['class_id', 'section', 'department', 'program', 'semester']);
        });

        Schema::table('faculties', function (Blueprint $table) {
            $table->json('class_id')->nullable();
            $table->json('section')->nullable();
            $table->json('department')->nullable();
            $table->json('program')->nullable();
            $table->json('semester')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('faculties', function (Blueprint $table) {
            $table->dropColumn(['class_id', 'section', 'department', 'program', 'semester']);
        });
        
        Schema::table('faculties', function (Blueprint $table) {
            $table->foreignId('class_id')->nullable()->constrained('classes')->cascadeOnDelete();
            $table->string('section')->nullable();
            $table->string('department')->nullable();
            $table->string('program')->nullable();
            $table->string('semester')->nullable();
        });
    }
};
