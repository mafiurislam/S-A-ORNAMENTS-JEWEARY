<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();

            // General Information
            $table->string('name')->index();
            $table->string('slug')->unique();
            $table->string('product_code')->unique();
            $table->string('collection_name')->nullable();
            $table->string('design_type')->nullable();
            $table->text('description')->nullable();
            $table->string('main_image')->nullable();

            // Jewellery Specifications (all optional)
            $table->string('metal_type')->nullable();
            $table->string('gold_purity')->nullable();
            $table->decimal('gross_weight', 10, 3)->nullable();
            $table->decimal('net_gold_weight', 10, 3)->nullable();
            $table->decimal('stone_weight', 10, 3)->nullable();
            $table->decimal('diamond_weight', 10, 3)->nullable();
            $table->string('stone_type')->nullable();
            $table->string('stone_colour')->nullable();
            $table->string('diamond_quality')->nullable();
            $table->string('making_type')->nullable();
            $table->string('jewellery_finish')->nullable();
            $table->string('hallmark_info')->nullable();
            $table->string('huid')->nullable();
            $table->string('design_number')->nullable();
            $table->string('occasion')->nullable();
            $table->string('gender')->nullable();

            // Display Settings
            $table->boolean('is_new_arrival')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
