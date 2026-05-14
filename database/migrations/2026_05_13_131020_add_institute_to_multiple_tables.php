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
        // classes table
        Schema::table('classes', function (Blueprint $table) {
            $table->enum('institute', ['school', 'college'])
                ->default('school')
                ->after('school_id');
            $table->string('department')
                    ->nullable()
                    ->after('institute');

            $table->string('semester')
                    ->nullable()
                    ->after('department');
            $table->string('name')->nullable()->change();

            $table->string('program')
                    ->nullable()
                    ->after('semester');
            $table->dropColumn('capacity');
        });

        // users table
        Schema::table('users', function (Blueprint $table) {
            $table->enum('institute', ['school', 'college'])
                ->default('school')
                ->after('school_id');
        });

        // students table
        Schema::table('students', function (Blueprint $table) {
            $table->enum('institute', ['school', 'college'])
                ->default('school')
                ->after('school_id');
            $table->string('image')
                ->nullable()
                ->after('institute');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->dropColumn('institute');
            $table->integer('capacity');
            $table->dropColumn(['department', 'semester', 'program']);
            $table->string('name')->nullable()->change();

        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('institute');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('institute');
            $table->dropColumn('image');

        });
    }
};