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
        Schema::table('users', function (Blueprint $table) {
            $table->string('passport_number', 30)->nullable()->unique()->after('phone');

            $table->date('passport_expiry')->nullable()->after('passport_number');

            $table->tinyInteger('role_level')->default(0)->after('passport_expiry');

            $table->boolean('is_alumni')->default(false)->after('role_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['passport_number', 'passport_expiry', 'role_level', 'is_alumni']);
        });
    }
};
