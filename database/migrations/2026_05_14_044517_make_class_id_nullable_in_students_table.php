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
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['class_id']);
        });

        Schema::table('students', function (Blueprint $table) {
            $table->unsignedBigInteger('class_id')->nullable()->change();
            $table->foreign('class_id')->references('id')->on('classes')->cascadeOnDelete();
            $table->dropUnique(['admission_number']);

            $table->dropColumn('admission_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['class_id']);
        });

        Schema::table('students', function (Blueprint $table) {
            $table->unsignedBigInteger('class_id')->nullable(false)->change();
            $table->foreign('class_id')->references('id')->on('classes')->cascadeOnDelete();
                      $table->string('admission_number')->unique();
        });
    }
};
