<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_institute', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('institute_id')->constrained('schools')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['course_id', 'institute_id']);
        });

        $rows = DB::table('courses')
            ->whereNotNull('school_id')
            ->get(['id', 'school_id']);

        $now = now();

        foreach ($rows as $row) {
            DB::table('course_institute')->insert([
                'course_id' => $row->id,
                'institute_id' => $row->school_id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->after('enrollment_type')->constrained()->nullOnDelete();
        });

        $pivotRows = DB::table('course_institute')
            ->select('course_id', DB::raw('MIN(institute_id) as institute_id'))
            ->groupBy('course_id')
            ->get();

        foreach ($pivotRows as $row) {
            DB::table('courses')
                ->where('id', $row->course_id)
                ->update(['school_id' => $row->institute_id]);
        }

        Schema::dropIfExists('course_institute');
    }
};
