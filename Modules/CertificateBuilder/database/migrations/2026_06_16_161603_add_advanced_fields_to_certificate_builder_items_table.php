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
            $table->integer('rotation')->default(0)->after('height');
            $table->integer('z_index')->default(0)->after('rotation');
            $table->string('text_decoration')->default('none')->after('font_weight');
            $table->boolean('is_locked')->default(false)->after('z_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certificate_builder_items', function (Blueprint $table) {
            $table->dropColumn(['rotation', 'z_index', 'text_decoration', 'is_locked']);
        });
    }
};
