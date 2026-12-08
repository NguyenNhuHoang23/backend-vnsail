<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Tour;
use App\Services\OnePayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function __construct(private readonly OnePayService $onePay)
    {
    }

    /**
     * Start OnePay checkout. Booking is created only after successful payment.
     */
    public function checkout(StoreBookingRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['children'] = (int) ($data['children'] ?? 0);
        $data['infants'] = (int) ($data['infants'] ?? 0);

        $amountUsd = max(1, (int) ($data['total_price'] ?? 0));

        $session = DB::transaction(function () use ($data, $amountUsd) {
            $tour = null;

            if (! empty($data['tour_id'])) {
                $tour = Tour::query()->lockForUpdate()->find($data['tour_id']);
            } elseif (! empty($data['tour_slug'])) {
                $tour = Tour::query()
                    ->lockForUpdate()
                    ->where('slug', $data['tour_slug'])
                    ->first();
            }

            if ($tour) {
                $data['tour_id'] = $tour->id;
                $data['tour_slug'] = $data['tour_slug'] ?? $tour->slug;
                $data['tour_name'] = $data['tour_name'] ?? $tour->name;

                if (! $tour->isOpen()) {
                    throw ValidationException::withMessages([
                        'tour_id' => ['This tour is closed or fully booked.'],
                    ]);
                }

                $needed = $tour->seatsNeededForBooking(
                    (int) $data['adults'],
                    (int) $data['children'],
                );

                if ($needed < 1) {
                    throw ValidationException::withMessages([
                        'adults' => ['Please select at least one passenger.'],
                    ]);
                }

                if ($needed > (int) $tour->available_seats) {
                    throw ValidationException::withMessages([
                        'adults' => [
                            "Only {$tour->available_seats} seat(s) left for this tour.",
                        ],
                    ]);
                }
            }

            return $this->onePay->createPaymentSession($data, $amountUsd);
        });

        $paymentUrl = $this->onePay->buildRedirectUrl(
            $session,
            (string) $request->ip(),
        );

        return response()->json([
            'message' => 'Redirect to OnePay to complete payment',
            'payment_url' => $paymentUrl,
            'merch_txn_ref' => $session->merch_txn_ref,
            'amount_usd' => $session->amount_usd,
            'amount_vnd' => $session->amount_vnd,
        ]);
    }
}
