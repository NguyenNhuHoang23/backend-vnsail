<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->nullable()->constrained('tours')->nullOnDelete();
            $table->string('tour_slug')->nullable();
            $table->string('tour_name')->nullable();
            $table->string('tour_option')->nullable();
            $table->json('rooms')->nullable();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->unsignedTinyInteger('adults')->default(1);
            $table->unsignedTinyInteger('children')->default(0);
            $table->unsignedTinyInteger('infants')->default(0);
            $table->string('pax_label')->nullable();
            $table->string('pickup')->nullable();
            $table->date('departure_date')->nullable();
            $table->string('pickup_bus')->nullable();
            $table->string('pickup_address')->nullable();
            $table->string('dropoff')->nullable();
            $table->date('end_date')->nullable();
            $table->string('dropoff_bus')->nullable();
            $table->string('dropoff_address')->nullable();
            $table->text('messenger')->nullable();
            $table->unsignedInteger('total_price')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
