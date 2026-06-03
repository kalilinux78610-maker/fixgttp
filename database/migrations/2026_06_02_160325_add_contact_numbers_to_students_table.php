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
            $table->string('mobile_number', 10)->nullable()->after('parent_name');
            $table->string('alternative_mobile_number', 10)->nullable()->after('mobile_number');
            $table->string('father_contact_number', 10)->nullable()->after('alternative_mobile_number');
            $table->string('father_name')->nullable()->after('father_contact_number');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
             $table->dropColumn([
                'mobile_number',
                'alternative_mobile_number',
                'father_contact_number',
                'father_name'
            ]);
        });
    }
};
