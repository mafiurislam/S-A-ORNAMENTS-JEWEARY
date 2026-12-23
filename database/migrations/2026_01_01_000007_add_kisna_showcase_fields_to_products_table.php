<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('video_path')->nullable()->after('main_image');
            $table->string('badge_text', 60)->nullable()->after('video_path');
            $table->boolean('is_bestseller')->default(false)->index()->after('is_new_arrival');
            $table->boolean('is_our_product')->default(true)->index()->after('is_bestseller');
            $table->json('custom_specifications')->nullable()->after('gender');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'video_path',
                'badge_text',
                'is_bestseller',
                'is_our_product',
                'custom_specifications',
            ]);
        });
    }
};
