<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('bay');
            $table->string('pickup')->nullable();
            $table->unsignedInteger('price')->nullable();
            $table->unsignedInteger('seed')->default(1);
            $table->string('prompt')->nullable();
            $table->string('duration')->default('Overnight Tour');
            $table->string('sea_route')->nullable();
            $table->string('category')->default('regular');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->unsignedInteger('cabins')->default(18);
            $table->unsignedInteger('reviews')->default(0);
            $table->text('overview')->nullable();
            $table->json('amenities')->nullable();
            $table->json('types')->nullable();
            $table->json('activities')->nullable();
            $table->json('highlights')->nullable();
            $table->json('included')->nullable();
            $table->json('excluded')->nullable();
            $table->json('facilities')->nullable();
            $table->json('itinerary_2d1n')->nullable();
            $table->json('itinerary_3d2n')->nullable();
            $table->json('rooms')->nullable();
            $table->json('faqs')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
