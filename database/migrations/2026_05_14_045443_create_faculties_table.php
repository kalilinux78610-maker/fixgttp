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
        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();  
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('class_id')->nullable()->constrained('classes')->cascadeOnDelete();
            $table->string('roll_number')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable(); 
            $table->string('blood_group')->nullable();
            $table->string('address')->nullable();
            $table->string('academic_year')->nullable(); 
            $table->boolean('is_active')->default(true);
            $table->enum('institute', ['school', 'college'])->default('school');
            $table->string('department')->nullable();
            $table->string('semester')->nullable();
            $table->string('program')->nullable();
            $table->string('image')->nullable();
            $table->string('passport_number', 30)->nullable()->unique();

            $table->date('passport_expiry')->nullable();
              $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('state_code')->nullable();

            $table->string('section')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faculties');
    }
};
