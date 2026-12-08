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
