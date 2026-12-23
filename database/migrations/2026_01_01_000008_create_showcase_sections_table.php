<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('showcase_sections', function (Blueprint $table) {
            $table->id();
            $table->string('group_key', 60)->index(); // 'discover_special' | 'explore_collection'
            $table->string('slot_key', 60)->nullable(); // e.g. 'top_left', 'top_mid', 'bottom_wide', 'right_tall'
            $table->string('title');
            $table->string('image_path')->nullable();
            $table->string('link_url')->nullable();
            $table->unsignedInteger('sort_order')->default(1)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('showcase_sections');
    }
};
