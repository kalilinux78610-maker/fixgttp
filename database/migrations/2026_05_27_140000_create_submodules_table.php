<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->boolean('use_submodules')->default(false)->after('title');
        });

        Schema::create('submodules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->unsignedSmallInteger('order')->default(1);
            $table->string('type');
            $table->longText('overview')->nullable();
            $table->string('external_url')->nullable();
            $table->string('file_path')->nullable();
            $table->string('link_visible_time')->nullable();
            $table->boolean('requires_proof_upload')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['module_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submodules');

        Schema::table('modules', function (Blueprint $table) {
            $table->dropColumn('use_submodules');
        });
    }
};
