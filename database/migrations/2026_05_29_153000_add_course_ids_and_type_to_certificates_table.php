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
        Schema::table('certificates', function (Blueprint $table) {
            // JSON array of course IDs for multiple course selection
            $table->json('course_ids')->nullable()->after('description');

            // Certificate type: Completion, Participation, Appreciation, etc.
            $table->string('type')->nullable()->after('course_ids');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn(['course_ids', 'type']);
        });
    }
};
