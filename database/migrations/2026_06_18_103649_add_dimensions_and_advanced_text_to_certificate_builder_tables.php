<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificate_builders', function (Blueprint $table) {
            $table->integer('canvas_width')->default(930)->after('background');
            $table->integer('canvas_height')->default(600)->after('canvas_width');
        });

        Schema::table('certificate_builder_items', function (Blueprint $table) {
            $table->integer('letter_spacing')->default(0)->after('font_size');
            $table->decimal('line_height', 4, 1)->default(1.2)->after('letter_spacing');
            $table->string('text_transform')->default('none')->after('text_decoration');
        });
    }

    public function down(): void
    {
        Schema::table('certificate_builders', function (Blueprint $table) {
            $table->dropColumn(['canvas_width', 'canvas_height']);
        });

        Schema::table('certificate_builder_items', function (Blueprint $table) {
            $table->dropColumn(['letter_spacing', 'line_height', 'text_transform']);
        });
    }
};
