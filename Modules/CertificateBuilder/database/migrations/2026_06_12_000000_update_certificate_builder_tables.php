<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add certificate_id column to courses table
        if (!Schema::hasColumn('courses', 'certificate_id')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->unsignedBigInteger('certificate_id')->nullable()->after('instructor_id');
                $table->foreign('certificate_id')->references('id')->on('certificate_builders')->onDelete('set null');
            });
        }

        // 2. Add certificate_id column to certificate_builder_items table
        if (!Schema::hasColumn('certificate_builder_items', 'certificate_id')) {
            Schema::table('certificate_builder_items', function (Blueprint $table) {
                $table->unsignedBigInteger('certificate_id')->nullable()->after('id');
                $table->foreign('certificate_id')->references('id')->on('certificate_builders')->onDelete('cascade');
            });
        }

        // 3. For backward compatibility, associate existing items and courses with the first certificate (ID 1) if it exists
        $firstCertificate = DB::table('certificate_builders')->first();
        if ($firstCertificate) {
            DB::table('certificate_builder_items')->update(['certificate_id' => $firstCertificate->id]);
            DB::table('courses')->update(['certificate_id' => $firstCertificate->id]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('courses', 'certificate_id')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->dropForeign(['certificate_id']);
                $table->dropColumn('certificate_id');
            });
        }

        if (Schema::hasColumn('certificate_builder_items', 'certificate_id')) {
            Schema::table('certificate_builder_items', function (Blueprint $table) {
                $table->dropForeign(['certificate_id']);
                $table->dropColumn('certificate_id');
            });
        }
    }
};
