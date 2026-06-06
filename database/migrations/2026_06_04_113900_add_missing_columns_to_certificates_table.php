<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            if (! Schema::hasColumn('certificates', 'certificate_number')) {
                $table->string('certificate_number')->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('certificates', 'academic_year')) {
                $table->string('academic_year', 20)->nullable()->after('certificate_number');
            }
            if (! Schema::hasColumn('certificates', 'course_name')) {
                $table->string('course_name')->nullable()->after('academic_year');
            }
            if (! Schema::hasColumn('certificates', 'signature_2')) {
                $table->string('signature_2')->nullable()->after('signature');
            }
            if (! Schema::hasColumn('certificates', 'issued_at')) {
                $table->timestamp('issued_at')->nullable()->after('signature_2');
            }
            if (! Schema::hasColumn('certificates', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn(['certificate_number', 'academic_year', 'course_name', 'signature_2', 'issued_at']);
            $table->dropForeign(['approved_by']);
            $table->dropColumn('approved_by');
        });
    }
};
