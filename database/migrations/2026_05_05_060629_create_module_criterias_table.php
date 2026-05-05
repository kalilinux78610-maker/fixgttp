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
        Schema::create('module_criterias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->enum('input_type', ['url','file_upload','text','date','checkbox','photo']);
            $table->boolean('is_required')->default(true);
            $table->boolean('needs_approval')->default(false);
            $table->string('helper_text')->nullable();
            $table->string('external_url')->nullable();
            $table->string('accepted_file_types')->nullable();
            $table->unsignedTinyInteger('max_file_size_mb')->nullable()->default(10);
            $table->unsignedSmallInteger('order')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('module_criterias');
    }
};
