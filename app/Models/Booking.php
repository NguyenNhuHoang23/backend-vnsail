<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_id',
        'tour_slug',
        'tour_name',
        'tour_option',
        'rooms',
        'name',
        'email',
        'phone',
        'adults',
        'children',
        'infants',
        'pax_label',
        'pickup',
        'departure_date',
        'pickup_bus',
        'pickup_address',
        'dropoff',
        'end_date',
        'dropoff_bus',
        'dropoff_address',
        'messenger',
        'total_price',
        'status',
        'type',
        'payment_method',
        'payment_ref',
        'payment_txn_no',
        'paid_amount_vnd',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'rooms' => 'array',
            'adults' => 'integer',
            'children' => 'integer',
            'infants' => 'integer',
            'total_price' => 'integer',
            'paid_amount_vnd' => 'integer',
            'departure_date' => 'date:Y-m-d',
            'end_date' => 'date:Y-m-d',
            'paid_at' => 'datetime',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
