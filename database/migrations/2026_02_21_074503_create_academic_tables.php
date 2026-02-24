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
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->onDelete('cascade');
            $table->string('name');
            $table->string('section')->nullable();
            $table->string('academic_year'); 
            $table->integer('capacity')->default(40);
            $table->timestamps();
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->onDelete('cascade');
            $table->string('name');
            $table->string('code')->nullable();
            $table->string('type')->default('theory'); 
            $table->timestamps();
        });

        Schema::create('timetable_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('class_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->tinyInteger('day_of_week');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('period_label')->nullable();
            $table->boolean('is_volunteer_available')->default(false);
            $table->timestamps();
        });
       Schema::create('faculty_free_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('timetable_period_id')->nullable()->constrained('timetable_items')->nullOnDelete();
            $table->tinyInteger('day_of_week');
            $table->time('start_time');
            $table->time('end_time');
            $table->date('specific_date')->nullable(); // if one-off availability
            $table->string('status')->default('available'); // available, assigned, expired
            $table->text('note')->nullable();
            $table->timestamps();
        });
         Schema::create('volunteer_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('free_slot_id')->constrained('faculty_free_slots')->cascadeOnDelete();
            $table->foreignId('assigned_to_school_id')->nullable()->constrained('schools')->cascadeOnDelete();
            $table->foreignId('assigned_to_class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->cascadeOnDelete(); // Principal/Super Admin
            $table->date('assignment_date');
            $table->string('purpose')->nullable();
            $table->string('status')->default('pending'); // pending, confirmed, completed, cancelled
            $table->timestamps();
        });
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();  
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->string('roll_number')->nullable();
            $table->string('admission_number')->unique();
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable(); 
            $table->string('blood_group')->nullable();
            $table->string('address')->nullable();
            $table->string('parent_name')->nullable();
            $table->string('parent_mobile')->nullable();
            $table->foreignId('parent_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
         Schema::create('student_attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete(); // who marked
            $table->date('date');
            $table->enum('status', ['present', 'absent', 'late', 'half_day']);
            $table->text('remarks')->nullable();
            $table->boolean('is_synced')->default(true);
            $table->timestamp('device_marked_at')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'date', 'subject_id']); 
        });
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->enum('status', ['present', 'absent', 'late', 'half_day']);
            $table->text('remarks')->nullable();
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->boolean('is_synced')->default(true);
            $table->timestamp('device_marked_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'date']);

        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('date');
            $table->string('location')->nullable();
            $table->string('cover_image')->nullable();
            $table->boolean('is_trust_wide')->default(false);
            $table->timestamps();
        });

        Schema::create('event_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('file_path');
            $table->string('type')->default('image'); // image, video
            $table->string('caption')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
          Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->nullable()->constrained()->nullOnDelete()
                  ->comment('NULL = global/trust-wide broadcast; set = branch-specific');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('body');
            $table->enum('type', ['news', 'event', 'announcement', 'alert'])->default('announcement');
            $table->enum('target_audience', ['all', 'faculty', 'students', 'parents', 'coordinators'])
                  ->default('all');
            $table->string('target_class')->nullable()->comment('Specific class/grade, if targeted');
            $table->boolean('send_push')->default(false)->comment('Trigger FCM push notification');
            $table->timestamp('publish_at')->nullable()->comment('Scheduled publish; null = immediate');
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['school_id', 'type', 'publish_at']);
        });

        Schema::create('homeworks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('class_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->date('due_date');
            $table->json('attachments')->nullable();
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('homeworks');
        Schema::dropIfExists('event_media');
        Schema::dropIfExists('events');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('timetable_items');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('faculty_free_slots');
        Schema::dropIfExists('timetable_periods');
        Schema::dropIfExists('student_attendance');
        Schema::dropIfExists('notices');
        Schema::dropIfExists('students');


    }
};
