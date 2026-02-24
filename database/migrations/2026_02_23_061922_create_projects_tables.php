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
        Schema::create('projects_tables', function (Blueprint $table) {
          $table->id();
            $table->foreignId('school_id')->nullable()->constrained()->nullOnDelete()
                  ->comment('NULL = trust-wide (global) project; set = branch-specific');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('guidelines')->nullable();
            $table->json('milestones')->nullable()->comment('Array of milestone objects');
            $table->date('start_date')->nullable();
            $table->date('deadline')->nullable();
            $table->enum('status', ['draft', 'active', 'completed', 'archived'])->default('draft');
            $table->timestamps();
            $table->softDeletes();
        });
        
        Schema::create('project_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects_tables')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['assigned', 'submitted', 'under_review', 'approved', 'rejected'])
                  ->default('assigned');
            $table->text('submission_notes')->nullable();
            $table->string('submission_file')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('feedback')->nullable();
            $table->decimal('grade', 5, 2)->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects_tables');
        Schema::dropIfExists('project_student');

    }
};
