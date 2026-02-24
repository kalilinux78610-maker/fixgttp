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
        Schema::create('syllabi_schedules_and_certificates_tables', function (Blueprint $table) {
             $table->id();
            $table->foreignId('school_id')->nullable()->constrained()->nullOnDelete()
                  ->comment('NULL = global template defined by superadmin');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('academic_year', 20)->comment('e.g. 2024-25');
            $table->text('description')->nullable();
            $table->json('content')->nullable()->comment('Structured syllabus content / milestones');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
          Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('faculty_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('syllabus_id')->nullable()->constrained('syllabi_schedules_and_certificates_tables')->nullOnDelete();
            $table->string('class_name')->nullable();
            $table->string('subject')->nullable();
            $table->tinyInteger('day_of_week')->nullable()->comment('0=Sun … 6=Sat');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->date('schedule_date')->nullable()->comment('For one-off events; null = recurring');
            $table->timestamps();

            $table->index(['school_id', 'faculty_id', 'day_of_week']);
        });
         Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('project_id')->constrained('projects_tables')->cascadeOnDelete();
            $table->foreignId('approved_by')->constrained('users')->cascadeOnDelete();
            $table->string('certificate_number')->unique();
            $table->string('file_path')->nullable()->comment('Generated PDF/image path');
            $table->timestamp('issued_at')->useCurrent();
            $table->timestamps();

            $table->index(['school_id', 'student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('syllabi_schedules_and_certificates_tables');
              Schema::dropIfExists('certificates');
        Schema::dropIfExists('schedules');
    }
};
