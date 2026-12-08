<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('about_settings', function (Blueprint $table) {
            $table->string('hero_media_type', 20)->default('image')->after('hero_image');
            $table->string('hero_video_url', 1000)->nullable()->after('hero_media_type');
        });
    }

    public function down(): void
    {
        Schema::table('about_settings', function (Blueprint $table) {
            $table->dropColumn(['hero_media_type', 'hero_video_url']);
        });
    }
};
