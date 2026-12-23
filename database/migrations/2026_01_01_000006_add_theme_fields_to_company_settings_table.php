<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_settings', function (Blueprint $table) {
            $table->string('theme_preset')->default('rose_gold')->after('copyright_text');
            $table->string('primary_color', 20)->default('#8B2252')->after('theme_preset');
            $table->string('secondary_color', 20)->default('#C9A24A')->after('primary_color');
            $table->string('surface_color', 20)->default('#FDF2F6')->after('secondary_color');
            $table->string('background_color', 20)->default('#FFFDF9')->after('surface_color');
            $table->string('dark_text_color', 20)->default('#2A1520')->after('background_color');
        });
    }

    public function down(): void
    {
        Schema::table('company_settings', function (Blueprint $table) {
            $table->dropColumn([
                'theme_preset',
                'primary_color',
                'secondary_color',
                'surface_color',
                'background_color',
                'dark_text_color',
            ]);
        });
    }
};
