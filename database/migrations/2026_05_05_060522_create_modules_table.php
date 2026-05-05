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
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->enum('type', [
                'external_course','report_upload','industry_visit',
                'test_case','video','assignment','live_session','custom'
            ]);
            $table->unsignedSmallInteger('order')->default(1);
            $table->unsignedSmallInteger('duration_hours')->nullable();
            $table->boolean('is_sequential')->default(true);
            $table->date('deadline_date')->nullable();
            $table->unsignedTinyInteger('reminder_days_before')->nullable()->default(3);

            $table->boolean('mcq_enabled')->default(false);
            $table->unsignedTinyInteger('mcq_pass_percent')->nullable();
            $table->unsignedTinyInteger('mcq_max_attempts')->nullable();
            $table->boolean('mcq_shuffle')->default(false);
            $table->unsignedSmallInteger('mcq_time_limit_minutes')->nullable();
            $table->enum('mcq_show_answers', ['immediately','after_attempts','never'])
                ->default('after_attempts');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
