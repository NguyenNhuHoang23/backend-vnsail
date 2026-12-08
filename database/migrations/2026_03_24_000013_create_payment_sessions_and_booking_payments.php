<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('merch_txn_ref')->unique();
            $table->string('order_info')->nullable();
            $table->json('payload');
            $table->unsignedBigInteger('amount_vnd')->default(0);
            $table->unsignedInteger('amount_usd')->nullable();
            $table->string('currency', 8)->default('VND');
            $table->string('status')->default('pending');
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->string('vpc_txn_response_code')->nullable();
            $table->string('vpc_transaction_no')->nullable();
            $table->string('vpc_message')->nullable();
            $table->json('response')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('status');
            $table->string('payment_ref')->nullable()->after('payment_method');
            $table->string('payment_txn_no')->nullable()->after('payment_ref');
            $table->unsignedBigInteger('paid_amount_vnd')->nullable()->after('payment_txn_no');
            $table->timestamp('paid_at')->nullable()->after('paid_amount_vnd');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method',
                'payment_ref',
                'payment_txn_no',
                'paid_amount_vnd',
                'paid_at',
            ]);
        });

        Schema::dropIfExists('payment_sessions');
    }
};
