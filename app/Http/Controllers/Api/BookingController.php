<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Mail\BookingCheckMail;
use App\Models\Booking;
use App\Models\ContactSetting;
use App\Models\Tour;
use App\Services\OnePayService;
use App\Services\SubmissionThrottle;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Throwable;

class BookingController extends Controller
{
    public function __construct(
        private readonly OnePayService $onePay,
        private readonly SubmissionThrottle $throttle,
    ) {
    }

    /**
     * Save a check-tour request and email customer + admin.
     * Does not charge payment and does not consume seats.
     */
    public function check(StoreBookingRequest $request): JsonResponse
    {
        $data = $request->validated();
        $honeypot = $data['website'] ?? null;
        unset($data['website']);

        $data['email'] = strtolower(trim((string) ($data['email'] ?? '')));
        $this->throttle->guard('booking-check', $data['email'], $honeypot);

        $data['children'] = (int) ($data['children'] ?? 0);
        $data['infants'] = (int) ($data['infants'] ?? 0);
        $data['status'] = 'pending';
        $data['type'] = 'check';
        $data['payment_method'] = null;

        $booking = DB::transaction(function () use ($data) {
            $tour = null;

            if (! empty($data['tour_id'])) {
                $tour = Tour::query()->find($data['tour_id']);
            } elseif (! empty($data['tour_slug'])) {
                $tour = Tour::query()->where('slug', $data['tour_slug'])->first();
            }

            if ($tour) {
                $data['tour_id'] = $tour->id;
                $data['tour_slug'] = $data['tour_slug'] ?? $tour->slug;
                $data['tour_name'] = $data['tour_name'] ?? $tour->name;
            }

            $data['total_price'] = $this->calculateTotalPrice($tour, $data);

            return Booking::query()->create($data);
        });

        $this->sendCheckMails($booking);

        return response()->json([
            'message' => 'Check tour request submitted successfully',
            'booking' => $booking,
        ], 201);
    }

    /**
     * Start OnePay checkout. Booking is created only after successful payment.
     */
    public function checkout(StoreBookingRequest $request): JsonResponse
    {
        $data = $request->validated();
        unset($data['website']);
        $data['children'] = (int) ($data['children'] ?? 0);
        $data['infants'] = (int) ($data['infants'] ?? 0);

        $session = DB::transaction(function () use ($data) {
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

            $amountUsd = max(1, $this->calculateTotalPrice($tour, $data));
            $data['total_price'] = $amountUsd;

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

    /**
     * Cabin/tour prices are USD per person. Charge paying guests (adults + children).
     *
     * @param  array<string, mixed>  $data
     */
    private function calculateTotalPrice(?Tour $tour, array $data): int
    {
        $payingPax = max(1, (int) ($data['adults'] ?? 0) + (int) ($data['children'] ?? 0));
        $fallback = (int) ($tour?->price ?? 0);

        $catalog = [];
        foreach (($tour?->rooms ?? []) as $room) {
            if (! is_array($room)) {
                continue;
            }
            $id = (string) ($room['id'] ?? '');
            if ($id === '') {
                continue;
            }
            $catalog[$id] = $room;
        }

        $selected = is_array($data['rooms'] ?? null) ? $data['rooms'] : [];
        if ($selected === []) {
            return max(0, $fallback * $payingPax);
        }

        $remaining = $payingPax;
        $total = 0;
        $lastPrice = $fallback;

        foreach ($selected as $room) {
            if (! is_array($room)) {
                continue;
            }

            $id = (string) ($room['id'] ?? '');
            $qty = max(0, (int) ($room['qty'] ?? 0));
            if ($qty < 1) {
                continue;
            }

            $source = $id !== '' && isset($catalog[$id]) ? $catalog[$id] : $room;
            $price = (int) ($source['price'] ?? $fallback);
            $pax = max(1, (int) ($source['pax'] ?? 1));
            $slots = $qty * $pax;
            $charged = min($remaining, $slots);
            $total += $charged * $price;
            $remaining -= $charged;
            $lastPrice = $price;
        }

        if ($remaining > 0) {
            $total += $remaining * $lastPrice;
        }

        return max(0, $total);
    }

    private function sendCheckMails(Booking $booking): void
    {
        $adminEmail = trim((string) (ContactSetting::current()->email ?: config('mail.from.address')));

        try {
            Mail::to($booking->email)->send(new BookingCheckMail($booking, 'customer'));
        } catch (Throwable $e) {
            report($e);
        }

        if ($adminEmail !== '' && strcasecmp($adminEmail, $booking->email) !== 0) {
            try {
                Mail::to($adminEmail)->send(new BookingCheckMail($booking, 'admin'));
            } catch (Throwable $e) {
                report($e);
            }
        }
    }
}
