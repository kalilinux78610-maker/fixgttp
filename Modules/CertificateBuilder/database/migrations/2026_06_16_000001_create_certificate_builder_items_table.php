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
        if (!Schema::hasTable('certificate_builder_items')) {
            Schema::create('certificate_builder_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('certificate_builder_id')->constrained()->cascadeOnDelete();
                $table->string('element_id');
                $table->string('element_type'); // 'text' or 'image'
                $table->text('text_content')->nullable();
                $table->string('image_path')->nullable();
                $table->string('font_family')->nullable();
                $table->integer('font_size')->default(16);
                $table->string('font_style')->default('normal');
                $table->string('font_weight')->default('normal');
                $table->string('color')->default('#000000');
                $table->string('text_align')->default('left');
                $table->integer('x_position')->default(0);
                $table->integer('y_position')->default(0);
                $table->integer('width')->nullable();
                $table->integer('height')->nullable();
                $table->timestamps();
                
                $table->unique(['certificate_builder_id', 'element_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificate_builder_items');
    }
};
