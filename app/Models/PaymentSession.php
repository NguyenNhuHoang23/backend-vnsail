<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'merch_txn_ref',
        'order_info',
        'payload',
        'amount_vnd',
        'amount_usd',
        'currency',
        'status',
        'booking_id',
        'vpc_txn_response_code',
        'vpc_transaction_no',
        'vpc_message',
        'response',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'response' => 'array',
            'amount_vnd' => 'integer',
            'amount_usd' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
