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
        Schema::table('courses', function (Blueprint $table) {
            $table->string('course_details_pdf')->nullable()->after('description');
            $table->foreignId('school_id')->nullable()->after('enrollment_type')->constrained()->nullOnDelete();
        });

        Schema::table('modules', function (Blueprint $table) {
            $table->string('link_visible_time')->nullable()->after('external_url');
            $table->boolean('requires_proof_upload')->default(false)->after('link_visible_time');
            $table->boolean('provide_participation_certificate')->default(false)->after('requires_proof_upload');
            $table->boolean('provide_completion_certificate')->default(false)->after('provide_participation_certificate');
            $table->string('certificate_issue_condition')->nullable()->after('provide_completion_certificate');
            $table->date('certificate_issue_date')->nullable()->after('certificate_issue_condition');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['course_details_pdf', 'school_id']);
        });

        Schema::table('modules', function (Blueprint $table) {
            $table->dropColumn([
                'link_visible_time',
                'requires_proof_upload',
                'provide_participation_certificate',
                'provide_completion_certificate',
                'certificate_issue_condition',
                'certificate_issue_date',
            ]);
        });
    }
};
