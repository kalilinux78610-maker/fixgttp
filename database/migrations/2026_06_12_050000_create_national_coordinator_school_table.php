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
        Schema::create('national_coordinator_school', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->timestamps();
            
            $table->unique(['user_id', 'school_id']);
        });

        // Migrate existing data
        $schools = DB::table('schools')->whereNotNull('national_coordinator_id')->get();
        foreach ($schools as $school) {
            DB::table('national_coordinator_school')->insert([
                'user_id' => $school->national_coordinator_id,
                'school_id' => $school->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('national_coordinator_school');
    }
};
