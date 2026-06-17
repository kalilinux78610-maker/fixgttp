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
        Schema::table('certificate_builder_items', function (Blueprint $table) {
            $table->string('element_type')->default('text')->after('element_id');
            $table->text('text_content')->nullable()->after('element_type');
            $table->string('image_path')->nullable()->after('text_content');
            $table->string('font_family')->nullable()->after('image_path');
            $table->integer('font_size')->nullable()->default(16)->after('font_family');
            $table->string('font_style')->nullable()->default('normal')->after('font_size');
            $table->string('font_weight')->nullable()->default('normal')->after('font_style');
            $table->string('color')->nullable()->default('#000000')->after('font_weight');
            $table->integer('width')->nullable()->after('color');
            $table->integer('height')->nullable()->after('width');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certificate_builder_items', function (Blueprint $table) {
            $table->dropColumn([
                'element_type',
                'text_content',
                'image_path',
                'font_family',
                'font_size',
                'font_style',
                'font_weight',
                'color',
                'width',
                'height'
            ]);
        });
    }
};
